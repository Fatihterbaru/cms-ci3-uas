<!DOCTYPE html>
<html>
<head>
    <title>Data Artikel</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>
<body>

<div class="container mt-4">
    <h3>Data Artikel</h3>

    <a href="<?= base_url('index.php/post/create') ?>" class="btn btn-primary mb-3">
        + Tambah Artikel
    </a>

    <table class="table table-bordered">
        <tr>
            <th>No</th>
            <th>Judul</th>
            <th>Tanggal</th>
            <th>Aksi</th>
        </tr>

        <?php $no=1; foreach($posts as $p): ?>
        <tr>
            <td><?= $no++ ?></td>
            <td><?= $p->title ?></td>
            <td><?= $p->created_at ?></td>
            <td>
                <a href="<?= base_url('index.php/post/edit/'.$p->id) ?>" class="btn btn-warning btn-sm">Edit</a>
                <a href="<?= base_url('index.php/post/delete/'.$p->id) ?>" 
                   onclick="return confirm('Hapus artikel?')" 
                   class="btn btn-danger btn-sm">Hapus</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>

    <a href="<?= base_url('index.php/dashboard') ?>">⬅ Kembali ke Dashboard</a>
</div>

</body>
</html>
