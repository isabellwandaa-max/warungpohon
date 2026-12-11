<?php

namespace App\Controllers;

use App\Models\PesananModel;
use CodeIgniter\Controller;

class Review extends Controller
{
    public function form($id)
    {
        $model = new PesananModel();
        $o     = $model->find((int) $id);
        if (! $o || $o['status_pesanan'] !== 'Selesai') {
            return redirect()->to(base_url('/'));
        }

        return view('pelanggan/review', ['o' => $o, 'id' => (int) $id]);
    }

    public function store($id)
    {
        $model = new PesananModel();
        $o     = $model->find((int) $id);
        if (! $o || $o['status_pesanan'] !== 'Selesai') {
            return redirect()->to(base_url('/'));
        }

        if ($this->request->getPost('rating') !== null) {
            $rating   = max(1, min(5, (int) $this->request->getPost('rating')));
            $komentar = mb_substr(trim((string) $this->request->getPost('komentar')), 0, 200);

            db_connect()->table('ulasan')->ignore(true)->insert([
                'id_pesanan' => (int) $id,
                'rating'     => $rating,
                'komentar'   => $komentar,
            ]);
        }

        return redirect()->to(base_url('/'));
    }
}