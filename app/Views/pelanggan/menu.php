<?php /** @var array $items @var array $katList @var array $cart @var string $meja @var string $mParam */ ?>
<?php
$mParam = $mParam ?? '';
$linkMenu = static function (string $kat = '') use ($mParam): string {
    $qs = http_build_query(array_filter(['m' => $mParam, 'k' => $kat], static fn($v) => $v !== ''));
    return base_url($qs !== '' ? '?' . $qs : '/');
};
$actionCart = base_url('cart' . (($qs = http_build_query(array_filter(['m' => $mParam, 'k' => $kategori], static fn($v) => $v !== ''))) !== '' ? '?' . $qs : ''));
$linkCheckout = base_url('checkout' . ($mParam !== '' ? '?m=' . urlencode($mParam) : ''));
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Warung Pohon</title>
    <style>
        <?= file_get_contents(FCPATH . 'assets/style.php') ?>
    </style>
</head>
<body>
<div class="m">
    <div class="head grad">
        <div class="row" style="justify-content:flex-start;gap:14px">
            <div class="logo" style="width:46px;height:46px;font-size:24px">🌳</div>
            <div>
                <h1>Warung Pohon</h1>
                <p><?= ! empty($meja) ? 'Pesan dari Meja ' . e($meja) . ', tanpa antre' : 'Pesan dari meja, tanpa antre' ?></p>
            </div>
        </div>
    </div>

    <div class="tabs" style="margin-bottom:16px">
        <a class="tab <?= $kategori === '' ? 'on' : '' ?>" href="<?= $linkMenu('') ?>">Semua</a>
        <?php foreach ($katList as $kat): ?>
            <a class="tab <?= $kategori === $kat['nama_kategori'] ? 'on' : '' ?>"
                href="<?= $linkMenu($kat['nama_kategori']) ?>"><?= e($kat['nama_kategori']) ?></a>
        <?php endforeach; ?>
    </div>

    <?php foreach ($items as $m): $qty = $cart[$m['id_menu']] ?? 0; ?>
        <div class="card item">
            <div class="ico">
                <?php if (! empty($m['gambar']) && is_file(FCPATH . 'uploads/' . $m['gambar'])): ?>
                    <img src="<?= base_url('uploads/' . $m['gambar']) ?>" alt=""
                            style="width:100%;height:100%;object-fit:cover;border-radius:inherit">
                <?php else: ?>
                    🍽️
                <?php endif; ?>
            </div>
            <div class="info">
                <div class="row" style="align-items:flex-start">
                    <h3><?= e($m['nama_menu']) ?></h3>
                    <?= stokBadge((int) $m['stok'], (int) $m['status_tersedia']) ?>
                </div>
                <div class="mut"><?= e($m['nama_kategori'] ?? '-') ?></div>
                <div class="row" style="margin-top:6px">
                    <span class="b green" style="font-size:17px"><?= rp($m['harga']) ?></span>
                    <form method="post" action="<?= $actionCart ?>" style="margin:0">
                        <?= csrf_field() ?>
                        <input type="hidden" name="id" value="<?= $m['id_menu'] ?>">
                        <?php if ($qty > 0): ?>
                            <span class="qty">
                                <button class="m1" name="act" value="sub">−</button>
                                <b><?= $qty ?></b>
                                <button name="act" value="add">+</button>
                            </span>
                        <?php else: ?>
                            <button class="plus" name="act" value="add"
                                <?= ((int) $m['stok'] <= 0 || ! (int) $m['status_tersedia']) ? 'disabled' : '' ?>>+</button>
                        <?php endif; ?>
                    </form>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<?php if ($n > 0): ?>
    <div class="bar">
        <div>
            <div style="font-size:12px;opacity:.8"><?= $n ?> item</div>
            <b style="font-size:18px"><?= rp($sum) ?></b>
        </div>
        <a class="btn or" href="<?= $linkCheckout ?>">Lihat Pesanan</a>
    </div>
<?php endif; ?>
<script>
(function () {
    const key = 'wp_menu_scroll_' + <?= json_encode($mParam ?: 'umum') ?>;
    const saved = sessionStorage.getItem(key);
    if (saved !== null) {
        sessionStorage.removeItem(key);
        window.scrollTo(0, parseInt(saved, 10) || 0);
    }
    document.querySelectorAll('form[action*="cart"]').forEach(form => {
        form.addEventListener('submit', () => {
            sessionStorage.setItem(key, String(window.scrollY));
        });
    });
})();
</script>
</body>
</html>