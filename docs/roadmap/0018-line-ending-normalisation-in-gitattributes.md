# Line-ending normalisation in `.gitattributes`

Without it, a checkout under `core.autocrlf=true`, a common Windows setting, arrives with CRLF line endings, where the synced `.editorconfig` declares LF and the shared ECS set enforces it; `* text=auto eol=lf` has git check text files out with LF whatever that setting says (both verified with git 2.53).
It is not in the package tier's block because it concerns both tiers alike, and because a repository with CRLF files already committed needs a one-time `git add --renormalize .` commit to adopt it.

Trigger: the extraction of the shared base, where a line both tiers want belongs, or the first contributor whose checkout arrives in CRLF.
