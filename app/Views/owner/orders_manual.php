<?= $this->extend('owner/layout') ?>
<?= $this->section('content') ?>

<?php $oldQty = old('qty') ?? []; ?>

<div class="row">
    <div>
        <h1>Pesanan Manual</h1>
        <div class="mut">Catat pesanan pelanggan yang memesan langsung ke kasir, tanpa lewat sistem</div>
    </div>
    <a class="btn sm out" style="padding:12px 22px" href="<?= base_url('owner/orders') ?>">‹ Kembali</a>
</div>

<?php if ($err = session()->getFlashdata('error')): ?>
    <div class="alert err"><?= e($err) ?></div>
<?php endif; ?>

<form class="grid2" method="post" action="<?= base_url('owner/orders/manual') ?>">
    <?= csrf_field() ?>

    <div class="card" style="padding:8px 18px">
        <table class="tbl fx">
            <colgroup><col class="c-menu"><col class="c-kat"><col class="c-harga"><col class="c-stok"><col class="c-qty"></colgroup>
            <tr><th>MENU</th><th>KATEGORI</th><th>HARGA</th><th>STOK</th><th>JUMLAH</th></tr>
            <?php foreach ($menuList as $x):
                $ok = (int) $x['status_tersedia'] === 1 && (int) $x['stok'] > 0; ?>
                <tr>
                    <td class="nm"><b><?= e($x['nama_menu']) ?></b></td>
                    <td class="nw"><span class="badge gray"><?= e($x['nama_kategori'] ?? '-') ?></span></td>
                    <td class="nw"><b><?= rp($x['harga']) ?></b></td>
                    <td class="nw"><?= stokBadge((int) $x['stok'], (int) $x['status_tersedia']) ?></td>
                    <td class="nw">
                        <input type="number" class="qty" style="width:80px"
                               name="qty[<?= $x['id_menu'] ?>]" min="0" max="<?= (int) $x['stok'] ?>"
                               value="<?= (int) ($oldQty[$x['id_menu']] ?? 0) ?>"
                               data-harga="<?= (int) $x['harga'] ?>" <?= $ok ? '' : 'disabled' ?>>
                    </td>
                </tr>
            <?php endforeach; ?>
        </table>
    </div>

    <div class="card">
        <h2 style="margin:0">Data Pesanan</h2>
        <div class="mut">Isi nomor meja dan metode pembayaran</div>

        <label>Tipe pesanan</label>
        <select name="tipe" id="tipe">
            <option value="Dine In" <?= old('tipe') !== 'Takeaway' ? 'selected' : '' ?>>Dine In</option>
            <option value="Takeaway" <?= old('tipe') === 'Takeaway' ? 'selected' : '' ?>>Takeaway</option>
        </select>

        <div id="boxMeja">
            <label>Nomor meja</label>
            <input id="inMeja" name="nomor_meja" value="<?= e(old('nomor_meja')) ?>" autocomplete="off" inputmode="numeric">

            <div class="mut" style="margin-top:8px;font-size:12px">Meja terisi (pesanan Dine In belum selesai):</div>
            <div class="mejabox" id="mejaTerisi" data-terisi="<?= e(json_encode(array_map('strval', array_column($mejaTerisi, 'meja')))) ?>">
                <?php if (! $mejaTerisi): ?>
                    <span class="none">Semua meja kosong</span>
                <?php endif; ?>
                <?php foreach ($mejaTerisi as $mt): ?>
                    <span class="badge <?= $mt['diproses'] ? 'red' : 'yellow' ?>"
                          title="<?= $mt['jumlah'] ?> pesanan aktif · <?= $mt['diproses'] ? 'sedang diproses' : 'menunggu' ?>">
                        Meja <?= e($mt['meja']) ?>
                    </span>
                <?php endforeach; ?>
            </div>
            <?php if ($mejaTerisi): ?>
                <div class="mut" style="font-size:11px;margin-top:6px">Kuning = menunggu · Merah = sedang diproses</div>
            <?php endif; ?>

            <div class="alert warnbox" id="warnMeja" style="display:none">
                ⚠ <b id="warnTxt"></b> sedang terisi. Pastikan nomor meja tidak salah ketik.
                <label style="display:flex;gap:8px;align-items:center;font-weight:400;margin:8px 0 0">
                    <input type="checkbox" name="konfirmasi_meja" value="1" id="cfMeja" style="width:auto">
                    Tetap tambahkan pesanan ke meja ini
                </label>
            </div>
        </div>

        <label>Nama pelanggan (opsional)</label>
        <input name="nama_pelanggan" value="<?= e(old('nama_pelanggan')) ?>">

        <label>Metode pembayaran</label>
        <select name="metode">
            <option value="Tunai" <?= old('metode') === 'Tunai' ? 'selected' : '' ?>>Tunai</option>
            <option value="QRIS" <?= old('metode') === 'QRIS' ? 'selected' : '' ?>>Transfer / QRIS</option>
        </select>

        <label>Status pembayaran</label>
        <select name="status_pembayaran">
            <option value="Lunas" <?= old('status_pembayaran') !== 'Pending' ? 'selected' : '' ?>>Lunas (sudah dibayar)</option>
            <option value="Pending" <?= old('status_pembayaran') === 'Pending' ? 'selected' : '' ?>>Pending (bayar nanti)</option>
        </select>

        <hr style="border:0;border-top:1px solid var(--line);margin:18px 0">
        <div class="row">
            <span class="mut">Total</span>
            <b class="green" style="font-size:24px" id="total">Rp 0</b>
        </div>

        <button class="btn" style="margin-top:18px">Simpan Pesanan</button>
    </div>
</form>

<script>
    const fmt = n => 'Rp ' + new Intl.NumberFormat('id-ID').format(n);
    const inputs = document.querySelectorAll('.qty');
    const hitung = () => {
        let t = 0;
        inputs.forEach(i => t += (parseInt(i.value) || 0) * parseInt(i.dataset.harga));
        document.getElementById('total').textContent = fmt(t);
    };
    inputs.forEach(i => i.addEventListener('input', hitung));
    hitung();

    const terisi = JSON.parse(document.getElementById('mejaTerisi').dataset.terisi || '[]');
    const inMeja = document.getElementById('inMeja');
    const cekMeja = () => {
        const ta  = document.getElementById('tipe').value === 'Takeaway';
        const v   = inMeja.value.trim();
        const bentrok = !ta && v !== '' && terisi.includes(v);
        document.getElementById('warnMeja').style.display = bentrok ? '' : 'none';
        document.getElementById('warnTxt').textContent = 'Meja ' + v;
        document.getElementById('cfMeja').required = bentrok; // wajib dicentang agar bisa simpan
        if (!bentrok) document.getElementById('cfMeja').checked = false;
        document.querySelectorAll('#mejaTerisi .badge').forEach(b => {
            b.style.outline = (bentrok && b.textContent.trim() === 'Meja ' + v) ? '2px solid currentColor' : '';
        });
    };
    const atur = () => {
        const ta = document.getElementById('tipe').value === 'Takeaway';
        document.getElementById('boxMeja').style.display = ta ? 'none' : '';
        inMeja.required = !ta;
        cekMeja();
    };
    document.getElementById('tipe').addEventListener('change', atur);
    inMeja.addEventListener('input', cekMeja);
    atur();
</script>

<?= $this->endSection() ?>