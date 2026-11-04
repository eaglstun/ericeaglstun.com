#!/usr/bin/env python3
"""
Boise events fetcher — deterministic pull of the API-backed sources in
references/sources.md.

Sources: Evvnt (Idaho Press/Boise Weekly), Totally Boise (Sanity), BSU Localist,
BSU Music (JSON-LD), Downtown Boise, Boise Mom, Story Story Night, Boise Public
Library (RSS), Boise Astronomical Society and Boise Hive (Google Calendar).

Writes one markdown file per date (events-YYYY-MM-DD.md), an ongoing.md for
date-range listings with no stated schedule, and appends to fetch-log.md.

Multi-day events: each fetcher records the inclusive last day in `through`.
Spans of up to SHORT_SPAN days (festivals, swaps, weekend markets) are copied onto
every day they cover; longer spans (runs, seasons, "through 2029") go to
ongoing.md, plus their opening day if it falls in the window.

Usage:
    python3 fetch_events.py [--days 14] [--outdir PATH]
"""
from __future__ import annotations

import argparse
import datetime as dt
import html
import json
import re
import sys
import time
import urllib.error
import urllib.parse
import urllib.request
import xml.etree.ElementTree as ET
from collections import defaultdict
from pathlib import Path
from zoneinfo import ZoneInfo

UA = "Mozilla/5.0 (Macintosh) boise-events-fetcher/2.0"
TZ = ZoneInfo("America/Boise")
SKILL_DIR = Path(__file__).resolve().parent.parent
DEFAULT_OUT = SKILL_DIR / "current" / "boise-events"
TIMEOUT = 30
MAX_PAGES = 25  # safety stop for every paginated source
GCAL_KEY = "AIzaSyBNlYH01_9Hc5S1J9vuFmu2nUqBZJNAXxs"  # public embed key from sources.md
SHORT_SPAN = 7  # days; longer date ranges are runs/seasons with no daily schedule
OVERNIGHT_CUTOFF = dt.time(8, 0)  # ending before this spills past midnight, not into another day


def http_get(url: str, headers: dict | None = None, attempts: int = 4) -> bytes:
    """GET with backoff on rate limits (BSU 429s back-to-back pages) and gateway errors."""
    req = urllib.request.Request(url, headers={"User-Agent": UA, **(headers or {})})
    for attempt in range(attempts):
        try:
            with urllib.request.urlopen(req, timeout=TIMEOUT) as r:
                return r.read()
        except urllib.error.HTTPError as e:
            if e.code not in (429, 500, 502, 503, 504) or attempt == attempts - 1:
                raise
            retry_after = e.headers.get("Retry-After", "")
            delay = int(retry_after) if retry_after.isdigit() else 3 * 2 ** attempt
        except (urllib.error.URLError, TimeoutError):
            if attempt == attempts - 1:
                raise
            delay = 3 * 2 ** attempt
        time.sleep(min(delay, 60))
    raise RuntimeError("unreachable")


def http_json(url: str, headers: dict | None = None) -> dict:
    return json.loads(http_get(url, headers))


class Result:
    """Events from one source plus any caveats worth surfacing in the log."""

    def __init__(self) -> None:
        self.events: list[dict] = []
        self.notes: list[str] = []


# ---------- Helpers ----------

def clean_text(s: str | None, limit: int = 400) -> str:
    s = re.sub(r"<[^>]+>", " ", s or "")
    s = re.sub(r"\s+", " ", html.unescape(s)).strip()
    return s[:limit]


def parse_iso(s: str | None) -> dt.datetime | None:
    """Parse an ISO timestamp and convert it to Boise time; naive values are assumed local."""
    if not s:
        return None
    try:
        d = dt.datetime.fromisoformat(s.replace("Z", "+00:00"))
    except ValueError:
        return None
    return d.astimezone(TZ) if d.tzinfo else d.replace(tzinfo=TZ)


def fmt_clock(d: dt.datetime) -> str:
    return d.strftime("%-I:%M %p")


