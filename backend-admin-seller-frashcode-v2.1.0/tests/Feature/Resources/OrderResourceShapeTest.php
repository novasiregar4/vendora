<?php

use App\Enums\Order\OrderDeliveryTypeEnum;
use App\Enums\Order\OrderStatusEnum;
use App\Enums\Payment\PaymentTypeEnum;
use App\Enums\PaymentStatusEnum;
use App\Http\Resources\OrderResource;
use App\Models\Order;
use App\Models\SellerOrder;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;

/**
 * Phase 2 — assert the new fields surface in API resources.
 *
 * Real assertions need the Order/OrderItem factory chain (same constraint as
 * Phase 1A BUG-3, 1C, and 1D). When that chain lands the todos below convert
 * to real `it(...)` cases.
 */
it('caps seller-visible wallet allocation to the active seller order total', function () {
    $parentOrder = new Order([
        'uuid' => 'order-wallet-rejection',
        'email' => 'customer@example.test',
        'status' => OrderStatusEnum::ACCEPTED_BY_SELLER(),
        'payment_method' => PaymentTypeEnum::WALLET(),
        'payment_status' => PaymentStatusEnum::COMPLETED(),
        'subtotal' => 100,
        'final_total' => 100,
        'total_payable' => 0,
        'wallet_balance' => 5000,
        'handling_charges' => 0,
        'delivery_charge' => 0,
        'per_store_drop_off_fee' => 0,
        'promo_discount' => 0,
    ]);
    $parentOrder->id = 10;

    $rejectedSellerOrder = new SellerOrder([
        'order_id' => $parentOrder->id,
        'seller_id' => 1,
        'total_price' => 0,
        'delivery_type' => OrderDeliveryTypeEnum::DELIVERY(),
    ]);
    $rejectedSellerOrder->id = 11;
    $rejectedSellerOrder->setRelation('order', $parentOrder);
    $rejectedSellerOrder->setRelation('items', new Collection);

    $activeSellerOrder = new SellerOrder([
        'order_id' => $parentOrder->id,
        'seller_id' => 2,
        'total_price' => 100,
        'delivery_type' => OrderDeliveryTypeEnum::DELIVERY(),
    ]);
    $activeSellerOrder->id = 12;
    $activeSellerOrder->setRelation('order', $parentOrder);
    $activeSellerOrder->setRelation('items', new Collection);

    $parentOrder->setRelation('sellerOrders', new Collection([
        $rejectedSellerOrder,
        $activeSellerOrder,
    ]));

    $payload = (new OrderResource($activeSellerOrder))->toArray(new Request);

    expect($payload['final_total'])->toBe(100.0)
        ->and($payload['wallet_balance'])->toBe(100.0)
        ->and($payload['total_payable'])->toBe(0);
});

todo('User OrderItemResource exposes status_label, cancellation_reason, delivery_fail_reason');

todo('User OrderResource exposes order-level status_label');

todo('Admin SellerOrderItemResource exposes status_label, cancellation_reason, delivery_fail_reason inside the orderItem block');

todo('Shared OrderResource (web + mobile) emits status_label, cancellation_reason, delivery_fail_reason on each item');

todo('Seller mobile transformOrderItem exposes status_label, cancellation_reason, delivery_fail_reason');

todo('A locale change (en -> es) flips status_label to the Spanish translation');

todo('Customer order list filter by status=cancelled returns orders whose order-level status is cancelled');
