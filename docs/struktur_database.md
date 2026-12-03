# Dokumentasi Struktur Database — StockFlow

Dokumen ini berisi rincian struktur database **StockFlow (Sistem Informasi Persediaan Barang & ATK)** yang dapat langsung digunakan untuk bab **Struktur Database** pada file dokumentasi Word (`.docx`).

---

## 1. Gambaran Relasi Antar Tabel (ERD Ringkas)

- **Manajemen Akses (RBAC):**
  - `roles` **1 : N** `users` *(Satu role dapat dimiliki banyak user; setiap user memiliki 1 role)*
  - `roles` **M : N** `permissions` melalui tabel pivot `role_permissions` *(Satu role memiliki banyak permission, dan satu permission dapat dimiliki banyak role)*
- **Master Persediaan:**
  - `categories` **1 : N** `items` *(Satu kategori mengelompokkan banyak barang)*
  - `units` **1 : N** `items` *(Satu satuan digunakan oleh banyak barang)*
- **Transaksi Stok:**
  - `items` **1 : N** `stock_transactions` *(Satu barang memiliki banyak riwayat transaksi masuk/keluar)*
  - `suppliers` **1 : N** `stock_transactions` *(Opsional/nullable, diisi pada transaksi barang masuk)*
  - `users` **1 : N** `stock_transactions` melalui `user_id` (pembuat) dan `approved_by` (penyetuju)

---

## 2. Rincian 9 Tabel Database

### 1) Tabel `roles`
Menyimpan daftar peran pengguna pada aplikasi (minimal 3 role: Admin, Staff Gudang, Manager).

| Kolom | Tipe Data | Keterangan |
| :--- | :--- | :--- |
| `id` | `INT UNSIGNED` | Primary Key, Auto Increment |
| `name` | `VARCHAR(60)` | Nama role (contoh: `Admin`, `Staff Gudang`) |
| `slug` | `VARCHAR(60)` | Kode unik role (`UNIQUE`, contoh: `staff-gudang`) |
| `description` | `VARCHAR(255)` | Deskripsi tugas role |
| `created_at` | `TIMESTAMP` | Waktu data dibuat |

### 2) Tabel `permissions`
Menyimpan daftar hak akses granular pada setiap modul (Create, Read, Update, Delete, Approve, Manage).

| Kolom | Tipe Data | Keterangan |
| :--- | :--- | :--- |
| `id` | `INT UNSIGNED` | Primary Key, Auto Increment |
| `module` | `VARCHAR(50)` | Nama kelompok modul (contoh: `Barang`, `Transaksi`, `RBAC`) |
| `name` | `VARCHAR(100)` | Nama izin yang tampil di UI Matriks RBAC |
| `slug` | `VARCHAR(80)` | Kode unik izin (`UNIQUE`, contoh: `items.create`) |
| `description` | `VARCHAR(255)` | Penjelasan fungsi izin |
| `created_at` | `TIMESTAMP` | Waktu data dibuat |

### 3) Tabel `role_permissions`
Tabel penghubung (*many-to-many*) yang menentukan permission apa saja yang dimiliki oleh sebuah role.

| Kolom | Tipe Data | Keterangan |
| :--- | :--- | :--- |
| `role_id` | `INT UNSIGNED` | Primary Key gabungan & Foreign Key → `roles.id` (`ON DELETE CASCADE`) |
| `permission_id` | `INT UNSIGNED` | Primary Key gabungan & Foreign Key → `permissions.id` (`ON DELETE CASCADE`) |

### 4) Tabel `users`
Menyimpan data akun login, identitas, status aktif, dan role pengguna.

| Kolom | Tipe Data | Keterangan |
| :--- | :--- | :--- |
| `id` | `INT UNSIGNED` | Primary Key, Auto Increment |
| `role_id` | `INT UNSIGNED` | Foreign Key → `roles.id` (`ON DELETE RESTRICT`) |
| `full_name` | `VARCHAR(100)` | Nama lengkap pengguna |
| `username` | `VARCHAR(50)` | Username login (`UNIQUE`) |
| `email` | `VARCHAR(120)` | Alamat email (`UNIQUE`) |
| `password_hash` | `VARCHAR(255)` | Hash password (`PASSWORD_BCRYPT`) |
| `is_active` | `TINYINT(1)` | Status akun (`1` = aktif, `0` = nonaktif) |
| `created_at` | `TIMESTAMP` | Waktu dibuat |
| `updated_at` | `TIMESTAMP` | Waktu terakhir diperbarui |

