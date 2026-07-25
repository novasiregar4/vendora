<?php

declare(strict_types=1);

namespace App\Services\Payments\Adapters;

use App\Enums\PaymentStatusEnum;
use App\Interfaces\PaymentGatewayInterface;
use App\Models\Order;
use App\Models\OrderPaymentTransaction;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use InvalidArgumentException;

final readonly class MidtransAdapter implements PaymentGatewayInterface
{
    private string $serverKey;
    private bool $isProduction;
    private string $snapBaseUrl;

    public function __construct()
    {
        $this->serverKey = config('services.midtrans.server_key', '');
        $this->isProduction = (bool) config('services.midtrans.is_production', false);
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
                'finish' => $params['finish_url'] ?? config('app.url') . '/payment/finish',
            ],
        ];

        $response = Http::withBasicAuth($this->serverKey, '')
            ->acceptJson()
            ->post($this->snapBaseUrl, $payload);

        if ($response->failed()) {
            Log::error('Midtrans Snap Transaction Creation Failed', [
                'order_id' => $orderId,
                'status' => $response->status(),
                'body' => $response->body(),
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

        if (!hash_equals($calculatedSignature, $incomingSignature)) {
            Log::error('Midtrans Webhook: Signature verification failed! Potential tampering.', [
                'order_id' => $orderId,
                'incoming' => $incomingSignature,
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

        $transactionStatus = $payload['transaction_status'] ?? '';
        $fraudStatus = $payload['fraud_status'] ?? '';
        $orderId = $payload['order_id'] ?? '';
        $transactionId = $payload['transaction_id'] ?? '';

        Log::info('Processing Midtrans Webhook Adapter', [
            'order_id' => $orderId,
            'status' => $transactionStatus,
            'fraud' => $fraudStatus,
        ]);

        $order = Order::find($orderId);
        if (!$order) {
            Log::error("Midtrans Adapter: Order #{$orderId} not found.");
            return false;
        }

        $paymentStatus = match ($transactionStatus) {
            'capture' => ($fraudStatus === 'accept') ? PaymentStatusEnum::COMPLETED() : PaymentStatusEnum::PENDING(),
            'settlement' => PaymentStatusEnum::COMPLETED(),
            'cancel', 'deny', 'expire' => PaymentStatusEnum::FAILED(),
            'pending' => PaymentStatusEnum::PENDING(),
            default => PaymentStatusEnum::PENDING(),
        };

        OrderPaymentTransaction::updateOrCreate(
            ['transaction_id' => $transactionId],
            [
                'order_id' => $order->id,
                'user_id' => $order->user_id,
                'amount' => $payload['gross_amount'] ?? $order->total_payable,
                'currency' => 'IDR',
                'payment_method' => 'midtrans',
                'payment_status' => $paymentStatus,
                'message' => 'Status Webhook Midtrans: ' . $transactionStatus,
                'payment_details' => json_encode($payload),
            ]
        );

        if ($paymentStatus === PaymentStatusEnum::COMPLETED()) {
            Order::capturePayment($order->id);
        }

        return true;
    }

    /**
     * {@inheritdoc}
     */
    public function refundTransaction(string $transactionId, float|int $amount, ?string $reason = null): array
    {
        $refundUrl = ($this->isProduction
            ? 'https://api.midtrans.com/v2/'
            : 'https://api.sandbox.midtrans.com/v2/') . $transactionId . '/refund';

        $response = Http::withBasicAuth($this->serverKey, '')
            ->acceptJson()
            ->post($refundUrl, [
                'refund_key' => 'refund_' . time() . '_' . $transactionId,
                'amount' => (int) $amount,
                'reason' => $reason ?? 'Order cancellation refund',
            ]);

        if ($response->failed()) {
            Log::error('Midtrans Refund Failed', [
                'transaction_id' => $transactionId,
                'body' => $response->body(),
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
