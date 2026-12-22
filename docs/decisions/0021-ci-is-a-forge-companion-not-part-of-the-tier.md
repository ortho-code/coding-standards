# CI is a forge companion, not part of the tier

- **Date:** 2026-08-29 (the application tier)
- **Partly replaced** by [0048](0048-the-github-workflows-are-held-to-containment.md) on 2026-09-30: the GitHub companion's workflow is a `GitHubWorkflow` rule; the Bitbucket companion's pipeline stays a block.
- **Area:** [README](../../README.md), CI

## Decision

`ProjectStandard` carries no CI.
`ProjectGitHubStandard` and `ProjectBitbucketStandard` each carry exactly one managed block, and a consumer declares one of them beside the tier.

This is forced rather than chosen.
**The engine ships no rule that enforces a file's absence** — nothing in `src/Rules` deletes, and its own history records the removal case as never exercised — so a tier that shipped `.github/workflows/standards.yml` would hand a Bitbucket application a workflow it could neither run nor refuse.
Composition is the engine's `SyncConfig::withRuleSet()`, which is additive and folds every rule set's rules in declaration order.

⚠ The composition is real but untested territory: across the whole engine suite and its generated docs there are 86 `withRuleSet` call sites and **not one** chains two.
It is supported by construction, not by a scenario.

## Turned down

- A `forge:` constructor parameter on the tier: one composition point, but the tier grows conditionals and a subclass adding parameters must still thread `?Package` through `Standard::__construct`.
- Naming the companions forge-first (`GitHubProjectStandard`): tier-first sorts the tiers together and makes a mismatched pair visible in the consumer's own config, which is the only place the mistake can be caught: nothing detects `ProjectStandard` declared beside a *package* forge companion.
