# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.

## Current state

A lunch menu voting web app for one class. Features and design are built; stage 4 (verification) is still open because nothing has been confirmed on Cafe24 yet. Documents are written in Korean.

- [lunch-PRD.md](lunch-PRD.md): requirements and completion criteria (the source of truth)
- [lunch-STEPS.md](lunch-STEPS.md): build order in four stages (skeleton → features → design → verification), each with its own check

## Running and verifying

There is no build, lint or test tooling, and PHP is not installed on this Mac. A static server shows the page but cannot run `api.php`; to exercise the page locally, use a mock server that answers `api.php`. Real saving can only be verified on Cafe24, against lunch-PRD.md §8.

A mock needs only to serve this folder and answer `GET`/`POST api.php` with `[{menu, total}]` (actions `add`, `vote`, `reset`). It does not reproduce `api.php` validation. Keep it outside the repository.

- The party opens only when some menu has a vote. The reindeer and its lasers are on screen only for the first 40% of each 10s cycle.
- Sound cannot be heard from here: render `setupSound(new OfflineAudioContext(...))` plus `playStep` calls and inspect the samples, or attach an analyser to `out` while it plays.

## Architecture

- `index.html` (one file with HTML, CSS and JS) calls `api.php`, which talks to the Cafe24 web hosting DB. Supabase is not used: the user switched this app to Cafe24.
- `schema.sql` creates `votes` (one row per vote; the user picks a menu, then presses [선택하기]) and `lunch_menus` (seeded with five defaults; users add more). Both name columns use `utf8mb4_bin` so emoji-only names stay distinct; a database created from an older `schema.sql` needs altering. `GET` and `POST {action: add|vote|reset, menu}` (`reset` needs no menu) on `api.php` all return `[{menu, total}]`. The menu list comes only from the database; the page builds the buttons from it. Counts stay hidden on screen until [결과 보기] is pressed, then show sorted with the top menu (all of them on a tie).
- The user creates `config.php` on their own, with the DB password; keep it in `.gitignore` and provide `config.sample.php`.
- The sibling shopping app (`../장보기`) already follows this layout with PDO and can serve as a reference. The host's PHP version is not yet known, so keep syntax compatible with PHP 7.0.
- Deploy to a folder of its own on Cafe24 so it does not overwrite another app's `index.html` and `api.php`.

## Pitfalls already hit

- Class names are global across party pieces: `.beam` is the UFO light, which is why the lasers use `.ray`.
- Menu names are user input: look them up in `FOODS` with an own-property check, not `FOODS[name]`.
- `send()` re-enables its button when it finishes; [선택하기] state is decided by `showSelection()` (the `voting` flag blocks double votes).
- The Browser pane never shows `confirm()`, so reset uses the in-page `dialog#reset-ask`.

## Constraints

- `api.php` reads results, adds menus, adds votes, and `reset` deletes all votes (menus stay; the page confirms first). The user asked for reset; no other update or delete. There is no login, so anyone can reset.
- Menu names are 1–20 characters, unique, and rendered as literal text. Votes are accepted only for listed menus.
- Use prepared statements; DB credentials stay out of `index.html` and GitHub.
- The layout must work well on phones.
- Design chosen by the user: plain modern everyday screen; [결과 보기] opens a loud full-screen party (spinning winner name; three or more tied names are shown small and only sway, via `#champion.many`, fireworks, confetti, many santa-hat cats, santa in sunglasses playing a trumpet), all inline CSS/SVG plus emoji props. Most cats dance identically; each special behaviour belongs to exactly one cat (the train counts as one act). The user wants order within chaos (not a stiff grid, not random scatter), equal-sized ordinary cats with larger special ones, every cat moving, and no giant screen-covering cat: specials have fixed slots or lanes in `addSpecialCats`, and `addCrowd` places ordinary cats in a staggered pattern with slight jitter, mirrored halves and a wave-timed dance, skipping text, santa, buttons and specials, and dimming cats in the reindeer/train lane. The reindeer is an inline SVG (`template#deer`) that shakes its head while red club-style laser beams sweep from its nose only (swept, not strobed; hidden off screen and under reduced motion). Extras: food rain, reindeer, disco lights, shake, news ticker, tap for meow/fireworks, opt-in synthesized sound (a looping 128 BPM meow EDM remix built in WebAudio, `playStep`; no audio files). Keep flashing slow and honor reduced motion.
