# InvenATK — Sistem Informasi Persediaan Barang & ATK Berbasis Web

Aplikasi berbasis web (**PHP 8.2 Native + MySQL/MariaDB + Bootstrap 5**) untuk mengelola persediaan barang dan Alat Tulis Kantor (ATK) dengan penerapan **Role Based Access Control (RBAC)** dinamis berbasis database.

## Struktur Folder (MVC Terstruktur)

```text
├── app/
│   ├── Core/           # Fondasi sistem (Database, Auth, RBAC, Router, Helpers)
│   ├── Controllers/    # Pengatur alur request & validasi
│   ├── Models/         # Query database (PDO)
│   └── Views/          # Tampilan HTML/Bootstrap terpisah per modul
├── config/             # Konfigurasi aplikasi & koneksi database
├── database/           # Skema SQL & data awal (database.sql)
├── docs/               # Catatan rancangan & dokumentasi struktur database
├── public/assets/      # File statis CSS & JavaScript
├── .htaccess           # Proteksi direktori sensitif
└── index.php           # Entry point aplikasi
```

## Akun Demo Default

| Role | Username | Password | Hak Akses Utama |
| :--- | :--- | :--- | :--- |
| **Admin** | `admin` | `admin123` | Kelola User, Role, Matriks RBAC, dan seluruh master/transaksi |
| **Staff Gudang** | `staff` | `staff123` | Kelola Barang, Kategori, Satuan, Supplier, dan catat transaksi masuk/keluar |
| **Manager** | `manager` | `manager123` | Pantau stok minimum, Approve/Reject transaksi, dan lihat/export laporan |

## Cara Instalasi Database (Tahap 2)

1. Nyalakan **Apache** dan **MySQL** di XAMPP Control Panel.
2. Buka `http://localhost/phpmyadmin`.
3. Buat database baru bernama `inven_atk` (collation `utf8mb4_unicode_ci`).
4. Pilih database `inven_atk` lalu import file `database/database.sql`.
