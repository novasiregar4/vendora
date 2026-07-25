<?php

declare(strict_types=1);

namespace App\Interfaces;

/**
 * PaymentGatewayInterface
 *
 * Defines the standard adapter contract for payment gateways in the Indonesian e-commerce ecosystem.
 */
interface PaymentGatewayInterface
{
    /**
     * Create or initiate a payment transaction with the payment gateway.
     *
     * @param array<string, mixed> $params Transaction parameters (order_id, gross_amount, customer_details, items, etc.)
     * @return array<string, mixed> Standardized response containing transaction ID, payment URL/snap token, or checkout URL.
     */
    public function createTransaction(array $params): array;

    /**
     * Verify incoming webhook notification request signature or security token.
     *
     * @param array<string, mixed> $payload Request body payload
     * @param array<string, mixed> $headers HTTP request headers
     * @return bool True if verification passes, false otherwise
     */
    public function verifyWebhook(array $payload, array $headers = []): bool;

    /**
     * Process verified webhook notification payload and update order/transaction statuses.
     *
     * @param array<string, mixed> $payload Request body payload
     * @param array<string, mixed> $headers HTTP request headers
     * @return bool True if processing succeeded
     */
    public function processWebhook(array $payload, array $headers = []): bool;

    /**
     * Issue a refund for a previously captured transaction.
     *
     * @param string $transactionId Gateway transaction ID or order reference ID
     * @param float|int $amount Refund amount in IDR
     * @param string|null $reason Optional refund rationale
     * @return array<string, mixed> Standardized refund response
     */
    public function refundTransaction(string $transactionId, float|int $amount, ?string $reason = null): array;
}
