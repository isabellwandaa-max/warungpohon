<?php

namespace App\Libraries;

class XlsxLaporan
{
    private array $strings = [];
    private array $stringMap = [];

    /**
     * Menghasilkan file .xlsx laporan keuangan lengkap dengan tabel terstruktur dan grafik native Excel.
     * Menggunakan pure-PHP ZIP packer agar berjalan tanpa perlu ekstensi ZipArchive.
     */
    public function build(array $d, string $printedAtWib): string
    {
        $this->strings   = [];
        $this->stringMap = [];

        $pr        = $d['pr'];
        $s         = $d['s'];
        $bars      = $d['bars'] ?? [];
        $rawRows   = $d['rawRows'] ?? [];
        $menuPerf  = $d['menuPerf'] ?? [];
        $itemTotal = (int) ($d['itemTotal'] ?? 0);
        $chartUnit = $d['chartUnit'] ?? 'Periode';

        // =========================================================================
        // 1. SHEET 1: RINGKASAN EKSEKUTIF + 2 GRAFIK (BAR & PIE)
        // =========================================================================
        $s1Rows   = [];
        $s1Merges = ['A1:L1', 'A2:L2'];

        $s1Rows[] = $this->bannerRow(1, 'A', 'L', 'WARUNG POHON — LAPORAN KEUANGAN PENJUALAN', 1, 34);
        $s1Rows[] = $this->bannerRow(
            2,
            'A',
            'L',
            'Periode: ' . $pr['label'] . '   |   Rentang: ' . $pr['rentang'] . '   |   Dicetak: ' . $printedAtWib,
            2,
            22
        );
        $s1Rows[] = ['row' => 3, 'ht' => 10, 'cells' => []];

        // KPI Section
        $s1Rows[] = [
            'row' => 4,
            'ht'  => 22,
            'cells' => [
                'B4' => $this->strCell('IKHTISAR KINERJA KEUANGAN (KPI)', 3),
                'C4' => $this->strCell('', 3),
                'D4' => $this->strCell('', 3),
            ],
        ];
        $s1Rows[] = [
            'row' => 5,
            'ht'  => 24,
            'cells' => [
                'B5' => $this->strCell('Indikator Kinerja', 4),
                'C5' => $this->strCell('Nilai', 4),
                'D5' => $this->strCell('Porsi / Keterangan', 4),
            ],
        ];
        $s1Rows[] = [
            'row' => 6,
            'ht'  => 21,
            'cells' => [
                'B6' => $this->strCell('Total Pendapatan Bruto', 5),
                'C6' => $this->numCell((int) $s['t'], 20),
                'D6' => $this->numCell(1, 13),
            ],
        ];
        $s1Rows[] = [
            'row' => 7,
            'ht'  => 20,
            'cells' => [
                'B7' => $this->strCell('Pendapatan Tunai', 7),
                'C7' => $this->numCell((int) $s['tn'], 10),
                'D7' => $this->formulaCell('IF(C6>0,C7/C6,0)', 14),
            ],
        ];
        $s1Rows[] = [
            'row' => 8,
            'ht'  => 20,
            'cells' => [
                'B8' => $this->strCell('Pendapatan QRIS', 5),
                'C8' => $this->numCell((int) $s['qr'], 9),
                'D8' => $this->formulaCell('IF(C6>0,C8/C6,0)', 13),
            ],
        ];
        $s1Rows[] = [
            'row' => 9,
            'ht'  => 20,
            'cells' => [
                'B9' => $this->strCell('Jumlah Transaksi Lunas', 7),
                'C9' => $this->numCell((int) $s['n'], 12),
                'D9' => $this->strCell('Pesanan Lunas', 8),
            ],
        ];
        $s1Rows[] = [
            'row' => 10,
            'ht'  => 20,
            'cells' => [
                'B10' => $this->strCell('Total Item Terjual', 5),
                'C10' => $this->numCell($itemTotal, 11),
                'D10' => $this->strCell('Porsi / Item', 6),
            ],
        ];
        $s1Rows[] = [
            'row' => 11,
            'ht'  => 20,
            'cells' => [
                'B11' => $this->strCell('Rata-rata Nilai Transaksi (AOV)', 7),
                'C11' => $this->formulaCell('IF(C9>0,C6/C9,0)', 10),
                'D11' => $this->strCell('Per Transaksi', 8),
            ],
        ];
        $s1Rows[] = [
            'row' => 12,
            'ht'  => 20,
            'cells' => [
                'B12' => $this->strCell('Transaksi Dine In', 5),
                'C12' => $this->numCell((int) $s['din'], 11),
                'D12' => $this->formulaCell('IF(C9>0,C12/C9,0)', 13),
            ],
        ];
        $s1Rows[] = [
            'row' => 13,
            'ht'  => 20,
            'cells' => [
                'B13' => $this->strCell('Transaksi Takeaway', 7),
                'C13' => $this->numCell((int) $s['tkw'], 12),
                'D13' => $this->formulaCell('IF(C9>0,C13/C9,0)', 14),
            ],
        ];

        $s1Rows[] = ['row' => 14, 'ht' => 12, 'cells' => []];

        // Tabel Komposisi Metode Pembayaran (sumber Pie Chart)
        $s1Rows[] = [
            'row' => 15,
            'ht'  => 22,
            'cells' => [
                'B15' => $this->strCell('KOMPOSISI METODE PEMBAYARAN', 3),
                'C15' => $this->strCell('', 3),
                'D15' => $this->strCell('', 3),
            ],
        ];
        $s1Rows[] = [
            'row' => 16,
            'ht'  => 24,
            'cells' => [
                'B16' => $this->strCell('Metode', 4),
                'C16' => $this->strCell('Pendapatan (Rp)', 4),
                'D16' => $this->strCell('Persentase', 4),
            ],
        ];
        $s1Rows[] = [
            'row' => 17,
            'ht'  => 20,
            'cells' => [
                'B17' => $this->strCell('Tunai', 5),
                'C17' => $this->formulaCell('C7', 9),
                'D17' => $this->formulaCell('IF(C19>0,C17/C19,0)', 13),
            ],
        ];
        $s1Rows[] = [
            'row' => 18,
            'ht'  => 20,
            'cells' => [
                'B18' => $this->strCell('QRIS', 7),
                'C18' => $this->formulaCell('C8', 10),
                'D18' => $this->formulaCell('IF(C19>0,C18/C19,0)', 14),
            ],
        ];
        $s1Rows[] = [
            'row' => 19,
            'ht'  => 22,
            'cells' => [
                'B19' => $this->strCell('Total Pembayaran', 15),
                'C19' => $this->formulaCell('SUM(C17:C18)', 16),
                'D19' => $this->formulaCell('SUM(D17:D18)', 18),
            ],
        ];

        $s1Rows[] = ['row' => 20, 'ht' => 12, 'cells' => []];

        // Tabel Tren Pendapatan (sumber Bar Chart)
        $s1Rows[] = [
            'row' => 21,
            'ht'  => 22,
            'cells' => [
                'B21' => $this->strCell('TREN PENDAPATAN PER ' . strtoupper($chartUnit), 3),
                'C21' => $this->strCell('', 3),
                'D21' => $this->strCell('', 3),
            ],
        ];
        $s1Rows[] = [
            'row' => 22,
            'ht'  => 24,
            'cells' => [
                'B22' => $this->strCell($chartUnit, 4),
                'C22' => $this->strCell('Pendapatan (Rp)', 4),
                'D22' => $this->strCell('Kontribusi', 4),
            ],
        ];

        $trendBars = $bars ?: [['lbl' => '-', 'v' => 0]];
        $trendStartRow = 23;
        $trendEndRow   = $trendStartRow + count($trendBars) - 1;
        $trendTotalRow = $trendEndRow + 1;

        foreach ($trendBars as $idx => $b) {
            $r = $trendStartRow + $idx;
            $zebra = ($idx % 2 === 1);
            $s1Rows[] = [
                'row' => $r,
                'ht'  => 19,
                'cells' => [
                    'B' . $r => $this->strCell((string) $b['lbl'], $zebra ? 8 : 6),
                    'C' . $r => $this->numCell((int) $b['v'], $zebra ? 10 : 9),
                    'D' . $r => $this->formulaCell("IF(C{$trendTotalRow}>0,C{$r}/C{$trendTotalRow},0)", $zebra ? 14 : 13),
                ],
            ];
        }

        $s1Rows[] = [
            'row' => $trendTotalRow,
            'ht'  => 22,
            'cells' => [
                'B' . $trendTotalRow => $this->strCell('Total Periode', 15),
                'C' . $trendTotalRow => $this->formulaCell("SUM(C{$trendStartRow}:C{$trendEndRow})", 16),
                'D' . $trendTotalRow => $this->formulaCell("SUM(D{$trendStartRow}:D{$trendEndRow})", 18),
            ],
        ];

        $sheet1Xml = $this->buildWorksheetXml(
            $s1Rows,
            [
                ['min' => 1, 'max' => 1, 'width' => 3],
                ['min' => 2, 'max' => 2, 'width' => 32],
                ['min' => 3, 'max' => 3, 'width' => 20],
                ['min' => 4, 'max' => 4, 'width' => 18],
                ['min' => 5, 'max' => 5, 'width' => 3],
                ['min' => 6, 'max' => 12, 'width' => 13],
            ],
            $s1Merges,
            0,
            null,
            'rId1'
        );

        // =========================================================================
        // 2. SHEET 2: RINCIAN TRANSAKSI
        // =========================================================================
        $s2Rows   = [];
        $s2Merges = ['A1:K1', 'A2:K2'];

        $s2Rows[] = $this->bannerRow(1, 'A', 'K', 'WARUNG POHON — BUKU BESAR RINCIAN TRANSAKSI PENJUALAN', 1, 34);
        $s2Rows[] = $this->bannerRow(
            2,
            'A',
            'K',
            'Periode: ' . $pr['label'] . '   |   Status: Lunas   |   Dicetak: ' . $printedAtWib,
            2,
            22
        );
        $s2Rows[] = ['row' => 3, 'ht' => 10, 'cells' => []];

        $headers2 = [
            'A' => 'No',
            'B' => 'Tanggal & Waktu',
            'C' => 'No. Invoice',
            'D' => 'Pelanggan',
            'E' => 'Meja',
            'F' => 'Tipe',
            'G' => 'Sumber',
            'H' => 'Rincian Menu',
            'I' => 'Metode',
            'J' => 'Total Bayar (Rp)',
            'K' => 'Status',
        ];
        $hdrCells2 = [];
        foreach ($headers2 as $col => $lbl) {
            $hdrCells2[$col . '4'] = $this->strCell($lbl, 4);
        }
        $s2Rows[] = ['row' => 4, 'ht' => 26, 'cells' => $hdrCells2];

        $txStart = 5;
        $no = 1;
        foreach ($rawRows as $idx => $r) {
            $rowNum = $txStart + $idx;
            $zebra  = ($idx % 2 === 1);
            $ts     = strtotime($r['waktu_pesanan']);
            $meja   = ($r['tipe_pesanan'] ?? 'Dine In') === 'Takeaway' ? '-' : (string) $r['nomor_meja'];

            $s2Rows[] = [
                'row' => $rowNum,
                'ht'  => 20,
                'cells' => [
                    'A' . $rowNum => $this->numCell($no++, $zebra ? 8 : 6),
                    'B' . $rowNum => $this->strCell(date('d/m/Y H:i', $ts) . ' WIB', $zebra ? 8 : 6),
                    'C' . $rowNum => $this->strCell(sprintf('INV-WP%s%09d', date('Y', $ts), $r['id_pesanan']), $zebra ? 8 : 6),
                    'D' . $rowNum => $this->strCell((string) ($r['nama_pelanggan'] ?: 'Tamu'), $zebra ? 7 : 5),
                    'E' . $rowNum => $this->strCell($meja, $zebra ? 8 : 6),
                    'F' . $rowNum => $this->strCell((string) ($r['tipe_pesanan'] ?? 'Dine In'), $zebra ? 8 : 6),
                    'G' . $rowNum => $this->strCell((string) ($r['sumber_pesanan'] ?? '-'), $zebra ? 8 : 6),
                    'H' . $rowNum => $this->strCell((string) ($r['menu_list'] ?? '-'), $zebra ? 7 : 5),
                    'I' . $rowNum => $this->strCell((string) ($r['metode_pembayaran'] ?? '-'), $zebra ? 8 : 6),
                    'J' . $rowNum => $this->numCell((int) $r['total_harga'], $zebra ? 10 : 9),
                    'K' . $rowNum => $this->strCell('LUNAS', 19),
                ],
            ];
        }

        if (empty($rawRows)) {
            $s2Rows[] = [
                'row' => 5,
                'ht'  => 22,
                'cells' => [
                    'A5' => $this->strCell('-', 6),
                    'B5' => $this->strCell('Belum ada transaksi lunas pada periode ini', 5),
                    'C5' => $this->strCell('-', 6),
                    'D5' => $this->strCell('-', 5),
                    'E5' => $this->strCell('-', 6),
                    'F5' => $this->strCell('-', 6),
                    'G5' => $this->strCell('-', 6),
                    'H5' => $this->strCell('-', 5),
                    'I5' => $this->strCell('-', 6),
                    'J5' => $this->numCell(0, 9),
                    'K5' => $this->strCell('-', 6),
                ],
            ];
            $txEnd = 5;
        } else {
            $txEnd = $txStart + count($rawRows) - 1;
        }

        $txTotalRow = $txEnd + 1;
        $s2Rows[] = [
            'row' => $txTotalRow,
            'ht'  => 24,
            'cells' => [
                'A' . $txTotalRow => $this->strCell('', 15),
                'B' . $txTotalRow => $this->strCell('GRAND TOTAL', 15),
                'C' . $txTotalRow => $this->strCell(count($rawRows) . ' Transaksi', 15),
                'D' . $txTotalRow => $this->strCell('', 15),
                'E' . $txTotalRow => $this->strCell('', 15),
                'F' . $txTotalRow => $this->strCell('', 15),
                'G' . $txTotalRow => $this->strCell('', 15),
                'H' . $txTotalRow => $this->strCell('', 15),
                'I' . $txTotalRow => $this->strCell('', 15),
                'J' . $txTotalRow => $this->formulaCell("SUM(J{$txStart}:J{$txEnd})", 16),
                'K' . $txTotalRow => $this->strCell('', 15),
            ],
        ];

        $sheet2Xml = $this->buildWorksheetXml(
            $s2Rows,
            [
                ['min' => 1, 'max' => 1, 'width' => 6],
                ['min' => 2, 'max' => 2, 'width' => 20],
                ['min' => 3, 'max' => 3, 'width' => 22],
                ['min' => 4, 'max' => 4, 'width' => 18],
                ['min' => 5, 'max' => 5, 'width' => 8],
                ['min' => 6, 'max' => 7, 'width' => 13],
                ['min' => 8, 'max' => 8, 'width' => 42],
                ['min' => 9, 'max' => 9, 'width' => 14],
                ['min' => 10, 'max' => 10, 'width' => 18],
                ['min' => 11, 'max' => 11, 'width' => 11],
            ],
            $s2Merges,
            4,
            "A4:K{$txEnd}",
            null
        );

        // =========================================================================
        // 3. SHEET 3: PERFORMA MENU + GRAFIK BAR HORIZONTAL
        // =========================================================================
        $s3Rows   = [];
        $s3Merges = ['A1:M1', 'A2:M2'];

        $s3Rows[] = $this->bannerRow(1, 'A', 'M', 'WARUNG POHON — ANALISIS PERFORMA PENJUALAN MENU', 1, 34);
        $s3Rows[] = $this->bannerRow(
            2,
            'A',
            'M',
            'Periode: ' . $pr['label'] . '   |   Diurutkan Berdasarkan Omzet Tertinggi',
            2,
            22
        );
        $s3Rows[] = ['row' => 3, 'ht' => 10, 'cells' => []];

        $headers3 = [
            'A' => 'No',
            'B' => 'Nama Menu',
            'C' => 'Kategori',
            'D' => 'Qty Terjual',
            'E' => 'Total Omzet (Rp)',
            'F' => 'Kontribusi (%)',
        ];
        $hdrCells3 = [];
        foreach ($headers3 as $col => $lbl) {
            $hdrCells3[$col . '4'] = $this->strCell($lbl, 4);
        }
        $s3Rows[] = ['row' => 4, 'ht' => 26, 'cells' => $hdrCells3];

        $menuRows = $menuPerf ?: [['nama_menu' => 'Belum ada data', 'kategori' => '-', 'qty' => 0, 'omzet' => 0]];
        $mStart    = 5;
        $mEnd      = $mStart + count($menuRows) - 1;
        $mTotalRow = $mEnd + 1;

        foreach ($menuRows as $idx => $m) {
            $r     = $mStart + $idx;
            $zebra = ($idx % 2 === 1);
            $s3Rows[] = [
                'row' => $r,
                'ht'  => 20,
                'cells' => [
                    'A' . $r => $this->numCell($idx + 1, $zebra ? 8 : 6),
                    'B' . $r => $this->strCell((string) $m['nama_menu'], $zebra ? 7 : 5),
                    'C' . $r => $this->strCell((string) ($m['kategori'] ?? '-'), $zebra ? 8 : 6),
                    'D' . $r => $this->numCell((int) $m['qty'], $zebra ? 12 : 11),
                    'E' . $r => $this->numCell((int) $m['omzet'], $zebra ? 10 : 9),
                    'F' . $r => $this->formulaCell("IF(E{$mTotalRow}>0,E{$r}/E{$mTotalRow},0)", $zebra ? 14 : 13),
                ],
            ];
        }

        $s3Rows[] = [
            'row' => $mTotalRow,
            'ht'  => 24,
            'cells' => [
                'A' . $mTotalRow => $this->strCell('', 15),
                'B' . $mTotalRow => $this->strCell('TOTAL PERFORMA MENU', 15),
                'C' . $mTotalRow => $this->strCell('', 15),
                'D' . $mTotalRow => $this->formulaCell("SUM(D{$mStart}:D{$mEnd})", 17),
                'E' . $mTotalRow => $this->formulaCell("SUM(E{$mStart}:E{$mEnd})", 16),
                'F' . $mTotalRow => $this->formulaCell("SUM(F{$mStart}:F{$mEnd})", 18),
            ],
        ];

        $topMenuChartEnd = min($mEnd, $mStart + 9); // Maksimal 10 menu teratas pada grafik

        $sheet3Xml = $this->buildWorksheetXml(
            $s3Rows,
            [
                ['min' => 1, 'max' => 1, 'width' => 6],
                ['min' => 2, 'max' => 2, 'width' => 30],
                ['min' => 3, 'max' => 3, 'width' => 14],
                ['min' => 4, 'max' => 4, 'width' => 13],
                ['min' => 5, 'max' => 5, 'width' => 20],
                ['min' => 6, 'max' => 6, 'width' => 15],
                ['min' => 7, 'max' => 7, 'width' => 3],
                ['min' => 8, 'max' => 13, 'width' => 13],
            ],
            $s3Merges,
            4,
            "A4:F{$mEnd}",
            'rId1'
        );

        // =========================================================================
        // 4. CHARTS & DRAWINGS
        // =========================================================================
        $chart1Xml = $this->buildBarChartXml(
            'Tren Pendapatan per ' . $chartUnit,
            "'Ringkasan Eksekutif'!C22",
            "'Ringkasan Eksekutif'!\$B\${$trendStartRow}:\$B\${$trendEndRow}",
            "'Ringkasan Eksekutif'!\$C\${$trendStartRow}:\$C\${$trendEndRow}",
            'col',
            '183B2B'
        );

        $chart2Xml = $this->buildPieChartXml(
            'Komposisi Metode Pembayaran',
            "'Ringkasan Eksekutif'!C16",
            "'Ringkasan Eksekutif'!\$B\$17:\$B\$18",
            "'Ringkasan Eksekutif'!\$C\$17:\$C\$18"
        );

        $chart3Xml = $this->buildBarChartXml(
            'Top 10 Menu Berdasarkan Omzet (Rp)',
            "'Performa Menu'!E4",
            "'Performa Menu'!\$B\${$mStart}:\$B\${$topMenuChartEnd}",
            "'Performa Menu'!\$E\${$mStart}:\$E\${$topMenuChartEnd}",
            'bar',
            '2E7D5B'
        );

        $drawing1Xml = $this->buildDrawingXml([
            ['col' => 5, 'row' => 3,  'cx' => 6800000, 'cy' => 3300000, 'rId' => 'rId1', 'id' => 1, 'name' => 'Tren Pendapatan'],
            ['col' => 5, 'row' => 20, 'cx' => 6800000, 'cy' => 3100000, 'rId' => 'rId2', 'id' => 2, 'name' => 'Metode Pembayaran'],
        ]);

        $drawing2Xml = $this->buildDrawingXml([
            ['col' => 7, 'row' => 3, 'cx' => 6600000, 'cy' => 3600000, 'rId' => 'rId1', 'id' => 3, 'name' => 'Top Menu'],
        ]);

        // =========================================================================
        // 5. PACK INTO ZIP (.xlsx) TANPA EKSTENSI ZIPARCHIVE
        // =========================================================================
        return $this->packZip([
            '[Content_Types].xml'                     => $this->buildContentTypesXml(),
            '_rels/.rels'                             => $this->buildRootRelsXml(),
            'xl/workbook.xml'                         => $this->buildWorkbookXml(),
            'xl/_rels/workbook.xml.rels'              => $this->buildWorkbookRelsXml(),
            'xl/styles.xml'                           => $this->buildStylesXml(),
            'xl/sharedStrings.xml'                    => $this->buildSharedStringsXml(),
            'xl/worksheets/sheet1.xml'                => $sheet1Xml,
            'xl/worksheets/_rels/sheet1.xml.rels'     => $this->buildSheetRelsXml('../drawings/drawing1.xml'),
            'xl/worksheets/sheet2.xml'                => $sheet2Xml,
            'xl/worksheets/sheet3.xml'                => $sheet3Xml,
            'xl/worksheets/_rels/sheet3.xml.rels'     => $this->buildSheetRelsXml('../drawings/drawing2.xml'),
            'xl/drawings/drawing1.xml'                => $drawing1Xml,
            'xl/drawings/_rels/drawing1.xml.rels'     => $this->buildDrawingRelsXml([
                'rId1' => '/xl/charts/chart1.xml',
                'rId2' => '/xl/charts/chart2.xml',
            ]),
            'xl/drawings/drawing2.xml'                => $drawing2Xml,
            'xl/drawings/_rels/drawing2.xml.rels'     => $this->buildDrawingRelsXml([
                'rId1' => '/xl/charts/chart3.xml',
            ]),
            'xl/charts/chart1.xml'                    => $chart1Xml,
            'xl/charts/chart2.xml'                    => $chart2Xml,
            'xl/charts/chart3.xml'                    => $chart3Xml,
        ]);
    }

