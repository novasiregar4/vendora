# Midtrans Production Readiness Audit

> **Date:** 2026-07-26  
> **Auditor:** AI Software Engineering Organization  
> **Scope:** 5 repositories — backend, customer-web, customer-app, seller-app, rider-app  
> **Classification:** ⚠️ **PARTIALLY READY**

---

## Executive Summary

Midtrans integration exists and is **structurally complete for the order-payment flow** across the backend (Laravel), customer web (Next.js), and customer mobile app (Flutter). However, it is **not integrated into the existing payment abstraction layer** (`PaymentService`, `PaymentTypeEnum`, `PaymentSettingType`) and is instead implemented via a **parallel architecture** (`PaymentGatewayInterface` → `MidtransAdapter`). This creates a dual-track payment system where Midtrans operates independently from the original 6 gateways.

### Key Findings

| Area | Status | Evidence |
|---|---|---|
| **Backend Controller** | ✅ Exists | [MidtransController.php](file:///d:/platform%20vendore/devi%20ardiani/vendora/backend-admin-seller-frashcode-v2.1.0/app/Http/Controllers/Payments/MidtransController.php) — 214 lines |
| **Backend Adapter** | ✅ Exists | [MidtransAdapter.php](file:///d:/platform%20vendore/devi%20ardiani/vendora/backend-admin-seller-frashcode-v2.1.0/app/Services/Payments/Adapters/MidtransAdapter.php) — 271 lines |
| **API Routes** | ✅ Registered | 4 routes in [api.php](file:///d:/platform%20vendore/devi%20ardiani/vendora/backend-admin-seller-frashcode-v2.1.0/routes/api.php#L302-L306) |
| **Config** | ✅ Exists | [services.php](file:///d:/platform%20vendore/devi%20ardiani/vendora/backend-admin-seller-frashcode-v2.1.0/config/services.php#L44-L49) + [.env.example](file:///d:/platform%20vendore/devi%20ardiani/vendora/backend-admin-seller-frashcode-v2.1.0/.env.example#L80-L84) |
| **Customer Web Component** | ✅ Exists | [Midtrans.tsx](file:///d:/platform%20vendore/devi%20ardiani/vendora/customer-web-v2.1.0/src/components/PaymentGateway/Midtrans.tsx) — 202 lines |
| **Customer App Service** | ✅ Exists | [midtrans_service.dart](file:///d:/platform%20vendore/devi%20ardiani/vendora/customer-app-v2.1.0/lib/services/midtrans_service.dart) — 116 lines |
| **PaymentTypeEnum** | ❌ Missing | No `MIDTRANS` case in [PaymentTypeEnum.php](file:///d:/platform%20vendore/devi%20ardiani/vendora/backend-admin-seller-frashcode-v2.1.0/app/Enums/Payment/PaymentTypeEnum.php) |
| **PaymentService** | ❌ Not wired | No Midtrans case in [PaymentService.php](file:///d:/platform%20vendore/devi%20ardiani/vendora/backend-admin-seller-frashcode-v2.1.0/app/Services/PaymentService.php) |
| **Admin UI** | ❌ Missing | No Midtrans section in [payment.blade.php](file:///d:/platform%20vendore/devi%20ardiani/vendora/backend-admin-seller-frashcode-v2.1.0/resources/views/admin/settings/payment.blade.php) |
| **Seller App** | ❌ No integration | Zero Midtrans references |
| **Rider App** | N/A | Not applicable (riders don't process payments) |
| **Composer SDK** | ⚠️ Not installed | No `midtrans/midtrans-php` in [composer.json](file:///d:/platform%20vendore/devi%20ardiani/vendora/backend-admin-seller-frashcode-v2.1.0/composer.json) — uses direct HTTP calls instead |

---

## Task 1: Gateway Discovery

### All Payment Gateways Found

| Gateway | Backend | Customer Web | Customer App | Seller App | Rider App | Status |
|---|---|---|---|---|---|---|
| **Stripe** | ✅ [StripeController](file:///d:/platform%20vendore/devi%20ardiani/vendora/backend-admin-seller-frashcode-v2.1.0/app/Http/Controllers/Payments/StripeController.php) (599 lines) | ✅ [Stripe.tsx](file:///d:/platform%20vendore/devi%20ardiani/vendora/customer-web-v2.1.0/src/components/PaymentGateway/Stripe.tsx) | ✅ `flutter_stripe` | ❌ | ❌ | **Fully integrated** |
| **Razorpay** | ✅ [RazorpayController](file:///d:/platform%20vendore/devi%20ardiani/vendora/backend-admin-seller-frashcode-v2.1.0/app/Http/Controllers/Payments/RazorpayController.php) (644 lines) | ✅ [RazorPay.tsx](file:///d:/platform%20vendore/devi%20ardiani/vendora/customer-web-v2.1.0/src/components/PaymentGateway/RazorPay.tsx) | ✅ `razorpay_flutter` | ❌ | ❌ | **Fully integrated** |
| **Paystack** | ✅ [PaystackController](file:///d:/platform%20vendore/devi%20ardiani/vendora/backend-admin-seller-frashcode-v2.1.0/app/Http/Controllers/Payments/PaystackController.php) (31KB) | ✅ [Paystack.tsx](file:///d:/platform%20vendore/devi%20ardiani/vendora/customer-web-v2.1.0/src/components/PaymentGateway/Paystack.tsx) | ✅ `pay_with_paystack` | ❌ | ❌ | **Fully integrated** |
| **Flutterwave** | ✅ [FlutterwaveController](file:///d:/platform%20vendore/devi%20ardiani/vendora/backend-admin-seller-frashcode-v2.1.0/app/Http/Controllers/Payments/FlutterwaveController.php) (28KB) | ✅ [FlutterwavePayment.tsx](file:///d:/platform%20vendore/devi%20ardiani/vendora/customer-web-v2.1.0/src/components/PaymentGateway/FlutterwavePayment.tsx) | ❌ | ❌ | ❌ | **Partially integrated** |
| **Midtrans** | ✅ [MidtransController](file:///d:/platform%20vendore/devi%20ardiani/vendora/backend-admin-seller-frashcode-v2.1.0/app/Http/Controllers/Payments/MidtransController.php) + [Adapter](file:///d:/platform%20vendore/devi%20ardiani/vendora/backend-admin-seller-frashcode-v2.1.0/app/Services/Payments/Adapters/MidtransAdapter.php) | ✅ [Midtrans.tsx](file:///d:/platform%20vendore/devi%20ardiani/vendora/customer-web-v2.1.0/src/components/PaymentGateway/Midtrans.tsx) | ✅ [midtrans_service.dart](file:///d:/platform%20vendore/devi%20ardiani/vendora/customer-app-v2.1.0/lib/services/midtrans_service.dart) | ❌ | ❌ | **Partially integrated** (see below) |
| **Xendit** | ✅ [XenditController](file:///d:/platform%20vendore/devi%20ardiani/vendora/backend-admin-seller-frashcode-v2.1.0/app/Http/Controllers/Payments/XenditController.php) + Adapter | ✅ [Xendit.tsx](file:///d:/platform%20vendore/devi%20ardiani/vendora/customer-web-v2.1.0/src/components/PaymentGateway/Xendit.tsx) | ❌ | ❌ | ❌ | **Partially integrated** |
| **COD** | ✅ Enum exists | ✅ | ✅ | ❌ | ❌ | **Fully integrated** |
| **Wallet** | ✅ WalletService | ✅ | ✅ | ✅ | ✅ | **Fully integrated** |
| **Bank Transfer** | ✅ Backend | ✅ [BankTransfer.tsx](file:///d:/platform%20vendore/devi%20ardiani/vendora/customer-web-v2.1.0/src/components/PaymentGateway/BankTransfer.tsx) | ❌ | ❌ | ❌ | **Partially integrated** |
| **PayPal** | ❌ | ❌ | ❌ | ❌ | ❌ | **Not implemented** (only in docs) |

### Gateway Architecture: Two Parallel Systems

```mermaid
graph TD
    A["Payment Request"] --> B{Which System?}
    B -->|"Legacy Gateways"| C["PaymentService.php"]
    C --> D["PaymentTypeEnum switch"]
    D --> E["StripeController"]
    D --> F["RazorpayController"]
    D --> G["PaystackController"]
    D --> H["FlutterwaveController"]
    
    B -->|"Indonesia Gateways"| I["PaymentGatewayManager"]
    I --> J["PaymentGatewayInterface"]
    J --> K["MidtransAdapter"]
    J --> L["XenditAdapter"]
    
    style K fill:#ffcc00,stroke:#333,stroke-width:2px
    style L fill:#ffcc00,stroke:#333,stroke-width:2px
```

> [!IMPORTANT]
> Midtrans and Xendit use a **completely separate adapter pattern** (`PaymentGatewayInterface`) from the legacy gateways. They are NOT wired into `PaymentService.php`, `PaymentTypeEnum`, or the admin settings UI.

---

## Task 2: Midtrans Integration Deep-Dive

### API Integration

| Component | Status | Details |
|---|---|---|
| **Snap API (Token)** | ✅ | `POST /api/payment/midtrans/token` → [MidtransController::createToken](file:///d:/platform%20vendore/devi%20ardiani/vendora/backend-admin-seller-frashcode-v2.1.0/app/Http/Controllers/Payments/MidtransController.php#L31-L148) |
| **Snap Redirect** | ✅ | `redirect_url` returned in token response |
| **Transaction Status** | ✅ | `GET /api/payment/midtrans/status/{orderId}` → [MidtransController::getStatus](file:///d:/platform%20vendore/devi%20ardiani/vendora/backend-admin-seller-frashcode-v2.1.0/app/Http/Controllers/Payments/MidtransController.php#L154-L176) |
| **Core API** | ❌ | Not implemented — Snap-only approach |
| **Charge API** | ❌ | Not implemented (Snap handles this) |

### Key Configuration

| Config Key | Source | Value |
|---|---|---|
| `MIDTRANS_MERCHANT_ID` | `.env` → `config('services.midtrans.merchant_id')` | Empty by default |
| `MIDTRANS_CLIENT_KEY` | `.env` → `config('services.midtrans.client_key')` | Empty by default |
| `MIDTRANS_SERVER_KEY` | `.env` → `config('services.midtrans.server_key')` | Empty by default |
| `MIDTRANS_IS_PRODUCTION` | `.env` → `config('services.midtrans.is_production')` | `false` (sandbox default) |
| `NEXT_PUBLIC_MIDTRANS_CLIENT_KEY` | Customer web `.env` | Not defined in `.env.example` |

### Implementation Approach

The Midtrans adapter uses **direct HTTP calls** via Laravel's `Http` facade (not the official `midtrans/midtrans-php` SDK):

```php
// From MidtransAdapter.php L64-L66
$response = Http::withBasicAuth($this->serverKey, '')
    ->acceptJson()
    ->post($this->snapBaseUrl, $payload);
```

> [!NOTE]
> This is a valid approach — Midtrans Snap API is a simple REST API. The official PHP SDK is essentially a thin wrapper around the same HTTP calls. No SDK dependency is required.

---

## Task 3: Payment Flow Verification

### Midtrans Payment Flow

```
Step                    │ Status │ Implementation Location
────────────────────────┼────────┼─────────────────────────────────
1. Checkout             │ ✅     │ Customer Web: Midtrans.tsx, Customer App: midtrans_service.dart
2. Create Transaction   │ ✅     │ MidtransController::createToken → Order lookup + payload build
3. Generate Snap Token  │ ✅     │ MidtransAdapter::createTransaction → Snap API call
4. Payment Page         │ ✅     │ window.snap.pay() in Midtrans.tsx / WebView redirect in Flutter
5. Callback (client)    │ ✅     │ onSuccess/onPending/onError/onClose handlers in Midtrans.tsx
6. Webhook (server)     │ ✅     │ POST /api/webhook/midtrans → MidtransController::handleWebhook
7. Payment Status       │ ✅     │ MidtransAdapter::processWebhook → OrderPaymentTransaction update
8. Order Status Update  │ ✅     │ Order::capturePayment() + OrderItem::capturePayment()
9. Notification         │ ⚠️     │ Not explicitly triggered from Midtrans webhook (FCM push is triggered by order status change in other flows — needs verification)
```

> [!WARNING]
> **Step 9 (Notification)**: The Midtrans webhook adapter calls `Order::capturePayment()` and `OrderItem::capturePayment()`, which should trigger order status change events. However, there is no explicit FCM notification dispatch in the Midtrans webhook path — this depends on whether `capturePayment` fires Laravel events internally. This needs verification.

---

## Task 4: Webhook Verification

### Webhook Endpoints

| Route | Method | Handler |
|---|---|---|
| `/api/webhook/midtrans` | POST | [MidtransController::handleWebhook](file:///d:/platform%20vendore/devi%20ardiani/vendora/backend-admin-seller-frashcode-v2.1.0/app/Http/Controllers/Payments/MidtransController.php#L182-L212) |
| `/api/midtrans/webhook` | POST | Same handler (alias) |

### Signature Verification ✅

```php
// MidtransAdapter.php L98-L129
// Formula: SHA512(order_id + status_code + gross_amount + ServerKey)
$rawSignatureString = $orderId . $statusCode . $grossAmount . $this->serverKey;
$calculatedSignature = hash('sha512', $rawSignatureString);
hash_equals($calculatedSignature, (string) $incomingSignature);
```

This is the **correct Midtrans signature formula** per their official documentation.

### Transaction Status Handling

| Midtrans Status | Mapped Status | Action |
|---|---|---|
| `capture` (fraud: `accept`) | `COMPLETED` | ✅ `Order::capturePayment()` |
| `capture` (fraud: other) | `PENDING` | ✅ Awaits fraud review |
| `settlement` | `COMPLETED` | ✅ `Order::capturePayment()` |
| `pending` | `PENDING` | ✅ No action |
| `cancel` | `FAILED` | ✅ Recorded |
| `deny` | `FAILED` | ✅ Recorded |
| `expire` | `FAILED` | ✅ Recorded |
| `refund` | ❌ Not handled | ⚠️ Missing from webhook switch |
| `chargeback` | ❌ Not handled | ⚠️ Missing from webhook |

### Duplicate Notification Handling ✅

```php
// MidtransAdapter.php L200-L204
$existingTx = OrderPaymentTransaction::where('transaction_id', $transactionId)->first();
if ($existingTx && (string) $existingTx->payment_status === (string) PaymentStatusEnum::COMPLETED()) {
    Log::info("Duplicate callback ignored for COMPLETED transaction");
    return true;
}
```

### Replay Protection ✅

```php
// MidtransAdapter.php L206-L210
// Prevents invalid status transition (COMPLETED → FAILED via replay)
if ((string) $order->payment_status === (string) PaymentStatusEnum::COMPLETED() 
    && $paymentStatus !== PaymentStatusEnum::COMPLETED()) {
    return true;
}
```

---

## Task 5: Database Verification

### Payment Transaction Table

The [OrderPaymentTransaction](file:///d:/platform%20vendore/devi%20ardiani/vendora/backend-admin-seller-frashcode-v2.1.0/app/Models/OrderPaymentTransaction.php) model has all required fields:

| Field | Status | Notes |
|---|---|---|
| `transaction_id` | ✅ | Midtrans transaction ID stored |
| `order_id` | ✅ | Links to orders table |
| `payment_status` | ✅ | Uses `PaymentStatusEnum` |
| `amount` | ✅ | `decimal:2` cast |
| `payment_method` | ✅ | Stored as `'midtrans'` string |
| `currency` | ✅ | Stored as `'IDR'` |
| `payment_details` | ✅ | Full webhook payload stored as JSON |
| `message` | ✅ | Status message stored |
| `fraud_status` | ⚠️ | Not a dedicated column — stored within `payment_details` JSON |
| `settlement_time` | ⚠️ | Not a dedicated column — available in webhook payload within `payment_details` |
| `callback_log` | ✅ | Effectively stored via `payment_details` JSON field |

> [!NOTE]
> The `payment_method` field stores `'midtrans'` as a plain string, NOT using the `PaymentTypeEnum` enum — because there is no `MIDTRANS` case defined in that enum. This is functionally correct but architecturally inconsistent with other gateways.

---

## Task 6: Configuration Status

### Backend Configuration

| Item | Status | Location |
|---|---|---|
| `config/services.php` Midtrans block | ✅ | [services.php L44-49](file:///d:/platform%20vendore/devi%20ardiani/vendora/backend-admin-seller-frashcode-v2.1.0/config/services.php#L44-L49) |
| `.env.example` entries | ✅ | [.env.example L80-84](file:///d:/platform%20vendore/devi%20ardiani/vendora/backend-admin-seller-frashcode-v2.1.0/.env.example#L80-L84) |
| Server key config | ✅ | `MIDTRANS_SERVER_KEY` → `config('services.midtrans.server_key')` |
| Client key config | ✅ | `MIDTRANS_CLIENT_KEY` → `config('services.midtrans.client_key')` |
| Merchant ID config | ✅ | `MIDTRANS_MERCHANT_ID` → `config('services.midtrans.merchant_id')` |
| Production/Sandbox mode | ✅ | `MIDTRANS_IS_PRODUCTION` → defaults to `false` (sandbox) |
| Webhook URL (Notification URL) | ✅ | Registered as named route `midtrans.webhook` |
| Callback URL (finish) | ✅ | `config('app.url') . '/payment/finish'` (configurable via `finish_url` param) |
| Timeout | ⚠️ | No explicit timeout set on HTTP client calls in `MidtransAdapter` |

### Frontend Configuration

| Item | Status | Notes |
|---|---|---|
| `NEXT_PUBLIC_MIDTRANS_CLIENT_KEY` | ⚠️ | Read via `globalThis.process.env` but **NOT defined in any `.env.example`** |
| `isProduction` prop | ✅ | Defaults to `false` (sandbox) — must be set per deployment |

### Admin Panel Settings

| Item | Status | Notes |
|---|---|---|
| Midtrans in `PaymentSettingType` | ❌ | No Midtrans fields in [PaymentSettingType.php](file:///d:/platform%20vendore/devi%20ardiani/vendora/backend-admin-seller-frashcode-v2.1.0/app/Types/Settings/PaymentSettingType.php) |
| Midtrans in admin payment settings UI | ❌ | No section in [payment.blade.php](file:///d:/platform%20vendore/devi%20ardiani/vendora/backend-admin-seller-frashcode-v2.1.0/resources/views/admin/settings/payment.blade.php) |
| Test payment button for Midtrans | ❌ | Not available |

> [!IMPORTANT]
> Unlike Stripe/Razorpay/Paystack/Flutterwave, Midtrans keys **cannot be configured from the admin panel**. They must be set directly in the `.env` file on the server. This is a significant operational difference that affects non-technical administrators.

---

## Task 7: Frontend Verification

### Customer Web (Next.js) — [Midtrans.tsx](file:///d:/platform%20vendore/devi%20ardiani/vendora/customer-web-v2.1.0/src/components/PaymentGateway/Midtrans.tsx)

| UI Element | Status | Details |
|---|---|---|
| Checkout UI | ✅ | Payment card with description + button |
| Payment Button | ✅ | "Bayar via Midtrans" button with disabled state while SDK loads |
| Loading State | ✅ | `isLoading`, `isProcessing`, `!sdkReady` states all handled |
| Success State | ✅ | Toast: "Pembayaran Berhasil!" + `onSuccess()` callback |
| Failure State | ✅ | Toast: "Pembayaran Gagal!" + error details |
| Pending State | ✅ | Toast: "Menunggu Pembayaran" + instruction message |
| Close/Cancel | ✅ | Toast: "Pembayaran Dibatalkan" |
| Retry Flow | ✅ | User can click button again after cancel/error |
| SDK Loading | ✅ | Dynamic script injection of Snap SDK (sandbox or production URL) |

### Customer App (Flutter) — [midtrans_service.dart](file:///d:/platform%20vendore/devi%20ardiani/vendora/customer-app-v2.1.0/lib/services/midtrans_service.dart)

| Component | Status | Details |
|---|---|---|
| Token Request | ✅ | `MidtransService.getSnapToken()` via Dio HTTP |
| Response Model | ✅ | `MidtransSnapResponse` (snapToken, redirectUrl, orderId) |
| Status Check | ✅ | `MidtransService.checkTransactionStatus()` |
| WebView Payment | ⚠️ | Uses `redirect_url` for WebView — but no explicit WebView integration file found (needs screen-level wiring) |
| Error Handling | ✅ | DioException catch with error message extraction |

> [!WARNING]
> The Flutter customer app has the `MidtransService` class but **no evidence of a checkout screen** that actually imports and uses it. The service file exists in `lib/services/` but it needs to be wired into the checkout BLoC/screen.

### Seller App — ❌ No Midtrans integration

Not applicable for seller payments. Sellers receive commissions via wallet, not through Midtrans.

### Rider App — N/A

Riders don't process customer payments.

---

## Task 8: Security Review

### Server Key Protection

| Check | Status | Details |
|---|---|---|
| Server key in `.env` only | ✅ | Read via `config('services.midtrans.server_key')` — never in frontend code |
| Server key never in API response | ✅ | Only used for `Http::withBasicAuth()` server-side |
| Server key not logged | ✅ | No logging of key values |

### Client Key Usage

| Check | Status | Details |
|---|---|---|
| Client key used only for Snap SDK init | ✅ | Set as `data-client-key` attribute on script tag |
| Client key exposure level | ✅ | Client keys are designed to be public — this is correct per Midtrans docs |

### Webhook Security

| Check | Status | Details |
|---|---|---|
| SHA512 signature verification | ✅ | Correct Midtrans formula: `SHA512(order_id + status_code + gross_amount + ServerKey)` |
| `hash_equals` for timing-safe comparison | ✅ | [MidtransAdapter.php L121](file:///d:/platform%20vendore/devi%20ardiani/vendora/backend-admin-seller-frashcode-v2.1.0/app/Services/Payments/Adapters/MidtransAdapter.php#L121) |
| Missing fields rejection | ✅ | Returns `false` if any required field is null |
| Merchant ID cross-check | ✅ | Validates incoming `merchant_id` against configured value |

### Amount Verification

| Check | Status | Details |
|---|---|---|
| Webhook amount vs order amount | ✅ | `abs($grossAmount - $orderTotal) > 0.01` check in [MidtransAdapter.php L182](file:///d:/platform%20vendore/devi%20ardiani/vendora/backend-admin-seller-frashcode-v2.1.0/app/Services/Payments/Adapters/MidtransAdapter.php#L182) |
| Currency validation | ✅ | Rejects non-IDR currencies |

### Replay Protection

| Check | Status | Details |
|---|---|---|
| Duplicate callback idempotency | ✅ | Checks if transaction already COMPLETED before processing |
| Invalid status transition prevention | ✅ | Ignores COMPLETED → FAILED transitions |
| DB row locking | ✅ | Uses `lockForUpdate()` for order row [L174](file:///d:/platform%20vendore/devi%20ardiani/vendora/backend-admin-seller-frashcode-v2.1.0/app/Services/Payments/Adapters/MidtransAdapter.php#L174) |

### HTTPS

| Check | Status | Details |
|---|---|---|
| Snap API URL uses HTTPS | ✅ | `https://app.midtrans.com/snap/v1/transactions` and sandbox equivalent |
| Webhook endpoint should be HTTPS | ⚠️ | Server configuration — must ensure production deployment uses HTTPS |

> [!TIP]
> The Midtrans integration has **stronger security than some of the legacy gateways**. The `MidtransAdapter` implements amount verification, merchant ID validation, row-level locking, and replay protection — features that the `StripeController` and `RazorpayController` do not all have.

---

## Task 9: Production Readiness Classification

### ⚠️ PARTIALLY READY

### What IS Ready

1. **Backend Snap API integration** — Complete and functional
2. **Webhook handler** — Correct signature verification, status mapping, idempotency
3. **API routes** — Properly registered (4 routes)
4. **Config structure** — `.env` → `config/services.php` → Adapter
5. **Customer web component** — Full Snap SDK integration with all UI states
6. **Customer app service** — Token request and status check
7. **Security** — Above-average implementation (amount check, merchant ID check, replay protection, row locking)
8. **Refund API** — Implemented in MidtransAdapter

### What is NOT Ready

| Gap | Severity | Impact |
|---|---|---|
| No `MIDTRANS` case in `PaymentTypeEnum` | 🔴 Critical | Order creation flow may reject `midtrans` as payment method if it goes through `PaymentService` validation |
| Not wired into `PaymentService` | 🔴 Critical | `verifyOnlinePayment()` and `processOrderRefund()` will fall to `default` case for Midtrans |
| No admin panel UI for Midtrans config | 🟡 Medium | Admins cannot enable/disable or configure Midtrans credentials from dashboard |
| No `PaymentSettingType` fields | 🟡 Medium | Cannot validate or persist Midtrans settings through admin settings system |
| `NEXT_PUBLIC_MIDTRANS_CLIENT_KEY` not in `.env.example` | 🟡 Medium | Deploy scripts may not set this env var |
| Customer app checkout screen not wired | 🟡 Medium | `MidtransService` exists but no evidence of screen integration |
| `refund` webhook status not handled | 🟠 Low | Refund notifications from Midtrans won't update order status |
| `chargeback` webhook not handled | 🟠 Low | Chargeback notifications won't be processed |
| No timeout on HTTP client | 🟠 Low | Could cause hanging requests in edge cases |
| Seller app no Midtrans | ✅ N/A | Not applicable — sellers use wallet/commission system |

---

## Missing Components

### Must-Fix Before Production

1. **Add `MIDTRANS` to `PaymentTypeEnum`** — Without this, the existing order creation validation and payment method tracking won't recognize Midtrans
2. **Wire Midtrans into `PaymentService`** — Add cases for `verifyOnlinePayment()`, `prePaymentOrderVerification()`, `postPaymentInitialtion()`, and `processOrderRefund()`
3. **Set `NEXT_PUBLIC_MIDTRANS_CLIENT_KEY`** in customer web `.env.example`

### Should-Fix for Operational Readiness

4. Add Midtrans section to admin payment settings UI
5. Add `PaymentSettingType` fields for Midtrans (enable/disable, mode, keys)
6. Handle `refund` and `chargeback` webhook statuses
7. Wire `MidtransService` into customer app checkout BLoC/screen
8. Add HTTP timeout to MidtransAdapter HTTP calls

---

## Production Risks

| Risk | Probability | Impact | Mitigation |
|---|---|---|---|
| Order creation rejects `midtrans` payment method | High | Payments fail silently | Add to `PaymentTypeEnum` |
| Refund via `PaymentService` ignores Midtrans | Medium | Admin refund actions fail for Midtrans orders | Add case to `processOrderRefund()` |
| Server key left empty in production `.env` | Medium | All Midtrans API calls fail | Pre-deploy checklist |
| Sandbox mode left on in production | Medium | Real payments go to sandbox | Verify `MIDTRANS_IS_PRODUCTION=true` |
| Customer web client key not set | Medium | Snap SDK fails to load | Add to deploy config |
| No admin visibility for Midtrans settings | Low | Operational friction | Add admin UI section |

---

## Files Related to Midtrans

### Backend (Laravel)

| File | Role | Lines |
|---|---|---|
| [MidtransController.php](file:///d:/platform%20vendore/devi%20ardiani/vendora/backend-admin-seller-frashcode-v2.1.0/app/Http/Controllers/Payments/MidtransController.php) | HTTP controller (token, status, webhook) | 214 |
| [MidtransAdapter.php](file:///d:/platform%20vendore/devi%20ardiani/vendora/backend-admin-seller-frashcode-v2.1.0/app/Services/Payments/Adapters/MidtransAdapter.php) | Business logic adapter | 271 |
| [PaymentGatewayManager.php](file:///d:/platform%20vendore/devi%20ardiani/vendora/backend-admin-seller-frashcode-v2.1.0/app/Services/Payments/PaymentGatewayManager.php) | Factory for Midtrans/Xendit | 36 |
| [PaymentGatewayInterface.php](file:///d:/platform%20vendore/devi%20ardiani/vendora/backend-admin-seller-frashcode-v2.1.0/app/Interfaces/PaymentGatewayInterface.php) | Adapter contract | 50 |
| [api.php](file:///d:/platform%20vendore/devi%20ardiani/vendora/backend-admin-seller-frashcode-v2.1.0/routes/api.php#L302-L306) | Route registration | 4 routes |
| [services.php](file:///d:/platform%20vendore/devi%20ardiani/vendora/backend-admin-seller-frashcode-v2.1.0/config/services.php#L44-L49) | Config keys | 6 lines |
| [.env.example](file:///d:/platform%20vendore/devi%20ardiani/vendora/backend-admin-seller-frashcode-v2.1.0/.env.example#L80-L84) | Environment template | 5 lines |

### Files That NEED Midtrans Added

| File | What's Missing |
|---|---|
| [PaymentTypeEnum.php](file:///d:/platform%20vendore/devi%20ardiani/vendora/backend-admin-seller-frashcode-v2.1.0/app/Enums/Payment/PaymentTypeEnum.php) | `case MIDTRANS = 'midtransPayment'` |
| [PaymentService.php](file:///d:/platform%20vendore/devi%20ardiani/vendora/backend-admin-seller-frashcode-v2.1.0/app/Services/PaymentService.php) | Switch cases for Midtrans in all methods |
| [PaymentSettingType.php](file:///d:/platform%20vendore/devi%20ardiani/vendora/backend-admin-seller-frashcode-v2.1.0/app/Types/Settings/PaymentSettingType.php) | Midtrans config fields + validation |
| [payment.blade.php](file:///d:/platform%20vendore/devi%20ardiani/vendora/backend-admin-seller-frashcode-v2.1.0/resources/views/admin/settings/payment.blade.php) | Midtrans admin settings section |

### Customer Web (Next.js)

| File | Role |
|---|---|
| [Midtrans.tsx](file:///d:/platform%20vendore/devi%20ardiani/vendora/customer-web-v2.1.0/src/components/PaymentGateway/Midtrans.tsx) | Snap SDK integration component |

### Customer App (Flutter)

| File | Role |
|---|---|
| [midtrans_service.dart](file:///d:/platform%20vendore/devi%20ardiani/vendora/customer-app-v2.1.0/lib/services/midtrans_service.dart) | Token request + status check service |

---

## Recommended Next Actions

> [!CAUTION]
> The mission scope says "Do NOT implement new payment features" and "Only inspect, verify, and fix configuration issues if they prevent the existing Midtrans integration from functioning." Based on this, the following are **configuration-level fixes** that would enable the already-implemented Midtrans code to function:

### Priority 1 — Configuration Fixes (Within Mission Scope)

1. **Add `MIDTRANS` enum case** to `PaymentTypeEnum.php` — This is a configuration/registration issue preventing existing code from working, not a new feature
2. **Ensure `.env` has Midtrans keys populated** — Empty keys will cause `InvalidArgumentException` on first API call
3. **Add `NEXT_PUBLIC_MIDTRANS_CLIENT_KEY`** to customer web `.env.example`

### Priority 2 — Integration Wiring (May Exceed Mission Scope)

4. Add Midtrans cases to `PaymentService.php` switch statements
5. Add Midtrans fields to `PaymentSettingType.php` 
6. Add Midtrans section to `payment.blade.php` admin UI
7. Handle `refund` / `chargeback` webhook statuses in `MidtransAdapter`

### Priority 3 — Operational Readiness

8. Set `MIDTRANS_IS_PRODUCTION=true` on production server
9. Configure Midtrans dashboard webhook URL to point to `https://{domain}/api/webhook/midtrans`
10. Verify `Order::capturePayment()` triggers FCM notifications
11. Wire `MidtransService` into Flutter customer app checkout screen
