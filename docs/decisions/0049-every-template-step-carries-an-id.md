# Every template step carries an `id`

- **Date:** 2026-09-30 (the GitHub workflows are held to containment)
- **Area:** [authoring.md](../authoring.md)

## Decision

The engine identifies a declared step by its `id`, since a step's `name` is optional and not unique.
The ids name what each step does: `checkout`, `setup-php`, `install`, then `checks`, or `tests` in the package tier's `lowest` job; and `checkout`, `release` in the release job.
They stand first in each step, where they read as its name.
A repository that synced a block before has its steps adopted on the first sync, which adds each id as the step's last key; key order means nothing to GitHub.

## Turned down

- Ids last in the templates, to match what adoption writes: the template is what a new repository gets and what the maintainer reads.
