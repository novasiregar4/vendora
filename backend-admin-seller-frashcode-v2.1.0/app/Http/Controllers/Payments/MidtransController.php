<?php

declare(strict_types=1);

namespace App\Http\Controllers\Payments;

use App\Http\Controllers\Controller;
use App\Models\Order;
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
                'order_id' => 'nullable|string',
                'gross_amount' => 'nullable|numeric|min:1',
                'usage_type' => 'nullable|string',
                'order_data' => 'nullable|array',
                'customer_details' => 'nullable|array',
                'finish_url' => 'nullable|url',
            ]);

            $orderId = $validated['order_id'] ?? null;
            $grossAmount = $validated['gross_amount'] ?? null;
            $customerName = 'Customer';
            $customerEmail = 'customer@example.com';
            $customerPhone = '';

            // Extract from order_data payload if sent by Next.js frontend
            if (!empty($validated['order_data']) && is_array($validated['order_data'])) {
                $orderData = $validated['order_data'];
                if (!$orderId && !empty($orderData['id'])) {
                    $orderId = (string) $orderData['id'];
                }
                if (!$grossAmount && !empty($orderData['total_payable'])) {
                    $grossAmount = (float) $orderData['total_payable'];
                } elseif (!$grossAmount && !empty($orderData['amount'])) {
                    $grossAmount = (float) $orderData['amount'];
                }
            }

            // Look up Order in DB if order_id is present
            if ($orderId) {
                $order = Order::find($orderId);
                if ($order) {
                    $grossAmount = $grossAmount ?: (float) $order->total_payable;
                    if ($order->user) {
                        $customerName = trim(($order->user->first_name ?? '') . ' ' . ($order->user->last_name ?? '')) ?: 'Customer';
                        $customerEmail = $order->user->email ?? 'customer@example.com';
                        $customerPhone = $order->user->mobile ?? '';
                    }
                }
            }

            if (empty($validated['order_id']) && !empty($orderId)) {
                $validated['order_id'] = (string) $orderId;
            }

            if (!$orderId) {
                $orderId = 'ORD-' . time() . '-' . rand(1000, 9999);
            }

            if (!$grossAmount || $grossAmount <= 0) {
                return \response()->json([
                    'success' => false,
                    'message' => 'Jumlah pembayaran (gross_amount) tidak valid.',
                    'data' => null,
                ], 422);
            }

            // Override customer details if provided explicitly
            if (!empty($validated['customer_details'])) {
                $customerName = $validated['customer_details']['first_name'] ?? $customerName;
                $customerEmail = $validated['customer_details']['email'] ?? $customerEmail;
                $customerPhone = $validated['customer_details']['phone'] ?? $customerPhone;
            }

            $params = [
                'order_id' => (string) $orderId,
                'gross_amount' => (int) round($grossAmount),
                'customer_name' => $customerName,
                'customer_email' => $customerEmail,
                'customer_phone' => $customerPhone,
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
                'order_id' => (string) $orderId,
                'data' => [
                    'snap_token' => $token,
                    'token' => $token,
                    'redirect_url' => $redirectUrl,
                    'order_id' => (string) $orderId,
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
    public function getStatus(string $orderId): JsonResponse
    {
        $order = Order::find($orderId);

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
