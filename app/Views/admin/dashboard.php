<?= $this->extend('layouts/app') ?>
<?= $this->section('content') ?>
<h1>Ringkasan kantin</h1>
<p class="muted">Hari ini, <?= tanggal(date('Y-m-d H:i:s')) ?></p>

<div class="stats">
    <div class="card"><div class="stat-label">Penjualan hari ini</div><div class="stat-value"><?= rupiah($stats['sales_today']) ?></div><div class="muted small"><?= (int) $stats['orders_today'] ?> transaksi</div></div>
    <div class="card"><div class="stat-label">Mahasiswa terdaftar</div><div class="stat-value"><?= (int) $stats['students'] ?></div></div>
    <div class="card"><div class="stat-label">Total saldo mahasiswa</div><div class="stat-value"><?= rupiah($stats['balance']) ?></div></div>
    <div class="card"><div class="stat-label">Top-up berhasil</div><div class="stat-value"><?= rupiah($stats['topups']) ?></div></div>
</div>

<div class="section-head">
    <h2>Menu</h2>
    <a class="btn btn-sm" href="<?= site_url('admin/products/new') ?>">+ Tambah produk</a>
</div>
<div class="card table-wrap">
    <?php if (! $products): ?>
        <p class="empty">Belum ada produk.</p>
    <?php else: ?>
    <table>
        <thead><tr><th></th><th>Produk</th><th class="num">Harga</th><th class="num">Diperbarui</th><th></th></tr></thead>
        <tbody>
        <?php foreach ($products as $p): ?>
            <tr>
                <td style="width:56px">
                    <?php if ($img = product_image($p['image'])): ?>
                        <img class="thumb" src="<?= $img ?>" alt="">
                    <?php else: ?>
                        <span class="thumb"><?= esc(mb_strtoupper(mb_substr($p['product_name'], 0, 1))) ?></span>
                    <?php endif ?>
                </td>
                <td style="font-weight:600"><?= esc($p['product_name']) ?></td>
                <td class="num"><?= rupiah($p['price']) ?></td>
                <td class="num muted small"><?= tanggal($p['updated_at']) ?></td>
                <td>
                    <div class="actions">
                        <a class="btn btn-ghost btn-sm" href="<?= site_url('admin/products/' . $p['id'] . '/edit') ?>">Ubah</a>
                        <form action="<?= site_url('admin/products/' . $p['id'] . '/delete') ?>" method="post" onsubmit="return confirm('Hapus <?= esc($p['product_name'], 'js') ?>?')">
                            <?= csrf_field() ?>
                            <button class="btn btn-danger btn-sm" type="submit">Hapus</button>
                        </form>
                    </div>
                </td>
            </tr>
        <?php endforeach ?>
        </tbody>
    </table>
    <?php endif ?>
</div>

<div class="grid cols-main" style="grid-template-columns:minmax(0,1fr) minmax(0,1fr)">
    <section>
        <div class="section-head">
            <h2>Pengguna</h2>
            <a class="btn btn-sm" href="<?= site_url('admin/users/new') ?>">+ Tambah pengguna</a>
        </div>
        <div class="card table-wrap">
            <table>
                <thead><tr><th>Nama</th><th>Role</th><th class="num">Saldo</th><th></th></tr></thead>
                <tbody>
                <?php foreach ($users as $u): ?>
                    <tr>
                        <td>
                            <div style="font-weight:600"><?= esc($u['nama'] ?: $u['username']) ?></div>
                            <div class="muted small">@<?= esc($u['username']) ?><?= $u['nim'] ? ' · ' . esc($u['nim']) : '' ?></div>
                        </td>
                        <td><span class="badge"><?= esc($u['role']) ?></span></td>
                        <td class="num"><?= $u['role'] === 'mahasiswa' ? rupiah($u['saldo']) : '–' ?></td>
                        <td>
                            <div class="actions">
                                <a class="btn btn-ghost btn-sm" href="<?= site_url('admin/users/' . $u['id'] . '/edit') ?>">Ubah</a>
                                <?php if ((int) $u['id'] !== (int) session()->get('user_id')): ?>
                                <form action="<?= site_url('admin/users/' . $u['id'] . '/delete') ?>" method="post" onsubmit="return confirm('Hapus pengguna <?= esc($u['username'], 'js') ?>?')">
                                    <?= csrf_field() ?>
                                    <button class="btn btn-danger btn-sm" type="submit">Hapus</button>
                                </form>
                                <?php endif ?>
                            </div>
                        </td>
                    </tr>
                <?php endforeach ?>
                </tbody>
            </table>
        </div>
    </section>
    <section>
        <div class="section-head"><h2>Transaksi terbaru</h2></div>
        <div class="card table-wrap">
            <?php if (! $latest): ?>
                <p class="empty">Belum ada transaksi.</p>
            <?php else: ?>
            <table>
                <thead><tr><th>Pembeli</th><th>Item</th><th class="num">Total</th></tr></thead>
                <tbody>
                <?php foreach ($latest as $t): ?>
                    <tr>
                        <td><div style="font-weight:600"><?= esc($t['nama'] ?: ($t['username'] ?? '-')) ?></div><div class="muted small"><?= tanggal($t['created_at']) ?></div></td>
                        <td><?= esc($t['product_name'] ?? 'Produk dihapus') ?> × <?= (int) $t['quantity'] ?></td>
                        <td class="num" style="font-weight:700"><?= rupiah($t['total_price']) ?></td>
                    </tr>
                <?php endforeach ?>
                </tbody>
            </table>
            <?php endif ?>
        </div>
    </section>
</div>
<?= $this->endSection() ?>
