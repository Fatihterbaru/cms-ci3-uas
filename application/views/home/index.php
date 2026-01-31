<!DOCTYPE html>
<html>
<head>
    <title>My CMS</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>
<body>

<div class="container mt-4">
    <h2>Daftar Artikel</h2>

    <?php foreach($posts as $p): ?>
        <div class="card mb-3">
            <div class="card-body">
                <h4><?= $p->title ?></h4>
                <small><?= $p->created_at ?></small>
                <p><?= substr(strip_tags($p->content), 0, 150) ?>...</p>
                <a href="<?= base_url('index.php/home/detail/'.$p->id) ?>" class="btn btn-primary btn-sm">
                    Baca Selengkapnya
                </a>
            </div>
        </div>
    <?php endforeach; ?>

    <a href="<?= base_url('index.php/auth/login') ?>">Login Admin</a>
</div>

</body>
</html>
