<?php

if (! function_exists('rupiah')) {
    /** 15000 -> "Rp15.000" */
    function rupiah(int|float|string|null $value): string
    {
        return 'Rp' . number_format((float) $value, 0, ',', '.');
    }
}

if (! function_exists('tanggal')) {
    /** "2024-08-24 10:05:00" -> "24 Agu 2024, 10.05" */
    function tanggal(?string $datetime): string
    {
        if (! $datetime) {
            return '-';
        }

        $bulan = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
        $t     = strtotime($datetime);

        return date('j', $t) . ' ' . $bulan[(int) date('n', $t) - 1] . ' ' . date('Y, H.i', $t);
    }
}

if (! function_exists('product_image')) {
    function product_image(?string $file): ?string
    {
        return $file ? base_url('uploads/' . rawurlencode($file)) : null;
    }
}
