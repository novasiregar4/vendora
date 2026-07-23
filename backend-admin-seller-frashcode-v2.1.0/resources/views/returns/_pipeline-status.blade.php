@php
    use App\Enums\Order\OrderItemReturnStatusEnum;

    $statusOrder = [
        (string) OrderItemReturnStatusEnum::REQUESTED(),
        (string) OrderItemReturnStatusEnum::SELLER_APPROVED(),
        (string) OrderItemReturnStatusEnum::PICKUP_ASSIGNED(),
        (string) OrderItemReturnStatusEnum::PICKED_UP(),
        (string) OrderItemReturnStatusEnum::RECEIVED_BY_SELLER(),
        (string) OrderItemReturnStatusEnum::REFUND_PROCESSED(),
        (string) OrderItemReturnStatusEnum::COMPLETED(),
    ];

    $current = (string) $return->return_status;
    $rejected = $current === (string) OrderItemReturnStatusEnum::SELLER_REJECTED();
    $currentIndex = $rejected ? 1 : array_search($current, $statusOrder, true);

    $steps = [
        ['key' => 'requested',    'label' => __('labels.requested')],
        ['key' => 'approved',     'label' => $rejected ? __('labels.rejected') : __('labels.approved')],
        ['key' => 'picked_up',    'label' => __('labels.picked_up')],
        ['key' => 'received',     'label' => __('labels.received')],
        ['key' => 'refunded',     'label' => __('labels.refunded')],
    ];
@endphp

<div class="d-flex flex-wrap align-items-center gap-2 small p-0">
    @foreach ($steps as $i => $step)
        @php
            $done = $currentIndex !== false && $i <= $currentIndex && ! ($rejected && $i > 1);
            $isCurrent = $currentIndex !== false && $i === $currentIndex;
            $stepClass = $rejected && $i === 1
                ? 'text-danger fw-medium'
                : ($done ? 'text-success fw-medium' : 'text-muted');
            $dotClass = $rejected && $i === 1
                ? 'bg-danger'
                : ($done ? 'bg-success' : 'bg-secondary-lt');
        @endphp
        <span class="d-inline-flex align-items-center gap-1 {{ $stepClass }}">
            <span class="status-dot status-dot-animated {{ $dotClass }}"></span>
            {{ $step['label'] }}
        </span>
        @unless ($loop->last)
            <span class="text-muted">|</span>
        @endunless
    @endforeach
</div>
