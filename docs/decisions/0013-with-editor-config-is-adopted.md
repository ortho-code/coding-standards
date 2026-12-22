# `withEditorConfig()` is adopted, and it cost the engine a release

- **Date:** 2026-08-28 (the package tier)
- **Replaced** by [0031](0031-spacing-is-stated-in-the-shared-set.md) on 2026-09-29: ECS 13.3.0 made `withEditorConfig()` a no-op.
- **Area:** [README](../../README.md), the package tier

## Decision

ECS reads the consumer's own `.editorconfig` for indentation and line endings, so one shared set can serve a spaces repository and a tabs repository, each governed by its own file.
It parses that file with `parse_ini_string()`, which fails on parentheses — and the engine's marker at the time read `# >>> label (managed) >>>`.
Probed precisely: `# >>> label >>>` parses, `# (managed)` does not, and ordinary `#` comments are fine.

Rather than lose the feature, the engine's marker grammar changed to `- managed` in its 0.2.0, and this package requires `^0.2`.
Verified end to end against the published engine: ECS parses the managed `.editorconfig` and runs green, and flipping `indent_style` to `tab` in it makes `IndentationTypeFixer` fire — so the setting is live, not silently ignored.
The migration cost was a hand pass over every already-synced repository, which is the price of changing a rendered form after it has shipped.
