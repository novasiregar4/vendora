<?php

namespace App\Http\Controllers\Admin;

use App\Enums\AdminPermissionEnum;
use App\Enums\Order\OrderItemReturnStatusEnum;
use App\Enums\Order\OrderReturnActorEnum;
use App\Http\Controllers\Controller;
use App\Http\Requests\Returns\AssignReturnRiderRequest;
use App\Http\Requests\Returns\DecideReturnRequest;
use App\Models\OrderItemReturn;
use App\Services\ReturnPickupService;
use App\Services\ReturnRequestService;
use App\Traits\ChecksPermissions;
use App\Types\Api\ApiResponseType;
use Carbon\Carbon;
use Illuminate\Contracts\View\View;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use RuntimeException;

class ReturnRequestController extends Controller
{
    use AuthorizesRequests, ChecksPermissions;

    public function __construct(
        protected ReturnRequestService $returnRequestService,
        protected ReturnPickupService $returnPickupService,
    ) {}

    /**
     * Admin returns list with filter bar (platform-wide).
     */
    public function index(): View
    {
        $this->authorize('viewAny', OrderItemReturn::class);

        $columns = [
            ['title' => __('labels.id'), 'data' => 'id'],
            ['title' => __('labels.order_date'), 'data' => 'order_date'],
            ['title' => __('labels.order_details'), 'data' => 'order_details'],
            ['title' => __('labels.store_seller'), 'data' => 'store_seller'],
            ['title' => __('labels.refund_amount'), 'data' => 'refund_amount'],
            ['title' => __('labels.return_status'), 'data' => 'return_status', 'orderable' => false],
            ['title' => __('labels.progress'), 'data' => 'pipeline', 'orderable' => false, 'searchable' => false],
            ['title' => __('labels.waiting'), 'data' => 'age', 'orderable' => false, 'searchable' => false],
            ['title' => __('labels.actions'), 'data' => 'actions', 'orderable' => false, 'searchable' => false],
        ];

        return view('admin.returns.index', compact('columns'));
    }

    /**
     * Datatable endpoint — platform-wide, supports the same filter params as
     * the seller list plus seller_id.
     */
    public function datatable(Request $request): JsonResponse
    {
        $this->authorize('viewAny', OrderItemReturn::class);

        $draw = (int) $request->get('draw');
        $start = (int) $request->get('start', 0);
        $length = (int) $request->get('length', 10);
        $searchValue = $request->get('search')['value'] ?? '';

        $orderColumnIndex = $request->get('order')[0]['column'] ?? 0;
        $orderDirection = $request->get('order')[0]['dir'] ?? 'desc';

        $columns = ['id', 'created_at', 'order_details', 'store_seller', 'refund_amount', 'return_status', 'pipeline', 'age', 'actions'];
        $orderColumn = $columns[$orderColumnIndex] ?? 'id';
        $sortable = ['id', 'created_at', 'refund_amount', 'return_status'];
        $effectiveSort = in_array($orderColumn, $sortable, true) ? $orderColumn : 'created_at';

        $query = OrderItemReturn::with([
            'order',
            'orderItem.product',
            'orderItem.variant',
            'orderItem.addons.addonGroup',
            'orderItem.addons.addonItem',
            'store',
            'seller.user',
            'user',
            'decidedBy',
        ])
            ->where('return_status', '!=', OrderItemReturnStatusEnum::CANCELLED());

        $this->applyFilters($query, $request);

        $totalRecords = $query->count();

        if (! empty($searchValue)) {
            $query->where(function ($q) use ($searchValue) {
                $q->where('id', 'like', "%{$searchValue}%")
                    ->orWhere('reason', 'like', "%{$searchValue}%")
                    ->orWhere('seller_comment', 'like', "%{$searchValue}%")
                    ->orWhere('admin_comment', 'like', "%{$searchValue}%")
                    ->orWhereHas('order', fn ($qo) => $qo->where('order_id', 'like', "%{$searchValue}%"));
            });
        }

        $filteredRecords = $query->count();

        $results = $query->orderBy($effectiveSort, $orderDirection)
            ->skip($start)
            ->take($length)
            ->get();

        $data = $results->map(fn ($ret) => $this->formatReturnRow($ret))->toArray();

        return response()->json([
            'draw' => $draw,
            'recordsTotal' => $totalRecords,
            'recordsFiltered' => $filteredRecords,
            'data' => $data,
        ]);
    }

