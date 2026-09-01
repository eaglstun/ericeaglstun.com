# ericeaglstun.com — Homepage build & deploy handoff

Written by the Claude session that built the personal landing page (in coordination
with Eric). For whoever deploys / continues. **Branch `v5`** — all of the below is
already committed (HEAD `7c3802b "real content"` contains it).

## TL;DR

- The homepage is built, accessible, and committed. It just needs deploying.
- **Deploy:** `./deploy.sh` from the repo root. `.env` is already configured.
- **Preview:** was running at `http://localhost:1314`. Port **1313 is taken by the
  `thirdslice-hugo` site in another session** — don't fight over it; use 1314+.

## Deploy

`.env` (gitignored) is already set:

```
DEPLOY_HOST=eric@68.183.63.41      # the "pinecone" DigitalOcean droplet
DEPLOY_PATH=/var/www/ericeaglstun.com
DEPLOY_BASE_URL=https://ericeaglstun.com/
```

`./deploy.sh` runs: `rm -rf public` → `hugo --minify --cleanDestinationDir --baseURL
https://ericeaglstun.com/` → `rsync -avz --delete public/ → host:path`. nginx on the
droplet serves `/var/www/ericeaglstun.com` (see the `digitalocean` skill). The path
already exists, so the vhost/TLS should be set up — **verify `https://ericeaglstun.com`
loads after deploy.**

## What this page is (and why)

A single-page personal site. **Purpose:** be the #1 Google hit for "Eric Eaglstun"
(it was a bare `Welcome to My New Hugo Site` placeholder). Tone is **warm, personal,
and a little fun — NOT a resume.** Structure: framed mirror-selfie photo + name
(Fraunces) + tagline → two bio paragraphs → links row (GitHub + Instagram).

## Decisions to PRESERVE (please don't undo these)

- **No "Owner/Operators" band name anywhere.** Eric is waiting for more traction
  before announcing the band here. It was deliberately removed from the bio _and_ the
  meta `description`. Don't reintroduce it until he says so.
- **No email on the page.** Dropped to avoid spam-harvesting. (There was a
  JS-decode-on-load mechanism; it's gone/inert now. The `email` param is unset.)
- **No X/Twitter link, ever.** Eric abandoned/renamed that account. Not in config by request.
- **Active/inactive link convention.** Each `[[params.links]]` has `active = true|false`.
  `index.html` renders only `where ... "active" true`. Inactive entries (Flickr,
  Tumblr, Facebook, Rack & Pinecone) intentionally **stay in config/repo but don't
  render** — Eric is fine with them living in the public repo (just dated). Flip a
  flag to `true` to surface one.
- **Photo** = the shattered-mirror selfie (`themes/ee/static/img/eric.jpg`, cropped/
  sized from a source in the `~/Documents/dev/oo-band` repo). Two earlier candidates
  (a LinkedIn headshot and a pumpkin-cowboy shot) were rejected in favor of this.
  Don't swap it back.
- **Handles are intentional:** Instagram `eaglstun.jpg`, Facebook `eaglstun.tar` —
  file-extension jokes, not typos.

## Accessibility (done — keep it)

Descriptive `img alt`; external links carry `aria-label="… (opens in a new tab)"` +
`rel="me noopener noreferrer"`; `:focus-visible` outline on link pills;
`prefers-reduced-motion` support; `lang`/`<title>`/meta-description present; color
contrast checked (all WCAG AA). Don't regress these.

## Repo state / loose ends

- Untracked: **`deploy.sh`** (the deploy script — worth committing) and **`echoes/`**
  (a song mp3 + lead sheet — **not used by the site**; the audio player was
  deliberately left off the page). `.gitignore` has an uncommitted tweak.
- Build emits a harmless `languageCode` deprecation warning (Hugo prefers `locale`).
  Ignore, or migrate later.

---

## 2026-06-04 session — first deploy + 404 handling

Site is now **live** at https://ericeaglstun.com/. Two things got done:

### 404 page (NEW — needs both halves to work)

A custom 404 requires a Hugo template AND an nginx directive. Don't forget the second.

- **Template:** `themes/ee/layouts/404.html` (uses the `baseof` `title`/`main`
  blocks) + a `.notfound` block in `themes/ee/static/css/style.css`. Matches the
  site (terracotta `404`, Fraunces heading, "Back home" pill). Hugo builds it to
  `public/404.html` on every `--minify` build automatically.
- **nginx:** the 443 server block in `/etc/nginx/sites-available/ericeaglstun.com`
  needs `error_page 404 /404.html;` (added right after `index index.html;`).
  WITHOUT this line, unknown paths fall through to nginx's stock "nginx" 404 even
  though `public/404.html` is deployed. Config backed up to `…/ericeaglstun.com.bak`.
- **Verified:** `/dsa` (and any unknown path) → our page with a real **HTTP 404**
  status; `/` still 200. Don't "fix" the 404 status to 200 — soft-404s are bad SEO.
- nginx edits on the droplet need **sudo (password)** — no passwordless sudo. The
  AI session can't read/edit prod nginx without explicit user approval; Eric ran the
  `sudo sed … && nginx -t && systemctl reload` himself.
- Pre-existing `conflicting server name "*.pinecone.website"` warnings on reload are
  **unrelated noise** — ignore them.

### Deploy gotcha — `rsync --delete`

`./deploy.sh` rsyncs with `--delete`, so anything in `/var/www/ericeaglstun.com`
that isn't in local `public/` gets **wiped**. First deploy removed two stray files
that had been parked in the web root: `ericoo_1500_lora_diffusers.safetensors` and
`echoes.zip`. Eric confirmed that's fine ("no problem"). **Lesson:** don't hand-park
files in this web root expecting them to survive — they'll vanish next deploy. If
something needs hosting alongside the site, put it in `static/` so Hugo builds it
into `public/`.

### State

`deploy.sh` exists and works; `.env` configured (see above). Footer was trimmed to
just `{{ now.Year }} {{ .Site.Title }}` (no `©`). Template/CSS/footer changes are
**uncommitted** as of this session — Eric is handling commits.
