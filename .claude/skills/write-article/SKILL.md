---
name: write-article
description: >-
  Use when the user wants to write a new German-language blog article for
  nicograef.com, rewrite an existing one, or turn research and session notes
  into an article on a software architecture or developer-workflow topic.
  Articles live in public/content/articles/ with metadata in articles.json.
---

# Write Article

Write a German-language software architecture article for nicograef.com.
The output is a Markdown file in `public/content/articles/<slug>.md` plus a
metadata entry at the top of `public/content/articles.json`.

You may skip steps if you don't consider them necessary.

## Workflow

### 1. Receive Input

Accept the following inputs from the user — all may be provided at once:

- **Thema** (required) — the topic or concept to write about
- **Quellen-URLs** (optional) — a list of source URLs to fetch and learn from
- **Session-Notizen / Entwurf** (optional) — prior research, outlines, or
  session context (e.g. a conversation with an AI assistant)

**Rewrite eines bestehenden Artikels:** Wenn der Auftrag ist, einen
vorhandenen Artikel zu überarbeiten, die alte Version als zusätzliche Quelle
lesen (Datei oder `git show <ref>:<path>`). Stärken und Schwächen der alten
Version identifizieren und im Recherche-Protokoll (Schritt 2) dokumentieren.

**Wenn keine URLs angegeben wurden:** Perform a web search for 3–5
authoritative sources on the topic (official documentation, well-known DDD /
architecture references, high-quality blog posts). Present each candidate with
its URL and a one-sentence description of its content focus. Ask the user to
confirm which sources to fetch before proceeding to Step 2.

### 2. Web Research

Open `research.md` now: source fetch, Recherche-Protokoll format, overlap check.

### 3. Praxisbeispiel wählen

Continue in `research.md`: example rules, jotti entry points, the Step 4 gate.

### 4. Create an outline

Based on the Recherche-Protokoll from Steps 2–3, present the proposed article
structure as a numbered heading list. Include a one-sentence summary per
section. Mark where the jotti-Praxisbeispiel lands and list any planned
visuals (form + which insight each one carries that prose cannot). Ask the
user to confirm or adjust before writing.

> **Pattern-Artikel:** Folgt der Outline dem Pattern-Artikel-Typ, muss sie
> der Pflicht-Struktur aus `style.md` folgen: Einleitung: Das Problem →
> Das Pattern → Praxisbeispiel → Wann lohnt sich das? → Fazit.

**Konzept-Dichte-Check:** Zähle die neuen Fachbegriffe, die in der Outline
eingeführt und erklärt werden sollen. Sind es mehr als 2–3, ist der Artikel
zu breit. Entscheidung: Begriffe in eigene Artikel auslagern oder im
Artikel nur erwähnen ohne Erklärung.

### 5. Write the article

Open `style.md` first; write the full article following it. Save it to
`public/content/articles/<slug>.md`.

**Slug convention:** German, kebab-case, descriptive
(e.g. `was-ist-event-sourcing`, `event-sourcing-am-beispiel-warenkorb-erklaert`).

### 6. Self-review

Before saving the file, read through the finished article paragraph by paragraph
and check each of the following points. Fix any issues found inline.

1. **Satzlänge** — Sätze mit mehr als ~25 Wörtern aufteilen.
2. **Füllwörter** — Streiche: "grundsätzlich", "eigentlich", "sozusagen",
   "im Grunde", "Es ist wichtig zu beachten, dass…", "Man kann sagen, dass…".
3. **Jargon-Dichte** — Maximal 2 uneingeleitete Fachbegriffe pro Absatz.
   Neue Begriffe beim ersten Vorkommen fett setzen und kurz erklären.
4. **Zweiter-Lese-Test** — Jeden Satz, der einen zweiten Leseversuch
   benötigt, umschreiben.
5. **Konzept-Dichte** — Maximal 2–3 neue Fachbegriffe werden im gesamten
   Artikel eingeführt und erklärt. Jeden zusätzlichen Begriff streichen oder
   nur nennen ohne Erklärung.
6. **Zwischenfazit-Check** _(nur Deep Dive)_ — Jede `##`-Sektion endet mit
   einem Übergangssatz zur nächsten Sektion.
7. **Terminologie** — Alle Begriffe müssen konsistent mit der Begriffsliste
   aus Schritt 2 (Recherche-Protokoll, Terminologie-Liste) verwendet
   werden.
8. **Gedankenstrich-Check** — Kein „—“ und kein „–“ im Fließtext. Jeden
   Fund auflösen: Komma, Doppelpunkt, Klammern oder eigener Satz.
9. **Stimmen-Check** — Mindestens ein echter Ich-Anker (eigene Erfahrung).
   Keine LLM-Brücken („Soweit die Theorie…“), keine Fazits, die nur
   wiederholen, keine Staccato-Punchlines.
10. **Werbefreiheits-Check** — Kein Absatz liest sich wie Produktmarketing.
    Kein Schlussabsatz mit Produktverweis, kein Link-CTA am Artikelende
    („Sieh dir den Code an“, „findest du auf…“). Jede jotti-Passage besteht
    den Löschtest aus Schritt 3.
11. **Visual-Check** — Jeder Codeblock hat einen Sprach-Tag; ASCII-Art und
    Terminal-Sessions sind als ` ```text ` getaggt. Jedes Visual besteht den
    Mehrwert-Test und ist in Prosa eingebettet (Satz davor, Bezug danach).

Gib ein kurzes **Self-Review-Protokoll** aus — eine Liste der vorgenommenen
Änderungen (z. B. "Satz in Abschnitt X aufgeteilt", "Füllwort 'eigentlich'
 entfernt"). Speichere die Datei erst nach Ausgabe des Protokolls.

### 7. Post-write checklist

Open `checklist.md` after the self-review: SEO description, `articles.json`, render check.

## Constraints

- **Create the Markdown file; update `articles.json` only in Step 7** after
  the user approved the SEO description. Do not modify templates or PHP code.
- **Verify jotti facts against `~/r/jotti`** before they go into the article —
  never invent structure, behavior, or anecdotes.
- **Substanzschutz.** Der Artikel erklärt sein Konzept vollständig auch ohne
  jotti — die Theorie steht auf eigenen Füßen, jotti illustriert nur. Beim
  Überarbeiten eines bestehenden Artikels dürfen ganze Sektionen nur mit
  expliziter Freigabe des Users entfernt werden; Straffen und Umschreiben ist
  frei, aber Substanz nicht kommentarlos streichen.
- **Follow existing patterns exactly.** When in doubt, match what the existing
  articles do.
- The self-review in Step 6 is the primary quality gate for article content.
  Complete all check points and output the protocol before saving.
