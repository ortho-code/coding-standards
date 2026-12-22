# `SymfonyStandard`, additive and tier-neutral

A framework standard adds rule *sets* (Rector's Symfony and Twig sets, a framework-aware Psalm plugin) rather than replacing files, so it composes beside either tier without a cross-product.
Framework path lists and bootstrap-file exclusions are deliberately *not* part of it: measured under the target tool versions, those five files produce only trivial auto-fixable findings, so the exclusions the archetype carries are artefacts of its old configs rather than necessities.
The one real reason to exclude two of them is that Symfony Flex rewrites them.
**Unblocked by engine 0.3**, which merges the declarations of one composer script: the framework standard adds its step to `app-checks` by declaring the same script with only that step, whichever tier it is declared beside ([decision 0033](../decisions/0033-two-standards-declaring-one-script-now-add-to-it.md)).

Trigger: none needed — the design pass is next.
