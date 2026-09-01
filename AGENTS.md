# CLAUDE.md

Guidance for AI agents working in this repository.

## What this is

The personal site **ericeaglstun.com** — a single-page Hugo static site with a
small custom theme (`themes/ee/`). No CMS, no JS framework, no build pipeline
beyond Hugo itself. Keep it simple; that's the point.

## Project map

- `content/_index.md` — the home page copy. This is essentially the **only**
  content page. Edits to the visible text happen here, in the markdown body
  (the front matter `title` is "Home" and not displayed).
- `hugo.toml` — site config: `title`, `params.tagline`, `params.description`,
  `params.photo`, and the social `[[params.links]]` list.
- `themes/ee/` — the custom theme. Layout changes (markup, structure) live in
  `layouts/`; styling in `static/css/style.css`. There is no upstream theme to
  pull from — this is hand-rolled.
- `archetypes/default.md` — scaffolding for `hugo new` content.
- `echoes/` — audio (`echoes_and_static.mp3`) and a lead sheet. Not wired into
  the built site; treat as loose assets unless asked otherwise.

## Conventions

- **Social links**: each `[[params.links]]` block has an `active` boolean.
  `true` = shown on the live page; `false` = kept in the repo but hidden. To
  hide a link, flip the flag — don't delete the block.
- **Theme is local**: when changing look or layout, edit `themes/ee/` directly.
- **Tone of the copy**: the home page voice is wry and first-person. Match it if
  asked to edit prose; don't flatten it into corporate boilerplate.

## Build & run

```bash
hugo server     # dev, live reload, http://localhost:1313
hugo --minify   # production build -> ./public
```

## Deploy

`./deploy.sh` builds minified and rsyncs `public/` to the server. **Both
`deploy.sh` and `.env` are gitignored** — `.env` holds `DEPLOY_HOST`,
`DEPLOY_PATH`, and optional `DEPLOY_BASE_URL`. Don't commit either, and don't
echo their contents.

## Gotchas

- **`.claude/` is gitignored** and intentionally untracked. Don't re-add it to
  git or commit anything under it.
- `main` is the Hugo site. (The repo's old WordPress history was replaced; if
  you see references to `wp-*` files, that's the abandoned past — not this site.)
- `echoes/echoes_and_static.mp3` is left untracked on purpose. Leave it alone
  unless asked.
