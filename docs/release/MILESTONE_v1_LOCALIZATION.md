# Milestone v1 localization

Status: **Prepared, freeze not approved**  
Proposed tag: `v1-localization` (do not create yet)

## Scope

Indonesia-first defaults and presentation adapters for Laravel, customer web, customer app, rider app, and seller app. No API, schema, payment, map, address, delivery, or unrelated business-logic migration.

## Achievements

- Central defaults: Indonesia, Bahasa Indonesia, `Asia/Jakarta`, IDR/Rp, `+62`, Indonesian date/number conventions.
- English fallback and existing language choices retained.
- Shared backend/web/Flutter currency-formatting seams introduced.
- Indonesian resources registered on all surfaces.
- Source-level verification and release evidence created.
- Customer-app English locale mapping and selected legacy display fallbacks repaired during freeze review.

## Known limitations

- Legacy backend/web/Flutter financial and date presentation bypasses remain.
- Flutter Jakarta timezone is declared but not applied consistently.
- Runtime regression/build matrix could not run in this workspace.
- Customer-web SSR i18n and protected-route concerns need focused remediation.
- Git provenance, branch, diff, and tag preparation cannot be validated because this is not a usable Git worktree.

## Translation debt

3,018 entries remain: web 431, customer 733, rider 846, seller 1,008. This is tracked as content debt in `docs/localization/TRANSLATION_BACKLOG.md`.

## Engineering readiness

Configuration architecture: Ready.  
Source guard: Passing.  
Repository release: **Not ready** until the release-report exit criteria pass.

## Recommended next sprint

First close Milestone 1 blockers in a short stabilization sprint: formatter adoption, Flutter Jakarta conversion, fallback tests, web auth/SSR review, and the full build/test matrix. Only after the tag is approved should Sprint 2 plan the OpenStreetMap migration; no OSM implementation was started here.

## Git preparation

Recommended Conventional Commits after applying/reviewing this patch in the authoritative worktree:

1. `fix(localization): close low-risk freeze regressions`
2. `docs(localization): record translation backlog`
3. `docs(release): finalize localization milestone evidence`
4. `chore(release): prepare localization freeze`

After all exit criteria pass, create the annotated tag manually:

```bash
git tag -a v1-localization -m "Milestone 1: Indonesia localization freeze"
```

The command is documentation only; the tag was not created.
