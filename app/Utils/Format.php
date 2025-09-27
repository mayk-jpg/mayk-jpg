<?php
declare(strict_types=1);

namespace App\Utils;

class Format
{
    public static function currencyBRL(float $value): string
    {
        return 'R$ ' . number_format($value, 2, ',', '.');
    }

    public static function parseCurrencyBRL(string $value): float
    {
        $clean = str_replace(['R$', ' ', '.'], '', $value);
        $clean = str_replace(',', '.', $clean);
        return is_numeric($clean) ? (float)$clean : 0.0;
    }

    public static function dateBR(?string $date): string
    {
        if (!$date) return '';
        $ts = strtotime($date);
        return $ts ? date('d/m/Y', $ts) : '';
    }

    public static function parseDateBR(string $date): ?string
    {
        // dd/mm/yyyy -> yyyy-mm-dd
        if (!preg_match('#^(\d{2})/(\d{2})/(\d{4})$#', $date, $m)) {
            return null;
        }
        return sprintf('%s-%s-%s', $m[3], $m[2], $m[1]);
    }
}