### 5) Tabel `categories`
Menyimpan kategori barang ATK.

| Kolom | Tipe Data | Keterangan |
| :--- | :--- | :--- |
| `id` | `INT UNSIGNED` | Primary Key, Auto Increment |
| `name` | `VARCHAR(80)` | Nama kategori (`UNIQUE`) |
| `description` | `VARCHAR(255)` | Keterangan kategori |
| `created_at` | `TIMESTAMP` | Waktu dibuat |

### 6) Tabel `units`
Menyimpan satuan ukur barang (Rim, Pcs, Box, Pack, Unit).

| Kolom | Tipe Data | Keterangan |
| :--- | :--- | :--- |
| `id` | `INT UNSIGNED` | Primary Key, Auto Increment |
| `name` | `VARCHAR(50)` | Nama satuan (`UNIQUE`) |
| `symbol` | `VARCHAR(20)` | Singkatan/simbol satuan |
| `created_at` | `TIMESTAMP` | Waktu dibuat |

### 7) Tabel `suppliers`
Menyimpan data pemasok barang ATK.

| Kolom | Tipe Data | Keterangan |
| :--- | :--- | :--- |
| `id` | `INT UNSIGNED` | Primary Key, Auto Increment |
| `name` | `VARCHAR(120)` | Nama perusahaan pemasok |
| `contact_person` | `VARCHAR(100)` | Nama kontak PIC |
| `phone` | `VARCHAR(30)` | Nomor telepon |
| `email` | `VARCHAR(120)` | Email supplier |
| `address` | `TEXT` | Alamat lengkap |
| `created_at` | `TIMESTAMP` | Waktu dibuat |

### 8) Tabel `items`
Menyimpan master data barang persediaan, stok aktual, batas stok minimum, dan lokasi rak.

| Kolom | Tipe Data | Keterangan |
| :--- | :--- | :--- |
| `id` | `INT UNSIGNED` | Primary Key, Auto Increment |
| `code` | `VARCHAR(30)` | Kode barang (`UNIQUE`, contoh: `ATK-001`) |
| `name` | `VARCHAR(150)` | Nama barang |
| `category_id` | `INT UNSIGNED` | Foreign Key → `categories.id` |
| `unit_id` | `INT UNSIGNED` | Foreign Key → `units.id` |
| `stock` | `INT` | Jumlah stok saat ini |
| `min_stock` | `INT` | Batas minimum peringatan stok menipis |
| `location` | `VARCHAR(80)` | Lokasi penyimpanan (contoh: `Rak A-01`) |
| `description` | `TEXT` | Spesifikasi/catatan barang |
| `created_at` | `TIMESTAMP` | Waktu dibuat |
| `updated_at` | `TIMESTAMP` | Waktu terakhir diperbarui |

### 9) Tabel `stock_transactions`
Menyimpan seluruh transaksi barang masuk (`in`) dan barang keluar (`out`) beserta status persetujuan (`pending`, `approved`, `rejected`).

| Kolom | Tipe Data | Keterangan |
| :--- | :--- | :--- |
| `id` | `INT UNSIGNED` | Primary Key, Auto Increment |
| `transaction_code` | `VARCHAR(40)` | Nomor transaksi (`UNIQUE`, contoh: `TRX-IN-20261120-001`) |
| `item_id` | `INT UNSIGNED` | Foreign Key → `items.id` |
| `supplier_id` | `INT UNSIGNED` | Foreign Key → `suppliers.id` (`NULL` untuk barang keluar) |
| `user_id` | `INT UNSIGNED` | Foreign Key → `users.id` (petugas pencatat) |
| `approved_by` | `INT UNSIGNED` | Foreign Key → `users.id` (penyetuju transaksi) |
| `type` | `ENUM('in','out')` | Jenis transaksi (`in` = masuk, `out` = keluar) |
| `quantity` | `INT UNSIGNED` | Jumlah unit transaksi |
| `note` | `VARCHAR(255)` | Keperluan/catatan transaksi |
| `status` | `ENUM('pending','approved','rejected')` | Status persetujuan transaksi |
| `transaction_date` | `DATE` | Tanggal transaksi |
| `created_at` | `TIMESTAMP` | Waktu dibuat |
| `updated_at` | `TIMESTAMP` | Waktu terakhir diperbarui |
