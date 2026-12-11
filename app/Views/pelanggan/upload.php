<?php
/** @var array $o */
/** @var int $id */
/** @var int|null $expiresAtMs */
/** @var string $qrisPayload */
/** @var string $err */
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Pembayaran QRIS</title>

    <style>
        <?= file_get_contents(FCPATH . 'assets/style.php') ?>

        /* Area utama pembayaran */
        .payment-card {
            text-align: center;
            margin-top: -62px;
            padding: 24px 22px;
        }

        /* Bagian QRIS */
        .qris-section {
            margin-bottom: 22px;
        }

        .qris-title {
            font-size: 18px;
            font-weight: 800;
            color: #183b2b;
            margin: 0 0 15px;
        }

        .qris-image {
            display: block;
            width: 100%;
            max-width: 280px;
            height: auto;
            margin: 0 auto;
            border-radius: 12px;
            object-fit: contain;
        }

        /* Total pembayaran */
        .payment-total {
            background: #f7faf7;
            border: 1px solid #e4eee6;
            border-radius: 14px;
            padding: 17px 12px;
            margin: 20px 0 15px;
        }

        .payment-total-label {
            display: block;
            color: #777;
            font-size: 14px;
            margin-bottom: 5px;
        }

        .payment-total-value {
            color: #176b45;
            font-size: 30px;
            font-weight: 900;
            margin: 0;
        }

        /* Countdown */
        .timer-box {
            background: #fff7ed;
            border: 1px solid #fed7aa;
            border-radius: 14px;
            padding: 17px 12px;
            text-align: center;
            margin: 0 0 22px;
        }

        .timer-label {
            font-size: 14px;
            color: #9a3412;
            font-weight: 700;
        }

        .timer-number {
            font-size: 38px;
            font-weight: 900;
            color: #ea580c;
            letter-spacing: 2px;
            margin: 5px 0;
        }

        .timer-description {
            font-size: 12px;
            color: #9a3412;
        }

        /* Form upload */
        .upload-section {
            text-align: left;
            margin-top: 20px;
        }

        .upload-section label {
            display: block;
            font-size: 14px;
            color: #183b2b;
            margin-bottom: 10px;
        }

        .upload-section input[type="file"] {
            box-sizing: border-box;
            width: 100%;
            padding: 12px;
            border: 1px solid #e5e0d6;
            border-radius: 12px;
            background: #faf8f2;
            font-size: 14px;
        }

        .upload-hint {
            display: block;
            color: #888;
            font-size: 12px;
            margin-top: 8px;
        }

        .upload-button {
            width: 100%;
            margin-top: 18px;
        }

        /* Pesan kedaluwarsa */
        .expired-box {
            background: #fef2f2;
            border: 1px solid #fecaca;
            color: #b91c1c;
            padding: 17px;
            border-radius: 12px;
            text-align: center;
            margin-top: 20px;
        }

        .expired-box p {
            font-size: 13px;
            line-height: 1.5;
            margin: 8px 0;
        }

        .expired-box .btn {
            margin-top: 10px;
        }

        /* Tampilan layar kecil */
        @media (max-width: 480px) {
            .payment-card {
                padding: 22px 18px;
            }

            .qris-image {
                max-width: 250px;
            }

            .payment-total-value {
                font-size: 28px;
            }

            .timer-number {
                font-size: 36px;
            }
        }
    </style>
</head>

<body>

