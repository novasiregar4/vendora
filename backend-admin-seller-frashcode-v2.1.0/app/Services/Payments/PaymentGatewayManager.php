<?php

declare(strict_types=1);

namespace App\Services\Payments;

use App\Interfaces\PaymentGatewayInterface;
use App\Services\Payments\Adapters\MidtransAdapter;
use App\Services\Payments\Adapters\XenditAdapter;
use InvalidArgumentException;

/**
 * PaymentGatewayManager
 *
 * Factory/Resolver class for dynamically creating and resolving active payment gateway drivers.
 */
final class PaymentGatewayManager
{
    /**
     * Resolve payment gateway instance based on driver name or environment default.
     *
     * @param string|null $driver Driver name ('midtrans', 'xendit', etc.)
     * @return PaymentGatewayInterface
     */
    public static function resolve(?string $driver = null): PaymentGatewayInterface
    {
        $driverName = strtolower($driver ?? (string) env('PAYMENT_DEFAULT_DRIVER', config('services.payment.default_driver', 'midtrans')));

        return match ($driverName) {
            'midtrans' => app(MidtransAdapter::class),
            'xendit' => app(XenditAdapter::class),
            default => throw new InvalidArgumentException("Unsupported payment gateway driver: {$driverName}"),
        };
    }
}
