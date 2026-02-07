# 🏦 Sistem Informasi Tabungan Sekolah (School Savings System)

Aplikasi manajemen keuangan sekolah berbasis web yang dibangun menggunakan **Laravel**. Aplikasi ini dirancang untuk menangani transaksi tabungan siswa di banyak cabang sekolah (Multi-Branch) dengan sistem keamanan berjenjang dan validasi saldo real-time.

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
- **Secure File Storage:** Bukti transaksi disimpan dengan aman.

## 🛠️ Teknologi (Tech Stack)

- **Backend:** Laravel 10/11 (PHP Framework)
- **Database:** MySQL
- **Frontend:** Blade Templates + Tailwind CSS
- **Version Control:** Git & GitHub

---
*Dikembangkan oleh Putra Reksawana*