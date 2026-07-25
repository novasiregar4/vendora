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

final readonly class XenditAdapter implements PaymentGatewayInterface
{
    private string $secretKey;
    private string $webhookToken;

    public function __construct()
    {
        $this->secretKey = config('services.xendit.secret_key', '');
        $this->webhookToken = config('services.xendit.webhook_token', '');
    }

    /**
     * {@inheritdoc}
     */
    public function createTransaction(array $params): array
    {
        if (empty($this->secretKey)) {
            throw new InvalidArgumentException('Xendit Secret Key is not configured.');
        }

        $orderId = (string) ($params['order_id'] ?? $params['id'] ?? '');
        $amount = (int) ($params['gross_amount'] ?? $params['total_payable'] ?? 0);

        $payload = [
            'external_id' => $orderId,
            'amount' => $amount,
            'payer_email' => $params['customer_email'] ?? 'customer@example.com',
            'description' => 'Pembayaran Pesanan #' . $orderId,
            'currency' => 'IDR',
            'success_redirect_url' => $params['finish_url'] ?? config('app.url') . '/payment/success',
            'failure_redirect_url' => $params['failure_url'] ?? config('app.url') . '/payment/failed',
        ];

        $response = Http::withBasicAuth($this->secretKey, '')
            ->acceptJson()
            ->post('https://api.xendit.co/v2/invoices', $payload);

        if ($response->failed()) {
            Log::error('Xendit Invoice Creation Failed', [
                'order_id' => $orderId,
                'status' => $response->status(),
                'body' => $response->body(),
            ]);

            return [
                'success' => false,
                'message' => 'Gagal membuat invoice Xendit: ' . $response->json('message', 'HTTP Error'),
                'invoice_url' => null,
            ];
        }

        $data = $response->json();

        return [
            'success' => true,
            'message' => 'Invoice Xendit berhasil dibuat.',
            'invoice_url' => $data['invoice_url'] ?? null,
            'raw' => $data,
        ];
    }

    /**
     * {@inheritdoc}
     *
     * Xendit header verification using X-Callback-Token.
     */
    public function verifyWebhook(array $payload, array $headers = []): bool
    {
        $incomingToken = $headers['x-callback-token'][0] ?? $headers['x-callback-token'] ?? null;

        if (!$incomingToken) {
            Log::warning('Xendit Webhook Adapter: Missing X-Callback-Token header');
            return false;
        }

        if (empty($this->webhookToken)) {
            Log::critical('Xendit Webhook Adapter: Secret Webhook Token is not configured.');
            return false;
        }

        if (!hash_equals($this->webhookToken, (string) $incomingToken)) {
            Log::error('Xendit Webhook Adapter: Invalid token verification failure.', [
                'provided' => $incomingToken,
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
            throw new InvalidArgumentException('Token validation failed for Xendit webhook.');
        }

        $externalId = $payload['external_id'] ?? null;
        $status = strtoupper($payload['status'] ?? '');
        $transactionId = $payload['id'] ?? $externalId;

        Log::info('Processing Xendit Webhook Adapter', [
            'external_id' => $externalId,
            'status' => $status,
        ]);

        $order = Order::find($externalId);
        if (!$order) {
            Log::error("Xendit Adapter: Order #{$externalId} not found.");
            return false;
        }

        $paymentStatus = match ($status) {
            'PAID', 'SETTLED' => PaymentStatusEnum::COMPLETED(),
            'EXPIRED' => PaymentStatusEnum::FAILED(),
            'PENDING' => PaymentStatusEnum::PENDING(),
            default => PaymentStatusEnum::PENDING(),
        };

        OrderPaymentTransaction::updateOrCreate(
            ['transaction_id' => $transactionId],
            [
                'order_id' => $order->id,
                'user_id' => $order->user_id,
                'amount' => $payload['amount'] ?? $order->total_payable,
                'currency' => $payload['currency'] ?? 'IDR',
                'payment_method' => 'xendit',
                'payment_status' => $paymentStatus,
                'message' => 'Status Webhook Xendit: ' . $status,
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
        $response = Http::withBasicAuth($this->secretKey, '')
            ->acceptJson()
            ->post('https://api.xendit.co/refunds', [
                'invoice_id' => $transactionId,
                'amount' => (int) $amount,
                'reason' => $reason ?? 'CANCELLATION',
            ]);

        if ($response->failed()) {
            Log::error('Xendit Refund Failed', [
                'transaction_id' => $transactionId,
                'body' => $response->body(),
            ]);

            return [
                'success' => false,
                'message' => 'Gagal memproses refund Xendit: ' . $response->json('message', 'HTTP Error'),
            ];
        }

        return [
            'success' => true,
            'message' => 'Refund Xendit berhasil diproses.',
            'data' => $response->json(),
        ];
    }
}
