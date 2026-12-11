<?= $this->extend('layouts/app') ?>
<?= $this->section('content') ?>
<div class="form-narrow">
    <h1>Isi saldo</h1>
    <p class="muted">Saldo sekarang <strong><?= rupiah($user['saldo']) ?></strong>. Pembayaran diproses oleh Midtrans.</p>
    <form class="card" action="<?= site_url('topup') ?>" method="post">
        <?= csrf_field() ?>
        <label>Pilih nominal</label>
        <div class="chips">
            <?php foreach ($presets as $i => $p): ?>
            <label class="chip">
                <input type="radio" name="preset" value="<?= $p ?>" <?= $i === 1 ? 'checked' : '' ?>>
                <span><?= rupiah($p) ?></span>
            </label>
            <?php endforeach ?>
        </div>
        <div class="field">
            <label for="amount">Atau masukkan nominal lain</label>
            <input id="amount" name="amount" type="number" min="<?= $min ?>" max="<?= $max ?>" step="1000" value="<?= esc(old('amount', (string) $presets[1])) ?>" required>
            <div class="hint">Minimal <?= rupiah($min) ?>, maksimal <?= rupiah($max) ?>.</div>
        </div>
        <button class="btn btn-block" type="submit">Lanjut ke pembayaran</button>
    </form>
</div>
<?= $this->endSection() ?>
<?= $this->section('scripts') ?>
<script>
  // Memilih nominal cepat mengisi kolom nominal
  document.querySelectorAll('input[name=preset]').forEach(function (r) {
    r.addEventListener('change', function () { document.getElementById('amount').value = r.value; });
  });
</script>
<?= $this->endSection() ?>
