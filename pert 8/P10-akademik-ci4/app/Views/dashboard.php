<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= esc($title) ?> - Pertemuan 10</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand" href="<?= base_url('dashboard'); ?>">Sistem Akademik</a>
            <div class="navbar-nav ms-auto">
                <a class="nav-link active" href="<?= base_url('dashboard'); ?>">Dashboard</a>
                <a class="nav-link" href="<?= base_url('mahasiswa'); ?>">Mahasiswa</a>
                <a class="nav-link" href="#">Dosen</a>
                <a class="nav-link" href="#">Mata Kuliah</a>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <h3 class="mb-3"><?= esc($title) ?></h3>

        <div class="row">
            <?php foreach ($cards as $card): ?>
                <div class="col-md-3 mb-3">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title"><?= esc($card['label']) ?></h5>
                            <p class="card-text fs-4"><?= esc((string) $card['jumlah']) ?></p>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</body>
</html>
