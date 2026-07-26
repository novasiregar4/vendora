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

class MidtransPaymentService
{
    protected string $serverKey;
    protected string $merchantId;
    protected bool $isProduction;

    public function __construct()
    {
        $this->serverKey = (string) \config('services.midtrans.server_key', '');
        $this->merchantId = (string) \config('services.midtrans.merchant_id', '');
        $this->isProduction = (bool) \config('services.midtrans.is_production', false);
    }

    /**
     * Verifikasi Signature Webhook Midtrans (SHA512)
     * Formula: SHA512(order_id + status_code + gross_amount + ServerKey)
     */
    public function verifyWebhook(array $payload): bool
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
            Log::critical('Midtrans Webhook: Server key is not configured.');
            return false;
        }

        // Format Signature: SHA512(order_id + status_code + gross_amount + serverKey)
        $rawSignatureString = $orderId . $statusCode . $grossAmount . $this->serverKey;
        $calculatedSignature = hash('sha512', $rawSignatureString);

        if (!hash_equals($calculatedSignature, (string) $incomingSignature)) {
            Log::error('Midtrans Webhook: Invalid HMAC Signature detected! Potential tampering attempt.', [
                'order_id' => $orderId,
            ]);
            return false;
        }

        return true;
    }

    /**
     * Memproses notifikasi webhook setelah verifikasi signature valid
     */
    public function processWebhook(array $payload): bool
    {
        if (!$this->verifyWebhook($payload)) {
            throw new InvalidArgumentException('Signature status Midtrans webhook tidak valid.');
        }

        $transactionStatus = (string) ($payload['transaction_status'] ?? '');
        $fraudStatus = (string) ($payload['fraud_status'] ?? '');
        $orderId = (string) ($payload['order_id'] ?? '');
        $transactionId = (string) ($payload['transaction_id'] ?? '');
        $incomingCurrency = strtoupper((string) ($payload['currency'] ?? 'IDR'));
        $incomingMerchantId = (string) ($payload['merchant_id'] ?? '');
        $grossAmount = (float) ($payload['gross_amount'] ?? 0.0);

        Log::info('Processing Midtrans Webhook Notification', [
            'order_id' => $orderId,
            'transaction_id' => $transactionId,
            'status' => $transactionStatus,
            'fraud' => $fraudStatus,
            'payment_gateway' => 'midtrans',
        ]);

        // Merchant ID validation if configured
        if (!empty($this->merchantId) && !empty($incomingMerchantId) && !hash_equals($this->merchantId, $incomingMerchantId)) {
            Log::error('Midtrans Webhook Service: Merchant ID mismatch!', [
                'order_id' => $orderId,
            ]);
            return false;
        }

        // Currency validation
        if ($incomingCurrency !== 'IDR') {
            Log::error('Midtrans Webhook Service: Mismatched currency.', [
                'order_id' => $orderId,
                'currency' => $incomingCurrency,
            ]);
            return false;
        }

        return DB::transaction(function () use ($orderId, $transactionId, $transactionStatus, $fraudStatus, $grossAmount, $payload) {
            $order = Order::where('id', $orderId)->lockForUpdate()->first();
            if (!$order) {
                Log::error("Midtrans Webhook: Order #{$orderId} not found.");
                return false;
            }

            // Amount validation
            $orderTotal = (float) $order->total_payable;
            if (abs($grossAmount - $orderTotal) > 0.01) {
                Log::error("Midtrans Webhook: Mismatched payment amount for Order #{$orderId}.", [
                    'order_id' => $orderId,
                    'gross_amount' => $grossAmount,
                    'order_total' => $orderTotal,
                ]);
                return false;
            }

            $paymentStatus = match ($transactionStatus) {
                'capture' => ($fraudStatus === 'accept') ? PaymentStatusEnum::COMPLETED() : PaymentStatusEnum::PENDING(),
                'settlement' => PaymentStatusEnum::COMPLETED(),
                'cancel', 'deny', 'expire' => PaymentStatusEnum::FAILED(),
                'pending' => PaymentStatusEnum::PENDING(),
                default => PaymentStatusEnum::PENDING(),
            };

            // Idempotency check
            $existingTx = OrderPaymentTransaction::where('transaction_id', $transactionId)->first();
            if ($existingTx && (string) $existingTx->payment_status === (string) PaymentStatusEnum::COMPLETED()) {
                Log::info("Midtrans Webhook: Duplicate callback ignored for COMPLETED transaction {$transactionId}.");
                return true;
            }

            // Prevent invalid status transition
            if ((string) $order->payment_status === (string) PaymentStatusEnum::COMPLETED() && $paymentStatus !== PaymentStatusEnum::COMPLETED()) {
                Log::warning("Midtrans Webhook: Ignored status transition from COMPLETED to {$paymentStatus} for Order #{$orderId}.");
                return true;
            }

            OrderPaymentTransaction::updateOrCreate(
                ['transaction_id' => $transactionId],
                [
                    'order_id' => $order->id,
                    'user_id' => $order->user_id,
                    'amount' => $grossAmount,
                    'currency' => 'IDR',
                    'payment_method' => 'midtrans',
                    'payment_status' => $paymentStatus,
                    'message' => 'Status Webhook Midtrans: ' . $transactionStatus,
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
