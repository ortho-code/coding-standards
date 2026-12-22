# The ECS floor is 13.3.2

- **Date:** 2026-09-30 (corrected)
- **Area:** [README](../../README.md), the package tier

## Decision

[The same-day correction of 2026-09-29](0032-per-cs-has-to-load-after-the-prepared-sets.md) moved the shared set to `->withSets([SetList::PER_CS])` and left the floor at `^13.3`, but that constant first exists in ECS 13.3.2: checked against 13.3.0, 13.3.1 and 13.3.2, and on either of the first two `ecs check` stops with an undefined constant.
The floor is now `^13.3.2`.
Nothing had caught it because a library without a lock always installs the newest ECS inside the constraint; installing this package at its lowest allowed versions did.
