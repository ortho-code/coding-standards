# This release requires engine `^0.4`, and is 0.4.0

- **Date:** 2026-09-30 (the GitHub workflows are held to containment)
- **Area:** [README](../../README.md), upgrading

## Decision

The engine line moves, and the first sync on it rewrites the workflows and records them and the tool imports in `standards-sync.lock`, so the first `sync --check` after upgrading fails until that sync is committed.
As 0.4.0, a repository on `^0.3` stays on 0.3.3 and engine 0.3 until it raises its own constraint, and chooses when that churn lands.

## Turned down

- 0.3.4: it reaches every library without a pull request, as 0.3.1 and 0.3.3 did, and turns its CI red on the next push.
