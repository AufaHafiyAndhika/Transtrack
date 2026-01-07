# 🚀 TransTrack - Sistem Manajemen Proyek GPS Tracker

TransTrack adalah aplikasi web untuk mengelola proyek instalasi dan maintenance GPS Tracker. Aplikasi ini memiliki dua role utama: **Admin (Support)** dan **Teknisi**.

---

## 📋 Spesifikasi Sistem

### Requirement Minimum
| Komponen | Versi |
|----------|-------|
| PHP | 8.2+ |
| Composer | 2.0+ |
| Node.js | 18+ |
| NPM | 9+ |
| MySQL | 8.0+ / MariaDB 10.4+ |

### Tech Stack
- **Framework**: Laravel 11
- **Frontend**: Blade + Tailwind CSS
- **Database**: MySQL
- **Authentication**: Laravel Breeze
- **Role Management**: Spatie Laravel Permission
- **Charts**: Chart.js

---

## 🛠️ Cara Instalasi

### 1. Clone Repository
```bash
git clone https://github.com/username/transtrack.git
cd transtrack
```

### 2. Install Dependencies
```bash
# Install PHP dependencies
composer install

# Install Node.js dependencies
npm install
```

### 3. Setup Environment
```bash
# Copy file environment
cp .env.example .env

# Generate application key
php artisan key:generate
```

### 4. Konfigurasi Database
Edit file `.env` dan sesuaikan konfigurasi database:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=transtrack
DB_USERNAME=root
DB_PASSWORD=
```

### 5. Setup Database
```bash
# Buat database di MySQL
mysql -u root -p -e "CREATE DATABASE transtrack"

# Jalankan migration dan seeder
php artisan migrate --seed
```

### 6. Build Assets
```bash
npm run build
```

---

## ▶️ Cara Menjalankan

### Development Mode
```bash
# Terminal 1: Jalankan Laravel server
php artisan serve

# Terminal 2: Jalankan Vite untuk hot reload CSS/JS
npm run dev
```

Akses aplikasi di: **http://localhost:8000**

### Akun Default
| Role | Email | Password |
|------|-------|----------|
| Admin 1 | desinta@transtrack.com | password |
| Admin 2 | bowo@transtrack.com | password |
| Admin 3 | sabrina@transtrack.com | password |
| Teknisi 1 | budi@transtrack.com | password |
| Teknisi 2 | agus@transtrack.com | password |
| Teknisi 3 | dewi@transtrack.com | password |

---

## 📁 Struktur Folder

```
transtrack/
├── app/
│   ├── Http/
│   │   └── Controllers/
│   │       ├── Admin/                 # Controller untuk Admin
│   │       │   ├── DashboardController.php
│   │       │   ├── ProjectController.php
│   │       │   └── UserController.php
│   │       ├── Teknisi/               # Controller untuk Teknisi
│   │       │   ├── DashboardController.php
│   │       │   ├── ProjectController.php
│   │       │   └── ProjectLogController.php
│   │       └── ChatController.php     # Controller untuk Chat
│   └── Models/
│       ├── User.php
│       ├── Project.php
│       ├── ProjectLog.php
│       └── ProjectChat.php
├── database/
│   ├── migrations/                    # File migration database
│   └── seeders/                       # File seeder untuk data awal
├── resources/
│   └── views/
│       ├── admin/                     # Views untuk Admin
│       ├── teknisi/                   # Views untuk Teknisi
│       ├── layouts/                   # Layout templates
│       ├── components/                # Reusable components
│       └── auth/                      # Views authentication
├── routes/
│   └── web.php                        # Definisi routes
└── public/
    └── Logo/                          # Logo aplikasi
