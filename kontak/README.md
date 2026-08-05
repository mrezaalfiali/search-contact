# Aplikasi Pencarian Kontak

Aplikasi manajemen kontak telepon berbasis web menggunakan PHP dan MySQL.

## Fitur

- **Tambah Kontak** - Menambahkan kontak baru (nama & telepon)
- **Cari Kontak** - Mencari kontak berdasarkan nama
- **Hapus Kontak** - Menghapus kontak dari database
- **Daftar Kontak** - Menampilkan seluruh daftar kontak

## Teknologi

| Teknologi | Versi |
|-----------|-------|
| PHP | 8.2 |
| MySQL (MariaDB) | 10.4 |
| phpMyAdmin | 5.2 |

## Struktur Project

```
PENCARIAN KONTAK PAK GIN UAS/
├── kontak.sql          # Dump database
└── kontak/             # Folder utama aplikasi
    ├── index.php       # Halaman utama
    ├── tambah-kontak.php
    ├── cari-kontak.php
    ├── hapus-kontak.php
    ├── daftar-kontak.php
    ├── style.php       # File CSS
    └── service/
        └── koneksi.php # Koneksi ke database
```

## Instalasi

1. Pastikan XAMPP/WAMP sudah terinstall dan running (Apache + MySQL)
2. Import database `kontak.sql` ke phpMyAdmin
3. Copy folder `kontak` ke direktori web server (misal: `C:/xampp/htdocs/`)
4. Buka browser, akses `http://localhost/kontak/index.php`

## Database

Database menggunakan nama `kontak` dengan satu tabel:

| Kolom | Tipe | Keterangan |
|-------|------|------------|
| id | INT | Primary Key, Auto Increment |
| nama | VARCHAR(100) | Unique Key |
| telepon | INT(12) | Nomor telepon |

## Author

**Moh. Reza Alfi Ali**