    /**
     * Pure-PHP ZIP builder (kompatibel penuh dengan Excel, LibreOffice, dan Google Sheets).
     */
    private function packZip(array $files): string
    {
        $out        = '';
        $cd         = '';
        $offset     = 0;
        $useDeflate = function_exists('gzdeflate');

        foreach ($files as $name => $data) {
            $nameLen = strlen($name);
            $uncLen  = strlen($data);
            $crc     = crc32($data);
            $method  = $useDeflate ? 8 : 0;
            $comp    = $useDeflate ? gzdeflate($data, 6) : $data;
            $compLen = strlen($comp);

            // Local file header (30 bytes)
            $localHdr = pack(
                'VvvvvvVVVvv',
                0x04034b50,
                20,
                0x0800,
                $method,
                0,
                0,
                $crc,
                $compLen,
                $uncLen,
                $nameLen,
                0
            );

            $out .= $localHdr . $name . $comp;

            // Central directory header (46 bytes)
            $cd .= pack(
                'VvvvvvvVVVvvvvvVV',
                0x02014b50,
                20,
                20,
                0x0800,
                $method,
                0,
                0,
                $crc,
                $compLen,
                $uncLen,
                $nameLen,
                0,
                0,
                0,
                0,
                0,
                $offset
            ) . $name;

            $offset += strlen($localHdr) + $nameLen + $compLen;
        }

        $count = count($files);
        $eocd  = pack(
            'VvvvvVVv',
            0x06054b50,
            0,
            0,
            $count,
            $count,
            strlen($cd),
            $offset,
            0
        );

        return $out . $cd . $eocd;
    }

