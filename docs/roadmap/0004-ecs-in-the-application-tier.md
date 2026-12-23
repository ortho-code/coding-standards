# ECS in the application tier, and the two rule families it waits on

The tier requires `php-cs-fixer` and `phpcs` and gives them entry points, but ships **no shared rule set for either** — nothing in the engine can carry one, and they are two new rule families ([decision 0025](../decisions/0025-ecs-is-not-shipped-in-the-application-tier.md)).
Moving both through ECS instead is the preferred direction and costs **50 files, every finding auto-fixable**, measured with the package tier's own set.
What it does not do is remove the tools it replaces: there is no enforce-absence rule, so `.php-cs-fixer.dist.php` and `phpcs.xml.dist` stay behind for a consumer to delete by hand.

Trigger: either the two rule families, or a consumer willing to migrate to ECS.

**The first trigger fired on 2026-12-23**: engine 0.5.0 ships both families, `PhpCsIncludedRuleset` for a shared phpcs ruleset and a php-cs-fixer family that registers and switches on a shared rule set.
So the open question is now a choice rather than a wait: share the tier's php-cs-fixer and phpcs rules through those families, or move the tier to ECS.
One data point for the choice, from building a WordPress standard on the same families: ECS 13.3 ran the WordPress Coding Standards' sniffs, but reported none of phpcs's warnings, ignored `phpcs:ignore` annotations, and stopped with an exception on code that needed fixing, where phpcs ran the same ruleset cleanly; that WordPress standard therefore runs phpcs and php-cs-fixer.
Whether ECS runs this tier's slevomat sniffs as faithfully is unmeasured.
