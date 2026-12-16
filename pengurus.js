(() => {
  const { key, readData, writeData, categories, agendas, categoryName, formatDate, session } = AgendaApp;
  if (!session("pengurus")) return;
  const sections = document.querySelectorAll("[data-collection]");
  const columns = {
    kategori: ["nama", "ket"],
    anggota: ["nim", "nama", "prodi", "telepon", "email"],
  };

  for (const section of sections) {
    const collection = section.dataset.collection;
    const form = section.querySelector(".editor");
    const heading = section.querySelector("h4");
    const label = form.dataset.label;
    const tableBody = section.querySelector("tbody");
    const search = section.querySelector(".search");
    const results = section.querySelector(".results");
    const feedback = section.querySelector(".feedback");
    const categorySelect = form.elements.namedItem("kategori");
    let editingId;
    let query = "";

    function records(data) {
      if (collection === "kategori") return categories(data);
      if (collection === "agenda") return agendas(data);
      return data[collection] ?? [];
    }

    function cellsFor(record, data) {
      if (!categorySelect) return columns[collection].map((key) => record[key]);
      const schedule = formatDate(record.tanggal) + " / " + record.mulai + "–" + record.selesai;
      return [schedule, record.nama, categoryName(data, record), record.lokasi, record.peserta ?? "", record.status];
    }

    function render() {
      const data = readData();
      const items = records(data);
      if (categorySelect) {
        const selected = categorySelect.value;
        categorySelect.replaceChildren(new Option("Pilih kategori", ""));
        for (const item of categories(data)) categorySelect.add(new Option(item.nama, item.id));
        if ([...categorySelect.options].some((option) => option.value === selected)) {
          categorySelect.value = selected;
        }
      }
      const visible = search ? items.filter((item) => cellsFor(item, data).some(
        (value) => value.toLocaleLowerCase("id-ID").includes(query)
      )) : items;

      if (results) results.textContent = "Menampilkan " + visible.length + " dari " + items.length + " kategori.";
      tableBody.replaceChildren();
      for (const item of visible) {
        const row = tableBody.insertRow();
        for (const value of cellsFor(item, data)) row.insertCell().textContent = value || "—";
        const actions = row.insertCell();
        actions.className = "aksi";
        for (const [action, handler] of [["Edit", () => edit(item)], ["Hapus", () => remove(item)]]) {
          const button = document.createElement("button");
          button.type = "button";
          button.className = action === "Hapus" ? "btn del" : "btn";
          button.textContent = action;
          button.setAttribute("aria-label", action + " " + item.nama);
          button.addEventListener("click", handler);
          actions.append(button);
        }
      }
      if (!visible.length) {
        const cell = tableBody.insertRow().insertCell();
        cell.colSpan = (columns[collection]?.length ?? 6) + 1;
        cell.textContent = query ? "Kategori tidak ditemukan." : "Belum ada data " + label.toLowerCase() + ".";
      }
    }

    function edit(item) {
      editingId = item.id;
      heading.textContent = "Edit " + label;
      for (const field of form.elements) {
        if (field.name) field.value = item[field.name] ?? "";
      }
      if (categorySelect && !categorySelect.value) {
        feedback.textContent = "Kategori sebelumnya sudah dihapus. Pilih kategori pengganti.";
      } else {
        feedback.textContent = "";
      }
      form.querySelector("input").focus();
    }

    function save(data, message) {
      try {
        writeData(data);
      } catch {
        feedback.textContent = "Data gagal disimpan. Periksa izin penyimpanan browser.";
        return;
      }
      form.reset();
      render();
      feedback.textContent = message;
    }

    function remove(item) {
      if (!window.confirm('Hapus ' + label.toLowerCase() + ' "' + item.nama + '"?')) return;
      const data = readData();
      const remaining = records(data).filter((record) => record.id !== item.id);
      if (collection === "kategori" && data.agenda) {
        data.agenda = data.agenda.map((record) => record.kategori === item.id
          ? { ...record, kategoriNama: item.nama } : record);
      }
      if (collection === "agenda" && data.peserta) {
        data.peserta = data.peserta.filter((entry) => entry.agendaId !== item.id);
      }
      data[collection] = remaining;
      save(data, label + " dihapus.");
    }

    form.addEventListener("reset", () => {
      editingId = undefined;
      heading.textContent = "Tambah " + label;
      feedback.textContent = "";
    });

    form.addEventListener("submit", (event) => {
      event.preventDefault();
      const values = Object.fromEntries([...new FormData(form)].map(([key, value]) => [key, value.trim()]));
      const missing = [...form.elements].find((field) => field.required && !values[field.name]);
      if (missing) {
        feedback.textContent = "Lengkapi kolom yang wajib diisi.";
        missing.focus();
        return;
      }

      const data = readData();
      const items = records(data);
      const identity = collection === "kategori" ? "nama" : "nim";
      if (!categorySelect && items.some((item) => item.id !== editingId &&
        item[identity].toLowerCase() === values[identity].toLowerCase())) {
        feedback.textContent = collection === "kategori" ? "Nama kategori sudah digunakan." : "NIM sudah terdaftar.";
        return;
      }

      if (categorySelect) {
        if (values.selesai <= values.mulai) {
          feedback.textContent = "Waktu selesai harus setelah waktu mulai.";
          form.elements.selesai.focus();
          return;
        }
        const category = categories(data).find((item) => item.id === values.kategori);
        if (!category) {
          render();
          feedback.textContent = "Pilih kategori yang masih tersedia.";
          return;
        }
        values.kategoriNama = category.nama;
      }

      if (editingId && !items.some((item) => item.id === editingId)) {
        form.reset();
        render();
        feedback.textContent = "Data ini sudah dihapus dari tab lain.";
        return;
      }
      const entry = { ...values, id: editingId ?? crypto.randomUUID() };
      data[collection] = editingId ? items.map((item) => item.id === editingId ? entry : item) : [...items, entry];
      save(data, label + " disimpan.");
    });

    if (search) {
      search.addEventListener("submit", (event) => {
        event.preventDefault();
        query = search.querySelector("input").value.trim().toLocaleLowerCase("id-ID");
        render();
      });
      search.addEventListener("reset", () => {
        query = "";
        render();
      });
    }

    window.addEventListener("storage", (event) => {
      if (event.key === key || event.key === null) render();
    });
    try {
      render();
    } catch {
      feedback.textContent = "Data tidak bisa dibaca. Periksa izin penyimpanan browser.";
    }
  }
})();

