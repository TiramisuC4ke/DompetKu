<?php

use Carbon\CarbonImmutable;

if (! function_exists('rupiah')) {
    /** 15000 menjadi "Rp15.000", -15000 menjadi "−Rp15.000". */
    function rupiah(int|float|null $amount): string
    {
        $amount = (int) $amount;

        return ($amount < 0 ? '−' : '').'Rp'.number_format(abs($amount), 0, ',', '.');
    }
}

if (! function_exists('parse_rupiah')) {
    /** Terima "15.000", "Rp 15.000", atau 15000. Selain itu dikembalikan apa adanya agar ditolak validasi. */
    function parse_rupiah(mixed $value): mixed
    {
        if (! is_string($value)) {
            return $value;
        }

        $value = preg_replace('/^Rp\s*/i', '', trim($value));

        return preg_match('/^(\d+|\d{1,3}(\.\d{3})+)$/', $value) ? (int) str_replace('.', '', $value) : $value;
    }
}

if (! function_exists('month_from')) {
    /** Baca "YYYY-MM" dari URL. Nilai yang salah atau melewati $max kembali ke bulan ini. */
    function month_from(mixed $value, ?CarbonImmutable $max = null): CarbonImmutable
    {
        $current = CarbonImmutable::now()->startOfMonth();

        if (! is_string($value) || ! preg_match('/^20\d{2}-(0[1-9]|1[0-2])$/', $value)) {
            return $current;
        }

        $month = CarbonImmutable::createFromFormat('!Y-m', $value, config('app.timezone'));

        return $month->gt($max ?? $current) ? $current : $month;
    }
}
