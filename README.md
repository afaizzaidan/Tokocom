# TokoCom — Sistem Kasir Toko Komputer

TokoCom adalah aplikasi web kasir (point of sale) untuk toko komputer, dibuat dengan PHP native dan MySQL. Aplikasi ini mengelola data barang, kategori, pengguna, transaksi penjualan, serta laporan penjualan dengan tiga peran pengguna: **Admin**, **Kasir**, dan **Owner**.

## Pembuat

Aplikasi ini dibuat dan dikembangkan oleh afaizzaidan (Ahmad Faiz Zaidan).

## Fitur

### Admin
- Dashboard ringkasan
- Kelola data barang (`adminbarang.php`)
- Kelola kategori barang (`adminkategori.php`)
- Kelola pengguna dan perannya (`adminuser.php`)
- Lihat laporan penjualan (`adminlaporan.php`)

### Kasir
- Dashboard ringkasan dan profil
- Input transaksi penjualan (`kasirtransaksi.php`)
- Riwayat transaksi (`kasirriwayat.php`)

### Owner
- Dashboard dengan grafik penjualan (`ownerdashboard.php`)
- Laporan penjualan dengan filter (`ownerlaporan.php`)
- Cetak laporan penjualan (`ownercetak.php`)

### Keamanan
- Login berbasis sesi dengan pengalihan halaman sesuai peran
- Password di-hash dengan `password_hash`; password lama (teks biasa) otomatis di-upgrade ke hash saat pengguna login
- Query database memakai prepared statement
- Setiap halaman dilindungi oleh `auth/guard.php`

## Tampilan Aplikasi

### Halaman Login
![Halaman Login](docs/screenshots/login.png)

### Dashboard Admin
![Dashboard Admin](docs/screenshots/admin-dashboard.png)

### Kelola Barang
![Kelola Barang](docs/screenshots/admin-barang.png)

### Transaksi Kasir
![Transaksi Kasir](docs/screenshots/kasir-transaksi.png)

### Dashboard Owner
![Dashboard Owner](docs/screenshots/owner-dashboard.png)

### Laporan Penjualan
![Laporan Penjualan](docs/screenshots/owner-laporan.png)

## Teknologi

- PHP (mysqli)
- MySQL / MariaDB
- Bootstrap dan Bootstrap Icons (disimpan lokal di `assets/vendor/`)
- JavaScript untuk transaksi kasir dan grafik owner

## Struktur Folder

```
tokocom/
├── index.php              # Halaman login
├── sidebar.php            # Menu navigasi
├── admin*.php             # Halaman peran Admin
├── kasir*.php             # Halaman peran Kasir
├── owner*.php             # Halaman peran Owner
├── auth/                  # Proses login, logout, dan guard akses
├── config/                # Koneksi database dan helper
├── assets/                # CSS, JavaScript, dan library vendor
└── transToken/            # Endpoint pembayaran online (belum dikonfigurasi)
```

## Database

Nama database default: `dbtokocom`. Tabel yang digunakan:

| Tabel              | Isi                                   |
|--------------------|---------------------------------------|
| `roles`            | Peran pengguna (1 = Admin, 2 = Kasir, 3 = Owner) |
| `users`            | Data akun pengguna                    |
| `kategori`         | Kategori barang                       |
| `barang`           | Data barang dan stok                  |
| `transaksi`        | Data header transaksi penjualan       |
| `detail_transaksi` | Rincian barang per transaksi          |

## Instalasi

1. Pasang [XAMPP](https://www.apachefriends.org/) lalu jalankan **Apache** dan **MySQL**.
2. Salin folder `tokocom` ke `C:\xampp\htdocs\`.
3. Buat database `dbtokocom` di phpMyAdmin, lalu impor struktur dan data tabelnya.
4. Buka `http://localhost/tokocom/` di browser dan login.

### Konfigurasi Database (opsional)

Koneksi default adalah `localhost`, user `root`, tanpa password, port `3306`. Nilai ini bisa diubah melalui environment variable:

| Variable              | Default     |
|-----------------------|-------------|
| `TOKOCOM_DB_HOST`     | `localhost` |
| `TOKOCOM_DB_USER`     | `root`      |
| `TOKOCOM_DB_PASSWORD` | *(kosong)*  |
| `TOKOCOM_DB_NAME`     | `dbtokocom` |
| `TOKOCOM_DB_PORT`     | `3306`      |

## Lisensi

Hak cipta © 2026 **[Nama Anda]**. Seluruh hak dilindungi.