def event(date: str, title: str, *, time: str = "", venue: str = "", address: str = "",
          summary: str = "", cost: str = "Unknown", url: str = "", source: str,
          status: str = "", through: str = "", ends: str = "") -> dict:
    # Some sources only flag a cancellation in the title ("CANCELED - Storytime").
    if not status and re.search(r"\bcancell?ed\b", title or "", re.I):
        status = "Cancelled"
    return {
        "date": date, "time": time, "title": clean_text(title, 200), "venue": html.unescape(venue).strip(),
        "address": html.unescape(address).strip(), "summary": summary, "cost": cost, "url": url,
        "source": source, "status": status, "through": through, "ends": ends,
    }


def from_datetime(start: dt.datetime, all_day: bool = False) -> tuple[str, str]:
    return start.date().isoformat(), ("All day" if all_day else fmt_clock(start))


def span(start: dt.datetime | None, end: dt.datetime | None) -> dict:
    """`through`/`ends` kwargs for a timed event that runs past its start day, else {}."""
    if not (start and end) or end <= start:
        return {}
    last = end.date() - dt.timedelta(days=1 if end.time() < OVERNIGHT_CUTOFF else 0)
    if last <= start.date():
        return {}
    return {"through": last.isoformat(), "ends": fmt_clock(end)}


# ---------- Sources ----------

def fetch_evvnt(start: dt.date, end: dt.date) -> Result:
    res = Result()
    # fromDate matches start dates only; look back so short spans already under way still overlap.
    from_date = start - dt.timedelta(days=SHORT_SPAN - 1)
    base = (
        "https://discovery.evvnt.com/api/publisher/7074/home_page_events"
        f"?fromDate={from_date.isoformat()}&hitsPerPage=200&multipleEventInstances=true"
        f"&publisher_id=7074&toDate={end.isoformat()}"
    )
    for page in range(MAX_PAGES):
        raw = http_json(f"{base}&page={page}").get("rawEvents") or []
        if not raw:
            break
        for e in raw:
            when = parse_iso(e.get("start_time"))
            date = when.date().isoformat() if when else (e.get("start_date") or "")[:10]
            if not date:
                continue
            venue = e.get("venue") if isinstance(e.get("venue"), dict) else {}
            res.events.append(event(
                date, e.get("title") or "",
                time=fmt_clock(when) if when else "",
                venue=(venue or {}).get("name") or e.get("venue_name") or "",
                address=(venue or {}).get("address_1") or "",
                summary=clean_text(e.get("summary")),
                cost=evvnt_cost(e),
                url=first_link(e.get("links")),
                source="Boise Weekly (Evvnt)",
                **span(when, parse_iso(e.get("end_time"))),
            ))
    else:
        res.notes.append(f"stopped at {MAX_PAGES} pages")
    return res


def evvnt_cost(e: dict) -> str:
    prices = e.get("prices")
    if isinstance(prices, list) and prices:
        amounts = [p.get("value") for p in prices if isinstance(p, dict) and p.get("value") is not None]
        if amounts and all(float(a) == 0 for a in amounts if str(a).replace(".", "", 1).isdigit()):
            return "Free"
        if amounts:
            return "Paid"
    return "Unknown"


def first_link(links) -> str:
    if isinstance(links, dict):
        links = list(links.values())
    for item in links or []:
        url = item.get("url") if isinstance(item, dict) else item
        if isinstance(url, str) and url.startswith("http"):
            return url
    return ""


def fetch_totally_boise(start: dt.date, end: dt.date) -> Result:
    res = Result()
    groq = (
        f'*[_type == "event" && approved == true && endDate >= "{start.isoformat()}" '
        f'&& startDate <= "{end.isoformat()}"] | order(startDate asc)'
        '{title, startDate, startTime, endDate, endTime, location, address, city, paid, details}'
    )
    url = "https://q8ktg4r3.api.sanity.io/v2021-03-25/data/query/production?query=" + urllib.parse.quote(groq)
    for e in http_json(url).get("result") or []:
        date = (e.get("startDate") or "")[:10]
        if not date:
            continue
        end_date = (e.get("endDate") or "")[:10]
        details = e.get("details")
        if isinstance(details, list):
            details = " ".join(
                c.get("text", "") for b in details for c in ((b or {}).get("children") or [])
            )
        res.events.append(event(
            date, e.get("title") or "",
            time=(e.get("startTime") or "").strip(),
            venue=e.get("location") or "",
            address=tb_address(e.get("address") or "", e.get("city") or ""),
            summary=clean_text(details if isinstance(details, str) else ""),
            cost="Paid" if e.get("paid") else "Free",
            url="https://totallyboise.com/events",
            source="Totally Boise",
            through=end_date if end_date > date else "",
        ))
    return res


