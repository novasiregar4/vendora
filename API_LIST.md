# Hyperlocal MVP — API List

> **NOTE:** No actual source code or route files exist in this repository. The following API endpoints are **inferred** from README architecture descriptions and real cURL/response samples found in `seller-app/lib/screen/more_page/view/earning/model/earnings_readme.md`. The live production API is hosted at `hypermart.eshopweb.store`.

---

## Base URL

| Environment | Base URL |
|---|---|
| **Production** | `https://hypermart.eshopweb.store/api` |
| **Local Development** | `http://localhost:8000/api` (Laravel artisan serve) |

**Authentication:** Bearer token (`Authorization: Bearer <token>`) obtained via login/register.

---

## 1. Authentication Module

| Method | Endpoint | Description |
|---|---|---|
| POST | `/auth/register` | Customer registration (name, email/phone, password) |
| POST | `/auth/login` | Login with email/phone + password |
| POST | `/auth/otp/send` | Send OTP via Firebase Auth |
| POST | `/auth/otp/verify` | Verify OTP and return auth token |
| POST | `/auth/social` | Social login (Google, Facebook) via Firebase |
| POST | `/auth/logout` | Invalidate current token |
| POST | `/auth/refresh` | Refresh auth token |
| POST | `/password/email` | Send password reset link |
| POST | `/password/reset` | Reset password with token |
| GET | `/user` | Get authenticated user profile |
| PUT | `/user` | Update user profile |
| PUT | `/user/avatar` | Update profile avatar |

---

## 2. Vendor / Store Module

| Method | Endpoint | Description |
|---|---|---|
| GET | `/stores` | List nearby stores (lat/lng query params) |
| GET | `/stores/{store}` | Get store details with products |
| GET | `/stores/{store}/products` | List store products (paginated, filterable) |
| GET | `/stores/{store}/reviews` | Store reviews |
| GET | `/stores/nearby` | Nearby stores by geolocation |
| GET | `/stores/featured` | Featured/promoted stores |

### Seller-Specific Endpoints

| Method | Endpoint | Description |
|---|---|---|
| GET | `/seller/store` | Get authenticated seller's store |
| PUT | `/seller/store` | Update store details |
| GET | `/seller/dashboard` | Dashboard statistics (orders, earnings) |
| GET | `/seller/orders` | Store orders list |
| PUT | `/seller/orders/{order}/status` | Update order status |
| GET | `/seller/products` | Seller's product list |
| POST | `/seller/products` | Create new product |
| PUT | `/seller/products/{product}` | Update product |
| DELETE | `/seller/products/{product}` | Delete product |
| POST | `/seller/products/{product}/variants` | Add product variant |
| PUT | `/seller/products/{product}/variants/{variant}` | Update variant |
| DELETE | `/seller/products/{product}/variants/{variant}` | Delete variant |
| GET | `/seller/commissions` | **Unsettled commissions (credit)** |
| GET | `/seller/commissions/history` | **Settled commissions history** |
| GET | `/seller/commissions/debits` | **Unsettled commissions (debit)** |
| GET | `/seller/analytics` | Sales analytics & reports |

---

## 3. Product / Catalog Module

| Method | Endpoint | Description |
|---|---|---|
| GET | `/products` | List all products (paginated, filterable) |
| GET | `/products/{product}` | Product details with variants, images, FAQs |
| GET | `/products/{product}/reviews` | Product reviews |
| GET | `/categories` | List categories (nested) |
| GET | `/categories/{category}/products` | Products in category |
| GET | `/brands` | List brands |
| GET | `/brands/{brand}/products` | Products by brand |
| GET | `/search` | Full-text product search (q parameter) |
| GET | `/featured-products` | Featured/highlighted products |

---

## 4. Cart Module

| Method | Endpoint | Description |
|---|---|---|
| GET | `/cart` | Get current cart (with items) |
| POST | `/cart/add` | Add item to cart (product_id, variant_id, quantity) |
| PUT | `/cart/items/{item}` | Update cart item quantity |
| DELETE | `/cart/items/{item}` | Remove item from cart |
| POST | `/cart/apply-coupon` | Apply promo code |
| DELETE | `/cart/remove-coupon` | Remove applied coupon |
| POST | `/cart/validate` | Validate cart (stock, pricing, delivery zone) |
| POST | `/cart/clear` | Clear entire cart |
| POST | `/cart/attachments` | Upload attachment (e.g., prescription) for cart items |

