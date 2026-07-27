<?php

declare(strict_types=1);

namespace App\Services\Payments\Adapters;

use App\Enums\Order\OrderItemStatusEnum;
use App\Enums\Payment\PaymentTypeEnum;
use App\Enums\PaymentStatusEnum;
use App\Enums\SettingTypeEnum;
use App\Events\Order\OrderStatusUpdated;
use App\Interfaces\PaymentGatewayInterface;
use App\Models\Order;
use App\Models\OrderPaymentTransaction;
use App\Services\SettingService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use InvalidArgumentException;

final readonly class MidtransAdapter implements PaymentGatewayInterface
{
    private string $serverKey;
    private string $merchantId;
    private bool $isProduction;
    private string $snapBaseUrl;

    public function __construct()
    {
        $settings = app(SettingService::class)->getSettingValues(SettingTypeEnum::PAYMENT());
        $configuredServerKey = trim((string) ($settings['midtransServerKey'] ?? ''));
        $configuredMerchantId = trim((string) ($settings['midtransMerchantId'] ?? ''));
        $hasAdminConfiguration = $configuredServerKey !== '' || $configuredMerchantId !== '';
        $this->serverKey = $configuredServerKey !== ''
            ? $configuredServerKey
            : (string) \config('services.midtrans.server_key', '');
        $this->merchantId = $configuredMerchantId !== ''
            ? $configuredMerchantId
            : (string) \config('services.midtrans.merchant_id', '');
        $mode = (string) ($settings['midtransPaymentMode'] ?? 'test');
        $this->isProduction = $hasAdminConfiguration
            ? $mode === 'live'
            : filter_var(\config('services.midtrans.is_production', false), FILTER_VALIDATE_BOOLEAN);
        $this->snapBaseUrl = $this->isProduction
            ? 'https://app.midtrans.com/snap/v1/transactions'
            : 'https://app.sandbox.midtrans.com/snap/v1/transactions';
    }

    /**
     * {@inheritdoc}
     */
    public function createTransaction(array $params): array
    {
        if (empty($this->serverKey)) {
            throw new InvalidArgumentException('Midtrans Server Key is not configured.');
        }

        $orderId = (string) ($params['order_id'] ?? $params['id'] ?? '');
        $grossAmount = (int) ($params['gross_amount'] ?? $params['total_payable'] ?? 0);

        $payload = [
            'transaction_details' => [
                'order_id' => $orderId,
                'gross_amount' => $grossAmount,
            ],
            'customer_details' => [
                'first_name' => $params['customer_name'] ?? 'Customer',
                'email' => $params['customer_email'] ?? 'customer@example.com',
                'phone' => $params['customer_phone'] ?? '',
            ],
            'credit_card' => [
                'secure' => true,
            ],
            'callbacks' => [
                'finish' => $params['finish_url'] ?? \config('app.url') . '/payment/finish',
            ],
        ];

        $response = Http::withBasicAuth($this->serverKey, '')
            ->acceptJson()
            ->connectTimeout(5)
            ->timeout(15)
            ->post($this->snapBaseUrl, $payload);

        if ($response->failed()) {
            Log::error('Midtrans Snap Transaction Creation Failed', [
                'order_id' => $orderId,
                'status' => $response->status(),
            ]);

            return [
                'success' => false,
                'message' => 'Gagal membuat transaksi Midtrans: ' . $response->json('message', 'HTTP Error'),
                'token' => null,
                'redirect_url' => null,
            ];
        }

        $data = $response->json();

        return [
            'success' => true,
            'message' => 'Transaksi Midtrans berhasil dibuat.',
            'token' => $data['token'] ?? null,
            'redirect_url' => $data['redirect_url'] ?? null,
            'raw' => $data,
        ];
    }

    /**
     * {@inheritdoc}
     *
     * Midtrans SHA512 Signature verification:
     * Formula: SHA512(order_id + status_code + gross_amount + ServerKey)
     */
    public function verifyWebhook(array $payload, array $headers = []): bool
    {
        $orderId = $payload['order_id'] ?? null;
        $statusCode = $payload['status_code'] ?? null;
        $grossAmount = $payload['gross_amount'] ?? null;
        $incomingSignature = $payload['signature_key'] ?? null;

        if (!$orderId || !$statusCode || !$grossAmount || !$incomingSignature) {
            Log::warning('Midtrans Webhook: Payload missing required verification fields.', [
                'order_id' => $orderId,
            ]);
            return false;
        }

        if (empty($this->serverKey)) {
            Log::critical('Midtrans Webhook: Server Key is not configured.');
            return false;
        }

        $rawSignatureString = $orderId . $statusCode . $grossAmount . $this->serverKey;
        $calculatedSignature = hash('sha512', $rawSignatureString);

        if (!hash_equals($calculatedSignature, (string) $incomingSignature)) {
            Log::error('Midtrans Webhook: Signature verification failed! Potential tampering.', [
                'order_id' => $orderId,
            ]);
            return false;
        }

        return true;
    }

    /**
     * {@inheritdoc}
     */
    public function processWebhook(array $payload, array $headers = []): bool
    {
        if (!$this->verifyWebhook($payload, $headers)) {
            throw new InvalidArgumentException('Signature verification failed for Midtrans webhook.');
        }

        $transactionStatus = (string) ($payload['transaction_status'] ?? '');
        $fraudStatus = (string) ($payload['fraud_status'] ?? '');
        $orderId = (string) ($payload['order_id'] ?? '');
        $transactionId = (string) ($payload['transaction_id'] ?? '');
        $incomingCurrency = strtoupper((string) ($payload['currency'] ?? 'IDR'));
        $incomingMerchantId = (string) ($payload['merchant_id'] ?? '');
        $grossAmount = (float) ($payload['gross_amount'] ?? 0.0);

        if ($orderId === '' || $transactionId === '') {
            Log::error('Midtrans Webhook Adapter: Missing order or transaction identity.');
            return false;
        }

        Log::info('Processing Midtrans Webhook Adapter', [
            'order_id' => $orderId,
            'transaction_id' => $transactionId,
            'status' => $transactionStatus,
            'fraud' => $fraudStatus,
            'payment_gateway' => 'midtrans',
        ]);

        // Merchant ID validation if configured
        if (!empty($this->merchantId) && !empty($incomingMerchantId) && !hash_equals($this->merchantId, $incomingMerchantId)) {
            Log::error('Midtrans Webhook Adapter: Merchant ID mismatch!', [
                'order_id' => $orderId,
            ]);
            return false;
        }

        // Currency validation
        if ($incomingCurrency !== 'IDR') {
            Log::error('Midtrans Webhook Adapter: Mismatched currency.', [
                'order_id' => $orderId,
                'currency' => $incomingCurrency,
            ]);
            return false;
        }

        return DB::transaction(function () use ($orderId, $transactionId, $transactionStatus, $fraudStatus, $grossAmount, $payload) {
            $order = Order::where('id', $orderId)->lockForUpdate()->first();
            if (!$order) {
                Log::error("Midtrans Adapter: Order #{$orderId} not found.");
                return false;
            }

            if ((string) $order->payment_method !== PaymentTypeEnum::MIDTRANS()) {
                Log::error("Midtrans Adapter: Payment method mismatch for Order #{$orderId}.");
                return false;
            }

            // Amount validation: Compare callback amount against order total payable
            $orderTotal = (float) $order->total_payable;
            if (abs($grossAmount - $orderTotal) > 0.01) {
                Log::error("Midtrans Adapter: Mismatched payment amount for Order #{$orderId}.", [
                    'order_id' => $orderId,
                    'gross_amount' => $grossAmount,
                    'order_total' => $orderTotal,
                ]);
                return false;
            }

            $paymentStatus = match ($transactionStatus) {
                'capture' => ($fraudStatus === 'accept') ? PaymentStatusEnum::COMPLETED() : PaymentStatusEnum::PENDING(),
                'settlement' => PaymentStatusEnum::COMPLETED(),
                'cancel', 'deny', 'expire', 'chargeback' => PaymentStatusEnum::FAILED(),
                'refund' => PaymentStatusEnum::REFUNDED(),
                'partial_refund', 'partial_chargeback' => PaymentStatusEnum::PARTIALLY_REFUNDED(),
                'pending' => PaymentStatusEnum::PENDING(),
                default => PaymentStatusEnum::PENDING(),
            };

            // Bind a gateway transaction to exactly one order.
            $existingTx = OrderPaymentTransaction::where('transaction_id', $transactionId)->first();
            if ($existingTx && (int) $existingTx->order_id !== (int) $order->id) {
                Log::error('Midtrans Adapter: Transaction is already owned by another order.', [
                    'order_id' => $order->id,
                    'transaction_id' => $transactionId,
                ]);
                return false;
            }

            // Duplicate completion notifications are safe no-ops. Refund and
            // chargeback notifications must still be allowed to advance state.
            if ($existingTx
                && (string) $existingTx->payment_status === (string) PaymentStatusEnum::COMPLETED()
                && $paymentStatus === PaymentStatusEnum::COMPLETED()) {
                Log::info("Midtrans Adapter: Duplicate callback ignored for COMPLETED transaction {$transactionId}.");
                return true;
            }

            // Prevent a stale payment notification from reversing a completed
            // order; explicit refund/chargeback states remain processable.
            if ((string) $order->payment_status === (string) PaymentStatusEnum::COMPLETED()
                && in_array($paymentStatus, [PaymentStatusEnum::PENDING(), PaymentStatusEnum::FAILED()], true)
                && !in_array($transactionStatus, ['chargeback'], true)) {
                Log::warning("Midtrans Adapter: Ignored status transition from COMPLETED to {$paymentStatus} for Order #{$orderId}.");
                return true;
            }

            OrderPaymentTransaction::updateOrCreate(
                ['transaction_id' => $transactionId],
                [
                    'order_id' => $order->id,
                    'user_id' => $order->user_id,
                    'amount' => $grossAmount,
                    'currency' => 'IDR',
                    'payment_method' => PaymentTypeEnum::MIDTRANS(),
                    'payment_status' => $paymentStatus,
                    'message' => 'Status Webhook Midtrans: ' . $transactionStatus,
                    'payment_details' => json_encode($payload),
                ]
            );

            if ($paymentStatus === PaymentStatusEnum::COMPLETED()) {
                Order::capturePaymentFromOrder($order);

                foreach ($order->items()->get() as $orderItem) {
                    $oldStatus = (string) $orderItem->status;
                    if ($oldStatus === OrderItemStatusEnum::AWAITING_STORE_RESPONSE()) {
                        continue;
                    }
                    $orderItem->update(['status' => OrderItemStatusEnum::AWAITING_STORE_RESPONSE()]);
                    event(new OrderStatusUpdated(
                        orderItem: $orderItem,
                        oldStatus: $oldStatus,
                        newStatus: OrderItemStatusEnum::AWAITING_STORE_RESPONSE(),
                        source: 'system',
                    ));
                }
            } elseif (in_array($paymentStatus, [PaymentStatusEnum::REFUNDED(), PaymentStatusEnum::PARTIALLY_REFUNDED(), PaymentStatusEnum::FAILED()], true)) {
                $order->payment_status = $paymentStatus;
                $order->save();
            }

            return true;
        });
    }

    /**
     * {@inheritdoc}
     */
    public function refundTransaction(string $transactionId, float|int $amount, ?string $reason = null): array
    {
        if (empty($this->serverKey)) {
            throw new InvalidArgumentException('Midtrans Server Key is not configured.');
        }

        $refundUrl = ($this->isProduction
            ? 'https://api.midtrans.com/v2/'
            : 'https://api.sandbox.midtrans.com/v2/') . $transactionId . '/refund';

        $response = Http::withBasicAuth($this->serverKey, '')
            ->acceptJson()
            ->connectTimeout(5)
            ->timeout(15)
            ->post($refundUrl, [
                'refund_key' => 'refund_' . time() . '_' . $transactionId,
                'amount' => (int) $amount,
                'reason' => $reason ?? 'Order cancellation refund',
            ]);

        if ($response->failed()) {
            Log::error('Midtrans Refund Failed', [
                'transaction_id' => $transactionId,
                'status' => $response->status(),
            ]);

            return [
                'success' => false,
                'message' => 'Gagal memproses refund Midtrans: ' . $response->json('status_message', 'HTTP Error'),
            ];
        }

        return [
            'success' => true,
            'message' => 'Refund Midtrans berhasil diproses.',
            'data' => $response->json(),
        ];
    }
}
