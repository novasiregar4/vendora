<?php

use App\Services\CurrencyService;
use App\Services\SettingService;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Cache;

beforeEach(function () {
    config()->set('cache.default', 'array');
    Cache::flush();
});

it('uses the Indonesia-first localization defaults', function () {
    expect(config('localization.country.name'))->toBe('Indonesia')
        ->and(config('localization.country.code'))->toBe('ID')
        ->and(config('localization.language'))->toBe('Bahasa Indonesia')
        ->and(config('localization.locale'))->toBe('id')
        ->and(config('localization.timezone'))->toBe('Asia/Jakarta')
        ->and(config('localization.currency.code'))->toBe('IDR')
        ->and(config('localization.currency.symbol'))->toBe('Rp')
        ->and(config('localization.phone.prefix'))->toBe('+62')
        ->and(config('localization.formats.date'))->toBe('d/m/Y')
        ->and(config('localization.formats.time'))->toBe('H:i')
        ->and(config('app.locale'))->toBe('id')
        ->and(config('app.timezone'))->toBe('Asia/Jakarta');
});

it('formats rupiah and decimal amounts with Indonesian separators', function () {
    $settings = Mockery::mock(SettingService::class);
    $settings->shouldReceive('getSettingByVariable')
        ->andReturn(new JsonResource((object) ['value' => []]));

    $currency = new CurrencyService($settings);

    expect($currency->format(25000))->toBe('Rp 25.000')
        ->and($currency->format(1500000))->toBe('Rp 1.500.000')
        ->and($currency->format(1234.56, 2))->toBe('Rp 1.234,56');
});

it('exposes the centralized formatter to presentation code', function () {
    $settings = Mockery::mock(SettingService::class);
    $settings->shouldReceive('getSettingByVariable')
        ->andReturn(new JsonResource((object) ['value' => []]));
    app()->instance(CurrencyService::class, new CurrencyService($settings));

    expect(formatCurrency('25000'))->toBe('Rp 25.000')
        ->and(formatCurrency('1234.56', 2))->toBe('Rp 1.234,56');
});

it('preserves persisted currency settings while using centralized formatting', function () {
    $settings = Mockery::mock(SettingService::class);
    $settings->shouldReceive('getSettingByVariable')
        ->andReturn(new JsonResource((object) [
            'value' => [
                'currency' => 'EUR',
                'currencySymbol' => '€',
            ],
        ]));

    $currency = new CurrencyService($settings);

    expect($currency->getCode())->toBe('EUR')
        ->and($currency->format(1234.56, 2))->toBe('€ 1.234,56');
});
