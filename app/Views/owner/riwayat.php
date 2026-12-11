<?= $this->extend('owner/layout') ?>
<?= $this->section('content') ?>

<?php
$qs = fn(string $pp) => http_build_query([
    'p'     => $pp,
    'tgl'   => $tgl,
    'bulan' => $bulan,
    'tahun' => $tahun,
    'st'    => $st,
]);
?>

<div class="row">
    <div>
        <h1>Riwayat Penjualan</h1>
        <div class="mut"><?= e($label) ?> · seluruh riwayat pesanan pelanggan</div>
    </div>
    <div class="tabs">
        <a class="tab <?= $p === 'harian' ? 'on' : '' ?>" href="<?= base_url('owner/riwayat?' . $qs('harian')) ?>">Harian</a>
        <a class="tab <?= $p === 'bulanan' ? 'on' : '' ?>" href="<?= base_url('owner/riwayat?' . $qs('bulanan')) ?>">Bulanan</a>
        <a class="tab <?= $p === 'tahunan' ? 'on' : '' ?>" href="<?= base_url('owner/riwayat?' . $qs('tahunan')) ?>">Tahunan</a>
    </div>
</div>

<form method="get" action="<?= base_url('owner/riwayat') ?>" class="card"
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

    <div>
        <label style="margin-top:0">Status</label>
        <select name="st" style="width:170px">
            <option value="" <?= $st === '' ? 'selected' : '' ?>>Semua Status</option>
            <option value="Selesai" <?= $st === 'Selesai' ? 'selected' : '' ?>>Selesai</option>
            <option value="Diproses" <?= $st === 'Diproses' ? 'selected' : '' ?>>Diproses</option>
            <option value="Menunggu" <?= $st === 'Menunggu' ? 'selected' : '' ?>>Menunggu</option>
            <option value="Dibatalkan" <?= $st === 'Dibatalkan' ? 'selected' : '' ?>>Ditolak / Dibatalkan</option>
            <option value="Expired" <?= $st === 'Expired' ? 'selected' : '' ?>>Pembayaran Expired</option>
        </select>
    </div>

    <button class="btn sm" style="padding:13px 26px">Tampilkan</button>
</form>

<div class="kpis" style="grid-template-columns:repeat(3,1fr)">
    <div class="card"><span class="mut">Total Pesanan</span><b><?= count($list) ?> pesanan</b></div>
    <div class="card"><span class="mut">Pesanan Selesai</span><b><?= $totalSelesai ?> pesanan</b></div>
    <div class="card"><span class="mut">Total Pendapatan (Lunas)</span><b class="green"><?= rp($totalOmzet) ?></b></div>
</div>

<div class="card" style="margin-top:18px;padding:8px 18px;overflow-x:auto">
    <table class="tbl">
        <tr>
            <th>WAKTU</th>
            <th>PELANGGAN</th>
            <th>TIPE / MEJA</th>
            <th>MENU DIPESAN</th>
            <th>PEMBAYARAN</th>
            <th>STATUS</th>
            <th>TOTAL</th>
        </tr>
        <?php foreach ($list as $o):
            $its = $o['items'] ?? [];
            $ringkas = implode(', ', array_map(
                fn($i) => ($i['nama_menu'] ?? '-') . ($i['jumlah'] > 1 ? ' ×' . $i['jumlah'] : ''),
                $its
            ));
            $ta = ($o['tipe_pesanan'] ?? 'Dine In') === 'Takeaway';
            $isExp = ($o['status_pembayaran'] ?? '') === 'Expired';
            $isDitolak = $o['status_pesanan'] === 'Dibatalkan' && ! empty($o['alasan_penolakan']);
        ?>
            <tr>
                <td class="nw">
                    <b><?= date('d/m/Y', strtotime($o['waktu_pesanan'])) ?></b><br>
                    <span class="mut"><?= date('H:i', strtotime($o['waktu_pesanan'])) ?> WIB</span>
                </td>
                <td>
                    <b><?= e($o['nama_pelanggan'] ?: 'Tamu') ?></b><br>
                    <span class="mut">#<?= (int) $o['id_pesanan'] ?> · <?= e($o['sumber_pesanan'] ?? 'Online') ?></span>
                </td>
                <td class="nw">
                    <span class="badge <?= $ta ? 'blue' : 'gray' ?>"><?= $ta ? 'Takeaway' : 'Meja ' . e($o['nomor_meja']) ?></span>
                </td>
                <td style="min-width:200px"><?= e($ringkas ?: '-') ?></td>
                <td class="nw">
                    <span class="badge gray"><?= $o['metode_pembayaran'] === 'QRIS' ? 'QRIS' : 'Tunai' ?></span>
                    <span class="badge <?= $o['status_pembayaran'] === 'Lunas' ? 'green' : ($isExp ? 'red' : 'yellow') ?>">
                        <?= e($o['status_pembayaran']) ?>
                    </span>
                </td>
                <td class="nw">
                    <?php
                    $cls = ['Menunggu' => 'yellow', 'Diproses' => 'blue', 'Selesai' => 'green', 'Dibatalkan' => 'red'][$o['status_pesanan']] ?? 'gray';
                    $lbl = $isDitolak ? 'Ditolak' : $o['status_pesanan'];
                    ?>
                    <span class="badge <?= $cls ?>"><?= e($lbl) ?></span>
                </td>
                <td class="nw"><b><?= rp($o['total_harga']) ?></b></td>
            </tr>
        <?php endforeach; ?>
        <?php if (! $list): ?>
            <tr><td colspan="7" class="mut" style="text-align:center;padding:24px">Tidak ada riwayat pesanan pada periode ini.</td></tr>
        <?php endif; ?>
    </table>
</div>

<?= $this->endSection() ?>