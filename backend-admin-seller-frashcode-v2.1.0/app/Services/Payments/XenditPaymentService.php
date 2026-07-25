<?php

namespace App\Services\Payments;

use App\Enums\PaymentStatusEnum;
use App\Models\Order;
use App\Models\OrderPaymentTransaction;
use Illuminate\Support\Facades\Log;
use InvalidArgumentException;

class XenditPaymentService
{
    protected string $webhookToken;

    public function __construct()
    {
        $this->webhookToken = config('services.xendit.webhook_token', '');
    }

    /**
     * Verifikasi Header X-Callback-Token dari Xendit Webhook
     */
    public function verifyWebhook(array $headers, array $payload): bool
    {
        $incomingToken = $headers['x-callback-token'][0] ?? $headers['x-callback-token'] ?? null;

        if (!$incomingToken) {
            Log::warning('Xendit Webhook: Missing X-Callback-Token header');
            return false;
        }

        if (empty($this->webhookToken)) {
            Log::critical('Xendit Webhook: Secret Webhook Token is not configured in backend.');
            return false;
        }

        // Timing-attack safe comparison
        if (!hash_equals($this->webhookToken, $incomingToken)) {
            Log::error('Xendit Webhook: Invalid Webhook Token detected! Unauthorized access attempt.', [
                'provided_token' => $incomingToken,
            ]);
            return false;
        }

        return true;
    }

    /**
     * Memproses callback webhook invoice/pembayaran Xendit
     */
    public function processWebhook(array $headers, array $payload): bool
    {
        if (!$this->verifyWebhook($headers, $payload)) {
            throw new InvalidArgumentException('Xendit Webhook token validation failed.');
        }

        $externalId = $payload['external_id'] ?? null;
        $status = strtoupper($payload['status'] ?? '');
        $transactionId = $payload['id'] ?? $externalId;

        Log::info('Processing Xendit Webhook Notification', [
            'external_id' => $externalId,
            'status' => $status,
        ]);

        $order = Order::find($externalId);
        if (!$order) {
            Log::error("Xendit Webhook: Order #{$externalId} not found.");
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
}
