<?php

declare(strict_types=1);

namespace App\Traits;

use App\Helpers\CurrencyHelper;

trait HandlesCurrency
{
    /**
     * Format given attribute or raw amount into IDR string.
     */
    public function formatCurrency(float|int|string|null $amount, bool $withSymbol = true): string
    {
        return CurrencyHelper::format($amount, $withSymbol);
    }

    /**
     * Parse formatted currency string into integer amount.
     */
    public function parseCurrency(?string $formattedAmount): int
    {
        return CurrencyHelper::parse($formattedAmount);
    }
}
