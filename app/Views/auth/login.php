<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Masuk · Warung Pohon</title>
    <style>
        <?= file_get_contents(FCPATH . 'assets/style.php') ?>
    </style>
</head>
<body>
<div class="login">
    <div class="l grad">
        <div class="logo">🌳</div>
        <h1>Warung Pohon</h1>
        <div style="opacity:.8">Sistem Informasi Penjualan</div>
        <ul>
            <li>✔ &nbsp;Pesanan masuk tertata per nomor meja</li>
            <li>✔ &nbsp;Verifikasi pembayaran tunai &amp; QRIS</li>
            <li>✔ &nbsp;Laporan penjualan harian dan bulanan</li>
        </ul>
    </div>
    <div class="r">
        <form class="card" method="post" action="<?= base_url('login') ?>">
            <?= csrf_field() ?>
            <h1 style="margin:0">Masuk</h1>
            <div class="mut">Khusus Owner dan Kasir Warung Pohon</div>
            <?php if (! empty($err)): ?>
                <div class="alert err"><?= e($err) ?></div>
            <?php endif; ?>
            <label style="margin-top:24px">Username</label>
            <input name="username" required autofocus>
            <label>Password</label>
            <input type="password" name="password" required>
            <button class="btn" style="margin-top:26px">Masuk</button>
            <p class="mut" style="text-align:center;font-size:12px">Lupa akses? Hubungi Owner.</p>
        </form>
    </div>
</div>
</body>
</html>