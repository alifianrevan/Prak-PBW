# Tugas 4 — Pertemuan 4 (Database `akademik1`)

- **Nama**: Alifian Revan Arnanta
- **NPM**: `4524210010`
- **Mata Kuliah**: Praktik - Pemrograman Berbasis Web (B)
- **Dosen Pengampu**: Ari Wibowo, S.Kom., M.Kom., C. Pro
- **Program Studi**: Teknik Informatika, Fakultas Teknik, Universitas Pancasila (2026)

---

## 1. Menjalankan Contoh Pertemuan 4
File `akademik1.sql` (berisi tabel `dosen`, `mahasiswa`, `mata_kuliah`, dan `krs` dengan relasi *foreign key* antar tabel) telah diimpor ke phpMyAdmin melalui Laragon.

## 2. Modifikasi yang Dilakukan
1. **Menambah field baru** — Menambahkan kolom `kuota_maksimal` bertipe `INT UNSIGNED` pada tabel `mata_kuliah` untuk membatasi jumlah mahasiswa yang dapat mengambil mata kuliah tersebut.
2. **Kondisi baru** — Menambahkan filter logika agregasi pada klausa `HAVING` (`COUNT(k.mahasiswa_id) >= mk.kuota_maksimal`) untuk mendeteksi mata kuliah yang status pendaftarannya sudah penuh atau mencapai batas kuota kelas.

## 3. Penjelasan 5 Bagian Kode Terpenting
1. `ADD UNIQUE KEY uq_krs (nim, kode_mk, semester, tahun_ajaran)`: Unique key pada tabel `krs` yang berfungsi menjamin integritas data transaksi agar seorang mahasiswa (`nim`) tidak dapat mengambil mata kuliah yang sama (`kode_mk`) lebih dari satu kali dalam periode semester dan tahun ajaran yang identik, sehingga mencegah duplikasi rencana studi.
2. `ADD KEY fk_mk_dosen (nidn)` dan `ADD KEY fk_krs_mk (kode_mk)`: Mendefinisikan *foreign key* yang menghubungkan entitas transaksi `krs` dengan entitas master `mata_kuliah`, serta `mata_kuliah` dengan dosen pengampu (melalui `nidn`). Indeks relasi ini mengoptimalkan kecepatan pencarian data saat menjalankan query multi-tabel (`JOIN`) sekaligus menjaga keterikatan antar tabel.
3. `status_krs enum('aktif','batal') NOT NULL DEFAULT 'aktif'`: Penggunaan tipe data `ENUM` pada kolom `status_krs` sebagai validasi domain data di level database, membatasi input nilai hanya pada `'aktif'` atau `'batal'` dengan nilai default otomatis `'aktif'`.
4. `ipk decimal(3,2) DEFAULT '0.00'`: Tipe data `DECIMAL(3,2)` pada tabel `mahasiswa` untuk menyimpan angka presisi tinggi dengan total 3 digit dan 2 digit di belakang koma (rentang `0.00` hingga `4.00`), mencegah ketidakakuratan pembulatan *floating-point*.
5. `MODIFY id bigint UNSIGNED NOT NULL AUTO_INCREMENT`: Penataan kolom `id` pada tabel `krs` sebagai *primary key* bertipe integer besar tanpa tanda negatif (`UNSIGNED`) yang bertambah otomatis setiap ada entri baru.

## 4. Screenshot Sebelum & Sesudah Modifikasi

### Modifikasi 1: Menambahkan kolom `kuota_maksimal` pada tabel `mata_kuliah`
- **Sebelum**:
  ![Sebelum modifikasi kuota_maksimal](screenshots/p3_img1.png)

- **Sesudah**:
  ![Sesudah modifikasi kuota_maksimal](screenshots/p4_img1.png)

### Modifikasi 2: Menambahkan filter kondisi kuota kelas (klausa `HAVING`)
- **Sebelum**:
  ![Sebelum modifikasi filter HAVING](screenshots/p4_img2.png)

- **Sesudah**:
  ![Sesudah modifikasi filter HAVING](screenshots/p4_img3.png)

## 5. Error yang Pernah Muncul
- **Error**: *Empty result set* / Hasil query bernilai kosong (`0 rows`) saat menjalankan query filter kuota kelas pada klausa `HAVING`.
- **Penyebab**: Nilai kolom `kuota_maksimal` pada tabel `mata_kuliah` secara default terisi angka `30`, sedangkan jumlah transaksi pendaftaran pada tabel `krs` baru berjumlah `1` mahasiswa per mata kuliah. Karena kondisi `HAVING total_pendaftar >= mk.kuota_maksimal` (`1 >= 30`) bernilai salah/*false*, sistem tidak memunculkan baris data.
- **Perbaikan**: Lakukan penyesuaian data kuota menggunakan query `UPDATE` pada tabel `mata_kuliah` (misalnya mengubah `kuota_maksimal` mata kuliah `IF201` menjadi `1`) agar kondisi batasan terpenuhi secara logis dan query agregasi dapat menampilkan kelas yang terdeteksi penuh sesuai skenario pengujian.
