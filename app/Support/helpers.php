<?php

if (! function_exists('rupiah')) {
    /** Format angka ke Rupiah, mis. 2000 -> "Rp2.000". */
    function rupiah($nilai): string
    {
        return 'Rp'.number_format((float) $nilai, 0, ',', '.');
    }
}

if (! function_exists('tgl')) {
    /** Format tanggal ke dd-mm-yyyy. */
    function tgl($tanggal): string
    {
        if (! $tanggal) {
            return '-';
        }

        return \Carbon\Carbon::parse($tanggal)->format('d-m-Y');
    }
}
