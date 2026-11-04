# Boise Events — Sources

## Sources

### Boise State Events — Music & Arts

- **URL:** https://events.boisestate.edu/search/events?card_size=small&order=date&start_date={START}&days={DAYS}&experience=&event_types[]=27407
- **Type:** web (JSON-LD in page source)
- **Covers:** BSU music events — jazz, recitals, concerts, masterclasses, Treefort tie-ins
- **Query params:**
  - `start_date` — `YYYY-MM-DD` (default: today)
  - `days` — lookahead window (e.g. 92 for ~3 months)
  - `event_types[]=27407` — music department filter (frontend-only, not available in API)
  - `card_size=small` — compact layout
  - `order=date` — chronological
  - `experience=` — all (in-person + virtual)
- **Pagination:** page number in PATH, not query string
  - Page 1: `/search/events?...`
  - Page 2: `/search/events/2?...`
  - Page 3: `/search/events/3?...`
  - ~9 events per page
- **Parsing:**
  - Events embedded as Schema.org JSON-LD in `<script>` tags in page source
  - Extract `<script>` tags containing `"@type":"Event"`, parse as JSON
  - Key fields: `name`, `description`, `startDate`, `endDate`, `location.name`, `location.address`
  - The Localist API (`/api/2/events`) does NOT reliably return music events — use page scraping
  - Many events are free (recitals, masterclasses, jam sessions)

### Boise State Events — All (API)

- **URL (API):** https://events.boisestate.edu/api/2/events?pp=50&days=14&page=1
- **Type:** api (Localist JSON)
- **Covers:** All BSU campus events — athletics, lectures, student life, some arts
- **Notes:**
  - JSON API, paginate with `&page=N`, control window with `&days=N`
  - Events nested under `events[].event` — key fields: `title`, `description_text`, `location_name`, `address`, `ticket_url`, `ticket_cost`, `free`, `tags`, `event_instances[].event_instance.start/end`
  - Use as supplement — music events from the JSON-LD source above are more complete

### Boise Weekly / Idaho Press — Local Events

- **URL (human):** https://www.idahopress.com/boiseweekly/local-events
- **URL (API):** https://discovery.evvnt.com/api/publisher/7074/home_page_events?fromDate={FROM}&hitsPerPage=50&multipleEventInstances=true&page=0&publisher_id=7074&toDate={TO}
- **Type:** api (Evvnt JSON)
- **Covers:** Broad local events — art classes, music, comedy, food, community, trivia, markets
- **Notes:**
  - Replace `{FROM}` and `{TO}` with `YYYY-MM-DD` dates
  - Paginate with `&page=N` (0-indexed), control page size with `&hitsPerPage=N`
  - Events in `rawEvents[]` — key fields: `title`, `summary`, `start_date`, `start_time`, `end_date`, `end_time`, `venue_name`, `links` (tickets/booking), `category_ids`, `keywords`
  - Image data is bulky — skip when parsing, only use if displaying
  - Multi-day: `end_date` is always null; the span is in `end_time` (ISO timestamp). With
    `multipleEventInstances=true` many runs come back as one record per performance, but
    swaps, markets, and some shows are a single record spanning several days
  - `fromDate` matches start dates only — an event that began earlier is not returned, so
    query a few days early to catch spans already under way

### Totally Boise — Events Calendar

- **URL (human):** https://totallyboise.com/events
- **URL (API):** https://q8ktg4r3.api.sanity.io/v2021-03-25/data/query/production?query={GROQ}
- **Type:** api (Sanity CMS / GROQ query)
- **Covers:** Broad local events — comedy, music, food/wine, art, community, markets, family
- **Notes:**
  - Public Sanity API, no auth required
  - GROQ query for upcoming events:
    ```
    *[_type == "event" && approved == true && endDate >= "{TODAY}"] | order(startDate asc) [0..49]{title, startDate, startTime, endDate, endTime, location, address, city, paid, details}
    ```
  - URL-encode the query as `?query=<encoded>`
  - Key fields: `title`, `startDate`, `startTime`, `location`, `address`, `city`, `paid` (bool)
  - `details` is block content (Portable Text) — extract `.children[].text` for plain text
  - Includes recurring events with old `startDate` but future `endDate` — filter client-side if needed
  - Covers Boise, Garden City, Meridian, Nampa, and surrounding Treasure Valley

### Downtown Boise Association — Events Calendar

