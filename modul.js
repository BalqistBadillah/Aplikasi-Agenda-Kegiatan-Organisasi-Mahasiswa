(() => {
  const { key, readData, writeData, categories, agendas, categoryName, formatDate, normalize, statuses, session } = AgendaApp;
  const page = document.body.dataset.module;
  const user = session(["jadwal", "detail"].includes(page) ? "anggota" : "pengurus");
  if (!user) return;

  function appendRow(body, values) {
    const row = body.insertRow();
    for (const value of values) row.insertCell().textContent = value;
    return row;
  }

  function empty(body, columns, text) {
    const cell = body.insertRow().insertCell();
    cell.colSpan = columns;
    cell.textContent = text;
  }

  const byDate = (left, right) => (left.tanggal + left.mulai).localeCompare(right.tanggal + right.mulai);
  const time = (value) => value.replace(":", ".");
  const schedule = (item) => formatDate(item.tanggal) + " / " + time(item.mulai) + "–" + time(item.selesai);

  function dashboard(data) {
    const sorted = [...agendas(data)].sort(byDate);
    const counts = [sorted.length, ...["Terjadwal", "Selesai", "Berlangsung"].map(
      (status) => sorted.filter((entry) => entry.status === status).length
    )];
    document.querySelectorAll(".stat .num").forEach((node, index) => node.textContent = counts[index]);
    const upcoming = document.querySelector(".nearest");
    upcoming.replaceChildren();
    for (const item of sorted.filter((entry) => entry.status === "Terjadwal").slice(0, 3)) {
      const card = document.createElement("div");
      card.className = "mini";
      for (const [className, value] of [
        ["when", schedule(item) + " WIB"], ["name", item.nama], ["meta", item.lokasi + " • " + item.status],
      ]) {
        const line = document.createElement("div");
        line.className = className;
        line.textContent = value;
        card.append(line);
      }
      upcoming.append(card);
    }
    if (!upcoming.childElementCount) upcoming.textContent = "Belum ada kegiatan terjadwal.";
    const body = document.querySelector("tbody");
    body.replaceChildren();
    for (const item of sorted.reverse().slice(0, 3)) {
      appendRow(body, [schedule(item), item.nama, categoryName(data, item), item.lokasi, item.status]);
    }
    if (!body.rows.length) empty(body, 5, "Belum ada agenda.");
  }

  function report(data) {
    const items = agendas(data);
    const groups = new Map(categories(data).map((item) => [item.id, item.nama]));
    for (const item of items) groups.set(item.kategori, categoryName(data, item));
    const body = document.querySelector("tbody");
    body.replaceChildren();
    function countRow(name, entries) {
      const counts = statuses.map((status) => entries.filter((entry) => entry.status === status).length);
      const row = appendRow(body, [name, ...counts, entries.length]);
      for (const cell of [...row.cells].slice(1)) cell.className = "c";
      return row;
    }
    for (const [id, name] of groups) countRow(name, items.filter((item) => item.kategori === id));
    countRow("Total", items).className = "total";
  }

  function memberSchedule(data) {
    const form = document.querySelector("form");
    const select = form.elements.kategori;
    const selected = select.value;
    select.replaceChildren(new Option("Semua kategori", ""));
    const categoriesById = new Map(categories(data).map((category) => [category.id, category.nama]));
    for (const item of agendas(data)) categoriesById.set(item.kategori, categoryName(data, item));
    for (const [id, name] of categoriesById) select.add(new Option(name, id));
    select.value = categoriesById.has(selected) ? selected : "";
    const query = normalize(form.elements.nama.value);
    const { dari, sampai, status } = form.elements;
    const body = document.querySelector("tbody");
    body.replaceChildren();
    const visible = agendas(data).filter((entry) =>
      normalize(entry.nama).includes(query)
      && (!select.value || entry.kategori === select.value)
      && (!status.selectedIndex || entry.status === status.value)
      && (!dari.value || entry.tanggal >= dari.value)
      && (!sampai.value || entry.tanggal <= sampai.value)
    ).sort(byDate);
    for (const item of visible) {
      const row = appendRow(body, [item.nama, formatDate(item.tanggal), time(item.mulai), time(item.selesai),
        categoryName(data, item), item.lokasi, item.status]);
      const action = row.insertCell();
      action.className = "aksi";
      const link = document.createElement("a");
      link.textContent = "Lihat Detail";
      link.setAttribute("aria-label", "Lihat Detail " + item.nama);
      link.href = "detail.html?id=" + encodeURIComponent(item.id);
      action.append(link);
    }
    if (!visible.length) empty(body, 8, "Tidak ada kegiatan yang sesuai.");
  }

  const agendaId = new URLSearchParams(location.search).get("id");
  const userRegistration = (data) => (data.peserta ?? []).find(
    (entry) => entry.agendaId === agendaId && entry.username === user.username
  );

  function detail(data) {
    const item = agendas(data).find((entry) => entry.id === agendaId);
    const heading = document.getElementById("nama-kegiatan");
    const form = document.getElementById("form-peserta");
    const info = document.querySelector(".info");
    const saved = userRegistration(data);
    const details = document.querySelector(".kv-grid");
    heading.textContent = item?.nama ?? "Kegiatan tidak ditemukan";
    details.hidden = !item;
    details.style.display = item ? "" : "none";
    form.hidden = !item || item.status !== "Terjadwal" || Boolean(saved);
    info.textContent = !item ? "Kembali ke Jadwal untuk memilih kegiatan."
      : saved ? "Pendaftaran tersimpan untuk " + saved.nama + " (NIM " + saved.nim + ")."
        : item.status === "Terjadwal" ? "Pendaftaran dibuka." : "Pendaftaran ditutup.";
    if (!item) return;
    const values = [formatDate(item.tanggal), time(item.mulai) + " WIB", time(item.selesai) + " WIB",
      categoryName(data, item), item.lokasi, item.status, item.pj || "Belum tersedia", item.ket || "Belum tersedia"];
    details.querySelectorAll(".v").forEach((node, index) => node.textContent = values[index]);
  }

  const renderers = { dashboard, laporan: report, jadwal: memberSchedule, detail };
  const render = () => renderers[page](readData());

  if (page === "jadwal") {
    const form = document.querySelector("form");
    form.addEventListener("submit", (event) => {
      event.preventDefault();
      if (form.elements.dari.value && form.elements.sampai.value &&
          form.elements.sampai.value < form.elements.dari.value) {
        form.elements.sampai.setCustomValidity("Tanggal selesai harus sama dengan atau setelah tanggal mulai.");
        form.elements.sampai.reportValidity();
        return;
      }
      render();
    });
    form.addEventListener("input", () => form.elements.sampai.setCustomValidity(""));
  }

  if (page === "detail") {
    const form = document.getElementById("form-peserta");
    const info = document.querySelector(".info");
    form.elements.nama.value = user.nama;
    form.addEventListener("submit", (event) => {
      event.preventDefault();
      try {
        const data = readData();
        const item = agendas(data).find((entry) => entry.id === agendaId);
        if (!item || item.status !== "Terjadwal" || userRegistration(data)) {
          detail(data);
          return;
        }
        const nama = form.elements.nama.value.trim();
        const nim = form.elements.nim.value.trim();
        if (!nama || !nim) {
          info.textContent = "Isi nama dan NIM.";
          return;
        }
        const participants = data.peserta ?? [];
        if (participants.some((entry) => entry.agendaId === agendaId && normalize(entry.nim) === normalize(nim))) {
          info.textContent = "NIM ini sudah terdaftar pada kegiatan tersebut.";
          return;
        }
        data.peserta = [...participants, { agendaId, username: user.username, nama, nim }];
        writeData(data);
        detail(data);
      } catch {
        info.textContent = "Pendaftaran gagal disimpan. Periksa penyimpanan browser.";
      }
    });
  }

  function refresh() {
    try {
      render();
    } catch {
      document.querySelector("main > .sub").textContent = "Data gagal dimuat. Periksa penyimpanan browser.";
    }
  }
  window.addEventListener("storage", (event) => {
    if (event.key === key || event.key === null) refresh();
  });
  refresh();
})();

