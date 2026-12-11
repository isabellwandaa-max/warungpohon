<?php

namespace App\Controllers\Owner;

class Riwayat extends BaseOwner
{
    private const BULAN = [
        1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
        'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember',
    ];

    public function index()
    {
        $db  = db_connect();
        $now = new \DateTime('now', new \DateTimeZone('Asia/Jakarta'));

        $p = $this->request->getGet('p') ?? 'harian';
        if (! in_array($p, ['harian', 'bulanan', 'tahunan'], true)) {
            $p = 'harian';
        }

        $tgl   = (string) ($this->request->getGet('tgl') ?? $now->format('Y-m-d'));
        if (! preg_match('/^\d{4}-\d{2}-\d{2}$/', $tgl)) {
            $tgl = $now->format('Y-m-d');
        }
        $bulan = max(1, min(12, (int) ($this->request->getGet('bulan') ?? $now->format('n'))));
        $tahun = max(2020, min(2099, (int) ($this->request->getGet('tahun') ?? $now->format('Y'))));
        $st    = (string) ($this->request->getGet('st') ?? '');

        if ($p === 'harian') {
            $dt    = new \DateTime($tgl);
            $start = $dt->format('Y-m-d 00:00:00');
            $end   = (clone $dt)->modify('+1 day')->format('Y-m-d 00:00:00');
            $label = $dt->format('j') . ' ' . self::BULAN[(int) $dt->format('n')] . ' ' . $dt->format('Y');
        } elseif ($p === 'bulanan') {
            $start = sprintf('%04d-%02d-01 00:00:00', $tahun, $bulan);
            $end   = (new \DateTime($start))->modify('+1 month')->format('Y-m-d 00:00:00');
            $label = self::BULAN[$bulan] . ' ' . $tahun;
        } else {
            $start = sprintf('%04d-01-01 00:00:00', $tahun);
            $end   = sprintf('%04d-01-01 00:00:00', $tahun + 1);
            $label = 'Tahun ' . $tahun;
        }

        $builder = $db->table('pesanan')
            ->where('waktu_pesanan >=', $start)
            ->where('waktu_pesanan <', $end)
            ->orderBy('id_pesanan', 'DESC');

        if (in_array($st, ['Selesai', 'Dibatalkan', 'Menunggu', 'Diproses'], true)) {
            $builder->where('status_pesanan', $st);
        } elseif ($st === 'Expired') {
            $builder->where('status_pembayaran', 'Expired');
        }

        $list = $builder->get()->getResultArray();

        $totalOmzet   = 0;
        $totalLunas   = 0;
        $totalSelesai = 0;

        foreach ($list as &$o) {
            $o['items'] = $db->table('detail_pesanan d')
                ->select('d.*, m.nama_menu')
                ->join('menu m', 'm.id_menu = d.id_menu', 'left')
                ->where('d.id_pesanan', $o['id_pesanan'])
                ->get()->getResultArray();

            if (($o['status_pembayaran'] ?? '') === 'Lunas') {
                $totalOmzet += (int) $o['total_harga'];
                $totalLunas++;
            }
            if (($o['status_pesanan'] ?? '') === 'Selesai') {
                $totalSelesai++;
            }
        }
        unset($o);

        $tahunRows = $db->query('SELECT DISTINCT YEAR(waktu_pesanan) y FROM pesanan ORDER BY y DESC')->getResultArray();
        $tahunList = array_values(array_unique(array_merge([(int) $now->format('Y')], array_column($tahunRows, 'y'))));
        rsort($tahunList);

        return $this->render('owner/riwayat', [
            'title'        => 'Riwayat Penjualan',
            'active'       => 'riwayat',
            'p'            => $p,
            'tgl'          => $tgl,
            'bulan'        => $bulan,
            'tahun'        => $tahun,
            'st'           => $st,
            'label'        => $label,
            'bulanList'    => self::BULAN,
            'tahunList'    => $tahunList,
            'list'         => $list,
            'totalOmzet'   => $totalOmzet,
            'totalLunas'   => $totalLunas,
            'totalSelesai' => $totalSelesai,
        ]);
    }
}