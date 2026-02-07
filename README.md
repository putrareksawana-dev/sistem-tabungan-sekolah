# 🏦 Sistem Informasi Tabungan Sekolah (School Savings System)

Aplikasi manajemen keuangan sekolah berbasis web yang dibangun menggunakan **Laravel 12**. Aplikasi ini dirancang untuk menangani transaksi tabungan siswa di banyak cabang sekolah (Multi-Branch) dengan sistem keamanan berjenjang dan validasi saldo real-time.

## 🚀 Fitur Unggulan (Key Features)

### 1. Multi-Role & Multi-Branch Access
- **Tata Usaha (TU):** Mengelola transaksi harian (Setoran & Penarikan) dan mengajukan mutasi siswa. Dashboard TU menampilkan statistik pemasukan/pengeluaran harian secara real-time.
- **Auditor:** Bertindak sebagai *checker*. Memverifikasi dan menyetujui (Approve) setiap transaksi mutasi dan setoran untuk mencegah fraud.
- **Owner:** Memantau laporan keuangan gabungan dari seluruh cabang (Omzet & Arus Kas).

### 2. Transaksi Keuangan (Financial Transactions)
- **Setoran Tunai (Deposit):** Input setoran dengan fitur **upload bukti foto** wajib. Status transaksi dimulai dari *Pending* hingga disetujui Auditor.
- **Penarikan Tunai (Withdrawal):** Sistem otomatis memvalidasi saldo siswa (tidak bisa tarik jika saldo kurang). Saldo berkurang otomatis setelah transaksi disimpan.
- **Pencatatan Real-time:** Dashboard menghitung total kas masuk dan keluar secara otomatis berdasarkan input harian.

### 3. Mutasi Siswa Antar-Cabang (Student Mutation)
- Fitur unik untuk memindahkan data siswa beserta saldonya dari satu cabang sekolah ke cabang lain.
- Menggunakan alur persetujuan: **TU Pengirim (Request) -> Auditor (Approve) -> Data Pindah**.

### 4. Keamanan & Arsitektur (Tech & Security)
- **Clean Code Architecture:** Pemisahan logika bisnis yang jelas pada Controller.
- **Role-Based Access Control (RBAC):** Menggunakan Middleware untuk membatasi akses antar user.
- **Secure File Storage:** Bukti transaksi disimpan dengan aman menggunakan *Storage Link*.

## 🛠️ Teknologi (Tech Stack)

- **Backend:** Laravel 12 (PHP Framework)
- **Database:** MySQL
- **Frontend:** Blade Templates + Tailwind CSS
- **Version Control:** Git & GitHub

---

## ⚙️ Cara Instalasi (Installation Guide)

Ikuti langkah-langkah di bawah ini untuk menjalankan proyek ini di komputer lokal Anda:

### 1. Persyaratan Sistem (Prerequisites)
Pastikan komputer Anda sudah terinstal:
- PHP >= 8.2
- Composer
- MySQL
- Node.js & NPM (Untuk compile assets Tailwind)

### 2. Langkah Instalasi

**1. Clone Repositori**
Buka terminal dan jalankan perintah:
```bash
git clone [https://github.com/putrareksawana-dev/sistem-tabungan-sekolah.git](https://github.com/putrareksawana-dev/sistem-tabungan-sekolah.git)
cd sistem-tabungan-sekolah
```
**2. Install Dependencies**
```bash
composer install
npm install
```
**3. Konfigurasi Environment**
```bash
cp .env.example .env
```
Lalu buka file .env di text editor dan sesuaikan konfigurasi database Anda:
```bash
Code snippet
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=nama_database_kamu
DB_USERNAME=root
DB_PASSWORD=
```
**4. Generate Application Key**
```Bash
php artisan key:generate
```
**5. Migrasi Database Pastikan Anda sudah membuat database kosong di MySQL, lalu jalankan:**
```Bash
php artisan migrate --seed
(Gunakan --seed jika Anda ingin mengisi data dummy awal)
```
**6. Setup Storage Link (PENTING) Agar foto bukti transaksi bisa tampil dan tersimpan dengan benar:**
```Bash
php artisan storage:link
```
**7. Jalankan Server Jalankan dua perintah ini di terminal terpisah:**
```Bash
npm run build
php artisan serve
Akses aplikasi melalui browser di: http://localhost:8000
```
Dikembangkan oleh Putra Reksawana