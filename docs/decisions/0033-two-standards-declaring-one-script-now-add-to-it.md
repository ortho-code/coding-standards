# Two standards declaring one script now add to it

- **Date:** 2026-09-29 (adopting on the 0.3 engine)
- **Area:** [README](../../README.md), the scripts

## Decision

This resolves [the 2026-08-29 collision](0029-the-first-collision-between-two-standards.md): from engine 0.3 the declarations of one composer script merge in declaration order, each adding its commands after the earlier ones', instead of the later one replacing the earlier.
A framework standard declared beside a tier therefore adds a step to that tier's `app-checks` by declaring the same script with only that step, without restating the tier's list and whichever tier it is.
*Verified* against the unreleased engine before 0.3.0, with a consumer declaring `ProjectStandard`, a stand-in framework rule set and `ProjectBitbucketStandard`: the step joins `app-checks` after the tier's commands when the framework is declared after the tier and before them when declared before, the engine's lock records the merged list, and the next check is in sync.
That unblocks `SymfonyStandard`, which the [roadmap](../roadmap/0006-symfony-standard.md) carried as waiting on exactly this.
