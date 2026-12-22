# `app-outdated` stays out of what the standard aggregates, not out of every `app-checks`

- **Date:** 2026-09-29 (adopting on the 0.3 engine)
- **Area:** [README](../../README.md), the scripts

## Decision

[0027](0027-app-outdated-is-declared-and-not-aggregated.md) keeps `app-outdated` out of `app-checks` because it fails on other people's release cadence.
On the 0.3 engine that decision governs what the standard itself declares into the aggregate, and nothing more: a repository whose own `app-checks` already runs `@app-outdated` keeps it, because a step a repository added is its own.
The first consumer is exactly that case — its `app-checks` opens with `@app-outdated`, and after adoption it reads `["@app-sync-check", "@app-outdated", "@app-ec", …, "@app-run-tests"]`.

That is accepted: a repository that deliberately fails CI on outdated dependencies has made its own call, and removing the step would change its pipeline without asking.
The README says "the standard keeps it out of `app-checks`" rather than that it stays outside, because only the first is true for every consumer.

## Turned down

- Enforcing the step's absence: it needs an engine rule that does not exist yet (an entry that must be absent, deferred on the engine's roadmap) and would overrule a repository's deliberate choice.
- A strict `app-checks`: it would remove every step a repository added, its own analysers included, which is the behaviour the 0.3 engine moved away from.
