<?php

namespace App\Models;

use CodeIgniter\Model;
use DateTimeImmutable;
use DateTimeZone;

class PesananModel extends Model
{
    protected $table      = 'pesanan';
    protected $primaryKey = 'id_pesanan';

    protected $allowedFields = [
        'nomor_meja',
        'tipe_pesanan',
        'nama_pelanggan',
        'total_harga',
        'metode_pembayaran',
        'status_pesanan',
        'status_pembayaran',
        'bukti_bayar',
        'alasan_penolakan',
        'payment_expired_at',
    ];

    protected $useTimestamps = false;

    public function getWithItems(int $id): ?array
    {
        $row = $this->find($id);

        if (! $row) {
            return null;
        }

        $row['items'] = $this->db->table('detail_pesanan d')
            ->select('d.*, m.nama_menu')
            ->join('menu m', 'm.id_menu = d.id_menu', 'left')
            ->where('d.id_pesanan', $id)
            ->get()
            ->getResultArray();

        return $row;
    }

    /**
     * Memeriksa batas waktu QRIS.
     * Jika kedaluwarsa, status diubah dan stok dikembalikan
     * dalam satu transaksi database.
     *
     * Return true jika pesanan sudah kedaluwarsa.
     */
    public function expireIfNeeded(int $id): bool
    {
        $db = $this->db;
        $timezone = new DateTimeZone('Asia/Jakarta');

        $db->transBegin();

        try {
            // Mengunci baris pesanan agar tidak diproses bersamaan.
            $o = $db->query(
                'SELECT * FROM pesanan WHERE id_pesanan = ? FOR UPDATE',
                [$id]
            )->getRowArray();

            if (! $o) {
                $db->transRollback();
                return false;
            }

            // Jika sudah expired, jangan kembalikan stok lagi.
            if (($o['status_pembayaran'] ?? '') === 'Expired') {
                $db->transCommit();
                return true;
            }

            // Hanya berlaku untuk pembayaran QRIS yang masih pending.
            if (
                ($o['metode_pembayaran'] ?? '') !== 'QRIS' ||
                ($o['status_pembayaran'] ?? '') !== 'Pending' ||
                empty($o['payment_expired_at']) ||
                ($o['status_pesanan'] ?? '') !== 'Menunggu'
            ) {
                $db->transCommit();
                return false;
            }

            // Bukti yang sudah dikirim dan belum ditolak tidak kedaluwarsa
            // selama kasir masih melakukan verifikasi.
            if (! empty($o['bukti_bayar']) && empty($o['alasan_penolakan'])) {
                $db->transCommit();
                return false;
            }

            $batasWaktu = new DateTimeImmutable(
                $o['payment_expired_at'],
                $timezone
            );

            $sekarang = new DateTimeImmutable('now', $timezone);

            if ($sekarang < $batasWaktu) {
                $db->transCommit();
                return false;
            }

            // Ubah status terlebih dahulu dalam transaksi.
            $db->table('pesanan')
                ->where('id_pesanan', $id)
                ->update([
                    'status_pembayaran' => 'Expired',
                ]);

            // Ambil seluruh item pesanan.
            $items = $db->table('detail_pesanan')
                ->where('id_pesanan', $id)
                ->get()
                ->getResultArray();

            // Kembalikan stok setiap menu.
            foreach ($items as $item) {
                $db->table('menu')
                    ->set(
                        'stok',
                        'stok + ' . (int) $item['jumlah'],
                        false
                    )
                    ->where('id_menu', (int) $item['id_menu'])
                    ->update();
            }

            if (! $db->transStatus()) {
                $db->transRollback();
                return false;
            }

            $db->transCommit();

            return true;
        } catch (\Throwable $e) {
            $db->transRollback();
            log_message('error', 'QRIS expiration error: ' . $e->getMessage());

            return false;
        }
    }
}