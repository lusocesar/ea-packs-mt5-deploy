<?php

namespace App\Helpers;

class CountryHelper
{
    private static array $localeMap = [
        'pt' => 'pt',
        'pt-BR' => 'pt_BR',
        'en' => 'en',
        'es' => 'es',
        'ar' => 'ar',
        'ru' => 'ru',
        'zh' => 'zh',
        'zh-HK' => 'zh_HK',
        'ja' => 'ja',
        'tr' => 'tr',
    ];

    public static function getCountries(?string $locale = null): array
    {
        $locale = $locale ?? app()->getLocale();
        $packageLocale = self::$localeMap[$locale] ?? 'en';

        $path = base_path("vendor/umpirsky/country-list/data/{$packageLocale}/country.php");

        if (!file_exists($path)) {
            $path = base_path("vendor/umpirsky/country-list/data/en/country.php");
        }

        return require $path;
    }
}
