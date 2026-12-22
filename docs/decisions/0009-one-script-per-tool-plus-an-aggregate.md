# Toolchain shape: one script per tool, plus an aggregate

- **Date:** 2026-08-28 (the package tier)
- **Area:** [README](../../README.md), the scripts

## Decision

Each family declares its own `app-*` script, and `app-checks` composes them with `@`-references: one command per tool while debugging, one command to run everything.
The aggregate leads with `app-sync-check`, so a repository that has drifted from the standard fails before any tool runs.

## Turned down

- A single flat check script: it makes debugging one tool a matter of editing the script.
- `composer outdated --strict` among the checks: it fails on other people's release cadence rather than on anything the repository did.
