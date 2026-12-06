<?php
require_once __DIR__ . '/db.php';
if (!empty($_SESSION['admin_id'])) {
    header('Location: kelola.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <title>Dangerous Routes | Login Admin</title>

  <!-- Favicons -->
  <link href="assets/img/favicon.svg" rel="icon" type="image/svg+xml">
  <link href="assets/img/apple-touch-icon.png" rel="apple-touch-icon">

  <!-- Fonts -->
  <link href="https://fonts.googleapis.com" rel="preconnect">
  <link href="https://fonts.gstatic.com" rel="preconnect" crossorigin>
  <link
    href="https://fonts.googleapis.com/css2?family=Raleway:wght@500;600;700;800&family=Roboto:wght@400;500;700&display=swap"
    rel="stylesheet">

  <!-- Vendor CSS Files -->
  <link href="assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
  <link href="assets/css/main.css" rel="stylesheet">

  <script>
    // Sinkronkan localStorage jika belum ada sesi PHP
  </script>

  <style>
    :root {
      --dr-navy: #0e1b4d;
      --dr-dark: #000820;
      --dr-accent: #f82249;
      --dr-accent-hover: #d81b3e;
    }

    body.login-page {
      min-height: 100vh;
      margin: 0;
      font-family: "Roboto", system-ui, -apple-system, sans-serif;
      background: radial-gradient(circle at top right, rgba(248, 34, 73, 0.18), transparent 45%),
        linear-gradient(135deg, #000820 0%, #0e1b4d 60%, #16286b 100%);
      color: #ffffff;
      display: flex;
      flex-direction: column;
    }

    .header {
      background: rgba(1, 8, 33, 0.88) !important;
      backdrop-filter: blur(10px);
      -webkit-backdrop-filter: blur(10px);
      border-bottom: 1px solid rgba(255, 255, 255, 0.08);
    }

    .header .logo .sitename {
      font-family: "Raleway", sans-serif;
      font-weight: 800;
      font-size: 1.5rem;
      letter-spacing: .5px;
      color: #fff;
    }

    .header .logo .sitename b {
      color: var(--dr-accent);
      font-weight: 800;
    }

    .when-auth { display: none; }
    .is-auth .when-auth { display: inline; }
    .is-auth .when-guest { display: none; }
    .auth-only { display: none !important; }
    .is-auth .auth-only { display: block !important; }

    .login-main {
      flex: 1;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 104px 16px 48px;
    }

    .login-shell {
      width: 100%;
      max-width: 920px;
      background: #ffffff;
      color: #1f2937;
      border-radius: 24px;
      overflow: hidden;
      box-shadow: 0 24px 60px rgba(0, 4, 18, 0.45);
      display: grid;
      grid-template-columns: 1fr 1.05fr;
    }

    .login-brand-side {
      background: linear-gradient(160deg, #000820 0%, #0e1b4d 100%);
      color: #ffffff;
      padding: 44px 36px;
      display: flex;
      flex-direction: column;
      justify-content: space-between;
      position: relative;
      overflow: hidden;
    }

    .login-brand-side::after {
      content: "";
      position: absolute;
      width: 240px;
      height: 240px;
      border-radius: 50%;
      background: radial-gradient(circle, rgba(248, 34, 73, 0.28), transparent 70%);
      bottom: -80px;
      right: -80px;
      pointer-events: none;
    }

    .brand-pill {
      display: inline-flex;
      align-items: center;
      gap: 6px;
      font-size: 11px;
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: 0.7px;
      background: rgba(248, 34, 73, 0.18);
      color: #ff7a93;
      padding: 5px 12px;
      border-radius: 999px;
      margin-bottom: 18px;
      width: fit-content;
    }

    .brand-heading {
      font-family: "Raleway", sans-serif;
      font-size: 28px;
      font-weight: 800;
      line-height: 1.25;
      margin: 0 0 12px;
      color: #ffffff;
    }

    .brand-desc {
      font-size: 14px;
      line-height: 1.6;
      color: rgba(255, 255, 255, 0.78);
      margin-bottom: 24px;
    }

    .feature-list {
      list-style: none;
      padding: 0;
      margin: 0;
      display: flex;
      flex-direction: column;
      gap: 12px;
    }

    .feature-list li {
      display: flex;
      align-items: center;
      gap: 10px;
      font-size: 13.5px;
      color: rgba(255, 255, 255, 0.9);
    }

    .feature-list i {
      color: var(--dr-accent);
      font-size: 16px;
    }

    .login-form-side {
      padding: 44px 38px;
      display: flex;
      flex-direction: column;
      justify-content: center;
    }

    .form-title {
      font-family: "Raleway", sans-serif;
      font-size: 24px;
      font-weight: 800;
      color: var(--dr-navy);
      margin: 0 0 6px;
    }

    .form-subtitle {
      font-size: 13.5px;
      color: #6b7280;
      margin-bottom: 24px;
    }

    .input-group-modern {
      position: relative;
    }

    .input-icon {
      position: absolute;
      left: 14px;
      top: 50%;
      transform: translateY(-50%);
      color: #9ca3af;
      font-size: 15px;
      pointer-events: none;
    }

    .input-group-modern .form-control {
      padding: 11px 42px 11px 40px;
      border-radius: 12px;
      border: 1px solid rgba(14, 27, 77, 0.16);
      font-size: 14px;
      transition: border-color 0.2s ease, box-shadow 0.2s ease;
    }

    .input-group-modern .form-control:focus {
      border-color: var(--dr-accent);
      box-shadow: 0 0 0 3px rgba(248, 34, 73, 0.14);
    }

    .toggle-pass-btn {
      position: absolute;
      right: 12px;
      top: 50%;
      transform: translateY(-50%);
      border: none;
      background: none;
      color: #6b7280;
      padding: 4px;
      cursor: pointer;
    }

    .toggle-pass-btn:hover {
      color: var(--dr-navy);
    }

    .btn-login-submit {
      width: 100%;
      padding: 12px;
      border-radius: 12px;
      border: none;
      background: var(--dr-accent);
      color: #ffffff;
      font-weight: 700;
      font-size: 15px;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      gap: 8px;
      box-shadow: 0 10px 22px rgba(248, 34, 73, 0.28);
      transition: all 0.2s ease;
      cursor: pointer;
    }

    .btn-login-submit:hover {
      background: var(--dr-accent-hover);
      transform: translateY(-1px);
    }

    .btn-login-submit:disabled {
      opacity: 0.75;
      cursor: not-allowed;
      transform: none;
    }

    .shake {
      animation: shakeAnim 0.38s ease;
    }

    @keyframes shakeAnim {
      0%, 100% { transform: translateX(0); }
      20%, 60% { transform: translateX(-6px); }
      40%, 80% { transform: translateX(6px); }
    }

    @media (max-width: 767.98px) {
      .login-shell {
        grid-template-columns: 1fr;
      }

      .login-brand-side {
        padding: 28px 24px;
      }

      .login-form-side {
        padding: 28px 24px;
      }
    }
  </style>
</head>

<body class="login-page">
  <div id="app-navbar"></div>
  <script src="assets/js/layout.js"></script>
  <script>renderNavbar();</script>

  <main class="login-main">
    <div class="login-shell" id="loginCard">
      <!-- Brand Info Side -->
      <div class="login-brand-side">
        <div>
          <span class="brand-pill"><i class="bi bi-shield-lock-fill"></i> Akses Admin SIG</span>
          <h1 class="brand-heading">Kelola Data Titik Rawan Kecelakaan</h1>
          <p class="brand-desc">
            Masuk untuk menambah, memperbarui, dan memantau koordinat lokasi rawan kecelakaan di Kota Pekanbaru.
          </p>
          <ul class="feature-list">
            <li><i class="bi bi-check-circle-fill"></i> Manajemen titik koordinat &amp; foto lokasi</li>
            <li><i class="bi bi-check-circle-fill"></i> Sinkron langsung dengan peta interaktif</li>
            <li><i class="bi bi-check-circle-fill"></i> Akses cepat ke Google Maps tiap titik</li>
          </ul>
        </div>
        <div class="mt-4 pt-3 border-top border-white border-opacity-10 small text-white-50">
          Dangerous Routes • SIG Kota Pekanbaru
        </div>
      </div>

      <!-- Form Side -->
      <div class="login-form-side">
        <h2 class="form-title">Selamat Datang</h2>
        <p class="form-subtitle">Silakan masukkan akun admin untuk melanjutkan.</p>

        <!-- Logout Banner -->
        <div id="logoutNotice" class="alert alert-info d-none align-items-center gap-2 py-2 px-3 small rounded-3" role="alert">
          <i class="bi bi-info-circle-fill"></i>
          <span>Anda telah berhasil logout dari sesi admin.</span>
        </div>

        <!-- Error Alert -->
        <div id="loginError" class="alert alert-danger d-none align-items-center gap-2 py-2 px-3 small rounded-3" role="alert">
          <i class="bi bi-exclamation-circle-fill"></i>
          <span id="loginErrorText">Username atau password salah.</span>
        </div>

        <!-- Success Alert -->
        <div id="loggedInMessage" class="alert alert-success d-none align-items-center gap-2 py-2 px-3 small rounded-3" role="alert">
          <div class="spinner-border spinner-border-sm" role="status"></div>
          <span>Login berhasil! Mengarahkan ke halaman Kelola Data...</span>
        </div>

        <form id="formLogin" novalidate>
          <div class="mb-3">
            <label for="username" class="form-label fw-semibold small">Username</label>
            <div class="input-group-modern">
              <i class="bi bi-person-fill input-icon"></i>
              <input
                type="text"
                class="form-control"
                id="username"
                name="username"
                placeholder="Masukkan username"
                autocomplete="username"
                required
              />
            </div>
          </div>

          <div class="mb-4">
            <label for="password" class="form-label fw-semibold small">Password</label>
            <div class="input-group-modern">
              <i class="bi bi-lock-fill input-icon"></i>
              <input
                type="password"
                class="form-control"
                id="password"
                name="password"
                placeholder="Masukkan password"
                autocomplete="current-password"
                required
              />
              <button
                type="button"
                id="togglePassword"
                class="toggle-pass-btn"
                title="Tampilkan / sembunyikan password"
                aria-label="Toggle password visibility"
              >
                <i class="bi bi-eye-fill" id="togglePasswordIcon"></i>
              </button>
            </div>
          </div>

          <button type="submit" id="btnLogin" class="btn-login-submit">
            <i class="bi bi-box-arrow-in-right"></i>
            <span>Masuk ke Kelola Data</span>
          </button>
        </form>

        <div class="text-center mt-4">
          <a href="peta.html" class="text-decoration-none small fw-semibold text-secondary">
            <i class="bi bi-arrow-left me-1"></i> Kembali ke Peta Publik
          </a>
        </div>
      </div>
    </div>
  </main>

  <div id="app-footer"></div>
  <script>renderFooter();</script>

  <script src="assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
  <script>
    // Tampilkan notifikasi jika baru saja logout
    const params = new URLSearchParams(window.location.search);
    if (params.get("logout") === "1") {
      const notice = document.getElementById("logoutNotice");
      if (notice) {
        notice.classList.remove("d-none");
        notice.classList.add("d-flex");
      }
      window.history.replaceState({}, "", "login.php");
    }

    // Show / Hide password
    const passwordInput = document.getElementById("password");
    const togglePassBtn = document.getElementById("togglePassword");
    const togglePassIcon = document.getElementById("togglePasswordIcon");

    togglePassBtn.addEventListener("click", () => {
      const isHidden = passwordInput.type === "password";
      passwordInput.type = isHidden ? "text" : "password";
      togglePassIcon.className = isHidden ? "bi bi-eye-slash-fill" : "bi bi-eye-fill";
    });

    // Submit Login via auth.php (PHP Session + MySQL users)
    document.getElementById("formLogin").addEventListener("submit", function (e) {
      e.preventDefault();
      const username = document.getElementById("username").value.trim();
      const password = passwordInput.value;
      const errorBox = document.getElementById("loginError");
      const errorText = document.getElementById("loginErrorText");
      const successBox = document.getElementById("loggedInMessage");
      const loginCard = document.getElementById("loginCard");
      const btnLogin = document.getElementById("btnLogin");
      const logoutNotice = document.getElementById("logoutNotice");

      if (logoutNotice) logoutNotice.classList.add("d-none");

      if (!username || !password) {
        errorText.textContent = "Username dan password wajib diisi.";
        errorBox.classList.remove("d-none");
        errorBox.classList.add("d-flex");
        return;
      }

      btnLogin.disabled = true;
      btnLogin.innerHTML = '<span class="spinner-border spinner-border-sm"></span><span>Memverifikasi...</span>';

      fetch("./auth.php", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({ action: "login", username, password }),
      })
        .then((res) => res.json().then((data) => ({ ok: res.ok, data })))
        .then(({ ok, data }) => {
          if (ok && data.success) {
            localStorage.setItem("loggedIn", "true");
            document.documentElement.classList.add("is-auth");
            errorBox.classList.add("d-none");
            successBox.classList.remove("d-none");
            successBox.classList.add("d-flex");
            btnLogin.innerHTML = '<span class="spinner-border spinner-border-sm"></span><span>Mengalihkan...</span>';
            setTimeout(() => {
              window.location.href = "kelola.php";
            }, 500);
          } else {
            throw new Error(data.error || "Username atau password salah.");
          }
        })
        .catch((err) => {
          btnLogin.disabled = false;
          btnLogin.innerHTML = '<i class="bi bi-box-arrow-in-right"></i><span>Masuk ke Kelola Data</span>';
          errorText.textContent = err.message || "Username atau password salah.";
          errorBox.classList.remove("d-none");
          errorBox.classList.add("d-flex");
          loginCard.classList.remove("shake");
          void loginCard.offsetWidth;
          loginCard.classList.add("shake");
        });
    });
  </script>
</body>

</html>
