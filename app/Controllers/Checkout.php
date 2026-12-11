<?php

namespace App\Controllers;

use App\Models\MenuModel;
use App\Models\PesananModel;
use CodeIgniter\Controller;
use DateTimeImmutable;
use DateTimeZone;

class Checkout extends Controller
{
    protected $session;

    public function __construct()
    {
        $this->session = session();
    }

    public function index()
    {
        $mParam  = preg_replace('/\D/', '', (string) ($this->request->getGet('m') ?? ''));
        $cartKey = $mParam !== '' ? 'cart_meja_' . $mParam : 'cart_umum';
        $cart    = $this->session->get($cartKey) ?? [];

        if (! $cart) {
            return redirect()->to(base_url($mParam !== '' ? '?m=' . urlencode($mParam) : '/'));
        }

        [$rows, $total] = $this->buildRows($cart);

        $mejaLocked = $mParam !== '' && (bool) ($this->session->get('locked_meja_' . $mParam) ?? true);
        $meja       = $mParam !== '' ? $mParam : ($this->session->get('meja_umum') ?? '');

        return view('pelanggan/checkout', [
            'rows'       => $rows,
            'total'      => $total,
            'meja'       => $meja,
            'mejaLocked' => $mejaLocked,
            'mParam'     => $mParam,
            'tipe'       => 'Dine In',
            'nama'       => '',
            'err'        => '',
        ]);
    }

    public function store()
    {
        $mParam  = preg_replace('/\D/', '', (string) ($this->request->getPost('m') ?? $this->request->getGet('m') ?? ''));
        $cartKey = $mParam !== '' ? 'cart_meja_' . $mParam : 'cart_umum';
        $cart    = $this->session->get($cartKey) ?? [];

        if (! $cart) {
            return redirect()->to(base_url($mParam !== '' ? '?m=' . urlencode($mParam) : '/'));
        }

        [$rows, $total] = $this->buildRows($cart);

        $mejaLocked = $mParam !== '';
        $meja       = $mejaLocked
            ? $mParam
            : trim((string) $this->request->getPost('meja'));

        $nama = trim((string) $this->request->getPost('nama')) ?: null;

        $tipe = $this->request->getPost('tipe') === 'takeaway'
            ? 'Takeaway'
            : 'Dine In';

        $metode = $this->request->getPost('metode') === 'qris'
            ? 'QRIS'
            : 'Tunai';

        $err = '';

        foreach ($rows as $m) {
            if (
                $m['qty'] > (int) $m['stok'] ||
                ! (int) $m['status_tersedia']
            ) {
                $err = 'Stok ' . $m['nama_menu'] . ' tidak cukup.';
                break;
            }
        }

        if ($tipe === 'Takeaway') {
            if (! $nama) {
                $err = 'Nama wajib diisi untuk Takeaway.';
            } elseif ($metode !== 'QRIS') {
                $err = 'Pesanan Takeaway hanya mendukung pembayaran QRIS.';
            }
        } elseif (! $meja) {
            $err = 'Nomor meja wajib diisi.';
        }

        $mejaSimpan = $tipe === 'Takeaway' ? '-' : $meja;

        if ($err) {
            return view('pelanggan/checkout', [
                'rows'       => $rows,
                'total'      => $total,
                'meja'       => $meja,
                'mejaLocked' => $mejaLocked,
                'mParam'     => $mParam,
                'tipe'       => $tipe,
                'nama'       => $nama,
                'err'        => $err,
            ]);
        }

        $db        = db_connect();
        $menuModel = new MenuModel();
        $pesanan   = new PesananModel();

        // QRIS memiliki batas pembayaran 20 menit.
        $paymentExpiredAt = null;

        if ($metode === 'QRIS') {
            $paymentExpiredAt = (new DateTimeImmutable(
                'now',
                new DateTimeZone('Asia/Jakarta')
            ))->modify('+20 minutes')->format('Y-m-d H:i:s');
        }

        $db->transBegin();

        try {
            $pesananId = $pesanan->insert([
                'nomor_meja'        => $mejaSimpan,
                'tipe_pesanan'      => $tipe,
                'nama_pelanggan'    => $nama,
                'total_harga'       => $total,
                'metode_pembayaran' => $metode,
                'status_pesanan'    => 'Menunggu',
                'status_pembayaran' => 'Pending',
                'payment_expired_at'=> $paymentExpiredAt,
            ]);

            if (! $pesananId) {
                throw new \RuntimeException('Gagal menyimpan data pesanan.');
            }

            foreach ($rows as $m) {
                $db->table('detail_pesanan')->insert([
                    'id_pesanan' => $pesananId,
                    'id_menu'    => $m['id_menu'],
                    'jumlah'     => $m['qty'],
                    'subtotal'   => $m['harga'] * $m['qty'],
                ]);

                $menuModel->kurangiStok(
                    (int) $m['id_menu'],
                    (int) $m['qty']
                );
            }

            if (! $db->transStatus()) {
                throw new \RuntimeException('Transaksi database gagal.');
            }

            $db->transCommit();
        } catch (\Throwable $e) {
            $db->transRollback();

            log_message('error', 'Checkout error: ' . $e->getMessage());

            return view('pelanggan/checkout', [
                'rows'       => $rows,
                'total'      => $total,
                'meja'       => $meja,
                'mejaLocked' => $mejaLocked,
                'mParam'     => $mParam,
                'tipe'       => $tipe,
                'nama'       => $nama,
                'err'        => 'Gagal menyimpan pesanan. Silakan coba kembali.',
            ]);
        }

        $this->session->remove($cartKey);

        if (! $mejaLocked && $tipe === 'Dine In') {
            $this->session->set('meja_umum', $meja);
        }

        return $metode === 'QRIS'
            ? redirect()->to(base_url('upload/' . $pesananId))
            : redirect()->to(base_url('status/' . $pesananId));
    }

    private function buildRows(array $cart): array
    {
        $menuModel = new MenuModel();

        $rows  = [];
        $total = 0;

        foreach ($cart as $id => $qty) {
            $m = $menuModel->find((int) $id);

            if ($m) {
                $m['qty'] = (int) $qty;
                $rows[]   = $m;
                $total   += (int) $m['harga'] * (int) $qty;
            }
        }

        return [$rows, $total];
    }
}