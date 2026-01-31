<!DOCTYPE html>
<html>
<head>
    <title>Edit Artikel</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>
<body>

<div class="container mt-4">
    <h3>Edit Artikel</h3>

    <form method="post">
        <div class="mb-3">
            <input type="text" name="title" value="<?= $post->title ?>" class="form-control" required>
        </div>
        <div class="mb-3">
            <textarea name="content" class="form-control" rows="5" required><?= $post->content ?></textarea>
        </div>
        <button class="btn btn-warning">Update</button>
        <a href="<?= base_url('index.php/post') ?>" class="btn btn-secondary">Kembali</a>
    </form>
</div>

</body>
</html>
