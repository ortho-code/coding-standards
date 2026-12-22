# The Bitbucket template's image is left to the application tier's floor

- **Date:** 2026-09-30 (renovate over the shipped templates)
- **Area:** [README](../../README.md), the application tier

## Decision

The Bitbucket Pipelines manager reads every `*-pipelines.yml` by default, so it found `templates/project/ci-pipelines.yml` unaided and offered `php:8.2-cli` → `php:8.5-cli` on its first run.
That image is the application tier's PHP floor: `ProjectStandard` requires `php: ^8.2`, and the GitHub companion's template pins `php-version: '8.2'`, a `setup-php` input the bot does not read.
Taking the update would have moved only Bitbucket applications' CI off the floor, and the two companions apart.
This repository's `renovate.json5` turns the bot off for that one dependency, so the image moves only with the floor, in the same release as the requirement and the GitHub template.
A lookup dry run confirmed it: the image went from a pending minor update to disabled, and every other dependency's result stayed the same.

## Turned down

- Declining the update each time: it holds only while the bot asks for approval before opening anything, and otherwise it is a pull request for every PHP minor.
- `allowedVersions` below the next minor: the same effect today, with the floor written in a fourth place that has to move with the other three.
