<?= $this->extend('owner/layout') ?>
<?= $this->section('content') ?>

<?php
$fKat  = $fKat ?? '';
$fStok = $fStok ?? '';
$fQ    = $fQ ?? '';
$menuUrl = static function (array $extra = []) use ($fKat, $fStok, $fQ): string {
    $params = array_merge(['kat' => $fKat, 'stok' => $fStok, 'q' => $fQ], $extra);
    $params = array_filter($params, static fn($v) => $v !== '' && $v !== null);
    return base_url('owner/menu' . ($params ? '?' . http_build_query($params) : ''));
};
?>

<div class="row">
    <div>
        <h1>Kelola Menu</h1>
        <div class="mut">Diurutkan dari stok paling sedikit · tampil langsung di halaman Pelanggan</div>
    </div>
    <a class="btn sm" style="padding:14px 28px" href="<?= $menuUrl(['id' => 0]) ?>">+ Tambah Menu</a>
</div>

<?php if ($ok = session()->getFlashdata('ok')): ?>
    <div class="alert ok" id="flash">✓ <?= e($ok) ?></div>
<?php endif; ?>
<?php if ($er = session()->getFlashdata('error')): ?>
    <div class="alert err" id="flash">✕ <?= e($er) ?></div>
<?php endif; ?>

