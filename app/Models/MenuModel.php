<?php

namespace App\Models;

use CodeIgniter\Model;

class MenuModel extends Model
{
    protected $table         = 'menu';
    protected $primaryKey    = 'id_menu';
    protected $allowedFields = ['id_kategori', 'nama_menu', 'harga', 'stok', 'gambar', 'status_tersedia'];
    protected $useTimestamps = false;

    public function getAll(?string $kategori = null): array
    {
        $builder = $this->db->table('menu m')
            ->select('m.*, k.nama_kategori')
            ->join('kategori k', 'k.id_kategori = m.id_kategori', 'left')
            ->orderBy('m.id_menu');

        if ($kategori !== null && $kategori !== '') {
            $builder->where('k.nama_kategori', $kategori);
        }
        return $builder->get()->getResultArray();
    }

    public function getStok(int $id): int
    {
        $row = $this->select('stok')->find($id);
        return $row ? (int) $row['stok'] : 0;
    }

    public function getHarga(int $id): int
    {
        $row = $this->select('harga')->find($id);
        return $row ? (int) $row['harga'] : 0;
    }

    public function kurangiStok(int $id, int $qty): void
    {
        $this->db->table('menu')
            ->set('stok', 'stok - ' . $qty, false)
            ->where('id_menu', $id)
            ->update();
    }

    public function listKategori(): array
    {
        return $this->db->table('kategori')->orderBy('id_kategori')->get()->getResultArray();
    }
}