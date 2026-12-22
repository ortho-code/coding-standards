# The application tier's measured cost, and its PHPStan floor of 9

- **Date:** 2026-08-29 (the application tier)
- **Area:** [README](../../README.md), the application tier

## Decision

Against the consumer's `bin`, `config`, `public`, `src` and `tests`, with its own suppressions and exclusions removed so nothing hid:

| Tool | Finding |
|---|---|
| ECS, the package tier's shared set | 50 files, every finding auto-fixable |
| Rector, the package tier's shared set | 6 files — 5 of them only `declare(strict_types=1)` on framework bootstrap files |
| PHPStan | **6 errors, identical at levels 6, 8 and 9** |
| Psalm, errorLevel 2 | 147 across 40 files |
| Psalm, errorLevel 6 or 8 | **31, all `MissingOverrideAttribute`** |

PHPStan's six were *already* the consumer's own suppressions and exclusions, so adopting the analyser at any level up to 9 costs nothing there.
That is why the floor is 9 — but the evidence is circular and worth flagging: the application clears level 9 because it already runs level 9, and one such data point cannot say what the tier should demand of the next application.
