<?php

namespace App\Controllers\Owner;

class Orders extends BaseOwner
{
    public function index()
    {
        $db    = db_connect();
        $f     = $this->request->getGet('f') ?? '';
        $today = (new \DateTimeImmutable('now', new \DateTimeZone('Asia/Jakarta')))->format('Y-m-d');

        // Jika sudah berganti hari, pesanan hari sebelumnya yang sudah Selesai/Dibatalkan/Expired
        // tidak lagi ditampilkan di Pesanan Masuk (tetap tersedia di Riwayat Penjualan).
        $scopeSql = "(DATE(waktu_pesanan) = " . $db->escape($today)
            . " OR (status_pesanan IN ('Menunggu', 'Diproses') AND status_pembayaran <> 'Expired'))";

        $cnt = [];
        foreach ($db->table('pesanan')->select('status_pesanan s, COUNT(*) c')->where($scopeSql, null, false)->groupBy('status_pesanan')->get()->getResultArray() as $r) {
            $cnt[$r['s']] = (int) $r['c'];
        }

        $builder = $db->table('pesanan')->where($scopeSql, null, false)->orderBy('id_pesanan', 'DESC');
        if ($f !== '') {
            $builder->where('status_pesanan', $f);
        }
        $list = $builder->get()->getResultArray();

        foreach ($list as &$o) {
            $o['items'] = $db->table('detail_pesanan d')
                ->select('d.*, m.nama_menu')
                ->join('menu m', 'm.id_menu = d.id_menu', 'left')
                ->where('d.id_pesanan', $o['id_pesanan'])
                ->get()->getResultArray();
        }
        unset($o);

        $selId = (int) ($this->request->getGet('id') ?? ($list[0]['id_pesanan'] ?? 0));
        $sel   = null;
        foreach ($list as $o) {
            if ((int) $o['id_pesanan'] === $selId) {
                $sel = $o;
            }
        }
        // Pesanan terpilih bisa hilang dari daftar (mis. filter "Menunggu" setelah diproses) -> ambil langsung
        if (! $sel && $selId > 0) {
            $sel = $db->table('pesanan')->where('id_pesanan', $selId)->get()->getRowArray();
            if ($sel) {
                $sel['items'] = $db->table('detail_pesanan d')
                    ->select('d.*, m.nama_menu')
                    ->join('menu m', 'm.id_menu = d.id_menu', 'left')
                    ->where('d.id_pesanan', $selId)
                    ->get()->getResultArray();
            }
        }

        return $this->render('owner/orders', [
            'title'  => 'Pesanan Masuk',
            'active' => 'orders',
            'f'      => $f,
            'cnt'    => $cnt,
            'list'   => $list,
            'sel'    => $sel,
        ]);
    }

