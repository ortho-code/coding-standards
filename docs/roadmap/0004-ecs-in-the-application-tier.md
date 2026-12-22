# ECS in the application tier, and the two rule families it waits on

The tier requires `php-cs-fixer` and `phpcs` and gives them entry points, but ships **no shared rule set for either** — nothing in the engine can carry one, and they are two new rule families ([decision 0025](../decisions/0025-ecs-is-not-shipped-in-the-application-tier.md)).
Moving both through ECS instead is the preferred direction and costs **50 files, every finding auto-fixable**, measured with the package tier's own set.
What it does not do is remove the tools it replaces: there is no enforce-absence rule, so `.php-cs-fixer.dist.php` and `phpcs.xml.dist` stay behind for a consumer to delete by hand.

Trigger: either the two rule families, or a consumer willing to migrate to ECS.
