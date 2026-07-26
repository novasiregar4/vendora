<?php

declare(strict_types=1);

namespace App\Services\Payments\Adapters;

use App\Enums\PaymentStatusEnum;
use App\Interfaces\PaymentGatewayInterface;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\OrderPaymentTransaction;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use InvalidArgumentException;

final readonly class XenditAdapter implements PaymentGatewayInterface
{
    private string $secretKey;
    private string $webhookToken;

    public function __construct()
    {
        $this->secretKey = (string) \config('services.xendit.secret_key', '');
        $this->webhookToken = (string) \config('services.xendit.webhook_token', '');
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
            'success_redirect_url' => $params['finish_url'] ?? \config('app.url') . '/payment/success',
            'failure_redirect_url' => $params['failure_url'] ?? \config('app.url') . '/payment/failed',
        ];

        $response = Http::withBasicAuth($this->secretKey, '')
            ->acceptJson()
            ->post('https://api.xendit.co/v2/invoices', $payload);

        if ($response->failed()) {
            Log::error('Xendit Invoice Creation Failed', [
                'order_id' => $orderId,
                'status' => $response->status(),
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
            Log::error('Xendit Webhook Adapter: Invalid token verification failure.');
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

        $externalId = (string) ($payload['external_id'] ?? '');
        $status = strtoupper((string) ($payload['status'] ?? ''));
        $transactionId = (string) ($payload['id'] ?? $externalId);
        $incomingAmount = (float) ($payload['amount'] ?? 0.0);
        $incomingCurrency = strtoupper((string) ($payload['currency'] ?? 'IDR'));

        Log::info('Processing Xendit Webhook Adapter', [
            'external_id' => $externalId,
            'transaction_id' => $transactionId,
            'status' => $status,
            'payment_gateway' => 'xendit',
        ]);

        if ($incomingCurrency !== 'IDR') {
            Log::error('Xendit Webhook Adapter: Mismatched currency.', [
                'external_id' => $externalId,
                'currency' => $incomingCurrency,
            ]);
            return false;
        }

        return DB::transaction(function () use ($externalId, $transactionId, $status, $incomingAmount, $incomingCurrency, $payload) {
            $order = Order::where('id', $externalId)->lockForUpdate()->first();
            if (!$order) {
                Log::error("Xendit Adapter: Order #{$externalId} not found.");
                return false;
            }

            // Amount validation
            $orderTotal = (float) $order->total_payable;
            if (abs($incomingAmount - $orderTotal) > 0.01) {
                Log::error("Xendit Adapter: Mismatched payment amount for Order #{$externalId}.", [
                    'external_id' => $externalId,
                    'incoming_amount' => $incomingAmount,
                    'order_total' => $orderTotal,
                ]);
                return false;
            }

            $paymentStatus = match ($status) {
                'PAID', 'SETTLED' => PaymentStatusEnum::COMPLETED(),
                'EXPIRED' => PaymentStatusEnum::FAILED(),
                'PENDING' => PaymentStatusEnum::PENDING(),
                default => PaymentStatusEnum::PENDING(),
            };

            // Idempotency check
            $existingTx = OrderPaymentTransaction::where('transaction_id', $transactionId)->first();
            if ($existingTx && (string) $existingTx->payment_status === (string) PaymentStatusEnum::COMPLETED()) {
                Log::info("Xendit Adapter: Duplicate callback ignored for COMPLETED transaction {$transactionId}.");
                return true;
            }

            // Prevent invalid status transition
            if ((string) $order->payment_status === (string) PaymentStatusEnum::COMPLETED() && $paymentStatus !== PaymentStatusEnum::COMPLETED()) {
                Log::warning("Xendit Adapter: Ignored status transition from COMPLETED to {$paymentStatus} for Order #{$externalId}.");
                return true;
            }

            OrderPaymentTransaction::updateOrCreate(
                ['transaction_id' => $transactionId],
                [
                    'order_id' => $order->id,
                    'user_id' => $order->user_id,
                    'amount' => $incomingAmount,
                    'currency' => $incomingCurrency,
                    'payment_method' => 'xendit',
                    'payment_status' => $paymentStatus,
                    'message' => 'Status Webhook Xendit: ' . $status,
                    'payment_details' => json_encode($payload),
                ]
            );

            if ($paymentStatus === PaymentStatusEnum::COMPLETED()) {
                Order::capturePayment($order->id);
                OrderItem::capturePayment($order->id);
            }

            return true;
        });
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
                'status' => $response->status(),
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
