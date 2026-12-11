<?php

namespace App\Controllers\Owner;

class Ulasan extends BaseOwner
{
    public function index()
    {
        $this->needOwner();
        $db = db_connect();
        $f  = $this->request->getGet('r') ?? '';

        $w = ['5' => 'rating=5', '4' => 'rating=4', '3' => 'rating<=3'][$f] ?? '1';

        $list = $db->query("SELECT u.*, p.nomor_meja, p.tipe_pesanan, p.nama_pelanggan
                            FROM ulasan u JOIN pesanan p ON p.id_pesanan = u.id_pesanan
                            WHERE $w ORDER BY u.id_ulasan DESC")->getResultArray();

        $tot  = $db->query('SELECT COUNT(*) n, COALESCE(AVG(rating),0) a FROM ulasan')->getRowArray();
        $dist = [];
        foreach ($db->query('SELECT rating, COUNT(*) c FROM ulasan GROUP BY rating')->getResultArray() as $r) {
            $dist[$r['rating']] = (int) $r['c'];
        }

        foreach ($list as &$r) {
            $r['items'] = $db->table('detail_pesanan d')
                ->select('d.*, m.nama_menu')
                ->join('menu m', 'm.id_menu = d.id_menu', 'left')
                ->where('d.id_pesanan', $r['id_pesanan'])
                ->get()->getResultArray();
        }
        unset($r);

        return $this->render('owner/ulasan', [
            'title'  => 'Ulasan Pelanggan',
            'active' => 'ulasan',
            'f'      => $f,
            'list'   => $list,
            'tot'    => $tot,
            'dist'   => $dist,
        ]);
    }
}