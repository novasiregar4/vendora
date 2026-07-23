# Hyperlocal MVP — Payment Gateway Usage

> **NOTE:** No actual source code exists in this repository. The following is **inferred** from the customer-app README architecture description, the `payment_config.dart` reference, and the wallet/commission data structures found in API response samples.

---

## Supported Payment Gateways

The platform integrates **6 payment methods** via a unified abstraction layer:

| # | Gateway | Type | Region Focus |
|---|---|---|---|
| 1 | **Stripe** | Credit/Debit Card | Global |
| 2 | **Razorpay** | Cards, UPI, NetBanking, Wallet | India |
| 3 | **Paystack** | Cards, USSD, Mobile Money | Africa (Nigeria, Ghana, etc.) |
| 4 | **PayPal** | PayPal Balance, Cards | Global |
| 5 | **Flutterwave** | Cards, Mobile Money, Bank Transfer | Africa |
| 6 | **Cash on Delivery (COD)** | Cash (offline) | All regions |

---

## Payment Flow Architecture

```
Customer App
    │
    ├── Place Order (Checkout)
    │       │
    │       ├── POST /api/checkout
    │       │       │
    │       │       ├──> Backend creates `order` (status: pending)
    │       │       └──> Backend returns payment payload
    │       │
    │       ├── POST /api/payments/initiate
    │       │       │
    │       │       └──> Customer redirected to gateway:
    │       │               ├── Stripe Checkout / Elements
    │       │               ├── Razorpay Checkout
    │       │               ├── Paystack Inline
    │       │               ├── PayPal Checkout
    │       │               └── Flutterwave Inline
    │       │
    │       └── [Callback] POST /api/payments/callback
    │               │
    │               ├──> Gateway sends webhook/callback
    │               ├──> Backend verifies signature
    │               └──> Updates `order.payment_status` + `order.status`
    │
    └── Wallet Payment (Alternative)
            │
            └── POST /api/wallet/top-up
                    │
                    └──> Initiates gateway payment for wallet funding
```

---

## Wallet System

The platform has a built-in **virtual wallet** system:

| Feature | Description |
|---|---|
| **Wallet Type** | Prepaid digital wallet (one per user) |
| **Currencies** | Multi-currency support |
| **Balance Tracking** | `wallets` table (current balance) |
| **Transaction Log** | `wallet_transactions` table (credit/debit ledger) |
| **Top-up** | Fund wallet via any supported payment gateway |
| **Payment** | Pay for orders directly from wallet balance |
| **Withdrawal** | Sellers and riders can withdraw earnings |

### Wallet Transaction Types
- `credit` — Top-up, refund, referral bonus, seller commission
- `debit` — Order payment, withdrawal, admin fee

---

## Commission Settlement Flow

Sellers and riders are paid through a commission settlement system:

```
Order Delivered
    │
    ├── Commission entry created (type: credit)
    │   ├── reference_type: 'order_item_delivery'
    │   ├── amount: seller's earning for that item
    │   └── settlement_status: 'pending'
    │
    ├── [Admin Action] Process Settlement
    │   ├── Settled in bulk via admin panel
    │   ├── Transferred to seller's bank account (manual/auto)
    │   └── settlement_status updated to: 'settled'
    │
    └── Seller sees:
        ├── GET /api/seller/commissions → pending commissions
        └── GET /api/seller/commissions/history → settled commissions
```

### Commission Entry Structure (from production API response)
```json
{
  "id": 189,
  "entry_type": "credit",
  "reference_type": "order_item_delivery",
  "reference_id": "1067",
  "description": "Seller earning for delivered Order Item #1067",
  "order": {
    "order_id": 852,
    "order_item_id": 1067,
    "product_title": "Radha Govind 100% Pure California Almonds 500gm",
    "variant_title": "Radha Govind 100% Pure California Almonds 500gm",
    "store_name": "City Square Mart"
  },
  "amount": {
    "raw": 2097,
    "formatted": "₹2,097.00"
  },
  "posted_at": "2026-02-26T10:21:07.000000Z",
  "settled_at": "2026-02-27T15:26:57.000000Z",
  "settlement_status": "settled"
}
```

---

## Payment Configuration

### Customer App Configuration
- **File:** `lib/config/payment_config.dart`
- Allows enabling/disabling specific gateways
- Each gateway has its own initialization credentials

### Backend Configuration (`.env`)
```
STRIPE_KEY=
STRIPE_SECRET=
RAZORPAY_KEY=
RAZORPAY_SECRET=
PAYSTACK_PUBLIC_KEY=
PAYSTACK_SECRET_KEY=
PAYPAL_CLIENT_ID=
PAYPAL_CLIENT_SECRET=
FLUTTERWAVE_PUBLIC_KEY=
FLUTTERWAVE_SECRET_KEY=
```

---

## Gateway-Specific Details

### Stripe
- **Integration:** Stripe Checkout or Payment Elements
- **Backend:** `stripe/stripe-php` (Laravel Cashier or custom integration)
- **Mobile:** Stripe Flutter SDK
- **Web:** Stripe.js / Stripe Elements

### Razorpay
- **Integration:** Razorpay Checkout (standard)
- **Backend:** `razorpay/razorpay-php` SDK
- **Mobile:** Razorpay Flutter plugin
- **Web:** Razorpay.js

### Paystack
- **Integration:** Paystack Inline
- **Backend:** `paystack/paystack-php` or direct HTTP
- **Mobile:** Paystack Flutter SDK
- **Web:** Paystack Inline.js

### PayPal
- **Integration:** PayPal Checkout (REST API)
- **Backend:** PayPal PHP SDK (or direct REST calls)
- **Mobile:** PayPal Flutter plugin
- **Web:** PayPal Buttons SDK

### Flutterwave
- **Integration:** Flutterwave Inline
- **Backend:** Flutterwave PHP SDK (or direct HTTP)
- **Mobile:** Flutterwave Flutter SDK
- **Web:** Flutterwave Inline.js

### Cash on Delivery (COD)
- No real-time payment processing
- Payment collected by rider upon delivery
- Settlement flows through platform's commission system
- Available as a fallback payment option

---

## Security Considerations

- All gateway callbacks are verified with webhook signatures
- Payment intents are created server-side (not client-side)
- Sensitive keys stored in `.env` (backend) — never exposed to client
- Payment method IDs are ephemeral (PCI compliance)
- Order total is re-verified on the backend before payment processing
