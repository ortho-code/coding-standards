# Correction, the same day: PER-CS has to load after the prepared sets

- **Date:** 2026-09-29 (ECS 13.3 moved PER-CS into a prepared set)
- **Partly replaced** by [0044](0044-the-ecs-floor-is-13-3-2.md) on 2026-09-30: the constant this fix uses first exists in ECS 13.3.2, so the floor moves there.
- **Area:** [README](../../README.md), the package tier

## Decision

[0030](0030-per-cs-comes-from-a-prepared-set-and-ecs-carries-the-pin.md) claimed that the new set left the style where it was, and 0.2.1 shipped on that claim; it was wrong.
Taking 0.2.1 into the engine repository showed 106 findings on its code: imports sorted alphabetically (`OrderedImportsFixer`, 45), `new class extends` gaining parentheses (`NewWithParenthesesFixer`, 42), `new class (` losing its space (`ClassDefinitionFixer`, 7), and empty bodies relaid (`BracesPositionFixer` and `SingleLineEmptyBodyFixer`, 6 each).

*What the verification missed.* It compared ECS's `per-cs.php` with `@PER-CS3.0` in isolation — both true, both identical — but not the configuration in effect once every set has loaded.
In ECS 13.3 `perCs` is one of the prepared sets, and a set loaded after it that registers the same fixer without options resets that fixer to its defaults: bisected, `controlStructures` resets `ClassDefinitionFixer` and `NewWithParenthesesFixer`, and `namespaces` resets `OrderedImportsFixer`.
ECS 13.2 applied `withPhpCsFixerSets(perCS30: true)` as a dynamic set after all prepared sets, so PER-CS's options always won there; this repository's own code satisfied both orderings, which is why its check stayed clean.

*The fix.* The shared set loads PER-CS on its own, after the prepared sets, with `->withSets([SetList::PER_CS])` in place of `perCs: true`.
Verified with ECS 13.3.2: zero findings on the engine's code and on this repository's, which is the behaviour 0.2.0 had.

*The lesson, for the next tool upgrade.* An equivalence check on a set's definition says nothing about precedence; the check that counts is the upgraded tool run over a real consumer's code, which is what caught this.
