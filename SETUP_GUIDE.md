# SI-UMKM Pintar - Sistem Informasi UMKM

Sistem Informasi manajemen UMKM yang komprehensif dengan fitur Point of Sale (POS), inventory tracking, customer management, dan analisis keuangan berbasis AI (Gemini).

## Fitur Utama

✨ **Dashboard** - Ringkasan penjualan dan analisis data real-time
🛒 **POS (Kasir)** - Sistem penjualan terintegrasi dengan metode pembayaran beragam
📦 **Inventori** - Manajemen stok produk
👥 **Pelanggan** - Database pelanggan dan riwayat transaksi
💰 **Laporan Keuangan** - Analisis finansial dan laporan bulanan
🤖 **AI Insights** - Rekomendasi bisnis dari Gemini AI
📋 **Log Aktivitas** - Audit trail sistem

## Teknologi yang Digunakan

- **Backend**: Laravel 11 (Framework PHP)
- **Database**: SQLite / MySQL
- **Frontend**: Blade Templates + Tailwind CSS
- **AI Integration**: Google Gemini API
- **Icons**: Font Awesome

## Instalasi

### Prasyarat
- PHP 8.2 atau lebih tinggi
- Composer
- Git
- SQLite atau MySQL

### Langkah Instalasi

1. **Clone Repository**
```bash
git clone <repository-url>
cd c050424014_Penjualan_dan_Laporan_Keuangan_UMKM
```

2. **Install Dependencies**
```bash
composer install
```

3. **Setup Environment**
```bash
cp .env.example .env
php artisan key:generate
```

4. **Konfigurasi Database**
Edit file `.env`:
```env
DB_CONNECTION=sqlite
# atau
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=umkm_pintar
DB_USERNAME=root
DB_PASSWORD=
```

