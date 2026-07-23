# Payment gateway audit

## Supported flows

| Method | Status | Flows evidenced | Callback/webhook/refund |
|---|---|---|---|
| COD | Internal, configuration-sensitive | order checkout | no external settlement |
| Wallet | Internal | order payment, recharge, transactions | backend ledger |
| Stripe | Optional | order, wallet, subscriptions | webhook; refund endpoint exists |
| Razorpay | Optional | order, wallet, subscriptions | webhook; controller refund handling |
| Paystack | Optional | order, wallet, subscriptions | webhook/callback; refund endpoint exists |
| Flutterwave | Optional | order, wallet, subscriptions | webhook; controller refund handling |
| PayPal / bank / PhonePe | Present in web UI paths but disabled or not confirmed | client selection remnants | not confirmed active |
| Midtrans / Xendit | Missing | none | none |

## Architecture

Payment settings and credentials are database-backed. Gateway controllers expose creation, callbacks, webhooks, and selected refund endpoints. Payment status persists through order and transaction records; wallet and subscription flows reuse gateway-specific logic.

## Design risk

`PaymentService` and `WalletService` directly resolve or dispatch to HTTP controllers. This makes payment-provider changes high-risk because orchestration, HTTP presentation, wallet behavior, and settlement semantics are intertwined. New gateways should first be introduced behind a provider interface/adapter while retaining existing endpoints and webhook verification behavior.

## Migration recommendation

Midtrans/Xendit are **high complexity** until controller coupling is reduced. Preserve webhook idempotency, signature verification, refund/partial-refund status mapping, amounts/currency, subscription payments, wallet recharge, POS implications, and client confirmation contracts.
