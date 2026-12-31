<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Mahasiswa - Pertemuan 10</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand" href="<?= base_url('dashboard'); ?>">Sistem Akademik</a>
            <div class="navbar-nav ms-auto">
                <a class="nav-link" href="<?= base_url('dashboard'); ?>">Dashboard</a>
                <a class="nav-link active" href="<?= base_url('mahasiswa'); ?>">Mahasiswa</a>
                <a class="nav-link" href="#">Dosen</a>
                <a class="nav-link" href="#">Mata Kuliah</a>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <div class="card" style="max-width: 550px;">
            <div class="card-body">
                <h4 class="card-title mb-3">Tambah Mahasiswa</h4>
                <form action="<?= base_url('mahasiswa/simpan'); ?>" method="post">
                    <?= csrf_field(); ?>

                    <div class="mb-3">
                        <label for="nim" class="form-label">NIM</label>
                        <input type="text" name="nim" id="nim" class="form-control" placeholder="Contoh: 4524210010" required>
                    </div>
                    <div class="mb-3">
                        <label for="nama" class="form-label">Nama</label>
                        <input type="text" name="nama" id="nama" class="form-control" placeholder="Masukkan nama lengkap" required>
                    </div>
                    <div class="mb-3">
                        <label for="prodi" class="form-label">Prodi</label>
                        <input type="text" name="prodi" id="prodi" class="form-control" placeholder="Contoh: Teknik Informatika" required>
                    </div>
                    <div class="mb-3">
                        <label for="ipk" class="form-label">IPK (0.00 - 4.00)</label>
                        <input type="number" name="ipk" id="ipk" step="0.01" min="0" max="4" class="form-control" placeholder="Contoh: 3.75" required>
                    </div>

                    <button type="submit" class="btn btn-primary">Simpan</button>
                    <a href="<?= base_url('mahasiswa'); ?>" class="btn btn-secondary">Kembali</a>
                </form>
            </div>
        </div>
    </div>
</body>
</html>
