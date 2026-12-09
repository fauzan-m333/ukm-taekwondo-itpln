# 🥋 Website UKM Taekwondo ITPLN

Aplikasi web full-stack berbasis **Laravel 13** untuk website publik dan administrasi **UKM Taekwondo Institut Teknologi PLN**.

Project ini mencakup pengelolaan atlet, anggota, pendaftaran, prestasi, kegiatan, jadwal latihan, kepengurusan, berita, galeri, pesan masuk, autentikasi admin, testing, backup, serta recovery database.

> **Status:** Portfolio Ready — core application, admin dashboard, public website, database, testing, UAT, dan local deployment telah selesai.

---

## ✨ Fitur Utama

### Public Website
- Beranda UKM Taekwondo
- Profil organisasi
- Daftar atlet
- Prestasi
- Jadwal latihan
- Kegiatan / event
- Berita dan pengumuman
- Struktur kepengurusan
- Galeri
- Form pendaftaran anggota
- Form kontak

### Admin Dashboard
- Login administrator
- Dashboard pengelolaan
- Manajemen pendaftaran anggota
- Manajemen anggota
- Manajemen atlet
- Manajemen prestasi
- Manajemen kegiatan
- Manajemen jadwal latihan
- Manajemen periode kepengurusan
- Manajemen pengurus
- Manajemen berita
- Manajemen galeri dan media
- Manajemen pesan masuk
- Upload gambar dan pengelolaan status data

---

## 🛠 Tech Stack

### Backend
- Laravel 13
- PHP 8.4+
- Eloquent ORM
- Laravel Blade

### Frontend
- HTML5
- CSS3
- JavaScript
- Blade Template Engine

### Database
- MySQL 8.4
- Laravel Migration
- Relational Database Design

### Development Tools
- Visual Studio Code
- Laravel Herd
- DBngin
- Composer
- Git
- GitHub

---

## 🗄 Database

Database utama:

```text
taekwondo_itpln
```

Project menggunakan **21 tabel**, termasuk tabel aplikasi dan tabel pendukung Laravel.

Entitas utama antara lain:

```text
users
members
membership_registrations
athletes
achievements
events
schedules
announcements
organization_periods
organization_members
gallery_albums
gallery_media
contact_messages
```

Seluruh struktur database dikelola menggunakan Laravel Migration.

---

## 🧪 Testing & UAT

Automated testing dilakukan dengan Laravel Feature Test dan HTTP Test.

Cakupan pengujian meliputi:
- Authentication
- Public routes
- Admin routes
- Membership registration
- Member management
- Athlete management
- Achievement management
- Event management
- Announcement management
- Database operations
- Validation
- Access control

Status pengujian akhir:

```text
212 tests passed
724 assertions
```

Menjalankan test:

```bash
php artisan optimize:clear
php artisan test
```

Selain automated testing, aplikasi juga telah melalui manual User Acceptance Testing (UAT).

---

## 🔐 Security & Reliability

Beberapa langkah yang diterapkan:
- CSRF protection
- Request validation
- Admin authentication
- Upload validation
- Rate limiting pada endpoint publik tertentu
- Database indexing
- Environment configuration melalui `.env`
- Dependency audit
- Backup dan recovery database

> Credential dan file `.env` asli tidak disimpan di repository.

---

## 🧩 Engineering Challenge — Database Recovery

Salah satu tantangan terbesar dalam pengembangan adalah crash pada MariaDB lokal yang menyebabkan koneksi database terputus ketika server membaca metadata tertentu.

Proses investigasi meliputi:
- pemeriksaan error log MariaDB;
- isolasi data directory;
- clone database untuk testing;
- pemeriksaan system privilege tables;
- logical database rescue;
- verifikasi integritas data;
- migrasi environment database.

Database aplikasi berhasil diselamatkan dan dipindahkan ke **DBngin + MySQL 8.4**.

Setelah migrasi:
- seluruh tabel dapat dibaca;
- seluruh migration Laravel terdeteksi;
- autentikasi admin kembali berjalan;
- aplikasi kembali stabil.

Kasus ini memberikan pengalaman praktis dalam **database troubleshooting, backup, recovery, dan environment migration**.

---

## 🏗 Arsitektur Singkat

```text
Browser
   │
   ▼
Laravel Routes
   │
   ▼
Controllers
   │
   ▼
Eloquent Models
   │
   ▼
MySQL Database
```

Rendering halaman:

```text
Controller
   │
   ▼
Blade View
   │
   ▼
HTML + CSS
   │
   ▼
Browser
```

