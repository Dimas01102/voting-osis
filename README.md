# 🗳️ Sistem E-Voting OSIS

Sistem voting elektronik untuk pemilihan Ketua OSIS berbasis web menggunakan Laravel 10.

![Laravel](https://img.shields.io/badge/Laravel-10.x-red)
![PHP](https://img.shields.io/badge/PHP-8.1%2B-blue)
![MySQL](https://img.shields.io/badge/MySQL-8.0-blue)
![Bootstrap](https://img.shields.io/badge/Bootstrap-5.3-purple)
![License](https://img.shields.io/badge/License-MIT-green)

## 🎯 Deskripsi

Aplikasi web untuk memfasilitasi pemilihan Ketua OSIS secara elektronik dengan sistem yang aman, transparan, dan mudah digunakan. Dilengkapi dengan dashboard admin untuk mengelola kandidat, siswa, dan monitoring hasil voting real-time.

## ✨ Fitur Utama

### 👨‍💼 Panel Admin
- ✅ **Dashboard Statistik** - Monitor voting real-time
- ✅ **Manajemen Kandidat** - CRUD dengan foto, visi, misi, NIS, kelas, tahun ajaran
- ✅ **Manajemen Siswa** - CRUD + Import Excel + Delete All
- ✅ **Kontrol Voting** - Buka/Tutup voting dengan proteksi integritas data
- ✅ **Pengaturan Pengumuman** - Set tanggal otomatis close voting
- ✅ **Hasil Voting** - Grafik Chart.js dengan ranking real-time
- ✅ **Reset System** - Reset semua data untuk voting baru

### 👨‍🎓 Panel Siswa
- ✅ **Login dengan NIS** - Autentikasi aman
- ✅ **Lihat Kandidat** - Card view dengan foto, visi, misi lengkap
- ✅ **Voting Sekali** - One person one vote system
- ✅ **Countdown Timer** - Real-time countdown ke pengumuman
- ✅ **Lihat Hasil** - Otomatis muncul setelah tanggal pengumuman
- ✅ **Confetti Animation** - Animasi hasil voting

### 🔒 Keamanan & Proteksi
- ✅ Authentication & Authorization (Admin/Siswa)
- ✅ CSRF Protection
- ✅ Password Hashing (bcrypt)
- ✅ SQL Injection Prevention (Eloquent ORM)
- ✅ Voting Integrity Protection
- ✅ Auto-close voting setelah tanggal pengumuman
- ✅ Proteksi edit/delete kandidat saat voting aktif

## 🛠️ Teknologi

- **Framework:** Laravel 10
- **Frontend:** Bootstrap 5, SweetAlert2, Chart.js, Confetti.js
- **Database:** MySQL 8.0
- **PHP Version:** 8.1+
- **Server:** Apache (XAMPP/WAMP)

## 📦 Instalasi

### Prerequisites
- PHP 8.1 atau lebih tinggi
- Composer
- MySQL 8.0+
- Web Server (XAMPP/WAMP/Laragon)

### Langkah Instalasi

1. **Clone Repository**
```bash
git clone https://github.com/username/voting-osis.git
cd voting-osis
```

2. **Install Dependencies**
```bash
composer install
```

3. **Copy Environment File**
```bash
cp .env.example .env
```

4. **Generate Application Key**
```bash
php artisan key:generate
```

5. **Konfigurasi Database**

Buat database baru di phpMyAdmin dengan nama `voting_osis`, lalu edit file `.env`:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=voting_osis
DB_USERNAME=root
DB_PASSWORD=
```

6. **Run Migration**
```bash
php artisan migrate
```

7. **Seed Database (Optional - untuk data dummy)**
```bash
php artisan db:seed
```

8. **Buat Folder Upload**
```bash
mkdir -p public/uploads/candidates
chmod -R 775 public/uploads
```

9. **Run Development Server**
```bash
php artisan serve
```

Akses aplikasi di: `http://localhost:8000`

## 👤 Default Login

### Admin
- **Email:** `admin@admin.com`
- **Password:** `password`

### Siswa (contoh setelah seed)
- **NIS:** `12345`
- **Password:** `password`

> **Note:** Ganti password default setelah login pertama!

## 📂 Struktur Database

### Tables
- `users` - Data admin dan siswa
- `candidates` - Data kandidat (nama, NIS, kelas, tahun, foto, visi, misi)
- `votes` - Data voting
- `voting_settings` - Pengaturan voting (status, tanggal pengumuman)

### Migrations
Semua migration tersedia di folder `database/migrations/`

## 🎨 Fitur Design

- ✅ **Responsive Design** - Mobile, Tablet, Desktop friendly
- ✅ **Clean UI** - White, Blue, Green color scheme
- ✅ **Modern Components** - Card-based layout
- ✅ **Interactive Elements** - SweetAlert2 confirmations
- ✅ **Real-time Updates** - Countdown timer, auto-refresh
- ✅ **Professional Charts** - Chart.js untuk visualisasi data

## 📱 Screenshot

### Admin Dashboard
![Dashboard](screenshots/dashboard.png)

### Siswa Voting
![Voting](screenshots/voting.png)

### Hasil Voting
![Results](screenshots/results.png)

> **Note:** Tambahkan screenshot ke folder `screenshots/` di root project

## 🚀 Deployment

### Deploy ke Shared Hosting

1. Upload semua file kecuali folder `node_modules` dan `vendor`
2. Upload database via phpMyAdmin
3. Edit `.env` sesuai hosting
4. Run `composer install --no-dev`
5. Set permission folder `storage` dan `bootstrap/cache` ke 775

### Deploy ke VPS
```bash
# Clone repo
git clone https://github.com/username/voting-osis.git
cd voting-osis

# Install dependencies
composer install --optimize-autoloader --no-dev

# Setup environment
cp .env.example .env
php artisan key:generate

# Setup database
php artisan migrate --force

# Set permissions
chmod -R 775 storage bootstrap/cache
```

## 🐛 Troubleshooting

### Error: Class not found
```bash
composer dump-autoload
```

### Error: Permission denied
```bash
chmod -R 775 storage bootstrap/cache public/uploads
```

### Error: SQLSTATE Connection refused
- Pastikan MySQL running
- Check username/password di `.env`

### Error: 419 Page Expired
```bash
php artisan cache:clear
php artisan config:clear
php artisan view:clear
```

## 📝 Changelog

### Version 1.0.0 (December 2024)
- ✅ Initial release
- ✅ Admin panel dengan dashboard lengkap
- ✅ Manajemen kandidat & siswa
- ✅ Import Excel siswa
- ✅ Delete all students feature
- ✅ Auto-close voting system
- ✅ Countdown timer
- ✅ Real-time results dengan Chart.js
- ✅ Responsive design

## 🤝 Contributing

Contributions, issues, and feature requests are welcome!

1. Fork the Project
2. Create your Feature Branch (`git checkout -b feature/AmazingFeature`)
3. Commit your Changes (`git commit -m 'Add some AmazingFeature'`)
4. Push to the Branch (`git push origin feature/AmazingFeature`)
5. Open a Pull Request

## 📄 License

This project is licensed under the MIT License - see the [LICENSE](LICENSE) file for details.

## 👨‍💻 Developer

Developed with ❤️ by [Dimas Dwi Prasetiyo]

## 📞 Contact

- **Email:** ddimasddpprasetiyo@gmail.com
- **GitHub:** [-](https://github.com/Dimas01102)
- **LinkedIn:** [Your LinkedIn](https://linkedin.com/in/yourusername)

## 🙏 Acknowledgments

- [Laravel Framework](https://laravel.com)
- [Bootstrap](https://getbootstrap.com)
- [SweetAlert2](https://sweetalert2.github.io)
- [Chart.js](https://www.chartjs.org)
- [Maatwebsite Excel](https://docs.laravel-excel.com)
- [Canvas Confetti](https://www.npmjs.com/package/canvas-confetti)

---

⭐ **Jika project ini membantu, berikan star di GitHub!**

🐛 **Menemukan bug? Silakan buat issue di GitHub**

💡 **Punya saran? Pull request sangat diterima!**