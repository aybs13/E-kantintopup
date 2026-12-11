<?= $this->extend('layouts/app') ?>
<?= $this->section('content') ?>
<div class="auth">
    <div class="card auth-card">
        <div class="auth-brand">
            <div class="brand" style="color:#fff"><span class="brand-mark" style="background:#fff;color:var(--brand)">E</span><span>E-Kantin</span></div>
            <h1 style="color:#fff">Jajan di kantin kampus tanpa uang tunai.</h1>
            <ul>
                <li>Isi saldo lewat Midtrans (QRIS, e-wallet, transfer bank)</li>
                <li>Beli makanan dengan satu klik, saldo langsung terpotong</li>
                <li>Struk digital untuk setiap transaksi</li>
            </ul>
        </div>
        <div class="auth-form">
            <h2>Masuk</h2>
            <p class="muted">Gunakan akun yang diberikan admin kantin.</p>
            <form action="<?= site_url('login') ?>" method="post" novalidate>
                <?= csrf_field() ?>
                <div class="field">
                    <label for="username">Username</label>
                    <input id="username" name="username" type="text" autocomplete="username" value="<?= esc(old('username')) ?>" required autofocus>
                </div>
                <div class="field">
                    <label for="password">Password</label>
                    <input id="password" name="password" type="password" autocomplete="current-password" required>
                </div>
                <button class="btn btn-block" type="submit">Masuk</button>
            </form>
            <?php if (ENVIRONMENT !== 'production'): ?>
                <div class="demo">Akun demo (setelah <code>php spark db:seed DemoSeeder</code>):<br>
                    admin / admin123 · mahasiswa / mahasiswa123</div>
            <?php endif ?>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
