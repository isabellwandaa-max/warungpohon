<?php

namespace App\Controllers;

use App\Models\MenuModel;
use CodeIgniter\Controller;

class Menu extends Controller
{
    protected MenuModel $menuModel;
    protected $session;

    public function __construct()
    {
        $this->menuModel = new MenuModel();
        $this->session   = session();
    }

    public function index()
    {
        $k = (string) ($this->request->getGet('k') ?? '');

        // Saat QR meja di-scan (?meja=X), isolasi alur & reset keranjang khusus meja tersebut
        if ($this->request->getGet('meja') !== null) {
            $mejaScan = preg_replace('/\D/', '', (string) $this->request->getGet('meja'));

            if ($mejaScan !== '') {
                $this->session->remove('cart_meja_' . $mejaScan);
                $this->session->set('locked_meja_' . $mejaScan, true);
                $qs = http_build_query(array_filter(['m' => $mejaScan, 'k' => $k], static fn($v) => $v !== ''));
                return redirect()->to(base_url('?' . $qs));
            }

            $this->session->remove('cart_umum');
            return redirect()->to(base_url($k !== '' ? '?k=' . urlencode($k) : '/'));
        }

        $mParam  = preg_replace('/\D/', '', (string) ($this->request->getGet('m') ?? ''));
        $cartKey = $mParam !== '' ? 'cart_meja_' . $mParam : 'cart_umum';
        $cart    = $this->session->get($cartKey) ?? [];

        $items   = $this->menuModel->getAll($k);
        $katList = $this->menuModel->listKategori();

        $n   = 0;
        $sum = 0;
        foreach ($cart as $id => $qty) {
            $n   += $qty;
            $sum += $qty * $this->menuModel->getHarga((int) $id);
        }

        return view('pelanggan/menu', [
            'items'    => $items,
            'katList'  => $katList,
            'cart'     => $cart,
            'kategori' => $k,
            'n'        => $n,
            'sum'      => $sum,
            'meja'     => $mParam !== '' ? $mParam : ($this->session->get('meja_umum') ?? ''),
            'mParam'   => $mParam,
        ]);
    }

    public function cart()
    {
        $id     = (int) $this->request->getPost('id');
        $act    = $this->request->getPost('act');
        $k      = (string) ($this->request->getGet('k') ?? '');
        $mParam = preg_replace('/\D/', '', (string) ($this->request->getGet('m') ?? ''));

        $cartKey = $mParam !== '' ? 'cart_meja_' . $mParam : 'cart_umum';
        $cart    = $this->session->get($cartKey) ?? [];
        $stok    = $this->menuModel->getStok($id);
        $qty     = $cart[$id] ?? 0;

        if ($act === 'add' && $qty < $stok) {
            $cart[$id] = $qty + 1;
        }
        if ($act === 'sub') {
            $cart[$id] = $qty - 1;
            if ($cart[$id] <= 0) {
                unset($cart[$id]);
            }
        }

        $this->session->set($cartKey, $cart);

        $qs = http_build_query(array_filter(['m' => $mParam, 'k' => $k], static fn($v) => $v !== ''));
        return redirect()->to(base_url($qs !== '' ? '?' . $qs : '/'));
    }
}