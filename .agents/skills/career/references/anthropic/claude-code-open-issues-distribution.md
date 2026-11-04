# claude-code — Open Issue Distribution

> **Snapshot:** 2026-06-05 · repo [`anthropics/claude-code`](https://github.com/anthropics/claude-code)
> **Open issues analyzed:** 7,889 (pull requests excluded) · **Closed to date:** 55,447
> **Method:** paged the full open-issue set via the GitHub API and aggregated labels locally.
> Labels are **non-exclusive** — one issue carries many — so category columns sum to more than 7,889. Percentages are share of all open issues.

## TL;DR

- It's a **bug repo first**: 63% of open issues are labeled `bug`, only ~27% `enhancement`. Roughly a 2.3:1 bug-to-feature ratio.
- It's a **recent pile**: ~67% of open issues were filed in the last ~6 weeks. May 2026 alone accounts for **52%** of everything open.
- It's a **macOS story**: of platform-tagged issues, macOS outnumbers Windows ~1.9:1 and Linux ~3.5:1.
- **Triage is underwater**: 2,245 issues (28%) are `stale`, 833 (11%) `duplicate`, and only **16 issues total** carry any priority label.

## Type

| Label         | Count | % of open |
| ------------- | ----: | --------: |
| bug           | 5,003 |     63.4% |
| enhancement   | 2,163 |     27.4% |
| documentation |   399 |      5.1% |
| regression    |   279 |      3.5% |
| data-loss     |    70 |      0.9% |
| performance   |    13 |      0.2% |
| _(unlabeled)_ |   134 |      1.7% |

## Triage / status signals

| Label       | Count | % of open | Read                          |
| ----------- | ----: | --------: | ----------------------------- |
| stale       | 2,245 |     28.5% | inactive, likely auto-flagged |
| has repro   | 1,795 |     22.8% | actionable — has repro steps  |
| duplicate   |   833 |     10.6% | dedupe debt                   |
| invalid     |   165 |      2.1% | not Claude Code               |
| needs-repro |    94 |      1.2% | blocked on reporter           |
| needs-info  |    91 |      1.2% | blocked on reporter           |

> Priority labels are essentially unused on open issues: `high-priority` 14, `med-priority` 1, `low-priority` 1. Prioritization clearly happens somewhere other than these labels.

## Platform

| Platform           | Count |
| ------------------ | ----: |
| macOS              | 2,627 |
| Windows            | 1,390 |
| Linux              |   761 |
| VS Code            |   648 |
| WSL                |   136 |
| web                |   123 |
| IntelliJ/JetBrains |    50 |
| iOS                |    35 |
| Android            |    23 |

## Area (surface) — top 20 of 39

| Area        | Count |     | Area       | Count |
| ----------- | ----: | --- | ---------- | ----: |
| tui         | 1,081 |     | auth       |   315 |
| core        |   934 |     | docs       |   289 |
| model       |   785 |     | skills     |   264 |
| desktop     |   646 |     | cli        |   262 |
| mcp         |   519 |     | plugins    |   259 |
| cost        |   466 |     | hooks      |   246 |
| tools       |   428 |     | bash       |   202 |
| cowork      |   398 |     | ui         |   192 |
| ide         |   378 |     | security   |   191 |
| permissions |   370 |     | api        |   184 |
| agents      |   351 |     | agent-view |   174 |

Long tail (≤130 each): claude-code-web, sandbox, packaging, chrome, networking, statusline, routines, installation, a11y, agent-sdk, browser-extension, providers, lsp, integrations, vscode, web.

## Age (by month filed)

| Month             | Opened (still open) | Share |
| ----------------- | ------------------: | ----: |
| 2026-06 (partial) |               1,199 | 15.2% |
| 2026-05           |               4,106 | 52.0% |
| 2026-04           |               1,122 | 14.2% |
| 2026-03           |                 513 |  6.5% |
| 2026-02           |                 261 |  3.3% |
| 2026-01           |                 284 |  3.6% |
| 2025-12 and older |                ~404 |  5.1% |

The mass is overwhelmingly fresh — the open backlog is dominated by issues filed since April 2026. Very little predates 2026.

## Notes for the security angle

- **`area:security` = 191 open** and **`data-loss` = 70 open** — small, focused subsets worth reading directly if you're sizing up where reported security/safety issues land and how they're handled.
- The gap between **`has repro` (1,795)** and the trickle of priority labels suggests a large pool of reproducible-but-untriaged bugs — relevant context for the Coordinated Vulnerability Disclosure angle.

---

_Counts are point-in-time; the repo moves fast (1,199 new issues in the first days of June alone). Re-run the aggregation to refresh._
