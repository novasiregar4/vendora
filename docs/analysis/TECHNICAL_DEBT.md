# Technical debt register

| Priority | Debt | Impact | Evidence | Suggested first action |
|---|---|---|---|---|
| Critical | Exposed destructive/operational routes | data loss and compromise risk | `routes/web.php` operational routes reported at lines 29, 42, 116, 125, 147, 157, 168, 178, 187, 195 | validate middleware in a non-production environment; restrict/replace with authenticated CLI/admin actions |
| Critical | Runtime `dd()` calls | request termination/data disclosure | three backend call sites | remove under a tested hotfix after reproducing pathways |
| High | Backend suite blocked | no regression confidence | duplicate `makeProduct()` declarations | namespace/guard test helpers and rerun suite |
| High | Payment controller coupling | gateway migration and finance regressions | payment/wallet services resolve controllers | introduce provider port and contract tests |
| High | Map keys/configuration spread | leakage, billing, migration risk | hardcoded/placeholder keys and mixed renderers | inventory/rotate/restrict keys, centralize config |
| High | Missing Flutter lockfiles and sparse tests | non-reproducible/mobile regression risk | no lockfiles; default/minimal tests | establish reproducible CI and contract test baseline |
| Medium | Web SSR/export ambiguity | deploy failures | 31 SSR pages while export defaults on | codify one deployment mode and smoke test |
| Medium | Flat address model | Indonesia rollout blocked | no admin hierarchy/codes | design additive normalized schema |
