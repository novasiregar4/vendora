<?php

namespace App\Services;

use App\Enums\Order\OrderItemReturnStatusEnum;
use App\Enums\Order\OrderReturnActorEnum;
use App\Models\OrderItemReturn;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Str;
use RuntimeException;

class ReturnRequestService
{
    /**
     * Apply approve/reject on a return request.
     *
     * Single write path — called by both the seller and admin controllers so
     * the two cannot drift. Idempotency: any non-REQUESTED status throws,
     * preventing seller/admin races from double-processing.
     *
     * @throws RuntimeException when the return has already been decided.
     */
    public function decide(
        OrderItemReturn $return,
        string $action,
        User $actor,
        OrderReturnActorEnum $actorType,
        ?string $comment = null,
    ): OrderItemReturn {
        if (! in_array($action, ['approve', 'reject'], true)) {
            throw new \InvalidArgumentException('Unsupported return decision action: '.$action);
        }

        $current = (string) $return->return_status;

        if (in_array($current, [
            (string) OrderItemReturnStatusEnum::SELLER_APPROVED(),
            (string) OrderItemReturnStatusEnum::SELLER_REJECTED(),
            (string) OrderItemReturnStatusEnum::CANCELLED(),
        ], true)) {
            throw new RuntimeException(__('messages.return_already_processed'));
        }

        $return->return_status = $action === 'approve'
            ? OrderItemReturnStatusEnum::SELLER_APPROVED()
            : OrderItemReturnStatusEnum::SELLER_REJECTED();

        if ($action === 'approve') {
            $return->seller_approved_at = Carbon::now();
        }

        $return->decided_by_type = $actorType;
        $return->decided_by_id = $actor->id;

        if ($actorType === OrderReturnActorEnum::ADMIN) {
            $return->admin_decided_at = Carbon::now();
            if (! empty($comment)) {
                $return->admin_comment = Str::limit($comment, 1000);
            }
        } else {
            if (! empty($comment)) {
                $return->seller_comment = Str::limit($comment, 1000);
            }
        }

        $return->save();

        return $return;
    }

    /**
     * Build the payload for the return detail page (seller + admin share view).
     *
     * Returns the eager-loaded return plus computed extras (refund breakdown,
     * timeline steps). Panel-specific blocks are gated by `$panel` in the view.
     */
    public function getDetail(OrderItemReturn $return, string $panel): array
    {
        $return->loadMissing([
            'order',
            'orderItem.product',
            'orderItem.variant',
            'orderItem.addons.addonGroup',
            'orderItem.addons.addonItem',
            'user',
            'seller.user',
            'store',
            'deliveryBoy.user',
            'decidedBy',
        ]);

        return [
            'return' => $return,
            'panel' => $panel,
            'refundBreakdown' => $this->refundBreakdown($return),
            'timelineSteps' => $this->timelineSteps($return),
        ];
    }

    /**
     * Compose a refund breakdown from the original order item snapshot.
     */
    public function refundBreakdown(OrderItemReturn $return): array
    {
        $orderItem = $return->orderItem;
        if (! $orderItem) {
            return [
                'items' => [],
                'total' => (float) $return->refund_amount,
            ];
        }

        $items = [];

        $unitPrice = (float) ($orderItem->discounted_price ?: $orderItem->price);
        $itemBase = $unitPrice * (int) ($orderItem->quantity ?? 1);
        if ($itemBase > 0) {
            $items[] = ['label' => __('labels.item'), 'amount' => $itemBase];
        }

        $addons = $orderItem->relationLoaded('addons') ? $orderItem->getRelation('addons') : collect();
        $addonsTotal = (float) $addons->sum('price');
        if ($addonsTotal > 0) {
            $items[] = ['label' => __('labels.addons'), 'amount' => $addonsTotal];
        }

        $tax = (float) ($orderItem->tax_amount ?? 0);
        if ($tax > 0) {
            $items[] = ['label' => __('labels.tax'), 'amount' => $tax];
        }

        return [
            'items' => $items,
            'total' => (float) $return->refund_amount,
        ];
    }

    /**
     * Derive a UI timeline from the return's timestamp columns. No separate
     * audit table needed — each timestamp maps to one step.
     */
    public function timelineSteps(OrderItemReturn $return): array
    {
        $steps = [
            [
                'key' => 'requested',
                'label' => __('labels.requested_by_customer'),
                'at' => $return->created_at,
                'done' => (bool) $return->created_at,
            ],
            [
                'key' => 'decided',
                'label' => $return->return_status === (string) OrderItemReturnStatusEnum::SELLER_REJECTED()
                    ? __('labels.rejected')
                    : __('labels.approved'),
                'at' => $return->admin_decided_at ?? $return->seller_approved_at,
                'done' => in_array((string) $return->return_status, [
                    (string) OrderItemReturnStatusEnum::SELLER_APPROVED(),
                    (string) OrderItemReturnStatusEnum::SELLER_REJECTED(),
                    (string) OrderItemReturnStatusEnum::PICKUP_ASSIGNED(),
                    (string) OrderItemReturnStatusEnum::PICKED_UP(),
                    (string) OrderItemReturnStatusEnum::RECEIVED_BY_SELLER(),
                    (string) OrderItemReturnStatusEnum::REFUND_PROCESSED(),
                    (string) OrderItemReturnStatusEnum::COMPLETED(),
                ], true),
            ],
            [
                'key' => 'picked_up',
                'label' => __('labels.picked_up_by_rider'),
                'at' => $return->picked_up_at,
                'done' => (bool) $return->picked_up_at,
            ],
            [
                'key' => 'received',
                'label' => __('labels.received_by_seller'),
                'at' => $return->received_at,
                'done' => (bool) $return->received_at,
            ],
            [
                'key' => 'refunded',
                'label' => __('labels.refund_processed'),
                'at' => $return->refund_processed_at,
                'done' => (bool) $return->refund_processed_at,
            ],
        ];

        return $steps;
    }
}
