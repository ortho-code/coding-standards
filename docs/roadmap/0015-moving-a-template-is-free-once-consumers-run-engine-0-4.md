# Moving a template is free once consumers run engine 0.4

Templates live under `templates/package/` so that shared files can take `templates/shared/` at extraction time.
The ECS set, the Rector set and the PHPStan ruleset render their path into the consumer's own config, and on engine 0.3 sync adds without retracting, so a move leaves a stale entry beside the new one in every consumer, as the preset rename did ([decision 0018](../decisions/0018-a-renovate-preset-named-for-its-tier.md)).
From engine 0.4 every tool import is a list contribution: the consumer's `standards-sync.lock` records the path, and the next sync replaces a moved one in place.
The lock retracts only what it recorded, so consumers must sync once on 0.4 before a release moves any template; a release that moves a template and first requires `^0.4` leaves the old entry behind.
This package's 0.4.0 is the release that first requires `^0.4`, and moves no template for that reason.

Trigger: consumers synced on 0.4.0, which is why it is released before the extraction; a release after it may move a template.