    /**
     * Admin detail page — shares the same Blade partial as the seller side,
     * with the `panel = 'admin'` flag gating admin-only blocks.
     */
    public function show(int $id): View
    {
        $orderReturn = OrderItemReturn::findOrFail($id);
        $this->authorize('view', $orderReturn);

        $data = $this->returnRequestService->getDetail($orderReturn, 'admin');

        // Rider-assignment context for the Pickup card.
        $data['canAssignRider'] = $this->hasPermission(AdminPermissionEnum::RETURN_ASSIGN_PICKUP());
        $data['storeZoneId'] = $orderReturn->store?->zones()->value('delivery_zones.id');

        return view('admin.returns.show', $data);
    }

    /**
     * Manually assign / reassign / unassign a rider for the return pickup.
     */
    public function assignRider(AssignReturnRiderRequest $request, int $id): JsonResponse
    {
        $orderReturn = OrderItemReturn::find($id);
        if (! $orderReturn) {
            return ApiResponseType::sendJsonResponse(false, __('messages.return_not_found'), [], 404);
        }

        $this->authorize('assignRider', $orderReturn);

        try {
            $result = $this->returnPickupService->assignByAdmin(
                orderReturn: $orderReturn,
                newDeliveryBoyId: $request->validated('delivery_boy_id'),
                reason: $request->validated('reason'),
            );
        } catch (\Throwable $e) {
            Log::error('Admin return assign-rider endpoint failed', ['return_id' => $id, 'error' => $e->getMessage()]);

            return ApiResponseType::sendJsonResponse(false, __('labels.something_went_wrong'), [], 500);
        }

        return ApiResponseType::sendJsonResponse(
            $result['success'],
            $result['message'],
            [],
            $result['success'] ? 200 : 422,
        );
    }

    /**
     * Approve / reject decision — admin acting on behalf of the seller.
     */
    public function decision(DecideReturnRequest $request, int $id): JsonResponse
    {
        $user = Auth::user();

        $orderReturn = OrderItemReturn::find($id);
        if (! $orderReturn) {
            return ApiResponseType::sendJsonResponse(false, __('messages.return_not_found'), [], 404);
        }

        $this->authorize('decide', $orderReturn);

        $action = $request->validated('action');

        try {
            $orderReturn = $this->returnRequestService->decide(
                return: $orderReturn,
                action: $action,
                actor: $user,
                actorType: OrderReturnActorEnum::ADMIN,
                comment: $request->validated('admin_comment'),
            );
        } catch (RuntimeException $e) {
            return ApiResponseType::sendJsonResponse(false, $e->getMessage(), [], 422);
        } catch (\Throwable $e) {
            Log::error('Admin return decision failed', ['return_id' => $id, 'error' => $e->getMessage()]);

            return ApiResponseType::sendJsonResponse(false, __('labels.something_went_wrong'), [], 500);
        }

        $message = $action === 'approve'
            ? __('messages.return_approved_successfully')
            : __('messages.return_rejected_successfully');

        return ApiResponseType::sendJsonResponse(true, $message, $this->formatReturnRow($orderReturn), 200);
    }

    /**
     * Apply filter params from the datatable request to the query. Admin
     * gets an extra `seller_id` filter on top of the shared shape.
     */
    private function applyFilters($query, Request $request): void
    {
        if ($status = $request->get('status')) {
            $query->where('return_status', $status);
        }

        if ($sellerId = $request->get('seller_id')) {
            $query->where('seller_id', (int) $sellerId);
        }

        if ($from = $request->get('date_from')) {
            $query->whereDate('created_at', '>=', $from);
        }

        if ($to = $request->get('date_to')) {
            $query->whereDate('created_at', '<=', $to);
        }

        if ($min = $request->get('refund_min')) {
            $query->where('refund_amount', '>=', (float) $min);
        }

        if ($max = $request->get('refund_max')) {
            $query->where('refund_amount', '<=', (float) $max);
        }
    }

