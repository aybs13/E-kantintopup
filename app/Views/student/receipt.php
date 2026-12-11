<?= $this->extend('layouts/app') ?>
<?= $this->section('content') ?>
<div class="card receipt">
    <div style="text-align:center;margin-bottom:12px">
        <span class="brand-mark" style="margin:0 auto 10px">E</span>
        <h1 style="font-size:1.3rem">Struk pembelian</h1>
        <div class="muted small">#<?= (int) $transaction['id'] ?> · <?= tanggal($transaction['created_at']) ?></div>
    </div>
    <div class="receipt-row"><span>Produk</span><strong><?= esc($transaction['product_name'] ?? 'Produk dihapus') ?></strong></div>
    <div class="receipt-row"><span>Jumlah</span><span><?= (int) $transaction['quantity'] ?></span></div>
    <div class="receipt-row"><span>Harga satuan</span><span><?= rupiah((int) $transaction['total_price'] / max(1, (int) $transaction['quantity'])) ?></span></div>
    <div class="receipt-row receipt-total"><span>Total</span><span><?= rupiah($transaction['total_price']) ?></span></div>
    <p class="muted small" style="text-align:center">Dibayar dengan saldo E-Kantin atas nama <?= esc(session()->get('nama')) ?>.</p>
    <div class="no-print" style="display:flex;gap:10px;margin-top:16px">
        <a class="btn btn-ghost btn-block" href="<?= site_url('kantin') ?>">Kembali</a>
        <button class="btn btn-block" type="button" onclick="window.print()">Cetak</button>
    </div>
</div>
<?= $this->endSection() ?>
