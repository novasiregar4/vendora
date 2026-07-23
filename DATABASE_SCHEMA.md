# Hyperlocal MVP — Database Schema

> **NOTE:** No actual source code, migrations, or schema files exist in this repository. The following schema is **inferred** from README documentation files (architecture descriptions) and real API response samples found in `seller-app/lib/screen/more_page/view/earning/model/earnings_readme.md`.

---

## Inferred Database Tables

### 1. `users`
| Column | Type | Notes |
|---|---|---|
| id | bigint, PK | Auto-increment |
| name | varchar(255) | |
| email | varchar(255) | Unique, nullable |
| phone | varchar(20) | Used for Firebase Auth OTP |
| password | varchar(255) | Hashed, nullable for OTP-only users |
| role | enum('customer', 'seller', 'rider', 'admin') | |
| status | enum('active', 'inactive', 'suspended') | |
| avatar | varchar(255) | Profile image URL |
| firebase_uid | varchar(255) | Firebase Auth UID |
| google_maps_key / settings | json | Per-user map preferences |
| created_at | timestamp | |
| updated_at | timestamp | |
| deleted_at | timestamp | Soft deletes |

### 2. `stores` / `vendors`
| Column | Type | Notes |
|---|---|---|
| id | bigint, PK | |
| user_id | bigint, FK → users.id | Store owner |
| name | varchar(255) | Store name (e.g., "City Square Mart", "Bhuj Bus St. store") |
| slug | varchar(255) | URL-friendly name |
| logo | varchar(255) | |
| banner | varchar(255) | |
| description | text | |
| address | text | |
| latitude | decimal(10,7) | For proximity search |
| longitude | decimal(10,7) | |
| phone | varchar(20) | |
| email | varchar(255) | |
| status | enum('active', 'inactive', 'pending') | |
| is_single_store | boolean | If true, restrict orders to one store per transaction |
| delivery_radius | decimal(8,2) | In kilometers |
| created_at | timestamp | |
| updated_at | timestamp | |

### 3. `categories`
| Column | Type | Notes |
|---|---|---|
| id | bigint, PK | |
| name | varchar(255) | |
| slug | varchar(255) | |
| parent_id | bigint, FK → categories.id | Self-referencing for nested categories |
| icon | varchar(255) | |
| image | varchar(255) | |
| status | boolean | |
| sort_order | integer | |
| created_at | timestamp | |
| updated_at | timestamp | |

### 4. `brands`
| Column | Type | Notes |
|---|---|---|
| id | bigint, PK | |
| name | varchar(255) | |
| slug | varchar(255) | |
| logo | varchar(255) | |
| status | boolean | |
| created_at | timestamp | |
| updated_at | timestamp | |

### 5. `products`
| Column | Type | Notes |
|---|---|---|
| id | bigint, PK | |
| store_id | bigint, FK → stores.id | |
| category_id | bigint, FK → categories.id | |
| brand_id | bigint, FK → brands.id | Nullable |
| title | varchar(255) | (e.g., "Radha Govind 100% Pure California Almonds 500gm", "Formal-Shirt") |
| slug | varchar(255) | |
| description | text | |
| images | json | Array of image URLs (carousel) |
| price | decimal(10,2) | |
| compare_price | decimal(10,2) | For discount display |
| unit | varchar(50) | (e.g., "500gm", "1kg", "200 g Pouch", "110 Pieces Jar") |
| stock | integer | |
| status | enum('active', 'inactive', 'out_of_stock') | |
| has_variants | boolean | |
| faqs | json | Product FAQ data |
| created_at | timestamp | |
| updated_at | timestamp | |

### 6. `product_variants`
| Column | Type | Notes |
|---|---|---|
| id | bigint, PK | |
| product_id | bigint, FK → products.id | |
| title | varchar(255) | (e.g., "Blue", "1kg", "Radha Govind 100% Pure California Almonds 500gm") |
| sku | varchar(100) | |
| price | decimal(10,2) | |
| stock | integer | |
| image | varchar(255) | |
| sort_order | integer | |
| created_at | timestamp | |
| updated_at | timestamp | |

### 7. `orders`
| Column | Type | Notes |
|---|---|---|
| id | bigint, PK | (e.g., 852, 850, 849) |
| user_id | bigint, FK → users.id | Customer |
| store_id | bigint, FK → stores.id | |
| order_number | varchar(50) | Unique order reference |
| subtotal | decimal(10,2) | |
| delivery_charge | decimal(10,2) | |
| tax | decimal(10,2) | |
| discount | decimal(10,2) | From promo codes |
| total | decimal(10,2) | |
| status | enum('pending', 'confirmed', 'preparing', 'out_for_delivery', 'delivered', 'cancelled', 'returned') | |
| payment_status | enum('pending', 'paid', 'failed', 'refunded') | |
| payment_method | varchar(50) | (e.g., 'stripe', 'razorpay', 'cod', 'wallet') |
| delivery_address_id | bigint, FK → addresses.id | |
| rider_id | bigint, FK → users.id | Nullable, assigned delivery partner |
| notes | text | Customer notes |
| scheduled_at | timestamp | For scheduled deliveries |
| delivered_at | timestamp | |
| created_at | timestamp | |
| updated_at | timestamp | |

