<?php /** @var array $o */ ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Beri Ulasan</title>
    <style>
        <?= file_get_contents(FCPATH . 'assets/style.php') ?>
    </style>
</head>
<body>
<div class="m">
    <div class="head grad" style="padding-bottom:70px">
        <h1>Beri Ulasan</h1>
        <p><?= ($o['tipe_pesanan'] ?? 'Dine In') === 'Takeaway' ? 'Takeaway' : 'Meja ' . e($o['nomor_meja']) ?> · <?= e($o['nama_pelanggan'] ?: 'Tamu') ?></p>
    </div>

    <form method="post" action="<?= base_url('review/' . $id) ?>">
        <?= csrf_field() ?>

        <div class="card" style="margin-top:-62px;text-align:center">
            <div class="ico" style="margin:0 auto;border-radius:50%;background:var(--gl)">🌳</div>
            <b style="display:block;margin:10px 0 2px;font-size:17px">Bagaimana pengalamanmu?</b>
            <span class="mut">Beri nilai untuk Warung Pohon</span>
            <div class="stars" style="margin-top:16px">
                <?php for ($i = 5; $i >= 1; $i--): ?>
                    <input type="radio" name="rating" id="s<?= $i ?>" value="<?= $i ?>" <?= $i == 4 ? 'checked' : '' ?>>
                    <label for="s<?= $i ?>">★</label>
                <?php endfor; ?>
            </div>
        </div>

        <div class="card">
            <b>Ceritakan pengalamanmu</b> <span class="mut">(opsional)</span>
            <textarea name="komentar" rows="4" maxlength="200" style="margin-top:12px"
                      placeholder="Tulis komentarmu tentang makanan, pelayanan, atau suasana di Warung Pohon..."></textarea>
        </div>

        <button class="btn or" style="margin-bottom:12px">Kirim Ulasan</button>
        <a class="btn out" href="<?= base_url('/') ?>">Lewati</a>
    </form>
</div>
</body>
</html>