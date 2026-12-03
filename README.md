# StockFlow — Sistem Informasi Persediaan Barang & ATK Berbasis Web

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
