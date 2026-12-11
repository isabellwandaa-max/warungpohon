<?= $this->extend('owner/layout') ?>
<?= $this->section('content') ?>

<?php
$qs = fn(string $pp) => http_build_query(['p' => $pp, 'tgl' => $tgl, 'bulan' => $bulan, 'tahun' => $tahun]);
?>

<div class="row">
    <div>
        <h1>Laporan Penjualan</h1>
        <div class="mut"><?= e($label) ?> · transaksi berstatus Lunas</div>
    </div>
    <div class="tabs">
        <a class="tab <?= $p === 'harian' ? 'on' : '' ?>" href="<?= base_url('owner/laporan?' . $qs('harian')) ?>">Harian</a>
        <a class="tab <?= $p === 'bulanan' ? 'on' : '' ?>" href="<?= base_url('owner/laporan?' . $qs('bulanan')) ?>">Bulanan</a>
        <a class="tab <?= $p === 'tahunan' ? 'on' : '' ?>" href="<?= base_url('owner/laporan?' . $qs('tahunan')) ?>">Tahunan</a>
        <a class="btn sm" style="padding:12px 24px"
           href="<?= base_url('owner/laporan/xlsx?' . $qs($p)) ?>">Unduh Laporan (.xlsx)</a>
    </div>
</div>

<form method="get" action="<?= base_url('owner/laporan') ?>" class="card"
      style="margin-top:18px;padding:12px 18px;display:flex;gap:14px;align-items:flex-end;flex-wrap:wrap">
    <input type="hidden" name="p" value="<?= e($p) ?>">

    <?php if ($p === 'harian'): ?>
        <div>
            <label style="margin-top:0">Tanggal</label>
            <input type="date" name="tgl" value="<?= e($tgl) ?>" style="width:190px">
        </div>
    <?php else: ?>
        <?php if ($p === 'bulanan'): ?>
            <div>
                <label style="margin-top:0">Bulan</label>
                <select name="bulan" style="width:170px">
                    <?php foreach ($bulanList as $n => $nm): ?>
                        <option value="<?= $n ?>" <?= $n === (int) $bulan ? 'selected' : '' ?>><?= $nm ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
        <?php endif; ?>
        <div>
            <label style="margin-top:0">Tahun</label>
            <select name="tahun" style="width:130px">
                <?php foreach ($tahunList as $y): ?>
                    <option value="<?= $y ?>" <?= $y === (int) $tahun ? 'selected' : '' ?>><?= $y ?></option>
                <?php endforeach; ?>
            </select>
        </div>
    <?php endif; ?>

    <button class="btn sm" style="padding:13px 26px">Tampilkan</button>
</form>

<div class="kpis">
    <div class="card"><span class="mut">Total Pendapatan</span><b><?= rp($s['t']) ?></b></div>
    <div class="card"><span class="mut">Jumlah Transaksi</span><b><?= $s['n'] ?> pesanan</b></div>
    <div class="card"><span class="mut">Tunai</span><b><?= rp($s['tn']) ?></b></div>
    <div class="card"><span class="mut">QRIS</span><b><?= rp($s['qr']) ?></b></div>
</div>

<div class="grid2" style="grid-template-columns:1fr 380px">
    <div class="card">
        <b style="font-size:18px">Pendapatan per <?= e($chartUnit) ?></b>
        <div class="mut">Dalam ribu rupiah</div>
        <div class="chart">
            <?php if ((int) $s['n'] > 0): foreach ($bars as $b): ?>
                <div>
                    <?= $b['v'] > 0 ? round($b['v'] / 1000) : '' ?>
                    <i class="<?= $b['v'] == $max && $b['v'] > 0 ? 'top' : '' ?>"
                       style="height:<?= $b['v'] > 0 ? max(4, $b['v'] / $max * 85) : 1 ?>%"></i>
                    <span class="mut"><?= e($b['lbl']) ?></span>
                </div>
            <?php endforeach; else: ?>
                <span class="mut">Belum ada transaksi lunas pada periode ini.</span>
            <?php endif; ?>
        </div>
    </div>

    <div class="card">
        <b style="font-size:18px">Metode Pembayaran</b>
        <div class="prog">
            <span style="width:<?= $pt ?>%;background:var(--g)"></span>
            <span style="flex:1;background:var(--o)"></span>
        </div>
        <div class="mut">
            <span class="green">●</span> Tunai <?= $pt ?>% &nbsp;
            <span style="color:var(--o)">●</span> QRIS <?= $s['t'] ? 100 - $pt : 0 ?>%
        </div>
        <div class="mut" style="margin-top:8px">Dine In <?= (int) $s['din'] ?> · Takeaway <?= (int) $s['tkw'] ?></div>

        <hr style="border:0;border-top:1px solid var(--line);margin:16px 0">
        <b style="font-size:18px">Menu Terlaris</b>
        <div class="top4" style="margin-top:12px">
            <?php foreach ($top as $i => $t): ?>
                <div>
                    <span><span class="green"><?= $i + 1 ?></span> &nbsp; <?= e($t['nama_menu']) ?></span>
                    <span class="mut"><?= $t['q'] ?> terjual</span>
                </div>
            <?php endforeach; ?>
            <?php if (! $top) echo '<div class="mut">Belum ada data.</div>'; ?>
        </div>

        <a class="alert warn row" href="<?= base_url('owner/ulasan') ?>">
            <span>
                <b>Rating pelanggan <?= number_format($rv['a'], 1, ',', '') ?> / 5</b><br>
                <?= $rv['n'] ?> ulasan masuk · lihat semua
            </span>›
        </a>
    </div>
</div>

<?= $this->endSection() ?>