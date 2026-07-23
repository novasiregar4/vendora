# Repositories and ownership boundaries

This checkout is a multi-application source distribution rather than a repository collection with recorded Git history. Treat each application root as an independently buildable unit and keep cross-surface API contracts explicit.

| Unit | Primary implementation | Primary consumers | Contract boundary |
|---|---|---|---|
| Laravel backend | PHP/Laravel | all clients, admin, seller portal | REST endpoints, settings payloads, database, webhooks |
| Customer web | TypeScript/Next.js | browser customers | `/api` backend endpoints, settings, Firebase |
| Customer mobile | Dart/Flutter | iOS/Android customers | `/api` customer endpoints, payment handoffs |
| Seller mobile | Dart/Flutter | sellers | `/api/seller` endpoints |
| Rider mobile | Dart/Flutter | riders | `/api/delivery-boy` endpoints |

## Version-control consequence

No Git status, branch, commit history, upstream remote, or merge-base comparison can be produced from this workspace. Future work should initialize or obtain the authoritative repository before attempting an upstream merge, release commit, or provenance-sensitive security fix.
