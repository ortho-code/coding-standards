# Psalm in the application tier

Not shipped, because the first consumer does not use it.
The cost of adopting it is measured and small at the loose end: **31 findings at errorLevel 6 or 8, every one of them `MissingOverrideAttribute`**, which `psalm --alter --issues=MissingOverrideAttribute` fixes in one sweep — so errorLevel 6 is one command from clean.
errorLevel 4 costs 9 more, errorLevel 2 costs 116 more (`ClassMustBeFinal` 30, `MissingConstructor` 20, `MissingClassConstType` 17, `PropertyNotSetInConstructor` 15).
`findUnusedCode` stays **off**, measured — see [decision 0024](../decisions/0024-psalm-is-not-shipped-and-find-unused-code-is-reversed.md); turning it on needs a framework-aware plugin, which belongs to a framework standard.

Trigger: an application willing to run the sweep.
