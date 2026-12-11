<?php $role = session()->get('role'); ?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= esc($title ?? 'E-Kantin') ?> · E-Kantin</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= base_url('assets/app.css') ?>">
    <?= $this->renderSection('head') ?>
</head>
<body>
<?php if (session()->get('user_id')): ?>
<header class="topbar">
    <div class="wrap topbar-inner">
        <a class="brand" href="<?= site_url('dashboard') ?>">
            <span class="brand-mark">E</span><span>E-Kantin</span>
        </a>
        <nav class="nav">
            <?php if ($role === 'admin'): ?>
                <a href="<?= site_url('admin') ?>" class="<?= url_is('admin') ? 'active' : '' ?>">Ringkasan</a>
                <a href="<?= site_url('admin/products/new') ?>" class="<?= url_is('admin/products*') ? 'active' : '' ?>">Tambah produk</a>
                <a href="<?= site_url('admin/users/new') ?>" class="<?= url_is('admin/users*') ? 'active' : '' ?>">Tambah pengguna</a>
            <?php else: ?>
                <a href="<?= site_url('kantin') ?>" class="<?= url_is('kantin') ? 'active' : '' ?>">Menu</a>
                <a href="<?= site_url('topup') ?>" class="<?= url_is('topup*') ? 'active' : '' ?>">Isi saldo</a>
            <?php endif ?>
        </nav>
        <div class="who">
            <span class="who-name"><?= esc(session()->get('nama')) ?></span>
            <span class="badge"><?= esc($role) ?></span>
            <form action="<?= site_url('logout') ?>" method="post">
                <?= csrf_field() ?>
                <button class="btn btn-ghost btn-sm" type="submit">Keluar</button>
            </form>
        </div>
    </div>
</header>
<?php endif ?>

<main class="wrap page">
    <?php if ($msg = session()->getFlashdata('message')): ?>
        <div class="alert alert-ok" role="status"><?= esc($msg) ?></div>
    <?php endif ?>
    <?php if ($err = session()->getFlashdata('error')): ?>
        <div class="alert alert-err" role="alert"><?= esc($err) ?></div>
    <?php endif ?>
    <?php if ($errs = session()->getFlashdata('errors')): ?>
        <div class="alert alert-err" role="alert">
            <ul><?php foreach ($errs as $e): ?><li><?= esc($e) ?></li><?php endforeach ?></ul>
        </div>
    <?php endif ?>

    <?= $this->renderSection('content') ?>
</main>

<footer class="wrap foot">E-Kantin · Sistem saldo kantin kampus</footer>
<?= $this->renderSection('scripts') ?>
</body>
</html>
