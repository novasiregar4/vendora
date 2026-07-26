<?php

declare(strict_types=1);

namespace App\Services\Payments;

use App\Enums\PaymentStatusEnum;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\OrderPaymentTransaction;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use InvalidArgumentException;

class XenditPaymentService
{
    protected string $webhookToken;

    public function __construct()
    {
        $this->webhookToken = (string) \config('services.xendit.webhook_token', '');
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
        if (!hash_equals($this->webhookToken, (string) $incomingToken)) {
            Log::error('Xendit Webhook: Invalid Webhook Token detected! Unauthorized access attempt.');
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

        $externalId = (string) ($payload['external_id'] ?? '');
        $status = strtoupper((string) ($payload['status'] ?? ''));
        $transactionId = (string) ($payload['id'] ?? $externalId);
        $incomingAmount = (float) ($payload['amount'] ?? 0.0);
        $incomingCurrency = strtoupper((string) ($payload['currency'] ?? 'IDR'));

        Log::info('Processing Xendit Webhook Notification', [
            'external_id' => $externalId,
            'transaction_id' => $transactionId,
            'status' => $status,
            'payment_gateway' => 'xendit',
        ]);

        if ($incomingCurrency !== 'IDR') {
            Log::error('Xendit Webhook Service: Mismatched currency.', [
                'external_id' => $externalId,
                'currency' => $incomingCurrency,
            ]);
            return false;
        }

        return DB::transaction(function () use ($externalId, $transactionId, $status, $incomingAmount, $incomingCurrency, $payload) {
            $order = Order::where('id', $externalId)->lockForUpdate()->first();
            if (!$order) {
                Log::error("Xendit Webhook: Order #{$externalId} not found.");
                return false;
            }

            // Amount validation
            $orderTotal = (float) $order->total_payable;
            if (abs($incomingAmount - $orderTotal) > 0.01) {
                Log::error("Xendit Webhook: Mismatched payment amount for Order #{$externalId}.", [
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
                Log::info("Xendit Webhook: Duplicate callback ignored for COMPLETED transaction {$transactionId}.");
                return true;
            }

            // Prevent invalid status transition
            if ((string) $order->payment_status === (string) PaymentStatusEnum::COMPLETED() && $paymentStatus !== PaymentStatusEnum::COMPLETED()) {
                Log::warning("Xendit Webhook: Ignored status transition from COMPLETED to {$paymentStatus} for Order #{$externalId}.");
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
}