def tb_address(address: str, city: str) -> str:
    # Totally Boise addresses often already end in the city.
    return address if city and city.lower() in address.lower() else f"{address} {city}"


def fetch_bsu_localist(days: int) -> Result:
    res = Result()
    page, total = 1, 1
    while page <= min(total, MAX_PAGES):
        data = http_json(f"https://events.boisestate.edu/api/2/events?pp=100&days={days}&page={page}")
        total = (data.get("page") or {}).get("total") or 1
        for wrap in data.get("events") or []:
            e = (wrap or {}).get("event") or {}
            for inst_wrap in e.get("event_instances") or []:
                inst = (inst_wrap or {}).get("event_instance") or {}
                when = parse_iso(inst.get("start"))
                if not when:
                    continue
                date, time = from_datetime(when, inst.get("all_day"))
                res.events.append(event(
                    date, e.get("title") or "", time=time,
                    venue=e.get("location_name") or "Boise State",
                    address=e.get("address") or "",
                    summary=clean_text(e.get("description_text")),
                    cost="Free" if e.get("free") else (e.get("ticket_cost") or "Unknown"),
                    url=e.get("localist_url") or "https://events.boisestate.edu/",
                    source="Boise State",
                    status="Cancelled" if (e.get("status") or "").lower() == "canceled" else "",
                    **span(when, parse_iso(inst.get("end"))),
                ))
        page += 1
    if total > MAX_PAGES:
        res.notes.append(f"{total} pages available, fetched {MAX_PAGES}")
    return res


def fetch_bsu_music(start: dt.date, days: int) -> Result:
    res = Result()
    query = (f"?card_size=small&order=date&start_date={start.isoformat()}&days={days}"
             "&experience=&event_types%5B%5D=27407")
    for page in range(1, MAX_PAGES + 1):
        path = "/search/events" if page == 1 else f"/search/events/{page}"
        body = http_get("https://events.boisestate.edu" + path + query).decode("utf-8", "ignore")
        found = 0
        for blob in re.findall(r'<script[^>]*application/ld\+json[^>]*>(.*?)</script>', body, re.S):
            try:
                items = json.loads(blob)
            except json.JSONDecodeError:
                continue
            for e in items if isinstance(items, list) else [items]:
                if not isinstance(e, dict) or e.get("@type") != "Event":
                    continue
                when = parse_iso(e.get("startDate"))
                if not when:
                    continue
                found += 1
                loc = e.get("location") if isinstance(e.get("location"), dict) else {}
                status = (e.get("eventStatus") or "").rsplit("/", 1)[-1]
                date, time = from_datetime(when)
                res.events.append(event(
                    date, e.get("name") or "", time=time,
                    venue=loc.get("name") or "Boise State",
                    address=loc.get("address") if isinstance(loc.get("address"), str) else "",
                    summary=clean_text(e.get("description")),
                    url=e.get("url") or "",
                    source="Boise State Music",
                    status="" if status in ("", "EventScheduled") else status.removeprefix("Event"),
                ))
        if not found:
            break
    else:
        res.notes.append(f"stopped at {MAX_PAGES} pages")
    return res


