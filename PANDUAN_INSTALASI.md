# Panduan Instalasi Laravel 11 CMS

Panduan lengkap untuk menginstall dan mengkonfigurasi aplikasi Content Management System (CMS) menggunakan Laravel 11.

## 📋 Persyaratan Sistem

Sebelum memulai instalasi, pastikan sistem Anda memenuhi persyaratan berikut:

### 1. PHP
- **Versi Minimum**: PHP 8.2 atau lebih tinggi
- **Ekstensi PHP yang Diperlukan**:
  - `OpenSSL`
  - `PDO`
  - `Mbstring`
  - `Tokenizer`
  - `XML`
  - `Ctype`
  - `JSON`
  - `Fileinfo`
  - `Curl`
  - `Zip`

**Cek versi PHP Anda:**
```powershell
php --version
```

### 2. Composer
- Composer adalah dependency manager untuk PHP
- **Download**: https://getcomposer.org/download/

**Cek versi Composer:**
```powershell
composer --version
```

### 3. Database
Pilih salah satu database yang didukung:
- **MySQL** (5.7+) atau **MariaDB** (10.3+)
- **PostgreSQL** (10+)
- **SQLite** (untuk development/testing)

### 4. Node.js & NPM (Opsional)
- Diperlukan jika menggunakan frontend assets (Vite)
- **Download**: https://nodejs.org/

**Cek versi Node.js:**
```powershell
node --version
npm --version
```

## 🚀 Langkah-langkah Instalasi

### Langkah 1: Install Laravel 11

Buka PowerShell atau Command Prompt, lalu navigasi ke direktori tempat Anda ingin membuat proyek:

```powershell
cd C:\Users\FIKRI\Desktop
```

Jalankan perintah berikut untuk membuat proyek Laravel 11:

```powershell
composer create-project laravel/laravel="11.*" "laravel11 CMS"
```

**Penjelasan perintah:**
- `composer create-project`: Perintah untuk membuat proyek baru
- `laravel/laravel="11.*"`: Framework Laravel versi 11
- `"laravel11 CMS"`: Nama folder proyek Anda

**Catatan:** Jika folder sudah berisi file, pastikan folder kosong atau gunakan nama folder yang berbeda.

### Langkah 2: Masuk ke Direktori Proyek

```powershell
cd "laravel11 CMS"
```

### Langkah 3: Konfigurasi File Environment

Laravel menggunakan file `.env` untuk menyimpan konfigurasi aplikasi. File ini dibuat dari template `.env.example`.

**A. Salin file .env.example ke .env:**

```powershell
Copy-Item .env.example .env
```

**Atau secara manual:**
- Buka folder proyek
- Salin file `.env.example`
- Rename menjadi `.env`

**B. Edit file .env dengan text editor:**

Buka file `.env` dan sesuaikan konfigurasi berikut:

#### Konfigurasi Dasar Aplikasi:
```env
APP_NAME="Laravel CMS"
APP_ENV=local
APP_KEY=
APP_DEBUG=true
APP_TIMEZONE=Asia/Jakarta
APP_URL=http://localhost:8000
```

#### Konfigurasi Database:

**Untuk SQLite (Mudah untuk Development):**
```env
DB_CONNECTION=sqlite
# DB_HOST=127.0.0.1
# DB_PORT=3306
# DB_DATABASE=laravel
# DB_USERNAME=root
# DB_PASSWORD=
```

**Untuk MySQL:**
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=nama_database
DB_USERNAME=nama_user
DB_PASSWORD=password_database
```

**Untuk PostgreSQL:**
```env
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=nama_database
DB_USERNAME=nama_user
DB_PASSWORD=password_database
```

### Langkah 4: Generate Application Key

Laravel memerlukan `APP_KEY` yang unik untuk enkripsi. Generate key dengan perintah:

```powershell
php artisan key:generate
```

Perintah ini akan otomatis mengisi `APP_KEY` di file `.env` Anda.

### Langkah 5: Setup Database

#### Jika menggunakan SQLite:

Buat file database SQLite:

```powershell
New-Item -Path "database\database.sqlite" -ItemType File
```

Pastikan di file `.env` sudah diset:
```env
DB_CONNECTION=sqlite
```

#### Jika menggunakan MySQL/PostgreSQL:

1. Buat database baru di MySQL/PostgreSQL:
   ```sql
   CREATE DATABASE nama_database;
   ```

2. Pastikan konfigurasi di file `.env` sudah benar (lihat Langkah 3)

### Langkah 6: Jalankan Migrasi Database

Migrasi adalah cara Laravel untuk membuat struktur tabel database:

```powershell
php artisan migrate
```

Perintah ini akan membuat tabel-tabel yang diperlukan seperti:
- `users`
- `password_reset_tokens`
- `sessions`
- `cache`
- `jobs`
- dan lainnya

**Opsi untuk fresh migration (hapus semua tabel dan buat ulang):**
```powershell
php artisan migrate:fresh
```

**Dengan seeder (isi data awal):**
```powershell
php artisan migrate:fresh --seed
```

### Langkah 7: Install Dependencies Frontend (Opsional)

Jika Anda akan menggunakan Vite untuk frontend assets (CSS/JS):

```powershell
npm install
```

Atau jika menggunakan Yarn:

```powershell
yarn install
```

### Langkah 8: Build Assets Frontend (Opsional)

Untuk development (watch mode - auto recompile):

```powershell
npm run dev
```

Untuk production:

```powershell
npm run build
```

### Langkah 9: Jalankan Server Development

Laravel menyediakan built-in server untuk development:

```powershell
php artisan serve
```

Server akan berjalan di: **http://127.0.0.1:8000**

Untuk mengakses dari device lain di jaringan lokal:

```powershell
php artisan serve --host=0.0.0.0
```

## ✅ Verifikasi Instalasi

1. Buka browser dan akses: `http://127.0.0.1:8000`
2. Jika muncul halaman welcome Laravel, instalasi berhasil! 🎉

