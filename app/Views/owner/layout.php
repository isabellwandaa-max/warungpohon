<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title><?= e($title ?? 'Owner') ?> · Warung Pohon</title>
    <style>
        <?= file_get_contents(FCPATH . 'assets/style.php') ?>
    </style>
</head>
<body>
<div class="adm">
    <aside class="side">
        <div class="brand">
            <div class="logo">🌳</div>
            <div><b>Warung Pohon</b><br><span style="font-size:12px;opacity:.7">Sistem Penjualan</span></div>
        </div>
        <nav>
            <?php foreach ($nav as $k => $t): ?>
                <a class="<?= $k === $active ? 'on' : '' ?>" href="<?= base_url('owner/' . $k) ?>"><?= $t ?></a>
            <?php endforeach; ?>
        </nav>
        <div class="me">
            <div class="av"><?= e(strtoupper($user['username'][0])) ?></div>
            <div>
                <b><?= e($user['username']) ?></b><br>
                <a style="font-size:12px;opacity:.8" href="<?= base_url('logout') ?>">
                    <?= $user['role'] === 'Owner' ? 'Pemilik' : 'Kasir' ?> · Keluar
                </a>
            </div>
        </div>
    </aside>
    <main class="main">
        <?= $this->renderSection('content') ?>
    </main>
</div>
</body>
</html>