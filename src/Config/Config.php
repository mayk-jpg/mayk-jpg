<?php

declare(strict_types=1);

namespace App\Config;

use Dotenv\Dotenv;

class Config
{
    private static bool $initialized = false;

    public static function init(string $basePath): void
    {
        if (self::$initialized) {
            return;
        }

        if (file_exists($basePath . '/.env')) {
            $dotenv = Dotenv::createImmutable($basePath);
            $dotenv->safeLoad();
        }

        date_default_timezone_set($_ENV['TIMEZONE'] ?? 'America/Sao_Paulo');
        setlocale(LC_ALL, ($_ENV['LOCALE'] ?? 'pt_BR') . '.UTF-8');

        self::$initialized = true;
    }

    public static function env(string $key, ?string $default = null): ?string
    {
        $value = $_ENV[$key] ?? getenv($key) ?: $default;
        return $value === '' ? $default : $value;
    }
}