# POS EsTeh 🧋

**Point of Sale System for Es Teh Business**

POS EsTeh adalah aplikasi Point of Sale (POS) berbasis web yang dikembangkan untuk membantu proses operasional dan transaksi penjualan pada usaha warung es teh.

Aplikasi ini dirancang untuk mempermudah pengelolaan produk, kategori, stok, transaksi penjualan, serta pencatatan riwayat perubahan stok melalui satu sistem terintegrasi.

Project ini dikembangkan menggunakan Laravel sebagai backend dan React sebagai frontend dengan pendekatan REST API.

> **Project Status: In Development**

---

## 🎯 Project Objectives

Tujuan pengembangan POS EsTeh adalah:

- Mempermudah proses transaksi penjualan.
- Mengelola data produk dan kategori.
- Memantau ketersediaan stok produk.
- Mengotomatisasi pengurangan stok setelah transaksi berhasil.
- Menyediakan pencatatan riwayat transaksi.
- Menyediakan sistem pengelolaan berdasarkan hak akses pengguna.

## ✨ Planned Features

### 1. Authentication & Authorization
- Login dan logout pengguna.
- Role-based access control.
- Admin dan Kasir.

### 2. Product Management
- Create, Read, Update, Delete (CRUD) produk.
- Pengelolaan kategori produk.
- Pengaturan harga produk.
- Pengelolaan status aktif produk.

### 3. Inventory Management
- Pengelolaan stok berdasarkan jumlah produk.
- Penambahan dan penyesuaian stok.
- Pengurangan stok otomatis setelah transaksi.
- Riwayat perubahan stok.

### 4. Point of Sale
- Menampilkan katalog produk.
- Menambahkan produk ke keranjang.
- Mengatur kuantitas pembelian.
- Menghitung total pembayaran.
- Pembayaran tunai.
- Menghitung uang kembalian.

### 5. Transaction Management
- Pencatatan transaksi.
- Detail item transaksi.
- Riwayat transaksi penjualan.
- Pencatatan kasir yang menangani transaksi.

### 6. Dashboard & Reporting
- Ringkasan penjualan.
- Informasi jumlah transaksi.
- Riwayat penjualan.
- Laporan penjualan sederhana.

---

## 🛠️ Tech Stack

| Technology | Purpose |
|---|---|
| Laravel | Backend Framework |
| PHP | Backend Programming Language |
| React | Frontend Library |
| Vite | Frontend Build Tool |
| MySQL | Relational Database |
| Laravel Sanctum | API Authentication |
| Tailwind CSS | UI Styling |
| Git & GitHub | Version Control |
| Postman | API Testing |

## 🏗️ System Architecture

POS EsTeh menggunakan pendekatan separated frontend and backend dengan REST API sebagai penghubung keduanya.

```text
              POS EsTeh
                  |
          +-------+-------+
          |               |
       Frontend         Backend
          |               |
        React           Laravel
          |               |
          +------ REST API+
                  |
                MySQL
                  |
             Database
```

## 🗄️ Database Design

Database dirancang menggunakan relasi antar tabel untuk mengelola data operasional POS.

| Table | Description |
|---|---|
| users | Data pengguna dan role |
| kategoris | Kategori produk |
| produks | Informasi produk dan stok |
| transaksis | Data transaksi penjualan |
| item_transaksis | Detail produk dalam transaksi |
| perubahan_stoks | Riwayat perubahan stok |

## 👥 User Roles

| Role | Permissions |
|---|---|
| Admin | Mengelola produk, kategori, stok, pengguna, dan laporan |
| Kasir | Melakukan transaksi dan melihat riwayat transaksi |

## 💻 Development Environment

Project dikembangkan dan dijalankan secara lokal selama tahap pengembangan.

Deployment dan hosting belum termasuk dalam ruang lingkup pengembangan saat ini.

## 🚀 Future Development

POS EsTeh dirancang sebagai project yang dapat dikembangkan secara bertahap.

Beberapa kemungkinan pengembangan selanjutnya:

- Integrasi pembayaran digital.
- Cetak struk transaksi.
- Pengembangan laporan penjualan.
- Pengelolaan bahan baku.
- Dukungan multi-cabang.
- Deployment ke server.

## 📌 Project Scope

Pengembangan tahap awal difokuskan pada kebutuhan operasional dasar warung es teh, terutama pengelolaan produk, stok, dan transaksi pembayaran tunai.

Fitur tambahan akan dikembangkan berdasarkan kebutuhan operasional dan evaluasi penggunaan aplikasi.

---

**POS EsTeh**  
*Simplifying Daily Sales Operations.* 🧋