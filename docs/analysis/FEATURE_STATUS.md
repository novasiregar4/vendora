# Feature status and gaps

## Implemented, but prioritize regression protection

Identity, catalog, cart, order lifecycle, delivery assignment, zones, wallet, gateway plumbing, notifications, seller administration, and rider earnings have source evidence. They are not equally production-ready: test execution is blocked in backend and thin in clients.

## Partial or configuration-sensitive

- Gateway use is controlled by backend settings. Stripe, Razorpay, Paystack, and Flutterwave code does not prove all are active.
- Web has both Google and OpenStreetMap tracking paths, indicating a transition or duplicate implementation.
- Customer wishlist/wallet BLoC models contain many TODO-style gaps.
- Flutter Firebase configuration files were absent from inspected platform trees.
- Customer web static export versus SSR configuration is unresolved.

## Explicitly absent

No Midtrans, Xendit, Bahasa Indonesia, `id_ID`, default IDR/Asia-Jakarta setup, Nominatim integration, or Indonesian province/regency/district/village address hierarchy was found.