    /**
     * Format a single OrderItemReturn to datatable row (HTML where needed).
     */
    private function formatReturnRow(OrderItemReturn $r): array
    {
        $created = $r->created_at;
        $orderDateHtml = "<div><p class='m-0 fw-medium'>{$created->diffForHumans()}</p>{$created->format('Y-m-d H:i:s')}</div>";

        $productTitle = $r->orderItem && $r->orderItem->product
            ? e($r->orderItem->product->title)
            : __('labels.n_a');

        $variantTitle = $r->orderItem && $r->orderItem->variant ? e($r->orderItem->variant->title) : '';
        $images = '';
        if (! empty($r->images)) {
            foreach ($r->images as $image) {
                $images .= view('partials.image', ['image' => $image])->render();
            }
        }

        $addonsHtml = $this->renderReturnAddons($r->orderItem);

        $detailUrl = route('admin.returns.show', $r->id);
        $linkedTitle = "<a href='{$detailUrl}' class='link-primary fw-medium'>{$productTitle}</a>";

        $orderDetails = "<div>
                <p class='m-0'>{$linkedTitle} " . ($variantTitle ? "<small class='text-muted'>{$variantTitle}</small>" : '') . "</p>
                <small class='text-muted'>" . __('labels.order_id') . " - {$r->order_id}</small> |
                <small class='text-muted'>" . __('labels.order_item_id') . " - {$r->order_item_id}</small>
                {$addonsHtml}
                <div class='mt-2 d-flex align-items-center gap-1'>{$images}</div>
            </div>";

        $storeName = e($r->store?->name ?? '—');
        $sellerName = e($r->seller?->user?->name ?? '—');
        $storeSeller = "<div>
                <p class='m-0 fw-medium'>{$storeName}</p>
                <small class='text-muted'>{$sellerName}</small>
            </div>";

        $refundAmount = '<div>' . number_format($r->refund_amount, 2) . '</div>';

        $statusLabel = Str::replace('_', ' ', e((string) $r->return_status));
        $decidedByValue = $r->decided_by_type instanceof OrderReturnActorEnum
            ? $r->decided_by_type->value
            : (string) $r->decided_by_type;
        $byAdminPill = $decidedByValue === (string) OrderReturnActorEnum::ADMIN()
            ? " <span class='badge bg-info-lt ms-1'>" . __('labels.by_support') . '</span>'
            : '';
        $returnStatus = view('partials.order-status', [
            'status' => $statusLabel,
        ])->render() . $byAdminPill;

        $pipeline = view('returns._pipeline-status', ['return' => $r])->render();

        $age = $this->renderAgeBadge($r);

        $actions = $this->renderActions($r);

        return [
            'id' => "<span class='text-muted'>#{$r->id}</span>",
            'order_date' => $orderDateHtml,
            'order_details' => $orderDetails,
            'store_seller' => $storeSeller,
            'refund_amount' => $refundAmount,
            'return_status' => $returnStatus,
            'pipeline' => $pipeline,
            'age' => $age,
            'actions' => $actions,
        ];
    }

    /**
     * Render the actions cell — Approve/Reject quick buttons while pending,
     * em-dash otherwise so the column doesn't look broken.
     */
    private function renderActions(OrderItemReturn $r): string
    {
        if ((string) $r->return_status !== (string) OrderItemReturnStatusEnum::REQUESTED()) {
            return "<span class='text-muted'>—</span>";
        }

        return "<div class='d-flex align-items-center'>
                <button class='btn btn-success me-1' data-bs-toggle='modal' data-bs-target='#adminAcceptModel' data-id='{$r->id}'>"
            . __('labels.approve') . "</button>
                <button class='btn btn-outline-danger' data-bs-toggle='modal' data-bs-target='#adminRejectModel' data-id='{$r->id}'>"
            . __('labels.reject') . '</button>
            </div>';
    }

    /**
     * Waiting badge — red when REQUESTED for more than 24h with no seller action.
     */
    private function renderAgeBadge(OrderItemReturn $r): string
    {
        $age = $r->created_at?->diffForHumans(['short' => true]) ?? '—';
        $isStale = (string) $r->return_status === (string) OrderItemReturnStatusEnum::REQUESTED()
            && $r->created_at?->lt(Carbon::now()->subDay());

        $class = $isStale ? 'badge bg-danger-lt' : 'badge bg-secondary-lt';
        $warn = $isStale
            ? " <span title='" . __('labels.awaiting_decision_over_24h') . "'>⚠</span>"
            : '';

        return "<span class='{$class}'>{$age}{$warn}</span>";
    }

    /**
     * Build the "Add-ons" block rendered under each product in the returns
     * datatable. Falls back to a lazy query when the `addons` relation isn't
     * eager-loaded (decision path re-renders rows without eager load).
     */
    private function renderReturnAddons(?\App\Models\OrderItem $orderItem): string
    {
        if (! $orderItem) {
            return '';
        }

        $addons = $orderItem->relationLoaded('addons')
            ? $orderItem->getRelation('addons')
            : $orderItem->addons()->with(['addonGroup', 'addonItem'])->get();

        if (! $addons || $addons->isEmpty()) {
            return '';
        }

        $rows = $addons->map(function ($addon) {
            $groupTitle = $addon->addonGroup?->title;
            $itemTitle  = $addon->addonItem?->title ?? '—';
            $price      = number_format((float) $addon->price, 2);
            $label      = $groupTitle ? e($groupTitle) . ' — ' . e($itemTitle) : e($itemTitle);

            return "<li>{$label} <span class='text-muted'>· {$price}</span></li>";
        })->implode('');

        return "<div class='mt-2'>
                    <span class='fw-medium'>" . __('labels.addons') . ":</span>
                    <ul class='list-unstyled mb-0 ps-3 small'>{$rows}</ul>
                </div>";
    }
}