### 8. `order_items`
| Column | Type | Notes |
|---|---|---|
| id | bigint, PK | (e.g., 1067, 1065, 1064) |
| order_id | bigint, FK → orders.id | |
| product_id | bigint, FK → products.id | |
| variant_id | bigint, FK → product_variants.id | Nullable |
| product_title | varchar(255) | Snapshot at time of order |
| variant_title | varchar(255) | Snapshot at time of order |
| quantity | integer | |
| unit_price | decimal(10,2) | |
| total_price | decimal(10,2) | |
| seller_earning | decimal(10,2) | Amount credited to seller |
| commission | decimal(10,2) | Platform commission |
| created_at | timestamp | |

### 9. `delivery_zones`
| Column | Type | Notes |
|---|---|---|
| id | bigint, PK | |
| store_id | bigint, FK → stores.id | |
| name | varchar(255) | |
| coordinates | json/geometry | Polygon or multi-point zone definition |
| base_delivery_charge | decimal(10,2) | |
| per_km_charge | decimal(10,2) | |
| min_order_amount | decimal(10,2) | |
| estimated_delivery_time | integer | In minutes |
| status | boolean | |
| created_at | timestamp | |
| updated_at | timestamp | |

### 10. `addresses`
| Column | Type | Notes |
|---|---|---|
| id | bigint, PK | |
| user_id | bigint, FK → users.id | |
| label | varchar(50) | (e.g., "Home", "Work", "Other") |
| address_line_1 | text | |
| address_line_2 | text | Nullable |
| city | varchar(100) | |
| state | varchar(100) | |
| pincode | varchar(20) | |
| latitude | decimal(10,7) | Geocoded |
| longitude | decimal(10,7) | Geocoded |
| is_default | boolean | |
| created_at | timestamp | |
| updated_at | timestamp | |

### 11. `wallets`
| Column | Type | Notes |
|---|---|---|
| id | bigint, PK | |
| user_id | bigint, FK → users.id | |
| balance | decimal(10,2) | |
| created_at | timestamp | |
| updated_at | timestamp | |

### 12. `wallet_transactions`
| Column | Type | Notes |
|---|---|---|
| id | bigint, PK | |
| wallet_id | bigint, FK → wallets.id | |
| type | enum('credit', 'debit') | |
| amount | decimal(10,2) | |
| reference_type | varchar(50) | (e.g., 'order_payment', 'top_up', 'refund', 'withdrawal') |
| reference_id | varchar(100) | |
| description | text | |
| created_at | timestamp | |

### 13. `commissions` / `seller_earnings`
| Column | Type | Notes |
|---|---|---|
| id | bigint, PK | (e.g., 189, 188, 187) |
| seller_id | bigint, FK → users.id (role=seller) | |
| entry_type | enum('credit', 'debit') | |
| reference_type | varchar(50) | (e.g., 'order_item_delivery', 'order_item_return', 'withdrawal') |
| reference_id | varchar(100) | (e.g., '1067', '1065') |
| description | varchar(255) | (e.g., "Seller earning for delivered Order Item #1067") |
| amount_raw | decimal(10,2) | |
| amount_formatted | varchar(50) | (e.g., "₹2,097.00") |
| settlement_status | enum('pending', 'settled') | |
| posted_at | timestamp | |
| settled_at | timestamp | Nullable until settled |
| created_at | timestamp | |

### 14. `promo_codes` / `coupons`
| Column | Type | Notes |
|---|---|---|
| id | bigint, PK | |
| code | varchar(50) | Unique promo code |
| discount_type | enum('percentage', 'fixed') | |
| discount_value | decimal(10,2) | |
| min_order_amount | decimal(10,2) | |
| max_discount | decimal(10,2) | For percentage type |
| usage_limit | integer | Per code |
| per_user_limit | integer | |
| status | boolean | |
| valid_from | timestamp | |
| valid_until | timestamp | |
| created_at | timestamp | |

### 15. `reviews`
| Column | Type | Notes |
|---|---|---|
| id | bigint, PK | |
| user_id | bigint, FK → users.id | |
| reviewable_type | varchar(50) | ('product', 'seller', 'delivery_boy') |
| reviewable_id | bigint, FK | Polymorphic |
| rating | tinyint(1) | 1–5 stars |
| comment | text | |
| images | json | |
| created_at | timestamp | |

### 16. `settings` / `app_settings`
| Column | Type | Notes |
|---|---|---|
| id | bigint, PK | |
| key | varchar(100) | Unique setting key |
| value | text/json | Setting value |
| created_at | timestamp | |
| updated_at | timestamp | |

---

## Relationships Summary

```
users (1) ──< stores (1) ──< products (1) ──< product_variants
  │                              │
  │                              ├──< order_items
  │                              │
  │                              ├──< reviews (reviewable_type='product')
  │
  ├──< addresses
  ├──< orders (as customer)
  ├──< orders (as rider)
  ├──< wallet (1:1)
  ├──< wallet_transactions
  ├──< commissions (as seller)
  └──< reviews (as reviewer)

stores (1) ──< delivery_zones
stores (1) ──< reviews (reviewable_type='seller')

orders (1) ──< order_items

categories ──< categories (self-referencing: parent_id)
categories (1) ──< products
brands (1) ──< products
```

---

## Key Observations from API Response Samples

- **Currency:** INR (₹) — the platform is India-focused
- **Store examples:** "City Square Mart", "Bhuj Bus St. store"
- **Commission settlement:** Uses a `settlement_status` field (`pending` / `settled`) with separate settled/unsettled API endpoints
- **Reference types:** `order_item_delivery` triggers commission credit, `order_item_return` would trigger a debit
- **Order items carry snapshots** of product/variant titles at time of purchase (not relational references)
- **Pagination** is standard Laravel-style (`current_page`, `last_page`, `per_page`, `total`)
