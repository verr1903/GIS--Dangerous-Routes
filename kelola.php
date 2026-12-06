<?php
require_once __DIR__ . '/db.php';
if (empty($_SESSION['admin_id'])) {
  header('Location: login.php');
  exit;
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <meta name="csrf-token" content="<?= htmlspecialchars(getCsrfToken()) ?>">
  <title>Dangerous Routes | Kelola Data</title>

  <link href="assets/img/favicon.svg" rel="icon" type="image/svg+xml">
  <link href="assets/img/apple-touch-icon.png" rel="apple-touch-icon">

  <link href="https://fonts.googleapis.com" rel="preconnect">
  <link href="https://fonts.gstatic.com" rel="preconnect" crossorigin>
  <link
    href="https://fonts.googleapis.com/css2?family=Raleway:wght@500;600;700;800&family=Roboto:wght@400;500;700&display=swap"
    rel="stylesheet">

  <link href="assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
  <link href="assets/css/main.css" rel="stylesheet">
  <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />

  <style>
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

    .page-hero {
      background: linear-gradient(135deg, var(--dr-dark) 0%, var(--dr-navy) 100%);
      color: #ffffff;
      border-radius: 20px;
      padding: 24px 28px;
      margin-bottom: 22px;
      box-shadow: 0 14px 32px rgba(14, 27, 77, 0.18);
      display: flex;
      flex-wrap: wrap;
      align-items: center;
      justify-content: space-between;
      gap: 16px;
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
      font-size: 25px;
      font-weight: 800;
      margin: 0 0 4px;
      color: #ffffff;
    }

    .hero-subtitle {
      margin: 0;
      font-size: 13.5px;
      color: rgba(255, 255, 255, 0.78);
    }

    .btn-add-primary {
      background: var(--dr-accent);
      border: none;
      color: #ffffff;
      font-weight: 600;
      font-size: 13.5px;
      padding: 10px 18px;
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

    .stats-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(210px, 1fr));
      gap: 14px;
      margin-bottom: 22px;
    }

    .stat-card {
      background: #ffffff;
      border: 1px solid var(--dr-border);
      border-radius: 16px;
      padding: 16px 18px;
      display: flex;
      align-items: center;
      gap: 14px;
      box-shadow: 0 4px 14px rgba(14, 27, 77, 0.04);
    }

    .stat-icon {
      width: 44px;
      height: 44px;
      border-radius: 12px;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 19px;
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

    .stat-icon.amber {
      background: rgba(245, 158, 11, 0.15);
      color: #b45309;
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
      font-size: 12px;
      color: #6b7280;
      margin-top: 2px;
    }

    /* Charts Row */
    .charts-grid {
      display: grid;
      grid-template-columns: 1fr 1.6fr;
      gap: 16px;
      margin-bottom: 22px;
    }

    .chart-card {
      background: #ffffff;
      border: 1px solid var(--dr-border);
      border-radius: 16px;
      padding: 18px 20px;
      box-shadow: 0 4px 14px rgba(14, 27, 77, 0.04);
    }

    .chart-card h6 {
      font-family: "Raleway", sans-serif;
      font-weight: 800;
      color: var(--dr-navy);
      font-size: 14px;
      margin-bottom: 12px;
    }

    /* Tabs */
    .kelola-tabs {
      display: flex;
      gap: 8px;
      margin-bottom: 16px;
      flex-wrap: wrap;
    }

    .kelola-tab-btn {
      border: 1px solid var(--dr-border);
      background: #ffffff;
      color: #475569;
      font-weight: 700;
      font-size: 13.5px;
      padding: 10px 18px;
      border-radius: 12px;
      display: inline-flex;
      align-items: center;
      gap: 8px;
      cursor: pointer;
      transition: all 0.18s ease;
    }

    .kelola-tab-btn.active {
      background: var(--dr-navy);
      color: #ffffff;
      border-color: var(--dr-navy);
    }

    .data-panel {
      background: #ffffff;
      border: 1px solid var(--dr-border);
      border-radius: 18px;
      box-shadow: 0 8px 24px rgba(14, 27, 77, 0.05);
      overflow: hidden;
    }

    .data-toolbar {
      padding: 16px 20px;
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
      min-width: 220px;
      max-width: 360px;
    }

    .search-wrap i.bi-search {
      position: absolute;
      left: 13px;
      top: 50%;
      transform: translateY(-50%);
      color: #9ca3af;
    }

    .search-wrap input {
      padding: 8px 34px 8px 38px;
      border-radius: 11px;
      border: 1px solid var(--dr-border);
      font-size: 13.5px;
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
      flex-wrap: wrap;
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
      font-size: 12.5px;
      font-weight: 600;
      padding: 6px 11px;
      border-radius: 8px;
      display: inline-flex;
      align-items: center;
      gap: 5px;
      cursor: pointer;
    }

    .view-btn.active {
      background: #ffffff;
      color: var(--dr-navy);
      box-shadow: 0 2px 6px rgba(0, 0, 0, 0.08);
    }

    .btn-toolbar {
      border: 1px solid var(--dr-border);
      background: #ffffff;
      color: var(--dr-navy);
      border-radius: 10px;
      padding: 7px 12px;
      font-size: 12.5px;
      font-weight: 600;
      display: inline-flex;
      align-items: center;
      gap: 5px;
      cursor: pointer;
    }

    .btn-toolbar:hover {
      background: #f8fafc;
    }

    .table-modern {
      margin: 0;
      vertical-align: middle;
    }


    .table-modern thead th {
      background: #f8fafc;
      color: #475569;
      font-size: 11px;
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: 0.6px;
      padding: 12px 16px;
      border-bottom: 1px solid var(--dr-border);
      white-space: nowrap;
    }

    .table-modern tbody td {
      padding: 13px 16px;
      font-size: 13px;
      border-bottom: 1px solid #f1f5f9;
    }

    .coord-pill {
      display: inline-flex;
      align-items: center;
      gap: 5px;
      font-family: ui-monospace, SFMono-Regular, Menlo, monospace;
      font-size: 11.5px;
      background: #f1f5f9;
      color: var(--dr-navy);
      padding: 4px 8px;
      border-radius: 8px;
    }

    .sev-badge {
      display: inline-block;
      font-size: 11px;
      font-weight: 700;
      padding: 3px 9px;
      border-radius: 999px;
    }

    .sev-Tinggi {
      background: rgba(248, 34, 73, 0.14);
      color: #d81b3e;
    }

    .sev-Sedang {
      background: rgba(245, 158, 11, 0.16);
      color: #b45309;
    }

    .sev-Rendah {
      background: rgba(16, 185, 129, 0.16);
      color: #047857;
    }

    .thumb-btn {
      padding: 0;
      border: 2px solid #e2e8f0;
      border-radius: 10px;
      overflow: hidden;
      width: 52px;
      height: 52px;
      background: #f8fafc;
      cursor: zoom-in;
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
      width: 32px;
      height: 32px;
      border-radius: 9px;
      border: none;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      font-size: 13.5px;
      cursor: pointer;
      text-decoration: none;
      transition: all 0.15s ease;
    }

    .btn-icon.map-link {
      background: rgba(14, 27, 77, 0.08);
      color: var(--dr-navy);
    }

    .btn-icon.map-link:hover {
      background: var(--dr-navy);
      color: #fff;
    }

    .btn-icon.edit {
      background: rgba(245, 158, 11, 0.15);
      color: #b45309;
    }

    .btn-icon.edit:hover {
      background: #f59e0b;
      color: #fff;
    }

    .btn-icon.delete {
      background: rgba(248, 34, 73, 0.12);
      color: var(--dr-accent);
    }

    .btn-icon.delete:hover {
      background: var(--dr-accent);
      color: #fff;
    }

    .cards-grid {
      padding: 18px;
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(270px, 1fr));
      gap: 14px;
    }

    .loc-card {
      border: 1px solid var(--dr-border);
      border-radius: 16px;
      overflow: hidden;
      background: #ffffff;
      display: flex;
      flex-direction: column;
    }

    .loc-card-img {
      height: 145px;
      background: #e2e8f0;
      cursor: zoom-in;
      overflow: hidden;
    }

    .loc-card-img img {
      width: 100%;
      height: 100%;
      object-fit: cover;
    }

    .loc-card-body {
      padding: 14px;
      flex: 1;
      display: flex;
      flex-direction: column;
    }

    .loc-card-title {
      font-family: "Raleway", sans-serif;
      font-size: 15px;
      font-weight: 800;
      color: var(--dr-navy);
      margin: 0 0 6px;
    }

    .loc-card-addr {
      font-size: 12px;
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

    .mini-picker {
      width: 100%;
      height: 230px;
      border-radius: 12px;
      border: 1px solid var(--dr-border);
      z-index: 1;
    }

    .modal-content {
      border: none;
      border-radius: 18px;
      overflow: hidden;
    }

    .modal-header {
      background: var(--dr-navy);
      color: #ffffff;
      border-bottom: none;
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
      max-height: 130px;
      border-radius: 8px;
      object-fit: cover;
    }

    @media (max-width: 991.98px) {
      .charts-grid {
        grid-template-columns: 1fr;
      }
    }
  </style>
</head>

<body class="kelola-page">
  <div id="app-navbar"></div>
  <script src="assets/js/layout.js"></script>
  <script>
    renderNavbar();
  </script>

  <main class="kelola-main">
    <!-- Hero Header -->
    <section class="page-hero">
      <div>
        <span class="hero-badge"><i class="bi bi-shield-lock-fill"></i> Admin: <?= htmlspecialchars($_SESSION['admin_username'] ?? 'admin') ?></span>
        <h1 class="hero-title">Kelola Titik Rawan &amp; Usulan Masyarakat</h1>
        <p class="hero-subtitle">Kelola data kecelakaan, tinjau usulan warga, ekspor dataset, dan pantau statistik wilayah Pekanbaru.</p>
      </div>
      <div class="d-flex gap-2 flex-wrap">
        <a href="peta.html" class="btn btn-outline-light rounded-3 px-3 d-inline-flex align-items-center gap-2">
          <i class="bi bi-map"></i> Lihat Peta
        </a>
        <button type="button" class="btn-add-primary" id="btnOpenAddModal">
          <i class="bi bi-plus-circle-fill"></i> Tambah Titik
        </button>
      </div>
    </section>

    <!-- Summary Stats -->
    <section class="stats-grid px-3 rounded-3" aria-label="Ringkasan Data">
      <div class="stat-card">
        <div class="stat-icon red"><i class="bi bi-exclamation-triangle-fill"></i></div>
        <div>
          <div class="stat-value" id="stat-total">0</div>
          <div class="stat-caption">Total Titik Rawan</div>
        </div>
      </div>
      <div class="stat-card">
        <div class="stat-icon amber"><i class="bi bi-inbox-fill"></i></div>
        <div>
          <div class="stat-value" id="stat-pending">0</div>
          <div class="stat-caption">Usulan Menunggu Review</div>
        </div>
      </div>
      <div class="stat-card">
        <div class="stat-icon navy"><i class="bi bi-shield-exclamation"></i></div>
        <div>
          <div class="stat-value" id="stat-high">0</div>
          <div class="stat-caption">Kerawanan Tinggi</div>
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

    <!-- Charts Dashboard -->
    <section class="charts-grid px-3 rounded-3" aria-label="Statistik Data">
      <div class="chart-card">
        <h6><i class="bi bi-pie-chart-fill text-danger me-2"></i>Distribusi Tingkat Kerawanan</h6>
        <div style="height: 190px;"><canvas id="severityChart"></canvas></div>
      </div>
      <div class="chart-card">
        <h6><i class="bi bi-bar-chart-fill text-primary me-2"></i>Sebaran Titik per Kecamatan</h6>
        <div style="height: 190px;"><canvas id="kecamatanChart"></canvas></div>
      </div>
    </section>

    <!-- Main Tabs -->
    <div class="kelola-tabs">
      <button type="button" class="kelola-tab-btn active" data-tab="locations">
        <i class="bi bi-geo-alt-fill"></i> Data Titik Rawan
      </button>
      <button type="button" class="kelola-tab-btn" data-tab="proposals">
        <i class="bi bi-inbox-fill"></i> Usulan Masyarakat
        <span class="badge bg-danger rounded-pill" id="tab-pending-badge">0</span>
      </button>
    </div>

    <!-- Tab 1: Data Titik Rawan -->
    <section id="tabLocations" class="data-panel">
      <div class="data-toolbar">
        <div class="search-wrap">
          <i class="bi bi-search"></i>
          <input type="text" id="searchInput" class="form-control" placeholder="Cari nama, alamat, atau kecamatan..." autocomplete="off">
          <button type="button" id="clearSearch" class="clear-input-btn d-none" aria-label="Hapus pencarian">
            <i class="bi bi-x-circle-fill"></i>
          </button>
        </div>

        <div class="toolbar-actions">
          <select id="severityFilter" class="form-select form-select-sm rounded-3" style="width: auto;">
            <option value="all">Semua Tingkat</option>
            <option value="Tinggi">Tinggi</option>
            <option value="Sedang">Sedang</option>
            <option value="Rendah">Rendah</option>
          </select>

          <div class="view-switcher">
            <button type="button" class="view-btn active" data-view="table"><i class="bi bi-table"></i> Tabel</button>
            <button type="button" class="view-btn" data-view="grid"><i class="bi bi-grid-3x3-gap-fill"></i> Kartu</button>
          </div>

          <button type="button" id="btnExportCsv" class="btn-toolbar" title="Unduh CSV">
            <i class="bi bi-filetype-csv text-success"></i> CSV
          </button>
          <button type="button" id="btnExportGeoJson" class="btn-toolbar" title="Unduh GeoJSON">
            <i class="bi bi-filetype-json text-primary"></i> GeoJSON
          </button>
        </div>
      </div>

      <div id="tableView" class="table-responsive px-2">
        <table class="table table-modern align-middle">
          <thead>
            <tr>
              <th>No</th>
              <th>Nama Tempat</th>
              <th>Tingkat</th>
              <th>Kecamatan</th>
              <th>Koordinat (X, Y)</th>
              <th>Alamat</th>
              <th>Foto</th>
              <th class="text-end">Aksi</th>
            </tr>
          </thead>
          <tbody id="data-table-body"></tbody>
        </table>
      </div>

      <div id="gridView" class="cards-grid d-none"></div>
    </section>

    <!-- Tab 2: Usulan Masyarakat -->
    <section id="tabProposals" class="data-panel d-none">
      <div class="data-toolbar">
        <div class="fw-bold text-dark"><i class="bi bi-people-fill text-danger me-2"></i>Daftar Usulan Titik Rawan dari Pengunjung</div>
        <button type="button" id="btnRefreshProposals" class="btn-toolbar">
          <i class="bi bi-arrow-clockwise"></i> Refresh Usulan
        </button>
      </div>
      <div class="table-responsive">
        <table class="table table-modern align-middle">
          <thead>
            <tr>
              <th>No</th>
              <th>Lokasi &amp; Pengusul</th>
              <th>Tingkat</th>
              <th>Koordinat</th>
              <th>Alamat &amp; Keterangan</th>
              <th>Foto</th>
              <th>Status</th>
              <th class="text-end">Aksi Admin</th>
            </tr>
          </thead>
          <tbody id="proposals-table-body"></tbody>
        </table>
      </div>
    </section>
  </main>

  <!-- Modal Tambah -->
  <div class="modal fade" id="modalTambah" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title fw-bold"><i class="bi bi-plus-circle me-2"></i>Tambah Titik Rawan</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body p-4">
          <form id="formTambahTitik" enctype="multipart/form-data">
            <div class="row g-3">
              <div class="col-md-6">
                <div class="mb-2">
                  <label class="form-label small fw-semibold">Nama Tempat *</label>
                  <input type="text" class="form-control form-control-sm" id="Nama_Tempa" placeholder="Contoh: Simpang 4 SKA" required>
                </div>
                <div class="row g-2 mb-2">
                  <div class="col-6">
                    <label class="form-label small fw-semibold">Tingkat Kerawanan</label>
                    <select class="form-select form-select-sm" id="tingkat_rawan">
                      <option value="Tinggi">Tinggi</option>
                      <option value="Sedang" selected>Sedang</option>
                      <option value="Rendah">Rendah</option>
                    </select>
                  </div>
                  <div class="col-6">
                    <label class="form-label small fw-semibold">Kecamatan</label>
                    <input type="text" class="form-control form-control-sm" id="kecamatan" placeholder="Contoh: Tampan" value="-">
                  </div>
                </div>
                <div class="mb-2">
                  <label class="form-label small fw-semibold">Alamat Lengkap *</label>
                  <textarea class="form-control form-control-sm" id="alamat" rows="2" placeholder="Masukkan alamat lokasi" required></textarea>
                </div>
                <div class="mb-2">
                  <label class="form-label small fw-semibold">Foto Lokasi</label>
                  <input type="file" class="form-control form-control-sm" id="foto" accept="image/*">
                </div>
                <div id="addPreviewWrap" class="preview-box d-none">
                  <img id="addPreviewImg" src="" alt="Preview Foto">
                </div>
              </div>
              <div class="col-md-6">
                <label class="form-label small fw-semibold">Klik Peta untuk Pilih Koordinat *</label>
                <div id="addMiniMap" class="mini-picker mb-2"></div>
                <div class="row g-2">
                  <div class="col-6">
                    <label class="form-label small fw-semibold mb-0">Longitude (X)</label>
                    <input type="text" class="form-control form-control-sm" id="X" placeholder="101.418..." required>
                  </div>
                  <div class="col-6">
                    <label class="form-label small fw-semibold mb-0">Latitude (Y)</label>
                    <input type="text" class="form-control form-control-sm" id="Y" placeholder="0.500..." required>
                  </div>
                </div>
              </div>
            </div>
          </form>
        </div>
        <div class="modal-footer border-0 pt-0 px-4 pb-4">
          <button type="button" class="btn btn-light btn-sm px-3" data-bs-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-danger btn-sm px-4 fw-semibold" form="formTambahTitik" id="btnSubmitAdd">
            <i class="bi bi-check-lg me-1"></i> Simpan Data
          </button>
        </div>
      </div>
    </div>
  </div>

  <!-- Modal Update -->
  <div class="modal fade" id="modalUpdate" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title fw-bold"><i class="bi bi-pencil-square me-2"></i>Edit Titik Rawan</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body p-4">
          <form id="editForm" enctype="multipart/form-data">
            <div class="row g-3">
              <div class="col-md-6">
                <div class="mb-2">
                  <label class="form-label small fw-semibold">Nama Tempat *</label>
                  <input type="text" class="form-control form-control-sm" id="editNama_Tempa" required>
                </div>
                <div class="row g-2 mb-2">
                  <div class="col-6">
                    <label class="form-label small fw-semibold">Tingkat Kerawanan</label>
                    <select class="form-select form-select-sm" id="editTingkatRawan">
                      <option value="Tinggi">Tinggi</option>
                      <option value="Sedang">Sedang</option>
                      <option value="Rendah">Rendah</option>
                    </select>
                  </div>
                  <div class="col-6">
                    <label class="form-label small fw-semibold">Kecamatan</label>
                    <input type="text" class="form-control form-control-sm" id="editKecamatan" value="-">
                  </div>
                </div>
                <div class="mb-2">
                  <label class="form-label small fw-semibold">Alamat Lengkap *</label>
                  <textarea class="form-control form-control-sm" id="editAlamat" rows="2" required></textarea>
                </div>
                <div class="mb-2">
                  <label class="form-label small fw-semibold">Ganti Foto (Opsional)</label>
                  <input type="file" class="form-control form-control-sm" id="editFoto" accept="image/*">
                </div>
                <div class="preview-box" id="editPreviewWrap">
                  <img id="currentImage" src="" alt="Foto Lokasi">
                </div>
              </div>
              <div class="col-md-6">
                <label class="form-label small fw-semibold">Klik Peta untuk Ubah Koordinat *</label>
                <div id="editMiniMap" class="mini-picker mb-2"></div>
                <div class="row g-2">
                  <div class="col-6">
                    <label class="form-label small fw-semibold mb-0">Longitude (X)</label>
                    <input type="text" class="form-control form-control-sm" id="editX" required>
                  </div>
                  <div class="col-6">
                    <label class="form-label small fw-semibold mb-0">Latitude (Y)</label>
                    <input type="text" class="form-control form-control-sm" id="editY" required>
                  </div>
                </div>
              </div>
            </div>
          </form>
        </div>
        <div class="modal-footer border-0 pt-0 px-4 pb-4">
          <button type="button" class="btn btn-light btn-sm px-3" data-bs-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-warning btn-sm text-dark fw-semibold px-4" form="editForm" id="btnSubmitEdit">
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

  <!-- Modal Preview Gambar -->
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

  <!-- Toast -->
  <div class="toast-container position-fixed bottom-0 end-0 p-3" style="z-index: 1080;">
    <div id="liveToast" class="toast align-items-center border-0" role="alert" aria-live="assertive" aria-atomic="true">
      <div class="d-flex">
        <div class="toast-body fw-semibold" id="toastMessage"></div>
        <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
      </div>
    </div>
  </div>

  <div id="app-footer"></div>
  <script>
    renderFooter();
  </script>

  <script src="assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
  <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
  <script>
    let allLocations = [];
    let allProposals = [];
    let currentView = "table";
    let pendingDeleteId = null;
    let severityChart = null;
    let kecamatanChart = null;
    let addPickerMap = null,
      addPickerMarker = null;
    let editPickerMap = null,
      editPickerMarker = null;

    // Auto-attach CSRF token on same-origin mutation requests
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content || "";
    const origFetch = window.fetch.bind(window);
    window.fetch = (input, init = {}) => {
      const url = typeof input === "string" ? input : input?.url || "";
      const method = (init.method || "GET").toUpperCase();
      if (url.startsWith("./") && (method === "POST" || method === "DELETE")) {
        const headers = new Headers(init.headers || {});
        if (csrfToken) headers.set("X-CSRF-Token", csrfToken);
        init = { ...init, headers };
      }
      return origFetch(input, init);
    };

    const toastEl = document.getElementById("liveToast");
    const toastMsgEl = document.getElementById("toastMessage");
    const toastInstance = new bootstrap.Toast(toastEl, {
      delay: 3000
    });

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
      bootstrap.Modal.getOrCreateInstance(document.getElementById("modalPreview")).show();
    }

    function reverseGeocode(lat, lon, alamatEl, kecEl) {
      if (!alamatEl) return;
      const prevPh = alamatEl.placeholder;
      alamatEl.placeholder = "Mengambil alamat otomatis...";
      fetch(`https://nominatim.openstreetmap.org/reverse?format=jsonv2&lat=${lat}&lon=${lon}&accept-language=id`)
        .then(r => (r.ok ? r.json() : null))
        .then(data => {
          if (!data) return;
          if (data.display_name) alamatEl.value = data.display_name;
          const addr = data.address || {};
          const kec = addr.city_district || addr.suburb || addr.municipality || addr.town || "";
          if (kec && kecEl) {
            kecEl.value = kec.replace(/^(Kecamatan|Kec\.?)\s+/i, "").trim();
          }
        })
        .catch(() => {})
        .finally(() => { alamatEl.placeholder = prevPh; });
    }

    // Mini Map Picker Helper (Leaflet)
    function initLeafletPicker(containerId, mapRef, markerRef, lat, lon, onPick) {
      const center = [lat || 0.5094, lon || 101.4454];
      if (!mapRef) {
        mapRef = L.map(containerId).setView(center, 13);
        L.tileLayer("https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png", {
          attribution: "© OSM"
        }).addTo(mapRef);
        mapRef.on("click", (e) => {
          const {
            lat: cLat,
            lng: cLon
          } = e.latlng;
          if (!markerRef) {
            markerRef = L.marker([cLat, cLon]).addTo(mapRef);
          } else {
            markerRef.setLatLng([cLat, cLon]);
          }
          onPick(cLon.toFixed(6), cLat.toFixed(6));
        });
      } else {
        mapRef.setView(center, lat && lon ? 15 : 13);
      }

      if (lat && lon) {
        if (!markerRef) markerRef = L.marker([lat, lon]).addTo(mapRef);
        else markerRef.setLatLng([lat, lon]);
      }

      setTimeout(() => mapRef.invalidateSize(), 250);
      return {
        mapRef,
        markerRef
      };
    }

    function updateStatsAndCharts() {
      document.getElementById("stat-total").textContent = allLocations.length;
      document.getElementById("stat-high").textContent = allLocations.filter(i => i.properties?.tingkat_rawan === "Tinggi").length;
      document.getElementById("stat-photos").textContent = allLocations.filter(i => Boolean(i.properties?.Foto)).length;
      const pendingCount = allProposals.filter(p => p.status === "pending").length;
      document.getElementById("stat-pending").textContent = pendingCount;
      document.getElementById("tab-pending-badge").textContent = pendingCount;

      const sevCounts = {
        Tinggi: 0,
        Sedang: 0,
        Rendah: 0
      };
      const kecCounts = {};
      allLocations.forEach((item) => {
        const lvl = item.properties?.tingkat_rawan || "Sedang";
        sevCounts[lvl] = (sevCounts[lvl] || 0) + 1;
        const kec = item.properties?.kecamatan && item.properties.kecamatan !== "-" ? item.properties.kecamatan : "Belum Diisi";
        kecCounts[kec] = (kecCounts[kec] || 0) + 1;
      });

      if (severityChart) severityChart.destroy();
      severityChart = new Chart(document.getElementById("severityChart"), {
        type: "doughnut",
        data: {
          labels: ["Tinggi", "Sedang", "Rendah"],
          datasets: [{
            data: [sevCounts.Tinggi, sevCounts.Sedang, sevCounts.Rendah],
            backgroundColor: ["#f82249", "#f59e0b", "#10b981"],
            borderWidth: 0
          }]
        },
        options: {
          responsive: true,
          maintainAspectRatio: false,
          plugins: {
            legend: {
              position: "right"
            }
          }
        }
      });

      const sortedKec = Object.entries(kecCounts).sort((a, b) => b[1] - a[1]).slice(0, 7);
      if (kecamatanChart) kecamatanChart.destroy();
      kecamatanChart = new Chart(document.getElementById("kecamatanChart"), {
        type: "bar",
        data: {
          labels: sortedKec.map(k => k[0]),
          datasets: [{
            label: "Jumlah Titik",
            data: sortedKec.map(k => k[1]),
            backgroundColor: "#0e1b4d",
            borderRadius: 6
          }]
        },
        options: {
          responsive: true,
          maintainAspectRatio: false,
          plugins: {
            legend: {
              display: false
            }
          },
          scales: {
            y: {
              beginAtZero: true,
              ticks: {
                precision: 0
              }
            }
          }
        }
      });
    }

    function openEditModal(item) {
      const props = item.properties || {};
      const coords = item.geometry?.coordinates || [101.4454, 0.5094];

      document.getElementById("editNama_Tempa").value = props.Nama_Tempa || "";
      document.getElementById("editX").value = coords[0] ?? "";
      document.getElementById("editY").value = coords[1] ?? "";
      document.getElementById("editAlamat").value = props.Alamat || "";
      document.getElementById("editKecamatan").value = props.kecamatan || "-";
      document.getElementById("editTingkatRawan").value = props.tingkat_rawan || "Sedang";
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

      const modal = bootstrap.Modal.getOrCreateInstance(document.getElementById("modalUpdate"));
      modal.show();

      const res = initLeafletPicker("editMiniMap", editPickerMap, editPickerMarker, Number(coords[1]), Number(coords[0]), (x, y) => {
        document.getElementById("editX").value = x;
        document.getElementById("editY").value = y;
        reverseGeocode(y, x, document.getElementById("editAlamat"), document.getElementById("editKecamatan"));
      });
      editPickerMap = res.mapRef;
      editPickerMarker = res.markerRef;

      document.getElementById("editForm").onsubmit = function(event) {
        event.preventDefault();
        const btn = document.getElementById("btnSubmitEdit");
        btn.disabled = true;

        const fd = new FormData();
        fd.append("Nama_Tempa", document.getElementById("editNama_Tempa").value);
        fd.append("X", document.getElementById("editX").value);
        fd.append("Y", document.getElementById("editY").value);
        fd.append("Alamat", document.getElementById("editAlamat").value);
        fd.append("kecamatan", document.getElementById("editKecamatan").value || "-");
        fd.append("tingkat_rawan", document.getElementById("editTingkatRawan").value);
        const fileInput = document.getElementById("editFoto");
        if (fileInput.files[0]) fd.append("foto", fileInput.files[0]);

        fetch(`./get_data.php?id=${encodeURIComponent(props.id)}`, {
            method: "POST",
            body: fd
          })
          .then(r => r.json())
          .then(data => {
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
            btn.disabled = false;
          });
      };
    }

    function openDeleteModal(item) {
      pendingDeleteId = item.properties?.id;
      document.getElementById("deleteTargetName").textContent = item.properties?.Nama_Tempa || "ini";
      bootstrap.Modal.getOrCreateInstance(document.getElementById("modalDelete")).show();
    }

    document.getElementById("confirmDeleteBtn").addEventListener("click", function() {
      if (pendingDeleteId === null || pendingDeleteId === undefined) return;
      this.disabled = true;
      fetch(`./get_data.php?id=${encodeURIComponent(pendingDeleteId)}`, {
          method: "DELETE"
        })
        .then(r => r.json())
        .then(data => {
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
          this.disabled = false;
          pendingDeleteId = null;
        });
    });

    function renderLocations() {
      const query = document.getElementById("searchInput").value.trim().toLowerCase();
      const sevFilter = document.getElementById("severityFilter").value;
      const filtered = allLocations.filter((item) => {
        const nama = (item.properties?.Nama_Tempa || "").toLowerCase();
        const alamat = (item.properties?.Alamat || "").toLowerCase();
        const kec = (item.properties?.kecamatan || "").toLowerCase();
        const tingkat = item.properties?.tingkat_rawan || "Sedang";
        return (!query || nama.includes(query) || alamat.includes(query) || kec.includes(query)) &&
          (sevFilter === "all" || tingkat === sevFilter);
      });

      const tbody = document.getElementById("data-table-body");
      const gridEl = document.getElementById("gridView");
      tbody.innerHTML = "";
      gridEl.innerHTML = "";

      if (filtered.length === 0) {
        tbody.innerHTML = `<tr><td colspan="8" class="text-center py-5 text-muted">Tidak ada data yang cocok.</td></tr>`;
        gridEl.innerHTML = `<div class="text-center py-5 text-muted" style="grid-column: 1 / -1;">Tidak ada data yang cocok.</div>`;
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
        const kec = props.kecamatan || "-";
        const tingkat = props.tingkat_rawan || "Sedang";

        const tr = document.createElement("tr");
        tr.innerHTML = `
          <td class="fw-semibold text-muted">${idx + 1}</td>
          <td class="fw-bold text-dark">${escapeHtml(nama)}</td>
          <td><span class="sev-badge sev-${escapeHtml(tingkat)}">${escapeHtml(tingkat)}</span></td>
          <td>${escapeHtml(kec)}</td>
          <td><span class="coord-pill">${lon}, ${lat}</span></td>
          <td style="max-width: 260px;">${escapeHtml(alamat)}</td>
          <td>${foto ? `<button type="button" class="thumb-btn"><img src="${escapeHtml(foto)}" alt="${escapeHtml(nama)}" loading="lazy"></button>` : `<span class="badge bg-light text-secondary">-</span>`}</td>
          <td class="text-end">
            <div class="action-group">
              <a href="${gmapsUrl}" target="_blank" rel="noopener noreferrer" class="btn-icon map-link" title="Google Maps"><i class="bi bi-map"></i></a>
              <button type="button" class="btn-icon edit" title="Edit"><i class="bi bi-pencil-fill"></i></button>
              <button type="button" class="btn-icon delete" title="Hapus"><i class="bi bi-trash-fill"></i></button>
            </div>
          </td>
        `;
        tr.querySelector(".thumb-btn")?.addEventListener("click", () => openImageModal(foto, nama));
        tr.querySelector(".edit").addEventListener("click", () => openEditModal(item));
        tr.querySelector(".delete").addEventListener("click", () => openDeleteModal(item));
        tbody.appendChild(tr);

        const card = document.createElement("div");
        card.className = "loc-card";
        card.innerHTML = `
          <div class="loc-card-img">${foto ? `<img src="${escapeHtml(foto)}" alt="${escapeHtml(nama)}" loading="lazy">` : `<div class="d-flex h-100 align-items-center justify-content-center text-muted"><i class="bi bi-image fs-2"></i></div>`}</div>
          <div class="loc-card-body">
            <div class="d-flex align-items-center justify-content-between gap-2 mb-1">
              <h5 class="loc-card-title mb-0">${escapeHtml(nama)}</h5>
              <span class="sev-badge sev-${escapeHtml(tingkat)}">${escapeHtml(tingkat)}</span>
            </div>
            <p class="loc-card-addr">${escapeHtml(alamat)} (${escapeHtml(kec)})</p>
            <div class="loc-card-footer">
              <span class="coord-pill">${lon}, ${lat}</span>
              <div class="action-group">
                <a href="${gmapsUrl}" target="_blank" rel="noopener noreferrer" class="btn-icon map-link"><i class="bi bi-map"></i></a>
                <button type="button" class="btn-icon edit"><i class="bi bi-pencil-fill"></i></button>
                <button type="button" class="btn-icon delete"><i class="bi bi-trash-fill"></i></button>
              </div>
            </div>
          </div>
        `;
        if (foto) card.querySelector(".loc-card-img").addEventListener("click", () => openImageModal(foto, nama));
        card.querySelector(".edit").addEventListener("click", () => openEditModal(item));
        card.querySelector(".delete").addEventListener("click", () => openDeleteModal(item));
        gridEl.appendChild(card);
      });
    }

    function renderProposals() {
      const tbody = document.getElementById("proposals-table-body");
      tbody.innerHTML = "";

      if (allProposals.length === 0) {
        tbody.innerHTML = `<tr><td colspan="8" class="text-center py-5 text-muted">Belum ada usulan dari masyarakat.</td></tr>`;
        return;
      }

      allProposals.forEach((p, idx) => {
        const statusBadge = p.status === "approved" ?
          `<span class="badge bg-success">Disetujui</span>` :
          p.status === "rejected" ?
          `<span class="badge bg-secondary">Ditolak</span>` :
          `<span class="badge bg-warning text-dark">Pending</span>`;

        const tr = document.createElement("tr");
        tr.innerHTML = `
          <td class="text-muted fw-semibold">${idx + 1}</td>
          <td>
            <div class="fw-bold text-dark">${escapeHtml(p.Nama_Tempa)}</div>
            <small class="text-muted"><i class="bi bi-person me-1"></i>${escapeHtml(p.nama_pengusul)} • ${escapeHtml(p.kecamatan)}</small>
          </td>
          <td><span class="sev-badge sev-${escapeHtml(p.tingkat_rawan)}">${escapeHtml(p.tingkat_rawan)}</span></td>
          <td><span class="coord-pill">${Number(p.X).toFixed(5)}, ${Number(p.Y).toFixed(5)}</span></td>
          <td style="max-width: 260px;">
            <div>${escapeHtml(p.Alamat)}</div>
            ${p.keterangan ? `<small class="text-muted fst-italic">"${escapeHtml(p.keterangan)}"</small>` : ""}
          </td>
          <td>${p.Foto ? `<button type="button" class="thumb-btn"><img src="${escapeHtml(p.Foto)}" alt="Foto Usulan"></button>` : `-`}</td>
          <td>${statusBadge}</td>
          <td class="text-end">
            <div class="action-group">
              ${p.status === "pending" ? `
                <button type="button" class="btn btn-sm btn-success rounded-3 px-2 btn-approve" title="Setujui & tampilkan di peta"><i class="bi bi-check-lg"></i> Terima</button>
                <button type="button" class="btn btn-sm btn-outline-danger rounded-3 px-2 btn-reject" title="Tolak"><i class="bi bi-x-lg"></i></button>
              ` : ""}
              <button type="button" class="btn-icon delete btn-del-prop" title="Hapus usulan"><i class="bi bi-trash-fill"></i></button>
            </div>
          </td>
        `;

        tr.querySelector(".thumb-btn")?.addEventListener("click", () => openImageModal(p.Foto, p.Nama_Tempa));
        tr.querySelector(".btn-approve")?.addEventListener("click", () => handleProposalAction(p.id, "approve"));
        tr.querySelector(".btn-reject")?.addEventListener("click", () => handleProposalAction(p.id, "reject"));
        tr.querySelector(".btn-del-prop")?.addEventListener("click", () => deleteProposal(p.id));
        tbody.appendChild(tr);
      });
    }

    function handleProposalAction(id, action) {
      fetch("./usulan.php", {
          method: "POST",
          headers: {
            "Content-Type": "application/json"
          },
          body: JSON.stringify({
            id,
            action
          }),
        })
        .then(r => r.json())
        .then(data => {
          if (data.success) {
            showToast(data.message);
            loadLocations();
            loadProposals();
          } else {
            showToast(data.error || "Gagal memproses usulan", "error");
          }
        })
        .catch(() => showToast("Terjadi kesalahan jaringan", "error"));
    }

    function deleteProposal(id) {
      fetch(`./usulan.php?id=${encodeURIComponent(id)}`, {
          method: "DELETE"
        })
        .then(r => r.json())
        .then(data => {
          if (data.success) {
            showToast("Usulan dihapus");
            loadProposals();
          }
        });
    }

    function loadLocations() {
      fetch("./get_data.php")
        .then(r => r.json())
        .then(data => {
          allLocations = data.features || [];
          renderLocations();
          updateStatsAndCharts();
        })
        .catch(() => showToast("Gagal memuat data lokasi", "error"));
    }

    function loadProposals() {
      fetch("./usulan.php")
        .then(r => r.json())
        .then(data => {
          allProposals = data.items || [];
          renderProposals();
          updateStatsAndCharts();
        })
        .catch(() => {});
    }

    // Export CSV & GeoJSON
    document.getElementById("btnExportCsv").addEventListener("click", () => {
      const headers = ["id", "Nama_Tempa", "tingkat_rawan", "kecamatan", "X", "Y", "Alamat", "Foto"];
      const rows = allLocations.map(item => [
        item.properties.id,
        `"${(item.properties.Nama_Tempa || "").replace(/"/g, '""')}"`,
        item.properties.tingkat_rawan || "Sedang",
        `"${(item.properties.kecamatan || "-").replace(/"/g, '""')}"`,
        item.geometry.coordinates[0],
        item.geometry.coordinates[1],
        `"${(item.properties.Alamat || "").replace(/"/g, '""')}"`,
        item.properties.Foto || ""
      ].join(","));
      const blob = new Blob([
        [headers.join(","), ...rows].join("\n")
      ], {
        type: "text/csv;charset=utf-8;"
      });
      const url = URL.createObjectURL(blob);
      const a = document.createElement("a");
      a.href = url;
      a.download = "titik_rawan_pekanbaru.csv";
      a.click();
      URL.revokeObjectURL(url);
    });

    document.getElementById("btnExportGeoJson").addEventListener("click", () => {
      const blob = new Blob([JSON.stringify({
        type: "FeatureCollection",
        features: allLocations
      }, null, 2)], {
        type: "application/geo+json"
      });
      const url = URL.createObjectURL(blob);
      const a = document.createElement("a");
      a.href = url;
      a.download = "titik_rawan_pekanbaru.geojson";
      a.click();
      URL.revokeObjectURL(url);
    });

    // Tabs
    document.querySelectorAll(".kelola-tab-btn").forEach((btn) => {
      btn.addEventListener("click", () => {
        document.querySelectorAll(".kelola-tab-btn").forEach(b => b.classList.remove("active"));
        btn.classList.add("active");
        const tab = btn.dataset.tab;
        document.getElementById("tabLocations").classList.toggle("d-none", tab !== "locations");
        document.getElementById("tabProposals").classList.toggle("d-none", tab !== "proposals");
      });
    });

    // Search & View Switcher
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
    });
    document.getElementById("severityFilter").addEventListener("change", renderLocations);
    document.getElementById("btnRefreshProposals").addEventListener("click", loadProposals);

    document.querySelectorAll(".view-btn").forEach((btn) => {
      btn.addEventListener("click", () => {
        currentView = btn.dataset.view;
        document.querySelectorAll(".view-btn").forEach(b => b.classList.remove("active"));
        btn.classList.add("active");
        document.getElementById("tableView").classList.toggle("d-none", currentView !== "table");
        document.getElementById("gridView").classList.toggle("d-none", currentView !== "grid");
      });
    });

    // Add Modal + Mini Picker
    document.getElementById("btnOpenAddModal").addEventListener("click", () => {
      bootstrap.Modal.getOrCreateInstance(document.getElementById("modalTambah")).show();
      const res = initLeafletPicker("addMiniMap", addPickerMap, addPickerMarker, 0.5094, 101.4454, (x, y) => {
        document.getElementById("X").value = x;
        document.getElementById("Y").value = y;
        reverseGeocode(y, x, document.getElementById("alamat"), document.getElementById("kecamatan"));
      });
      addPickerMap = res.mapRef;
      addPickerMarker = res.markerRef;
    });

    document.getElementById("foto").addEventListener("change", function() {
      const wrap = document.getElementById("addPreviewWrap");
      if (this.files[0]) {
        document.getElementById("addPreviewImg").src = URL.createObjectURL(this.files[0]);
        wrap.classList.remove("d-none");
      } else wrap.classList.add("d-none");
    });

    document.getElementById("editFoto").addEventListener("change", function() {
      if (this.files[0]) {
        document.getElementById("currentImage").src = URL.createObjectURL(this.files[0]);
        document.getElementById("editPreviewWrap").classList.remove("d-none");
      }
    });

    document.getElementById("formTambahTitik").addEventListener("submit", function(event) {
      event.preventDefault();
      const btn = document.getElementById("btnSubmitAdd");
      btn.disabled = true;

      const fd = new FormData();
      fd.append("Nama_Tempa", document.getElementById("Nama_Tempa").value);
      fd.append("X", document.getElementById("X").value);
      fd.append("Y", document.getElementById("Y").value);
      fd.append("alamat", document.getElementById("alamat").value);
      fd.append("kecamatan", document.getElementById("kecamatan").value || "-");
      fd.append("tingkat_rawan", document.getElementById("tingkat_rawan").value);
      if (document.getElementById("foto").files[0]) fd.append("foto", document.getElementById("foto").files[0]);

      fetch("./get_data.php", {
          method: "POST",
          body: fd
        })
        .then(r => r.json())
        .then(data => {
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
          btn.disabled = false;
        });
    });

    document.addEventListener("DOMContentLoaded", () => {
      loadLocations();
      loadProposals();
    });
  </script>
</body>

</html>