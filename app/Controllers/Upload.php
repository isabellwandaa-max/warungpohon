<?php

namespace App\Controllers;

use App\Models\PesananModel;
use CodeIgniter\Controller;
use DateTimeImmutable;
use DateTimeZone;

class Upload extends Controller
{
    private function dataUpload(array $o, int $id, string $err = ''): array
    {
        $expiresAtMs = null;

        if (! empty($o['payment_expired_at'])) {
            $expiry = new DateTimeImmutable(
                $o['payment_expired_at'],
                new DateTimeZone('Asia/Jakarta')
            );

            $expiresAtMs = $expiry->getTimestamp() * 1000;
        }

        helper('warung');

        return [
            'o'           => $o,
            'err'         => $err,
            'id'          => $id,
            'expiresAtMs' => $expiresAtMs,
            'qrisPayload' => qris_dinamis((int) ($o['total_harga'] ?? 0)),
        ];
    }

    public function form($id)
    {
        $id = (int) $id;

        $model = new PesananModel();

        $model->expireIfNeeded($id);

        $o = $model->find($id);

        if (! $o) {
            return redirect()->to(base_url('/'));
        }

        if (
            ($o['metode_pembayaran'] ?? '') !== 'QRIS' ||
            ($o['status_pembayaran'] ?? '') !== 'Pending'
        ) {
            return redirect()->to(base_url('status/' . $id));
        }

        if (! empty($o['bukti_bayar']) && empty($o['alasan_penolakan'])) {
            return redirect()->to(base_url('status/' . $id));
        }

        return view(
            'pelanggan/upload',
            $this->dataUpload($o, $id)
        );
    }

    public function store($id)
    {
        $id = (int) $id;

        $model = new PesananModel();

        // Periksa kedaluwarsa sebelum menerima file.
        $model->expireIfNeeded($id);

        $o = $model->find($id);

        if (! $o) {
            return redirect()->to(base_url('/'));
        }

        if (
            ($o['metode_pembayaran'] ?? '') !== 'QRIS' ||
            ($o['status_pembayaran'] ?? '') !== 'Pending'
        ) {
            return redirect()->to(base_url('status/' . $id));
        }

        if (! empty($o['bukti_bayar']) && empty($o['alasan_penolakan'])) {
            return redirect()->to(base_url('status/' . $id));
        }

        $file = $this->request->getFile('bukti');
        $err  = '';
        $ext  = '';

        if (! $file || ! $file->isValid()) {
            $err = 'Pilih berkas bukti pembayaran.';
        } else {
            $ext  = strtolower($file->getClientExtension());
            $mime = $file->getMimeType();

            if (! in_array($ext, ['jpg', 'jpeg', 'png'], true)) {
                $err = 'Format harus JPG atau PNG.';
            } elseif (! in_array($mime, ['image/jpeg', 'image/png'], true)) {
                $err = 'File yang diunggah bukan gambar JPG/PNG yang valid.';
            } elseif ($file->getSize() > 2 * 1024 * 1024) {
                $err = 'Ukuran maksimal 2 MB.';
            }
        }

        if ($err) {
            return view(
                'pelanggan/upload',
                $this->dataUpload($o, $id, $err)
            );
        }

        $folder = FCPATH . 'uploads';

        if (! is_dir($folder)) {
            mkdir($folder, 0755, true);
        }

        $nama = 'bukti_' . $id . '_' . bin2hex(random_bytes(5)) . '.' . $ext;

        try {
            $file->move($folder, $nama);

            $berhasil = $model->update($id, [
                'bukti_bayar'      => $nama,
                'status_pembayaran'=> 'Pending',
                'alasan_penolakan' => null,
            ]);

            if (! $berhasil) {
                @unlink($folder . DIRECTORY_SEPARATOR . $nama);

                return view(
                    'pelanggan/upload',
                    $this->dataUpload($o, $id, 'Gagal menyimpan bukti pembayaran.')
                );
            }
        } catch (\Throwable $e) {
            log_message('error', 'Upload bukti error: ' . $e->getMessage());

            return view(
                'pelanggan/upload',
                $this->dataUpload($o, $id, 'Gagal mengunggah bukti pembayaran.')
            );
        }

        return redirect()->to(base_url('status/' . $id));
    }

    /**
     * Dipanggil otomatis ketika hitung mundur mencapai nol.
     */
    public function expire($id)
    {
        $id = (int) $id;

        $model = new PesananModel();
        $model->expireIfNeeded($id);

        $o = $model->find($id);

        if (! $o) {
            return redirect()->to(base_url('/'));
        }

        if (($o['status_pembayaran'] ?? '') === 'Expired') {
            return redirect()->to(base_url('status/' . $id));
        }

        return redirect()->to(base_url('upload/' . $id));
    }
}