def fetch_downtown_boise(start: dt.date, end: dt.date) -> Result:
    res = Result()
    param = f"{start.strftime('%m-%d-%y')}-to-{end.strftime('%m-%d-%y')}"
    url = f"https://xapi.citylightstudio.net/_bbq/_bbq_results.php?fid=88&key=03013126&bbqparam={param}"
    body = http_get(url, headers={"Referer": "https://downtownboise.org/events/events-calendar"}).decode("utf-8", "ignore")

    # Each `.bbq-row` has a month/day header followed by a <ul> of event <li>s.
    months = {m: i for i, m in enumerate(
        ["Jan", "Feb", "Mar", "Apr", "May", "Jun", "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"], 1)}
    for row in re.split(r'<div class="bbq-row">', body)[1:]:
        month_m = re.search(r'class="bbqdate-month">([A-Za-z]{3})', row)
        day_m = re.search(r'class="bbqdate-day">(\d{1,2})', row)
        if not (month_m and day_m) or month_m.group(1).title() not in months:
            continue
        mon = months[month_m.group(1).title()]
        year = start.year if mon >= start.month else start.year + 1
        try:
            date = dt.date(year, mon, int(day_m.group(1))).isoformat()
        except ValueError:
            continue
        for li in re.findall(r"<li>(.*?)</li>", row, re.S):
            href_m = re.search(r'href="(/do/[^"]+)"', li)
            title_m = re.search(r'<div class="lnk-primary">(.*?)</div>', li, re.S)
            meta_m = re.search(r'<div class="lnk-secondary">(.*?)</div>', li, re.S)
            if not title_m or not clean_text(title_m.group(1)):
                continue
            # Meta is usually "7pm - 9pm / Venue" or just "Venue"
            meta = clean_text(meta_m.group(1)) if meta_m else ""
            time, venue = "", meta
            time_m = re.match(
                r"(\d{1,2}(?::\d{2})?\s*[APap][Mm](?:\s*-\s*\d{1,2}(?::\d{2})?\s*[APap][Mm])?)\s*/\s*(.*)", meta)
            if time_m:
                time, venue = time_m.group(1).strip(), time_m.group(2).strip()
            res.events.append(event(
                date, title_m.group(1), time=time, venue=venue or "Downtown Boise",
                url=("https://downtownboise.org" + href_m.group(1)) if href_m else "",
                source="Downtown Boise",
            ))
    return res


def fetch_tribe(base: str, start: dt.date, end: dt.date, source: str, per_page: int = 50) -> Result:
    """WordPress / The Events Calendar REST API; follows next_rest_url."""
    res = Result()
    # ends_after/starts_before match overlap (start_date would drop runs already under way) but are
    # exclusive even of the named day, so pad a day each side; place() trims to the window.
    url = (f"{base}?per_page={per_page}&ends_after={(start - dt.timedelta(days=1)).isoformat()}"
           f"&starts_before={(end + dt.timedelta(days=1)).isoformat()}")
    for _ in range(MAX_PAGES):
        data = http_json(url)
        for e in data.get("events") or []:
            when = parse_iso(e.get("start_date"))
            if not when:
                continue
            date, time = from_datetime(when, e.get("all_day"))
            v = e.get("venue") if isinstance(e.get("venue"), dict) else {}
            cost = html.unescape(e.get("cost") or "").strip()
            res.events.append(event(
                date, e.get("title") or "", time=time,
                venue=v.get("venue") or "",
                address=tribe_address(v),
                summary=clean_text(e.get("description")),
                cost="Free" if cost.lower() in ("free", "0", "$0") else (cost or "Unknown"),
                url=e.get("url") or "",
                source=source,
                **span(when, parse_iso(e.get("end_date"))),
            ))
        url = data.get("next_rest_url")
        if not url:
            break
    else:
        res.notes.append(f"stopped at {MAX_PAGES} pages")
    return res


def tribe_address(venue: dict) -> str:
    parts: list[str] = []
    for key in ("address", "city", "state"):
        part = (venue.get(key) or "").strip()
        # Street lines sometimes already carry the city and state.
        if part and not any(part.lower() in p.lower() for p in parts):
            parts.append(part)
    return ", ".join(parts)


