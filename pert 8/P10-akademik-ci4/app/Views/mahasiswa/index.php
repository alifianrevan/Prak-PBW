<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Mahasiswa - Pertemuan 10</title>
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

        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
            <a href="<?= base_url('mahasiswa/tambah'); ?>" class="btn btn-primary btn-sm">Tambah Mahasiswa</a>

            <form action="<?= base_url('mahasiswa'); ?>" method="get" class="d-flex gap-2">
                <input type="text" name="q" value="<?= esc($keyword ?? ''); ?>" class="form-control form-control-sm" placeholder="Cari NIM, nama, atau prodi">
                <button type="submit" class="btn btn-secondary btn-sm">Cari</button>
                <?php if (!empty($keyword)): ?>
                    <a href="<?= base_url('mahasiswa'); ?>" class="btn btn-outline-secondary btn-sm">Reset</a>
                <?php endif; ?>
            </form>
        </div>

        <div class="table-responsive">
            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>NIM</th>
                        <th>Nama</th>
                        <th>Prodi</th>
                        <th>IPK</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($mahasiswa)): ?>
                        <?php $no = 1; foreach ($mahasiswa as $mhs): ?>
                            <?php
                                $ipkVal = (float) $mhs['ipk'];
                                if ($ipkVal >= 3.50) {
                                    $badgeClass = 'bg-success';
                                    $statusText = 'Cumlaude';
                                } elseif ($ipkVal >= 2.75) {
                                    $badgeClass = 'bg-primary';
                                    $statusText = 'Memuaskan';
                                } else {
                                    $badgeClass = 'bg-warning text-dark';
                                    $statusText = 'Pembinaan';
                                }
                            ?>
                            <tr>
                                <td><?= $no++; ?></td>
                                <td><?= esc($mhs['nim']); ?></td>
                                <td><?= esc($mhs['nama']); ?></td>
                                <td><?= esc($mhs['prodi']); ?></td>
                                <td><?= esc(number_format($ipkVal, 2)); ?></td>
                                <td><span class="badge <?= $badgeClass; ?>"><?= $statusText; ?></span></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" class="text-center text-muted">Belum ada data mahasiswa.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>
