<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>
<body>

<nav class="navbar navbar-dark bg-dark">
    <div class="container">
        <span class="navbar-brand">CMS Admin</span>
        <a href="<?= base_url('index.php/auth/logout') ?>" class="btn btn-danger btn-sm">Logout</a>
    </div>
</nav>

<div class="container mt-4">
    <h3>Dashboard</h3>
    <p>Selamat datang, <b><?= $this->session->userdata('username') ?></b></p>

    <a href="<?= base_url('index.php/post') ?>" class="btn btn-primary">
        Kelola Artikel
    </a>
</div>

</body>
</html>
