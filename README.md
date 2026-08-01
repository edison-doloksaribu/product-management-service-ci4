# Product Management Service (CodeIgniter 4)

![PHP](https://img.shields.io/badge/PHP-8-blue)
![CodeIgniter](https://img.shields.io/badge/CodeIgniter-4-red)
![MySQL](https://img.shields.io/badge/MySQL-Database-orange)
![Bootstrap](https://img.shields.io/badge/Bootstrap-5-purple)
![Git](https://img.shields.io/badge/Git-Version_Control-black)

---

# Product Management Service

Product Management Service merupakan aplikasi web berbasis **CodeIgniter 4** yang dikembangkan sebagai implementasi penugasan pada **Sertifikasi Kompetensi Senior Programmer**.

Aplikasi ini menerapkan arsitektur **Model-View-Controller (MVC)**, prinsip **Object-Oriented Programming (OOP)**, **Query Builder**, **Logging & Monitoring**, serta **Pengujian Sistem** sesuai dengan unit kompetensi yang dipersyaratkan pada skema Senior Programmer.

---

# 📌 Latar Belakang

Repository ini dibuat sebagai implementasi penugasan pada proses **Sertifikasi Kompetensi Senior Programmer**.

Pengembangan aplikasi dilakukan dengan menerapkan tahapan pengembangan perangkat lunak mulai dari:

- Analisis kebutuhan
- Perancangan User Experience (UX)
- Perancangan Entitas Database
- Perancangan Arsitektur Modul
- Implementasi Program
- Pengujian
- Logging
- Dokumentasi Teknis

Seluruh tahapan tersebut didokumentasikan sebagai bukti implementasi kompetensi yang dipersyaratkan dalam skema sertifikasi Senior Programmer.

---

# 🎯 Tujuan Proyek

Project ini bertujuan untuk mengimplementasikan sebuah modul manajemen produk yang mampu:

- Mengelola data produk
- Menampilkan daftar produk
- Menambah data produk
- Mengubah data produk
- Menghapus data produk
- Melakukan pencarian produk
- Mengunggah gambar produk
- Menerapkan logging performa aplikasi

Selain itu project ini juga bertujuan menunjukkan kemampuan pengembang dalam menerapkan prinsip-prinsip rekayasa perangkat lunak.

---

# 🚀 Fitur Utama

✔ Menampilkan daftar produk

✔ Menambahkan data produk

✔ Mengubah data produk

✔ Menghapus data produk

✔ Upload gambar produk

✔ Pencarian berdasarkan Nama Produk

✔ Pencarian berdasarkan Kategori

✔ Validasi Input

✔ SweetAlert2 Confirmation

✔ Monitoring Response Time

✔ Logging Aktivitas Sistem

---

# 🛠 Teknologi yang Digunakan

| Teknologi | Keterangan |
|------------|------------|
| PHP 8 | Bahasa Pemrograman |
| CodeIgniter 4 | Framework MVC |
| MySQL | Database Server |
| Bootstrap 5 | User Interface |
| SweetAlert2 | Dialog Interaktif |
| HTML5 | Struktur Halaman |
| CSS3 | Styling |
| JavaScript | Client Side Programming |
| Git | Version Control |
| GitHub | Source Code Repository |

---

# 📚 Unit Kompetensi yang Diimplementasikan

Project ini dikembangkan sebagai implementasi beberapa unit kompetensi pada Sertifikasi Senior Programmer.

| Kode Unit | Kompetensi |
|------------|----------------------------|
| J.620100.001.01 | Menganalisis Tools |
| J.620100.004.02 | Menggunakan Struktur Data |
| J.620100.006.01 | Merancang User Experience |
| J.620100.007.01 | Mengimplementasikan Rancangan Entitas |
| J.620100.008.01 | Merancang Arsitektur Modul |
| J.620100.010.02 | Menerapkan Object Oriented Programming |
| J.620100.011.02 | Menerapkan Algoritma CRUD dan Pencarian |
| J.620100.013.01 | Memecah Permasalahan Menjadi Subrutin |
| J.620100.016.01 | Pengujian Integrasi |
| J.620100.017.01 | Pengujian Sistem |
| J.620100.018.01 | Pengujian Stress |
| J.620100.023.01 | Code Review |
| J.620100.046.01 | Logging dan Monitoring |
| J.620100.049.01 | Dokumentasi Teknis |

---

# 🏛 Arsitektur Modul

Aplikasi menggunakan pola arsitektur **Model-View-Controller (MVC)**.

```
Browser
     │
     ▼
 Routes
     │
     ▼
Performance Filter
     │
     ▼
ProductController
     │
     ▼
ProductModel
     │
     ▼
 MySQL Database
     │
     ▼
Product View
     │
     ▼
 Browser
```

Komponen utama terdiri dari:

- Routes sebagai pengarah URL.
- Performance Filter sebagai middleware monitoring.
- ProductController sebagai pengendali logika bisnis.
- ProductModel sebagai pengelola akses data.
- MySQL sebagai penyimpanan data.
- View sebagai antarmuka pengguna.

---

# 📂 Struktur Folder

```
app
│
├── Config
│
├── Controllers
│      └── ProductController.php
│
├── Filters
│      └── PerformanceFilter.php
│
├── Models
│      └── ProductModel.php
│
├── Views
│      └── dashboard.php
│
public
│
writable
│
vendor
```

---

# 🗄 Struktur Database

Tabel utama yang digunakan adalah **products**.

| Field | Tipe Data |
|---------|-----------|
| id | INT |
| name | VARCHAR |
| category | VARCHAR |
| price | DECIMAL |
| stock | INT |
| image | VARCHAR |
| created_at | DATETIME |
| updated_at | DATETIME |

---

# 🔍 Algoritma Pencarian

Fitur pencarian menggunakan Query Builder CodeIgniter dengan klausa SQL LIKE.

Contoh implementasi:

```php
$products = $this->productModel
    ->like('name', $keyword)
    ->orLike('category', $keyword)
    ->findAll();
```

Algoritma ini memungkinkan pengguna mencari produk berdasarkan nama maupun kategori secara fleksibel.

---

# ⚙ Instalasi

Clone repository

```bash
git clone https://github.com/edison-doloksaribu/product-management-service-ci4.git
```

Masuk ke folder project

```bash
cd product-management-service-ci4
```

Install dependency

```bash
composer install
```

Salin file environment

```bash
cp env .env
```

Konfigurasikan database pada file `.env`. (Salin env.example menjadi .env kemudian sesuaikan konfigurasi database.)

Buat database MySQL.

-------Tabel DATABASE -------
CREATE TABLE products (
id INT AUTO_INCREMENT PRIMARY KEY,
name VARCHAR(150) NOT NULL,
price DECIMAL(10,2) NOT NULL,
stock INT NOT NULL,
category VARCHAR(100) NOT NULL,
image VARCHAR(255) DEFAULT NULL,
created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);
----------------------

Jalankan aplikasi

```bash
php spark serve
```

Buka browser

```
http://localhost:8080
```

---

# 📖 Cara Menggunakan

1. Tambahkan data produk.
2. Upload gambar produk.
3. Simpan data.
4. Edit data apabila diperlukan.
5. Cari produk berdasarkan nama atau kategori.
6. Hapus produk apabila tidak digunakan lagi.

---

# 📊 Logging & Monitoring

Aplikasi menerapkan Global Filter bernama **PerformanceFilter**.

Filter ini mencatat:

- HTTP Method
- URI
- HTTP Status
- Response Time
- Critical Alert jika waktu respons melebihi 300 ms

Log otomatis disimpan pada:

```
writable/logs/
```

Contoh log:

```
[MONITORING]
HTTP GET /products
Status : 200
Response Time : 45 ms
```

Apabila waktu respons melebihi batas yang ditentukan, sistem akan membuat log dengan level **critical** untuk membantu proses evaluasi performa aplikasi.

---

# 🧪 Pengujian

Pengujian yang dilakukan meliputi:

- Pengujian Integrasi
- Pengujian Sistem
- Pengujian Stress
- Code Review

Seluruh skenario pengujian berhasil dijalankan sesuai kebutuhan sistem.

---

# 📷 Screenshot

Tambahkan screenshot berikut ke folder **docs/**.

```
docs/

dashboard.png

tambah-produk.png

edit-produk.png

hapus-produk.png

hasil-pencarian.png

log-monitoring.png
```

Kemudian tampilkan seperti berikut:

```markdown
## Dashboard

![Dashboard](docs/dashboard.png)

## Tambah Produk

![Tambah Produk](docs/tambah-produk.png)

## Edit Produk

![Edit Produk](docs/edit-produk.png)

## Hapus Produk

![Hapus Produk](docs/hapus-produk.png)

## Logging

![Logging](docs/log-monitoring.png)
```

---

# 📄 Dokumentasi

Dokumentasi project meliputi:

- Analisis Kebutuhan
- Perancangan UX
- Diagram Entitas
- Diagram Arsitektur Modul
- Implementasi Program
- Pengujian
- Logging
- Dokumentasi Teknis

---

# 👨‍💻 Developer

**Edison Doloksaribu**

Senior Programmer Certification Project

GitHub

https://github.com/edison-doloksaribu

---

# 📜 Lisensi

Repository ini dibuat sebagai **portofolio pengembangan aplikasi** dan sebagai **implementasi penugasan pada Sertifikasi Kompetensi Senior Programmer**.

Seluruh source code disediakan untuk tujuan pembelajaran, dokumentasi, dan pengembangan kemampuan di bidang rekayasa perangkat lunak.