- **URL (human):** https://downtownboise.org/events/events-calendar
- **URL (API):** https://xapi.citylightstudio.net/_bbq/_bbq_results.php?fid=88&key=03013126&bbqparam={DATE_RANGE}
- **Type:** api (HTML fragments)
- **Covers:** Downtown Boise events — live music, comedy, film, markets, nightlife, art, community
- **Notes:**
  - Requires `User-Agent` header (blocks bare curl) and `Referer: https://downtownboise.org/events/events-calendar`
  - Date range format in `bbqparam`: `MM-DD-YY-to-MM-DD-YY` (e.g. `03-01-26-to-03-07-26`)
  - Empty `bbqparam=` returns current week
  - Returns HTML, not JSON — parse with regex:
    - Event name: `<div class="lnk-primary">...</div>`
    - Details (time/venue): `<div class="lnk-secondary">...</div>`
    - Event link: `<a href="/do/{slug}">` (prepend `https://downtownboise.org`)
  - Navigation: next/prev week links in `href="#MM-DD-YY-to-MM-DD-YY"` format
  - ~40-50 events per week, good downtown coverage

### Story Story Night — Live Storytelling

- **URL (human):** https://storystorynight.org/events/
- **URL (API):** https://storystorynight.org/wp-json/tribe/events/v1/events?start_date={START}&per_page=10
- **Type:** api (WordPress REST / The Events Calendar)
- **Covers:** Live storytelling events at JUMP — Moth-style format with featured storytellers, story slam, live music
- **Notes:**
  - `{START}` is `YYYY-MM-DD` format
  - Monthly events, usually last Monday of the month at JUMP (1000 W Myrtle St, Boise)
  - Key fields: `events[].title`, `events[].start_date`, `events[].end_date`, `events[].venue.venue`, `events[].venue.address`, `events[].description`, `events[].url`, `events[].cost`
  - Current season (25/26) uses emoji-inspired themes
  - Format: emcee + 3 featured storytellers (true stories, no notes) + open story slam + live musical guest
  - Doors typically 6:30 PM, stories 7-9 PM

### Boise Astronomical Society — Events Calendar

- **URL (human):** https://boiseastronomicalsociety.org/events/
- **URL (API):** https://www.googleapis.com/calendar/v3/calendars/c_e59ed71d81b5c346bd542803429d8695267ae94601cb0e1d43ae9dd7a99c99aa@group.calendar.google.com/events?timeMin={START}&timeMax={END}&singleEvents=true&orderBy=startTime&maxResults=50&key=AIzaSyBNlYH01_9Hc5S1J9vuFmu2nUqBZJNAXxs
- **Type:** api (Google Calendar v3 JSON)
- **Covers:** Boise Astronomical Society — star parties, monthly meetings, Messier Marathons, First Friday Astronomy, comet/eclipse events, workshops, buy/sell/trade nights
- **Notes:**
  - Public Google Calendar embedded on their events page
  - `{START}` and `{END}` are ISO 8601 timestamps with timezone (e.g. `2026-03-01T00:00:00-07:00`)
  - `singleEvents=true` expands recurring events into individual instances
  - Key fields: `items[].summary` (title), `items[].start.dateTime` or `items[].start.date` (all-day events use date only), `items[].end.dateTime`, `items[].description`, `items[].location`
  - Some events are all-day (star parties, marathons) — use `start.date` when `start.dateTime` is absent
  - All-day `end.date` is exclusive: Sep 11 → Sep 14 means the event runs Sep 11–13
  - Monthly meetings at Anser Charter School (202 E 42nd St, Garden City)
  - Star parties at Dedication Point and Bruneau Dunes State Park
  - First Friday Astronomy at BSU Education/Science Building room 112

### Boise Hive — Public Events

- **URL (human):** https://calendar.google.com/calendar/u/0/embed?ctz=America/Denver&src=c_1c6f4a51dd60bc04d87fcfd89e01b7f9b211fbfba68c7034c5340cdc70338a5d@group.calendar.google.com
- **URL (API):** https://www.googleapis.com/calendar/v3/calendars/c_1c6f4a51dd60bc04d87fcfd89e01b7f9b211fbfba68c7034c5340cdc70338a5d@group.calendar.google.com/events?timeMin={START}&timeMax={END}&singleEvents=true&orderBy=startTime&maxResults=50&key=AIzaSyBNlYH01_9Hc5S1J9vuFmu2nUqBZJNAXxs
- **Type:** api (Google Calendar v3 JSON)
- **Covers:** Boise Hive community space — blues/jazz jams, live music, support groups, art events
- **Notes:**
  - Public calendar, uses Google's embedded API key
  - `{START}` and `{END}` are ISO 8601 timestamps with timezone (e.g. `2026-03-01T00:00:00-07:00`)
  - `singleEvents=true` expands recurring events into individual instances
  - Key fields: `items[].summary` (title), `items[].start.dateTime`, `items[].end.dateTime`, `items[].description`, `items[].location`
  - Recurring events (jams, support groups) auto-expand with the singleEvents param

### Boise Mom — Family Events

