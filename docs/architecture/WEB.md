# Customer web architecture

## Composition

The Next.js Pages Router application is client-heavy. `_app` assembles global providers, persisted Redux state, settings/Firebase/Maps initialization, layout, and pages. `src/routes/api.ts` is a centralized Axios client to `${NEXT_PUBLIC_ADMIN_PANEL_URL}/api`; no internal Next API implementation was found.

| Area | Static scale |
|---|---:|
| Components | 152 files / about 30,537 lines |
| Pages | 36 files / about 9,011 lines |
| Views | 29 files / about 5,104 lines |
| API client | 1,635 lines / 91 exported calls |
| API type file | 1,421 lines |

## State and boundaries

Redux persists authentication, cart, offline cart, and recently viewed state. SWR supplies settings and selected remote data. Browser bearer cookies are used for normal client calls; SSR parameters are injected for server-side requests. `SettingsContext`, the API client, Location components, gateway components, and i18n resources are the least disruptive extension seams.

## High-change-risk zones

Global layout and `_app`, checkout helpers, API client/types, SSR/export mode, and large authentication/product modal components are broad fan-out changes. Prefer adding narrowly scoped adapters rather than expanding global components.
