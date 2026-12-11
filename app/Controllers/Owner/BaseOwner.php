<?php

namespace App\Controllers\Owner;

use CodeIgniter\Controller;

abstract class BaseOwner extends Controller
{
    protected array $user;

    public function initController(
        \CodeIgniter\HTTP\RequestInterface $request,
        \CodeIgniter\HTTP\ResponseInterface $response,
        \Psr\Log\LoggerInterface $logger
    ) {
        parent::initController($request, $response, $logger);

        $session = session();
        $user    = $session->get('user');

        if (! $user) {
            header('Location: ' . base_url('login'));
            exit;
        }
        $this->user = $user;
    }

    protected function render(string $view, array $data = [])
    {
        $own = $this->user['role'] === 'Owner';
        $nav = [
            'orders'  => 'Pesanan Masuk',
            'riwayat' => 'Riwayat Penjualan',
        ];
        if ($own) {
            $nav += [
                'menu'    => 'Kelola Menu',
                'laporan' => 'Laporan Penjualan',
                'qrmeja'  => 'QR Code Meja',
                'ulasan'  => 'Ulasan Pelanggan',
                'kasir'   => 'Kelola Akun Kasir',
            ];
        }

        return view($view, array_merge([
            'nav'    => $nav,
            'user'   => $this->user,
            'active' => '',
        ], $data));
    }

    protected function needOwner()
    {
        if ($this->user['role'] !== 'Owner') {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Akses khusus Owner');
        }
    }
}