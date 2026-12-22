# The runner label is pinned, to `ubuntu-26.04`

- **Date:** 2026-09-30 (the shipped workflows' actions and runner)
- **Area:** [README](../../README.md), CI

## Decision

`ubuntu-latest` moves to Ubuntu 26.04 between 2026-10-19 and 2026-11-19, and the shipped workflows now name `ubuntu-26.04` rather than float on the label.
Renovate updates a pinned runner label to the newest one GitHub marks stable and leaves `ubuntu-latest` alone, so with the bot running a pin costs one pull request per Ubuntu LTS and makes each move a release of this standard, tried in its own CI before any consumer syncs it.
The jobs need nothing from the image beyond what `setup-php` installs, and `setup-php` supports 26.04, where PHP 8.5 is preinstalled.

⚠ The application tier's PHP 8.2 on 26.04 is untried: no CI this standard owns runs the project tier's GitHub companion, so the first application declaring it is the first run.

## Turned down

- Keeping `ubuntu-latest`: the right call while no bot ran, since a pin nobody updates ages silently until the image is retired; the bot removed that cost.
- Pinning `ubuntu-24.04`: it only postpones the same move to that image's retirement.
