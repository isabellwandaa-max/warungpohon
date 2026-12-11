<?php

namespace App\Controllers;

use App\Models\PesananModel;
use CodeIgniter\Controller;

class Status extends Controller
{
    public function show($id)
    {
        $id = (int) $id;

        $model = new PesananModel();

        // Periksa apakah pembayaran QRIS sudah melewati batas waktu.
        $model->expireIfNeeded($id);

        $o = $model->getWithItems($id);

        if (! $o) {
            return redirect()->to(base_url('/'));
        }

        $steps = [
            'Menunggu'   => 1,
            'Diproses'   => 2,
            'Selesai'    => 3,
            'Dibatalkan' => 0,
        ];

        $ditolak = $o['status_pesanan'] === 'Dibatalkan' && ! empty($o['alasan_penolakan']);

        $judul = [
            'Menunggu'   => 'Pesananmu menunggu konfirmasi',
            'Diproses'   => 'Pesananmu sedang diproses',
            'Selesai'    => 'Pesananmu sudah selesai',
            'Dibatalkan' => $ditolak ? 'Pesananmu ditolak' : 'Pesanan dibatalkan',
        ];

        $ico = [
            'Menunggu'   => '⏳',
            'Diproses'   => '🧑‍🍳',
            'Selesai'    => '✅',
            'Dibatalkan' => '✖',
        ];

        $daftarBayar = [
            'Pending' => ['yellow', 'Pending'],
            'Lunas'   => ['green', 'Lunas'],
            'Expired' => ['red', 'Kedaluwarsa'],
        ];

        $statusPembayaran = $o['status_pembayaran'] ?? 'Pending';

        $bayar = $daftarBayar[$statusPembayaran]
            ?? ['yellow', 'Tidak diketahui'];

        return view('pelanggan/status', [
            'o'     => $o,
            'items' => $o['items'],
            'step'  => $steps[$o['status_pesanan']] ?? 0,
            'judul' => $judul[$o['status_pesanan']] ?? '',
            'ico'   => $ico[$o['status_pesanan']] ?? '⏳',
            'bayar' => $bayar,
            'id'    => $id,
        ]);
    }
}