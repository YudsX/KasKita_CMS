# KasKita CMS

KasKita adalah aplikasi **cash management system** sederhana untuk membantu bendahara kelas mengelola kas mahasiswa secara online. Aplikasi mencatat tagihan dan pembayaran, serta menampilkan ringkasan kas masuk dan status pembayaran.

## Fitur

- Mengelola data mahasiswa: tambah, lihat, ubah, dan hapus.
- Mengelola tagihan kas beserta nominal dan tanggal jatuh tempo.
- Mencatat, mengubah, dan menghapus transaksi pembayaran.
- Menghitung status **lunas/belum lunas** dari akumulasi pembayaran per mahasiswa dan tagihan.
- Mencari serta memfilter riwayat pembayaran.
- Menampilkan total kas masuk, jumlah transaksi, data mahasiswa, dan tagihan pada dashboard.
- Menggunakan PDO prepared statements dan token CSRF untuk form POST.

## Teknologi

- PHP 7.4 atau lebih baru
- MySQL atau MariaDB
- HTML dan CSS
- PDO MySQL

## Menjalankan aplikasi

### Persiapan

Pastikan PHP dengan ekstensi `pdo_mysql`, MySQL/MariaDB, dan web server (misalnya Apache dari XAMPP) sudah tersedia.

1. Clone repository:

   ```bash
   git clone https://github.com/YudsX/KasKita_CMS.git
   cd KasKita_CMS
   ```

2. Salin folder `kaskita_demo_fixed/kaskita-pbo` ke document root Apache sebagai `kaskita-pbo`. Pada instalasi XAMPP Windows, contohnya:

   ```text
   C:\xampp\htdocs\kaskita-pbo
   ```

3. Jalankan Apache dan MySQL dari XAMPP Control Panel.

4. Impor skema database dari folder aplikasi:

   ```bash
   mysql -u root -p < kaskita_demo_fixed/kaskita-pbo/database/schema.sql
   ```

   Atau impor `database/schema.sql` melalui phpMyAdmin. Skrip ini membuat database `db_kaskita_pbo` dan mengisi beberapa data contoh. **Perhatian:** skrip menghapus tabel `pembayaran`, `tagihan_kas`, dan `mahasiswa` yang sudah ada sebelum membuat ulang tabel. Jangan jalankan ulang pada database berisi data penting tanpa backup.

5. Sesuaikan host, nama database, username, dan password MySQL di `config/Database.php` jika berbeda dari konfigurasi aplikasi.

6. Buka aplikasi:

   ```text
   http://localhost/kaskita-pbo/
   ```

### Server pengembangan PHP

Dari root repository, aplikasi juga dapat dijalankan dengan server bawaan PHP setelah database disiapkan:

```bash
php -S localhost:8000 -t kaskita_demo_fixed/kaskita-pbo
```

Kemudian buka `http://localhost:8000/`.

## Struktur proyek

```text
kaskita_demo_fixed/kaskita-pbo/
├── assets/       # CSS
├── classes/      # Model dan logika OOP
├── config/       # Koneksi database
├── database/     # Skema dan data awal
├── includes/     # Bootstrap, header, dan footer
├── pages/        # Halaman mahasiswa, tagihan, pembayaran, dan riwayat
├── demo_konsep.php
└── index.php     # Dashboard
```

## Catatan

KasKita menggunakan database `db_kaskita_pbo` dengan tabel utama `mahasiswa`, `tagihan_kas`, dan `pembayaran`. Proyek ini merupakan aplikasi demo/pembelajaran; tinjau konfigurasi, autentikasi, dan kebutuhan keamanan sebelum digunakan untuk mengelola data atau uang sungguhan.
