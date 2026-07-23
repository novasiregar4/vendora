<?php

/*
|--------------------------------------------------------------------------
| Indonesia-first localization defaults
|--------------------------------------------------------------------------
|
| This file is the single source of default localization values. Deployments
| can override any value through environment variables without changing code.
| Persisted system settings remain authoritative once an administrator saves
| them, preserving the platform's existing multi-country capability.
|
*/

return [
    'country' => [
        'name' => env('APP_COUNTRY', 'Indonesia'),
        'code' => env('APP_COUNTRY_CODE', 'ID'),
    ],

    'language' => env('APP_LANGUAGE', 'Bahasa Indonesia'),
    'locale' => env('APP_LOCALE', 'id'),
    'fallback_locale' => env('APP_FALLBACK_LOCALE', 'en'),
    'faker_locale' => env('APP_FAKER_LOCALE', 'id_ID'),
    'timezone' => env('APP_TIMEZONE', 'Asia/Jakarta'),

    'currency' => [
        'code' => env('APP_CURRENCY', 'IDR'),
        'symbol' => env('APP_CURRENCY_SYMBOL', 'Rp'),
        'decimal_places' => (int) env('APP_CURRENCY_DECIMAL_PLACES', 0),
        'decimal_separator' => env('APP_DECIMAL_SEPARATOR', ','),
        'thousands_separator' => env('APP_THOUSANDS_SEPARATOR', '.'),
    ],

    // `countryCode` is an existing API field that stores digits without `+`.
    'phone' => [
        'prefix' => env('APP_PHONE_PREFIX', '+62'),
        'country_code' => env('APP_PHONE_COUNTRY_CODE', '62'),
    ],

    'formats' => [
        'date' => env('APP_DATE_FORMAT', 'd/m/Y'),
        'time' => env('APP_TIME_FORMAT', 'H:i'),
    ],

    'supported_locales' => [
        'id' => 'labels.languages.indonesian',
        'en' => 'labels.languages.english',
        'es' => 'labels.languages.spanish',
        'fr' => 'labels.languages.french',
        'de' => 'labels.languages.german',
        'zh' => 'labels.languages.chinese',
    ],
];
