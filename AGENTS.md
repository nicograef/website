# Agent Instructions — nicograef.com

Portfolio and CV of **Nico Gräf**. Vanilla PHP 8.3 with two pages, `/` and `/cv`, plus the 404 page.

## Commands

| Command | Description |
|---------|-------------|
| `make dev` | Dev server on :8080. |
| `make check` | Quality gate: `php -l`, PHPStan level max, `tests/smoke.sh`, `make check-docs`. Without local PHP it runs in Docker. |
| `make check-docs` | Prose scan of `AGENTS.md` and `README.md`. Needs a handbook clone at `HANDBOOK`; CI has none and skips it. |
| `make apache` | `tests/apache.sh`: checks `public/.htaccess` on a real Apache. Needs Docker. |
| `make check-ci` | actionlint over `.github/workflows`. Needs Docker. |
| `make lighthouse` | Local only: Lighthouse audit of `/` and `/cv`; reports in `tmp/lighthouse/`. `CHROME_PATH` overrides the browser. |
| `make hooks` | Installs the pre-push hook. It runs `make check` before a push to `main` or a release branch. |

A push to `main` that touches the site deploys `public/` with rsync over SSH. The deploy waits for the gate, `make apache` and the workflow checks.

## Structure

Only `public/` is deployed.

- `index.php`, `cv.php` and `404.php` are the entry points. Each calls `detectLang()` and `render()`; the two pages also load their JSON.
- `lib/` holds functions that load, format and return data; only `render()` prints.
- `templates/` emits HTML only. `layout.php` is the page shell with `<head>`, header and footer; a page template renders its own `<main id="content">`.
- `content/cv.json` holds the CV, `content/projects.json` the early projects on the homepage. The featured and job cards live in `templates/home.php`.
- `sitemap.xml` is static; a new page needs an entry there.

A new route goes into both `public/.htaccess` and `router.php`, the router of the dev server.

`render($template, $vars)` turns each entry of `$vars` into a variable for the template and the layout:

| Variable | Meaning |
|----------|---------|
| `pageTitle`, `pageDescription` | Title and description, also for Open Graph |
| `lang` | `de` or `en` |
| `pageStyles` | List of the page's stylesheets |
| `pageUrl` | Canonical path; only the 404 page omits it and gets `noindex` |
| `currentPage` | Optional: `home` or `cv`, marks the navigation entry |

## Server and security

`public/.htaccess` does the following in production; the dev server applies none of the redirects, headers or folder rules:

- redirects every other host and plain HTTP to `https://nicograef.com`
- routes `/cv` and answers 404 for `.php` paths, `content/`, `lib/` and `templates/`
- sends the security headers and the cache lifetimes

The Content-Security-Policy allows only files from the own origin. Inline scripts, inline styles and external assets are blocked.

`assets/js/theme.js` sets `data-theme` on `<html>` and stores the choice in `localStorage` under `ng-theme`. It loads in `<head>` before the stylesheets and without `defer`, so the wrong theme never flashes.

CSS and JS are cached as immutable. Link them through `asset()`, which adds a content hash to the URL.

## Rules

1. **No package managers, build tools or frameworks.** No Composer, no npm.
2. **Bilingual:** every text exists in German and English. German is the default, also for a request that names no language. In the JSON files, `key_de` holds the German value of `key`.
3. **Escaping:** dynamic output goes through `htmlspecialchars()`.
4. **CSS:** native nesting. Page styles go into the page's file; `base.css` holds fonts, design tokens, the page shell and shared classes.
5. **Early projects:** titles follow `Name / Year`; `home.php` splits them there. Images are WebP, at most 800 px wide.
6. **Content facts:** facts about Nico come only from `cv.json` and `projects.json`. Never invent or embellish: no added skills, no upgraded titles.
7. **jotti wording:** jotti is **source-available**, never "open source". It is "designed for KassenSichV" („ausgelegt auf die KassenSichV"), never "compliant" or „konform". The jotti repository holds the canonical claims.
8. **Canonical domain:** links and mentions use **nicograef.com**, not nicograef.de.
