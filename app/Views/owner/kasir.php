<?= $this->extend('owner/layout') ?>
<?= $this->section('content') ?>

<div class="row">
    <div>
        <h1>Kelola Akun Kasir</h1>
        <div class="mut">Atur akun yang dapat masuk sebagai Kasir di Warung Pohon</div>
    </div>
    <a class="btn sm" style="padding:14px 28px" href="<?= base_url('owner/kasir?id=0') ?>">+ Tambah Kasir</a>
</div>

<div class="grid2">
    <div>
        <div class="card" style="padding:8px 18px">
            <table class="tbl">
                <tr><th>USERNAME</th><th>ROLE</th><th>AKSI</th></tr>
                <?php foreach ($list as $x): ?>
                    <tr class="<?= $x['id_user'] == $eid ? 'sel' : '' ?>">
                        <td class="row" style="justify-content:flex-start">
                            <div class="av"><?= e(strtoupper($x['username'][0])) ?></div>
                            <div><b><?= e($x['username']) ?></b></div>
                        </td>
                        <td><span class="badge gray"><?= e($x['role']) ?></span></td>
                        <td><a class="btn sm out" href="<?= base_url('owner/kasir?id=' . $x['id_user']) ?>">✎</a></td>
                    </tr>
                <?php endforeach; ?>
            </table>
        </div>
        <div class="alert warn" style="margin-top:18px">
            <b>Hak akses Kasir</b><br>
            Kasir hanya dapat membuka Pesanan Masuk. Laporan Penjualan, Ulasan, dan Kelola Akun Kasir khusus Owner.
        </div>
    </div>

    <form class="card" method="post" action="<?= base_url('owner/kasir') ?>">
        <?= csrf_field() ?>
        <input type="hidden" name="id_user" value="<?= $u['id_user'] ?>">
        <h2 style="margin:0"><?= $u['id_user'] ? 'Ubah' : 'Tambah' ?> Akun Kasir</h2>
        <div class="mut">Username dan kata sandi kasir</div>

        <label>Username</label>
        <input name="username" value="<?= e($u['username']) ?>" required>

        <label><?= $u['id_user'] ? 'Password baru' : 'Password' ?></label>
        <input type="password" name="password" <?= $u['id_user'] ? '' : 'required' ?>>
        <div class="mut" style="font-size:11px;margin-top:6px">
            <?= $u['id_user'] ? 'Kosongkan jika tidak ingin mengganti' : '' ?>
        </div>

        <button class="btn" style="margin-top:18px">Simpan Perubahan</button>
        <?php if ($u['id_user']): ?>
            <button class="btn" name="hapus" value="1" onclick="return confirm('Hapus akun ini?')"
                    style="background:none;color:var(--red);margin-top:6px">Hapus akun ini</button>
        <?php endif; ?>
    </form>
</div>

<?= $this->endSection() ?>