---

## 💻 Local Development

Environment utama:

```text
Windows
├── Visual Studio Code
├── Laravel Herd
│   └── PHP
├── DBngin
│   └── MySQL 8.4
└── Git
```

Local development URL:

```text
http://ukm-taekwondo-itpln.test
```

Jika menggunakan Laravel Herd, tidak perlu menjalankan `php artisan serve`.

---

## 🚀 Installation

### 1. Clone repository

```bash
git clone https://github.com/fauzan-m333/ukm-taekwondo-itpln.git
cd ukm-taekwondo-itpln
```

### 2. Install PHP dependencies

```bash
composer install
```

### 3. Buat environment file

Windows:

```powershell
Copy-Item .env.example .env
```

Linux/macOS:

```bash
cp .env.example .env
```

### 4. Generate application key

```bash
php artisan key:generate
```

### 5. Konfigurasi database

Contoh:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=taekwondo_itpln
DB_USERNAME=root
DB_PASSWORD=
```

### 6. Jalankan migration

```bash
php artisan migrate
```

### 7. Buat storage link

```bash
php artisan storage:link
```

### 8. Clear cache

```bash
php artisan optimize:clear
```

---

## 📸 Project Showcase

### Homepage

![Homepage UKM Taekwondo ITPLN](docs/screenshots/01-homepage.png)

### Halaman Atlet

![Halaman Atlet UKM Taekwondo ITPLN](docs/screenshots/02-athletes.png)

### Halaman Prestasi

![Halaman Prestasi UKM Taekwondo ITPLN](docs/screenshots/03-achievements.png)

### Jadwal Latihan

![Jadwal Latihan UKM Taekwondo ITPLN](docs/screenshots/04-schedule.png)

### Struktur Kepengurusan Publik

![Struktur Kepengurusan UKM Taekwondo ITPLN](docs/screenshots/05-organization.png)

### Galeri

![Galeri UKM Taekwondo ITPLN](docs/screenshots/06-gallery.png)

### Login Admin

![Login Admin UKM Taekwondo ITPLN](docs/screenshots/07-login.png)

### Dashboard Admin

![Dashboard Admin UKM Taekwondo ITPLN](docs/screenshots/08-admin-dashboard.png)

### Manajemen Atlet

![Manajemen Atlet Admin UKM Taekwondo ITPLN](docs/screenshots/09-admin-athletes.png)

### Manajemen Pengurus Organisasi

![Manajemen Pengurus Admin UKM Taekwondo ITPLN](docs/screenshots/10-admin-organization.png)

### Manajemen Anggota

![Manajemen Anggota Admin UKM Taekwondo ITPLN](docs/screenshots/11-admin-members.png)

### Automated Testing

![Hasil Automated Testing Laravel](docs/screenshots/12-testing.png)

---

## 🌿 Development Workflow

Pengembangan dilakukan secara bertahap menggunakan branch berbasis phase:

```text
Phase 1  → Database Foundation
Phase 2  → Model Foundation
Phase 3  → Authentication Foundation
Phase 4  → Business Layer
Phase 5  → HTTP Layer
Phase 6  → Public Site
Phase 7  → UI / UX
Phase 8  → Security & Performance
Phase 9  → Finalization & UAT
Phase 10 → Deployment Preparation
```

Pendekatan ini digunakan agar setiap tahap memiliki checkpoint stabil dan dapat ditelusuri melalui Git history.

---

## 🐧 Deployment Lab

Percobaan deployment Linux dipersiapkan menggunakan Kali Linux sebagai staging / deployment lab.

Tujuan deployment lab:
- memahami web server configuration;
- PHP-FPM;
- database service;
- Linux permissions;
- network testing;
- deployment workflow.

Public production deployment bersifat opsional dan dapat dikembangkan lebih lanjut menggunakan VPS, domain, dan HTTPS.

---

## 📈 Future Improvements

- VPS deployment
- Custom domain
- HTTPS
- CI/CD
- Automated backup
- Monitoring
- Activity log
- Granular role & permission
- Email notification
- API
- Analytics

---

## 🎯 Portfolio Highlights

Project ini menunjukkan pengalaman dalam:
- Full-stack Laravel development
- CRUD application
- Authentication
- Relational database design
- File upload
- Responsive UI
- Automated testing
- Git workflow
- Database recovery
- Environment migration
- Linux deployment preparation
- Troubleshooting

---

## 👨‍💻 Developer

**Fauzan Mubarak. P**

Laravel · PHP · MySQL · Blade · CSS · Git · Linux