    public function action()
    {
        $db = db_connect();
        $id = (int) $this->request->getPost('id');
        $a  = $this->request->getPost('act');
        $f  = (string) ($this->request->getPost('f') ?? $this->request->getGet('f') ?? '');

        $o = $db->table('pesanan')->where('id_pesanan', $id)->get()->getRowArray();
        if (! $o) {
            return $this->kembali($f, $id, 'error', 'Pesanan tidak ditemukan.');
        }

        $t     = $db->table('pesanan');
        $meja  = ($o['tipe_pesanan'] ?? 'Dine In') === 'Takeaway' ? 'Takeaway' : 'Meja ' . $o['nomor_meja'];
        $label = $meja . ' (#' . $id . ')';

        // Pesanan yang sudah ditolak/dibatalkan atau pembayaran kedaluwarsa tidak boleh diubah lagi
        if ($o['status_pesanan'] === 'Dibatalkan') {
            return $this->kembali($f, $id, 'error', 'Pesanan ' . $label . ' sudah ditolak/dibatalkan dan tidak bisa diubah.');
        }
        if (($o['status_pembayaran'] ?? '') === 'Expired') {
            return $this->kembali($f, $id, 'error', 'Pembayaran ' . $label . ' sudah kedaluwarsa (Expired) dan tidak bisa diproses.');
        }

        if ($a === 'terima') {
            // Hanya bisa diterima jika masih menunggu verifikasi (cegah klik ganda)
            if ($o['status_pembayaran'] === 'Lunas') {
                return $this->kembali($f, $id, 'error', 'Pembayaran ' . $label . ' sudah diverifikasi sebelumnya.');
            }
            if (empty($o['bukti_bayar'])) {
                return $this->kembali($f, $id, 'error', 'Pelanggan belum mengunggah bukti pembayaran untuk ' . $label . '.');
            }
            $t->where('id_pesanan', $id)->update([
                'status_pembayaran' => 'Lunas',
                'status_pesanan'    => $o['status_pesanan'] === 'Menunggu' ? 'Diproses' : $o['status_pesanan'],
                'alasan_penolakan'  => null,
            ]);
            return $this->kembali($f, $id, 'ok', 'Bukti ' . $label . ' diterima. Pembayaran Lunas, pesanan sekarang Diproses.');
        }

        if ($a === 'tunai') {
            if ($o['status_pembayaran'] === 'Lunas') {
                return $this->kembali($f, $id, 'error', 'Pembayaran ' . $label . ' sudah lunas.');
            }
            $t->where('id_pesanan', $id)->update([
                'status_pembayaran' => 'Lunas',
                'status_pesanan'    => $o['status_pesanan'] === 'Menunggu' ? 'Diproses' : $o['status_pesanan'],
                'alasan_penolakan'  => null,
            ]);
            return $this->kembali($f, $id, 'ok', 'Pembayaran tunai ' . $label . ' dikonfirmasi Lunas, pesanan sekarang Diproses.');
        }

        if ($a === 'tolak') {
            if ($o['status_pembayaran'] === 'Lunas' || $o['status_pesanan'] !== 'Menunggu') {
                return $this->kembali($f, $id, 'error', 'Pesanan ' . $label . ' sudah diverifikasi, tidak bisa ditolak.');
            }
            $alasan = trim((string) $this->request->getPost('alasan')) ?: 'Bukti tidak valid';

            $db->transBegin();
            $t->where('id_pesanan', $id)->update([
                'status_pesanan'    => 'Dibatalkan', // ditampilkan sebagai "Ditolak" (ada alasan_penolakan)
                'status_pembayaran' => 'Pending',
                'alasan_penolakan'  => $alasan,
            ]);
            // Kembalikan stok menu yang dipesan
            foreach ($db->table('detail_pesanan')->where('id_pesanan', $id)->get()->getResultArray() as $d) {
                $db->query('UPDATE menu SET stok = stok + ? WHERE id_menu = ?', [(int) $d['jumlah'], (int) $d['id_menu']]);
            }
            $db->transCommit();

            return $this->kembali($f, $id, 'ok', 'Pesanan ' . $label . ' ditolak. Stok menu dikembalikan.');
        }

        if ($a === 'proses') {
            if ($o['status_pembayaran'] !== 'Lunas' || $o['status_pesanan'] !== 'Menunggu') {
                return $this->kembali($f, $id, 'error', 'Pesanan ' . $label . ' belum bisa diproses (pembayaran belum lunas).');
            }
            $t->where('id_pesanan', $id)->update(['status_pesanan' => 'Diproses']);
            return $this->kembali($f, $id, 'ok', 'Pesanan ' . $label . ' sedang diproses.');
        }

        if ($a === 'selesai') {
            if ($o['status_pesanan'] !== 'Diproses') {
                return $this->kembali($f, $id, 'error', 'Pesanan ' . $label . ' harus berstatus Diproses sebelum diselesaikan.');
            }
            $t->where('id_pesanan', $id)->update(['status_pesanan' => 'Selesai']);
            return $this->kembali($f, $id, 'ok', 'Pesanan ' . $label . ' ditandai Selesai.');
        }

        return $this->kembali($f, $id, 'error', 'Aksi tidak dikenali.');
    }

    private function kembali(string $f, int $id, string $tipe, string $pesan)
    {
        return redirect()->to(base_url('owner/orders?f=' . urlencode($f) . '&id=' . $id))->with($tipe, $pesan);
    }

    /** Meja Dine In yang sedang terisi (pesanan belum selesai/dibatalkan). */
    private function mejaTerisi($db): array
    {
        $rows = $db->table('pesanan')
            ->select('nomor_meja, status_pesanan, COUNT(*) c')
            ->where('tipe_pesanan', 'Dine In')
            ->whereIn('status_pesanan', ['Menunggu', 'Diproses'])
            ->groupBy('nomor_meja, status_pesanan')
            ->get()->getResultArray();

        $out = [];
        foreach ($rows as $r) {
            $m = trim((string) $r['nomor_meja']);
            if ($m === '' || $m === '-') {
                continue;
            }
            $out[$m] ??= ['meja' => $m, 'diproses' => false, 'jumlah' => 0];
            $out[$m]['jumlah'] += (int) $r['c'];
            if ($r['status_pesanan'] === 'Diproses') {
                $out[$m]['diproses'] = true;
            }
        }
        uksort($out, 'strnatcmp');
        return array_values($out);
    }

