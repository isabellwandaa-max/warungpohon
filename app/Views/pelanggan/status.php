<?php
/** @var array $o */
/** @var array $items */
$isCancelled = ($o['status_pesanan'] ?? '') === 'Dibatalkan';
$isExpired   = ($o['status_pembayaran'] ?? '') === 'Expired';
$isQris      = ($o['metode_pembayaran'] ?? '') === 'QRIS';
$isRejected  = ! empty($o['alasan_penolakan']);
$canUpload   = $isQris
    && ! $isCancelled
    && ! $isExpired
    && ($o['status_pembayaran'] ?? '') === 'Pending'
    && (empty($o['bukti_bayar']) || $isRejected);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <?php if (! $isExpired && ! $isCancelled): ?>
        <meta http-equiv="refresh" content="8">
    <?php endif; ?>
    <title>Status Pesanan</title>
    <style>
        <?= file_get_contents(FCPATH . 'assets/style.php') ?>
    </style>
</head>
<body>

<div class="m">
    <div class="head grad" style="padding-bottom:70px">
        <h1>Status Pesanan</h1>
        <p>
            <?= ($o['tipe_pesanan'] ?? 'Dine In') === 'Takeaway'
                ? 'Takeaway'
                : 'Meja ' . e($o['nomor_meja']) ?>
            · <?= e($o['nama_pelanggan'] ?: 'Tamu') ?>
        </p>
    </div>

    <div class="card" style="margin-top:-62px;text-align:center">
        <div class="ico" style="margin:0 auto;border-radius:50%;width:52px;height:52px;font-size:26px">
            <?= $isExpired ? '⌛' : $ico ?>
        </div>

        <b style="display:block;margin-top:10px;font-size:17px">
            <?= $isExpired ? 'Waktu pembayaran telah habis' : $judul ?>
        </b>

        <?php if ($isExpired): ?>
            <div class="mut" style="margin-top:8px">
                Pesanan QRIS ini kedaluwarsa karena pembayaran tidak diselesaikan
                dalam batas waktu 20 menit.
            </div>
            <div class="mut" style="margin-top:5px">
                Stok menu telah dikembalikan.
            </div>
        <?php elseif (($o['tipe_pesanan'] ?? '') === 'Takeaway' && $o['status_pesanan'] === 'Selesai'): ?>
            <div class="mut" style="margin-top:4px">
                Silakan ambil pesananmu di kasir
            </div>
        <?php endif; ?>

        <div class="steps">
            <?php foreach (['Menunggu', 'Diproses', 'Selesai'] as $i => $t): $on = $step > $i; ?>
                <div>
                    <div class="dot <?= $on ? 'on' : '' ?>">
                        <?= $on ? '✓' : $i + 1 ?>
                    </div>
                    <span class="<?= $on ? 'green' : 'mut' ?>">
                        <?= $t ?>
                    </span>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

    <div class="card row">
        <div>
            <span class="mut">Status pembayaran</span><br>
            <b style="font-size:16px">
                <?= $isQris ? 'Transfer / QRIS' : 'Tunai' ?>
            </b>
        </div>

        <div style="text-align:right">
            <span class="badge <?= $bayar[0] ?>">
                <?= $bayar[1] ?>
            </span><br>
            <span class="mut" style="font-size:11px">
                Diverifikasi Kasir
            </span>
        </div>
    </div>

    <?php if ($isExpired): ?>
        <div class="alert err">
            Pembayaran sudah kedaluwarsa. Unggah bukti pembayaran tidak dapat
            dilakukan untuk pesanan ini.
        </div>

    <?php elseif ($isCancelled): ?>
        <div class="alert err">
            <?= $isRejected ? 'Pesanan ditolak: ' . e($o['alasan_penolakan']) : 'Pesanan dibatalkan.' ?><br>
            <span style="font-size:12px">Silakan buat pesanan baru atau hubungi kasir.</span>
        </div>

    <?php elseif ($isRejected): ?>
        <div class="alert err">
            Bukti ditolak: <?= e($o['alasan_penolakan']) ?>
        </div>

        <?php if ($canUpload): ?>
            <a class="btn out" href="<?= base_url('upload/' . $id) ?>">
                Unggah Ulang Bukti
            </a>
            <div style="height:12px"></div>
        <?php endif; ?>

    <?php elseif ($canUpload): ?>
        <a class="btn or" href="<?= base_url('upload/' . $id) ?>">
            Unggah Bukti Pembayaran
        </a>
        <div style="height:12px"></div>

    <?php elseif ($isQris && ! empty($o['bukti_bayar'])): ?>
        <div class="alert">
            Bukti pembayaran sudah dikirim dan sedang menunggu verifikasi kasir.
        </div>
    <?php endif; ?>

    <div class="card">
        <b style="font-size:16px">Rincian pesanan</b>

        <hr style="border:0;border-top:1px solid var(--line)">

        <?php foreach ($items as $it): ?>
            <div class="line">
                <span>
                    <span class="mut b"><?= $it['jumlah'] ?>×</span>
                    &nbsp;<?= e($it['nama_menu'] ?? '-') ?>
                </span>
                <b><?= rp($it['subtotal']) ?></b>
            </div>
        <?php endforeach; ?>

        <hr style="border:0;border-top:1px solid var(--line)">

        <div class="row">
            <span class="mut">Total</span>
            <span class="total"><?= rp($o['total_harga']) ?></span>
        </div>
    </div>

    <?php if ($o['status_pesanan'] === 'Selesai'): ?>
        <a class="btn" style="margin-bottom:10px" href="<?= base_url('review/' . $id) ?>">
            Beri Ulasan ⭐
        </a>
    <?php endif; ?>

    <a class="btn out" href="<?= base_url('/') ?>">
        Pesan Menu Lagi
    </a>

    <p class="mut" style="text-align:center;font-size:12px">
        Halaman ini diperbarui otomatis saat Kasir mengubah status.
    </p>
</div>

</body>
</html>