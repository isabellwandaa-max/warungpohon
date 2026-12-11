<?= $this->extend('owner/layout') ?>
<?= $this->section('content') ?>

<div class="row">
    <div>
        <h1>Pesanan Masuk</h1>
        <div class="mut">Cocokkan pembayaran dan perbarui status pesanan</div>
    </div>
    <div class="row">
        <span class="badge gray"><?= date('d M Y') ?> · Buka 07:00–23:00 WIB</span>
        <a class="btn sm" style="padding:12px 22px" href="<?= base_url('owner/orders/manual') ?>">+ Pesanan Manual</a>
    </div>
</div>

<?php
// "Dibatalkan" yang punya alasan_penolakan = ditolak oleh kasir/owner
$statusLabel = fn(array $o) => ($o['status_pesanan'] === 'Dibatalkan' && ! empty($o['alasan_penolakan'])) ? 'Ditolak' : $o['status_pesanan'];
$statusClass = fn(array $o) => ['Menunggu' => 'yellow', 'Diproses' => 'blue', 'Selesai' => 'green', 'Dibatalkan' => 'red'][$o['status_pesanan']] ?? 'gray';
?>

<?php if ($ok = session()->getFlashdata('ok')): ?>
    <div class="alert ok" id="flash">✓ <?= e($ok) ?></div>
<?php endif; ?>
<?php if ($er = session()->getFlashdata('error')): ?>
    <div class="alert err" id="flash">✕ <?= e($er) ?></div>
<?php endif; ?>

