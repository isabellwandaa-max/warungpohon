<?php

namespace App\Controllers\Owner;

class Menu extends BaseOwner
{
    public function index()
    {
        $this->needOwner();
        $db = db_connect();

        $kat  = (string) ($this->request->getGet('kat') ?? '');
        $stok = (string) ($this->request->getGet('stok') ?? '');
        $q    = trim((string) ($this->request->getGet('q') ?? ''));

        $builder = $db->table('menu m')
            ->select('m.*, k.nama_kategori')
            ->join('kategori k', 'k.id_kategori = m.id_kategori', 'left');

        if ($kat !== '') {
            $builder->where('m.id_kategori', (int) $kat);
        }

        if ($stok === 'habis') {
            $builder->where('m.stok <=', 0);
        } elseif ($stok === 'menipis') {
            $builder->where('m.stok >', 0)->where('m.stok <=', 5);
        } elseif ($stok === 'nonaktif') {
            $builder->where('m.status_tersedia', 0);
        }

        if ($q !== '') {
            $builder->like('m.nama_menu', $q);
        }

        // Urutkan stok paling sedikit di paling atas
        $list = $builder
            ->orderBy('m.stok', 'ASC')
            ->orderBy('m.nama_menu', 'ASC')
            ->get()->getResultArray();

        $katList = $db->table('kategori')->orderBy('id_kategori')->get()->getResultArray();

        $eidParam = $this->request->getGet('id');
        $eid      = $eidParam !== null ? (int) $eidParam : (int) ($list[0]['id_menu'] ?? 0);

        $m = [
            'id_menu'         => 0,
            'id_kategori'     => ($katList[0]['id_kategori'] ?? null),
            'nama_menu'       => '',
            'harga'           => '',
            'stok'            => '',
            'gambar'          => '',
            'status_tersedia' => 1,
        ];

        if ($eid > 0) {
            $found = $db->table('menu')->where('id_menu', $eid)->get()->getRowArray();
            if ($found) {
                $m = $found;
            }
        }

        return $this->render('owner/menu', [
            'title'   => 'Kelola Menu',
            'active'  => 'menu',
            'list'    => $list,
            'katList' => $katList,
            'm'       => $m,
            'eid'     => $eid,
            'fKat'    => $kat,
            'fStok'   => $stok,
            'fQ'      => $q,
        ]);
    }

    public function action()
    {
        $this->needOwner();
        $db = db_connect();
        $id = (int) $this->request->getPost('id_menu');

        if ($this->request->getPost('hapus')) {
            $lama = $db->table('menu')->where('id_menu', $id)->get()->getRowArray();
            $db->table('menu')->where('id_menu', $id)->delete();
            $nama = $lama['nama_menu'] ?? '';
            session()->setFlashdata('ok', $nama !== '' ? 'Menu "' . $nama . '" telah dihapus.' : 'Menu telah dihapus.');
            return redirect()->to(base_url('owner/menu'));
        }

        $hargaRaw = (string) $this->request->getPost('harga');
        $harga    = max(0, (int) preg_replace('/\D/', '', $hargaRaw));

        $data = [
            'id_kategori'     => (int) $this->request->getPost('id_kategori') ?: null,
            'nama_menu'       => trim((string) $this->request->getPost('nama_menu')),
            'harga'           => $harga,
            'stok'            => max(0, (int) $this->request->getPost('stok')),
            'status_tersedia' => $this->request->getPost('status_tersedia') ? 1 : 0,
        ];

        // Upload gambar opsional
        $file = $this->request->getFile('gambar');
        if ($file && $file->isValid() && ! $file->hasMoved()) {
            $ext = strtolower($file->getClientExtension());
            if (in_array($ext, ['jpg', 'jpeg', 'png'], true) && $file->getSize() <= 2 * 1024 * 1024) {
                $namaFile = 'menu_' . time() . '.' . $ext;
                $file->move(FCPATH . 'uploads', $namaFile);
                $data['gambar'] = $namaFile;
            }
        }

        if ($id) {
            $db->table('menu')->where('id_menu', $id)->update($data);
            session()->setFlashdata('ok', 'Perubahan menu "' . $data['nama_menu'] . '" telah disimpan.');
        } else {
            $db->table('menu')->insert($data);
            session()->setFlashdata('ok', 'Menu "' . $data['nama_menu'] . '" telah ditambahkan.');
        }

        return redirect()->to(base_url('owner/menu'));
    }
}