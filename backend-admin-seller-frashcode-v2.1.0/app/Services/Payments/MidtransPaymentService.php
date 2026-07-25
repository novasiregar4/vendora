<?php

namespace App\Services\Payments;

use App\Enums\PaymentStatusEnum;
use App\Models\Order;
use App\Models\OrderPaymentTransaction;
use Illuminate\Support\Facades\Log;
use InvalidArgumentException;

class MidtransPaymentService
{
    protected string $serverKey;
    protected bool $isProduction;

    public function __construct()
    {
        $this->serverKey = config('services.midtrans.server_key', '');
        $this->isProduction = config('services.midtrans.is_production', false);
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

        if (!hash_equals($calculatedSignature, $incomingSignature)) {
            Log::error('Midtrans Webhook: Invalid HMAC Signature detected! Potential tampering attempt.', [
                'order_id' => $orderId,
                'incoming_signature' => $incomingSignature,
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

        $transactionStatus = $payload['transaction_status'] ?? '';
        $fraudStatus = $payload['fraud_status'] ?? '';
        $orderId = $payload['order_id'] ?? '';
        $transactionId = $payload['transaction_id'] ?? '';

        Log::info('Processing Midtrans Webhook Notification', [
            'order_id' => $orderId,
            'status' => $transactionStatus,
            'fraud' => $fraudStatus,
        ]);

        $order = Order::find($orderId);
        if (!$order) {
            Log::error("Midtrans Webhook: Order #{$orderId} not found.");
            return false;
        }

        $paymentStatus = PaymentStatusEnum::PENDING();

        if ($transactionStatus === 'capture') {
            if ($fraudStatus === 'challenge') {
                $paymentStatus = PaymentStatusEnum::PENDING();
            } else if ($fraudStatus === 'accept') {
                $paymentStatus = PaymentStatusEnum::COMPLETED();
            }
        } else if ($transactionStatus === 'settlement') {
            $paymentStatus = PaymentStatusEnum::COMPLETED();
        } else if (in_array($transactionStatus, ['cancel', 'deny', 'expire'])) {
            $paymentStatus = PaymentStatusEnum::FAILED();
        } else if ($transactionStatus === 'pending') {
            $paymentStatus = PaymentStatusEnum::PENDING();
        }

        // Update status pembayaran pesanan secara aman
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
}
