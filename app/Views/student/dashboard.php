<?= $this->extend('layouts/app') ?>
<?= $this->section('content') ?>
<?php
$badge = static fn (string $s): string => match ($s) {
    'success' => 'badge-ok',
    'pending' => 'badge-warn',
    default   => 'badge-err',
};
?>
<div class="card wallet">
    <div>
        <div class="wallet-label">Saldo kamu</div>
        <div class="wallet-amount"><?= rupiah($user['saldo']) ?></div>
        <div class="wallet-meta"><?= esc($user['nama'] ?: $user['username']) ?><?= $user['nim'] ? ' · NIM ' . esc($user['nim']) : '' ?></div>
    </div>
    <a class="btn btn-light" href="<?= site_url('topup') ?>">+ Isi saldo</a>
</div>

<div class="grid cols-main" style="margin-top:8px">
    <section>
        <div class="section-head">
            <h2>Menu hari ini</h2>
            <span class="muted small"><?= count($products) ?> pilihan</span>
        </div>
        <?php if (! $products): ?>
            <div class="card empty">Belum ada menu. Admin bisa menambahkannya.</div>
        <?php else: ?>
        <div class="products">
            <?php foreach ($products as $p): ?>
            <article class="card product">
                <div class="product-img">
                    <?php if ($img = product_image($p['image'])): ?>
                        <img src="<?= $img ?>" alt="<?= esc($p['product_name']) ?>" loading="lazy">
                    <?php else: ?>
                        <span class="product-initial"><?= esc(mb_strtoupper(mb_substr($p['product_name'], 0, 1))) ?></span>
                    <?php endif ?>
                </div>
                <div class="product-body">
                    <div>
                        <div class="product-name"><?= esc($p['product_name']) ?></div>
                        <div class="product-price"><?= rupiah($p['price']) ?></div>
                    </div>
                    <form class="buy" action="<?= site_url('kantin/buy/' . $p['id']) ?>" method="post">
                        <?= csrf_field() ?>
                        <input class="qty" type="number" name="quantity" value="1" min="1" max="20" aria-label="Jumlah <?= esc($p['product_name']) ?>">
                        <button class="btn btn-block" type="submit" <?= $user['saldo'] < $p['price'] ? 'disabled title="Saldo tidak cukup"' : '' ?>>Beli</button>
                    </form>
                </div>
            </article>
            <?php endforeach ?>
        </div>
        <?php endif ?>
    </section>

    <aside class="stack" style="margin-top:28px">
        <div class="card">
            <h2>Riwayat belanja</h2>
            <?php if (! $transactions): ?>
                <p class="empty">Belum ada transaksi.</p>
            <?php else: ?>
            <div class="table-wrap">
                <table>
                    <tbody>
                    <?php foreach ($transactions as $t): ?>
                        <tr>
                            <td>
                                <div style="font-weight:600"><?= esc($t['product_name'] ?? 'Produk dihapus') ?> × <?= (int) $t['quantity'] ?></div>
                                <div class="muted small"><?= tanggal($t['created_at']) ?></div>
                            </td>
                            <td class="num">
                                <div style="font-weight:700"><?= rupiah($t['total_price']) ?></div>
                                <a class="small" href="<?= site_url('receipt/' . $t['id']) ?>">Struk</a>
                            </td>
                        </tr>
                    <?php endforeach ?>
                    </tbody>
                </table>
            </div>
            <?php endif ?>
        </div>

        <div class="card">
            <h2>Top-up terakhir</h2>
            <?php if (! $topups): ?>
                <p class="empty">Belum ada top-up.</p>
            <?php else: ?>
            <table>
                <tbody>
                <?php foreach ($topups as $t): ?>
                    <tr>
                        <td>
                            <div style="font-weight:600"><?= rupiah($t['amount']) ?></div>
                            <div class="muted small"><?= tanggal($t['created_at']) ?></div>
                        </td>
                        <td class="num">
                            <?php if ($t['status'] === 'pending'): ?>
                                <a class="badge <?= $badge($t['status']) ?>" href="<?= site_url('topup/status/' . $t['transaction_id']) ?>">cek status</a>
                            <?php else: ?>
                                <span class="badge <?= $badge($t['status']) ?>"><?= esc($t['status']) ?></span>
                            <?php endif ?>
                        </td>
                    </tr>
                <?php endforeach ?>
                </tbody>
            </table>
            <?php endif ?>
        </div>
    </aside>
</div>
<?= $this->endSection() ?>
