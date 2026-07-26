<?php

declare(strict_types=1);

namespace App\Http\Controllers\Payments;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Services\Payments\Adapters\XenditAdapter;
use App\Services\Payments\PaymentGatewayManager;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class XenditController extends Controller
{
    private XenditAdapter $adapter;

    public function __construct()
    {
        /** @var XenditAdapter $adapter */
        $adapter = PaymentGatewayManager::resolve('xendit');
        $this->adapter = $adapter;
    }

    /**
     * Create Xendit Invoice.
     * Endpoint: POST /api/payment/xendit/invoice
     */
    public function createInvoice(Request $request): JsonResponse
    {
        try {
            $validated = $request->validate([
                'order_id' => 'nullable|string',
                'gross_amount' => 'nullable|numeric|min:1',
                'usage_type' => 'nullable|string',
                'order_data' => 'nullable|array',
                'customer_email' => 'nullable|email',
                'finish_url' => 'nullable|url',
                'failure_url' => 'nullable|url',
            ]);

            $orderId = $validated['order_id'] ?? null;
            $grossAmount = $validated['gross_amount'] ?? null;
            $customerEmail = $validated['customer_email'] ?? 'customer@example.com';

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

            if ($orderId) {
                $order = Order::find($orderId);
                if ($order) {
                    $grossAmount = $grossAmount ?: (float) $order->total_payable;
                    if ($order->user && !empty($order->user->email)) {
                        $customerEmail = $order->user->email;
                    }
                }
            }

            if (!$orderId) {
                $orderId = 'XENDIT-' . time() . '-' . rand(1000, 9999);
            }

            if (!$grossAmount || $grossAmount <= 0) {
                return \response()->json([
                    'success' => false,
                    'message' => 'Jumlah pembayaran (gross_amount) tidak valid.',
                    'data' => null,
                ], 422);
            }

            $params = [
                'order_id' => (string) $orderId,
                'gross_amount' => (int) round($grossAmount),
                'customer_email' => $customerEmail,
                'finish_url' => $validated['finish_url'] ?? null,
                'failure_url' => $validated['failure_url'] ?? null,
            ];

            $result = $this->adapter->createTransaction($params);

            if (!$result['success']) {
                return \response()->json([
                    'success' => false,
                    'message' => $result['message'] ?? 'Gagal membuat invoice Xendit.',
                    'data' => null,
                ], 400);
            }

            $invoiceUrl = $result['invoice_url'] ?? null;

            return \response()->json([
                'success' => true,
                'message' => 'Invoice Xendit berhasil dibuat.',
                'invoice_url' => $invoiceUrl,
                'order_id' => (string) $orderId,
                'data' => [
                    'invoice_url' => $invoiceUrl,
                    'order_id' => (string) $orderId,
                ],
            ], 200);
        } catch (Exception $e) {
            Log::error('Xendit Invoice Endpoint Exception', [
                'message' => $e->getMessage(),
                'ip' => $request->ip(),
            ]);

            return \response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat memproses invoice Xendit: ' . $e->getMessage(),
                'data' => null,
            ], 500);
        }
    }

    /**
     * Handle Webhook callback from Xendit.
     * Endpoint: POST /api/webhook/xendit & POST /api/xendit/webhook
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
                    'message' => 'Webhook Xendit berhasil diproses.',
                ], 200);
            }

            return \response()->json([
                'success' => false,
                'message' => 'Gagal memproses Webhook Xendit.',
            ], 400);
        } catch (Exception $e) {
            Log::error('Xendit Webhook Controller Error', [
                'message' => $e->getMessage(),
                'ip' => $request->ip(),
            ]);

            return \response()->json([
                'success' => false,
                'message' => 'Internal server error processing Xendit webhook: ' . $e->getMessage(),
            ], 500);
        }
    }
}
