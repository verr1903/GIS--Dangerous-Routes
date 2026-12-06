(function () {
  // Cek status login sedini mungkin dan sinkronkan dengan PHP session
  try {
    if (localStorage.getItem("loggedIn") === "true") {
      document.documentElement.classList.add("is-auth");
    }
  } catch (e) {}

  fetch("./auth.php")
    .then((r) => (r.ok ? r.json() : null))
    .then((data) => {
      if (!data) return;
      if (data.authenticated) {
        localStorage.setItem("loggedIn", "true");
        document.documentElement.classList.add("is-auth");
      } else {
        localStorage.removeItem("loggedIn");
        document.documentElement.classList.remove("is-auth");
      }
    })
    .catch(() => {});

  // Inject shared navbar/auth styles once
  if (!document.getElementById("dr-layout-styles")) {
    const style = document.createElement("style");
    style.id = "dr-layout-styles";
    style.textContent = `
      .header .logo .sitename {
        font-family: "Raleway", sans-serif;
        font-weight: 800;
        font-size: 1.5rem;
        letter-spacing: .5px;
        color: #fff;
      }
      .header .logo .sitename b {
        color: var(--accent-color, #f82249);
        font-weight: 800;
      }
      .when-auth { display: none; }
      .is-auth .when-auth { display: inline; }
      .is-auth .when-guest { display: none; }
      .auth-only { display: none !important; }
      .is-auth .auth-only { display: block !important; }
    `;
    document.head.appendChild(style);
  }

  function getCurrentPage() {
    const path = window.location.pathname.toLowerCase();
    if (path.endsWith("peta.html")) return "peta";
    if (path.endsWith("kelola.php")) return "kelola";
    if (path.endsWith("login.php")) return "login";
    return "index";
  }

  function ensureLogoutModal() {
    if (document.getElementById("drLogoutModal")) return;
    const modalHtml = `
      <div class="modal fade" id="drLogoutModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-sm">
          <div class="modal-content border-0 rounded-4 shadow-lg">
            <div class="modal-body p-4 text-center text-dark">
              <div class="mb-3 text-danger fs-1"><i class="bi bi-box-arrow-right"></i></div>
              <h5 class="fw-bold mb-2">Keluar dari Admin?</h5>
              <p class="text-muted small mb-4">Sesi login Anda akan diakhiri dan Anda akan diarahkan ke halaman login.</p>
              <div class="d-flex gap-2 justify-content-center">
                <button type="button" class="btn btn-light px-3" data-bs-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-danger px-3" id="drConfirmLogoutBtn">Ya, Logout</button>
              </div>
            </div>
          </div>
        </div>
      </div>
    `;
    document.body.insertAdjacentHTML("beforeend", modalHtml);

    document.getElementById("drConfirmLogoutBtn").addEventListener("click", function () {
      this.disabled = true;
      this.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span>Keluar...';
      fetch("./auth.php", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({ action: "logout" }),
      })
        .catch(() => {})
        .finally(() => {
          localStorage.removeItem("loggedIn");
          window.location.href = "login.php?logout=1";
        });
    });
  }

  window.renderNavbar = function () {
    const mount = document.getElementById("app-navbar");
    if (!mount) return;

    const page = getCurrentPage();
    const prefix = page === "index" ? "" : "index.html";
    const extraHeaderClass = page === "peta" ? " map-header" : page === "kelola" ? " kelola-header" : "";

    mount.outerHTML = `
      <header id="header" class="header d-flex align-items-center fixed-top${extraHeaderClass}">
        <div class="container-fluid container-xl position-relative d-flex align-items-center">
          <a href="index.html" class="logo d-flex align-items-center me-auto" aria-label="Dangerous Routes - Beranda">
            <span class="sitename">Dangerous <b>Routes</b></span>
          </a>

          <nav id="navmenu" class="navmenu" aria-label="Navigasi utama">
            <ul>
              <li><a href="${prefix}#hero"${page === "index" ? ' class="active"' : ""}>Beranda</a></li>
              <li><a href="${prefix}#about">Fitur</a></li>
              <li><a href="${prefix}#how">Cara Pakai</a></li>
              <li><a href="${prefix}#faq">FAQ</a></li>
              <li class="auth-only" id="kelolaDataLink"><a href="kelola.php"${page === "kelola" ? ' class="active" aria-current="page"' : ""}>Kelola Data</a></li>
              <li><a href="peta.html"${page === "peta" ? ' class="active" aria-current="page"' : ""}>Peta</a></li>
              <li>
                <a href="login.php" id="loginLogoutLink"${page === "login" ? ' class="active" aria-current="page"' : ""}>
                  <span class="when-guest">Login</span><span class="when-auth">Logout</span>
                </a>
              </li>
            </ul>
            <i class="mobile-nav-toggle d-xl-none bi bi-list" role="button" tabindex="0" aria-label="Buka menu"></i>
          </nav>
        </div>
      </header>
    `;

    const loginLogoutLink = document.getElementById("loginLogoutLink");
    if (loginLogoutLink) {
      loginLogoutLink.addEventListener("click", function (event) {
        if (localStorage.getItem("loggedIn") === "true") {
          event.preventDefault();
          ensureLogoutModal();
          if (window.bootstrap && window.bootstrap.Modal) {
            window.bootstrap.Modal.getOrCreateInstance(document.getElementById("drLogoutModal")).show();
          } else if (window.confirm("Apakah Anda yakin ingin logout?")) {
            localStorage.removeItem("loggedIn");
            window.location.href = "login.php?logout=1";
          }
        }
      });
    }
  };

  window.renderFooter = function () {
    const mount = document.getElementById("app-footer");
    if (!mount) return;

    const page = getCurrentPage();
    const prefix = page === "index" ? "" : "index.html";
    const year = new Date().getFullYear();

    mount.outerHTML = `
      <footer id="footer" class="footer dark-background">
        <div class="footer-top">
          <div class="container">
            <div class="row gy-4">
              <div class="col-lg-5 col-md-12 footer-about">
                <a href="index.html" class="logo d-flex align-items-center">
                  <span class="sitename">Dangerous Routes</span>
                </a>
                <div class="footer-contact pt-3">
                  <p>Sistem Informasi Geografis (SIG)</p>
                  <p>Pemetaan Daerah Rawan Kecelakaan Kota Pekanbaru</p>
                </div>
              </div>

              <div class="col-lg-3 col-md-6 footer-links">
                <h4>Tautan</h4>
                <ul>
                  <li><a href="${prefix}#hero">Beranda</a></li>
                  <li><a href="${prefix}#about">Fitur</a></li>
                  <li><a href="${prefix}#how">Cara Pakai</a></li>
                  <li><a href="${prefix}#faq">FAQ</a></li>
                </ul>
              </div>

              <div class="col-lg-4 col-md-6 footer-links">
                <h4>Akses Cepat</h4>
                <ul>
                  <li><a href="peta.html">Peta Rawan Kecelakaan</a></li>
                  <li><a href="login.php">Login Admin</a></li>
                </ul>
              </div>
            </div>
          </div>
        </div>

        <div class="copyright text-center">
          <div class="container d-flex flex-column justify-content-center align-items-center">
            <div>
              &copy; <span id="year">${year}</span> <strong><span>Dangerous Routes</span></strong>. All Rights Reserved
            </div>
          </div>
        </div>
      </footer>
    `;
  };
})();
