# High-risk refactoring opportunities

Do not combine these with feature delivery or Indonesia migration.

- Replacing cart/order service orchestration.
- Rewriting delivery-zone geometry or changing coordinate order semantics.
- Replacing the payment controller/service topology.
- Replacing address/order snapshot persistence.
- Migrating global settings structure.
- Switching customer app map provider in a single change.
- Replacing rider background-location service lifecycle.
- Changing web static export/SSR mode with user-facing checkout pages.

Prerequisites: production traffic/observability plan, contract tests, database backup/forward migrations, staged feature flags where possible, and real-device regression scenarios.
