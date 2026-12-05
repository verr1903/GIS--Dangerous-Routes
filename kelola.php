<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <title>Dangerous Routes | Kelola Data</title>

  <!-- Favicons -->
  <link href="assets/img/favicon.png" rel="icon">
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
    try {
      if (localStorage.getItem("loggedIn") === "true") {
        document.documentElement.classList.add("is-auth");
      }
    } catch (e) {}
  </script>

  <style>
    .header .logo .sitename {
      font-family: "Raleway", sans-serif;
      font-weight: 800;
      font-size: 1.5rem;
      letter-spacing: .5px;
      color: #fff;
    }
    .header .logo .sitename b {
      color: var(--dr-accent, #f82249);
      font-weight: 800;
    }
    .when-auth { display: none; }
    .is-auth .when-auth { display: inline; }
    .is-auth .when-guest { display: none; }
    .auth-only { display: none !important; }
    .is-auth .auth-only { display: block !important; }
    :root {
      --dr-navy: #0e1b4d;
      --dr-dark: #000820;
      --dr-accent: #f82249;
      --dr-accent-hover: #d81b3e;
      --dr-bg: #f4f6fb;
      --dr-border: rgba(14, 27, 77, 0.1);
    }

    body.kelola-page {
      background-color: var(--dr-bg);
      font-family: "Roboto", system-ui, -apple-system, sans-serif;
      color: #1f2937;
      min-height: 100vh;
      display: flex;
      flex-direction: column;
    }

    .kelola-header {
      background: rgba(1, 8, 33, 0.92) !important;
      backdrop-filter: blur(10px);
      -webkit-backdrop-filter: blur(10px);
      border-bottom: 1px solid rgba(255, 255, 255, 0.08);
      padding: 12px 0 !important;
    }

    .kelola-main {
      flex: 1;
      padding: 96px 16px 48px;
      max-width: 1320px;
      width: 100%;
      margin: 0 auto;
    }

    /* Page Hero Banner */
    .page-hero {
      background: linear-gradient(135deg, var(--dr-dark) 0%, var(--dr-navy) 100%);
      color: #ffffff;
      border-radius: 20px;
      padding: 26px 28px;
      margin-bottom: 24px;
      box-shadow: 0 14px 32px rgba(14, 27, 77, 0.18);
      display: flex;
      flex-wrap: wrap;
      align-items: center;
      justify-content: space-between;
      gap: 18px;
    }

    .hero-badge {
      display: inline-flex;
      align-items: center;
      gap: 6px;
      font-size: 11px;
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: 0.7px;
      background: rgba(248, 34, 73, 0.2);
      color: #ff7a93;
      padding: 4px 10px;
      border-radius: 999px;
      margin-bottom: 8px;
    }

    .hero-title {
      font-family: "Raleway", sans-serif;
      font-size: 26px;
      font-weight: 800;
      margin: 0 0 4px;
      color: #ffffff;
    }

    .hero-subtitle {
      margin: 0;
      font-size: 14px;
      color: rgba(255, 255, 255, 0.78);
    }

    .btn-add-primary {
      background: var(--dr-accent);
      border: none;
      color: #ffffff;
      font-weight: 600;
      font-size: 14px;
      padding: 11px 20px;
      border-radius: 12px;
      display: inline-flex;
      align-items: center;
      gap: 8px;
      box-shadow: 0 8px 20px rgba(248, 34, 73, 0.32);
      transition: all 0.2s ease;
    }

    .btn-add-primary:hover {
      background: var(--dr-accent-hover);
      color: #ffffff;
      transform: translateY(-1px);
    }

    /* Stat Cards */
    .stats-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
      gap: 16px;
      margin-bottom: 24px;
    }

    .stat-card {
      background: #ffffff;
      border: 1px solid var(--dr-border);
      border-radius: 16px;
      padding: 18px 20px;
      display: flex;
      align-items: center;
      gap: 14px;
      box-shadow: 0 4px 14px rgba(14, 27, 77, 0.04);
    }

    .stat-icon {
      width: 46px;
      height: 46px;
      border-radius: 12px;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 20px;
      flex-shrink: 0;
    }

    .stat-icon.red {
      background: rgba(248, 34, 73, 0.12);
      color: var(--dr-accent);
    }

    .stat-icon.navy {
      background: rgba(14, 27, 77, 0.1);
      color: var(--dr-navy);
    }

    .stat-icon.green {
      background: rgba(16, 185, 129, 0.12);
      color: #059669;
    }

    .stat-value {
      font-family: "Raleway", sans-serif;
      font-size: 22px;
      font-weight: 800;
      color: var(--dr-navy);
      line-height: 1.1;
    }

    .stat-caption {
      font-size: 12.5px;
      color: #6b7280;
      margin-top: 2px;
    }

    /* Data Panel */
    .data-panel {
      background: #ffffff;
      border: 1px solid var(--dr-border);
      border-radius: 18px;
      box-shadow: 0 8px 24px rgba(14, 27, 77, 0.05);
      overflow: hidden;
    }

    .data-toolbar {
      padding: 18px 22px;
      border-bottom: 1px solid var(--dr-border);
      display: flex;
      flex-wrap: wrap;
      align-items: center;
      justify-content: space-between;
      gap: 12px;
    }

    .search-wrap {
      position: relative;
      flex: 1;
      min-width: 240px;
      max-width: 400px;
    }

    .search-wrap i.bi-search {
      position: absolute;
      left: 13px;
      top: 50%;
      transform: translateY(-50%);
      color: #9ca3af;
    }

    .search-wrap input {
      padding: 9px 34px 9px 38px;
      border-radius: 11px;
      border: 1px solid var(--dr-border);
      font-size: 13.5px;
    }

    .search-wrap input:focus {
      border-color: var(--dr-accent);
      box-shadow: 0 0 0 3px rgba(248, 34, 73, 0.12);
    }

    .clear-input-btn {
      position: absolute;
      right: 10px;
      top: 50%;
      transform: translateY(-50%);
      border: none;
      background: none;
      color: #9ca3af;
      cursor: pointer;
    }

    .toolbar-actions {
      display: flex;
      align-items: center;
      gap: 8px;
    }

    .view-switcher {
      display: inline-flex;
      background: #f1f5f9;
      padding: 4px;
      border-radius: 11px;
      gap: 4px;
    }

    .view-btn {
      border: none;
      background: transparent;
      color: #64748b;
      font-size: 13px;
      font-weight: 600;
      padding: 6px 12px;
      border-radius: 8px;
      display: inline-flex;
      align-items: center;
      gap: 5px;
      cursor: pointer;
      transition: all 0.15s ease;
    }

    .view-btn.active {
      background: #ffffff;
      color: var(--dr-navy);
      box-shadow: 0 2px 6px rgba(0, 0, 0, 0.08);
    }

    .btn-refresh {
      border: 1px solid var(--dr-border);
      background: #ffffff;
      color: var(--dr-navy);
      border-radius: 11px;
      padding: 8px 12px;
      font-size: 13px;
      font-weight: 600;
      display: inline-flex;
      align-items: center;
      gap: 6px;
      cursor: pointer;
    }

    .btn-refresh:hover {
      background: #f8fafc;
    }

    .spin {
      animation: spinAnim 0.8s linear infinite;
    }

    @keyframes spinAnim {
      to { transform: rotate(360deg); }
    }

    /* Modern Table */
    .table-modern {
      margin: 0;
      vertical-align: middle;
    }

    .table-modern thead th {
      background: #f8fafc;
      color: #475569;
      font-size: 11.5px;
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: 0.6px;
      padding: 13px 18px;
      border-bottom: 1px solid var(--dr-border);
      white-space: nowrap;
    }

    .table-modern tbody td {
      padding: 14px 18px;
      font-size: 13.5px;
      border-bottom: 1px solid #f1f5f9;
    }

    .table-modern tbody tr:hover {
      background: rgba(14, 27, 77, 0.02);
    }

    .coord-pill {
      display: inline-flex;
      align-items: center;
      gap: 5px;
      font-family: ui-monospace, SFMono-Regular, Menlo, monospace;
      font-size: 12px;
      background: #f1f5f9;
      color: var(--dr-navy);
      padding: 4px 9px;
      border-radius: 8px;
    }

    .thumb-btn {
      padding: 0;
      border: 2px solid #e2e8f0;
      border-radius: 10px;
      overflow: hidden;
      width: 56px;
      height: 56px;
      background: #f8fafc;
      cursor: zoom-in;
      transition: transform 0.15s ease, border-color 0.15s ease;
    }

    .thumb-btn:hover {
      transform: scale(1.06);
      border-color: var(--dr-accent);
    }

    .thumb-btn img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      display: block;
    }

    .action-group {
      display: inline-flex;
      gap: 6px;
    }

    .btn-icon {
      width: 34px;
      height: 34px;
      border-radius: 9px;
      border: 1px solid transparent;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      font-size: 14px;
      cursor: pointer;
      transition: all 0.15s ease;
      text-decoration: none;
    }

    .btn-icon.map-link {
      background: rgba(14, 27, 77, 0.08);
      color: var(--dr-navy);
    }

    .btn-icon.map-link:hover {
      background: var(--dr-navy);
      color: #ffffff;
    }

    .btn-icon.edit {
      background: rgba(245, 158, 11, 0.14);
      color: #b45309;
    }

    .btn-icon.edit:hover {
      background: #f59e0b;
      color: #ffffff;
    }

    .btn-icon.delete {
      background: rgba(248, 34, 73, 0.12);
      color: var(--dr-accent);
    }

    .btn-icon.delete:hover {
      background: var(--dr-accent);
      color: #ffffff;
    }

    /* Card Grid View */
    .cards-grid {
      padding: 20px;
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
      gap: 16px;
    }

    .loc-card {
      border: 1px solid var(--dr-border);
      border-radius: 16px;
      overflow: hidden;
      background: #ffffff;
      display: flex;
      flex-direction: column;
      transition: transform 0.18s ease, box-shadow 0.18s ease;
    }

    .loc-card:hover {
      transform: translateY(-2px);
      box-shadow: 0 10px 24px rgba(14, 27, 77, 0.09);
    }

    .loc-card-img {
      height: 155px;
      background: #e2e8f0;
      position: relative;
      cursor: zoom-in;
      overflow: hidden;
    }

    .loc-card-img img {
      width: 100%;
      height: 100%;
      object-fit: cover;
    }

    .loc-card-body {
      padding: 14px 16px;
      flex: 1;
      display: flex;
      flex-direction: column;
    }

    .loc-card-title {
      font-family: "Raleway", sans-serif;
      font-size: 15.5px;
      font-weight: 800;
      color: var(--dr-navy);
      margin: 0 0 6px;
    }

    .loc-card-addr {
      font-size: 12.5px;
      color: #64748b;
      margin: 0 0 12px;
      flex: 1;
    }

    .loc-card-footer {
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding-top: 10px;
      border-top: 1px solid #f1f5f9;
    }

    /* Modals */
    .modal-content {
      border: none;
      border-radius: 18px;
      overflow: hidden;
      box-shadow: 0 20px 50px rgba(0, 8, 32, 0.25);
    }

    .modal-header {
      background: var(--dr-navy);
      color: #ffffff;
      border-bottom: none;
      padding: 16px 22px;
    }

    .modal-header .btn-close {
      filter: invert(1) grayscale(100%) brightness(200%);
    }

    .preview-box {
      border: 1px dashed #cbd5e1;
      border-radius: 12px;
      padding: 10px;
      text-align: center;
      background: #f8fafc;
    }

    .preview-box img {
      max-height: 160px;
      border-radius: 8px;
      object-fit: cover;
    }

    /* Toast Container */
    .toast-container {
      z-index: 1080;
    }

    .empty-panel {
      padding: 48px 20px;
      text-align: center;
      color: #64748b;
    }
  </style>
