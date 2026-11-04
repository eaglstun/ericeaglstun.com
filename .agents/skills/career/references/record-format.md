# Career record format

Create one Markdown file per opportunity under `records/opportunities/`. The frontmatter
is the machine-readable current state; the body holds the durable context and history.

```markdown
---
company: Example Co
role: Staff Product Designer
status: lead
captured: 2026-09-08
source_url: https://example.com/jobs/123
location: Boise, ID
work_arrangement: remote
compensation: "$150,000–$180,000"
applied:
next_action: Decide whether to apply
next_action_date:
last_updated: 2026-09-08
---

# Example Co — Staff Product Designer

## Snapshot

A compact factual description of the role and why it entered the pipeline.

## Job description

The supplied posting text or a concise source-attributed summary. Preserve important
requirements and note the date fetched if the description came from the web.

## Eric's notes

Interest, fit, concerns, questions, referrals, and personal context. Keep Eric's stated
views distinct from agent analysis.

## Application

- Submitted:
- Route:
- Resume:
- Cover letter:
- Referral/contact:
- Confirmation:

Record only materials and channels actually used. Link local artifacts with relative
paths when they exist.

## Interviews

### YYYY-MM-DD — Round name

- Time:
- Participants:
- Format:
- Preparation:
- Questions to ask:
- After-notes:
- Follow-up:

## Timeline

- 2026-09-08 — Lead captured from <source>.
```

## Field rules

- Dates use `YYYY-MM-DD`; include a local time in the body when timing matters.
- `work_arrangement` is `remote`, `hybrid`, `onsite`, or blank if unknown.
- `compensation` preserves the posting's currency, range, and cadence; do not normalize
  or estimate an unstated amount.
- `applied` stays blank until Eric confirms submission, then becomes the submission date.
- `next_action` is a short concrete phrase. `next_action_date` is blank unless a real
  date or deadline is known.
- `last_updated` changes with every substantive update.
- Timeline entries are append-only factual events. Correct an error explicitly instead
  of silently rewriting history when the distinction matters.

## Pipeline reading rules

Active statuses are `lead`, `considering`, `preparing`, `applied`, `interviewing`, and
`offer`. Terminal statuses are `accepted`, `rejected`, `withdrawn`, and `closed`.

When summarizing, do not treat an empty or past `next_action_date` as proof of neglect.
Call it missing or overdue and show the underlying last confirmed event.