<div class="grid2">
    <div class="orders-col">
        <div class="tabs" style="margin-bottom:16px">
            <?php
            $tabs = [
                ''          => 'Semua ' . array_sum($cnt),
                'Menunggu'  => 'Menunggu',
                'Diproses'  => 'Diproses',
                'Selesai'   => 'Selesai',
                'Dibatalkan' => 'Ditolak',
            ];
            foreach ($tabs as $v => $t): ?>
                <a class="tab <?= $f === $v ? 'on' : '' ?>"
                    href="<?= base_url('owner/orders?f=' . $v) ?>"><?= $t ?></a>
            <?php endforeach; ?>
        </div>

        <div class="orders-scroll">
        <?php foreach ($list as $o):
            $its = $o['items'] ?? [];
            $ringkas = implode(', ', array_map(
                fn($i) => ($i['nama_menu'] ?? '-') . ($i['jumlah'] > 1 ? ' ×' . $i['jumlah'] : ''),
                $its
            )); ?>
            <div class="card ord <?= $sel && $sel['id_pesanan'] == $o['id_pesanan'] ? 'sel' : '' ?>">
                <div class="meja"><?= ($o['tipe_pesanan'] ?? 'Dine In') === 'Takeaway' ? 'TA' : e($o['nomor_meja']) ?></div>
                <div style="flex:1">
                    <b><?= e($o['nama_pelanggan'] ?: 'Tamu') ?> · <?= count($its) ?> item</b>
                    <div class="mut"><?= e($ringkas) ?></div>
                    <div style="margin-top:8px">
                        <span class="badge gray"><?= $o['metode_pembayaran'] === 'QRIS' ? 'Transfer/QRIS' : 'Tunai' ?></span>
                        <?php if ($o['status_pesanan'] === 'Dibatalkan'): ?>
                            <span class="badge red">Pembayaran Ditolak</span>
                        <?php elseif (($o['status_pembayaran'] ?? '') === 'Expired'): ?>
                            <span class="badge red">Pembayaran Expired</span>
                        <?php else: ?>
                            <span class="badge <?= $o['status_pembayaran'] === 'Lunas' ? 'green' : 'yellow' ?>">
                                Pembayaran <?= $o['status_pembayaran'] ?>
                            </span>
                        <?php endif; ?>
                        <span class="badge <?= $statusClass($o) ?>"><?= e($statusLabel($o)) ?></span>
                        <?php if (($o['sumber_pesanan'] ?? '') === 'Manual'): ?>
                            <span class="badge gray">Manual</span>
                        <?php endif; ?>
                        <span class="badge <?= ($o['tipe_pesanan'] ?? 'Dine In') === 'Takeaway' ? 'blue' : 'gray' ?>">
                            <?= e($o['tipe_pesanan'] ?? 'Dine In') ?>
                        </span>
                    </div>
                </div>
                <div style="text-align:right">
                    <b style="font-size:17px"><?= rp($o['total_harga']) ?></b><br><br>
                    <div style="display:flex;gap:6px;justify-content:flex-end;flex-wrap:wrap">
                        <?php if ($o['status_pesanan'] !== 'Dibatalkan' && ($o['status_pembayaran'] ?? '') !== 'Expired'): ?>
                            <?php if ($o['status_pembayaran'] === 'Pending' && $o['metode_pembayaran'] === 'QRIS'): ?>
                                <a class="btn sm out" href="<?= base_url('owner/orders?f=' . urlencode($f) . '&id=' . $o['id_pesanan']) ?>">Periksa bukti</a>
                            <?php elseif ($o['status_pembayaran'] !== 'Lunas'): ?>
                                <form method="post" action="<?= base_url('owner/orders') ?>" style="margin:0">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="f" value="<?= e($f) ?>">
                                    <input type="hidden" name="id" value="<?= $o['id_pesanan'] ?>">
                                    <button class="btn sm out js-tunai" name="act" value="tunai">Konfirmasi tunai</button>
                                </form>
                            <?php elseif ($o['status_pesanan'] === 'Menunggu'): ?>
                                <form method="post" action="<?= base_url('owner/orders') ?>" style="margin:0">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="f" value="<?= e($f) ?>">
                                    <input type="hidden" name="id" value="<?= $o['id_pesanan'] ?>">
                                    <button class="btn sm" name="act" value="proses">Proses</button>
                                </form>
                            <?php elseif ($o['status_pesanan'] === 'Diproses'): ?>
                                <form method="post" action="<?= base_url('owner/orders') ?>" style="margin:0">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="f" value="<?= e($f) ?>">
                                    <input type="hidden" name="id" value="<?= $o['id_pesanan'] ?>">
                                    <button class="btn sm" name="act" value="selesai">Tandai Selesai</button>
                                </form>
                            <?php endif; ?>
                        <?php endif; ?>
                        <a class="btn sm out" href="<?= base_url('owner/orders?f=' . urlencode($f) . '&id=' . $o['id_pesanan']) ?>">Lihat</a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
        <?php if (! $list) echo '<div class="card mut">Belum ada pesanan hari ini.</div>'; ?>
        </div>
    </div>

    <?php if ($sel):
        $dibatal = $sel['status_pesanan'] === 'Dibatalkan';
        $expired = ($sel['status_pembayaran'] ?? '') === 'Expired';
        $lunas   = $sel['status_pembayaran'] === 'Lunas';
        $qris    = $sel['metode_pembayaran'] === 'QRIS';
        $verif   = $qris && ! $lunas && ! $dibatal && ! $expired && $sel['status_pesanan'] === 'Menunggu'; // masih perlu diverifikasi
    ?>
        <form class="card orders-detail" method="post" action="<?= base_url('owner/orders') ?>" id="formDetail">
            <?= csrf_field() ?>
            <input type="hidden" name="f" value="<?= e($f) ?>">
            <input type="hidden" name="id" value="<?= $sel['id_pesanan'] ?>">
            <div class="row">
                <h2 style="margin:0"><?= ($sel['tipe_pesanan'] ?? 'Dine In') === 'Takeaway' ? 'Takeaway' : 'Meja ' . e($sel['nomor_meja']) ?> · <?= e($sel['nama_pelanggan'] ?: 'Tamu') ?></h2>
                <?php if ($dibatal): ?>
                    <span class="badge red">Ditolak</span>
                <?php elseif ($expired): ?>
                    <span class="badge red">Expired</span>
                <?php elseif ($lunas): ?>
                    <span class="badge green"><?= $qris ? 'Lunas · Terverifikasi' : 'Lunas' ?></span>
                <?php else: ?>
                    <span class="badge yellow">Pending</span>
                <?php endif; ?>
            </div>
            <div class="mut">
                <?= $qris ? 'Transfer/QRIS' : 'Tunai' ?> ·
                <?= date('H.i', strtotime($sel['waktu_pesanan'])) ?>
            </div>
            <hr style="border:0;border-top:1px solid var(--line)">

            <?php foreach ($sel['items'] as $i): ?>
                <div class="line">
                    <span><span class="mut">&nbsp;<?= $i['jumlah'] ?>×</span> &nbsp;<?= e($i['nama_menu'] ?? '-') ?></span>
                    <b><?= rp($i['subtotal']) ?></b>
                </div>
            <?php endforeach; ?>

            <hr style="border:0;border-top:1px solid var(--line)">
            <div class="row">
                <span class="mut">Total</span>
                <b class="green" style="font-size:22px"><?= rp($sel['total_harga']) ?></b>
            </div>

            <?php if ($qris): ?>
                <b style="display:block;margin:16px 0 8px">Bukti pembayaran</b>
                <?php if ($sel['bukti_bayar']): ?>
                    <a href="<?= base_url('uploads/' . $sel['bukti_bayar']) ?>" target="_blank">
                        <img src="<?= base_url('uploads/' . $sel['bukti_bayar']) ?>"
                             style="width:100%;max-height:220px;object-fit:cover;border-radius:16px">
                    </a>
                <?php else: ?>
                    <div class="alert warn">Pelanggan belum mengunggah bukti.</div>
                <?php endif; ?>
            <?php endif; ?>

            <?php /* ===== AREA AKSI: berubah sesuai status ===== */ ?>
            <?php if ($dibatal): ?>
                <div class="alert err" style="margin-top:16px">
                    <b>✕ Pesanan ditolak</b><br>
                    Alasan: <?= e($sel['alasan_penolakan'] ?: '-') ?><br>
                    <span style="font-size:12px">Stok menu sudah dikembalikan.</span>
                </div>

            <?php elseif ($expired): ?>
                <div class="alert err" style="margin-top:16px">
                    <b>⌛ Pembayaran QRIS kedaluwarsa</b><br>
                    Batas waktu pembayaran 20 menit telah habis.<br>
                    <span style="font-size:12px">Stok menu sudah dikembalikan.</span>
                </div>

            <?php elseif ($verif): ?>
                <div class="alert <?= $sel['bukti_bayar'] ? 'ok' : 'warn' ?>">
                    Cek: nominal <?= rp($sel['total_harga']) ?> harus sesuai bukti.
                </div>
                <label>Alasan penolakan (jika bukti ditolak)</label>
                <input name="alasan" id="alasan" placeholder="Contoh: nominal tidak sesuai">
                <div class="row" style="margin-top:14px">
                    <button class="btn red" name="act" value="tolak" id="btnTolak">Tolak</button>
                    <button class="btn" name="act" value="terima" id="btnTerima" <?= $sel['bukti_bayar'] ? '' : 'disabled style="opacity:.5;cursor:not-allowed"' ?>>Terima Bukti</button>
                </div>

            <?php elseif (! $lunas): ?>
                <?php /* tunai / pembayaran belum lunas */ ?>
                <div style="margin-top:16px">
                    <button class="btn js-tunai" name="act" value="tunai" id="btnTunai">Konfirmasi Tunai (Lunas)</button>
                </div>

            <?php elseif ($sel['status_pesanan'] === 'Menunggu'): ?>
                <div class="alert ok" style="margin-top:16px">✓ Pembayaran Lunas<?= $qris ? ' · Terverifikasi' : '' ?></div>
                <button class="btn" name="act" value="proses">Proses Pesanan</button>

            <?php elseif ($sel['status_pesanan'] === 'Diproses'): ?>
                <div class="alert ok" style="margin-top:16px">✓ Pembayaran Lunas<?= $qris ? ' · Terverifikasi' : '' ?> · Pesanan sedang diproses</div>
                <button class="btn" name="act" value="selesai">Tandai Selesai</button>

            <?php else: /* Selesai */ ?>
                <div class="alert ok" style="margin-top:16px;text-align:center"><b>✓ Selesai</b> · Pembayaran Lunas</div>
            <?php endif; ?>
        </form>
    <?php endif; ?>