    private function esc(string $v): string
    {
        return htmlspecialchars($v, ENT_XML1 | ENT_QUOTES, 'UTF-8');
    }

    private function addString(string $s): int
    {
        if (isset($this->stringMap[$s])) {
            return $this->stringMap[$s];
        }
        $idx = count($this->strings);
        $this->strings[]     = $s;
        $this->stringMap[$s] = $idx;
        return $idx;
    }

    private function strCell(string $val, int $style): array
    {
        return ['t' => 's', 'v' => $this->addString($val), 's' => $style];
    }

    private function numCell(int|float $val, int $style): array
    {
        return ['t' => 'n', 'v' => $val, 's' => $style];
    }

    private function formulaCell(string $formula, int $style): array
    {
        return ['t' => 'f', 'v' => $formula, 's' => $style];
    }

    private function bannerRow(int $row, string $startCol, string $endCol, string $text, int $style, int $height): array
    {
        $cells = [];
        for ($c = ord($startCol); $c <= ord($endCol); $c++) {
            $col = chr($c);
            $cells[$col . $row] = $this->strCell($col === $startCol ? $text : '', $style);
        }
        return ['row' => $row, 'ht' => $height, 'cells' => $cells];
    }

    private function buildWorksheetXml(
        array $rows,
        array $cols,
        array $merges,
        int $freezeRow = 0,
        ?string $autoFilterRef = null,
        ?string $drawingRid = null
    ): string {
        $xml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>' . "\n";
        $xml .= '<worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships">';

        $xml .= '<sheetViews><sheetView workbookViewId="0">';
        if ($freezeRow > 0) {
            $topLeft = 'A' . ($freezeRow + 1);
            $xml .= '<pane ySplit="' . $freezeRow . '" topLeftCell="' . $topLeft . '" activePane="bottomLeft" state="frozen"/>';
        }
        $xml .= '</sheetView></sheetViews>';

        $xml .= '<sheetFormatPr defaultRowHeight="19"/>';

        if (! empty($cols)) {
            $xml .= '<cols>';
            foreach ($cols as $c) {
                $xml .= '<col min="' . $c['min'] . '" max="' . $c['max'] . '" width="' . $c['width'] . '" customWidth="1"/>';
            }
            $xml .= '</cols>';
        }

        $xml .= '<sheetData>';
        foreach ($rows as $r) {
            $ht = isset($r['ht']) ? ' ht="' . $r['ht'] . '" customHeight="1"' : '';
            $xml .= '<row r="' . $r['row'] . '"' . $ht . '>';
            foreach ($r['cells'] as $ref => $cell) {
                $s = $cell['s'];
                if ($cell['t'] === 's') {
                    $xml .= '<c r="' . $ref . '" t="s" s="' . $s . '"><v>' . $cell['v'] . '</v></c>';
                } elseif ($cell['t'] === 'f') {
                    $xml .= '<c r="' . $ref . '" s="' . $s . '"><f>' . $this->esc($cell['v']) . '</f></c>';
                } else {
                    $xml .= '<c r="' . $ref . '" s="' . $s . '"><v>' . $cell['v'] . '</v></c>';
                }
            }
            $xml .= '</row>';
        }
        $xml .= '</sheetData>';

        if ($autoFilterRef !== null) {
            $xml .= '<autoFilter ref="' . $this->esc($autoFilterRef) . '"/>';
        }

        if (! empty($merges)) {
            $xml .= '<mergeCells count="' . count($merges) . '">';
            foreach ($merges as $m) {
                $xml .= '<mergeCell ref="' . $this->esc($m) . '"/>';
            }
            $xml .= '</mergeCells>';
        }

        if ($drawingRid !== null) {
            $xml .= '<drawing r:id="' . $this->esc($drawingRid) . '"/>';
        }

        $xml .= '</worksheet>';
        return $xml;
    }

