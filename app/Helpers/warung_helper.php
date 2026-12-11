<?php

if (! function_exists('e')) {
    function e($s): string
    {
        return esc((string) $s, 'html');
    }
}

if (! function_exists('rp')) {
    function rp($n): string
    {
        return 'Rp ' . number_format((int) $n, 0, ',', '.');
    }
}

if (! function_exists('stokBadge')) {
    function stokBadge($s, ?int $tersedia = null): string
    {
        $s = (int) $s;
        if ($tersedia !== null && ! $tersedia) {
            return '<span class="badge red">● Stok habis</span>';
        }
        if ($s <= 0) {
            return '<span class="badge red">● Stok habis</span>';
        }
        if ($s <= 20) {
            return '<span class="badge yellow">● Stok ' . $s . '</span>';
        }
        return '<span class="badge green">● Stok ' . $s . '</span>';
    }
}

if (! function_exists('qris_dinamis')) {
    /**
     * Mengubah string QRIS statis menjadi QRIS dinamis sesuai nominal pesanan
     * menggunakan standar EMVCo (Tag 54 + CRC16-CCITT Tag 63) tanpa payment gateway.
     */
    function qris_dinamis(int $nominal): string
    {
        $qrisStatis = '00020101021126610014COM.GO-JEK.WWW01189360091435159015980210G5159015980303UMI51440014ID.CO.QRIS.WWW0215ID10266534891650303UMI5204899953033605802ID5922MUHAMMAD KHAIRIL PADLY6012PADANG LAWAS61052276362070703A016304E721';

        if ($nominal <= 0) {
            return $qrisStatis;
        }

        // Hapus 4 karakter CRC16 lama di akhir.
        $base = substr($qrisStatis, 0, -4);

        // Ubah Point of Initiation Method dari statis (010211) ke dinamis (010212).
        if (str_starts_with($base, '000201010211')) {
            $base = '000201010212' . substr($base, 12);
        }

        // Sisipkan Tag 54 (Transaction Amount) tepat sebelum Tag 58 (Country Code ID).
        $amtStr  = (string) $nominal;
        $tag54   = '54' . str_pad((string) strlen($amtStr), 2, '0', STR_PAD_LEFT) . $amtStr;
        $payload = str_replace('5802ID', $tag54 . '5802ID', $base);

        // Hitung ulang CRC16-CCITT (polinomial 0x1021, initial 0xFFFF).
        $crc = 0xFFFF;
        $len = strlen($payload);
        for ($i = 0; $i < $len; $i++) {
            $crc ^= ord($payload[$i]) << 8;
            for ($b = 0; $b < 8; $b++) {
                $crc = ($crc & 0x8000) ? (($crc << 1) ^ 0x1021) & 0xFFFF : ($crc << 1) & 0xFFFF;
            }
        }

        return $payload . strtoupper(str_pad(dechex($crc), 4, '0', STR_PAD_LEFT));
    }
}