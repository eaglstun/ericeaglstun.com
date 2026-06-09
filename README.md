# ericeaglstun.com

Personal site for Eric Eaglstun — software engineer & musician in Boise, Idaho.
A single-page [Hugo](https://gohugo.io/) static site with a small custom theme.

## Stack

- **Hugo** (extended) `v0.161.1+` — see `hugo version`
- Custom theme in `themes/ee/` (no external theme dependency)
- Plain CSS, no JS build step

## Layout

```
content/_index.md     # the home page copy (the only content page)
hugo.toml             # config: title, tagline, social links
themes/ee/            # the custom "ee" theme
  layouts/            # index.html, baseof, partials, single/list, 404
  static/css/         # style.css
  static/img/         # eric.jpg
archetypes/           # new-content scaffolding
echoes/               # audio + lead sheet (not part of the built site)
deploy.sh             # build + rsync deploy (gitignored — see below)
```

## Develop

```bash
hugo server           # live-reload dev server at http://localhost:1313
```

## Build

```bash
hugo --minify         # outputs to ./public
```

## Deploy

`deploy.sh` builds (minified) and rsyncs `public/` to the server. It's
**gitignored** along with `.env`, which holds the deploy target. Configure via
`.env` (KEY=VALUE):

```
DEPLOY_HOST=user@host        # ssh target or ssh-config alias
DEPLOY_PATH=/var/www/site    # site root on the server
DEPLOY_BASE_URL=https://ericeaglstun.com/   # optional, overrides hugo.toml
```

Then:

```bash
./deploy.sh
```

## Social links

Links live in `hugo.toml` under `[[params.links]]`. Each has an `active` flag —
`true` shows it on the live page, `false` keeps it in the repo but hidden. Toggle
the flag rather than deleting the block.
