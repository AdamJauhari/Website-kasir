# 🏪 Aplikasi Kasir (POS) & Gudang (Inventory) Terintegrasi
### Tugas UAS Pemrograman — Kelompok Kelas 3TI01

Aplikasi berbasis web yang mengintegrasikan fitur kasir (Point of Sales) dan manajemen gudang. Dibuat menggunakan Laravel, Tailwind CSS, Vanilla JS (Fetch API) dan MySQL.

## 🚀 Fitur Utama
1. **Modul Gudang (Inventory)**
   - CRUD data barang (Nama, SKU, Kategori, Harga Beli/Jual, Stok, Batas Stok Menipis)
   - Indikator peringatan visual saat stok barang menipis.
2. **Modul Kasir (Point of Sales)**
   - Halaman kasir interaktif dengan fitur pencarian barang real-time (AJAX / Fetch API).
   - Keranjang belanja dinamis.
   - Perhitungan total harga dan uang kembalian otomatis.
   - **Integrasi Penuh**: Checkout berhasil otomatis mengurangi stok di gudang menggunakan transaksi database yang aman (`DB::transaction`).
3. **Modul Riwayat (Laporan)**
   - Daftar riwayat transaksi beserta detail barang yang terjual.
   - Struk pembelian per transaksi.

---

## 🛠️ Cara Menjalankan Proyek (Setup)

Ikuti langkah-langkah di bawah ini untuk menjalankan aplikasi di komputer/laptop lokal Anda.

### 1. Persiapan Kebutuhan
Pastikan Anda sudah menginstal:
- **XAMPP / Laragon** (untuk MySQL dan PHP)
- **Composer** (Package manager untuk PHP)

### 2. Jalankan XAMPP
Buka **XAMPP Control Panel** dan klik **Start** pada service berikut:
- **Apache**
- **MySQL**

### 3. Setup Database (MySQL)
1. Buka browser dan akses **phpMyAdmin**: [http://localhost/phpmyadmin](http://localhost/phpmyadmin)
2. Buat database baru dengan nama: **`pos_inventory`**
3. Pastikan Collation diset ke `utf8mb4_unicode_ci` (opsional, disarankan).

### 4. Konfigurasi File `.env`
Buka proyek ini di Text Editor (VS Code), lalu buka file `.env`. Pastikan pengaturan databasenya sudah benar seperti ini:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=pos_inventory
DB_USERNAME=root
DB_PASSWORD=
```
*(Catatan: Secara default sudah dikonfigurasi seperti di atas).*

### 5. Install Dependencies (Composer)
Buka terminal/Command Prompt di dalam folder proyek ini, lalu jalankan:
```bash
composer install
```

### 6. Generate Application Key
Jalankan perintah berikut di terminal:
```bash
php artisan key:generate
```

### 7. Jalankan Migrasi Database
Jalankan perintah ini untuk membuat semua tabel (`products`, `transactions`, `transaction_details`) ke dalam database MySQL:
```bash
php artisan migrate
```

### 8. Jalankan Server Laravel
Mulai development server dengan perintah:
```bash
php artisan serve
```

### 9. Akses Aplikasi
Buka browser dan kunjungi tautan berikut:
- **Halaman Kasir (Utama)**: [http://127.0.0.1:8000](http://127.0.0.1:8000) atau [http://127.0.0.1:8000/cashier](http://127.0.0.1:8000/cashier)
- **Halaman Gudang**: [http://127.0.0.1:8000/inventory](http://127.0.0.1:8000/inventory)
- **Halaman Riwayat**: [http://127.0.0.1:8000/history](http://127.0.0.1:8000/history)

---

## 👨‍💻 Anggota Kelompok (Kelas 3TI01)
1. **Adam Arias Jauhari** (2322105018)
2. **Aidil Ilham Werfete** (2322105052)
3. **Vicky Maulana Romadan** (2322105049)
4. **Hafidh Tazakka** (2322105006)

**Universitas:** Universitas Cendekia Abditama
