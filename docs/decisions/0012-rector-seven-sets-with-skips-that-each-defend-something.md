# Rector: seven sets, with skips that each defend something

- **Date:** 2026-08-28 (the package tier)
- **Partly replaced** by [0054](0054-rector-follows-its-2-9-set-layout-from-2-9-7.md) on 2026-12-22: Rector 2.9 removed the sets `EARLY_RETURN`, `INSTANCEOF` and `PHP_85` and the rule `DeclareStrictTypesRector`, and deprecated five of the skipped rules.
- **Area:** [README](../../README.md), the package tier

## Decision

`CODE_QUALITY`, `CODING_STYLE`, `DEAD_CODE`, `EARLY_RETURN`, `INSTANCEOF`, `TYPE_DECLARATION` and `PHP_85`, plus `ClassPropertyAssignToConstructorPromotionRector` and `DeclareStrictTypesRector`, with `importNames`, `importShortClasses(false)`, `removeUnusedImports` and `reportUnusedSkips`.
Cost on the first consumer: 18 files.

Every skip has its own reason, and they are worth keeping distinct:
`NarrowWideUnionReturnTypeRector` would narrow a deliberately wide return type, which is a contract rather than an oversight;
`LocallyCalledStaticMethodToNonStaticRector`, because stateless private helpers are static on purpose;
`SortCallLikeNamedArgsRector`, because argument order is the author's;
`CatchExceptionNameMatchingTypeRector`, because catch variables are named for their use;
`SimplifyQuoteEscapeRector`, because it contradicts single-quotes-always;
and three blank-line rules that are ECS's territory.

## Turned down

- `NAMING`: its rename rules are more disruptive than useful.
- `PRIVATIZATION`: it privatizes public API that nothing calls internally — the same library hazard psalm's `findUnusedCode` has.
  A project tier may take a different view of the second one.
