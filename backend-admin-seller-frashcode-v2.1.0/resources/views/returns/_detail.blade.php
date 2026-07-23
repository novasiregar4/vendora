@php
    use App\Enums\Order\OrderReturnActorEnum;
    use App\Enums\Order\OrderItemReturnStatusEnum;

    /** @var \App\Models\OrderItemReturn $return */
    /** @var string $panel */
    /** @var array{items:array<int,array{label:string,amount:float}>,total:float} $refundBreakdown */

    $isAdminPanel = ($panel ?? 'seller') === 'admin';
    $isPending    = (string) $return->return_status === (string) OrderItemReturnStatusEnum::REQUESTED();
    $product      = $return->orderItem?->product;
    $variant      = $return->orderItem?->variant;
    $addons       = $return->orderItem?->addons ?? collect();
    $customer     = $return->user;
    $order        = $return->order;
    $store        = $return->store;
    $sellerUser   = $return->seller?->user;
    $decidedBy    = $return->decidedBy;
    $decidedAt    = $return->admin_decided_at ?? $return->seller_approved_at;
    $decidedByValue = $return->decided_by_type instanceof OrderReturnActorEnum
        ? $return->decided_by_type->value
        : (string) $return->decided_by_type;
    $isAdminDecided = $decidedByValue === (string) OrderReturnActorEnum::ADMIN();
@endphp

<div class="card mb-3">
    <div class="card-body">
        <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3">
            <div>
                <div class="d-flex align-items-center gap-2">
                    <h2 class="mb-0">{{ __('labels.return_id') }} #{{ $return->id }}</h2>
                    @if ($isAdminDecided)
                        <span class="badge bg-info-lt">{{ __('labels.by_support') }}</span>
                    @endif
                </div>
                <div class="text-secondary small mt-1">
                    {{ __('labels.requested') }} {{ $return->created_at?->diffForHumans() }}
                    · {{ $return->created_at?->format(config('localization.formats.date') . ' ' . config('localization.formats.time')) }}
                </div>
                <div class="mt-3 d-flex align-items-center gap-2">
                    @include('returns._pipeline-status', ['return' => $return])
                    <x-form-info-tooltip :title="__('labels.tooltip_progress')" />
                </div>
            </div>
            <div class="d-flex gap-2">
                @php
                    $acceptTarget = $isAdminPanel ? '#adminAcceptModel' : '#acceptModel';
                    $rejectTarget = $isAdminPanel ? '#adminRejectModel' : '#rejectModel';
                @endphp
                @if ($isPending)
                    <button type="button" class="btn btn-outline-danger"
                            data-bs-toggle="modal" data-bs-target="{{ $rejectTarget }}"
                            data-id="{{ $return->id }}">
                        {{ __('labels.reject') }}
                    </button>
                    <button type="button" class="btn btn-success"
                            data-bs-toggle="modal" data-bs-target="{{ $acceptTarget }}"
                            data-id="{{ $return->id }}">
                        {{ __('labels.approve') }}
                    </button>
                @else
                    <span class="badge bg-secondary-lt fs-3 px-3 py-2">
                        {{ \Illuminate\Support\Str::headline((string) $return->return_status) }}
                    </span>
                @endif
            </div>
        </div>
    </div>
</div>

