# 📚 Dokumentasi Web Monitoring Najla

## 1. Fitur Utama
- **Dashboard Global:** Menampilkan skor risiko negara-negara berdasarkan cuaca, inflasi, valuta asing, dan berita.
- **Compare Countries:** Membandingkan risiko dua negara secara head-to-head dengan visualisasi premium.
- **Pelabuhan (Port Locator):** Melacak titik-titik pelabuhan global via peta interaktif (Leaflet.js).
- **Berita & Artikel:** Menampilkan update berita dan analisis terbaru untuk dibaca oleh user.

## 2. Sistem Autentikasi & Role
- **Middleware:** `auth` untuk membatasi akses fitur utama, `guest` untuk login/register.
- **Roles:**
  - `Admin`: Memiliki akses penuh ke panel `Administration` (Manajemen User, Artikel, Pelabuhan, Pengaturan).
  - `User`: Hanya dapat melihat Dashboard, Compare, Ports, Watchlist, dan Berita.

## 3. Fitur Manajemen (Admin Panel)
Admin panel (bisa diakses di sidebar) memiliki menu:
1. **Manajemen User (`/admin/users`)**
   - Tambah/Edit/Hapus User.
   - Nonaktifkan User tanpa menghapus data.
   - Ganti password user, ubah role.
2. **Manajemen Artikel (`/admin/articles`)**
   - Tambah Berita/Artikel baru (Bisa disimpan sebagai `Draft` atau langsung `Published`).
   - Otomatis membuat `slug` dari judul.
   - Artikel yang di-publish akan otomatis muncul di menu `Berita & Artikel` untuk User.
3. **Manajemen Pelabuhan (`/admin/ports`)**
   - CRUD data pelabuhan (Nama, Negara, Kota, Tipe, Latitude, Longitude).
   - Tampilan berbentuk tabel (Data Tables).
4. **Pengaturan (`/admin/settings`)**
   - Pengelolaan kata-kata sentimen positif & negatif untuk _Scoring Engine_ (Legacy).

## 4. Teknologi yang Digunakan
- **Backend:** Laravel 11 (PHP 8.2), SQLite
- **Frontend:** Bootstrap 5, Vanilla CSS (Custom UI Premium), Chart.js (Grafik), Leaflet.js (Peta)
- **Desain UI:** Bersih, terinspirasi dari desain SaaS modern, warna dominan putih bersih dengan hint aksen warna ungu pastel (Indigo).
