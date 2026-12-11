<?= $this->extend('owner/layout') ?>
<?= $this->section('content') ?>

<?php
$stars = fn($n) => str_repeat('★', $n) . '<span style="color:#e4dfd0">' . str_repeat('★', 5 - $n) . '</span>';
?>

<div class="row">
    <div>
        <h1>Ulasan Pelanggan</h1>
        <div class="mut">Masukan dari pelanggan setelah selesai makan</div>
    </div>
    <div class="tabs">
        <?php foreach (['' => 'Semua ' . $tot['n'], '5' => '5 ★', '4' => '4 ★', '3' => '≤ 3 ★'] as $v => $t): ?>
            <a class="tab <?= $f === (string) $v ? 'on' : '' ?>"
               href="<?= base_url('owner/ulasan?r=' . $v) ?>"><?= $t ?></a>
        <?php endforeach; ?>
    </div>
</div>

<div class="grid2" style="grid-template-columns:300px 1fr">
    <div class="card" style="text-align:center">
        <div style="font-size:56px;font-weight:800"><?= number_format($tot['a'], 1, ',', '') ?></div>
        <div class="star" style="font-size:22px"><?= $stars((int) round($tot['a'])) ?></div>
        <div class="mut">dari <?= $tot['n'] ?> ulasan</div>

        <?php for ($i = 5; $i >= 1; $i--):
            $c = $dist[$i] ?? 0; ?>
            <div class="row" style="margin-top:12px">
                <b><?= $i ?> <span class="star">★</span></b>
                <div style="flex:1;height:8px;background:var(--line);border-radius:9px">
                    <div style="width:<?= $tot['n'] ? $c / $tot['n'] * 100 : 0 ?>%;height:8px;background:var(--g);border-radius:9px"></div>
                </div>
                <span class="mut"><?= $c ?></span>
            </div>
        <?php endfor; ?>
    </div>

    <div>
        <?php foreach ($list as $r): ?>
            <div class="card" style="margin-bottom:12px">
                <div class="row">
                    <div>
                        <b><?= e($r['nama_pelanggan'] ?: 'Tamu') ?> · <?= ($r['tipe_pesanan'] ?? 'Dine In') === 'Takeaway' ? 'Takeaway' : 'Meja ' . e($r['nomor_meja']) ?></b>
                        <div class="mut"><?= date('d M Y · H.i', strtotime($r['waktu_ulasan'])) ?></div>
                    </div>
                    <span class="star"><?= $stars($r['rating']) ?></span>
                </div>
                <p><?= e($r['komentar'] ?: '(tanpa komentar)') ?></p>
                <?php
                $it = array_map(
                    fn($i) => ($i['nama_menu'] ?? '-') . ($i['jumlah'] > 1 ? ' ×' . $i['jumlah'] : ''),
                    $r['items']
                );
                ?>
                <span class="badge gray"><?= e(implode(', ', $it)) ?></span>
            </div>
        <?php endforeach; ?>
        <?php if (! $list) echo '<div class="card mut">Belum ada ulasan.</div>'; ?>
    </div>
</div>

<?= $this->endSection() ?>