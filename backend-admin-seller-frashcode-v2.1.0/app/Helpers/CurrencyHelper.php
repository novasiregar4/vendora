<?php

declare(strict_types=1);

namespace App\Helpers;

/**
 * CurrencyHelper
 *
 * Dedicated helper class for formatting, parsing, and converting IDR (Indonesian Rupiah).
 */
final readonly class CurrencyHelper
{
    /**
     * Standard currency symbol prefix for IDR.
     */
    public const SYMBOL = 'Rp ';

    /**
     * ISO 4217 Currency Code.
     */
    public const CODE = 'IDR';

    /**
     * Format numerical amount to Indonesian Rupiah (IDR) currency string.
     *
     * Example: 150000 -> "Rp 150.000" or "150.000"
     *
     * @param float|int|string|null $amount
     * @param bool $withSymbol
     * @return string
     */
    public static function format(float|int|string|null $amount, bool $withSymbol = true): string
    {
        if ($amount === null || $amount === '') {
            return $withSymbol ? self::SYMBOL . '0' : '0';
        }

        $numeric = (float) $amount;
        $formatted = number_format($numeric, 0, ',', '.');

        return $withSymbol ? self::SYMBOL . $formatted : $formatted;
    }

    /**
     * Parse formatted currency string back to integer value.
     * Example: "Rp 150.000" -> 150000
     *
     * @param string|null $formattedAmount
     * @return int
     */
    public static function parse(?string $formattedAmount): int
    {
        if (empty($formattedAmount)) {
            return 0;
        }

        $clean = preg_replace('/[^\d-]/', '', $formattedAmount);

        return (int) ($clean ?? 0);
    }

    /**
     * Convert currency amount to integer subunits (sen/cents if applicable).
     * Note: IDR transactions do not use fractional subunits in standard gateway integrations.
     *
     * @param float|int $amount
     * @return int
     */
    public static function toSubunits(float|int $amount): int
    {
        return (int) round($amount);
    }

    /**
     * Convert integer subunits back to standard amount representation.
     *
     * @param int $subunits
     * @return int
     */
    public static function fromSubunits(int $subunits): int
    {
        return $subunits;
    }
}

if (!function_exists('format_idr')) {
    /**
     * Backward-compatible global helper function for formatting IDR.
     *
     * @param float|int|string|null $amount
     * @param bool $withSymbol
     * @return string
     */
    function format_idr($amount, bool $withSymbol = true): string
    {
        return CurrencyHelper::format($amount, $withSymbol);
    }
}
