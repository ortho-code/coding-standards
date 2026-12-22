# The first collision between two standards, and it is silent

- **Date:** 2026-08-29 (the application tier)
- **Replaced** by [0033](0033-two-standards-declaring-one-script-now-add-to-it.md) on 2026-09-29: from engine 0.3 declarations of one composer script merge.
- **Area:** [README](../../README.md), the scripts

## Decision

`ComposerScript::apply()` writes the named script's command list, replacing it.
Two rule sets declaring the same script name therefore do **not** merge: declaration order decides, the later one wins wholesale, the earlier one's commands vanish, and nothing detects or reports it.

The engine's designed answer is in that rule's own docblock — a project needing extra steps declares its own script and calls the owned one by `@name`.
That works for a *project*.
It does not work for a *standard*: a framework standard wanting one more step in `app-checks` cannot rename the entry point every consumer's CI calls.

The engine records the same shape for managed blocks, with directions and a trigger.
It does not record the composer-script form, nor the two-standards-one-name case.
Both belong in the engine's roadmap, and a framework standard is their trigger.
