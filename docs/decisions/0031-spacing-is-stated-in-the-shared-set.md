# Spacing is stated in the shared set, since `withEditorConfig()` no longer reads anything

- **Date:** 2026-09-29 (ECS 13.3 moved PER-CS into a prepared set)
- **Area:** [README](../../README.md), the package tier

## Decision

This supersedes [0013](0013-with-editor-config-is-adopted.md): ECS 13.3.0 made `withEditorConfig()` a no-op that only prints a deprecation warning, so a consumer's `.editorconfig` no longer reaches ECS at all.
Left alone, ECS falls back to its own default, `withSpacing(spaces, \PHP_EOL)` — CRLF on a Windows machine where CI enforces LF.

The shared set now calls `withSpacing(indentation: Option::INDENTATION_SPACES, lineEnding: "\n")`, which is exactly what the synced `.editorconfig` declares for PHP (`indent_style = space`, `end_of_line = lf`).
A repository indenting with tabs adds `->withSpacing(indentation: Option::INDENTATION_TAB)` to its own `ecs.php`.
*Verified* with ECS 13.3.2: a consumer config importing a set that declares spaces, and declaring tabs itself, keeps a tab-indented file's tabs — the consumer's own call wins, because ECS applies it after importing the sets.

So one shared set still serves a spaces repository and a tabs repository, as 0013 wanted; the tabs repository now says so in its ECS config rather than only in its `.editorconfig`.

## Turned down

- Dropping the call without replacing it: the line ending would follow the machine.
- Keeping it until ECS removes it: a warning on every run, and the same fatal break `perCS30:` just caused, only later.