</head>

<body class="kelola-page">
  <!-- Header -->
  <div id="app-navbar"></div>
  <script src="assets/js/layout.js"></script>
  <script>renderNavbar();</script>

  <main class="kelola-main">
    <!-- Hero Header -->
    <section class="page-hero">
      <div>
        <span class="hero-badge"><i class="bi bi-shield-lock-fill"></i> Panel Admin SIG</span>
        <h1 class="hero-title">Kelola Titik Rawan Kecelakaan</h1>
        <p class="hero-subtitle">Tambah, perbarui, atau hapus koordinat daerah rawan kecelakaan di Kota Pekanbaru.</p>
      </div>
      <div class="d-flex gap-2">
        <a href="peta.html" class="btn btn-outline-light rounded-3 px-3 d-inline-flex align-items-center gap-2">
          <i class="bi bi-map"></i> Lihat Peta
        </a>
        <button type="button" class="btn-add-primary" data-bs-toggle="modal" data-bs-target="#modalTambah">
          <i class="bi bi-plus-circle-fill"></i> Tambah Titik
        </button>
      </div>
    </section>

    <!-- Summary Stats -->
    <section class="stats-grid" aria-label="Ringkasan Data">
      <div class="stat-card">
        <div class="stat-icon red"><i class="bi bi-exclamation-triangle-fill"></i></div>
        <div>
          <div class="stat-value" id="stat-total">0</div>
          <div class="stat-caption">Total Titik Rawan</div>
        </div>
      </div>
      <div class="stat-card">
        <div class="stat-icon navy"><i class="bi bi-funnel-fill"></i></div>
        <div>
          <div class="stat-value" id="stat-filtered">0</div>
          <div class="stat-caption">Ditampilkan Saat Ini</div>
        </div>
      </div>
      <div class="stat-card">
        <div class="stat-icon green"><i class="bi bi-camera-fill"></i></div>
        <div>
          <div class="stat-value" id="stat-photos">0</div>
          <div class="stat-caption">Memiliki Foto Lokasi</div>
        </div>
      </div>
    </section>

    <!-- Data Panel -->
    <section class="data-panel">
      <div class="data-toolbar">
        <div class="search-wrap">
          <i class="bi bi-search"></i>
          <input type="text" id="searchInput" class="form-control" placeholder="Cari nama tempat atau alamat..." autocomplete="off">
          <button type="button" id="clearSearch" class="clear-input-btn d-none" aria-label="Hapus pencarian">
            <i class="bi bi-x-circle-fill"></i>
          </button>
        </div>

        <div class="toolbar-actions">
          <div class="view-switcher" role="group" aria-label="Pilih tampilan">
            <button type="button" class="view-btn active" data-view="table">
              <i class="bi bi-table"></i> Tabel
            </button>
            <button type="button" class="view-btn" data-view="grid">
              <i class="bi bi-grid-3x3-gap-fill"></i> Kartu
            </button>
          </div>
          <button type="button" id="btnRefresh" class="btn-refresh" title="Muat ulang data">
            <i class="bi bi-arrow-clockwise"></i>
            <span class="d-none d-sm-inline">Refresh</span>
          </button>
        </div>
      </div>

      <!-- Table View -->
      <div id="tableView" class="table-responsive">
        <table class="table table-modern align-middle">
          <thead>
            <tr>
              <th>No</th>
              <th>Nama Tempat</th>
              <th>Koordinat (X, Y)</th>
              <th>Alamat</th>
              <th>Foto</th>
              <th class="text-end">Aksi</th>
            </tr>
          </thead>
          <tbody id="data-table-body">
            <tr>
              <td colspan="6" class="text-center py-5 text-muted">
                <div class="spinner-border spinner-border-sm text-danger me-2" role="status"></div>
                Memuat data titik rawan...
              </td>
            </tr>
          </tbody>
        </table>
      </div>

      <!-- Grid View -->
      <div id="gridView" class="cards-grid d-none"></div>
    </section>
  </main>

  <!-- Modal Tambah -->
  <div class="modal fade" id="modalTambah" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title fw-bold"><i class="bi bi-plus-circle me-2"></i>Tambah Titik Rawan</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body p-4">
          <form id="formTambahTitik" enctype="multipart/form-data">
            <div class="mb-3">
              <label for="Nama_Tempa" class="form-label fw-semibold">Nama Tempat</label>
              <input type="text" class="form-control" id="Nama_Tempa" placeholder="Contoh: Simpang 4 SKA" required>
            </div>
            <div class="row g-2 mb-3">
              <div class="col-6">
                <label for="X" class="form-label fw-semibold">Koordinat X (Longitude)</label>
                <input type="text" class="form-control" id="X" placeholder="101.418..." required>
              </div>
              <div class="col-6">
                <label for="Y" class="form-label fw-semibold">Koordinat Y (Latitude)</label>
                <input type="text" class="form-control" id="Y" placeholder="0.500..." required>
              </div>
            </div>
            <div class="mb-3">
              <label for="alamat" class="form-label fw-semibold">Alamat Lengkap</label>
              <textarea class="form-control" id="alamat" rows="2" placeholder="Masukkan alamat lokasi" required></textarea>
            </div>
            <div class="mb-3">
              <label for="kecamatan" class="form-label fw-semibold">Kecamatan</label>
              <input type="text" class="form-control" id="kecamatan" placeholder="Contoh: Tampan" value="-" required>
            </div>
            <div class="mb-3">
              <label for="foto" class="form-label fw-semibold">Foto Lokasi</label>
              <input type="file" class="form-control" id="foto" accept="image/*" required>
            </div>
            <div id="addPreviewWrap" class="preview-box d-none">
              <img id="addPreviewImg" src="" alt="Preview Foto">
            </div>
          </form>
        </div>
        <div class="modal-footer border-0 pt-0 px-4 pb-4">
          <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-danger px-4" form="formTambahTitik" id="btnSubmitAdd">
            <i class="bi bi-check-lg me-1"></i> Simpan Data
          </button>
        </div>
      </div>
    </div>
  </div>

  <!-- Modal Update -->
  <div class="modal fade" id="modalUpdate" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title fw-bold"><i class="bi bi-pencil-square me-2"></i>Edit Titik Rawan</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body p-4">
          <form id="editForm" enctype="multipart/form-data">
            <div class="mb-3">
              <label for="editNama_Tempa" class="form-label fw-semibold">Nama Tempat</label>
              <input type="text" class="form-control" id="editNama_Tempa" name="Nama_Tempa" required>
            </div>
            <div class="row g-2 mb-3">
              <div class="col-6">
                <label for="editX" class="form-label fw-semibold">Koordinat X (Longitude)</label>
                <input type="text" class="form-control" id="editX" name="X" required>
              </div>
              <div class="col-6">
                <label for="editY" class="form-label fw-semibold">Koordinat Y (Latitude)</label>
                <input type="text" class="form-control" id="editY" name="Y" required>
              </div>
            </div>
            <div class="mb-3">
              <label for="editAlamat" class="form-label fw-semibold">Alamat Lengkap</label>
              <textarea class="form-control" id="editAlamat" rows="2" name="Alamat" required></textarea>
            </div>
            <div class="mb-3">
              <label for="editKecamatan" class="form-label fw-semibold">Kecamatan</label>
              <input type="text" class="form-control" id="editKecamatan" name="kecamatan" value="-" required>
            </div>
            <div class="mb-3">
              <label for="editFoto" class="form-label fw-semibold">Ganti Foto (Opsional)</label>
              <input type="file" class="form-control" id="editFoto" name="foto" accept="image/*">
            </div>
            <div class="preview-box" id="editPreviewWrap">
              <small class="d-block text-muted mb-2">Preview Foto</small>
              <img id="currentImage" src="" alt="Foto Lokasi">
            </div>
          </form>
        </div>
        <div class="modal-footer border-0 pt-0 px-4 pb-4">
          <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-warning text-dark fw-semibold px-4" form="editForm" id="btnSubmitEdit">
            <i class="bi bi-save me-1"></i> Simpan Perubahan
          </button>
        </div>
      </div>
    </div>
  </div>

  <!-- Modal Konfirmasi Hapus -->
  <div class="modal fade" id="modalDelete" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-sm">
      <div class="modal-content">
        <div class="modal-body p-4 text-center">
          <div class="mb-3 text-danger fs-1"><i class="bi bi-trash3-fill"></i></div>
          <h5 class="fw-bold mb-2">Hapus Data?</h5>
          <p class="text-muted small mb-4">Lokasi <strong id="deleteTargetName">-</strong> akan dihapus permanen.</p>
          <div class="d-flex gap-2 justify-content-center">
            <button type="button" class="btn btn-light px-3" data-bs-dismiss="modal">Batal</button>
            <button type="button" class="btn btn-danger px-3" id="confirmDeleteBtn">Ya, Hapus</button>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Modal Preview Gambar (Lightbox) -->
  <div class="modal fade" id="modalPreview" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
      <div class="modal-content bg-dark text-white">
        <div class="modal-header border-0 bg-dark">
          <h6 class="modal-title fw-bold" id="previewModalTitle">Foto Lokasi</h6>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body p-0 text-center bg-black">
          <img id="previewModalImg" src="" alt="Foto Lokasi" class="img-fluid" style="max-height: 75vh;">
        </div>
      </div>
    </div>
  </div>

  <!-- Modal Konfirmasi Logout -->
  <div class="modal fade" id="modalLogout" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-sm">
      <div class="modal-content">
        <div class="modal-body p-4 text-center">
          <div class="mb-3 text-danger fs-1"><i class="bi bi-box-arrow-right"></i></div>
          <h5 class="fw-bold mb-2">Keluar dari Admin?</h5>
          <p class="text-muted small mb-4">Sesi login Anda akan diakhiri dan Anda akan diarahkan ke halaman login.</p>
          <div class="d-flex gap-2 justify-content-center">
            <button type="button" class="btn btn-light px-3" data-bs-dismiss="modal">Batal</button>
            <button type="button" class="btn btn-danger px-3" id="confirmLogoutBtn">Ya, Logout</button>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Toast Notification -->
  <div class="toast-container position-fixed bottom-0 end-0 p-3">
    <div id="liveToast" class="toast align-items-center border-0" role="alert" aria-live="assertive" aria-atomic="true">
      <div class="d-flex">
        <div class="toast-body fw-semibold" id="toastMessage"></div>
        <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
      </div>
    </div>
  </div>

  <div id="app-footer"></div>
  <script>renderFooter();</script>

  <script src="assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
  <script>
    // Auth guard
    if (localStorage.getItem("loggedIn") !== "true") {
      window.location.href = "login.php";
    }

    function handleLoginLogout(event) {
      if (event) event.preventDefault();
      if (localStorage.getItem("loggedIn") === "true") {
        bootstrap.Modal.getOrCreateInstance(document.getElementById("modalLogout")).show();
      } else {
        window.location.href = "login.php";
      }
    }

    document.getElementById("confirmLogoutBtn").addEventListener("click", function () {
      this.disabled = true;
      this.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span>Keluar...';
      localStorage.removeItem("loggedIn");
      setTimeout(() => {
        window.location.href = "login.php?logout=1";
      }, 450);
    });

    let allLocations = [];
    let currentView = "table";
    let pendingDeleteId = null;

    const toastEl = document.getElementById("liveToast");
    const toastMsgEl = document.getElementById("toastMessage");
    const toastInstance = new bootstrap.Toast(toastEl, { delay: 3000 });

    function showToast(message, type = "success") {
      toastEl.className = `toast align-items-center text-white border-0 bg-${type === "error" ? "danger" : "success"}`;
      toastMsgEl.textContent = message;
      toastInstance.show();
    }

    function escapeHtml(text) {
      const div = document.createElement("div");
      div.textContent = text ?? "";
      return div.innerHTML;
    }

    function openImageModal(src, title) {
      if (!src) return;
      document.getElementById("previewModalImg").src = src;
      document.getElementById("previewModalTitle").textContent = title || "Foto Lokasi";
      new bootstrap.Modal(document.getElementById("modalPreview")).show();
    }

    function updateStats(filtered) {
      document.getElementById("stat-total").textContent = allLocations.length;
      document.getElementById("stat-filtered").textContent = filtered.length;
      const withPhotos = allLocations.filter((item) => Boolean(item.properties?.Foto)).length;
      document.getElementById("stat-photos").textContent = withPhotos;
    }

    function openEditModal(item) {
      const props = item.properties || {};
      const coords = item.geometry?.coordinates || [0, 0];

      document.getElementById("editNama_Tempa").value = props.Nama_Tempa || "";
      document.getElementById("editX").value = coords[0] ?? "";
      document.getElementById("editY").value = coords[1] ?? "";
      document.getElementById("editAlamat").value = props.Alamat || "";
      document.getElementById("editKecamatan").value = props.kecamatan || "-";
      document.getElementById("editFoto").value = "";

      const imgEl = document.getElementById("currentImage");
      const wrapEl = document.getElementById("editPreviewWrap");
      if (props.Foto) {
        imgEl.src = props.Foto;
        wrapEl.classList.remove("d-none");
      } else {
        imgEl.src = "";
        wrapEl.classList.add("d-none");
      }

      const modalEl = document.getElementById("modalUpdate");
      const modal = bootstrap.Modal.getOrCreateInstance(modalEl);
      modal.show();

      const form = document.getElementById("editForm");
      form.onsubmit = function (event) {
        event.preventDefault();
        const submitBtn = document.getElementById("btnSubmitEdit");
        submitBtn.disabled = true;

        const formData = new FormData();
        formData.append("Nama_Tempa", document.getElementById("editNama_Tempa").value);
        formData.append("X", document.getElementById("editX").value);
        formData.append("Y", document.getElementById("editY").value);
        formData.append("Alamat", document.getElementById("editAlamat").value);
        formData.append("kecamatan", document.getElementById("editKecamatan").value || "-");

        const fileInput = document.getElementById("editFoto");
        if (fileInput.files[0]) {
          formData.append("foto", fileInput.files[0]);
        }

        fetch(`./get_data.php?id=${encodeURIComponent(props.id)}`, {
          method: "POST",
          body: formData,
        })
          .then((res) => res.json())
          .then((data) => {
            if (data.success) {
              modal.hide();
              showToast("Data berhasil diperbarui");
              loadLocations();
            } else {
              showToast(data.error || "Gagal memperbarui data", "error");
            }
          })
          .catch(() => showToast("Terjadi kesalahan jaringan", "error"))
          .finally(() => {
            submitBtn.disabled = false;
          });
      };
    }

    function openDeleteModal(item) {
      pendingDeleteId = item.properties?.id;
      document.getElementById("deleteTargetName").textContent = item.properties?.Nama_Tempa || "ini";
      bootstrap.Modal.getOrCreateInstance(document.getElementById("modalDelete")).show();
    }

    document.getElementById("confirmDeleteBtn").addEventListener("click", function () {
      if (pendingDeleteId === null || pendingDeleteId === undefined) return;
      const btn = this;
      btn.disabled = true;

      fetch(`./get_data.php?id=${encodeURIComponent(pendingDeleteId)}`, {
        method: "DELETE",
        headers: { "Content-Type": "application/json" },
      })
        .then((res) => res.json())
        .then((data) => {
          bootstrap.Modal.getOrCreateInstance(document.getElementById("modalDelete")).hide();
          if (data.success) {
            showToast("Data berhasil dihapus");
            loadLocations();
          } else {
            showToast(data.error || "Gagal menghapus data", "error");
          }
        })
        .catch(() => showToast("Terjadi kesalahan saat menghapus", "error"))
        .finally(() => {
          btn.disabled = false;
          pendingDeleteId = null;
        });
    });

    function renderLocations() {
      const query = document.getElementById("searchInput").value.trim().toLowerCase();
      const filtered = allLocations.filter((item) => {
        const nama = (item.properties?.Nama_Tempa || "").toLowerCase();
        const alamat = (item.properties?.Alamat || "").toLowerCase();
        return !query || nama.includes(query) || alamat.includes(query);
      });

      updateStats(filtered);

      const tbody = document.getElementById("data-table-body");
      const gridEl = document.getElementById("gridView");
      tbody.innerHTML = "";
      gridEl.innerHTML = "";

      if (filtered.length === 0) {
        tbody.innerHTML = `
          <tr>
            <td colspan="6" class="empty-panel">
              <i class="bi bi-search fs-3 d-block mb-2"></i>
              Tidak ada data yang sesuai dengan pencarian.
            </td>
          </tr>`;
        gridEl.innerHTML = `
          <div class="empty-panel w-100" style="grid-column: 1 / -1;">
            <i class="bi bi-search fs-3 d-block mb-2"></i>
            Tidak ada data yang sesuai dengan pencarian.
          </div>`;
        return;
      }

      filtered.forEach((item, idx) => {
        const props = item.properties || {};
        const coords = item.geometry?.coordinates || [0, 0];
        const lon = Number(coords[0]).toFixed(5);
        const lat = Number(coords[1]).toFixed(5);
        const gmapsUrl = `https://www.google.com/maps?q=${coords[1]},${coords[0]}`;
        const foto = props.Foto || "";
        const nama = props.Nama_Tempa || "Tanpa Nama";
        const alamat = props.Alamat || "-";

        // Table Row
        const tr = document.createElement("tr");
        tr.innerHTML = `
          <td class="fw-semibold text-muted">${idx + 1}</td>
          <td class="fw-bold text-dark">${escapeHtml(nama)}</td>
          <td><span class="coord-pill"><i class="bi bi-geo-alt text-danger"></i> ${lon}, ${lat}</span></td>
          <td style="max-width: 320px;">${escapeHtml(alamat)}</td>
          <td>
            ${
              foto
                ? `<button type="button" class="thumb-btn" title="Perbesar foto">
                    <img src="${escapeHtml(foto)}" alt="${escapeHtml(nama)}" loading="lazy">
                  </button>`
                : `<span class="badge bg-light text-secondary">Tidak ada</span>`
            }
          </td>
          <td class="text-end">
            <div class="action-group">
              <a href="${gmapsUrl}" target="_blank" rel="noopener noreferrer" class="btn-icon map-link" title="Buka di Google Maps">
                <i class="bi bi-map"></i>
              </a>
              <button type="button" class="btn-icon edit" title="Edit data">
                <i class="bi bi-pencil-fill"></i>
              </button>
              <button type="button" class="btn-icon delete" title="Hapus data">
                <i class="bi bi-trash-fill"></i>
              </button>
            </div>
          </td>
        `;

        const thumb = tr.querySelector(".thumb-btn");
        if (thumb) thumb.addEventListener("click", () => openImageModal(foto, nama));
        tr.querySelector(".edit").addEventListener("click", () => openEditModal(item));
        tr.querySelector(".delete").addEventListener("click", () => openDeleteModal(item));
        tbody.appendChild(tr);

        // Card Item
        const card = document.createElement("div");
        card.className = "loc-card";
        card.innerHTML = `
          <div class="loc-card-img">
            ${
              foto
                ? `<img src="${escapeHtml(foto)}" alt="${escapeHtml(nama)}" loading="lazy">`
                : `<div class="d-flex h-100 align-items-center justify-content-center text-muted"><i class="bi bi-image fs-2"></i></div>`
            }
          </div>
          <div class="loc-card-body">
            <h5 class="loc-card-title">${escapeHtml(nama)}</h5>
            <p class="loc-card-addr">${escapeHtml(alamat)}</p>
            <div class="loc-card-footer">
              <span class="coord-pill">${lon}, ${lat}</span>
              <div class="action-group">
                <a href="${gmapsUrl}" target="_blank" rel="noopener noreferrer" class="btn-icon map-link" title="Google Maps">
                  <i class="bi bi-map"></i>
                </a>
                <button type="button" class="btn-icon edit" title="Edit">
                  <i class="bi bi-pencil-fill"></i>
                </button>
                <button type="button" class="btn-icon delete" title="Hapus">
                  <i class="bi bi-trash-fill"></i>
                </button>
              </div>
            </div>
          </div>
        `;
        if (foto) {
          card.querySelector(".loc-card-img").addEventListener("click", () => openImageModal(foto, nama));
        }
        card.querySelector(".edit").addEventListener("click", () => openEditModal(item));
        card.querySelector(".delete").addEventListener("click", () => openDeleteModal(item));
        gridEl.appendChild(card);
      });
    }

    function loadLocations() {
      const refreshIcon = document.querySelector("#btnRefresh i");
      refreshIcon.classList.add("spin");

      fetch("./get_data.php")
        .then((res) => res.json())
        .then((data) => {
          allLocations = data.features || [];
          renderLocations();
        })
        .catch(() => {
          showToast("Gagal memuat data dari server", "error");
        })
        .finally(() => {
          refreshIcon.classList.remove("spin");
        });
    }

    // Search & Clear
    const searchInput = document.getElementById("searchInput");
    const clearSearch = document.getElementById("clearSearch");

    searchInput.addEventListener("input", () => {
      clearSearch.classList.toggle("d-none", searchInput.value.length === 0);
      renderLocations();
    });

    clearSearch.addEventListener("click", () => {
      searchInput.value = "";
      clearSearch.classList.add("d-none");
      renderLocations();
      searchInput.focus();
    });

    // View Switcher (Table / Grid)
    document.querySelectorAll(".view-btn").forEach((btn) => {
      btn.addEventListener("click", () => {
        currentView = btn.dataset.view;
        document.querySelectorAll(".view-btn").forEach((b) => b.classList.remove("active"));
        btn.classList.add("active");
        document.getElementById("tableView").classList.toggle("d-none", currentView !== "table");
        document.getElementById("gridView").classList.toggle("d-none", currentView !== "grid");
      });
    });

    document.getElementById("btnRefresh").addEventListener("click", loadLocations);

    // Live Image Previews
    document.getElementById("foto").addEventListener("change", function () {
      const wrap = document.getElementById("addPreviewWrap");
      const img = document.getElementById("addPreviewImg");
      if (this.files[0]) {
        img.src = URL.createObjectURL(this.files[0]);
        wrap.classList.remove("d-none");
      } else {
        wrap.classList.add("d-none");
      }
    });

    document.getElementById("editFoto").addEventListener("change", function () {
      if (this.files[0]) {
        document.getElementById("currentImage").src = URL.createObjectURL(this.files[0]);
        document.getElementById("editPreviewWrap").classList.remove("d-none");
      }
    });

    // Add Form Submit
    document.getElementById("formTambahTitik").addEventListener("submit", function (event) {
      event.preventDefault();
      const submitBtn = document.getElementById("btnSubmitAdd");
      submitBtn.disabled = true;

      const formData = new FormData();
      formData.append("Nama_Tempa", document.getElementById("Nama_Tempa").value);
      formData.append("X", document.getElementById("X").value);
      formData.append("Y", document.getElementById("Y").value);
      formData.append("alamat", document.getElementById("alamat").value);
      formData.append("kecamatan", document.getElementById("kecamatan").value || "-");
      formData.append("foto", document.getElementById("foto").files[0]);

      fetch("./get_data.php", {
        method: "POST",
        body: formData,
      })
        .then((res) => res.json())
        .then((data) => {
          if (data.success) {
            bootstrap.Modal.getOrCreateInstance(document.getElementById("modalTambah")).hide();
            this.reset();
            document.getElementById("addPreviewWrap").classList.add("d-none");
            showToast("Data berhasil ditambahkan");
            loadLocations();
          } else {
            showToast(data.error || "Gagal menambahkan data", "error");
          }
        })
        .catch(() => showToast("Terjadi kesalahan saat menyimpan", "error"))
        .finally(() => {
          submitBtn.disabled = false;
        });
    });

    // Initial load
    document.addEventListener("DOMContentLoaded", loadLocations);
  </script>
</body>

</html>
