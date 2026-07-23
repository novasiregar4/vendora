# Workspace

## Purpose

Vendora is a hyperlocal multi-vendor commerce distribution with one Laravel backend/admin/seller portal, one Next.js customer web storefront, and three Flutter clients for customers, sellers, and riders.

## Applications

| Surface | Workspace path | Role |
|---|---|---|
| Backend | `backend-admin-seller-frashcode-v2.1.0` | Laravel API, admin and seller Blade portals, jobs, storage, database migrations |
| Customer web | `customer-web-v2.1.0` | Next.js storefront/PWA |
| Customer app | `customer-app-v2.1.0/hyperLocal-multivendor-eCommerce-customer-app-v2.1.0` | Flutter customer client |
| Seller app | `seller-app-v2.1.0/hyperLocal-multivendor-eCommerce-seller-app-v2.1.0` | Flutter seller client |
| Rider app | `rider-app-v2.1.0/hyperLocal-multivendor-eCommerce-rider-app-v2.1.0` | Flutter delivery client |

The top-level Markdown files predate this knowledge base. Some are useful source notes, but their names and paths describe an earlier layout; prefer the `docs/` material and re-verify before acting on a claim.

## Discovery limits

- No `.git` directory exists at the workspace root or inside the application roots inspected.
- No Docker Compose, Dockerfile, CI workflow, or deployment manifest was found.
- Backend has a local `.env`; secret values were intentionally not inspected or copied into documentation.
