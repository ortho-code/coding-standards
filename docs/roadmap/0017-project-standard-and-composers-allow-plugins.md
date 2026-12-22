# `ProjectStandard` and composer's `allow-plugins`

The tier requires `slevomat/coding-standard`, which depends on the composer plugin `dealerdirect/phpcodesniffer-composer-installer`, and composer runs no plugin that `allow-plugins` does not name: an interactive install asks, a non-interactive one fails until the project allows or denies it.
The engine's composer config rule takes dotted names, so the tier could pin `allow-plugins.dealerdirect/phpcodesniffer-composer-installer` itself; what is open is whether a standard should grant a plugin permission to run code on every install, or leave that consent to the consumer.

Trigger: the first consumer that does not already use slevomat, since one that does has answered composer's question already.
