<?= $this->extend('owner/layout') ?>
<?= $this->section('content') ?>

<style>
    .qr-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(210px, 1fr));
        gap: 16px;
        margin-top: 18px;
    }
    .qr-card {
        background: #fff;
        border: 1.5px solid var(--line);
        border-radius: 16px;
        padding: 18px 14px;
        text-align: center;
        break-inside: avoid;
        page-break-inside: avoid;
    }
    .qr-brand {
        display: inline-block;
        font-size: 11px;
        font-weight: 800;
        letter-spacing: 1px;
        color: #183b2b;
        background: #e8f3ec;
        padding: 4px 10px;
        border-radius: 999px;
        margin-bottom: 10px;
    }
    .qr-box {
        display: inline-flex;
        justify-content: center;
        align-items: center;
        padding: 10px;
        background: #fff;
        border: 1px solid #e5e7eb;
        border-radius: 12px;
        margin: 4px auto 10px;
    }
    .qr-meja-title {
        font-size: 20px;
        font-weight: 900;
        color: #183b2b;
        margin: 4px 0 2px;
    }
    .qr-sub {
        font-size: 12px;
        color: #6b7280;
        margin-bottom: 8px;
    }
    .qr-url {
        font-size: 10px;
        color: #9ca3af;
        word-break: break-all;
        margin-bottom: 10px;
    }
    .qr-dl-btn {
        font-size: 12px;
        padding: 7px 12px;
        border-radius: 8px;
    }
    @media print {
        .side, aside, nav, .no-print, .qr-dl-btn {
            display: none !important;
        }
        body, .wrap, main, .main {
            margin: 0 !important;
            padding: 0 !important;
            background: #fff !important;
            width: 100% !important;
            max-width: 100% !important;
        }
        .qr-grid {
            grid-template-columns: repeat(3, 1fr) !important;
            gap: 12px !important;
            margin-top: 0 !important;
        }
        .qr-card {
            border: 1px solid #d1d5db !important;
            padding: 12px !important;
        }
    }
</style>

<div class="row no-print">
    <div>
        <h1>QR Code Meja</h1>
        <div class="mut">Scan QR otomatis mengisi nomor meja pelanggan (1 – <?= (int) $jumlah ?>)</div>
    </div>
    <div class="tabs">
        <button type="button" class="btn sm" style="padding:12px 24px" onclick="window.print()">
            Cetak Semua (<?= (int) $jumlah ?> Meja)
        </button>
    </div>
</div>

<form method="get" action="<?= base_url('owner/qrmeja') ?>" class="card no-print"
      style="margin-top:18px;padding:12px 18px;display:flex;gap:14px;align-items:flex-end;flex-wrap:wrap">
    <div>
        <label style="margin-top:0">Jumlah Meja</label>
        <input type="number" name="jumlah" min="1" max="100" value="<?= (int) $jumlah ?>" style="width:120px">
    </div>
    <div style="flex:1;min-width:240px">
        <label style="margin-top:0">Base URL (ubah ke IP LAN jika uji coba lewat HP)</label>
        <input type="text" name="base" value="<?= e($baseUrl) ?>" placeholder="http://warungpohon.test">
    </div>
    <button class="btn sm" style="padding:13px 24px">Terapkan</button>
</form>

<div class="qr-grid">
    <?php for ($i = 1; $i <= $jumlah; $i++): ?>
        <?php $targetUrl = $baseUrl . '/?meja=' . $i; ?>
        <div class="qr-card">
            <div class="qr-brand">WARUNG POHON</div>
            <div>
                <div class="qr-box" id="qrBox<?= $i ?>" data-url="<?= e($targetUrl) ?>" data-meja="<?= $i ?>"></div>
            </div>
            <div class="qr-meja-title">MEJA <?= $i ?></div>
            <div class="qr-sub">Scan untuk pesan menu</div>
            <div class="qr-url"><?= e($targetUrl) ?></div>
            <button type="button" class="btn out sm qr-dl-btn" onclick="downloadQrMeja(<?= $i ?>)">
                Unduh PNG
            </button>
        </div>
    <?php endfor; ?>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
<script>
(function () {
    document.querySelectorAll('.qr-box').forEach(el => {
        if (typeof QRCode !== 'undefined') {
            new QRCode(el, {
                text: el.dataset.url,
                width: 150,
                height: 150,
                colorDark: '#183b2b',
                colorLight: '#ffffff',
                correctLevel: QRCode.CorrectLevel.M
            });
        }
    });
})();

function downloadQrMeja(meja) {
    const box = document.getElementById('qrBox' + meja);
    if (!box) return;
    const canvas = box.querySelector('canvas');
    if (!canvas) return;

    const pad = 24;
    const footer = 44;
    const out = document.createElement('canvas');
    out.width = canvas.width + pad * 2;
    out.height = canvas.height + pad * 2 + footer;

    const ctx = out.getContext('2d');
    ctx.fillStyle = '#ffffff';
    ctx.fillRect(0, 0, out.width, out.height);
    ctx.drawImage(canvas, pad, pad);

    ctx.fillStyle = '#183b2b';
    ctx.font = 'bold 20px sans-serif';
    ctx.textAlign = 'center';
    ctx.fillText('MEJA ' + meja + ' — WARUNG POHON', out.width / 2, canvas.height + pad + 30);

    const link = document.createElement('a');
    link.href = out.toDataURL('image/png');
    link.download = 'QR-Meja-' + meja + '.png';
    document.body.appendChild(link);
    link.click();
    document.body.removeChild(link);
}
</script>

<?= $this->endSection() ?>