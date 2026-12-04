# Style

## Style Guide

These rules are extracted from the existing articles and must be followed
consistently.

### Language & Tone

- **German** throughout. Informal "Du"-Anrede.
- **Simple, clean, natural language.** Write like you would explain something
  to a colleague over coffee — clear and direct, but not sloppy. Avoid overly
  academic or stiff phrasing. Prefer short sentences. If a sentence needs a
  second read to understand, rewrite it.
- No filler phrases ("Es ist wichtig zu beachten, dass…",
  "Grundsätzlich kann man sagen…"). Get to the point.
- Explain concepts in a way that is accessible to developers who are new to
  the topic, without being condescending.
- Use **analogies** to make abstract concepts tangible
  ("Stell dir X wie Y vor: …").
- **Terminologie-Konsistenz** — Lege vor dem Schreiben eine Begriffsliste der
  Kern-Fachbegriffe fest (z. B. "Event Store", "Aggregate", "Command"). Einmal
  gewählte Terme werden durchgängig verwendet. Synonyme sind verboten — außer
  bei der einführenden Erklärung eines Begriffs
  (z. B. "Ein **Event Store**, auch *Ereignisspeicher* genannt, ist …").
- **Konzept-Dichte** — Maximal 2–3 neue Fachbegriffe pro Artikel einführen
  und erklären. Weitere Fachbegriffe nur erwähnen ohne Erklärung — oder
  ganz weglassen.

### Stimme (Nicos Stil)

Die Artikel sprechen mit Nicos persönlicher Stimme, nicht im neutralen
Lehrbuchton. Referenztexte: der Warenkorb-Event-Sourcing-Artikel und der
Workflow-Artikel (`workflow-ki-coding-agents.md`).

- **Ich-Perspektive und eigene Erfahrung als Anker** — „Mir ist das oft genug
  passiert…“, „Für jotti, mein Kassensystem für Vereine, …“. Fakten über Nico
  kommen ausschließlich aus `public/content/cv.json` und
  `public/content/projects.json`. Anekdoten nie erfinden — im Zweifel
  Platzhalter setzen und den User fragen.
- **Ehrliche Hedges und Skepsis gegen Overengineering** — „zumindest in der
  Theorie“, „Seien wir ehrlich“, „CRUD reicht oft“-Disclaimer. Ein Artikel,
  der nur Vorteile aufzählt, ist keiner.
- **Keine LLM-Brücken** — keine rhetorischen Überleitungen wie „Soweit die
  Theorie…“, keine Fazits, die den Artikel nur wiederholen, keine
  Staccato-Punchlines.
- **Keine Gedankenstriche im Fließtext** — weder „—“ noch „–“. Einschübe
  auflösen in Komma, Doppelpunkt, Klammern oder einen eigenen Satz.
  (Diese SKILL.md nutzt Gedankenstriche in Anweisungen; im Artikeltext
  sind sie tabu.)

### Title & Opening

- First line: `# Title` — must match the `title` field in articles.json.
- Opening: 1–2 paragraphs that explain the concept in plain, accessible
  language. No preamble ("In diesem Artikel…") — get to the point.
- If the article has a limited scope, state it early as a blockquote:
  `> Diese Erklärung wendet sich an …`

### Structure

- `##` for main sections, `###` for subsections.
- Keep a logical flow: concept → explanation → example → (optional)
  advantages/disadvantages.
- **Fließtext bevorzugt** — Schreibe primär in Prosa. Aufzählungen, Tabellen
  und Code-Blöcke nur einsetzen, wenn sie echten Mehrwert bieten, der sich
  in Fließtext nicht ausdrücken lässt. Struktur um der Struktur willen
  vermeiden.

### Hands-on & Praxisbezug

- Ein konkretes Beispiel macht Konzepte greifbar (siehe Workflow Schritt 3).
  jotti ist eine mögliche Quelle dafür. Generische Beispiele (CRM, Warenkorb,
  Bank) sind gleichwertig; alle jotti-Aussagen sind durch reale Dateien im
  Repo belegt.
- **Anti-Pitch:** Kein Artikel endet mit einem Produkt-Absatz. Keine CTAs
  („Sieh dir den Code an“, „findest du auf…“). Kein source-available/
  KassenSichV-Boilerplate am Artikelende, außer das Thema selbst verlangt es
  (Erfahrungs-Artikel mit jotti als Gegenstand). Falls jotti erwähnt wird,
  bleibt es inline als Konzept-Illustration; die Wording-Regeln aus Schritt 3
  gelten dann konditional.
- Self-links use **nicograef.com** (never nicograef.de).

### Visuals: ASCII-Art, Terminal-Sessions & Fake-Screenshots

Gemäßigt eingesetzte Text-Visuals machen Artikel greifbarer. Es gibt keine
feste Obergrenze, aber jedes Visual muss den **Mehrwert-Test** bestehen.

Der Test: Es zeigt Struktur, Ablauf oder Look-and-feel, die Prosa nicht
transportieren kann. Im Zweifel weglassen; „Fließtext bevorzugt“ gilt weiter.

Ein gutes Visual besteht aus drei Teilen:

1. ein Satz davor, der sagt, was gleich zu sehen ist;
2. der Block selbst;
3. danach ein Bezug auf ein Detail aus dem Block.

**Formen:**

- **Verzeichnisbaum** — z. B. die DDD-Struktur des jotti-Backends. Nur reale,
  vorher verifizierte Struktur zeichnen; Unwichtiges weglassen statt erfinden.
