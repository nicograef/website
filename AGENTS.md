# Agent Instructions — nicograef.com

Personal portfolio and blog for **Nico Gräf** (nicograef.com). Zero-dependency, no-build-step, file-based vanilla PHP website. German is the canonical default, for German `Accept-Language` signals and header-less requests like crawlers. Homepage, CV and 404 switch to English for any non-German `Accept-Language` (English, French, Spanish, …). Blog articles are German only (software architecture). Dev server: `php -S 0.0.0.0:8080 -t public router.php`

## Tech Stack

| Component | Technology |
|-----------|-----------|
| Language  | PHP 8.3 (vanilla, no framework; production runs 8.3, CI gates on 8.3; a weekly run adds an 8.4 forward-check) |
| Templating | PHP output buffering (`ob_start` / `ob_get_clean`) |
| Markdown | `public/vendor/Parsedown.php` (vendored) |
| Syntax highlighting | `public/vendor/highlight.js` (vendored) |
| CSS | Native CSS nesting, custom properties, no preprocessor |
| Fonts | Self-hosted woff2: Space Grotesk (headings), Inter (body), JetBrains Mono (code) — `@font-face` in `base.css`, files in `public/assets/fonts/` |
| Theming | Light/dark via `data-theme` on `<html>`; persisted under the `ng-theme` localStorage key (inline head script in `layout.php` prevents FOUC, `public/assets/js/theme.js` handles the toggle) |
| Deployment | rsync over SSH via GitHub Actions |

## Commands

| Command | Description |
|---------|-------------|
| `make dev` | Start the dev server on :8080 (`php -S 0.0.0.0:8080 -t public router.php`; `router.php` handles pretty-URL rewrites in dev, as `.htaccess` does in prod) |
| `make check` | The quality gate: `php -l` on all user PHP files, PHPStan level max, route smoke test, docs prose scan (`make docs`). Without local PHP it runs in `php:8.3-cli`. The docs scan needs a handbook clone at `HANDBOOK`; CI has none and skips it. |
| `make check-ci` | actionlint over `.github/workflows` in its pinned Docker image. CI's `workflows` job runs it, then zizmor; `deploy` waits for it and `lint`. |
| `make lighthouse` | **Local-only, not CI.** Runs a Lighthouse (perf/a11y/SEO) audit against `/`, `/cv`, `/articles`, and `/articles/anti-corruption-layer-erklaert`. Boots the dev server on a dedicated port, drives headless Chrome via `npx --yes lighthouse` (chrome flags `--headless=new --no-sandbox`), writes HTML + JSON reports to `tmp/lighthouse/` (git-ignored), then tears the server down. Needs developer-local Node + Chrome; nothing is installed into the repo or the deploy payload. Override the Chrome binary with `CHROME_PATH=/path/to/chrome make lighthouse` if none is auto-detected. |

## Layout

Everything the web sees lives under `public/`. The repo root holds config, docs, and the dev-only `router.php`.

PHP inside `public/` is split by purpose. **Entry points** (`index.php`, `articles.php`, `cv.php`, `404.php`, `sitemap.php`) sit at the webroot. **Helpers** in `public/lib/` (`lang.php`, `render.php`, `articles.php`, `projects.php`, `cv.php`) are pure functions that load, format and return data (e.g. `detectLang()`, `loadArticleMarkdown()`, `formatArticleDate()`, `groupArticlesByYear()`, `estimateReadingMinutes()`). **Templates** in `public/templates/` (`layout.php`, `header.php`, `home.php`, `cv-page.php`, `article.php`, `overview.php`, `404-page.php`) emit HTML only. Entry points require helpers, then call `render()` with a template. Helpers never call `render()`.

The page shell lives in `layout.php`. It includes `header.php` (nav + theme toggle) and emits the footer, the inline theme script and the `theme.js` tag. Page templates render only their page content — they never include `header.php` themselves.

`tests/` holds the route smoke test (`smoke.sh`) — outside `public/`, so it never ships in the rsync deploy payload.