def fetch_boise_library(end: dt.date) -> Result:
    res = Result()
    body = http_get("https://boisepubliclibrary.libcal.com/rss.php?iid=5113&m=month&cid=12885")
    ns = {"libcal": "https://libcal.com/rss_xmlns.php"}
    for item in ET.fromstring(body).findall(".//item"):
        title = (item.findtext("title") or "").strip()
        date = item.findtext("libcal:date", namespaces=ns) or ""
        if not (title and date):
            continue
        start = item.findtext("libcal:start", namespaces=ns) or ""
        try:
            time = fmt_clock(dt.datetime.strptime(start[:5], "%H:%M"))
        except ValueError:
            time = ""
        venue = " — ".join(x for x in (
            item.findtext("libcal:campus", namespaces=ns),
            item.findtext("libcal:location", namespaces=ns)) if x) or "Boise Public Library"
        res.events.append(event(
            date, title, time=time, venue=venue,
            summary=clean_text(item.findtext("libcal:description", namespaces=ns)),
            cost="Free",  # sources.md: free unless noted
            url=(item.findtext("link") or "").strip(),
            source="Boise Public Library",
        ))
    # The feed only serves the current calendar month; there is no next-month parameter.
    month_end = (dt.date.today().replace(day=28) + dt.timedelta(days=4)).replace(day=1) - dt.timedelta(days=1)
    if end > month_end:
        res.notes.append(f"feed only covers through {month_end.isoformat()}")
    return res


def fetch_gcal(calendar_id: str, start: dt.date, end: dt.date, source: str, page_url: str) -> Result:
    res = Result()
    t_min = dt.datetime.combine(start, dt.time(), TZ).isoformat()
    t_max = dt.datetime.combine(end + dt.timedelta(days=1), dt.time(), TZ).isoformat()
    base = (f"https://www.googleapis.com/calendar/v3/calendars/{urllib.parse.quote(calendar_id)}/events"
            f"?timeMin={urllib.parse.quote(t_min)}&timeMax={urllib.parse.quote(t_max)}"
            f"&singleEvents=true&orderBy=startTime&maxResults=250&key={GCAL_KEY}")
    token = ""
    for _ in range(MAX_PAGES):
        data = http_json(base + (f"&pageToken={token}" if token else ""))
        for e in data.get("items") or []:
            s, f = e.get("start") or {}, e.get("end") or {}
            if s.get("dateTime"):
                when = parse_iso(s["dateTime"])
                date, time = from_datetime(when)
                extra = span(when, parse_iso(f.get("dateTime")))
            elif s.get("date"):
                date, time = s["date"], "All day"
                # All-day end.date is exclusive.
                last = (dt.date.fromisoformat(f["date"]) - dt.timedelta(days=1)).isoformat() if f.get("date") else ""
                extra = {"through": last} if last > date else {}
            else:
                continue
            res.events.append(event(
                date, e.get("summary") or "", time=time,
                venue=(e.get("location") or "").split(",")[0],
                address=e.get("location") or "",
                summary=clean_text(e.get("description")),
                url=page_url,
                source=source,
                status="Cancelled" if e.get("status") == "cancelled" else "",
                **extra,
            ))
        token = data.get("nextPageToken") or ""
        if not token:
            break
    return res


# ---------- Dedupe & write ----------

STOP = {"the", "a", "an", "at", "of"}


def norm(s: str) -> str:
    return re.sub(r"[^a-z0-9 ]+", "", (s or "").lower()).strip()


def dedupe_key(e: dict) -> tuple:
    # Title plus the first meaningful venue word: catches "The Olympic" vs "Olympic Venue",
    # while keeping same-titled events at different library branches apart.
    venue_word = next((w for w in norm(e["venue"]).split() if w not in STOP), "")
    return (e["date"], norm(e["title"]), venue_word)


def merge(into: dict, dup: dict) -> None:
    for k in ("time", "address", "summary", "url", "status", "through", "ends"):
        if not into.get(k) and dup.get(k):
            into[k] = dup[k]
    if into.get("cost") in ("", "Unknown") and dup.get("cost") not in ("", "Unknown"):
        into["cost"] = dup["cost"]
    if dup["source"] not in into["source"]:
        into["source"] += f", {dup['source']}"


def span_days(e: dict) -> int:
    if not e.get("through"):
        return 1
    return (dt.date.fromisoformat(e["through"]) - dt.date.fromisoformat(e["date"])).days + 1