<div class="m">

    <!-- Header -->
    <div class="head grad" style="padding-bottom:70px">
        <h1>Pembayaran QRIS</h1>
        <p>Selesaikan pembayaran sebelum waktu habis</p>
    </div>

    <!-- Konten pembayaran -->
    <div class="card payment-card">

        <?php if ($err): ?>
            <div class="alert err">
                <?= e($err) ?>
            </div>
        <?php endif; ?>

        <?php if ($expiresAtMs !== null): ?>

            <div id="paymentArea">

                <!-- 1. COUNTDOWN PEMBAYARAN -->
                <div class="timer-box">

                    <div class="timer-label">
                        Sisa waktu pembayaran
                    </div>

                    <div class="timer-number" id="countdown">
                        20:00
                    </div>

                    <div class="timer-description">
                        Pembayaran akan kedaluwarsa setelah waktu habis.
                    </div>

                </div>

                <!-- 2. FOTO QRIS -->
                <div class="qris-section">

                    <h3 class="qris-title">
                        Scan QRIS di bawah ini
                    </h3>

                    <div id="qrisDynamicWrap" style="display:inline-block;padding:14px;background:#fff;border:1px solid #e4eee6;border-radius:16px">
                        <div id="qrisDynamic"></div>
                    </div>

                    <img
                        id="qrisFallback"
                        src="<?= base_url('assets/qr.jpeg') ?>"
                        alt="QRIS Pembayaran"
                        class="qris-image"
                        style="display:none"
                    >

                    <div style="margin-top:12px">
                        <button
                            type="button"
                            id="btnDownloadQris"
                            class="btn out"
                            style="display:inline-block;width:auto;padding:10px 18px;font-size:13px;border-radius:12px"
                        >
                            Unduh Gambar QRIS
                        </button>
                    </div>

                </div>

                <!-- 3. TOTAL PEMBAYARAN -->
                <div class="payment-total">

                    <span class="payment-total-label">
                        Total pembayaran
                    </span>

                    <h2 class="payment-total-value">
                        <?= rp($o['total_harga']) ?>
                    </h2>

                </div>

                <!-- 4. FORM UPLOAD BUKTI -->
                <form
                    method="post"
                    action="<?= base_url('upload/' . $id) ?>"
                    enctype="multipart/form-data"
                >

                    <?= csrf_field() ?>

                    <div class="upload-section">

                        <label for="bukti">
                            <b>Unggah bukti pembayaran</b>
                        </label>

                        <input
                            type="file"
                            name="bukti"
                            id="bukti"
                            accept=".jpg,.jpeg,.png,image/jpeg,image/png"
                            required
                        >

                        <small class="upload-hint">
                            Format JPG/PNG, maksimal 2 MB.
                        </small>

                    </div>

                    <button
                        type="submit"
                        class="btn or upload-button"
                    >
                        Kirim Bukti Pembayaran
                    </button>

                </form>

            </div>

            <!-- FORM OTOMATIS KETIKA WAKTU HABIS -->
            <form
                id="expireForm"
                method="post"
                action="<?= base_url('payment/expire/' . $id) ?>"
                style="display:none"
            >
                <?= csrf_field() ?>
            </form>

            <!-- PESAN KEDALUWARSA -->
            <div
                id="expiredMessage"
                class="expired-box"
                style="display:none"
            >

                <b>Waktu pembayaran telah habis.</b>

                <p>
                    Pesanan QRIS kamu sudah kedaluwarsa.
                </p>

                <p>
                    Stok menu telah dikembalikan ke sistem.
                </p>

                <a
                    class="btn out"
                    href="<?= base_url('status/' . $id) ?>"
                >
                    Lihat Status Pesanan
                </a>

            </div>

        <?php else: ?>

            <!-- JIKA BATAS WAKTU TIDAK TERSEDIA -->
            <div class="expired-box">

                <b>Batas waktu pembayaran tidak tersedia.</b>

                <p>
                    Silakan periksa status pesanan kamu.
                </p>

                <a
                    class="btn out"
                    href="<?= base_url('status/' . $id) ?>"
                >
                    Lihat Status Pesanan
                </a>

            </div>

        <?php endif; ?>

    </div>
</div>

<!-- JAVASCRIPT COUNTDOWN -->
<?php if ($expiresAtMs !== null): ?>

<script>
(function () {

    const expiryTime = <?= (int) $expiresAtMs ?>;

    const countdown = document.getElementById('countdown');
    const paymentArea = document.getElementById('paymentArea');
    const expiredMessage = document.getElementById('expiredMessage');
    const expireForm = document.getElementById('expireForm');

    let submitted = false;

    function updateCountdown() {

        const remaining = Math.max(
            0,
            Math.floor((expiryTime - Date.now()) / 1000)
        );

        const minutes = Math.floor(remaining / 60);
        const seconds = remaining % 60;

        countdown.textContent =
            String(minutes).padStart(2, '0') + ':' +
            String(seconds).padStart(2, '0');

        if (remaining <= 0 && !submitted) {

            submitted = true;

            paymentArea.style.display = 'none';
            expiredMessage.style.display = 'block';
            countdown.textContent = '00:00';

            expireForm.submit();
        }
    }

    updateCountdown();
    setInterval(updateCountdown, 1000);

})();
</script>

<?php endif; ?>

<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
<script>
(function () {
    const payload = <?= json_encode($qrisPayload ?? '') ?>;
    const box = document.getElementById('qrisDynamic');
    const wrap = document.getElementById('qrisDynamicWrap');
    const fallback = document.getElementById('qrisFallback');

    if (box && payload && typeof QRCode !== 'undefined') {
        new QRCode(box, {
            text: payload,
            width: 240,
            height: 240,
            colorDark: '#183b2b',
            colorLight: '#ffffff',
            correctLevel: QRCode.CorrectLevel.M
        });
    } else if (wrap && fallback) {
        wrap.style.display = 'none';
        fallback.style.display = 'block';
    }

    const btnDownload = document.getElementById('btnDownloadQris');
    if (btnDownload) {
        btnDownload.addEventListener('click', function () {
            const link = document.createElement('a');
            const canvas = box ? box.querySelector('canvas') : null;
            const qrImg = box ? box.querySelector('img') : null;

            if (canvas) {
                const pad = 20;
                const out = document.createElement('canvas');
                out.width = canvas.width + pad * 2;
                out.height = canvas.height + pad * 2;
                const ctx = out.getContext('2d');
                ctx.fillStyle = '#ffffff';
                ctx.fillRect(0, 0, out.width, out.height);
                ctx.drawImage(canvas, pad, pad);
                link.href = out.toDataURL('image/png');
                link.download = 'QRIS-Warung-Pohon-<?= (int) $id ?>.png';
            } else if (qrImg && qrImg.src) {
                link.href = qrImg.src;
                link.download = 'QRIS-Warung-Pohon-<?= (int) $id ?>.png';
            } else if (fallback) {
                link.href = fallback.src;
                link.download = 'QRIS-Warung-Pohon-<?= (int) $id ?>.jpeg';
            } else {
                return;
            }

            document.body.appendChild(link);
            link.click();
            document.body.removeChild(link);
        });
    }
})();
</script>
</body>
</html>