<div class="row row-cards">
    {{-- LEFT column --}}
    <div class="col-12 col-lg-8">
        {{-- Product --}}
        <div class="card mb-3">
            <div class="card-header">
                <h3 class="card-title">{{ __('labels.product') }}</h3>
            </div>
            <div class="card-body">
                <div class="d-flex gap-3">
                    @if ($product?->main_image)
                        <img src="{{ $product->main_image }}" alt="" class="rounded"
                             style="width: 80px; height: 80px; object-fit: cover;">
                    @endif
                    <div class="flex-fill">
                        <div class="fw-medium">{{ $product?->title ?? __('labels.n_a') }}</div>
                        @if ($variant?->title)
                            <div class="text-secondary small">{{ $variant->title }}</div>
                        @endif
                        <div class="text-secondary small mt-1">
                            {{ __('labels.qty') }}: {{ $return->orderItem?->quantity ?? 1 }}
                        </div>
                        @if ($addons->isNotEmpty())
                            <div class="mt-2">
                                <div class="small fw-medium">{{ __('labels.addons') }}:</div>
                                <ul class="list-unstyled mb-0 small ps-3">
                                    @foreach ($addons as $addon)
                                        <li>
                                            @if ($addon->addonGroup?->title)
                                                {{ $addon->addonGroup->title }} —
                                            @endif
                                            {{ $addon->addonItem?->title ?? '—' }}
                                            <span class="text-secondary">· {{ number_format((float) $addon->price, 2) }}</span>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        {{-- Customer reason + photos --}}
        <div class="card mb-3">
            <div class="card-header">
                <h3 class="card-title">
                    {{ __('labels.customer_reason') }}
                    <x-form-info-tooltip :title="__('labels.tooltip_customer_reason')" />
                </h3>
            </div>
            <div class="card-body">
                @if ($return->reason)
                    <p class="mb-3">{{ $return->reason }}</p>
                @else
                    <p class="text-muted mb-3">{{ __('labels.no_reason_provided') }}</p>
                @endif

                @if (! empty($return->images))
                    <div class="d-flex flex-wrap gap-2">
                        @foreach ($return->images as $imageUrl)
                            <a href="{{ $imageUrl }}" target="_blank" rel="noopener">
                                <img src="{{ $imageUrl }}" alt=""
                                     class="rounded border"
                                     style="width: 120px; height: 120px; object-fit: cover;">
                            </a>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>

        {{-- Refund breakdown --}}
        <div class="card mb-3">
            <div class="card-header">
                <h3 class="card-title">
                    {{ __('labels.refund_breakdown') }}
                    <x-form-info-tooltip :title="__('labels.tooltip_refund_breakdown')" />
                </h3>
            </div>
            <div class="card-body">
                <table class="table table-vcenter mb-0">
                    <tbody>
                    @foreach ($refundBreakdown['items'] as $row)
                        <tr>
                            <td>{{ $row['label'] }}</td>
                            <td class="text-end">{{ number_format($row['amount'], 2) }}</td>
                        </tr>
                    @endforeach
                    <tr class="fw-bold">
                        <td>{{ __('labels.refund_total') }}</td>
                        <td class="text-end">{{ number_format($refundBreakdown['total'], 2) }}</td>
                    </tr>
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Seller / Admin notes --}}
        @if ($return->seller_comment || $return->admin_comment)
            <div class="card mb-3">
                <div class="card-header">
                    <h3 class="card-title">{{ __('labels.notes') }}</h3>
                </div>
                <div class="card-body">
                    @if ($return->seller_comment)
                        <div class="mb-2">
                            <div class="small fw-medium">{{ __('labels.seller_note') }}</div>
                            <div class="text-secondary">{{ $return->seller_comment }}</div>
                        </div>
                    @endif
                    @if ($return->admin_comment)
                        <div>
                            <div class="small fw-medium">{{ __('labels.admin_note') }}</div>
                            <div class="text-secondary">{{ $return->admin_comment }}</div>
                        </div>
                    @endif
                </div>
            </div>
        @endif

        {{-- Timeline --}}
        <div class="card mb-3">
            <div class="card-header">
                <h3 class="card-title">
                    {{ __('labels.timeline') }}
                    <x-form-info-tooltip :title="__('labels.tooltip_timeline')" />
                </h3>
            </div>
            <div class="card-body">
                @include('returns._timeline', ['timelineSteps' => $timelineSteps])
            </div>
        </div>
    </div>

    {{-- RIGHT column --}}
    <div class="col-12 col-lg-4">
        {{-- Customer --}}
        <div class="card mb-3">
            <div class="card-header">
                <h3 class="card-title">{{ __('labels.customer') }}</h3>
            </div>
            <div class="card-body">
                <div class="fw-medium">{{ $customer?->name ?? __('labels.n_a') }}</div>
                @if ($customer?->email)
                    <div class="text-secondary small">{{ $customer->email }}</div>
                @endif
                @if ($isAdminPanel && $customer?->mobile)
                    <div class="text-secondary small">{{ $customer->mobile }}</div>
                @endif
            </div>
        </div>

        {{-- Order --}}
        <div class="card mb-3">
            <div class="card-header">
                <h3 class="card-title">{{ __('labels.order') }}</h3>
            </div>
            <div class="card-body">
                <div class="fw-medium">#{{ $order?->order_id ?? $return->order_id }}</div>
                @if ($order?->created_at)
                    <div class="text-secondary small">{{ $order->created_at->format(config('localization.formats.date') . ' ' . config('localization.formats.time')) }}</div>
                @endif
                @if ($order)
                    <div class="mt-2 text-secondary small">
                        {{ __('labels.order_item_id') }} #{{ $return->order_item_id }}
                    </div>
                @endif
            </div>
        </div>

        {{-- Store / Seller (admin-only) --}}
        @if ($isAdminPanel)
            <div class="card mb-3">
                <div class="card-header">
                    <h3 class="card-title">{{ __('labels.store_seller') }}</h3>
                </div>
                <div class="card-body">
                    <div class="fw-medium">{{ $store?->name ?? __('labels.n_a') }}</div>
                    @if ($sellerUser?->name)
                        <div class="text-secondary small">{{ $sellerUser->name }}</div>
                    @endif
                </div>
            </div>
        @endif

        {{-- Pickup --}}
        @php
            use App\Enums\Order\OrderItemReturnPickupStatusEnum;

            $pickupStatus = (string) $return->pickup_status;
            $isApproved   = (string) $return->return_status === (string) OrderItemReturnStatusEnum::SELLER_APPROVED();
            $isAssignable = $isApproved && in_array($pickupStatus, [
                (string) OrderItemReturnPickupStatusEnum::PENDING(),
                (string) OrderItemReturnPickupStatusEnum::ASSIGNED(),
            ], true);
            $rider        = $return->deliveryBoy;
            $canAssign    = ($isAdminPanel ?? false) && ($canAssignRider ?? false);
        @endphp
        <div class="card mb-3">
            <div class="card-header">
                <h3 class="card-title">
                    {{ __('labels.pickup') }}
                    <x-form-info-tooltip :title="__('labels.tooltip_pickup')" placement="left" />
                </h3>
            </div>
            <div class="card-body">
                <div class="mb-1">
                    <span class="text-secondary small">{{ __('labels.status') }}:</span>
                    <span class="fw-medium">{{ \Illuminate\Support\Str::headline($pickupStatus) }}</span>
                </div>
                @if ($rider)
                    @php
                        $riderName = $rider->full_name ?? $rider->user?->name ?? '—';
                        $riderPhone = $rider->user?->mobile ?? $rider->user?->phone ?? null;
                    @endphp
                    <div class="text-secondary small">
                        {{ __('labels.rider') }}: {{ $riderName }}
                        @if ($riderPhone)
                            · <a href="tel:{{ $riderPhone }}">{{ $riderPhone }}</a>
                        @endif
                    </div>
                @endif

                @if ($canAssign && $isAssignable)
                    <button type="button" class="btn btn-outline-primary btn-sm mt-2"
                            data-bs-toggle="modal" data-bs-target="#assignRiderModal">
                        <i class="ti ti-users me-1"></i>
                        {{ $rider ? __('labels.reassign_rider') : __('labels.assign_rider') }}
                    </button>
                @endif
            </div>
        </div>

        {{-- Decision metadata --}}
        @if ($decidedBy)
            <div class="card mb-3">
                <div class="card-header">
                    <h3 class="card-title">
                        {{ __('labels.decision') }}
                        <x-form-info-tooltip :title="__('labels.tooltip_decision')" placement="left" />
                    </h3>
                </div>
                <div class="card-body">
                    <div class="fw-medium">
                        {{ $isAdminDecided ? __('labels.by_support') : __('labels.by_seller') }}
                    </div>
                    <div class="text-secondary small">{{ $decidedBy->name }}</div>
                    @if ($decidedAt)
                        <div class="text-secondary small">{{ $decidedAt->format(config('localization.formats.date') . ' ' . config('localization.formats.time')) }}</div>
                    @endif
                </div>
            </div>
        @endif
    </div>
</div>
