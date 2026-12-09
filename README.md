# NextIntern — Native PHP MVC

Sistem Informasi Magang Terpadu yang terstruktur dengan **PHP Native MVC** dan siap dijalankan menggunakan **Docker** (PHP 8.3 Apache, MySQL 8.0, dan phpMyAdmin).

## Struktur Direktori

```
NextIntern/
├── app/
│   ├── Config/         # Env loader, konfigurasi aplikasi & koneksi PDO database
│   ├── Core/           # Router, Base Controller, Base Model, Helpers
│   ├── Controllers/    # Auth, Mahasiswa, Perusahaan, AdminKampus, Sysadmin
│   └── Models/         # User, Internship, Application, ActiveIntern, Perusahaan, Certificate, Document, AuditLog
├── views/
│   ├── layouts/        # Layout auth & main + sidebar partials per role
│   ├── auth/           # Login & Register
│   ├── mahasiswa/      # Dashboard, Cari Lowongan, Apply, Lamaran, Alumni, Sertifikat
│   ├── perusahaan/     # Dashboard, Kelola Lowongan, Pelamar, Dokumen, Hasil Seleksi
│   ├── admin_kampus/   # Dashboard, Verifikasi, Monitoring, Mitra, Laporan
│   └── sysadmin/       # Dashboard, Users, Companies, Internships, Applications, Active Interns, Certificates
├── public/
│   ├── index.php       # Front Controller & definisi route
│   ├── .htaccess       # Rewrite URL ke front controller
│   └── assets/         # CSS & JS
├── database/
│   └── database.sql    # Skema database & seed data (otomatis di-import oleh Docker MySQL)
├── docker/
│   └── apache/         # Konfigurasi VirtualHost Apache
├── .env                # Konfigurasi environment Docker & Database
├── .env.example        # Template environment
├── Dockerfile          # Image PHP 8.3 + Apache + pdo_mysql + mod_rewrite
└── docker-compose.yml  # Orkestrasi app, db (MySQL 8.0), dan phpmyadmin
```

## Cara Menjalankan dengan Docker (Direkomendasikan)

1. Pastikan file `.env` sudah tersedia (sudah disediakan, atau salin dari `.env.example`).
2. Jalankan container:
   ```bash
   docker compose up -d --build
   ```
3. Akses layanan:
   - **Aplikasi Web**: `http://localhost:8080`
   - **phpMyAdmin**: `http://localhost:8081` (Server: `db`, Username: `root`, Password sesuai `DB_ROOT_PASSWORD` di `.env`)
   - **MySQL**: `localhost:3306`

> Database `nextintern_db` beserta tabel dan seed data dari `database/database.sql` akan otomatis ter-import saat container MySQL pertama kali dijalankan.

## Cara Menjalankan Tanpa Docker

```bash
php -S localhost:8000 -t public
```
Sesuaikan konfigurasi database pada `.env` (misal `DB_HOST=localhost`, `DB_PASS=`), lalu buka `http://localhost:8000`.

## Akun Demo (Password: `password`)
- **Mahasiswa:** `mahasiswa@test.com`
- **Perusahaan:** `perusahaan@test.com`
- **Admin Universitas:** `admin@test.com`
- **Sysadmin:** `sysadmin@test.com`
