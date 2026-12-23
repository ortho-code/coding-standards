# The application tier's ratchets

`ProjectStandard` ships declared at what its first consumer can pass today ([decision 0020](../decisions/0020-declared-at-what-a-consumer-can-pass-today.md)); each gap below is a tranche, and each is blocked on that consumer's dependency upgrade rather than on any decision.
The upgrade is the trigger for all four, and it is needed for its own sake: that application's installed toolchain does not run on current PHP at all — `php-cs-fixer` 3.65 refuses outright above 8.3, and Psalm crashes loading its autoloader because a transitive dependency still uses `case X;`.

| Ratchet | From | To | Measured cost |
|---|---|---|---|
| PHP floor | `^8.2` | `^8.5` | the upgrade itself; the two CI templates move with it |
| PHPUnit | `^9.6`, 8 flags | `^13`, all 13 | unmeasured — it cannot be measured from outside the repository |
| Rector's PHP version | `PhpVersion::PHP_82` | `PhpVersion::PHP_85` | nil today: the `PHP_85` set fired on nothing |

The PHP row is also forced from the other side: every engine release requires PHP `^8.5`, and composer resolves it in the same graph as the application's own packages, so an application held to this tier's `^8.2` floor cannot install the engine that syncs the tier.
PHP 8.2's security support ends on 2026-12-31; from then on the tier's floor, and the PHP both CI templates run, name a version that no longer receives fixes.
The PHPUnit row also rewrites the project template's `phpunit.xml` comment, which states that every element is valid in PHPUnit 9 and 12.
