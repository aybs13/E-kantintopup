<?= $this->extend('layouts/app') ?>
<?= $this->section('content') ?>
<?php $editing = $product !== null; ?>
<div class="form-narrow">
    <a class="small" href="<?= site_url('admin') ?>">← Kembali ke ringkasan</a>
    <h1 style="margin-top:8px"><?= $editing ? 'Ubah produk' : 'Tambah produk' ?></h1>
    <form class="card" action="<?= site_url($editing ? 'admin/products/' . $product['id'] : 'admin/products') ?>" method="post" enctype="multipart/form-data">
        <?= csrf_field() ?>
        <div class="field">
            <label for="product_name">Nama produk</label>
            <input id="product_name" name="product_name" type="text" maxlength="120" value="<?= esc(old('product_name', $product['product_name'] ?? '')) ?>" required>
        </div>
        <div class="field">
            <label for="price">Harga (Rp)</label>
            <input id="price" name="price" type="number" min="100" step="100" value="<?= esc(old('price', (string) ($product['price'] ?? ''))) ?>" required>
        </div>
        <div class="field">
            <label for="image">Foto <?= $editing ? '(kosongkan bila tidak diganti)' : '' ?></label>
            <?php if ($editing && ($img = product_image($product['image']))): ?>
                <img class="thumb" style="width:96px;height:96px;margin-bottom:8px" src="<?= $img ?>" alt="">
            <?php endif ?>
            <input id="image" name="image" type="file" accept="image/jpeg,image/png,image/webp" <?= $editing ? '' : 'required' ?>>
            <div class="hint">JPG, PNG, atau WebP, maksimal 2 MB.</div>
        </div>
        <button class="btn btn-block" type="submit"><?= $editing ? 'Simpan perubahan' : 'Tambah produk' ?></button>
    </form>
</div>
<?= $this->endSection() ?>
