<?php

declare(strict_types=1);

namespace App\Http\Controllers\Payments;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Enums\Payment\PaymentTypeEnum;
use App\Enums\PaymentStatusEnum;
use App\Services\Payments\Adapters\MidtransAdapter;
use App\Services\Payments\PaymentGatewayManager;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class MidtransController extends Controller
{
    private MidtransAdapter $adapter;

    public function __construct()
    {
        /** @var MidtransAdapter $adapter */
        $adapter = PaymentGatewayManager::resolve('midtrans');
        $this->adapter = $adapter;
    }

    /**
     * Generate Midtrans Snap token for checkout/payment.
     * Endpoint: POST /api/payment/midtrans/token
     */
    public function createToken(Request $request): JsonResponse
    {
        try {
            $validated = $request->validate([
                'order_id' => 'required|integer',
                'finish_url' => 'nullable|url',
            ]);

            $order = Order::with('user')
                ->whereKey($validated['order_id'])
                ->where('user_id', $request->user()->id)
                ->first();

            if (!$order) {
                return \response()->json([
                    'success' => false,
                    'message' => 'Pesanan tidak ditemukan.',
                    'data' => null,
                ], 404);
            }

            if ((string) $order->payment_method !== PaymentTypeEnum::MIDTRANS()) {
                return \response()->json([
                    'success' => false,
                    'message' => 'Metode pembayaran pesanan bukan Midtrans.',
                    'data' => null,
                ], 422);
            }

            if ((string) $order->payment_status === PaymentStatusEnum::COMPLETED()) {
                return \response()->json([
                    'success' => false,
                    'message' => 'Pesanan sudah dibayar.',
                    'data' => null,
                ], 409);
            }

            $params = [
                'order_id' => (string) $order->id,
                'gross_amount' => (int) round((float) $order->total_payable),
                'customer_name' => trim((string) ($order->billing_name ?? $order->user?->name ?? 'Customer')),
                'customer_email' => (string) ($order->email ?? $order->user?->email ?? 'customer@example.com'),
                'customer_phone' => (string) ($order->billing_phone ?? $order->user?->mobile ?? ''),
                'finish_url' => $validated['finish_url'] ?? null,
            ];

            $result = $this->adapter->createTransaction($params);

            if (!$result['success']) {
                return \response()->json([
                    'success' => false,
                    'message' => $result['message'] ?? 'Gagal membuat transaksi Midtrans.',
                    'data' => null,
                ], 400);
            }

            $token = $result['token'] ?? null;
            $redirectUrl = $result['redirect_url'] ?? null;

            $responseData = [
                'success' => true,
                'message' => 'Token Midtrans Snap berhasil dibuat.',
                'snap_token' => $token,
                'token' => $token,
                'redirect_url' => $redirectUrl,
                'order_id' => (string) $order->id,
                'data' => [
                    'snap_token' => $token,
                    'token' => $token,
                    'redirect_url' => $redirectUrl,
                    'order_id' => (string) $order->id,
                ],
            ];

            return \response()->json($responseData, 200);
        } catch (Exception $e) {
            Log::error('Midtrans Token Endpoint Exception', [
                'message' => $e->getMessage(),
                'ip' => $request->ip(),
            ]);

            return \response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat memproses token Midtrans: ' . $e->getMessage(),
                'data' => null,
            ], 500);
        }
    }

    /**
     * Check transaction status by orderId.
     * Endpoint: GET /api/payment/midtrans/status/{orderId}
     */
    public function getStatus(Request $request, string $orderId): JsonResponse
    {
        $order = Order::whereKey($orderId)
            ->where('user_id', $request->user()->id)
            ->first();

        if (!$order) {
            return \response()->json([
                'success' => false,
                'message' => "Order #{$orderId} tidak ditemukan.",
                'data' => null,
            ], 404);
        }

        return \response()->json([
            'success' => true,
            'message' => 'Status pesanan berhasil diambil.',
            'data' => [
                'order_id' => (string) $order->id,
                'status' => (string) $order->status,
                'payment_status' => (string) $order->payment_status,
                'total_payable' => (float) $order->total_payable,
            ],
        ], 200);
    }

    /**
     * Handle Webhook notification callback from Midtrans.
     * Endpoint: POST /api/webhook/midtrans & POST /api/midtrans/webhook
     */
    public function handleWebhook(Request $request): JsonResponse
    {
        try {
            $payload = $request->all();
            $headers = $request->headers->all();

            $processed = $this->adapter->processWebhook($payload, $headers);

            if ($processed) {
                return \response()->json([
                    'success' => true,
                    'message' => 'Webhook Midtrans berhasil diproses.',
                ], 200);
            }

            return \response()->json([
                'success' => false,
                'message' => 'Gagal memproses Webhook Midtrans.',
            ], 400);
        } catch (Exception $e) {
            Log::error('Midtrans Webhook Controller Error', [
                'message' => $e->getMessage(),
                'ip' => $request->ip(),
            ]);

            return \response()->json([
                'success' => false,
                'message' => 'Internal server error processing Midtrans webhook: ' . $e->getMessage(),
            ], 500);
        }
    }
}
