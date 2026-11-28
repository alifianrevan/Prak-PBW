# Tugas 7 — Pertemuan 7 (Aplikasi Penjualan MVC)

- **Nama**: Alifian Revan Arnanta
- **NPM**: `4524210010`
- **Mata Kuliah**: Praktik - Pemrograman Berbasis Web (B)
- **Dosen Pengampu**: Ari Wibowo, S.Kom., M.Kom., C. Pro
- **Program Studi**: Teknik Informatika, Fakultas Teknik, Universitas Pancasila (2026)

---

## 1. Ringkasan Aplikasi & Struktur MVC
Aplikasi `pert7/penjualan-mvc` mengelola data produk berbasis PHP OOP dengan pola MVC dan MySQL (`penjualan.produk`). Fitur CRUD dilengkapi rute `delete` serta penonaktifan `echo` pada `koneksi.php:33` agar redirect tetap bebas galat.

1. `koneksi.php` — Koneksi MySQLi serta pembuatan otomatis database dan tabel produk.
2. `index.php` — Front controller pengarah parameter `?action=` (`index`, `create`, `edit`, `delete`).
3. `models/ProdukModel.php` — Eksekusi query SQL CRUD dengan sanitasi input.
4. `controllers/ProdukController.php` — Penghubung input ke model, view, dan redirect halaman.
5. `views/produk/*.php` — Tampilan tabel daftar produk serta formulir tambah dan ubah data.

## 2. Hasil Running Program

### 2.1 Menampilkan Daftar Produk (Read — `index.php`)
Halaman utama memanggil `ProdukController::index()` untuk menampilkan seluruh data tabel `produk` dalam format Rupiah beserta tombol Tambah Produk, Edit, dan Hapus.

**Gambar 1. Tampilan Halaman Daftar Produk (`index.php`)**
![Tampilan Halaman Daftar Produk](screenshots/p2_img1.png)

### 2.2 Menambah Produk Baru (Create — `index.php?action=create`)
Formulir `create.php` menerima input nama produk, harga, dan stok (“Monitor LED 24 Inch”, `1850000`, `8`), lalu tombol Simpan menjalankan `insertProduk()` dan kembali ke daftar produk sebagai ID 4.

**Gambar 2a. Formulir Tambah Produk (`index.php?action=create`)**
![Formulir Tambah Produk](screenshots/p3_img1.png)

**Gambar 2b. Daftar Produk Setelah Data Baru Disimpan (ID 4)**
![Daftar Produk Setelah Data Baru Disimpan](screenshots/p3_img2.png)

### 2.3 Mengedit Data Produk (Update — `index.php?action=edit&id=4`)
Saat tautan Edit pada ID 4 diklik, `edit.php` memuat data lama untuk diperbarui menjadi “Monitor LED 27 Inch IPS”, harga `2350000`, dan stok `12` melalui `updateProduk()`.

**Gambar 3a. Formulir Edit Produk untuk ID 4 (`index.php?action=edit&id=4`)**
![Formulir Edit Produk untuk ID 4](screenshots/p4_img1.png)

**Gambar 3b. Daftar Produk Setelah Data ID 4 Diperbarui**
![Daftar Produk Setelah Data ID 4 Diperbarui](screenshots/p4_img2.png)

### 2.4 Menghapus Data Produk (Delete — `index.php?action=delete&id=4`)
Mengklik tautan Hapus pada baris ID 4 memicu dialog konfirmasi “Yakin ingin menghapus produk ini?”, lalu `deleteProduk(4)` menghapus data tersebut dari tabel `produk` di MySQL.

**Gambar 4a. Daftar Produk Sebelum Penghapusan (Fokus Aksi Hapus ID 4)**
![Daftar Produk Sebelum Penghapusan](screenshots/p5_img1.png)

**Gambar 4b. Daftar Produk Setelah Data ID 4 Dihapus**
![Daftar Produk Setelah Data ID 4 Dihapus](screenshots/p5_img2.png)