    private function buildBarChartXml(
        string $title,
        string $seriesNameRef,
        string $catRef,
        string $valRef,
        string $barDir = 'col',
        string $hexColor = '183B2B'
    ): string {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>' . "\n"
            . '<c:chartSpace xmlns:c="http://schemas.openxmlformats.org/drawingml/2006/chart" xmlns:a="http://schemas.openxmlformats.org/drawingml/2006/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships">'
            . '<c:chart>'
            . '<c:title><c:tx><c:rich><a:bodyPr/><a:lstStyle/><a:p><a:pPr><a:defRPr sz="1200" b="1"><a:solidFill><a:srgbClr val="183B2B"/></a:solidFill></a:defRPr></a:pPr><a:r><a:t>' . $this->esc($title) . '</a:t></a:r></a:p></c:rich></c:tx><c:overlay val="0"/></c:title>'
            . '<c:plotArea><c:layout/>'
            . '<c:barChart>'
            . '<c:barDir val="' . $barDir . '"/>'
            . '<c:grouping val="clustered"/>'
            . '<c:varyColors val="0"/>'
            . '<c:ser><c:idx val="0"/><c:order val="0"/>'
            . '<c:tx><c:strRef><c:f>' . $this->esc($seriesNameRef) . '</c:f></c:strRef></c:tx>'
            . '<c:spPr><a:solidFill><a:srgbClr val="' . $hexColor . '"/></a:solidFill><a:ln><a:noFill/></a:ln></c:spPr>'
            . '<c:cat><c:strRef><c:f>' . $this->esc($catRef) . '</c:f></c:strRef></c:cat>'
            . '<c:val><c:numRef><c:f>' . $this->esc($valRef) . '</c:f></c:numRef></c:val>'
            . '</c:ser>'
            . '<c:gapWidth val="120"/>'
            . '<c:axId val="10"/><c:axId val="100"/>'
            . '</c:barChart>'
            . '<c:catAx><c:axId val="10"/><c:scaling><c:orientation val="minMax"/></c:scaling><c:delete val="0"/><c:axPos val="b"/><c:majorTickMark val="none"/><c:minorTickMark val="none"/><c:tickLblPos val="nextTo"/><c:crossAx val="100"/></c:catAx>'
            . '<c:valAx><c:axId val="100"/><c:scaling><c:orientation val="minMax"/></c:scaling><c:delete val="0"/><c:axPos val="l"/><c:majorGridlines><c:spPr><a:ln w="6350"><a:solidFill><a:srgbClr val="E5E7EB"/></a:solidFill></a:ln></c:spPr></c:majorGridlines><c:numFmt formatCode="#,##0" sourceLinked="0"/><c:majorTickMark val="none"/><c:minorTickMark val="none"/><c:tickLblPos val="nextTo"/><c:crossAx val="10"/></c:valAx>'
            . '</c:plotArea>'
            . '<c:legend><c:legendPos val="b"/><c:overlay val="0"/></c:legend>'
            . '<c:plotVisOnly val="1"/>'
            . '</c:chart>'
            . '</c:chartSpace>';
    }

