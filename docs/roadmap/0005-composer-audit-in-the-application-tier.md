# `composer audit` in the application tier

An application installs from its committed lock, and `roave/security-advisories` only takes effect when dependencies are resolved again, which `composer install` from a lock never does, so an advisory published after the lock was written goes unnoticed until the next update.
`composer audit` asks Packagist for advisories against the locked versions and exits non-zero on any, so as a step in the tier's `app-checks` it would close that gap in every CI build.
It also fails on a dependency its maintainer marks abandoned, since Composer 2.10's `audit.abandoned` defaults to `fail`; keeping that or setting it to `report` is part of the decision.
The package tier does not need it: a library commits no lock, so every CI run resolves afresh and roave already refuses a vulnerable version.

Trigger: none needed — it is a design pass for the application tier.
