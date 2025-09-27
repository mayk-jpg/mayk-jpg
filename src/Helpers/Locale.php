<?php

declare(strict_types=1);

namespace App\Helpers;

use NumberFormatter;
use Carbon\Carbon;

class Locale
{
    public static function money(float $value): string
    {
        $fmt = new NumberFormatter('pt_BR', NumberFormatter::CURRENCY);
        return $fmt->formatCurrency($value, 'BRL');
    }

    public static function parseMoney(string $input): float
    {
        // Convert formats like 1.234,56 -> 1234.56
        $normalized = str_replace(['.', 'R$', ' '], ['', '', ''], $input);
        $normalized = str_replace(',', '.', $normalized);
        return (float) $normalized;
    }

    public static function dateToHuman(string $dateTime): string
    {
        return Carbon::parse($dateTime)->locale('pt_BR')->isoFormat('DD/MM/YYYY HH:mm');
    }

    public static function dateFromHuman(string $date): string
    {
        // DD/MM/YYYY -> YYYY-MM-DD
        [$d, $m, $y] = explode('/', $date);
        return sprintf('%s-%s-%s', $y, $m, $d);
    }
}