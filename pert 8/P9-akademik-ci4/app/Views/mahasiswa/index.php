<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Mahasiswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-4">
        <div class="mb-3">
            <a href="<?= base_url('dashboard'); ?>" class="btn btn-outline-secondary btn-sm">Dashboard</a>
            <a href="<?= base_url('mahasiswa'); ?>" class="btn btn-outline-primary btn-sm">Mahasiswa</a>
            <a href="#" class="btn btn-outline-secondary btn-sm">Dosen</a>
            <a href="#" class="btn btn-outline-secondary btn-sm">Mata Kuliah</a>
        </div>

        <div class="row mb-3">
            <div class="col-md-4 mb-2">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Mahasiswa</h5>
                        <p class="card-text fs-4"><?= count($mahasiswa); ?></p>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-2">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Dosen</h5>
                        <p class="card-text fs-4">25</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-2">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Mata Kuliah</h5>
                        <p class="card-text fs-4">40</p>
                    </div>
                </div>
            </div>
        </div>

        <hr>

        <h3>Data Mahasiswa</h3>
        <a href="<?= base_url('mahasiswa/tambah'); ?>" class="btn btn-primary btn-sm mb-3">Tambah Mahasiswa</a>

        <div class="table-responsive">
            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>NIM</th>
                        <th>Nama</th>
                        <th>Prodi</th>
                        <th>IPK</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($mahasiswa as $mhs): ?>
                        <tr>
                            <td><?= esc($mhs['nim']); ?></td>
                            <td><?= esc($mhs['nama']); ?></td>
                            <td><?= esc($mhs['prodi']); ?></td>
                            <td><?= esc($mhs['ipk']); ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>
