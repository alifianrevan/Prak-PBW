<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= esc($title) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-4">
        <div class="mb-3">
            <a href="<?= base_url('dashboard'); ?>" class="btn btn-outline-primary btn-sm">Dashboard</a>
            <a href="<?= base_url('mahasiswa'); ?>" class="btn btn-outline-secondary btn-sm">Mahasiswa</a>
        </div>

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
