# Tugas 5 — Pertemuan 5 (Database `akademik2`)

- **Nama**: Alifian Revan Arnanta
- **NPM**: `4524210010`
- **Mata Kuliah**: Praktik - Pemrograman Berbasis Web (B)
- **Dosen Pengampu**: Ari Wibowo, S.Kom., M.Kom., C. Pro
- **Program Studi**: Teknik Informatika, Fakultas Teknik, Universitas Pancasila (2026)

---

## 1. Menjalankan Contoh Pertemuan 5
Aplikasi web berbasis PHP diintegrasikan dengan database `akademik2` melalui server lokal Laragon. Alur eksekusi dilakukan via browser melalui URL `http://localhost:8080/...` dengan urutan:
`form.php` (input data) → `simpan.php` (proses simpan ke database) → `data.php` (menampilkan data dari database).

## 2. Modifikasi yang Dilakukan
1. **Styling (UI/UX)** — Mengubah tampilan `data.php` yang semula hanya teks baris mentah tanpa format menjadi tampilan tabel modern bergaris (*zebra-striped table*) dengan header berwarna, efek hover baris, serta badge warna untuk predikat kelulusan.
2. **Fungsional (Validasi & Filter Bisnis)** — Menambahkan validasi ganda rentang nilai IPK (`0.00 - 4.00`) pada sisi klien (`form.php`) dan sisi server (`simpan.php`), serta menambahkan penentuan predikat akademik dinamis (`"Cumlaude"` untuk `IPK >= 3.50` dan `"Sangat Memuaskan"` untuk `IPK < 3.50`).

## 3. Penjelasan 5 Bagian Kode Terpenting
1. `mysqli_select_db($koneksi, $dbname)`: Berfungsi menetapkan secara eksplisit database target (`akademik2`) yang aktif digunakan setelah proses koneksi awal berhasil terbentuk.
2. `input type="number" step="0.01" min="0" max="4.00"`: Atribut validasi sisi antarmuka (*frontend*) pada `form.php` yang membatasi input pengguna agar hanya bisa memasukkan angka desimal dua digit pada rentang nilai IPK yang valid (`0.00` hingga `4.00`).
3. `$_POST['nim']`, `$_POST['nama']`, `$_POST['email']`: Variabel superglobal PHP yang berfungsi menangkap seluruh payload data input yang dikirimkan oleh browser melalui metode HTTP POST pada `form.php` untuk diolah di `simpan.php`.
4. `htmlspecialchars($data['nama'])`: Fungsi sanitasi data keluaran pada `data.php` yang mengubah karakter khusus HTML menjadi entitas teks aman untuk mencegah celah keamanan *Cross-Site Scripting* (XSS).
5. `mysqli_set_charset($koneksi, 'utf8mb4')`: Menyetel standar encoding karakter antara aplikasi PHP dan server database MySQL ke format `utf8mb4` agar karakter khusus dan tanda baca tersimpan serta terbaca sempurna.

## 4. Screenshot Sebelum & Sesudah Modifikasi

### Modifikasi 1: Menambahkan UI di `form.php`
- **Sebelum**:
  ![Sebelum modifikasi UI form.php](screenshots/p3_img1.png)

- **Sesudah**:
  ![Sesudah modifikasi UI](screenshots/p4_img1.png)

### Modifikasi 2: Menambahkan filter Fungsional (Validasi & Filter Bisnis)
- **Sebelum (`form.php` & `simpan.php`)**:
  ![Sebelum modifikasi form.php dan simpan.php](screenshots/p4_img2.png)

- **Sesudah (`form.php` & `simpan.php`)**:
  ![Sesudah modifikasi form.php](screenshots/p5_img1.png)
  ![Sesudah modifikasi simpan.php](screenshots/p5_img2.png)

## 5. Error yang Pernah Muncul
- **Error**: `Fatal error: Uncaught mysqli_sql_exception: Duplicate entry '4524210010' for key 'nim'`
  ![Screenshot error duplicate entry](screenshots/p5_img3.png)
- **Penyebab**: Terjadi saat mencoba menambahkan data baru melalui `form.php` dengan nilai NIM yang sudah tersimpan sebelumnya di tabel `mahasiswa` database `akademik2`. Karena kolom `nim` diproteksi dengan constraint `UNIQUE KEY`, MySQL otomatis menolak baris dengan kunci identik dan melemparkan exception.
- **Perbaikan**: Menambahkan blok penanganan error (`try-catch`) pada file `simpan.php` untuk menangkap kode exception `1062` (*duplicate entry*), sehingga sistem menampilkan pesan peringatan ramah pengguna alih-alih mengalami crash layar putih (*fatal error*).
