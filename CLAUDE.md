# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.

## Project

**Musikwichteln** — a yearly music gift exchange. Participants submit a song (title or Spotify/YouTube link) plus a personal message. On Christmas Eve, everyone receives their assigned "Wichtel" partner's song via email. Access to `output-data/` must be restricted (it contains the draw script and resulting data).

The project is plain PHP + vanilla JS + CSS, served by Apache/nginx with PHP. No build step, no framework, no test runner, no lint config. It runs on a shared host that supports `mail()`.

## Files

- `index.php` — submission form with live Spotify/YouTube embed preview. POSTs via `fetch` to `save_entry.php`.
- `save_entry.php` — validates input with `htmlspecialchars`, appends an entry (including a pre-rendered embed iframe) to `output-data/data.json`, and sends a confirmation email to the submitter.
- `abrufen.php` — post-draw lookup page. Takes an email, SHA-256-hashes it (lowercased, trimmed), looks it up in `output-data/assignments.json`, and renders the assigned song + message + embed.
- `output-data/wichteln.php` — the draw script. Reads `data.json`, performs a seeded Fisher-Yates shuffle that re-seeds until no one is assigned to themselves, emails each giver their receiver's song, then writes `assignments.json` keyed by `sha256(email)`. **Must not be publicly accessible** — it both triggers the draw and prints all assignments.
- `style.css` — neobrutalist design (Space Grotesk font, solid black borders, offset box-shadows, dark-blue/gold palette via CSS vars).
- `output-data/data.json` — submitted entries array. Gitignored.
- `output-data/assignments.json` — draw result, keyed by SHA-256 of email. Gitignored.

## Architecture notes

- Data lives in two flat JSON files, not a database. `data.json` is the append-only submissions log; `assignments.json` is the final mapping.
- Emails are stored in plaintext in `data.json` but hashed (SHA-256) for lookup keys in `assignments.json` — the lookup page never sees raw emails of other participants.
- Embed HTML is rendered once in `save_entry.php` and stored verbatim in `data.json`. `detectEmbed` in `save_entry.php` and the iframe construction in `abrufen.php`/`wichteln.php` duplicate the URL-parsing logic — changes to supported URL formats need to be made in all three places.
- The shuffle in `wichteln.php` uses a deterministic seed (`1337`) and restarts from `i = -1` on any self-assignment, incrementing the seed. For small participant counts this is fine; for large groups it could loop many times.
- `wichteln.php` references `data.json` / `assignments.json` without the `output-data/` prefix because it lives inside that directory itself. The other scripts reference them as `output-data/...`.
- Emails are sent with PHP `mail()` — no SMTP auth, no retry, no error handling beyond `@mail`'s silent suppression.
