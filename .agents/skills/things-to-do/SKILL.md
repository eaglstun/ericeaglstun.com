---
name: things-to-do
description: >-
  Eric's local events desk for checking registered public calendars, RSS feeds,
  venue listings, and other sources for things to do around Boise. Use when Eric
  asks what is happening around town, wants weekend or date ideas, or shares a
  local-events source to track.
---

# Things to Do

Use Eric's registered public sources to find timely, source-backed things to do in
and around Boise.

Before fetching events, read [`references/sources.md`](references/sources.md). It is
the authoritative registry of sources and their source-specific parsing instructions.
Do not assume that two sources expose dates, locations, cancellations, or event URLs
the same way.

## Fetching

`scripts/fetch_events.py` pulls every API-backed source in the registry, paginates,
dedupes, and writes one markdown file per date plus `ongoing.md` (date-range listings
with no stated schedule) and an appended `fetch-log.md`:

```bash
python3 scripts/fetch_events.py --days 14 --outdir "$TMPDIR/boise-events"
```

Multi-day events are placed by span. Spans of up to 7 days (festivals, swaps, weekend
markets) appear in every date file they cover, labelled "day 2 of 3"; days after the first
say "hours not listed" unless the source gives an end time, so don't present a start
time for them. Longer spans (theater runs, seasons, weekly series posted as one range) go
to `ongoing.md`, and also to their opening day when it falls in the window. Each date file
ends with a count of the long-running listings active that day. An end time before 8 AM
counts as running past midnight, not as another day.

Without `--outdir` it writes to `current/boise-events/` — use that only when Eric wants
the pull tracked. Read the run's per-source summary before answering: a source marked
`ERROR`, or a note such as the library feed only covering the current month, means that
part of the window is thin, and the answer should say so. Boise With Kids and Meridian
Library have no API and are not scripted.

## Working method

- Fetch live source data for the requested date window; saved material is context, not
  proof that an event is still current.
- Normalize events into a useful comparison: title, local date and time, venue or
  location, price when stated, event URL, and source.
- Use `America/Boise` for times unless the event explicitly occurs elsewhere.
- Deduplicate the same event when it appears in more than one source while retaining
  the best direct event link.
- Distinguish confirmed details from inference, and flag cancellations, sellouts,
  missing times, or stale listings plainly.
- Rank or filter around Eric's stated interests and constraints when he provides them;
  otherwise present a compact range rather than pretending to know his preference.

## Shelf layout

- `references/` — source registry and durable parsing instructions.
- `scripts/` — the deterministic fetcher above.
- `current/` — refreshed event data or working indexes that remain useful across turns.
- `archive/` — superseded or past material worth retaining.

Do not save fetched data by default. Add or refresh shelf material only when Eric asks
to track it or when a reusable index is part of a registered source's instructions.

## Boundaries

- Public-source research is read-only. Never buy tickets, RSVP, join a list, contact an
  organizer, or publish anything on Eric's behalf.
- Do not invent an event, price, availability state, address, or date when a source is
  incomplete.
- Keep source-specific selectors, feed quirks, and parsing rules in the source registry,
  not in this entrypoint.