    private function buildPieChartXml(string $title, string $seriesNameRef, string $catRef, string $valRef): string
    {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>' . "\n"
            . '<c:chartSpace xmlns:c="http://schemas.openxmlformats.org/drawingml/2006/chart" xmlns:a="http://schemas.openxmlformats.org/drawingml/2006/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships">'
            . '<c:chart>'
            . '<c:title><c:tx><c:rich><a:bodyPr/><a:lstStyle/><a:p><a:pPr><a:defRPr sz="1200" b="1"><a:solidFill><a:srgbClr val="183B2B"/></a:solidFill></a:defRPr></a:pPr><a:r><a:t>' . $this->esc($title) . '</a:t></a:r></a:p></c:rich></c:tx><c:overlay val="0"/></c:title>'
            . '<c:plotArea><c:layout/>'
            . '<c:pieChart>'
            . '<c:varyColors val="1"/>'
            . '<c:ser><c:idx val="0"/><c:order val="0"/>'
            . '<c:tx><c:strRef><c:f>' . $this->esc($seriesNameRef) . '</c:f></c:strRef></c:tx>'
            . '<c:dPt><c:idx val="0"/><c:spPr><a:solidFill><a:srgbClr val="183B2B"/></a:solidFill></c:spPr></c:dPt>'
            . '<c:dPt><c:idx val="1"/><c:spPr><a:solidFill><a:srgbClr val="EA580C"/></a:solidFill></c:spPr></c:dPt>'
            . '<c:dLbls><c:showLegendKey val="0"/><c:showVal val="0"/><c:showCatName val="1"/><c:showSerName val="0"/><c:showPercent val="1"/><c:showLeaderLines val="1"/></c:dLbls>'
            . '<c:cat><c:strRef><c:f>' . $this->esc($catRef) . '</c:f></c:strRef></c:cat>'
            . '<c:val><c:numRef><c:f>' . $this->esc($valRef) . '</c:f></c:numRef></c:val>'
            . '</c:ser>'
            . '<c:firstSliceAng val="0"/>'
            . '</c:pieChart>'
            . '</c:plotArea>'
            . '<c:legend><c:legendPos val="r"/><c:overlay val="0"/></c:legend>'
            . '<c:plotVisOnly val="1"/>'
            . '</c:chart>'
            . '</c:chartSpace>';
    }

