# Modul Product Management Service (CI4)

Dokumen ini merupakan panduan teknis dan operasional untuk pemeliharaan modul pengelolaan data produk internal perusahaan.

## 🛠️ 1. DOKUMENTASI TEKNIS (Arsitektur & Sistem)

### A. Struktur Arsitektur Perangkat Lunak
Modul ini dibangun menggunakan Framework CodeIgniter 4 dengan pola arsitektur **MVC (Model-View-Controller)** dan pemrograman berbasis objek (OOP):
- **Model (`App\Models\ProductModel`)**: Mengatur entitas data, interaksi database MySQL, dan aturan validasi data/gambar.
- **Controller (`App\Controllers\ProductController`)**: Mengontrol alur logika bisnis CRUD, upload file, pencarian, dan penanganan kesalahan.
- **Filter (`App\Filters\PerformanceFilter`)**: Berperan sebagai middleware global untuk logging aktivitas dan pemantauan performa (response time).
- **View (`App\Views\dashboard`)**: Antarmuka interaktif pengguna (UX) berbasis HTML, CSS, dan SweetAlert2.

### B. Skema Basis Data (MySQL)
Tabel `products` dirancang dengan struktur kolom sebagai berikut:
- `id` (INT, Primary Key, Auto Increment)
- `name` (VARCHAR 150, Not Null)
- `price` (DECIMAL 10,2, Not Null)
- `stock` (INT, Not Null)
- `category` (VARCHAR 100, Not Null)
- `image` (VARCHAR 255, Nullable)
- `created_at` / `updated_at` (DATETIME)

### C. Alur Logging & Pemantauan Performa
Setiap request HTTP akan melewati `PerformanceFilter`. Sistem akan menghitung durasi eksekusi menggunakan `timer()`. Hasil pemantauan dicatat secara otomatis pada berkas log lokal di direktori `writable/logs/log-YYYY-MM-DD.php`. Jika response time melebihi 300ms, sistem otomatis memicu status `CRITICAL` (Alert Notification).

---

## 👥 2. DOKUMENTASI PENGGUNA (Panduan Operasional)

### A. Langkah Instalasi Modul (Mode Offline)
1. Ekstrak folder proyek ke direktori server lokal Anda.
2. Impor berkas database MySQL yang disediakan melalui phpMyAdmin.
3. Sesuaikan konfigurasi database pada file `.env` di komputer Anda.
4. Pastikan file `sweetalert2.all.min.js` sudah berada di dalam folder `public/` atau melalui Pustaka SweetAlert2 via CDN.
5. Jalankan server lokal melalui terminal dengan perintah: `php spark serve --port 8081`.
6. Buka browser dan akses alamat URL: `http://localhost:8081/`.

### B. Cara Penggunaan Fitur Antarmuka
1. **Tambah Produk**: Isi seluruh field data pada formulir, pilih file gambar produk (JPG/PNG maks 2MB), lalu klik tombol **Simpan Produk**. Layar akan menampilkan animasi loading spinner sebelum pop-up sukses muncul.
2. **Pencarian Produk**: Masukkan kata kunci nama atau kategori pada kolom pencarian, lalu klik tombol **Cari**. Sistem akan menyaring data secara real-time. Klik **Reset** untuk menampilkan seluruh data kembali.
3. **Hapus Produk**: Klik tombol **Hapus** pada baris produk yang ingin dieliminasi. Konfirmasi pilihan Anda pada jendela peringatan SweetAlert2 yang muncul.