## 🔧 Troubleshooting

### Error: "The PHP exe file you specified did not exist"

**Solusi:**
- Pastikan PHP sudah terinstall dan ada di PATH system
- Cek dengan: `php --version`
- Jika belum, install PHP dari: https://windows.php.net/download/

### Error: "Composer not found"

**Solusi:**
- Install Composer dari: https://getcomposer.org/download/
- Atau gunakan installer Windows: https://getcomposer.org/Composer-Setup.exe

### Error: "No application encryption key has been specified"

**Solusi:**
```powershell
php artisan key:generate
```

### Error: "SQLSTATE[HY000] [1045] Access denied"

**Solusi:**
- Periksa kredensial database di file `.env`
- Pastikan database sudah dibuat
- Pastikan user database memiliki akses

### Error: "Vite manifest not found"

**Solusi:**
Jalankan perintah berikut untuk build assets:

```powershell
npm install
npm run build
```

Atau jika dalam development mode:

```powershell
npm run dev
```

### Permission Error (Storage/Cache)

**Solusi Windows:**
Biasanya tidak masalah di Windows, tetapi jika ada masalah, pastikan folder berikut bisa diakses:
- `storage/`
- `bootstrap/cache/`

## 📁 Struktur Direktori Penting

```
laravel11 CMS/
├── app/                    # Kode aplikasi (Controllers, Models, dll)
├── bootstrap/              # File bootstrap aplikasi
├── config/                 # File konfigurasi
├── database/
│   ├── migrations/         # Migrasi database
│   ├── seeders/           # Database seeders
│   └── factories/         # Model factories
├── public/                 # Web root (tempat index.php)
├── resources/
│   ├── views/             # Template Blade
│   ├── css/               # File CSS
│   └── js/                # File JavaScript
├── routes/                 # File routing
├── storage/                # File storage & cache
├── tests/                  # Test files
├── vendor/                 # Dependencies Composer
├── .env                    # Environment configuration
└── artisan                 # Command line tool Laravel
```

## 🎯 Langkah Selanjutnya

Setelah instalasi berhasil, Anda dapat:

1. **Menginstall Laravel Breeze** (Authentication scaffolding):
   ```powershell
   composer require laravel/breeze --dev
   php artisan breeze:install blade
   npm install && npm run dev
   php artisan migrate
   ```

2. **Menginstall Laravel UI** (Alternatif):
   ```powershell
   composer require laravel/ui
   php artisan ui bootstrap --auth
   ```

3. **Membuat Model dan Controller**:
   ```powershell
   php artisan make:model NamaModel -mcr
   ```

4. **Membuat Migration**:
   ```powershell
   php artisan make:migration create_nama_tabel_table
   ```

## 📚 Sumber Belajar

- **Documentation Laravel 11**: https://laravel.com/docs/11.x
- **Laravel Bootcamp**: https://bootcamp.laravel.com
- **Laracasts**: https://laracasts.com

## 💡 Tips

1. **Gunakan Git**: Selalu gunakan version control
   ```powershell
   git init
   git add .
   git commit -m "Initial commit"
   ```

2. **Environment yang Berbeda**:
   - Buat file `.env.testing` untuk testing
   - Buat file `.env.production` untuk production

3. **Optimasi untuk Production**:
   ```powershell
   php artisan config:cache
   php artisan route:cache
   php artisan view:cache
   ```

4. **Clear Cache** (jika ada masalah):
   ```powershell
   php artisan cache:clear
   php artisan config:clear
   php artisan route:clear
   php artisan view:clear
   ```

---

**Selamat! Instalasi Laravel 11 CMS Anda sudah selesai! 🎉**

Jika ada pertanyaan atau masalah, silakan konsultasikan dengan dokumentasi resmi Laravel atau komunitas Laravel Indonesia.


