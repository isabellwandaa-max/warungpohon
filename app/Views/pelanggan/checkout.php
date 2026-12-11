<?php /** @var array $rows @var int $total @var string $meja @var bool $mejaLocked @var string $mParam @var string $err */ ?>
<?php
$mParam     = $mParam ?? '';
$mejaLocked = ! empty($mejaLocked) && $meja !== '';
$linkBack   = base_url($mParam !== '' ? '?m=' . urlencode($mParam) : '/');
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Konfirmasi Pesanan</title>
    <style>
        <?= file_get_contents(FCPATH . 'assets/style.php') ?>
    </style>
</head>
<body>
<div class="m" style="padding-top:20px">
    <div class="row" style="justify-content:center;position:relative;margin-bottom:16px">
        <a href="<?= $linkBack ?>" class="logo"
           style="width:38px;height:38px;font-size:16px;position:absolute;left:0;border:1px solid var(--line)">‹</a>
        <b style="font-size:18px">Konfirmasi Pesanan</b>
    </div>

    <?php if (! empty($err)): ?>
        <div class="alert err"><?= e($err) ?></div>
    <?php endif; ?>

    <form id="formCheckout" method="post" action="<?= base_url('checkout') ?>">
        <?= csrf_field() ?>
        <input type="hidden" name="m" value="<?= e($mParam) ?>">
        <div class="card" style="padding:22px">
            <?php foreach ($rows as $m): ?>
                <div class="line">
                    <span><span class="mut b"><?= $m['qty'] ?>×</span> &nbsp;<?= e($m['nama_menu']) ?></span>
                    <b><?= rp($m['harga'] * $m['qty']) ?></b>
                </div>
            <?php endforeach; ?>
            <hr style="border:0;border-top:1px solid var(--line)">
            <div class="row"><span class="mut">Total</span><span class="total"><?= rp($total) ?></span></div>
        </div>

        <?php $tipe = $tipe ?? 'Dine In'; ?>
        <b style="display:block;margin-top:14px">Pesan untuk</b>
        <div class="row" style="gap:10px;margin:10px 0 12px">
            <label class="pay" style="flex:1;margin:0;justify-content:center">
                <input type="radio" name="tipe" value="dinein" <?= $tipe === 'Dine In' ? 'checked' : '' ?>>
                <b>Dine In</b>
            </label>
            <label class="pay" style="flex:1;margin:0;justify-content:center">
                <input type="radio" name="tipe" value="takeaway" <?= $tipe === 'Takeaway' ? 'checked' : '' ?>>
                <b>Takeaway</b>
            </label>
        </div>

        <div class="row" style="gap:10px;align-items:flex-start;margin:12px 0">
            <div id="boxMeja" style="width:35%">
                <label>NOMOR MEJA <?= $mejaLocked ? '🔒' : '' ?></label>
                <input id="inMeja" name="meja" value="<?= e($meja) ?>"
                       <?= $mejaLocked ? 'readonly' : '' ?>
                       style="text-align:center;font-weight:800;<?= $mejaLocked ? 'background:#eef6f0;color:#183b2b;cursor:not-allowed' : '' ?>">
            </div>
            <div style="flex:1">
                <label id="lbNama">NAMA (OPSIONAL)</label>
                <input id="inNama" name="nama" value="<?= e($nama ?? '') ?>" placeholder="Nama kamu" style="text-align:center;font-weight:800">
            </div>
        </div>

        <b>Pilih metode pembayaran</b><div style="height:10px"></div>
        <label id="payTunai" class="pay" style="margin-top:0">
            <span class="ico" style="width:56px;height:56px;font-size:26px">💵</span>
            <span style="flex:1"><b>Tunai</b><br><span class="mut">Bayar langsung ke Kasir</span></span>
            <input type="radio" name="metode" value="tunai">
        </label>
        <label class="pay">
            <span class="ico" style="width:56px;height:56px;font-size:26px;background:#e4f0e8">📱</span>
            <span style="flex:1"><b>QRIS</b><br><span class="mut">Unggah bukti pembayaran</span></span>
            <input type="radio" name="metode" value="qris" checked>
        </label>

        <div class="alert warn"><b>Status pembayaran tetap Pending</b><br>sampai pembayaran dikonfirmasi Kasir.</div>

        <button type="submit" id="btnCheckout" class="btn" style="margin-top:20px">Lanjutkan Pembayaran</button>
    </form>
</div>
<script>
    const atur = () => {
        const ta = document.querySelector('input[name=tipe]:checked').value === 'takeaway';
        document.getElementById('boxMeja').style.display = ta ? 'none' : '';
        document.getElementById('inMeja').required = !ta;
        document.getElementById('inNama').required = ta;
        document.getElementById('lbNama').textContent = ta ? 'NAMA (WAJIB)' : 'NAMA (OPSIONAL)';

        const payTunai = document.getElementById('payTunai');
        const radioTunai = payTunai.querySelector('input[name=metode]');
        const radioQris = document.querySelector('input[name=metode][value=qris]');
        if (ta) {
            payTunai.style.display = 'none';
            if (radioTunai.checked) {
                radioQris.checked = true;
            }
        } else {
            payTunai.style.display = '';
        }
    };
    document.querySelectorAll('input[name=tipe]').forEach(r => r.addEventListener('change', atur));
    atur();

    const formCheckout = document.getElementById('formCheckout');
    const btnCheckout  = document.getElementById('btnCheckout');
    let submitted = false;
    if (formCheckout && btnCheckout) {
        formCheckout.addEventListener('submit', (e) => {
            if (submitted) {
                e.preventDefault();
                return;
            }
            submitted = true;
            btnCheckout.disabled = true;
            btnCheckout.style.opacity = '0.7';
            btnCheckout.textContent = 'Memproses pesanan...';
        });
    }
</script>
</body>
</html>