</div>

<style>
    .orders-scroll{max-height:calc(100vh - 230px);overflow-y:auto;padding-right:8px}
    .orders-detail{position:sticky;top:20px;max-height:calc(100vh - 40px);overflow-y:auto}
    @media(max-width:900px){.orders-scroll{max-height:none;padding-right:0}.orders-detail{position:static;max-height:none}}
    .mdl{position:fixed;inset:0;z-index:1000;display:none;align-items:center;justify-content:center;padding:20px;
         background:rgba(0,0,0,.5);backdrop-filter:blur(4px);-webkit-backdrop-filter:blur(4px)}
    .mdl.on{display:flex;animation:mdlFade .18s ease-out}
    .mdl .box{width:100%;max-width:400px;background:#fff;border-radius:24px;padding:28px 26px 22px;text-align:center;
              box-shadow:0 24px 60px rgba(0,0,0,.3);animation:mdlPop .22s cubic-bezier(.2,.9,.3,1.2)}
    .mdl .ic{width:56px;height:56px;border-radius:50%;margin:0 auto 14px;display:grid;place-items:center;font-size:26px;font-weight:800}
    .mdl .ic.red{background:#fde4e4;color:var(--red)}.mdl .ic.grn{background:var(--gl);color:var(--g)}
    .mdl h3{margin:0 0 8px;font-size:20px}
    .mdl .isi{color:var(--mut);font-size:14px;line-height:1.5;margin-bottom:6px}
    .mdl .alasan{background:var(--bg);border:1px solid var(--line);border-radius:12px;padding:10px 12px;margin:10px 0 6px;font-size:14px;color:var(--ink);word-break:break-word}
    .mdl .acts{display:flex;gap:10px;margin-top:20px}
    .mdl .acts .btn{padding:14px}
    .mdl .btn.gray{background:#fff;color:#666;border:2px solid var(--line)}
    .mdl .btn.danger{background:var(--red)}
    @keyframes mdlFade{from{opacity:0}to{opacity:1}}
    @keyframes mdlPop{from{opacity:0;transform:scale(.92) translateY(8px)}to{opacity:1;transform:none}}
</style>

<div class="mdl" id="mdl" role="dialog" aria-modal="true" aria-labelledby="mdlJudul">
    <div class="box">
        <div class="ic" id="mdlIc"></div>
        <h3 id="mdlJudul"></h3>
        <div class="isi" id="mdlIsi"></div>
        <div class="alasan" id="mdlAlasan" style="display:none"></div>
        <div class="isi" id="mdlCatatan" style="font-size:13px"></div>
        <div class="acts">
            <button type="button" class="btn gray" id="mdlBatal">Batal</button>
            <button type="button" class="btn" id="mdlOk">Ya</button>
        </div>
    </div>
</div>

<script>
    (() => {
        const form = document.getElementById('formDetail');
        const mdl  = document.getElementById('mdl');
        let aksi = null;
        let targetForm = form;

        const buka = (cfg) => {
            aksi = cfg.act;
            targetForm = cfg.form || form;
            const ic = document.getElementById('mdlIc');
            ic.className = 'ic ' + cfg.warna;
            ic.textContent = cfg.ikon;
            document.getElementById('mdlJudul').textContent = cfg.judul;
            document.getElementById('mdlIsi').textContent = cfg.isi;
            document.getElementById('mdlCatatan').textContent = cfg.catatan || '';
            const al = document.getElementById('mdlAlasan');
            al.style.display = cfg.alasan ? '' : 'none';
            al.textContent = cfg.alasan ? 'Alasan: ' + cfg.alasan : '';
            const ok = document.getElementById('mdlOk');
            ok.textContent = cfg.tombol;
            ok.className = 'btn ' + (cfg.warna === 'red' ? 'danger' : '');
            mdl.classList.add('on');
            ok.focus();
        };
        const tutup = () => { mdl.classList.remove('on'); aksi = null; targetForm = form; };

        const kirim = () => {
            if (!aksi || !targetForm) return;
            const h = document.createElement('input');
            h.type = 'hidden'; h.name = 'act'; h.value = aksi;   // pengganti value tombol (submit via JS)
            targetForm.appendChild(h);
            document.getElementById('mdlOk').disabled = true;
            targetForm.submit();
        };

        const bTolak = document.getElementById('btnTolak');
        const bTerima = document.getElementById('btnTerima');
        if (bTolak) bTolak.addEventListener('click', e => {
            e.preventDefault();
            buka({
                act: 'tolak', warna: 'red', ikon: '✕', judul: 'Tolak Pesanan Ini?',
                isi: 'Pesanan akan ditandai Ditolak dan pelanggan tidak bisa mengunggah ulang bukti.',
                alasan: document.getElementById('alasan').value.trim() || 'Bukti tidak valid',
                catatan: 'Stok menu akan dikembalikan.', tombol: 'Ya, Tolak'
            });
        });
        if (bTerima) bTerima.addEventListener('click', e => {
            e.preventDefault();
            buka({
                act: 'terima', warna: 'grn', ikon: '✓', judul: 'Terima Bukti Pembayaran?',
                isi: 'Status pembayaran akan diubah menjadi Lunas dan pesanan langsung berstatus Diproses.',
                tombol: 'Ya, Terima'
            });
        });
        document.querySelectorAll('.js-tunai').forEach(btn => {
            btn.addEventListener('click', e => {
                e.preventDefault();
                buka({
                    act: 'tunai', warna: 'grn', ikon: '✓', judul: 'Konfirmasi Pembayaran Tunai?',
                    isi: 'Status pembayaran akan diubah menjadi Lunas dan pesanan langsung berstatus Diproses.',
                    tombol: 'Ya, Konfirmasi',
                    form: btn.closest('form')
                });
            });
        });

        document.getElementById('mdlBatal').addEventListener('click', tutup);
        document.getElementById('mdlOk').addEventListener('click', kirim);
        mdl.addEventListener('click', e => { if (e.target === mdl) tutup(); });   // klik backdrop
        document.addEventListener('keydown', e => { if (e.key === 'Escape' && mdl.classList.contains('on')) tutup(); });

        // Notifikasi hilang otomatis
        const fl = document.getElementById('flash');
        if (fl) setTimeout(() => { fl.style.transition = 'opacity .5s'; fl.style.opacity = 0; }, 5000);
    })();
</script>

<?= $this->endSection() ?>