# 🌊 SalsaMonitor (Supply Chain & Logistics Intelligence)

SalsaMonitor adalah platform *dashboard* monitoring berbasis web yang dirancang untuk menganalisis risiko rantai pasok (supply chain), mensimulasikan rute pengiriman, serta menyajikan intelijen bisnis terkait pelabuhan, nilai tukar mata uang, dan sentimen logistik global. 

Aplikasi ini dibangun menggunakan arsitektur monolitik modern dengan tampilan **Minimalist Premium SaaS-Style**, memberikan pengalaman antarmuka pengguna yang bersih, responsif, dan elegan.

---

## 🚀 Fitur Utama (Core Features)

1. **Dashboard & Analytics**
   Menyajikan ringkasan data penting, sentimen pasar (*positive/negative words*), dan statistik pengguna dalam satu layar pandang yang komprehensif.

2. **Simulasi Pengiriman (*Route Risk Simulation*)**
   Fitur berbasis peta interaktif (*Leaflet.js*) yang memungkinkan pengguna mensimulasikan rute pengiriman antar pelabuhan. Fitur ini secara otomatis menghitung jarak menggunakan formula *Haversine*, mengkalkulasi skor risiko dari negara asal dan tujuan, serta menampilkan animasi pergerakan kapal (*live routing animation*).

3. **Komparasi Negara (*Country Comparison*)**
   Membandingkan dua negara secara *head-to-head* untuk menganalisis risiko makroekonomi, kebijakan logistik, dan sentimen negara terkait menggunakan layout *card* bersusun yang responsif.

4. **Peta Pelabuhan (*Port Locator*)**
   Direktori interaktif yang memetakan titik-titik pelabuhan strategis di seluruh dunia.

5. **Komparasi Kurs (*Currency Exchange & Intelligence*)**
   Terintegrasi dengan **GNews API** dan **Exchange Rate API** untuk menyajikan perbandingan nilai tukar mata uang secara *real-time* serta berita ekonomi terkini dari negara terkait.

6. **Manajemen Berita & Artikel**
   Portal intelijen logistik internal di mana tim dapat mempublikasikan (atau mendraf) artikel dan berita seputar *supply chain*.

7. **Admin Back-Office (Manajemen User & Akses)**
   Panel administrator eksklusif dengan tabel bergaya SaaS modern untuk mengelola pengguna platform, hak akses (*role-based access*), dan artikel berita.

---

## 🛠️ Teknologi & Stack (Tech Stack)

### Backend
- **Framework**: Laravel (PHP)
- **Database**: MySQL
- **Architecture**: MVC (Model-View-Controller)
- **API Integrations**: ExchangeRate-API, GNews API (RESTful)

### Frontend
- **Templating**: Laravel Blade
- **CSS Framework**: Bootstrap 5 (dengan kustomisasi ekstensif CSS Vanilla bergaya *Glassmorphism* & *Minimalist Premium*)
- **Icons**: Phosphor Icons (Vektor premium)
- **Maps**: Leaflet.js & OpenStreetMap / CartoDB Basemaps
- **Typography**: Google Fonts (Outfit)
- **Interactions**: Vanilla JavaScript (ES6) untuk animasi *real-time* peta dan pengolahan DOM.

---

## 🎨 Bahasa Desain (Design Language)

SalsaMonitor mengadopsi prinsip desain **Minimalist Premium SaaS**:
- **Warna Dasar**: Putih bersih (*Clean White*) dan abu-abu kebiruan (*Slate/Indigo*).
- **Elemen UI**: Penggunaan *border-radius* melengkung mulus (12px - 24px), efek *hover* yang responsif, *drop shadow* halus (*soft shadows*), dan *glass-panels*.
- **Tabel Data**: Tidak menggunakan garis batas tebal khas tabel tradisional, diganti dengan gaya *borderless list* yang luas dan nyaman dibaca.
- **Ikonografi**: Semua *marker* peta standar (seperti *pin* atau emoji) diganti total dengan desain ikon melingkar vektor kustom untuk kesan profesional.

---

## ⚙️ Persyaratan Sistem (System Requirements)

- PHP >= 8.1
- Composer 2.x
- MySQL >= 5.7 / MariaDB >= 10.3
- Node.js & NPM (Opsional untuk asset bundling, jika menggunakan Vite/Mix)

---

## 📦 Panduan Instalasi (Installation Guide)

1. **Clone/Download Repository**
   ```bash
   git clone <url-repo-anda>
   cd monitoring_salsa
   ```

2. **Install Dependensi PHP**
   ```bash
   composer install
   ```

3. **Konfigurasi Environment**
   Salin file `.env.example` menjadi `.env` lalu atur koneksi database serta masukkan API Key Anda:
   ```bash
   cp .env.example .env
   ```
   *Tambahkan di `.env`:*
   ```env
   GNEWS_API_KEY=api_key_anda
   EXCHANGE_RATE_API_KEY=api_key_anda
   ```

4. **Generate Application Key**
   ```bash
   php artisan key:generate
   ```

5. **Migrasi dan Seed Database**
   Perintah ini akan membuat struktur tabel beserta data *dummy* dan akun Administrator.
   ```bash
   php artisan migrate:fresh --seed
   ```
   *(Opsional)* Jika terjadi *duplicate entry* pada akun admin saat hosting, cukup jalankan:
   ```bash
   php artisan db:seed --class=AdminSeeder
   ```

6. **Jalankan Server Lokal**
   ```bash
   php artisan serve
   ```
   Akses aplikasi di: `http://localhost:8000`

---

## 🔒 Akses Kredensial Default

Setelah melakukan *database seeding*, Anda dapat masuk (login) dengan akun berikut:

**Administrator:**
- Email: `admin@riskintel.com`
- Password: `admin123`

---

*Dikembangkan untuk tugas/laporan pemantauan logistik dan intelijen risiko rantai pasok.* 🚢📈
