const AgendaApp = (() => {
  const key = "pbl.agenda.pengurus";
  const sessionKey = "pbl.agenda.sesi";
  const defaultCategories = [
    { id: "rapat", nama: "Rapat", ket: "Koordinasi, perencanaan, dan evaluasi pengurus." },
    { id: "seminar", nama: "Seminar", ket: "Diskusi dan pemaparan materi bersama narasumber." },
    { id: "pelatihan", nama: "Pelatihan", ket: "Pengembangan keterampilan anggota organisasi." },
    { id: "pengabdian", nama: "Pengabdian", ket: "Kegiatan sosial dan pelayanan kepada masyarakat." },
  ];
  const defaultAgendas = [
    {"id": "contoh-0", "tanggal": "2026-10-03", "mulai": "09:00", "selesai": "11:00", "nama": "Rapat kerja pengurus", "kategori": "rapat", "kategoriNama": "Rapat", "lokasi": "Ruang BEM", "status": "Selesai", "pj": "", "ket": ""},
    {"id": "contoh-1", "tanggal": "2026-10-10", "mulai": "09:00", "selesai": "12:00", "nama": "Seminar kepemimpinan", "kategori": "seminar", "kategoriNama": "Seminar", "lokasi": "Aula Fakultas", "status": "Selesai", "pj": "", "ket": ""},
    {"id": "contoh-2", "tanggal": "2026-10-18", "mulai": "08:00", "selesai": "12:00", "nama": "Pelatihan desain publikasi", "kategori": "pelatihan", "kategoriNama": "Pelatihan", "lokasi": "Laboratorium Komputer", "status": "Berlangsung", "pj": "", "ket": ""},
    {"id": "contoh-3", "tanggal": "2026-10-21", "mulai": "15:00", "selesai": "16:30", "nama": "Rapat evaluasi program", "kategori": "rapat", "kategoriNama": "Rapat", "lokasi": "Ruang BEM", "status": "Terjadwal", "pj": "", "ket": ""},
    {"id": "contoh-4", "tanggal": "2026-10-24", "mulai": "08:00", "selesai": "11:00", "nama": "Bakti sosial kampus", "kategori": "pengabdian", "kategoriNama": "Pengabdian", "lokasi": "Belakang Padang", "status": "Terjadwal", "pj": "", "ket": ""},
    {"id": "contoh-5", "tanggal": "2026-10-28", "mulai": "09:00", "selesai": "12:00", "nama": "Seminar persiapan karier", "kategori": "seminar", "kategoriNama": "Seminar", "lokasi": "Aula Fakultas", "status": "Terjadwal", "pj": "", "ket": ""}
  ];
  const statuses = ["Terjadwal", "Berlangsung", "Selesai"];
  const dateFormat = new Intl.DateTimeFormat("id-ID", { dateStyle: "medium", timeZone: "UTC" });
  const readData = () => JSON.parse(localStorage.getItem(key) ?? "{}");
  const writeData = (data) => localStorage.setItem(key, JSON.stringify(data));
  const categories = (data) => data.kategori ?? defaultCategories;
  const agendas = (data) => data.agenda ?? defaultAgendas;
  const categoryName = (data, record) => categories(data).find((category) => category.id === record.kategori)?.nama
    ?? record.kategoriNama ?? "Kategori dihapus";
  const formatDate = (value) => dateFormat.format(new Date(value));
  const normalize = (value) => value.trim().toLocaleLowerCase("id-ID");
  const currentUser = () => JSON.parse(sessionStorage.getItem(sessionKey) ?? "null");
  const startSession = (user) => sessionStorage.setItem(sessionKey, JSON.stringify(user));
  const home = (role) => role === "pengurus" ? "dashboard.html" : "jadwal.html";

  function session(role) {
    const user = currentUser();
    if (user?.role !== role) {
      window.location.replace(user ? home(user.role) : "login.html");
      return null;
    }
    document.querySelector(".user strong").textContent = user.nama;
    document.querySelector("nav a[href='login.html']").addEventListener("click", () => {
      sessionStorage.removeItem(sessionKey);
    });
    window.addEventListener("pageshow", (event) => {
      if (event.persisted && currentUser()?.role !== role) window.location.reload();
    });
    return user;
  }

  return { key, readData, writeData, categories, agendas, categoryName, formatDate, normalize,
    statuses, session, startSession, home };
})();

