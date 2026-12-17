<?php

namespace App\Support;

/**
 * Pembuat barcode Code 39 dalam format SVG (tanpa library tambahan).
 * Code 39 mendukung huruf A-Z, angka 0-9, dan tanda "-", sehingga cocok
 * untuk kode eksemplar seperti EKS-0001 dan bisa dibaca barcode scanner umum.
 */
class Barcode39
{
    // n = garis/spasi sempit, w = lebar. Urutan: bar, spasi, bar, spasi, ... (9 elemen)
    private const POLA = [
        '0' => 'nnnwwnwnn', '1' => 'wnnwnnnnw', '2' => 'nnwwnnnnw', '3' => 'wnwwnnnnn',
        '4' => 'nnnwwnnnw', '5' => 'wnnwwnnnn', '6' => 'nnwwwnnnn', '7' => 'nnnwnnwnw',
        '8' => 'wnnwnnwnn', '9' => 'nnwwnnwnn', 'A' => 'wnnnnwnnw', 'B' => 'nnwnnwnnw',
        'C' => 'wnwnnwnnn', 'D' => 'nnnnwwnnw', 'E' => 'wnnnwwnnn', 'F' => 'nnwnwwnnn',
        'G' => 'nnnnnwwnw', 'H' => 'wnnnnwwnn', 'I' => 'nnwnnwwnn', 'J' => 'nnnnwwwnn',
        'K' => 'wnnnnnnww', 'L' => 'nnwnnnnww', 'M' => 'wnwnnnnwn', 'N' => 'nnnnwnnww',
        'O' => 'wnnnwnnwn', 'P' => 'nnwnwnnwn', 'Q' => 'nnnnnnwww', 'R' => 'wnnnnnwwn',
        'S' => 'nnwnnnwwn', 'T' => 'nnnnwnwwn', 'U' => 'wwnnnnnnw', 'V' => 'nwwnnnnnw',
        'W' => 'wwwnnnnnn', 'X' => 'nwnnwnnnw', 'Y' => 'wwnnwnnnn', 'Z' => 'nwwnwnnnn',
        '-' => 'nwnnnnwnw', '.' => 'wwnnnnwnn', ' ' => 'nwwnnnwnn', '*' => 'nwnnwnwnn',
    ];

    public static function svg(string $teks, int $tinggi = 50, float $sempit = 1.5): string
    {
        $teks = strtoupper($teks);
        $lebar = $sempit * 2.5;
        $karakter = str_split('*'.preg_replace('/[^0-9A-Z\-\. ]/', '', $teks).'*');

        $x = 0.0;
        $rects = '';
        foreach ($karakter as $c) {
            foreach (str_split(self::POLA[$c]) as $i => $p) {
                $w = $p === 'w' ? $lebar : $sempit;
                if ($i % 2 === 0) {
                    $rects .= sprintf('<rect x="%.2f" y="0" width="%.2f" height="%d"/>', $x, $w, $tinggi);
                }
                $x += $w;
            }
            $x += $sempit; // jarak antar karakter
        }

        return sprintf(
            '<svg xmlns="http://www.w3.org/2000/svg" width="%.2f" height="%d" viewBox="0 0 %.2f %d" role="img" aria-label="%s"><g fill="#000">%s</g></svg>',
            $x, $tinggi, $x, $tinggi, e($teks), $rects
        );
    }
}
