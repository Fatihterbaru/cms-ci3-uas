<!DOCTYPE html>
<html>
<head>
    <title><?= $post->title ?></title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>
<body>

<div class="container mt-4">
    <h2><?= $post->title ?></h2>
    <small><?= $post->created_at ?></small>
    <hr>
    <p><?= nl2br($post->content) ?></p>

    <a href="<?= base_url() ?>">⬅ Kembali</a>
</div>

</body>
</html>