5. **Setup Gemini API (Opsional)**
Dapatkan API key dari [Google Generative AI](https://ai.google.dev/)
```env
GEMINI_API_KEY=your_api_key_here
```

6. **Jalankan Migrations**
```bash
php artisan migrate
```

7. **Seeder Data Awal**
```bash
php artisan db:seed
```

8. **Jalankan Development Server**
```bash
php artisan serve
```

Akses aplikasi di `http://localhost:8000`

## Akun Default

Setelah seeder, tersedia 3 akun:

| Username | Email | Password | Role |
|----------|-------|----------|------|
| Admin_UMKM | admin@umkm.com | password | Admin |
| Kasir_UMKM | kasir@umkm.com | password | Kasir |
| Owner_UMKM | owner@umkm.com | password | Owner |

## Struktur Folder

```
app/
├── Http/
│   └── Controllers/
│       ├── DashboardController.php
│       ├── POSController.php
│       ├── InventoryController.php
│       ├── CustomerController.php
│       ├── FinanceController.php
│       └── LogController.php
├── Models/
│   ├── User.php
│   ├── Produk.php
│   ├── Pelanggan.php
│   ├── Transaksi.php
│   ├── DetailTransaksi.php
│   ├── Pembayaran.php
│   ├── LaporanKeuangan.php
│   └── LogAktivitas.php
└── Services/
    └── GeminiService.php

database/
├── migrations/
└── seeders/

resources/
└── views/
    ├── layout.blade.php
    ├── dashboard/
    ├── pos/
    ├── inventory/
    ├── customers/
    ├── finance/
    └── logs/

config/
├── services.php (Konfigurasi Gemini API)
└── ...
```

## Fitur Penggunaan

### 1. Dashboard
- Statistik penjualan (pendapatan, produk terjual, pelanggan baru, laba)
- Tren penjualan bulanan
- Rekomendasi AI dari Gemini
- Alert stok hampir habis

### 2. POS (Kasir)
- Pencarian produk real-time
- Keranjang belanja interaktif
- Pilihan metode pembayaran (Tunai, Transfer, QRIS)
- Perhitungan otomatis PPN (11%)
- Pencatatan transaksi otomatis

### 3. Inventori
- Daftar lengkap produk
- Tambah, edit, hapus produk
- Tracking stok otomatis dari transaksi
- Indikator stok rendah

### 4. Pelanggan
- Database pelanggan
- Tambah, edit, hapus pelanggan
- Pencatatan kontak dan alamat

### 5. Laporan Keuangan
- Laporan keuangan bulanan
- Ringkasan pendapatan dan pengeluaran
- Detail transaksi per periode
- Fitur cetak laporan

### 6. Log Aktivitas
- Pencatatan semua aktivitas sistem
- Filter berdasarkan pengguna dan aksi
- Timeline aktivitas

## Database Schema

### Users Table
```sql
CREATE TABLE users (
    id_user BIGINT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(255) UNIQUE NOT NULL,
    email VARCHAR(255) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'kasir', 'owner') DEFAULT 'kasir',
    ...
);
```

### Produk Table
```sql
CREATE TABLE produk (
    id_produk BIGINT PRIMARY KEY AUTO_INCREMENT,
    nama_produk VARCHAR(255) NOT NULL,
    harga INT NOT NULL,
    stok INT NOT NULL,
    ...
);
```

### Transaksi Table
```sql
CREATE TABLE transaksi (
    id_transaksi BIGINT PRIMARY KEY AUTO_INCREMENT,
    id_user BIGINT,
    id_pelanggan BIGINT NOT NULL,
    id_laporan BIGINT,
    id_pembayaran BIGINT NOT NULL,
    tgl_transaksi TIMESTAMP,
    total_harga INT NOT NULL,
    FOREIGN KEY (id_user) REFERENCES users(id_user),
    FOREIGN KEY (id_pelanggan) REFERENCES pelanggan(id_pelanggan),
    FOREIGN KEY (id_laporan) REFERENCES laporan_keuangan(id_laporan),
    FOREIGN KEY (id_pembayaran) REFERENCES pembayaran(id_pembayaran)
);
```

### Detail Transaksi Table
```sql
CREATE TABLE detail_transaksi (
    id_transaksi BIGINT,
    id_produk BIGINT,
    jumlah INT NOT NULL,
    harga_satuan INT NOT NULL,
    subtotal INT NOT NULL,
    PRIMARY KEY (id_transaksi, id_produk),
    FOREIGN KEY (id_transaksi) REFERENCES transaksi(id_transaksi),
    FOREIGN KEY (id_produk) REFERENCES produk(id_produk)
);
```

## Integrasi Gemini AI

Sistem menggunakan Google Gemini API untuk memberikan rekomendasi bisnis otomatis berdasarkan data finansial. Untuk mengaktifkannya:

1. Dapatkan API Key dari [Google AI Studio](https://aistudio.google.com/app/apikey)
2. Tambahkan ke file `.env`:
   ```env
   GEMINI_API_KEY=your_key_here
   ```
3. Restart server Laravel

## API Endpoints

### Dashboard
- `GET /dashboard` - Halaman dashboard

### POS
- `GET /pos` - Halaman kasir
- `POST /pos/process` - Proses transaksi

### Inventory
- `GET /inventory` - Daftar produk
- `GET /inventory/create` - Form tambah produk
- `POST /inventory` - Simpan produk baru
- `GET /inventory/{id}/edit` - Form edit produk
- `PUT /inventory/{id}` - Update produk
- `DELETE /inventory/{id}` - Hapus produk

### Customers
- `GET /customers` - Daftar pelanggan
- `GET /customers/create` - Form tambah pelanggan
- `POST /customers` - Simpan pelanggan
- `GET /customers/{id}/edit` - Form edit pelanggan
- `PUT /customers/{id}` - Update pelanggan
- `DELETE /customers/{id}` - Hapus pelanggan

### Finance
- `GET /finance` - Daftar laporan keuangan
- `GET /finance/{id}` - Detail laporan
- `GET /finance/{id}/print` - Cetak laporan

### Logs
- `GET /logs` - Daftar log aktivitas

## Troubleshooting

### Masalah Umum

**Tabel tidak ditemukan**
```bash
php artisan migrate:fresh --seed
```

**Gemini API tidak berfungsi**
- Pastikan GEMINI_API_KEY sudah benar di `.env`
- Cek koneksi internet
- Periksa log: `storage/logs/laravel.log`

**Masalah performa POS**
- Tambah index di database untuk query yang sering
- Optimasi query dengan eager loading

## Fitur Tambahan yang Bisa Dikembangkan

- [ ] Sistem login dengan autentikasi
- [ ] Export laporan ke PDF/Excel
- [ ] Integrasi payment gateway (Midtrans, dll)
- [ ] Barcode scanning
- [ ] WhatsApp notification
- [ ] Multi-branch support
- [ ] Analytics dashboard yang lebih advanced
- [ ] SMS notifikasi untuk stok rendah
- [ ] API dokumentasi (Swagger)

## Kontribusi

Jika ada saran atau perbaikan, silakan buat pull request atau buka issue.

## Lisensi

Proyek ini dibuat untuk keperluan akademik dan UMKM lokal. Silakan gunakan dan modifikasi sesuai kebutuhan.

## Support

Untuk bantuan lebih lanjut, hubungi developer atau buat issue di repository.

---

**Dibuat dengan ❤️ untuk UMKM Indonesia**
