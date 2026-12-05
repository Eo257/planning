# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.

## Current state

A lunch menu voting web app for one class, to be built from the documents here. `index.html` holds the page; lunch-STEPS.md defines what each stage adds. Documents are written in Korean.

- [lunch-PRD.md](lunch-PRD.md): requirements and completion criteria (the source of truth)
- [lunch-STEPS.md](lunch-STEPS.md): build order in four stages (skeleton → features → design → verification), each with its own check

## Running and verifying

There is no build, lint or test tooling, and PHP is not installed on this Mac. A static server shows the page but cannot run `api.php`; to exercise the page locally, use a mock server that answers `api.php`. Real saving can only be verified on Cafe24, against lunch-PRD.md §8.

## Architecture

- `index.html` (one file with HTML, CSS and JS) calls `api.php`, which talks to the Cafe24 web hosting DB. Supabase is not used: the user switched this app to Cafe24.
- `schema.sql` creates the `votes` table. Each button press inserts one row; results are counted per menu.
- The user creates `config.php` on their own, with the DB password; keep it in `.gitignore` and provide `config.sample.php`.
- The sibling shopping app (`../장보기`) already follows this layout with PDO and can serve as a reference. The host's PHP version is not yet known, so keep syntax compatible with PHP 7.0.
- Deploy to a folder of its own on Cafe24 so it does not overwrite another app's `index.html` and `api.php`.

## Constraints

- `api.php` only reads results and adds votes. No update or delete.
- Accept only the five menus: 김치찌개, 돈가스, 비빔밥, 라면, 샐러드.
- Use prepared statements; DB credentials stay out of `index.html` and GitHub.
- The layout must work well on phones.
