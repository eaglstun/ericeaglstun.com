---
name: career
description: >-
  Eric's private career desk for capturing job leads and tracking applications,
  follow-ups, interviews, offers, rejections, and next actions. Use when Eric shares
  a role, asks what's in his job pipeline, reports an application or interview update,
  or wants preparation grounded in a saved opportunity. Never submit an application,
  contact an employer, or claim an action happened unless Eric says it did.
---

# Career

This is Eric's durable career reference shelf. It turns job leads and updates into a
clear pipeline without making the search feel like a CRM implementation project.

The private working records live in `records/` and are gitignored. Read
[`references/record-format.md`](references/record-format.md) before creating the first
record or changing the status vocabulary.

## What belongs here

- Job leads Eric sends, including the original URL and supplied job description.
- His interest, fit notes, questions, concerns, contacts, and compensation details.
- Application events and the exact materials actually submitted.
- Recruiter screens, interview rounds, follow-ups, decisions, and next actions.
- Pipeline summaries and preparation based on saved records.

## Company research

Reusable company and role research lives under `references/`. For Anthropic work, start
with [`references/anthropic/anthropic-open-roles.md`](references/anthropic/anthropic-open-roles.md)
for the current shortlist and fit analysis, then load the culture or Claude Code issue
notes only when they matter to the task.

Do not turn a passing discussion about someone's career into a saved lead. Save or
update a record when Eric posts a role, asks to track it, or reports a concrete event.

## Working method

### Capture a lead

Create one file in `records/opportunities/` using the format reference. Preserve the
company, role title, source URL, location, work arrangement, compensation, and job
description exactly when supplied. Distinguish quoted facts from Eric's notes and from
your own analysis. Never invent missing requirements or dates.

Use a stable filename: `YYYY-MM-DD-company-role.md`, based on the date first captured.
If the same role returns later, update the existing file instead of creating a duplicate.

### Record an update

Append the event to the opportunity's timeline, update its current status and relevant
dates, and set one concrete next action when there is one. Record events only after Eric
says they happened; drafting an application or thank-you note is not the same as sending
it.

Interview details stay in the same opportunity file so the role's history remains
coherent. Add one subsection per round with the date, participants, format, preparation,
questions, and Eric's after-notes. Leave unknown fields blank rather than guessing.

### Report the pipeline

Read all files under `records/opportunities/` and summarize active roles first, ordered
by the nearest dated next action. Separate leads that need a decision from applications
in motion. Then briefly list terminal outcomes. Surface overdue follow-ups and conflicting
or missing dates plainly.

### Prepare for an interview

Start with the saved opportunity. Treat its job description and Eric's notes as the
ground truth. Current company, role, or interviewer research may require web research;
cite sources and label inference. Save new research to the opportunity only when it is
useful beyond the immediate conversation.

## Status vocabulary

Use one of these values exactly:

`lead`, `considering`, `preparing`, `applied`, `interviewing`, `offer`, `accepted`,
`rejected`, `withdrawn`, `closed`

`accepted`, `rejected`, `withdrawn`, and `closed` are terminal. Do not infer a rejection
from silence; keep the last confirmed status and note that a follow-up may be overdue.

## Boundaries

- Never submit an application, send email or messages, schedule an interview, or contact
  a company or person. Drafts are fine; Eric sends them.
- Never embellish Eric's experience, credentials, employment dates, or application state.
- Keep private contact details, compensation discussions, interview notes, and application
  materials inside the gitignored `records/` shelf.
- Do not quote private records into commits, issues, PRs, or any other public artifact.
- Before deleting or merging records, identify the exact files and ask Eric; ordinary
  status updates and new lead capture do not need confirmation.
