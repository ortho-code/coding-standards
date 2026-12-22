# Rector follows its 2.9 set layout, from 2.9.7

- **Date:** 2026-12-22
- **Area:** [README](../../README.md), both tiers

## Decision

Both templates load `CODE_QUALITY`, `CODING_STYLE`, `DEAD_CODE`, `PHP_VERSION_BASED_SET` and `TYPE_DECLARATION`, and name the tier's PHP version with `phpVersion()`: `PhpVersion::PHP_85` for the package tier, `PhpVersion::PHP_82` for the project tier.
The Rector floor is `^2.9.7` in both tiers.

Rector 2.9.0 removed the `SetList::PHP_*`, `EARLY_RETURN` and `INSTANCEOF` constants that [0012](0012-rector-seven-sets-with-skips-that-each-defend-something.md) named, so `rector process` stopped with an undefined constant on every consumer that installed it.
Nothing is lost by the change, and the PHP rules widen:

- **`EARLY_RETURN` and `INSTANCEOF`** were already empty by Rector 2.8.4, and from 2.6.5 by its release notes; Rector moved the early-return rules into the code-quality set or deprecated them, and the instanceof rules into the code-quality and type-declaration sets, which the standard loads.
- **The per-version PHP sets** became one set, and it is cumulative where `PHP_85` and `PHP_82` were not: the old constant loaded only its own version's rules, 8 for 8.5, while the new set holds every PHP-version rule and applies each one whose minimum version is at or below the configured one.
  Two of its rules have no minimum and always apply, and a rule backed by a polyfill applies past the configured version when the polyfill is installed.
  Checked on 2.9.0 and 2.9.7: `PHP_82` applied only `ReadOnlyClassRector` to a probe class, and `PHP_85` also its 8.3 typed-constant rule.
  On the engine repository, the widening made 4 files `readonly` classes or first-class callables.
- **`DeclareStrictTypesRector`** was deprecated in Rector 2.8.0 and is gone in 2.9; its replacement, `SafeDeclareStrictTypesRector`, has been in the code-quality set since 2.4.0, and ECS's `DeclareStrictTypesFixer` still adds the declaration everywhere.
- **The skips of `CatchExceptionNameMatchingTypeRector`, `LocallyCalledStaticMethodToNonStaticRector` and the three blank-line rules** name rules that 2.9.7 deprecates and registers in no set, and Rector reports such a skip on every run.
  The reasons 0012 gave them still hold; Rector no longer applies those rules at all.

The floor is the patch release, not `^2.9`, because the sets changed within 2.9: on 2.9.0 this repository's own check failed, since `NewMethodCallWithoutParenthesesRector` (deprecated in 2.9.5 and dropped from the PHP set) rewrote `(new X())->m()` in 4 files, and four of the five dead skips still named registered rules.
With `^2.9.7` both ends of the constraint run the same rules.

## Turned down

- **`^2.9` with all eight skips kept**: a consumer on 2.9.0 to 2.9.4 would get rewrites one on 2.9.7 does not, and the `lowest` CI job runs only the tests, so nothing would catch it.
- **The per-version rules only, as before**: Rector 2.9 exposes no constant for one version's rules, and the tier's floor is meant as a target for all PHP rules up to it, which the old sets never gave.
- **The builder's `withPhpSets()`**: a set file may return a builder, which Rector invokes with the consumer's config, but `withPhpSets()` reads the version from the consumer's `composer.json`, while the template names the version the tier declares; not tried.