<div class="grid2">
    <div>
        <form method="get" action="<?= base_url('owner/menu') ?>" class="card menu-filter">
            <div style="flex:1;min-width:160px">
                <label style="margin-top:0">Cari Menu</label>
                <input type="text" name="q" value="<?= e($fQ) ?>" placeholder="Ketik nama menu lalu Enter...">
            </div>
            <div>
                <label style="margin-top:0">Kategori</label>
                <select name="kat" onchange="this.form.submit()" style="width:165px">
                    <option value="">Semua Kategori</option>
                    <?php foreach ($katList as $kat): ?>
                        <option value="<?= $kat['id_kategori'] ?>" <?= (string) $fKat === (string) $kat['id_kategori'] ? 'selected' : '' ?>>
                            <?= e($kat['nama_kategori']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div>
                <label style="margin-top:0">Status Stok</label>
                <select name="stok" onchange="this.form.submit()" style="width:170px">
                    <option value="">Semua Status Stok</option>
                    <option value="habis" <?= $fStok === 'habis' ? 'selected' : '' ?>>Stok Habis (0)</option>
                    <option value="menipis" <?= $fStok === 'menipis' ? 'selected' : '' ?>>Stok Menipis (1–5)</option>
                    <option value="nonaktif" <?= $fStok === 'nonaktif' ? 'selected' : '' ?>>Nonaktif</option>
                </select>
            </div>
            <?php if ($fKat !== '' || $fStok !== '' || $fQ !== ''): ?>
                <a class="btn sm out" style="padding:11px 16px" href="<?= base_url('owner/menu') ?>">Reset</a>
            <?php endif; ?>
        </form>

        <div class="menu-scroll">
            <div class="card" style="padding:0 18px 12px">
                <table class="tbl">
                    <tr><th>MENU</th><th>KATEGORI</th><th>HARGA</th><th>STOK</th><th>AKSI</th></tr>
                    <?php foreach ($list as $x): ?>
                        <tr class="<?= $x['id_menu'] == $eid ? 'sel' : '' ?>">
                            <td>
                                <b><?= e($x['nama_menu']) ?></b>
                            </td>
                            <td><span class="badge gray"><?= e($x['nama_kategori'] ?? '-') ?></span></td>
                            <td><b><?= rp($x['harga']) ?></b></td>
                            <td><?= stokBadge((int) $x['stok'], (int) $x['status_tersedia']) ?></td>
                            <td><a class="btn sm out" href="<?= $menuUrl(['id' => $x['id_menu']]) ?>">✎</a></td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (! $list): ?>
                        <tr><td colspan="5" class="mut" style="text-align:center;padding:24px">Tidak ada menu yang cocok dengan filter.</td></tr>
                    <?php endif; ?>
                </table>
            </div>
        </div>
    </div>

    <form id="formMenu" class="card menu-detail" method="post" action="<?= base_url('owner/menu') ?>" enctype="multipart/form-data">
        <?= csrf_field() ?>
        <input type="hidden" name="id_menu" value="<?= $m['id_menu'] ?>">
        <h2 style="margin:0"><?= $m['id_menu'] ? 'Ubah Menu' : 'Tambah Menu' ?></h2>
        <div class="mut">Isi nama, kategori, harga, stok, dan status</div>

        <label>Nama menu</label>
        <input name="nama_menu" value="<?= e($m['nama_menu']) ?>" required>

        <label>Kategori</label>
        <select name="id_kategori">
            <?php foreach ($katList as $kat): ?>
                <option value="<?= $kat['id_kategori'] ?>" <?= (int) $m['id_kategori'] === (int) $kat['id_kategori'] ? 'selected' : '' ?>>
                    <?= e($kat['nama_kategori']) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <div class="row" style="align-items:flex-start">
            <div>
                <label>Harga</label>
                <input type="text" inputmode="numeric" name="harga"
                       value="<?= $m['harga'] !== '' ? number_format((int) $m['harga'], 0, ',', '.') : '' ?>"
                       placeholder="15000 atau 15.000"
                       oninput="this.value=this.value.replace(/[^0-9.]/g,'')"
                       required>
            </div>
            <div><label>Stok</label><input type="number" name="stok" value="<?= e($m['stok']) ?>" required></div>
        </div>

        <label>Gambar (opsional)</label>
        <input type="file" name="gambar" accept=".jpg,.jpeg,.png">
        <?php if (! empty($m['gambar'])): ?>
            <div class="mut" style="font-size:11px;margin-top:6px">Saat ini: <?= e($m['gambar']) ?></div>
        <?php endif; ?>

        <label>Status tersedia</label>
        <label class="card" style="display:flex;justify-content:space-between;margin:0;font-weight:400;font-size:14px;padding:12px 14px">
            Tampilkan di menu pelanggan
            <input type="checkbox" name="status_tersedia" style="width:auto" <?= $m['status_tersedia'] ? 'checked' : '' ?>>
        </label>

        <button class="btn" style="margin-top:16px">Simpan Perubahan</button>
        <?php if ($m['id_menu']): ?>
            <button type="button" id="btnHapusMenu" class="btn"
                    style="background:none;color:var(--red);margin-top:6px">Hapus menu ini</button>
        <?php endif; ?>
    </form>
</div>

<style>
    .menu-filter{margin:0 16px 14px 0;padding:12px 18px;display:flex;gap:14px;align-items:flex-end;flex-wrap:wrap}
    .menu-scroll{max-height:calc(100vh - 265px);overflow-y:auto;padding-right:8px}
    .menu-scroll .tbl th{position:sticky;top:0;background:#fff;z-index:2;box-shadow:0 1px 0 var(--line)}
    .menu-detail{position:sticky;top:20px;max-height:calc(100vh - 40px);overflow-y:auto}
    @media(max-width:900px){.menu-filter{margin-right:0}.menu-scroll{max-height:none;padding-right:0}.menu-detail{position:static;max-height:none}}
    .mdl{position:fixed;inset:0;z-index:1000;display:none;align-items:center;justify-content:center;padding:20px;
         background:rgba(0,0,0,.5);backdrop-filter:blur(4px);-webkit-backdrop-filter:blur(4px)}
    .mdl.on{display:flex;animation:mdlFade .18s ease-out}
    .mdl .box{width:100%;max-width:400px;background:#fff;border-radius:24px;padding:28px 26px 22px;text-align:center;
              box-shadow:0 24px 60px rgba(0,0,0,.3);animation:mdlPop .22s cubic-bezier(.2,.9,.3,1.2)}
    .mdl .ic{width:56px;height:56px;border-radius:50%;margin:0 auto 14px;display:grid;place-items:center;font-size:26px;font-weight:800;background:#fde4e4;color:var(--red)}
    .mdl h3{margin:0 0 8px;font-size:20px}
    .mdl .isi{color:var(--mut);font-size:14px;line-height:1.5;margin-bottom:6px}
    .mdl .acts{display:flex;gap:10px;margin-top:20px}
    .mdl .acts .btn{padding:14px}
    .mdl .btn.gray{background:#fff;color:#666;border:2px solid var(--line)}
    .mdl .btn.danger{background:var(--red)}
    @keyframes mdlFade{from{opacity:0}to{opacity:1}}
    @keyframes mdlPop{from{opacity:0;transform:scale(.92) translateY(8px)}to{opacity:1;transform:none}}
</style>

<div class="mdl" id="mdlHapus" role="dialog" aria-modal="true" aria-labelledby="mdlHapusJudul">
    <div class="box">
        <div class="ic">✕</div>
        <h3 id="mdlHapusJudul">Hapus Menu Ini?</h3>
        <div class="isi" id="mdlHapusIsi">Apakah Anda yakin ingin menghapus menu ini?</div>
        <div class="isi" style="font-size:13px">Data menu yang dihapus tidak dapat dikembalikan.</div>
        <div class="acts">
            <button type="button" class="btn gray" id="mdlHapusBatal">Batal</button>
            <button type="button" class="btn danger" id="mdlHapusOk">Ya, Hapus</button>
        </div>
    </div>
</div>

<script>
    (() => {
        const fl = document.getElementById('flash');
        if (fl) setTimeout(() => { fl.style.transition = 'opacity .5s'; fl.style.opacity = 0; }, 5000);

        const btnHapus = document.getElementById('btnHapusMenu');
        const mdl      = document.getElementById('mdlHapus');
        const form     = document.getElementById('formMenu');
        if (!btnHapus || !mdl || !form) return;

        const tutup = () => mdl.classList.remove('on');

        btnHapus.addEventListener('click', () => {
            const nama = form.querySelector('input[name="nama_menu"]')?.value.trim() || 'ini';
            document.getElementById('mdlHapusIsi').textContent =
                'Apakah Anda yakin ingin menghapus menu "' + nama + '"?';
            mdl.classList.add('on');
            document.getElementById('mdlHapusOk').focus();
        });

        document.getElementById('mdlHapusBatal').addEventListener('click', tutup);
        mdl.addEventListener('click', e => { if (e.target === mdl) tutup(); });
        document.addEventListener('keydown', e => {
            if (e.key === 'Escape' && mdl.classList.contains('on')) tutup();
        });

        document.getElementById('mdlHapusOk').addEventListener('click', () => {
            const h = document.createElement('input');
            h.type = 'hidden';
            h.name = 'hapus';
            h.value = '1';
            form.appendChild(h);
            document.getElementById('mdlHapusOk').disabled = true;
            form.submit();
        });
    })();
</script>

<?= $this->endSection() ?>