<?php

namespace App\Controllers\Owner;

use App\Libraries\XlsxLaporan;

class Laporan extends BaseOwner
{
    private const BULAN = [
        1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April', 5 => 'Mei', 6 => 'Juni',
        7 => 'Juli', 8 => 'Agustus', 9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
    ];

    public function index()
    {
        $this->needOwner();
        return $this->render('owner/laporan', $this->buildData());
    }

    public function xlsx()
    {
        $this->needOwner();
        $d   = $this->buildData(true);
        $pr  = $d['pr'];
        $now = $this->nowWib();

        $xlsx     = new XlsxLaporan();
        $binary   = $xlsx->build($d, $now->format('d/m/Y H:i:s') . ' WIB');
        $filename = 'Laporan_Keuangan_Warung_Pohon_' . $pr['slug'] . '_' . $now->format('Ymd_His') . '.xlsx';

        return $this->response
            ->setHeader('Content-Type', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet')
            ->setHeader('Content-Disposition', 'attachment; filename="' . $filename . '"')
            ->setHeader('Cache-Control', 'max-age=0')
            ->setBody($binary);
    }

    public function csv()
    {
        return $this->xlsx();
    }

    private function nowWib(): \DateTime
    {
        return new \DateTime('now', new \DateTimeZone('Asia/Jakarta'));
    }

    // Membaca pilihan tanggal / bulan / tahun dari URL
    private function periode(): array
    {
        $now = $this->nowWib();
        $p   = $this->request->getGet('p');
        $p   = in_array($p, ['harian', 'bulanan', 'tahunan'], true) ? $p : 'harian';

        $tahun = (int) ($this->request->getGet('tahun') ?: $now->format('Y'));
        $tahun = max(2000, min(2100, $tahun));
        $bulan = (int) ($this->request->getGet('bulan') ?: $now->format('n'));
        $bulan = max(1, min(12, $bulan));

        $tgl = (string) $this->request->getGet('tgl');
        $ok  = preg_match('/^(\d{4})-(\d{2})-(\d{2})$/', $tgl, $mt)
            && checkdate((int) $mt[2], (int) $mt[3], (int) $mt[1]);
        if (! $ok) {
            $tgl = $now->format('Y-m-d');
        }

        if ($p === 'harian') {
            $awal    = new \DateTime($tgl);
            $akhir   = (clone $awal)->modify('+1 day');
            $label   = $awal->format('j') . ' ' . self::BULAN[(int) $awal->format('n')] . ' ' . $awal->format('Y');
            $rentang = $awal->format('d/m/Y') . ' - ' . $awal->format('d/m/Y');
        } elseif ($p === 'bulanan') {
            $awal    = new \DateTime(sprintf('%04d-%02d-01', $tahun, $bulan));
            $akhir   = (clone $awal)->modify('+1 month');
            $label   = self::BULAN[$bulan] . ' ' . $tahun;
            $rentang = $awal->format('d/m/Y') . ' - ' . (clone $akhir)->modify('-1 day')->format('d/m/Y');
        } else {
            $awal    = new \DateTime($tahun . '-01-01');
            $akhir   = (clone $awal)->modify('+1 year');
            $label   = (string) $tahun;
            $rentang = '01/01/' . $tahun . ' - 31/12/' . $tahun;
        }

        return [
            'p'       => $p,
            'tgl'     => $tgl,
            'bulan'   => $bulan,
            'tahun'   => $tahun,
            'start'   => $awal->format('Y-m-d') . ' 00:00:00',
            'end'     => $akhir->format('Y-m-d') . ' 00:00:00',
            'label'   => $label,
            'rentang' => $rentang,
            'slug'    => strtolower(str_replace(' ', '_', $label)),
        ];
    }

    private function buildData(bool $withRaw = false): array
    {
        $db   = db_connect();
        $pr   = $this->periode();
        $bind = [$pr['start'], $pr['end']];
        $w    = "status_pembayaran='Lunas' AND waktu_pesanan >= ? AND waktu_pesanan < ?";

        $s = $db->query("SELECT COALESCE(SUM(total_harga),0) t, COUNT(*) n,
                COALESCE(SUM(CASE WHEN metode_pembayaran='Tunai' THEN total_harga END),0) tn,
                COALESCE(SUM(CASE WHEN metode_pembayaran='QRIS' THEN total_harga END),0) qr,
                COALESCE(SUM(tipe_pesanan='Dine In'),0) din,
                COALESCE(SUM(tipe_pesanan='Takeaway'),0) tkw
                FROM pesanan WHERE $w", $bind)->getRowArray();

        $pt = $s['t'] ? round($s['tn'] / $s['t'] * 100) : 0;

        // Grafik: per jam (harian), per hari (bulanan), per bulan (tahunan)
        $grp = [
            'harian'  => 'HOUR(waktu_pesanan)',
            'bulanan' => 'DAY(waktu_pesanan)',
            'tahunan' => 'MONTH(waktu_pesanan)',
        ][$pr['p']];
        $rows = $db->query("SELECT $grp k, SUM(total_harga) v FROM pesanan WHERE $w GROUP BY k ORDER BY k", $bind)->getResultArray();
        $map  = array_column($rows, 'v', 'k');

        $bars = [];
        if ($pr['p'] === 'harian') {
            foreach ($rows as $r) {
                $bars[] = ['lbl' => sprintf('%02d.00', $r['k']), 'v' => (int) $r['v']];
            }
        } elseif ($pr['p'] === 'bulanan') {
            $hari = (int) (new \DateTime($pr['start']))->format('t');
            for ($i = 1; $i <= $hari; $i++) {
                $bars[] = ['lbl' => (string) $i, 'v' => (int) ($map[$i] ?? 0)];
            }
        } else {
            for ($i = 1; $i <= 12; $i++) {
                $bars[] = ['lbl' => substr(self::BULAN[$i], 0, 3), 'v' => (int) ($map[$i] ?? 0)];
            }
        }
        $max = $bars ? max(1, max(array_column($bars, 'v'))) : 1;

        $top = $db->query("SELECT m.nama_menu, SUM(d.jumlah) q
                           FROM detail_pesanan d
                           JOIN pesanan p ON p.id_pesanan = d.id_pesanan
                           JOIN menu m ON m.id_menu = d.id_menu
                           WHERE p.status_pembayaran='Lunas' AND p.waktu_pesanan >= ? AND p.waktu_pesanan < ?
                           GROUP BY m.id_menu, m.nama_menu ORDER BY q DESC LIMIT 4", $bind)->getResultArray();

        $rv = $db->query('SELECT COALESCE(AVG(rating),0) a, COUNT(*) n FROM ulasan')->getRowArray();

        // Daftar tahun untuk pilihan
        $minY = (int) ($db->query('SELECT MIN(YEAR(waktu_pesanan)) y FROM pesanan')->getRow()->y ?? 0);
        $thnA = min($minY ?: (int) date('Y'), $pr['tahun']);
        $thnB = max((int) $this->nowWib()->format('Y'), $pr['tahun']);
        $tahunList = range($thnB, $thnA);

        $data = [
            'title'     => 'Laporan Penjualan',
            'active'    => 'laporan',
            'pr'        => $pr,
            'p'         => $pr['p'],
            'tgl'       => $pr['tgl'],
            'bulan'     => $pr['bulan'],
            'tahun'     => $pr['tahun'],
            'label'     => $pr['label'],
            'bulanList' => self::BULAN,
            'tahunList' => $tahunList,
            'chartUnit' => ['harian' => 'Jam', 'bulanan' => 'Hari', 'tahunan' => 'Bulan'][$pr['p']],
            's'         => $s,
            'pt'        => $pt,
            'bars'      => $bars,
            'max'       => $max,
            'top'       => $top,
            'rv'        => $rv,
        ];

        if ($withRaw) {
            $data['itemTotal'] = (int) $db->query("SELECT COALESCE(SUM(d.jumlah),0) q
                FROM detail_pesanan d JOIN pesanan p ON p.id_pesanan = d.id_pesanan
                WHERE p.status_pembayaran='Lunas' AND p.waktu_pesanan >= ? AND p.waktu_pesanan < ?", $bind)->getRow()->q;

            $data['rawRows'] = $db->query("SELECT p.*,
                (SELECT GROUP_CONCAT(CONCAT(COALESCE(m.nama_menu,'-'), ' x', d.jumlah) ORDER BY d.id_detail SEPARATOR ', ')
                   FROM detail_pesanan d LEFT JOIN menu m ON m.id_menu = d.id_menu
                  WHERE d.id_pesanan = p.id_pesanan) AS menu_list
                FROM pesanan p
                WHERE p.status_pembayaran='Lunas' AND p.waktu_pesanan >= ? AND p.waktu_pesanan < ?
                ORDER BY p.waktu_pesanan, p.id_pesanan", $bind)->getResultArray();

            $data['menuPerf'] = $db->query("SELECT m.nama_menu, COALESCE(MAX(k.nama_kategori), '-') AS kategori, SUM(d.jumlah) AS qty, SUM(d.subtotal) AS omzet
                FROM detail_pesanan d
                JOIN pesanan p ON p.id_pesanan = d.id_pesanan
                JOIN menu m ON m.id_menu = d.id_menu
                LEFT JOIN kategori k ON k.id_kategori = m.id_kategori
                WHERE p.status_pembayaran='Lunas' AND p.waktu_pesanan >= ? AND p.waktu_pesanan < ?
                GROUP BY m.id_menu, m.nama_menu
                ORDER BY omzet DESC, qty DESC", $bind)->getResultArray();
        }

        return $data;
    }
}