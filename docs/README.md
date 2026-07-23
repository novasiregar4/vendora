# Engineering Knowledge Base

Generated on 2026-07-20 from a documentation-only, source-led audit of the Vendora distribution workspace. It is the starting point for future implementation work; it does not replace focused design or runtime verification for a change.

## Reading order

1. [Executive summary](EXECUTIVE_SUMMARY.md) for priority and risk.
2. [Workspace inventory](inventory/WORKSPACE.md) and [system overview](architecture/SYSTEM_OVERVIEW.md) for scope.
3. The applicable surface document: backend, web, customer, seller, or rider.
4. Cross-cutting audits in `analysis/`, then database and API references.
5. [Safe refactor plan](refactoring/REFACTOR_PLAN.md) before altering existing logic.
6. [Localization architecture](localization/LOCALIZATION_ARCHITECTURE.md) for the Indonesia-first defaults and rollout rules.
7. [Milestone 1 summary](MILESTONE_1_SUMMARY.md) and [localization release report](release/LOCALIZATION_RELEASE_REPORT.md) for the current freeze decision and blockers.

## Evidence and limits

Facts marked **verified** were read from source or a command result. The Laravel route inventory was runtime-verified. Web and Flutter findings are primarily static because dependencies/SDKs were unavailable or their normal commands mutate source. The workspace root is a vendor-style distribution, not a Git worktree; no revision history, CI run, or production deployment state was available.

## Scope guardrail

This knowledge base makes no production-code changes. Treat discovered security and reliability issues as triage items, validate them in the target environment, and use additive seams where possible.
