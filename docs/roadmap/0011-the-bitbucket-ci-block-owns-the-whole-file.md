# The Bitbucket CI block owns the whole file, and the runtime image is where that bites

The Bitbucket companion ships CI as a managed block, and a single-document YAML block effectively owns its file — so the one thing an application is most likely to need to change is the one thing it cannot: the runtime image and the extensions built into it.
The shipped Bitbucket pipeline runs a bare PHP image, which is enough to run the checks and not enough for an application needing `ext-intl` or its like, and such a repository's only route today is disabling the rule wholesale.
The GitHub workflows had the same gap and lost it in 0.4.0, when the engine began holding them to containment ([decision 0048](../decisions/0048-the-github-workflows-are-held-to-containment.md)); the same answer for Bitbucket Pipelines is an engine rule family of its own, and until one lands, an application whose CI needs more than the block gives writes its own pipeline and does not declare the forge companion.

Trigger: the first application whose runtime the shipped image cannot provide.
