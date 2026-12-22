# The shipped workflows' actions move to their Node 24 majors

- **Date:** 2026-09-30 (the shipped workflows' actions and runner)
- **Area:** [README](../../README.md), CI

## Decision

The CI run of 2026-09-30 warned that `actions/checkout@v4`, and the `actions/cache` v4.2.4 that `ramsey/composer-install` 3.x pins inside itself, still target Node.js 20, which GitHub has deprecated and already forces onto Node 24.
Every GitHub workflow the standard ships now uses `actions/checkout@v7` and `ramsey/composer-install@v4`; `shivammathur/setup-php@v2` already runs on Node 24 and stays.
`checkout` moved to Node 24 in v5, v6 persists its credentials to a file of their own, and v7 refuses to check out a fork's pull request under `pull_request_target` and `workflow_run` — none of which the shipped workflows touch, and the release job authenticates `gh` with the job token rather than git's credentials.
`composer-install` 4.0.0 changes one thing, its cache to `actions/cache` v5 on Node 24; the major bump is for self-hosted runners, which need runner 2.327.1, and the shipped workflows name a GitHub-hosted label.

## Turned down

- `checkout@v5`, the smallest step off Node 20: it leaves the standard two majors behind on the day it moves, for no change the workflows would notice.
