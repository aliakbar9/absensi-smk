# 📱 E-Presensi SMK Darun Najah

Sistem Manajemen Presensi Terintegrasi (Mobile & Web) untuk **SMK Darun Najah Lumajang**.  
Aplikasi ini dirancang untuk mendigitalisasi proses absensi guru dan pemantauan kehadiran siswa secara real-time dengan fokus utama pada **Keamanan (Anti-Cheat)**, **Validasi Lokasi (Geofencing)**, and **Efisiensi Administrasi**.

---

## ✨ Fitur Utama

### 👨‍🏫 Aplikasi Mobile (Guru)
- **Sistem Anti-Cheat (Sinkronisasi Waktu Server)**: Mengamankan data presensi dari manipulasi waktu lokal perangkat menggunakan mekanisme `deviceTimeOffset`. Waktu aplikasi akan selalu akurat mengikuti waktu server.
- **Validasi Geofencing (GPS)**: Membatasi radius presensi (default 100m) berdasarkan titik koordinat sekolah yang dikelola secara dinamis di database.
- **Biometrik Selfie & Live Photo**: Verifikasi kehadiran menggunakan foto wajah yang diambil secara langsung dari kamera aplikasi.
- **Manajemen Hari Libur Dinamis**: Sistem otomatis mendeteksi hari Minggu dan periode libur panjang sekolah untuk mengunci fitur presensi dan menampilkan status libur.
- **Pengajuan Izin & Sakit**: Form digital untuk pelaporan ketidakhadiran lengkap dengan fitur unggah bukti foto dokumen pendukung.
- **Dashboard Reaktif**: Jam digital yang tersinkronisasi dan kartu status (BUKA, TUTUP, SELESAI) yang diperbarui secara otomatis setiap detik.

### 🖥️ Dashboard Admin (Web - Laravel)
- **Manajemen Libur Panjang**: Pengaturan hari libur nasional atau libur sekolah yang mendukung rentang tanggal (*date range*).
- **Konfigurasi Parameter Sekolah**: Pengaturan fleksibel untuk titik koordinat GPS sekolah, radius maksimal, serta jadwal jam masuk dan pulang.
- **Laporan Otomatis & Smart Export**: Ekspor laporan bulanan ke format Excel yang secara otomatis mengidentifikasi status "LIBUR" berdasarkan hari Minggu dan tabel libur nasional.
- **Monitoring Kehadiran Real-Time**: Pantau status kehadiran guru dan absensi siswa di kelas secara langsung.
- **Manajemen Master Data**: Pengelolaan data Guru, Siswa, Kelas, Jurusan, dan Mata Pelajaran secara terpusat.

---

## 🚀 Teknologi yang Digunakan

### Backend (API & Admin Dashboard)
- **Framework**: [Laravel 10+](https://laravel.com/)
- **Database**: MySQL
- **Library Utama**: 
  - `maatwebsite/excel` (Export Laporan)
  - `carbon` (Manajemen Waktu & Libur)
  - `sanctum` (Autentikasi API)

### Frontend (Mobile App)
- **Framework**: [Flutter](https://flutter.dev/) (Dart)
- **State Management**: Reactive UI dengan `setState` & `Asynchronous Timer`.
- **Plugins Utama**:
  - `geolocator`: Perhitungan jarak Haversine untuk Geofencing.
  - `camera` & `image_picker`: Media verifikasi bukti kehadiran.
  - `intl`: Lokalisasi format tanggal dan waktu Indonesia (`id_ID`).

---

## 📍 Mekanisme Keamanan (Security)

1. **Geofencing**: Perhitungan jarak antara posisi guru dan sekolah dilakukan di sisi server untuk memastikan integritas lokasi.
2. **Anti-Cheat Time**: Aplikasi menghitung selisih jam HP dengan server saat startup. Logika "Buka/Tutup" presensi sepenuhnya menggunakan waktu hasil sinkronisasi tersebut.
3. **Validasi Libur**: Pengecekan status libur dilakukan dengan membandingkan tanggal saat ini terhadap rentang `tanggal` dan `tanggal_akhir` pada tabel hari libur.

---

## 📁 Struktur Proyek

```text
absensi-smk/
├── backend-absensi/      # Source code Laravel (API & Admin Dashboard)
│   ├── app/Http/Api/     # Controller untuk integrasi Mobile
│   ├── app/Exports/      # Logika Export Excel dengan deteksi hari libur
│   └── database/         # Migrasi Tabel (Holidays with Date Range)
├── lib/                  # Source code Flutter (Mobile App)
│   ├── pages/guru/       # Antarmuka Dashboard & Form Presensi Guru
│   ├── services/         # Service API & Sinkronisasi Jam Server
│   └── widgets/          # Komponen UI Reusable
└── README.md
```

---

## 🛠️ Panduan Instalasi

### 1. Persiapan Backend
```bash
cd backend-absensi
composer install
cp .env.example .env   # Sesuaikan DB_DATABASE dan APP_TIMEZONE=Asia/Jakarta
php artisan key:generate
php artisan migrate --seed
php artisan storage:link
php artisan serve
```

### 2. Persiapan Flutter
1. Buka file `lib/utils/constants.dart`.
2. Sesuaikan `baseUrl` dengan alamat IP server Laravel Anda.
3. Jalankan perintah:
```bash
flutter pub get
flutter run
```

---

## ⚖️ Lisensi & Hak Cipta
© 2026 E-Presensi SMK Darun Najah. Dikembangkan oleh **Ali Akbar Al amin**.  
Fokus pada standarisasi laporan profesional dan implementasi keamanan sistem presensi modern.