```

---

## ✨ Penjelasan Fitur

### 🔵 Fitur Admin (Support)

| Fitur | Deskripsi |
|-------|-----------|
| **Dashboard** | Overview statistik proyek, grafik bulanan, proyek terbaru |
| **Kelola Proyek** | CRUD proyek, assign teknisi, set prioritas & status |
| **Riwayat Proyek** | Melihat proyek yang telah selesai dengan durasi pengerjaan |
| **Kelola Pengguna** | CRUD user admin & teknisi, aktivasi/nonaktifkan akun |
| **Chat** | Komunikasi dengan teknisi yang ditugaskan per proyek |

#### Catatan Penting Admin:
- Admin hanya bisa **edit/hapus proyek miliknya sendiri**
- Admin bisa **melihat semua proyek** dari admin lain
- Saat membuat proyek, admin otomatis menjadi **Support** proyek tersebut

### 🟢 Fitur Teknisi

| Fitur | Deskripsi |
|-------|-----------|
| **Dashboard** | Overview pekerjaan hari ini, statistik pribadi |
| **Pekerjaan Aktif** | Melihat proyek yang ditugaskan (Pending/On Progress) |
| **Riwayat Pekerjaan** | Melihat proyek yang telah diselesaikan |
| **Update Log** | Menambahkan log progress dengan foto dokumentasi |
| **Chat** | Komunikasi dengan admin/support yang mengawasi proyek |

### 💬 Fitur Chat (Floating Widget)

- **Floating Button** di pojok kanan bawah
- **Badge notifikasi** pesan belum dibaca
- **List proyek** yang bisa di-chat
- **Project Info Header** menampilkan info proyek & lawan chat
- **Real-time polling** setiap 5 detik untuk pesan baru

---

## 🗄️ Cara Setup Database

### Struktur Tabel Utama

| Tabel | Deskripsi |
|-------|-----------|
| `users` | Data pengguna (admin & teknisi) |
| `projects` | Data proyek |
| `project_logs` | Log progress proyek dari teknisi |
| `project_chats` | Pesan chat antara admin & teknisi |
| `roles` | Role pengguna (admin, teknisi) |
| `permissions` | Hak akses |

### Fresh Migration (Reset Database)
```bash
# Hapus semua tabel dan buat ulang dengan data seeder
php artisan migrate:fresh --seed
```

### Migration Saja (Tanpa Reset)
```bash
php artisan migrate
```

---

## 👤 Cara Membuat Akun Admin & Teknisi

### Via Seeder (Rekomendasi untuk Development)

Edit file `database/seeders/UserSeeder.php`:

```php
// Tambah Admin Baru
$admin = User::create([
    'name' => 'Nama Admin',
    'email' => 'email@example.com',
    'password' => Hash::make('password'),
    'phone' => '08123456789',
    'is_active' => true,
]);
$admin->assignRole('admin');

// Tambah Teknisi Baru
$teknisi = User::create([
    'name' => 'Nama Teknisi',
    'email' => 'teknisi@example.com',
    'password' => Hash::make('password'),
    'phone' => '08123456789',
    'is_active' => true,
]);
$teknisi->assignRole('teknisi');
```

Lalu jalankan:
```bash
php artisan db:seed --class=UserSeeder
```

### Via Aplikasi (Production)

1. Login sebagai Admin
2. Buka menu **Kelola Pengguna**
3. Klik **Tambah Pengguna**
4. Isi form dan pilih role (Admin/Teknisi)
5. Klik **Simpan**

---

## ⚡ Command Penting

### Artisan Commands

```bash
# Menjalankan server development
php artisan serve

# Menjalankan migration
php artisan migrate

# Menjalankan seeder
php artisan db:seed

# Reset database + seeder
php artisan migrate:fresh --seed

# Clear semua cache
php artisan cache:clear
php artisan config:clear
php artisan view:clear
php artisan route:clear

# Melihat daftar route
php artisan route:list

# Membuat controller
php artisan make:controller NamaController

# Membuat model dengan migration
php artisan make:model NamaModel -m

# Membuat seeder
php artisan make:seeder NamaSeeder
```

### NPM Commands

```bash
# Install dependencies
npm install

# Development mode (hot reload)
npm run dev

# Build untuk production
npm run build
```

---

## 🚀 Deployment Singkat

### 1. Persiapan Server

Pastikan server memiliki:
- PHP 8.2+
- Composer
- MySQL/MariaDB
- Web Server (Nginx/Apache)

### 2. Upload & Setup

```bash
# Clone repository ke server
git clone https://github.com/username/transtrack.git
cd transtrack

# Install dependencies
composer install --optimize-autoloader --no-dev
npm install
npm run build

# Setup environment
cp .env.example .env
php artisan key:generate

# Edit .env sesuai konfigurasi production
nano .env
```

### 3. Konfigurasi .env Production

```env
APP_ENV=production
APP_DEBUG=false
APP_URL=https://yourdomain.com

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=transtrack_prod
DB_USERNAME=your_db_user
DB_PASSWORD=your_db_password
```

### 4. Setup Database & Permissions

```bash
# Migration
php artisan migrate --seed

# Optimize
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Set permissions
chmod -R 775 storage bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache
```

### 5. Konfigurasi Web Server (Nginx)

```nginx
server {
    listen 80;
    server_name yourdomain.com;
    root /var/www/transtrack/public;

    add_header X-Frame-Options "SAMEORIGIN";
    add_header X-Content-Type-Options "nosniff";

    index index.php;
    charset utf-8;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.2-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
    }

    location ~ /\.(?!well-known).* {
        deny all;
    }
}
```

### 6. SSL (Optional tapi Rekomendasi)

```bash
# Install Certbot
sudo apt install certbot python3-certbot-nginx

# Generate SSL
sudo certbot --nginx -d yourdomain.com
```

---

## 📝 License

This project is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).

---

## 👨‍💻 Author

Dibuat dengan ❤️ menggunakan Laravel 11
