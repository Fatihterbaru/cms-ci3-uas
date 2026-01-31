<!DOCTYPE html>
<html>
<head>
    <title>Tambah Artikel</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>
<body>

<div class="container mt-4">
    <h3>Tambah Artikel</h3>

    <form method="post">
        <div class="mb-3">
            <input type="text" name="title" class="form-control" placeholder="Judul" required>
        </div>
        <div class="mb-3">
            <textarea name="content" class="form-control" rows="5" placeholder="Isi artikel" required></textarea>
        </div>
        <button class="btn btn-success">Simpan</button>
        <a href="<?= base_url('index.php/post') ?>" class="btn btn-secondary">Kembali</a>
    </form>
</div>

</body>
</html>
