# ECS: PER-CS 3.0, pinned rather than aliased

- **Date:** 2026-08-28 (the package tier)
- **Partly replaced** by [0030](0030-per-cs-comes-from-a-prepared-set-and-ecs-carries-the-pin.md) on 2026-09-29: ECS 13.3 moved PER-CS into a prepared set, so the mechanism changed; the goal — PER-CS 3.0, never a moving alias — is unchanged.
- **Area:** [README](../../README.md), the package tier

## Decision

The set is `withPhpCsFixerSets(perCS30: true)` plus all seven prepared sets, `DeclareStrictTypesFixer`, `FinalClassFixer`, and `SingleQuoteFixer` configured with `strings_containing_single_quote_chars`.
The version is pinned because the `@PER-CS` alias resolves to the newest PER set, which would change the standard under every consumer on a php-cs-fixer release.
PER-CS 1.0 *is* `@PSR12`, so this is a strict superset of the obvious starting point; it also brings `new_with_parentheses` with `anonymous_class => false` and `array_indentation` for free, which is why both were dropped from the explicit configuration they first had.

**Single quotes always**: a string holding an apostrophe escapes it rather than switching to double quotes, and where escaping hurts readability the answer is `sprintf()`.

*Skipped*: `LineLengthFixer`, which hard-wraps prose written one sentence per line, and `PhpdocLineSpanFixer`, which forces every docblock multi-line.
Together they were 96 of 193 findings on the first consumer; without them the set cost 97, all auto-fixable.

⚠ Adopting this set means a repository whose own recorded convention is "single quotes unless interpolation or escapes need double" is changing that recorded line, which deserves its own agreement rather than being overwritten by a formatter.

## Turned down

- `SingleQuoteFixer` at its default, which leaves apostrophe-bearing strings double-quoted: the opposite of the convention.
