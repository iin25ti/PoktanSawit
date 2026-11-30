<?php

if (! function_exists('angka')) {
    /** Format angka gaya Indonesia: 1.234,56 */
    function angka($nilai, int $desimal = 0): string
    {
        return number_format((float) $nilai, $desimal, ',', '.');
    }
}

if (! function_exists('tanggal')) {
    /** Format tanggal Indonesia, contoh: 05 Nov 2026 */
    function tanggal($tanggal, string $format = 'd M Y'): string
    {
        return $tanggal ? \Carbon\Carbon::parse($tanggal)->translatedFormat($format) : '-';
    }
}