def place(events: list[dict], start: str, end: str) -> tuple[list[dict], list[dict]]:
    """Split events into per-day entries and long-running listings, keeping anything that overlaps."""
    dated: list[dict] = []
    ongoing: list[dict] = []
    for e in events:
        if e["date"] > end or (e.get("through") or e["date"]) < start:
            continue
        n = span_days(e)
        if n == 1:
            dated.append(e)
        elif n <= SHORT_SPAN:
            first = dt.date.fromisoformat(e["date"])
            for i in range(n):
                day = (first + dt.timedelta(days=i)).isoformat()
                if start <= day <= end:
                    dated.append({**e, "date": day, "day": i + 1, "of": n, "starts": e["date"]})
        else:
            ongoing.append(e)
            if e["date"] >= start:
                dated.append(e)  # opening day is still news
    return dated, ongoing


def short_date(iso: str) -> str:
    return dt.date.fromisoformat(iso).strftime("%b %-d")


def sort_minutes(t: str) -> int:
    """Best-effort sort key for free-text times; bare hours 1–7 are assumed PM."""
    if not t or t == "All day":
        return -1 if t else 24 * 60
    m = re.match(r"\s*(\d{1,2})(?::(\d{2}))?\s*([ap])?", t, re.I)
    if not m:
        return 24 * 60
    h, mins, ap = int(m.group(1)), int(m.group(2) or 0), (m.group(3) or "").lower()
    if ap == "p" and h < 12 or not ap and 1 <= h <= 7:
        h += 12
    if ap == "a" and h == 12:
        h = 0
    return h * 60 + mins


def render(e: dict) -> list[str]:
    title = f"### {e['title']}" + (f" — **{e['status'].upper()}**" if e.get("status") else "")
    when = e.get("time") or "Time not listed"
    if e.get("day"):
        day = f"day {e['day']} of {e['of']}, {short_date(e['starts'])} – {short_date(e['through'])}"
        if e["day"] == 1:
            when = f"{when} · {day}"
        elif e["day"] == e["of"] and e.get("ends"):
            when = f"{day[0].upper()}{day[1:]} · ends {e['ends']}"
        else:
            when = f"{day[0].upper()}{day[1:]} · hours not listed"
    elif e.get("through"):
        when += f" (runs through {e['through']})"
    where = e.get("venue") or "Venue not listed"
    if e.get("address") and e["address"] != where:
        where += f" — {e['address']}"
    lines = [title, f"- **When:** {when}", f"- **Where:** {where}", f"- **Cost:** {e.get('cost') or 'Unknown'}"]
    if e.get("summary"):
        lines.append(f"- **Summary:** {e['summary']}")
    if e.get("url"):
        lines.append(f"- **Link:** {e['url']}")
    lines += [f"- **Source:** {e['source']}", ""]
    return lines


def write_date_file(outdir: Path, d: dt.date, events: list[dict], running: int, stamp: str) -> None:
    lines = [d.strftime("# Events — %A, %B %-d, %Y"), "", f"_Fetched {stamp}. {len(events)} events._", ""]
    if not events:
        lines.append("_No events found._")
    # Later days of a multi-day event have no listed start, so they lead with the all-day items.
    for e in sorted(events, key=lambda e: (
            -1 if e.get("day", 1) > 1 else sort_minutes(e.get("time", "")), e["title"].lower())):
        lines += render(e)
    if running:
        lines.append(f"_Plus {running} long-running listings active today — see ongoing.md._")
    (outdir / f"events-{d.isoformat()}.md").write_text("\n".join(lines).rstrip() + "\n")


def write_ongoing(outdir: Path, events: list[dict], stamp: str) -> None:
    lines = [
        "# Ongoing listings", "",
        f"_Fetched {stamp}. These span more than {SHORT_SPAN} days and list only a date range — "
        "the source gives no daily schedule, so check the venue before assuming a specific day._", "",
    ]
    for e in sorted(events, key=lambda e: e["title"].lower()):
        lines += render({**e, "time": f"From {e['date']}" + (f", {e['time']}" if e.get("time") else "")})
    (outdir / "ongoing.md").write_text("\n".join(lines).rstrip() + "\n")


