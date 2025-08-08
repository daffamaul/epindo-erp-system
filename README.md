# 🏭 ERP Sistem Pelapisan Logam – Laravel + Filament

## 📌 Deskripsi

Sistem ERP ini dibuat untuk  **PT. Elektroplating Superindo** , sebuah perusahaan yang bergerak di bidang **metal surface treatment** (pelapisan logam).

ERP ini mengelola  **bahan baku** ,  **proses produksi** ,  **produk jadi** ,  **penjualan & invoice** , hingga  **manajemen customer** .

---

## ⚙️ Fitur Utama

1. **Manajemen Bahan Baku**
   * Daftar bahan baku (`Raw Materials`)
   * Histori kedatangan barang (`Incoming`)
   * Otomatis update stok saat barang datang
2. **Produksi**
   * Proses produksi (`Production`)
   * Mengurangi stok bahan baku saat produksi
   * Menambah stok produk jadi (`Product`)
   * Validasi stok bahan baku sebelum produksi
3. **Penjualan & Invoice**
   * Membuat invoice (`Invoice`)
   * Menambahkan detail item invoice (`Invoice Item`) via **Repeater**
   * Mengurangi stok produk jadi saat dijual
   * Auto-generate nomor invoice format `INV-XXXX`
   * Download invoice sebagai **PDF**
4. **Customer Management**
   * Data customer (`Customer`)
   * Relasi ke histori bahan baku masuk dan invoice
5. **Manajemen Pengguna**
   * Role & permission via Filament
6. **Validasi Stok**
   * Tidak bisa produksi jika stok bahan baku tidak cukup
   * Tidak bisa invoice jika stok produk jadi tidak cukup
7. **Notifikasi**
   * Pesan error atau sukses saat stok tidak mencukupi atau transaksi berhasil

---

## 🛠️ Teknologi

* **Laravel 12**
* **Filament v3**
* **MySQL**
* **barryvdh/laravel-dompdf** (PDF)
* **TailwindCSS** (default dari Filament)
* **Node.js version 20.15.1 or above**
* **Composer veresion 2.8.3**
* **PHP version 8.4.1**

---

## 📂 Struktur Menu Dashboard

```
Dashboard
├── Manajemen Bahan Baku
│   ├── Daftar Bahan Baku (RawMaterialResource)
│   └── Kedatangan Barang (IncomingResource)
├── Produksi
│   ├── Proses Produksi (ProductionResource)
│   └── Produk Jadi (ProductResource)
├── Penjualan & Invoice
│   └── Daftar Invoice (InvoiceResource)
├── Customer
    └── Data Customer (CustomerResource)
```

---

## 🔗 Relasi Antar Tabel (ERD Ringkas)


* **Customer** → memiliki banyak `Incoming` & `Invoice`
* **RawMaterial** → memiliki banyak `Incoming`
* **Incoming** → milik `RawMaterial` & `Customer`
* **Production** → milik `Incoming`, memiliki banyak `Product`
* **Product** → milik `Production`, memiliki banyak `InvoiceItem`
* **Invoice** → milik `Customer`, memiliki banyak `InvoiceItem`
* **InvoiceItem** → milik `Invoice` & `Product`

---

## 📥 Instalasi

```bash
git clone https://github.com/daffamaul/epindo-erp-system.git
cd epindo-erp-sysem
composer install
cp .env.example .env
php artisan key:generate
```

Edit `.env` sesuai konfigurasi database, lalu:

```bash
php artisan migrate --seed
php artisan serve
```

Login:

```
email: test@example.com
password: password
```

---

## 📄 Alur Penting

### 1. Incoming → Update Stok Bahan Baku

* Saat create  **Incoming** , stok `RawMaterial` otomatis bertambah

### 2. Production → Kurangi Bahan Baku + Tambah Produk

* Saat create  **Production** , sistem:
  * Cek stok bahan baku cukup
  * Kurangi stok bahan baku
  * Tambahkan produk jadi

### 3. Invoice → Kurangi Stok Produk

* Saat create  **Invoice** , sistem:
  * Cek stok produk cukup
  * Kurangi stok produk sesuai item yang dijual
  * Hitung `total_amount` otomatis dari subtotal item

---

## 🖨 Cetak Invoice PDF

* Tombol **Download PDF** tersedia di halaman Invoice
* Format memuat:
  * Nomor Invoice
  * Tanggal
  * Customer
  * List produk, qty, harga, subtotal
  * Total amount
  * Catatan & status pembayaran

---

## 📌 Aturan Validasi

* ✅ Produksi dibatalkan jika stok bahan baku kurang
* ✅ Invoice dibatalkan jika stok produk jadi kurang
* ✅ Nomor invoice unik dan auto-generate

---

## 🧾 Nomor Batch

* **Nomor batch** digunakan untuk melacak bahan baku dari kedatangan (`Incoming`) hingga produk jadi.
* Format default: `BAT-XXXXX`
* Digunakan di produksi dan laporan agar traceable.