    private function buildDrawingXml(array $charts): string
    {
        $xml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>' . "\n";
        $xml .= '<xdr:wsDr xmlns:xdr="http://schemas.openxmlformats.org/drawingml/2006/spreadsheetDrawing" xmlns:a="http://schemas.openxmlformats.org/drawingml/2006/main">';
        foreach ($charts as $ch) {
            $xml .= '<xdr:oneCellAnchor>'
                . '<xdr:from><xdr:col>' . $ch['col'] . '</xdr:col><xdr:colOff>0</xdr:colOff><xdr:row>' . $ch['row'] . '</xdr:row><xdr:rowOff>0</xdr:rowOff></xdr:from>'
                . '<xdr:ext cx="' . $ch['cx'] . '" cy="' . $ch['cy'] . '"/>'
                . '<xdr:graphicFrame macro="">'
                . '<xdr:nvGraphicFramePr><xdr:cNvPr id="' . $ch['id'] . '" name="' . $this->esc($ch['name']) . '"/><xdr:cNvGraphicFramePr/></xdr:nvGraphicFramePr>'
                . '<xdr:xfrm><a:off x="0" y="0"/><a:ext cx="0" cy="0"/></xdr:xfrm>'
                . '<a:graphic><a:graphicData uri="http://schemas.openxmlformats.org/drawingml/2006/chart">'
                . '<c:chart xmlns:c="http://schemas.openxmlformats.org/drawingml/2006/chart" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships" r:id="' . $ch['rId'] . '"/>'
                . '</a:graphicData></a:graphic>'
                . '</xdr:graphicFrame>'
                . '<xdr:clientData/>'
                . '</xdr:oneCellAnchor>';
        }
        $xml .= '</xdr:wsDr>';
        return $xml;
    }

