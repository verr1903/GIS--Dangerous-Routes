# Dangerous Routes — Web GIS Peta Rawan Kecelakaan Kota Pekanbaru

Aplikasi **Sistem Informasi Geografis (SIG)** berbasis web untuk memetakan, menganalisis, dan mengelola titik-titik rawan kecelakaan lalu lintas di Kota Pekanbaru, Provinsi Riau.

---

## Fitur Utama

### 1. Peta Interaktif & Analisis SIG (`peta.html`)
- **Spotlight Boundary Pekanbaru**: Poligon batas administratif Kota Pekanbaru (`data/kab_riau.json`) dengan *inverse spotlight mask* yang memfokuskan tampilan hanya pada wilayah Pekanbaru.
- **Smart Routing ("Rute Alternatif Teraman")**: Mengambil rute jalan raya aktual (termasuk rute alternatif) dari **OSRM API**, menghitung skor risiko berdasarkan kedekatan dengan titik rawan, dan merekomendasikan rute teraman secara otomatis.
- **Heatmap & Marker Clustering**: Visualisasi kepadatan titik rawan (`ol/layer/Heatmap`) dan pengelompokan marker otomatis (`ol/source/Cluster`).
- **Filter Kerawanan & Pencarian**: Filter marker berdasarkan tingkat kerawanan (**Tinggi**, **Sedang**, **Rendah**) dan pencarian nama lokasi/alamat/kecamatan secara real-time.
- **Lokasi Saya & Titik Terdekat**: Mendeteksi posisi pengguna via Geolocation API dan menghitung jarak ke titik rawan terdekat.
- **Shareable Deep Link**: Setiap popup lokasi memiliki tombol **Salin Link** (`peta.html?id=...`) yang langsung memfokuskan peta ke titik tersebut.
- **Basemap Switcher**: Pilihan tampilan peta **Jalan (OSM)**, **Satelit (Esri)**, dan **Mode Gelap**.

### 2. Partisipasi Publik — Usulkan Titik Rawan (`index.html` & `peta.html`)
- Pengunjung dapat melaporkan titik rawan baru lengkap dengan **Map Picker** dan **Reverse Geocoding (OpenStreetMap Nominatim)** untuk mengisi alamat & kecamatan secara otomatis.
- Usulan masuk ke tabel `usulan_rawan` dengan status `pending` untuk ditinjau admin.

### 3. Dashboard Admin (`kelola.php`)
- **Autentikasi Sesi PHP + CSRF Protection**: Login aman menggunakan `password_verify()`, `$_SESSION`, *prepared statements*, dan validasi token `X-CSRF-Token` pada seluruh mutasi data.
- **Dashboard Statistik**: Grafik distribusi tingkat kerawanan & sebaran per kecamatan (**Chart.js**).
- **CRUD dengan Map Picker (Leaflet)**: Tambah/edit koordinat langsung dengan klik peta + auto-fill alamat.
- **Approval Usulan Masyarakat**: Admin dapat menerima (**Terima** — otomatis masuk ke peta publik) atau menolak (**Tolak**) laporan warga.
- **Export Data**: Unduh dataset langsung ke format **CSV** atau **GeoJSON**.

---

## Tech Stack

- **Frontend Peta & UI**: OpenLayers, Leaflet (Mini Picker), Chart.js, Bootstrap 5, Vite
- **Routing & Geocoding**: OSRM Public API, OpenStreetMap Nominatim
- **Backend & Database**: PHP 8+, MySQL / MariaDB (`mysqli` prepared statements)

---

## Cara Instalasi Lokal (Laragon + Vite)

1. **Clone / salin folder proyek** ke direktori web server (misal `C:\laragon\www\kelompok1-app`).
2. **Import Database**:
   - Buat database MySQL bernama `dangerous_routes`.
   - Import file `dangerous_routes.sql`.
3. **Konfigurasi Database**:
   - Salin `config.example.php` menjadi `config.php` dan sesuaikan host/user/password jika berbeda.
4. **Install Dependensi & Jalankan**:
   ```bash
   npm install
   npm start
   ```
5. Pastikan **Apache** dan **MySQL** di Laragon aktif, lalu buka `http://localhost:5173` (atau `http://localhost:5174` jika port 5173 sudah terpakai).

### Akun Demo Admin
- **Username**: `admin`
- **Password**: `admin123`

---

## Struktur File Penting

```text
kelompok1-app/
├── index.html            # Landing page + Live Stats + Form Usulan
├── peta.html             # Peta interaktif + Cek Rute + Usulan
├── main.js               # Logika OpenLayers, OSRM, Heatmap, Cluster
├── style.css             # Styling glassmorphic halaman peta
├── kelola.php            # Dashboard admin, grafik, CRUD, approval usulan
├── login.php             # Halaman login admin (PHP Session)
├── auth.php              # Endpoint login/logout
├── get_data.php          # REST/GeoJSON API titik rawan
├── usulan.php            # API usulan masyarakat
├── db.php                # Koneksi MySQL, helper CSRF & upload aman
├── config.example.php    # Template konfigurasi database
├── dangerous_routes.sql  # Dump database lengkap (kecelakaan, users, usulan_rawan)
└── assets/js/layout.js   # Komponen Navbar & Footer terpusat
```
