# Dropping the takeover of the old workflow blocks

The GitHub workflow rules name `ortho-code` as the block they replace, so a repository synced on 0.3 loses the block's markers on its first sync on 0.4 ([decision 0050](../decisions/0050-the-first-sync-takes-over-the-old-blocks.md)).
Once no consumer can still arrive from a block, the argument is dead weight, though harmless.

Trigger: the first release that raises the engine requirement again.