def main() -> int:
    ap = argparse.ArgumentParser()
    ap.add_argument("--days", type=int, default=14)
    ap.add_argument("--outdir", type=Path, default=DEFAULT_OUT)
    args = ap.parse_args()

    today = dt.datetime.now(TZ).date()
    end = today + dt.timedelta(days=args.days)
    sources = [
        ("evvnt", lambda: fetch_evvnt(today, end)),
        ("totallyboise", lambda: fetch_totally_boise(today, end)),
        ("bsu-localist", lambda: fetch_bsu_localist(args.days)),
        ("bsu-music", lambda: fetch_bsu_music(today, args.days)),
        ("downtownboise", lambda: fetch_downtown_boise(today, end)),
        ("boisemom", lambda: fetch_tribe("https://boisemom.com/wp-json/tribe/events/v1/events",
                                         today, end, "Boise Mom")),
        ("storystorynight", lambda: fetch_tribe("https://storystorynight.org/wp-json/tribe/events/v1/events",
                                                today, end, "Story Story Night", per_page=10)),
        ("library-rss", lambda: fetch_boise_library(end)),
        ("astronomy", lambda: fetch_gcal(
            "c_e59ed71d81b5c346bd542803429d8695267ae94601cb0e1d43ae9dd7a99c99aa@group.calendar.google.com",
            today, end, "Boise Astronomical Society", "https://boiseastronomicalsociety.org/events/")),
        ("boisehive", lambda: fetch_gcal(
            "c_1c6f4a51dd60bc04d87fcfd89e01b7f9b211fbfba68c7034c5340cdc70338a5d@group.calendar.google.com",
            today, end, "Boise Hive", "https://calendar.google.com/calendar/u/0/embed?ctz=America/Denver&src="
            "c_1c6f4a51dd60bc04d87fcfd89e01b7f9b211fbfba68c7034c5340cdc70338a5d@group.calendar.google.com")),
    ]

    all_events: list[dict] = []
    status: list[str] = []
    for name, fn in sources:
        try:
            res = fn()
        except Exception as e:
            status.append(f"- {name}: ERROR {e}")
            print(f"[{name}] ERROR {e}", file=sys.stderr)
            continue
        all_events.extend(res.events)
        note = f" ({'; '.join(res.notes)})" if res.notes else ""
        status.append(f"- {name}: {len(res.events)} events{note}")
        print(f"[{name}] {len(res.events)} events{note}")

    window = (today.isoformat(), end.isoformat())
    dated, long_running = place(all_events, *window)
    kept: dict[tuple, dict] = {}
    for e in dated:
        k = dedupe_key(e)
        if k in kept:
            merge(kept[k], e)
        else:
            kept[k] = e
    ongoing: dict[tuple, dict] = {}
    for e in long_running:
        k = dedupe_key(e)[1:]  # same listing re-posted with different start dates
        if k in ongoing:
            merge(ongoing[k], e)
        else:
            ongoing[k] = e
    by_date: dict[str, list[dict]] = defaultdict(list)
    for e in kept.values():
        by_date[e["date"]].append(e)

    args.outdir.mkdir(parents=True, exist_ok=True)
    stamp = dt.datetime.now(TZ).strftime("%Y-%m-%d %H:%M %Z")
    d = today
    while d <= end:
        iso = d.isoformat()
        running = sum(1 for e in ongoing.values() if e["date"] < iso <= e["through"])
        write_date_file(args.outdir, d, by_date.get(iso, []), running, stamp)
        d += dt.timedelta(days=1)
    write_ongoing(args.outdir, list(ongoing.values()), stamp)

    log_path = args.outdir / "fetch-log.md"
    entry = [f"## {stamp}", *status,
             f"- Range: {window[0]} → {window[1]}",
             f"- Kept {len(kept)} of {len(dated)} day entries after dedupe; {len(ongoing)} ongoing", ""]
    prev = log_path.read_text() if log_path.exists() else "# Boise Events — Fetch Log\n"
    log_path.write_text(prev.rstrip() + "\n\n" + "\n".join(entry))

    print(f"\nWrote {args.days + 1} date files to {args.outdir} — {len(kept)} events, {len(ongoing)} ongoing.")
    return 0


if __name__ == "__main__":
    sys.exit(main())
