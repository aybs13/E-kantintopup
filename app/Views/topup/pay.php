<?= $this->extend('layouts/app') ?>
<?= $this->section('head') ?>
<script src="<?= esc($snapJs) ?>" data-client-key="<?= esc($clientKey) ?>"></script>
<?= $this->endSection() ?>
<?= $this->section('content') ?>
<div class="card form-narrow" style="margin:0 auto;text-align:center">
    <h1>Bayar top-up</h1>
    <p class="muted">Nominal</p>
    <div class="wallet-amount" style="color:var(--brand)"><?= rupiah($amount) ?></div>
    <p class="muted small">Kode pesanan <?= esc($orderId) ?></p>
    <button id="pay" class="btn btn-block" type="button" style="margin-top:12px">Bayar sekarang</button>
    <a class="btn btn-ghost btn-block" style="margin-top:10px" href="<?= site_url('kantin') ?>">Nanti saja</a>
</div>
<?= $this->endSection() ?>
<?= $this->section('scripts') ?>
<script>
  (function () {
    var statusUrl = <?= json_encode(site_url('topup/status/' . $orderId)) ?>;
    function go() { window.location.href = statusUrl; }
    function pay() {
      window.snap.pay(<?= json_encode($snapToken) ?>, { onSuccess: go, onPending: go, onError: go, onClose: go });
    }
    document.getElementById('pay').addEventListener('click', pay);
    pay();
  })();
</script>
<?= $this->endSection() ?>