- **Simulierte Terminal-/CLI-Session** — z. B. eine Claude-Code-Session mit
  Prompt-Zeilen (`$`, `>`) und gekürzter Ausgabe. Darf kondensiert sein, muss
  aber plausibel bleiben und echtem Tool-Verhalten entsprechen; Kürzungen
  mit `…` markieren.
- **Fake-Screenshot als Textbox** — ein UI-Zustand als gerahmte ASCII-Box
  (z. B. das Kassen-Display einer Bestellung).

**Technik:**

- Jeder Fence bekommt einen Sprach-Tag. ASCII-Art, Bäume, Sessions und
  Textboxen: ` ```text ` (das vendored highlight.js registriert `plaintext`
  mit Alias `text` und deaktivierter Auto-Erkennung). Reine Befehlsfolgen:
  ` ```bash `. Echter Code: die jeweilige Sprache. **Nie ohne Tag** —
  `hljs.highlightAll()` würde den Block per Auto-Detect einfärben und
  ASCII-Art zerschießen.
- Zeilen unter ~60 Zeichen halten, damit der Block auf dem Smartphone ohne
  horizontales Scrollen lesbar bleibt.
- Jeder Codeblock (auch ASCII-Art) triggert das `$hasCode`-Gate und lädt
  highlight.js — das ist in Ordnung, solange der Tag stimmt.

**Form-Beispiel** (Struktur vor Verwendung im Artikel gegen das echte Repo
prüfen):

```text
backend/
├── api/          HTTP-Schicht: Handler und DTOs
├── domain/       Fachlogik, ein Paket pro Bounded Context
│   ├── kasse/
│   ├── produkt/
│   └── tse/
└── repository/   Persistenz (sqlc, PostgreSQL)
```

Eine simulierte CLI-Session nutzt dieselbe Form: Eingaben mit `$` oder `>`,
Werkzeug-Ausgaben eingerückt, Gekürztes mit `…`.

### Formatting Conventions

| Element | Convention |
|---------|-----------|
| Technical terms | **Bold** on first use, with German explanation if English |
| Abbreviations | `<abbr title="Full Name">ABBR</abbr>` |
| Code examples | Fenced code blocks, always with language tag (```go, ```sql, ```text, …) — see Visuals section |
| Tables | Markdown tables for comparisons, data examples, API endpoints |
| Blockquotes | For disclaimers, scope notes, tips (`> **Disclaimer:** …`) |
| Pros/Cons lists | Bulleted list with **bold keyword**: explanation |
| Inline code | Backtick-wrapped for identifiers, file names, commands |
| Gedankenstriche | Keine „—“/„–“ im Fließtext: auflösen in Komma, Doppelpunkt, Klammern oder eigenen Satz |
| Anführungszeichen | Deutsche Anführungszeichen („…“) im Fließtext |

### Content Patterns

- **"Was ist X?" articles** (overview): Define the concept, give a short
  example, list advantages and disadvantages. Keep it concise.
- **"X am Beispiel Y erklärt" articles** (deep dive): Start with the
  traditional approach (e.g. CRUD) and show its limitations. Then introduce the
  new approach with a worked example. Include code, tables, and step-by-step
  walkthroughs.
- **Disclaimer pattern**: If the topic could be over-applied, add an early
  disclaimer. Example: `> **Disclaimer:** X hat, wie alles, seine Vor- und
  Nachteile …`
- **Problem-first Hook** — Jeder Artikel beginnt mit einem konkreten Problem
  oder Pain Point, nicht mit einer Definition. Beispiel: Statt "Event Sourcing
  ist ein Muster, bei dem …" → "Du hast einen Bug in der Produktion. Du weißt,
  dass etwas schiefgelaufen ist, aber du kannst nicht mehr nachvollziehen,
  wann und warum."
- **Zwischenfazit** _(nur Deep Dive)_ — Jede `##`-Sektion endet mit einem
  Übergangssatz. Er fasst das Gelernte kurz zusammen und leitet zur nächsten
  Sektion über. Beispiel: "Damit hast du gesehen, wie Events gespeichert
  werden. Als Nächstes schauen wir uns an, wie man den aktuellen Zustand
  daraus rekonstruiert."
- **Pattern-Artikel** _(dritter Artikel-Typ)_ — Neben "Was ist X?" und Deep
  Dive gibt es Pattern-Artikel, die ein konkretes Entwurfsmuster beschreiben.
  Pflicht-Struktur:
  1. **Einleitung: Das Problem** — Welches konkrete Problem löst das Pattern?
  2. **Das Pattern** — Wie funktioniert die Lösung?
  3. **Praxisbeispiel** — das Beispiel mit dem klarsten Erklärwert (Workflow
     Schritt 3), jotti oder generisch: Code, Verzeichnisbaum, Tabelle oder
     Schritt-für-Schritt-Walkthrough.
  4. **Wann lohnt sich das?** — Enthält: Kriterien (wann passt das Pattern),
     Gegenindikatoren (wann lieber nicht).
  5. **Fazit** — Kurze Zusammenfassung.

### What NOT to include

- No YAML frontmatter in the Markdown file (metadata lives in articles.json).
- No table of contents (the website does not render one).
- No author byline in the article body (handled by the template).
- No date in the article body (handled by articles.json).
- No glossary.
- No raster images or image placeholders — ASCII-Diagramme in getaggten
  Codeblöcken sind erlaubt (see Visuals section).
- Sparsame interne Links zwischen Artikeln sind erlaubt, wo sie Lesern
  konkret weiterhelfen (z. B. auf einen vertiefenden Artikel zum selben
  Konzept). Kein Link um des Links willen.
