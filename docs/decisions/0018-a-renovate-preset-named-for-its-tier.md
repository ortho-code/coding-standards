# Renovate: a preset in this repository, named for its tier

- **Date:** 2026-08-28 (the package tier)
- **Area:** [README](../../README.md), Renovate

## Decision

The preset lives at the repository root as `renovate-package-preset.json` and is referenced as `local>ortho-code/coding-standards:renovate-package-preset`.
It is at the root rather than under `templates/` because the bot fetches it over the forge API and never from a composer install — it is not distributed content in the engine's sense.

A bare `local><owner>/<repo>` reference would resolve `default.json`, which was the first shape.
The tier split decides against it: `default.json` can only be one preset, and this repository will serve a project-tier preset too, so the presets need names and the tier belongs in the name.

⚠ *The rename demonstrated the written-output invariant within hours of it being recorded.*
Changing the preset reference did not update this repository's own `renovate.json5`: it left the old entry and appended the new one beside it, because recognition matches the current rendering and nothing retracts.
It was fixed by hand here, and every consumer would need the same manual step.
**Do not rename a rendered value once it has shipped** — the same applies to the import entries, the marker grammar, and the template paths rendered inside them.