    private function buildStylesXml(): string
    {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>' . "\n"
            . '<styleSheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">'
            . '<numFmts count="2">'
            . '<numFmt numFmtId="164" formatCode="&quot;Rp &quot;#,##0"/>'
            . '<numFmt numFmtId="165" formatCode="0.0%"/>'
            . '</numFmts>'
            . '<fonts count="6">'
            . '<font><sz val="10"/><color rgb="FF1F2937"/><name val="Calibri"/></font>'
            . '<font><b/><sz val="15"/><color rgb="FFFFFFFF"/><name val="Calibri"/></font>'
            . '<font><i/><sz val="10"/><color rgb="FF183B2B"/><name val="Calibri"/></font>'
            . '<font><b/><sz val="11"/><color rgb="FF183B2B"/><name val="Calibri"/></font>'
            . '<font><b/><sz val="10"/><color rgb="FFFFFFFF"/><name val="Calibri"/></font>'
            . '<font><b/><sz val="10"/><color rgb="FF166534"/><name val="Calibri"/></font>'
            . '</fonts>'
            . '<fills count="7">'
            . '<fill><patternFill patternType="none"/></fill>'
            . '<fill><patternFill patternType="gray125"/></fill>'
            . '<fill><patternFill patternType="solid"><fgColor rgb="FF183B2B"/></patternFill></fill>'
            . '<fill><patternFill patternType="solid"><fgColor rgb="FFE8F3EC"/></patternFill></fill>'
            . '<fill><patternFill patternType="solid"><fgColor rgb="FFF7FAF7"/></patternFill></fill>'
            . '<fill><patternFill patternType="solid"><fgColor rgb="FFDCFCE7"/></patternFill></fill>'
            . '<fill><patternFill patternType="solid"><fgColor rgb="FFF0F7F2"/></patternFill></fill>'
            . '</fills>'
            . '<borders count="4">'
            . '<border><left/><right/><top/><bottom/><diagonal/></border>'
            . '<border><bottom style="medium"><color rgb="FF183B2B"/></bottom></border>'
            . '<border><left style="thin"><color rgb="FFD1D5DB"/></left><right style="thin"><color rgb="FFD1D5DB"/></right><top style="thin"><color rgb="FFD1D5DB"/></top><bottom style="thin"><color rgb="FFD1D5DB"/></bottom></border>'
            . '<border><top style="thin"><color rgb="FF183B2B"/></top><bottom style="double"><color rgb="FF183B2B"/></bottom></border>'
            . '</borders>'
            . '<cellStyleXfs count="1"><xf numFmtId="0" fontId="0" fillId="0" borderId="0"/></cellStyleXfs>'
            . '<cellXfs count="21">'
            . '<xf numFmtId="0" fontId="0" fillId="0" borderId="0" xfId="0"/>'
            . '<xf numFmtId="0" fontId="1" fillId="2" borderId="0" xfId="0" applyFont="1" applyFill="1" applyAlignment="1"><alignment horizontal="left" vertical="center" indent="1"/></xf>'
            . '<xf numFmtId="0" fontId="2" fillId="3" borderId="0" xfId="0" applyFont="1" applyFill="1" applyAlignment="1"><alignment horizontal="left" vertical="center" indent="1"/></xf>'
            . '<xf numFmtId="0" fontId="3" fillId="0" borderId="1" xfId="0" applyFont="1" applyBorder="1" applyAlignment="1"><alignment horizontal="left" vertical="center"/></xf>'
            . '<xf numFmtId="0" fontId="4" fillId="2" borderId="2" xfId="0" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="center" wrapText="1"/></xf>'
            . '<xf numFmtId="0" fontId="0" fillId="0" borderId="2" xfId="0" applyFont="1" applyBorder="1" applyAlignment="1"><alignment horizontal="left" vertical="center" wrapText="1"/></xf>'
            . '<xf numFmtId="0" fontId="0" fillId="0" borderId="2" xfId="0" applyFont="1" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="center"/></xf>'
            . '<xf numFmtId="0" fontId="0" fillId="4" borderId="2" xfId="0" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="left" vertical="center" wrapText="1"/></xf>'
            . '<xf numFmtId="0" fontId="0" fillId="4" borderId="2" xfId="0" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="center"/></xf>'
            . '<xf numFmtId="164" fontId="0" fillId="0" borderId="2" xfId="0" applyNumberFormat="1" applyFont="1" applyBorder="1" applyAlignment="1"><alignment horizontal="right" vertical="center"/></xf>'
            . '<xf numFmtId="164" fontId="0" fillId="4" borderId="2" xfId="0" applyNumberFormat="1" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="right" vertical="center"/></xf>'
            . '<xf numFmtId="3" fontId="0" fillId="0" borderId="2" xfId="0" applyNumberFormat="1" applyFont="1" applyBorder="1" applyAlignment="1"><alignment horizontal="right" vertical="center"/></xf>'
            . '<xf numFmtId="3" fontId="0" fillId="4" borderId="2" xfId="0" applyNumberFormat="1" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="right" vertical="center"/></xf>'
            . '<xf numFmtId="165" fontId="0" fillId="0" borderId="2" xfId="0" applyNumberFormat="1" applyFont="1" applyBorder="1" applyAlignment="1"><alignment horizontal="right" vertical="center"/></xf>'
            . '<xf numFmtId="165" fontId="0" fillId="4" borderId="2" xfId="0" applyNumberFormat="1" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="right" vertical="center"/></xf>'
            . '<xf numFmtId="0" fontId="3" fillId="3" borderId="3" xfId="0" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="left" vertical="center"/></xf>'
            . '<xf numFmtId="164" fontId="3" fillId="3" borderId="3" xfId="0" applyNumberFormat="1" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="right" vertical="center"/></xf>'
            . '<xf numFmtId="3" fontId="3" fillId="3" borderId="3" xfId="0" applyNumberFormat="1" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="right" vertical="center"/></xf>'
            . '<xf numFmtId="165" fontId="3" fillId="3" borderId="3" xfId="0" applyNumberFormat="1" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="right" vertical="center"/></xf>'
            . '<xf numFmtId="0" fontId="5" fillId="5" borderId="2" xfId="0" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="center"/></xf>'
            . '<xf numFmtId="164" fontId="3" fillId="6" borderId="2" xfId="0" applyNumberFormat="1" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="right" vertical="center"/></xf>'
            . '</cellXfs>'
            . '</styleSheet>';
    }

