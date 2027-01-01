# Performance and Security

**Lifecycle workstream — GitForge.** This navigation and procedure supplement reflects the current repository evidence, not fresh operational certification.

Security gates are fail-closed private concealment, owner-only changes, scoped and revocable tokens, safe Git process execution and bounded comparisons. Never include a real token, password or Authorization header in test evidence.

- [Security testing](Evidence/14-security-testing.md), [authorization testing](Evidence/06-authorization-testing.md)
- [Observability and failure cases](Evidence/15-observability-and-failure-testing.md)
- [Storage and process boundaries](Evidence/07-repository-storage-testing.md), [Git process testing](Evidence/08-git-process-execution-testing.md)

Performance acceptance requires target CPU, RAM, data size, concurrency and latency criteria, followed by isolated load tests with measured results. No public SLA or load benchmark is implied by CI, a historical approval, or the portfolio demo.

[Return to phase index](README.md)
