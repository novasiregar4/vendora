# High-risk change zones

1. **Order, cart, and delivery lifecycle.** Services, observers, events, stock, wallet, notifications, and all clients converge here. Require workflow tests and staged rollout.
2. **Payments and wallet.** Webhooks, payment status, refunds, subscriptions, and recharge contracts must remain compatible and idempotent.
3. **Address/delivery zones.** A contract change affects checkout, store discovery, zone availability, rider routing, and historical order snapshots.
4. **Global settings payload.** All client surfaces consume settings; field semantics must be backward compatible.
5. **Customer web global app/API types.** High fan-out TypeScript changes can break auth and SSR/client behavior.
6. **Customer app map/cart; rider tracking.** Large, stateful, platform-integrated files require device-level regression testing.
7. **Backend operational routes and debug calls.** Treat as security/reliability remediation, not routine refactoring.

Before changing a high-risk zone, identify all route/API consumers, existing event/observer effects, financial persistence implications, and platform-specific mobile behavior.
