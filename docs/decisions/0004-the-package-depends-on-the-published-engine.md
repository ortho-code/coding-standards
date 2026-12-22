# The package depends on the published engine

- **Date:** 2026-08-28 (the package tier)
- **Area:** [README](../../README.md)

## Decision

`"ortho-code/standards-sync": "^0.2"`, with no `repositories` entry.

## Why

Three reasons: composer honours `repositories` only from the root package, so a path repository would ship to Packagist as dead metadata; a published package requiring `dev-main` forces every consumer to allow dev stability for the engine; and building against the released artifact is what a real consumer experiences.

## Turned down

- The initial `dev-main` plus path repository, which is right for a repository that genuinely co-develops with the engine and wrong for one that should feel what it ships.
