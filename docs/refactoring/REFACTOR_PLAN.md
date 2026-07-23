# Refactor plan

| Phase | Objective | Risk | Exit criteria |
|---|---|---|---|
| 0 | Security/reliability triage | High | operational routes reviewed, debug dumps removed, FCM/refund middleware verified |
| 1 | Restore verification baseline | Medium | backend test suite starts; web/mobile builds/analyzers run in CI; lockfiles policy set |
| 2 | Contract characterization | Medium | API/settings/order/address/payment contract tests cover all clients |
| 3 | Introduce adapters | Medium | payment, formatting, and geocoding interfaces coexist with legacy paths |
| 4 | Incremental migration | High | one provider/locale/address compatibility increment at a time, telemetry and rollback verified |
| 5 | Retire legacy paths | High | all clients upgraded; data backfilled; backward compatibility window elapsed |

This sequence deliberately separates stabilization from business migration. Do not begin gateway/address/provider rewrites before Phase 1 and Phase 2 evidence exist.
