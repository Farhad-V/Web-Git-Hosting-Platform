# Data flow and workflows

Representative flows aligned with the existing analysis and current feature contract.

```text
Browser → session / REST API → validation + authorization
        → PostgreSQL metadata or controlled native Git reads → response
Git CLI → Smart HTTP discovery → PAT / visibility / ownership check
        → upload-pack (read) or receive-pack (write) → protocol stream
PR review → exact base/head hashes → validated merge preparation
          → atomic Git ref update → persisted/reconciled workflow state
Actions request → pinned commit → Laravel queue → built-in checks → result
```

Trust rules: client inputs never designate arbitrary paths or shell commands; Git content is untrusted; private data is concealed; failed ref comparisons require refresh. Database/Git changes require coordinated handling, not assumptions of one shared transaction.

**Sources:** [Data flow analysis](../../13-data-flow-analysis.md) · [Sequence models](../../17-analysis-sequence-models.md) · [Smart HTTP read](../../09-git-smart-http-read-analysis.md) · [Smart HTTP write](../../10-git-smart-http-write-analysis.md) · [V2 merge and Actions contracts](../../../../05-Implementation/Evidence/Features/repository-collaboration.md).

[Return to deliverables index](../../../../DELIVERABLES.md)