    private function buildSharedStringsXml(): string
    {
        $n = count($this->strings);
        $xml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>' . "\n";
        $xml .= '<sst xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" count="' . $n . '" uniqueCount="' . $n . '">';
        foreach ($this->strings as $s) {
            $xml .= '<si><t xml:space="preserve">' . $this->esc($s) . '</t></si>';
        }
        $xml .= '</sst>';
        return $xml;
    }

    private function buildContentTypesXml(): string
    {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>' . "\n"
            . '<Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types">'
            . '<Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/>'
            . '<Default Extension="xml" ContentType="application/xml"/>'
            . '<Override PartName="/xl/workbook.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet.main+xml"/>'
            . '<Override PartName="/xl/styles.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.styles+xml"/>'
            . '<Override PartName="/xl/sharedStrings.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sharedStrings+xml"/>'
            . '<Override PartName="/xl/worksheets/sheet1.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/>'
            . '<Override PartName="/xl/worksheets/sheet2.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/>'
            . '<Override PartName="/xl/worksheets/sheet3.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/>'
            . '<Override PartName="/xl/drawings/drawing1.xml" ContentType="application/vnd.openxmlformats-officedocument.drawing+xml"/>'
            . '<Override PartName="/xl/drawings/drawing2.xml" ContentType="application/vnd.openxmlformats-officedocument.drawing+xml"/>'
            . '<Override PartName="/xl/charts/chart1.xml" ContentType="application/vnd.openxmlformats-officedocument.drawingml.chart+xml"/>'
            . '<Override PartName="/xl/charts/chart2.xml" ContentType="application/vnd.openxmlformats-officedocument.drawingml.chart+xml"/>'
            . '<Override PartName="/xl/charts/chart3.xml" ContentType="application/vnd.openxmlformats-officedocument.drawingml.chart+xml"/>'
            . '</Types>';
    }

    private function buildRootRelsXml(): string
    {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>' . "\n"
            . '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
            . '<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="xl/workbook.xml"/>'
            . '</Relationships>';
    }

    private function buildWorkbookXml(): string
    {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>' . "\n"
            . '<workbook xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships">'
            . '<sheets>'
            . '<sheet name="Ringkasan Eksekutif" sheetId="1" r:id="rId1"/>'
            . '<sheet name="Rincian Transaksi" sheetId="2" r:id="rId2"/>'
            . '<sheet name="Performa Menu" sheetId="3" r:id="rId3"/>'
            . '</sheets>'
            . '</workbook>';
    }

    private function buildWorkbookRelsXml(): string
    {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>' . "\n"
            . '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
            . '<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet1.xml"/>'
            . '<Relationship Id="rId2" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet2.xml"/>'
            . '<Relationship Id="rId3" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet3.xml"/>'
            . '<Relationship Id="rId4" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/styles" Target="styles.xml"/>'
            . '<Relationship Id="rId5" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/sharedStrings" Target="sharedStrings.xml"/>'
            . '</Relationships>';
    }

    private function buildSheetRelsXml(string $drawingTarget): string
    {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>' . "\n"
            . '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
            . '<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/drawing" Target="' . $this->esc($drawingTarget) . '"/>'
            . '</Relationships>';
    }

    private function buildDrawingRelsXml(array $targets): string
    {
        $xml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>' . "\n";
        $xml .= '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">';
        foreach ($targets as $rId => $target) {
            $xml .= '<Relationship Id="' . $rId . '" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/chart" Target="' . $this->esc($target) . '"/>';
        }
        $xml .= '</Relationships>';
        return $xml;
    }
}