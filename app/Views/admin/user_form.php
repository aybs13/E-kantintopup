<?= $this->extend('layouts/app') ?>
<?= $this->section('content') ?>
<?php
$editing = $account !== null;
$self    = $editing && (int) $account['id'] === (int) session()->get('user_id');
$role    = old('role', $account['role'] ?? 'mahasiswa');
?>
<div class="form-narrow">
    <a class="small" href="<?= site_url('admin') ?>">← Kembali ke ringkasan</a>
    <h1 style="margin-top:8px"><?= $editing ? 'Ubah pengguna' : 'Tambah pengguna' ?></h1>
    <form class="card" action="<?= site_url($editing ? 'admin/users/' . $account['id'] : 'admin/users') ?>" method="post" autocomplete="off">
        <?= csrf_field() ?>
        <div class="field">
            <label for="nama">Nama lengkap</label>
            <input id="nama" name="nama" type="text" maxlength="100" value="<?= esc(old('nama', $account['nama'] ?? '')) ?>">
        </div>
        <div class="field">
            <label for="username">Username</label>
            <input id="username" name="username" type="text" maxlength="50" value="<?= esc(old('username', $account['username'] ?? '')) ?>" required>
            <div class="hint">Huruf, angka, garis bawah, atau tanda hubung.</div>
        </div>
        <div class="field">
            <label for="password">Password <?= $editing ? '(kosongkan bila tidak diganti)' : '' ?></label>
            <input id="password" name="password" type="password" minlength="8" autocomplete="new-password" <?= $editing ? '' : 'required' ?>>
            <div class="hint">Minimal 8 karakter. Disimpan dalam bentuk hash.</div>
        </div>
        <div class="field">
            <label for="role">Role</label>
            <select id="role" name="role" <?= $self ? 'disabled' : '' ?>>
                <option value="mahasiswa" <?= $role === 'mahasiswa' ? 'selected' : '' ?>>Mahasiswa</option>
                <option value="admin" <?= $role === 'admin' ? 'selected' : '' ?>>Admin</option>
            </select>
            <?php if ($self): ?><input type="hidden" name="role" value="admin"><?php endif ?>
        </div>
        <div class="field">
            <label for="nim">NIM</label>
            <input id="nim" name="nim" type="text" maxlength="30" value="<?= esc(old('nim', $account['nim'] ?? '')) ?>">
        </div>
        <?php if (! $editing): ?>
        <div class="field">
            <label for="saldo">Saldo awal (Rp)</label>
            <input id="saldo" name="saldo" type="number" min="0" step="1000" value="<?= esc(old('saldo', '0')) ?>">
        </div>
        <?php else: ?>
            <p class="muted small">Saldo saat ini <?= rupiah($account['saldo']) ?>. Saldo hanya berubah lewat top-up dan pembelian.</p>
        <?php endif ?>
        <button class="btn btn-block" type="submit"><?= $editing ? 'Simpan perubahan' : 'Tambah pengguna' ?></button>
    </form>
</div>
<?= $this->endSection() ?>