    // Form input pesanan manual (pelanggan yang memesan langsung ke kasir)
    public function manual()
    {
        $db = db_connect();
        $menuList = $db->table('menu m')
            ->select('m.*, k.nama_kategori')
            ->join('kategori k', 'k.id_kategori = m.id_kategori', 'left')
            ->orderBy('m.id_kategori')->orderBy('m.id_menu')
            ->get()->getResultArray();

        return $this->render('owner/orders_manual', [
            'title'    => 'Pesanan Manual',
            'active'   => 'orders',
            'menuList' => $menuList,
            'mejaTerisi' => $this->mejaTerisi($db),
        ]);
    }

    public function simpanManual()
    {
        $db     = db_connect();
        $meja   = trim((string) $this->request->getPost('nomor_meja'));
        $tipe   = $this->request->getPost('tipe') === 'Takeaway' ? 'Takeaway' : 'Dine In';
        $nama   = trim((string) $this->request->getPost('nama_pelanggan'));
        $metode = $this->request->getPost('metode') === 'QRIS' ? 'QRIS' : 'Tunai';
        $bayar  = $this->request->getPost('status_pembayaran') === 'Pending' ? 'Pending' : 'Lunas';
        $qty    = (array) $this->request->getPost('qty');
        $ids    = array_keys(array_filter($qty, fn($q) => (int) $q > 0));

        if ($tipe === 'Dine In' && $meja === '') {
            return redirect()->back()->withInput()->with('error', 'Nomor meja wajib diisi.');
        }
        if (! $ids) {
            return redirect()->back()->withInput()->with('error', 'Pilih minimal satu menu.');
        }
        if ($tipe === 'Dine In') {
            $terisi = array_column($this->mejaTerisi($db), null, 'meja');
            if (isset($terisi[$meja]) && ! $this->request->getPost('konfirmasi_meja')) {
                return redirect()->back()->withInput()
                    ->with('error', 'Meja ' . $meja . ' sedang terisi (' . $terisi[$meja]['jumlah'] . ' pesanan aktif). Pastikan nomor meja benar, atau centang konfirmasi untuk tetap menambah pesanan ke meja ini.');
            }
        }

        $rows = $db->table('menu')->whereIn('id_menu', $ids)->get()->getResultArray();
        $menu = array_column($rows, null, 'id_menu');

        $db->transBegin();
        $total  = 0;
        $detail = [];
        $err    = '';

        foreach ($ids as $id) {
            $q = (int) $qty[$id];
            $m = $menu[$id] ?? null;
            if (! $m || ! (int) $m['status_tersedia']) {
                $err = 'Menu tidak tersedia.';
                break;
            }
            // kurangi stok hanya jika cukup
            $db->query('UPDATE menu SET stok = stok - ? WHERE id_menu = ? AND stok >= ?', [$q, $id, $q]);
            if ($db->affectedRows() < 1) {
                $err = 'Stok ' . $m['nama_menu'] . ' tidak cukup.';
                break;
            }
            $sub      = (int) $m['harga'] * $q;
            $total   += $sub;
            $detail[] = ['id_menu' => $id, 'jumlah' => $q, 'subtotal' => $sub];
        }

        if ($err !== '') {
            $db->transRollback();
            return redirect()->back()->withInput()->with('error', $err);
        }

        $db->table('pesanan')->insert([
            'nomor_meja'        => $tipe === 'Takeaway' ? '-' : $meja,
            'tipe_pesanan'      => $tipe,
            'nama_pelanggan'    => $nama !== '' ? $nama : null,
            'total_harga'       => $total,
            'sumber_pesanan'    => 'Manual',
            'metode_pembayaran' => $metode,
            'status_pesanan'    => 'Menunggu',
            'status_pembayaran' => $bayar,
        ]);
        $idp = $db->insertID();

        foreach ($detail as &$d) {
            $d['id_pesanan'] = $idp;
        }
        unset($d);
        $db->table('detail_pesanan')->insertBatch($detail);

        $db->transCommit();

        return redirect()->to(base_url('owner/orders?id=' . $idp))
            ->with('ok', 'Pesanan manual ' . ($tipe === 'Takeaway' ? 'Takeaway' : 'meja ' . $meja) . ' berhasil dicatat.');
    }
}