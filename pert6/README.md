# Tugas 6 — Pertemuan 6 (Database `akademik1`)

- **Nama**: Alifian Revan Arnanta
- **NPM**: `4524210010`
- **Mata Kuliah**: Praktik - Pemrograman Berbasis Web (B)
- **Dosen Pengampu**: Ari Wibowo, S.Kom., M.Kom., C. Pro
- **Program Studi**: Teknik Informatika, Fakultas Teknik, Universitas Pancasila (2026)

---

## 1. Menjalankan Contoh Pertemuan 6
Aplikasi web CRUD data mahasiswa diintegrasikan dengan database `akademik1` melalui server lokal Laragon dan dijalankan via browser melalui URL lokal.

## 2. Modifikasi yang Dilakukan
1. **Menambah Fitur** — Menambahkan fitur pencarian (*search box*) pada `index.php` yang memungkinkan pengguna menyaring dan mencari data mahasiswa secara langsung berdasarkan nama atau program studi menggunakan query SQL dengan klausa `LIKE`.
2. **Styling (UI/UX)** — Memberikan perombakan desain visual pada tabel data di `index.php` menggunakan Tailwind CSS, berupa warna latar belang-belang (*zebra striping*), efek hover pada baris tabel, serta penyajian nilai IPK dalam bentuk badge kapsul berwarna.

## 3. Penjelasan 5 Bagian Kode Terpenting
1. `SELECT * FROM mahasiswa WHERE nim = '$nim'` (`edit.php`): Mengambil data spesifik satu mahasiswa berdasarkan parameter NIM untuk dimuat ke dalam formulir pengubahan data.
2. `UPDATE mahasiswa SET ... WHERE nim = '$nim'` (`update.php`): Memperbarui data mahasiswa di basis data secara selektif agar hanya mengubah baris data pemilik NIM yang bersangkutan.
3. `DELETE FROM mahasiswa WHERE nim = '$nim'` (`delete.php`): Menghapus baris rekaman mahasiswa secara permanen dari tabel berdasarkan parameter NIM yang diterima dari URL.
4. `onclick="return confirm('...')"` (`index.php`): Dialog konfirmasi JavaScript sebelum eksekusi hapus berjalan untuk mencegah kehilangan data akibat ketidaksengajaan klik.
5. `window.location.href = 'index.php'` (`store.php`, `update.php`, `delete.php`): Mengarahkan kembali tampilan peramban ke halaman utama tabel data secara otomatis setelah instruksi manipulasi data selesai.

## 4. Screenshot Sebelum & Sesudah Modifikasi

### Modifikasi 1: Menambahkan fitur pencarian data mahasiswa
- **Sebelum**:
  ![Sebelum modifikasi fitur pencarian](screenshots/p3_img1.png)

- **Sesudah**:
  ![Sesudah modifikasi fitur pencarian](screenshots/p3_img2.png)

### Modifikasi 2: Menambahkan styling table Tailwind CSS
- **Sebelum**:
  ![Sebelum modifikasi styling Tailwind CSS](screenshots/p4_img1.png)

- **Sesudah**:
  ![Sesudah modifikasi styling Tailwind CSS](screenshots/p4_img2.png)

## 5. Error yang Pernah Muncul
- **Error**: `Fatal error: Uncaught mysqli_sql_exception: Table 'akademik3.mahasiswa' doesn't exist in index.php on line 3`
- **Penyebab**: Halaman `index.php` langsung mengeksekusi query pemanggilan data (`SELECT * FROM mahasiswa`) ke database `akademik3`, padahal tabel `mahasiswa` belum pernah dibuat karena skrip inisialisasi tabel belum dijalankan.
- **Perbaikan**: Menjalankan skrip `setup.php` terlebih dahulu melalui peramban (`http://localhost/P_PBW/pertemuan-6/setup.php`) atau terminal Laragon agar tabel `mahasiswa` dan skema kolomnya berhasil di-generate secara otomatis sebelum halaman `index.php` diakses.