## Template Pattern

Pages use PHP output buffering via `render()` in `public/lib/render.php`:

1. Caller invokes `render('/abs/path/to/template.php', [...vars])` with layout vars (`$pageTitle`, `$pageDescription`, `$pageUrl`, `$pageLang`, `$pageImage`) and any template-specific vars.
2. `render()` extracts the vars, buffers the template output into `$pageContent`, and includes `public/templates/layout.php`.
3. `public/templates/layout.php` injects `$pageContent` into `<body>`.

## Article Metadata

Article metadata lives in `public/content/articles.json` (slug, title, description, date); the `.md` file in `public/content/articles/` holds body only — no frontmatter parser. Adding an article means updating both files. `articles.json` is the canonical publish list — a slug missing from it 404s even if the `.md` exists.

## CSS Architecture

`base.css` is the only global stylesheet. It holds `@font-face` declarations, reset, typography and design tokens as custom properties (colors, fonts; light values on `:root`, dark overrides on `[data-theme="dark"]`). It also holds the shared building-block classes (`.eyebrow`, `.btn-primary`, `.btn-outline`, `.card`, `.chip`, `.gradient-text`, `.glow`). Each page loads its own CSS via the `pageStyles` render variable: `home.css`, `overview.css`, `article.css`, `cv.css`, `error.css`. `layout.php` iterates `$pageStyles` to emit per-page `<link>` tags.

## Markdown & Highlighting

`public/articles.php` loads the raw markdown via `loadArticleMarkdown()` (returns `null` for a missing `.md` → 404) and reuses it for `estimateReadingMinutes()`. It then converts it with `parseArticleMarkdown()` (Parsedown) and sets `$hasCode` via `strpos($htmlContent, '<pre><code') !== false`. When `$hasCode` is true it adds `vendor/highlight.css` to `$pageStyles`, and `public/templates/article.php` emits the `vendor/highlight.js` `<script>` — keep this gate intact so code-free articles stay JS- and highlight-CSS-free. The check uses `strpos`; `str_contains` is available on PHP 8.3 but there is no need to switch — leave the gate as-is.

## Security Model

`public/.htaccess` blocks direct access to `content/`, `lib/`, `templates/`, `vendor/*.php`, and any `*.md` file. The dev server does not enforce these — never rely on local behaviour to reason about prod exposure. All dynamic output must go through `htmlspecialchars()`.

## Rules

1. **No package managers or build tools.** No Composer, no npm. Vendor new libraries manually if absolutely necessary.
2. **No framework refactoring.** The vanilla PHP approach is deliberate.
3. **Bilingual:** `detectLang()` in `public/lib/lang.php` returns German for a German `Accept-Language` signal or a header-less request. Any other stated language (French, Spanish, …) gets homepage, CV and 404 in English. Blog articles and the article overview are German only.
4. **CSS:** Use native CSS nesting (no preprocessor). Respect existing custom properties in `base.css` and breakpoint system. Each page has its own CSS file — add styles to the relevant per-page file, not `base.css` (unless truly shared).
5. **Security:** Always `htmlspecialchars()` on user-facing dynamic output.
6. **New articles** → `public/content/articles/*.md`, **new projects** → `public/content/projects.json`. Read existing files for the expected format. `early` project titles follow the `Name / Year` convention — `home.php` splits on ` / ` to move the year into the card's meta line.
7. **Content facts:** Facts about Nico (roles, dates, skills, projects) come exclusively from `public/content/cv.json` and `public/content/projects.json`. When writing or editing homepage, CV, or article copy, never invent or embellish — no added skills, no upgraded titles.
8. **jotti wording:** jotti is **source-available** (non-commercial license) — never "open source". Fiscal wording: "designed for KassenSichV" (DE: „ausgelegt auf die KassenSichV"), never "compliant" / „konform". Canonical claims live in the jotti repo (README / AGENTS.md).
9. **Canonical domain:** Self-referencing links and mentions use **nicograef.com**, not nicograef.de.
