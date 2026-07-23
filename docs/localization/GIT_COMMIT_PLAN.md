# Git commit plan

The workspace `.git` entry is empty and the root is not recognized as a Git worktree. Commits, status attribution, and tag checks cannot be produced from this distribution. Apply and review the patch in the authoritative worktree first.

## Prepared Conventional Commits

1. `fix(localization): close low-risk freeze regressions`
   - Customer English selection and HTML language metadata.
   - Representative web totals and backend chart fallbacks.
   - Source guard extensions.
2. `docs(localization): record translation backlog`
   - The approved 3,018-unit content-debt inventory and prioritization.
3. `docs(release): finalize localization milestone evidence`
   - Audit findings, verification limits, risk, and release exit criteria.
4. `chore(release): prepare localization freeze`
   - Use only after the full PHP/Node/Flutter matrix passes and blockers close.

Do not combine unrelated vendor-source changes. Inspect the authoritative repository's existing diff before staging.

## Tag preparation

Proposed annotated tag: `v1-localization`.

Do not create it while the release report decision is **not approved**. After every exit criterion passes:

```bash
git tag -a v1-localization -m "Milestone 1: Indonesia localization freeze"
```

No tag was created in this workspace.
