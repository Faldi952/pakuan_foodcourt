# 🍽️ Pakuan Food Court Mart (FCP Mart) Management System

[![Laravel](https://img.shields.io/badge/Laravel-12.x-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)](https://laravel.com)
[![PHP](https://img.shields.io/badge/PHP-8.2+-777BB4?style=for-the-badge&logo=php&logoColor=white)](https://php.net)
[![TailwindCSS](https://img.shields.io/badge/Tailwind_CSS-3.x-38B2AC?style=for-the-badge&logo=tailwind-css&logoColor=white)](https://tailwindcss.com)
[![WebSockets](https://img.shields.io/badge/Laravel_Reverb-Real--Time-6366F1?style=for-the-badge&logo=socketdotio&logoColor=white)](https://laravel.com/docs/reverb)
[![AI Integration](https://img.shields.io/badge/Google_Gemini-AI_Chatbot-4285F4?style=for-the-badge&logo=google&logoColor=white)](https://ai.google.dev)

Sistem Informasi Manajemen Terpadu untuk operasional **Pakuan Food Court (FCP Mart)**. Aplikasi ini dirancang untuk mendigitalkan seluruh ekosistem food court, mulai dari pameran menu interaktif pengunjung, seleksi dan manajemen kontrak tenant, otomasi tagihan (invoicing), pemantauan okupansi denah, hingga asisten pintar berbasis AI (*Artificial Intelligence*).

---

## 📌 Daftar Isi
- [Arsitektur & Tinjauan Sistem](#-arsitektur--tinjauan-sistem)
- [Hak Akses & Peran Pengguna (RBAC)](#-hak-akses--peran-pengguna-rbac)
- [Modul & Fitur Utama](#-modul--fitur-utama)
- [Teknologi yang Digunakan](#-teknologi-yang-digunakan)
- [Persyaratan Sistem](#-persyaratan-sistem)
- [Panduan Instalasi & Konfigurasi](#-panduan-instalasi--konfigurasi)
- [Menjalankan Aplikasi](#-menjalankan-aplikasi)
- [Perintah Artisan Khusus (Scheduled Tasks)](#-perintah-artisan-khusus-scheduled-tasks)
- [Struktur Direktori Utama](#-struktur-direktori-utama)

---

## 🏗️ Arsitektur & Tinjauan Sistem

Sistem ini terbagi menjadi 3 (tiga) pilar portal utama:

```
+-----------------------------------------------------------------------------------+
|                        PAKUAN FOOD COURT MART (FCP MART)                         |
+-----------------------------------------------------------------------------------+
           |                                   |                                |
           v                                   v                                v
+----------------------+             +--------------------+            +--------------------+
|    PORTAL PUBLIK     |             |    PORTAL ADMIN    |            |   PORTAL TENANT    |
|   (Pengunjung/Umum)  |             |    (Manajemen)     |            | (Mitra Food Court) |
+----------------------+             +--------------------+            +--------------------+
| - Katalog & Rekomendasi Menu       | - Seleksi Proposal Calon Tenant | - Manajemen Menu Tenant
| - Denah Interaktif (Occupancy)     | - Kontrak Sewa Otomatis         | - Monitoring Invoices
| - Pengajuan Proposal Sewa          | - Generator Invoice Bulanan     | - Riwayat Pembayaran
| - Lelang Aset / Barang Tenant      | - Monitoring Pembayaran & Kasir | - Live Orders & Reverb
| - Layanan Komplain & Kerusakan     | - Denah Meja & QR Code Gen      +--------------------+
| - AI Assistant (Google Gemini)     | - Hak Akses Dinamis (RBAC)
+----------------------+             +--------------------+
```

---

## 👥 Hak Akses & Peran Pengguna (RBAC)

Aplikasi mengimplementasikan *Role-Based Access Control* (RBAC) yang terbagi menjadi beberapa tingkatan:

| Peran (Role) | Deskripsi & Wewenang |
| :--- | :--- |
| **Super Admin** | Akses penuh ke seluruh konfigurasi sistem, manajemen pengguna, modul perizinan (*feature permissions*), database, dan audit log. |
| **General Manager (GM)** | Memantau seluruh operasional, persetujuan akhir (*Approval*) proposal tenant, laporan keuangan komprehensif, dan surat keputusan. |
| **Marketing Officer (MO)** | Mengelola penerimaan calon tenant, verifikasi proposal sewa, kurasi menu rekomendasi, promosi event, dan interaksi publik. |
| **Supervisor (SPV)** | Pengawasan harian operasional di lapangan, monitoring komplain pengunjung, pencatatan kerusakan fasilitas (*maintenance*), dan sesi meja. |
| **Tenant** | Akun khusus mitra pengelola kios/booth untuk memantau tagihan sewa bulanan, utilitas, mengajukan update menu, dan melihat status kontrak. |

---

## ⚡ Modul & Fitur Utama

### 1. 🌐 Portal Publik & Pengunjung (`/`)
* **Landing Page Modern**: Desain *Botanical Deep Teal & Refreshing Tosca* yang bersih, responsif, dan elegan.
* **Katalog & Rekomendasi Menu (`/rekomendasi-menu`)**: Penjelajahan kuliner food court dengan filter kategori (*makanan, minuman, camilan*) dan pencarian cepat.
* **Denah Interaktif & Okupansi (`/denah`)**: Informasi ketersediaan slot booth/ruang sewa secara visual dan *real-time*.
* **Pengajuan Proposal Calon Tenant (`/pengajuan-proposal`)**: Form pendaftaran kemitraan daring lengkap dengan upload berkas proposal, rencana menu, dan kelengkapan identitas.
* **Lelang Barang Tenant (`/lelang`)**: Transparansi lelang aset barang tenant yang ditinggalkan sesuai kesepakatan berita acara.
* **Pusat Aduan & Saran (`/komplain`, `/laporan-kerusakan`)**: Form digital bagi pengunjung untuk menyampaikan feedback atau laporan fasilitas rusak secara langsung.
* **AI Chatbot Virtual Assistant**: Asisten virtual terintegrasi model Google Gemini untuk menjawab pertanyaan pengunjung seputar menu, jam operasional, denah, dan tata cara sewa tenant.

### 2. 🏢 Portal Manajemen & Administrasi (`/admin`)
* **Manajemen Proposal & Seleksi**:
  * Penerimaan berkas proposal masuk secara daring.
  * Alur seleksi berjenjang (*Review MO -> Approval GM -> Surat Keputusan*).
  * Pembuatan Berita Acara Masuk dan otomatisasi aktivasi tenant.
* **Kontrak Sewa & Tenant Lifecycle**:
  * Otomasi pencatatan tanggal mulai, durasi, dan masa berakhir sewa.
  * Status tenant (*Aktif, Masa Tenggang, Selesai, Keluar*).
  * Pembuatan akun login mandiri untuk tenant baru.
* **Manajemen Keuangan & Invoicing**:
  * Otomasi pembuatan invoice bulanan (*Sewa Tempat, Listrik, Air, Service Charge*).
  * Monitoring status pembayaran (*Lunas, Belum Bayar, Terlambat*).
  * Fitur Import & Export data pembayaran/invoice berbasis Excel (PhpSpreadsheet).
  * Cetak invoice & kuitansi resmi berformat PDF (DomPDF).
* **Fasilitas & Operasional Meja**:
  * Generator QR Code / Barcode untuk sesi meja makan.
  * Monitoring utilisasi meja makan dan laporan kerusakan fasilitas operasional.
* **Sistem Perizinan Dinamis (*Feature Permissions*)**:
  * Administrator dapat mengatur akses per tombol/menu bagi masing-masing role secara spesifik.

### 3. 🏪 Portal Tenant (`/tenant`)
* **Login Mandiri Mitra**: Autentikasi aman terpisah dari akun manajemen internal.
* **Dashboard Finansial Tenant**: Rekap tagihan aktif, tenggat waktu bayar, dan riwayat pelunasan.
* **Pengajuan Menu Baru**: Form pengajuan varian menu atau perubahan harga yang diteruskan ke admin untuk kurasi.

---

## 💻 Teknologi yang Digunakan

* **Backend Framework**: [Laravel 12](https://laravel.com)
* **Bahasa Pemrograman**: PHP 8.2+
* **Database**: MySQL / MariaDB (Mendukung SQLite untuk pengujian)
* **Frontend**: Blade Engine, [Tailwind CSS](https://tailwindcss.com), Alpine.js, Vite
* **Real-time WebSockets**: [Laravel Reverb](https://laravel.com/docs/reverb)
* **AI Model Engine**: Google Gemini API via REST API
* **PDF Engine**: [Barryvdh Laravel DomPDF](https://github.com/barryvdh/laravel-dompdf)
* **Excel Engine**: [PhpSpreadsheet](https://github.com/PHPOffice/PhpSpreadsheet)
* **Background Worker**: Laravel Queue System (Database / Redis Driver)

---

## ⚙️ Persyaratan Sistem

Pastikan lingkungan kerja (*server / local environment*) telah terpasang:
* **PHP** `>= 8.2` (dengan ekstensi: `pdo_mysql`, `mbstring`, `openssl`, `fileinfo`, `gd` / `imagick`)
* **Composer** `>= 2.x`
* **Node.js** `>= 18.x` & **NPM**
* **MySQL / MariaDB** `>= 8.0` / `>= 10.4`
* **Git**

---

## 🚀 Panduan Instalasi & Konfigurasi

### 1. Kloning Repositori
```bash
git clone https://github.com/Faldi952/pakuan_foodcourt.git
cd pakuan_foodcourt
```

### 2. Pasang Dependensi PHP & JavaScript
```bash
composer install
npm install
```

### 3. Konfigurasi Environment (`.env`)
Salin file konfigurasi contoh dan buat file `.env`:
```bash
cp .env.example .env
```
Sesuaikan parameter database dan layanan pihak ketiga di file `.env`:
```env
APP_NAME="Pakuan Food Court"
APP_ENV=local
APP_KEY=
APP_DEBUG=true
APP_URL=http://localhost:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=pakuan_foodcourt
DB_USERNAME=root
DB_PASSWORD=

# WebSocket (Laravel Reverb)
BROADCAST_CONNECTION=reverb
REVERB_APP_ID=fcp_reverb_id
REVERB_APP_KEY=fcp_reverb_key
REVERB_APP_SECRET=fcp_reverb_secret
REVERB_HOST="localhost"
REVERB_PORT=8080
REVERB_SCHEME=http

# Google Gemini AI Chatbot
GEMINI_API_KEY=masukkan_api_key_gemini_anda
```

### 4. Generate Kunci Aplikasi & Jalankan Migrasi
```bash
php artisan key:generate
php artisan migrate --seed
```

### 5. Buat Tautan Simbolik Direktori Storage
```bash
php artisan storage:link
```

### 6. Build Aset Frontend
```bash
npm run build
```

---

## ▶️ Menjalankan Aplikasi

Aplikasi membutuhkan tiga komponen yang berjalan bersamaan (Web Server, WebSockets, dan Background Queue):

### Opsi A: Menggunakan Script Otomatis (Windows)
Jalankan file batch yang sudah disediakan:
```cmd
jalankan_sistem.bat
```

### Opsi B: Menjalankan Manual per Terminal

* **Terminal 1: Web Server**
  ```bash
  php artisan serve
  ```
* **Terminal 2: WebSocket Server (Laravel Reverb)**
  ```bash
  php artisan reverb:start
  ```
* **Terminal 3: Antrian Pekerjaan (Queue Worker)**
  ```bash
  php artisan queue:work
  ```
* **Terminal 4 (Mode Pengembang): Vite Live Reload**
  ```bash
  npm run dev
  ```

---

## ⏰ Perintah Artisan Khusus (Scheduled Tasks)

Sistem memiliki beberapa perintah otomatisasi yang dapat dijadwalkan via Cron Job / Windows Task Scheduler:

| Perintah | Fungsi | Waktu Eksekusi Disarankan |
| :--- | :--- | :--- |
| `php artisan invoices:generate-monthly` | Menghasilkan tagihan bulanan (*invoices*) baru secara otomatis untuk seluruh tenant aktif. | Awal setiap bulan (Pukul 00:00 tanggal 1) |
| `php artisan kontrak-sewa:generate-monthly` | Memperbarui masa aktif dan log sewa bulanan tenant. | Awal setiap bulan |
| `php artisan kontrak-sewa:check` | Memeriksa masa berlaku kontrak sewa yang akan kedaluwarsa dan mengirimkan notifikasi. | Setiap hari (Pukul 07:00 pagi) |

### Contoh Pengaturan Cron di Linux / cPanel:
```bash
* * * * * cd /path-to-your-project && php artisan schedule:run >> /dev/null 2>&1
```

---

## 📁 Struktur Direktori Utama

```
pakuan_foodcourt/
├── app/
│   ├── Console/Commands/        # Perintah otomatisasi Artisan (Invoices, Kontrak)
│   ├── Http/
│   │   ├── Controllers/         # Kontroler logika sistem (Admin, Tenant, Publik, AI)
│   │   ├── Middleware/          # Proteksi RBAC (EnsureUserIsAdmin, EnsureUserIsGM, dll)
│   └── Models/                  # Model Eloquent (Tenant, Invoices, Kontrak, Menu, dll)
├── bootstrap/                   # File inisialisasi aplikasi Laravel
├── config/                      # Konfigurasi sistem (Auth, Database, Reverb)
├── database/
│   ├── migrations/              # Skema tabel database
│   └── seeders/                 # Data awal default sistem & perizinan
├── public/                      # Asset statis publik, logo, dan file entry (index.php)
├── resources/
│   ├── css/                     # File sumber styling Tailwind CSS
│   ├── js/                      # Script interaktivitas & koneksi Reverb WebSockets
│   └── views/
│       ├── admin/               # Template tampilan Admin & Manajemen
│       ├── auth/                # Tampilan login Admin & Tenant (Clean Executive Light)
│       ├── landing/             # Template Landing Page Publik & Katalog Menu
│       └── tenant/              # Template tampilan Portal Khusus Tenant
├── routes/
│   ├── console.php              # Definisi perintah konsol
│   └── web.php                  # Seluruh pemetaan rute URL aplikasi
└── storage/                     # Penyimpanan dokumen invoice, gambar menu, dan log sistem
```

---

## 🔐 Keamanan & Standar Pengembangan
* Proteksi CSRF (*Cross-Site Request Forgery*) aktif pada semua form POST/PUT/DELETE.
* Sanitasi input dan proteksi *Directory Traversal* pada route serve berkas storage.
* Hashing password menggunakan algoritma standar industri `Bcrypt`.
* Pemisahan hak akses ketat antara akun manajemen kantor dan mitra pengelola tenant.

---

## 📄 Lisensi
Hak Cipta © 2026 **Pakuan Food Court (FCP Mart)**. Seluruh hak cipta dilindungi undang-undang.