---

## 5. Order Module

| Method | Endpoint | Description |
|---|---|---|
| POST | `/checkout` | Place order from cart |
| GET | `/orders` | Customer's order history (paginated) |
| GET | `/orders/{order}` | Order details with items |
| POST | `/orders/{order}/cancel` | Cancel order (within time window) |
| POST | `/orders/{order}/return` | Request return |
| GET | `/orders/{order}/track` | Real-time tracking info |
| POST | `/orders/{order}/rate` | Rate order (product, seller, delivery boy) |

---

## 6. Address Module

| Method | Endpoint | Description |
|---|---|---|
| GET | `/addresses` | User's saved addresses |
| POST | `/addresses` | Add new address (with geocoded lat/lng) |
| PUT | `/addresses/{address}` | Update address |
| DELETE | `/addresses/{address}` | Delete address |
| GET | `/addresses/validate-zone` | Check if address is within delivery zone |

---

## 7. Wallet / Payment Module

| Method | Endpoint | Description |
|---|---|---|
| GET | `/wallet` | Get wallet balance |
| GET | `/wallet/transactions` | Transaction history (paginated) |
| POST | `/wallet/top-up` | Add funds (redirects to payment gateway) |
| POST | `/wallet/withdraw` | Seller/rider withdrawal request |
| POST | `/payments/initiate` | Initiate payment for order |
| POST | `/payments/callback` | Payment gateway callback |
| GET | `/payments/methods` | Available payment methods |

---

## 8. Delivery / Rider Module

| Method | Endpoint | Description |
|---|---|---|
| GET | `/rider/orders/available` | Available orders for pickup |
| GET | `/rider/orders/active` | Rider's active deliveries |
| PUT | `/rider/orders/{order}/accept` | Accept delivery |
| PUT | `/rider/orders/{order}/pickup` | Mark as picked up |
| PUT | `/rider/orders/{order}/deliver` | Mark as delivered |
| GET | `/rider/earnings` | Rider earnings summary |
| GET | `/rider/stats` | Performance statistics |
| PUT | `/rider/status` | Toggle active/inactive status |
| GET | `/rider/gigs` | Gig opportunities |

---

## 9. Reviews & Ratings Module

| Method | Endpoint | Description |
|---|---|---|
| POST | `/reviews` | Submit review (product/seller/delivery_boy) |
| GET | `/reviews?type=product&id={id}` | Get reviews by type and ID |

---

## 10. Notifications Module

| Method | Endpoint | Description |
|---|---|---|
| GET | `/notifications` | User's notifications (paginated) |
| PUT | `/notifications/{notification}/read` | Mark as read |
| PUT | `/notifications/read-all` | Mark all as read |
| POST | `/notifications/device-token` | Register Firebase device token |

---

## 11. Admin Module (Inferred)

| Method | Endpoint | Description |
|---|---|---|
| GET | `/admin/dashboard` | Platform statistics |
| GET | `/admin/users` | Manage users |
| GET | `/admin/stores` | Manage stores (approvals) |
| GET | `/admin/orders` | All platform orders |
| GET | `/admin/settlements` | Commission settlements |
| PUT | `/admin/settlements/{id}` | Process settlement |
| GET | `/admin/settings` | App-wide settings |
| PUT | `/admin/settings` | Update settings |

---

## Confirmed Endpoints (from Production cURL Samples)

These endpoints were confirmed via cURL commands in the earnings_readme.md, targeting `hypermart.eshopweb.store`:

| Method | Endpoint | Response |
|---|---|---|
| `GET` | `/api/seller/commissions?page=1&per_page=10` | `{"success":true,"message":"Unsettled commissions retrieved successfully","data":{...}}` |
| `GET` | `/api/seller/commissions/history?page=1&per_page=10` | `{"success":true,"message":"Settled commissions retrieved successfully","data":{...}}` |
| `GET` | `/api/seller/commissions/debits?page=1&per_page=10` | Same structure as credit |

### Standard API Response Envelope
```json
{
  "success": true,
  "message": "Operation message here",
  "data": {
    "current_page": 1,
    "last_page": 11,
    "per_page": 10,
    "total": 106,
    "data": [ ... ]
  }
}
```

### Commission Entry Object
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