- **URL (human):** https://boisemom.com/events/
- **URL (API):** https://boisemom.com/wp-json/tribe/events/v1/events?per_page=50&start_date={START}
- **Type:** api (WordPress REST / The Events Calendar)
- **Covers:** Family-oriented events — consignment sales, markets, kids activities, library programs, parent groups
- **Notes:**
  - `{START}` is `YYYY-MM-DD` format (e.g. `2026-04-11`)
  - Paginate with `&page=N` (1-indexed), control page size with `&per_page=N` (max 50)
  - Key fields: `events[].title`, `events[].description`, `events[].start_date`, `events[].end_date`, `events[].venue.venue`, `events[].venue.address`, `events[].cost`, `events[].website`
  - All times are in America/Boise timezone
  - Good source for kid-friendly activities, consignment sales, family markets, and library events
  - Categories include "Community Event", "Free" for filtering
  - Window by overlap with `ends_after` / `starts_before`; `start_date` drops events
    already under way. Both bounds are exclusive of the named day (even with a time), so
    pad one day each side
  - `end_date` past midnight is often just a late night (9:15 PM → 2 AM), not a second day
  - HTML in description field — strip tags for clean text

### Boise Public Library — Events RSS

- **URL (human):** https://boisepubliclibrary.libcal.com/events
- **URL (RSS):** https://boisepubliclibrary.libcal.com/rss.php?iid=5113&m=month&cid=12885
- **Type:** rss (XML RSS 2.0 with LibCal namespaces)
- **Covers:** All Boise Public Library events — storytimes, crafts, book clubs, tech classes, fitness programs, community events
- **Notes:**
  - RSS feed covers current month by default (`m=month`)
  - Custom LibCal namespaces provide clean structured data: `libcal:date`, `libcal:start`, `libcal:end`, `libcal:campus`, `libcal:location`, `libcal:description`
  - Key fields: `title`, `libcal:date` (YYYY-MM-DD), `libcal:start/end` (HH:MM:SS), `libcal:campus` (branch), `libcal:location` (room), `libcal:description`, `category[]`
  - Categories: "Family Friendly", "Arts and Crafts", "Children's Storytimes", "Adult Social", "Book Clubs", "Healthy Aging", "School Prep/STEAM", "Other"
  - All events are free unless noted
  - Branch locations: Hillcrest, Cole & Ustick, Collister, Bown Crossing, Downtown (construction in 2026)
  - HTML in descriptions — strip tags for clean text

### Boise With Kids — Family Events Calendar

- **URL (human):** https://boisewithkids.com/events/
- **URL (API):** None available
- **Type:** manual (web scraping required)
- **Covers:** Curated family-friendly events — kids activities, educational programs, outdoor adventures, seasonal celebrations, camps/classes
- **Notes:**
  - Well-curated calendar specifically for families with children
  - Monthly calendar view with detailed event descriptions
  - Covers Treasure Valley: Boise, Meridian, Nampa, Caldwell, Eagle, Garden City
  - Categories include: homeschool programs, outdoor activities, library events, retail events (Home Depot, stores), farm/nature events, museums, sports/fitness
  - Mix of free and paid events, clearly labeled
  - Regular recurring events: First Thursday downtown, weekly library programs, seasonal celebrations
  - Special features: camp/activity fairs, educational field trips, unique local experiences
  - Website includes detailed descriptions with times, locations, registration links
  - Partners with KISSIN 92.3 FM for weekly family event roundups
  - No RSS/API — would require HTML parsing of calendar grid and event detail pages
  - High-quality source for family-specific programming that other sources might miss

### Meridian Library District — Events Calendar

- **URL (human):** https://www.mld.org/events/upcoming
- **URL (API):** None available
- **Type:** manual (web scraping required)
- **Covers:** All Meridian Library District events — storytimes, maker programs, teen groups, adult classes, community support services
- **Notes:**
  - Four branch locations: Orchard Park, Pinnacle, unBound, Cherry Lane (closed for renovation)
  - Rich programming across all ages: Baby Time, high-energy storytimes, LEGO Brick Club, Teen Gatherings, ASL conversation, watercolor workshops
  - Special programs: QSA (Queer-Straight Alliance), 3D modeling/TinkerCAD, sing-along movies on giant screen at Pinnacle
  - Unique offerings: Depression/Bipolar Support Alliance groups, Idaho Department of Labor services, Finance Fair for entrepreneurs
  - Community outreach: offsite teen programs at parks, Home Delivery services
  - Clear age targeting: Pre-K (0-5), School Age (6-11), Teens (12-18), Adults, Seniors
  - All events are free unless otherwise noted
  - Registration required for some programs (noted on individual events)
  - Detailed room/venue information provided
  - No RSS/API — would require HTML parsing of event listing pages
  - Complements Boise Public Library programming with different geographic coverage (Meridian focus)
