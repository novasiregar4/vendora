@extends('layouts.admin.app', ['page' => $menuAdmin['returns']['active'] ?? 'returns'])

@section('title', __('labels.return_requests'))

@section('header_data')
    @php
        $page_title = __('labels.return_requests');
        $page_pretitle = __('labels.admin') . ' ' . __('labels.return_requests');
    @endphp
@endsection

@php
    use App\Enums\Order\OrderItemReturnStatusEnum;

    $breadcrumbs = [
        ['title' => __('labels.home'), 'url' => route('admin.dashboard')],
        ['title' => __('labels.return_requests'), 'url' => ''],
    ];
@endphp

@section('admin-content')
    <div class="page-wrapper">
        <div class="page-body">
            <div class="row row-cards">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header flex-wrap gap-2">
                            <h3 class="card-title">{{ __('labels.return_requests') }}</h3>
                            <div class="card-actions ms-auto">
                                <button class="btn btn-outline-primary" id="refresh">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                         viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                         stroke-linecap="round" stroke-linejoin="round"
                                         class="icon icon-tabler icons-tabler-outline icon-tabler-refresh">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                        <path d="M20 11a8.1 8.1 0 0 0 -15.5 -2m-.5 -4v4h4"/>
                                        <path d="M4 13a8.1 8.1 0 0 0 15.5 2m.5 4v-4h-4"/>
                                    </svg>
                                    {{ __('labels.refresh') }}
                                </button>
                            </div>
                        </div>

                        {{-- Filter bar --}}
                        <div class="card-body border-bottom">
                            <div class="row g-2 align-items-end" id="returns-filters">
                                <div class="col-6 col-md-2">
                                    <label class="form-label small mb-1">{{ __('labels.status') }}</label>
                                    <select class="form-select " data-filter="status">
                                        <option value="">{{ __('labels.all') }}</option>
                                        <option value="{{ (string) OrderItemReturnStatusEnum::REQUESTED() }}">{{ __('labels.requested') }}</option>
                                        <option value="{{ (string) OrderItemReturnStatusEnum::SELLER_APPROVED() }}">{{ __('labels.approved') }}</option>
                                        <option value="{{ (string) OrderItemReturnStatusEnum::SELLER_REJECTED() }}">{{ __('labels.rejected') }}</option>
                                        <option value="{{ (string) OrderItemReturnStatusEnum::PICKUP_ASSIGNED() }}">{{ __('labels.pickup_assigned') }}</option>
                                        <option value="{{ (string) OrderItemReturnStatusEnum::PICKED_UP() }}">{{ __('labels.picked_up') }}</option>
                                        <option value="{{ (string) OrderItemReturnStatusEnum::RECEIVED_BY_SELLER() }}">{{ __('labels.received_by_seller') }}</option>
                                        <option value="{{ (string) OrderItemReturnStatusEnum::REFUND_PROCESSED() }}">{{ __('labels.refund_processed') }}</option>
                                        <option value="{{ (string) OrderItemReturnStatusEnum::COMPLETED() }}">{{ __('labels.completed') }}</option>
                                    </select>
                                </div>
                                <div class="col-6 col-md-2">
                                    <label class="form-label small mb-1">{{ __('labels.seller') }}</label>
                                    <select id="returns-seller-filter" class="form-select " data-filter="seller_id" placeholder="{{ __('labels.search_seller') }}">
                                        <option value=""></option>
                                    </select>
                                </div>
                                <div class="col-6 col-md-2">
                                    <label class="form-label small mb-1">{{ __('labels.date_from') }}</label>
                                    <input type="date" class="form-control " data-filter="date_from">
                                </div>
                                <div class="col-6 col-md-2">
                                    <label class="form-label small mb-1">{{ __('labels.date_to') }}</label>
                                    <input type="date" class="form-control " data-filter="date_to">
                                </div>
                                <div class="col-6 col-md-2">
                                    <label class="form-label small mb-1">{{ __('labels.refund_min') }}</label>
                                    <input type="number" min="0" step="0.01" class="form-control " data-filter="refund_min">
                                </div>
                                <div class="col-6 col-md-2">
                                    <label class="form-label small mb-1">{{ __('labels.refund_max') }}</label>
                                    <input type="number" min="0" step="0.01" class="form-control " data-filter="refund_max">
                                </div>
                                <div class="col-12 text-end">
                                    <button type="button" class="btn btn-outline-primary" id="returns-filters-reset">
                                        {{ __('labels.reset') }}
                                    </button>
                                </div>
                            </div>
                        </div>

                        <div class="card-body">
                            <div class="table-responsive">
                                <x-datatable id="returns-table" :columns="$columns"
                                             route="{{ route('admin.returns.datatable') }}"
                                             :options="['order' => [[0, 'desc']],'pageLength' => 10,]"/>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @include('admin.returns.partials.return-accept-modal')
    @include('admin.returns.partials.return-reject-modal')
@endsection

@push('scripts')
    <script src="{{ hyperAsset('assets/js/admin-returns.js') }}" defer></script>
@endpush
