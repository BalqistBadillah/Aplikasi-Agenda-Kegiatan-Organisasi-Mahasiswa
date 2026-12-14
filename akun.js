(() => {
  const { readData, writeData, normalize, startSession, home } = AgendaApp;
  const form = document.getElementById("form-akun");
  const feedback = document.getElementById("pesan-akun");
  const registering = document.body.dataset.module === "register";
  const demo = { username: "pengurus", nama: "Balqist Badillah", role: "pengurus" };

  async function passwordHash(password, salt) {
    const encoder = new TextEncoder();
    const key = await crypto.subtle.importKey("raw", encoder.encode(password), "PBKDF2", false, ["deriveBits"]);
    const hash = await crypto.subtle.deriveBits({
      name: "PBKDF2", hash: "SHA-256", salt: encoder.encode(salt), iterations: 600000,
    }, key, 256);
    return Array.from(new Uint8Array(hash), (byte) => byte.toString(16).padStart(2, "0")).join("");
  }

  async function register(username, password) {
    const nama = form.querySelector("#nama").value.trim();
    if (!nama || !username || password.trim().length < 8) {
      feedback.textContent = "Isi nama, username, dan password minimal 8 karakter.";
      return;
    }
    if (password !== form.querySelector("#password2").value) {
      feedback.textContent = "Konfirmasi password harus sama.";
      return;
    }
    const salt = crypto.randomUUID();
    const hash = await passwordHash(password, salt);
    const data = readData();
    const accounts = data.akun ?? [];
    if (username === demo.username || accounts.some((account) => account.username === username)) {
      feedback.textContent = "Username sudah digunakan.";
      return;
    }
    data.akun = [...accounts, { username, nama, salt, hash }];
    writeData(data);
    window.location.assign("login.html?terdaftar=1");
  }

  async function login(username, password) {
    const role = form.querySelector("#peran").value;
    const account = (readData().akun ?? []).find((entry) => entry.username === username);
    if (role === "pengurus" && username === demo.username && password === "pengurus1508") {
      startSession(demo);
    } else if (role === "anggota" && account && await passwordHash(password, account.salt) === account.hash) {
      startSession({ username, nama: account.nama, role: "anggota" });
    } else {
      feedback.textContent = "Username atau password salah untuk peran yang dipilih.";
      return;
    }
    window.location.assign(home(role));
  }

  if (!registering && new URLSearchParams(location.search).has("terdaftar")) {
    feedback.textContent = "Akun anggota tersimpan. Silakan masuk.";
  }

  form.addEventListener("submit", async (event) => {
    event.preventDefault();
    const submit = event.submitter ?? form.querySelector("[type=submit]");
    submit.disabled = true;
    feedback.textContent = "";
    try {
      const username = normalize(form.querySelector("#username").value);
      const password = form.querySelector("#password").value;
      if (registering) await register(username, password);
      else await login(username, password);
    } catch {
      feedback.textContent = "Gagal memproses akun. Buka aplikasi lewat localhost dan periksa penyimpanan browser.";
    } finally {
      submit.disabled = false;
    }
  });
})();

