# Research and Praxisbeispiel

Steps 2 and 3 of the write-article workflow.

### 2. Web Research

Fetch all confirmed source URLs with your web-fetch tool. Read and
synthesize the content into a **Recherche-Protokoll**.

**Recherche-Protokoll format:**

1. **Kernerkenntnisse** — 5–8 key findings from the sources: core definitions,
   mental models, notable real-world examples, common nuances or
   misconceptions. Cite the source URL inline for each finding.
2. **Terminologie-Liste** — die 2–3 zentralen Fachbegriffe, die im Artikel
   eingeführt und erklärt werden (see Style Guide, Terminologie-Konsistenz).
   One term per line: `**Begriff** — kurze deutsche Erklärung`.
3. **Artikeltyp-Empfehlung** — recommend one of the three article types
   ("Was ist X?", Deep Dive, Pattern-Artikel) with 1–2 sentences of reasoning.
4. **Titelvorschläge** — propose 2–3 German `# Title` options following the
   pattern `[Konzept] — [Nutzen für Leser]`. Mark one as recommended.
5. **Praxisbeispiel** — filled in Step 3 (see below).

**Session-Notizen / Entwurf:** If the user also provided prior session notes
or a draft, integrate them into the Recherche-Protokoll.

Treat them as an additional source and note any differences or gaps compared
to the fetched URLs.

**Bestehende Artikel prüfen:** Vor dem Weitergehen die vorhandenen Artikel
in `public/content/articles/` scannen. Wenn ein Teilthema bereits einen eigenen
Artikel hat, im neuen Artikel nicht erneut erklären — nur erwähnen.

Do not present the Recherche-Protokoll yet — Step 3 adds the Praxisbeispiel
section first.

### 3. Praxisbeispiel wählen

Ein konkretes Beispiel macht das Konzept greifbar. Wähle das Beispiel, das
das Konzept am klarsten illustriert.

Generische Beispiele (CRM, Warenkorb, Bankkonto) sind dafür gleichwertig zu
jotti — kein Beispiel ist bevorzugt, allein der Erklärwert entscheidet.

**jotti als Option:** Nicos eigenes Produkt **jotti** (`~/r/jotti`) darf als
Beispiel dienen. Bedingung: Es illustriert ein Konzept konkret (nicht als
Selbstzweck). Regeln, falls du jotti verwendest:

- **Maximal eine jotti-Passage pro Artikel.** Nicht das ganze Repo
  durchdeklinieren — ein Beispiel, das trägt.
- **Löschtest.** Die jotti-Passage muss entfernbar sein, ohne dass eine
  Verständnislücke entsteht. Besteht sie den Test nicht, illustriert sie
  nicht, sondern trägt die Erklärung — dann fehlt die Erklärung selbst.
- **Keine externen jotti-Links in Konzept-Artikeln** (jotti.rocks, GitHub).
  Die Nennung „jotti, mein Kassensystem für Vereine“ bleibt unverlinkt. Nur
  in Erfahrungs-Artikeln, deren Gegenstand jotti selbst ist, darf die
  Erstnennung verlinken.

Gute Einstiegspunkte im jotti-Repo:

| Thema | Wo suchen |
|-------|-----------|
| DDD, Bounded Contexts, Schichtenarchitektur | `backend/domain/` (ein Go-Paket pro Kontext: kasse, produkt, tse, betreiber, …), `docs/handbuch.md` |
| Event Sourcing, Kassenjournal, TSE | `docs/handbuch.md`, `AGENTS.md` (Regeln, z. B. append-only Kassenjournal), `backend/domain/kasse/` |
| Ubiquitous Language, Namenskonventionen | `docs/language.md` |
| AI-Workflows, Planung, PRDs, Skills | `docs/plans/`, `docs/prds/`, `.github/` |
| Produkt- und Compliance-Kontext | `AGENTS.md`, `docs/compliance.md`, `docs/anforderungen.md` |

Regeln für jede jotti-Aussage:

- **Verifizieren statt vermuten.** Jede Aussage über jotti muss durch eine
  reale Datei oder ein reales Verzeichnis belegt sein. Verzeichnisbäume vor
  dem Zeichnen mit `ls`/`tree` gegen das Repo prüfen.
- **Wording (nur falls jotti erwähnt wird):** jotti ist **source-available**
  (nie „Open Source“), „ausgelegt auf die <abbr>KassenSichV</abbr>“ (nie
  „konform“). Diese Regeln sind konditional — sie sind kein Anlass, jotti zu
  erwähnen.
- **Kein Bezug erzwingen.** Fehlt ein echter jotti-Bezug oder ist ein
  generisches Beispiel klarer, diesen Schritt überspringen. Ein Begründungssatz
  im Protokoll nennt den Grund.

Fill in Recherche-Protokoll item 5 with 1–2 candidates (jotti oder generisch).
Each candidate names:

- (a) was das Beispiel zeigt;
- (b) Belege (bei jotti: Datei-/Verzeichnispfade);
- (c) vorgeschlagene Darstellungsform (Prosa, Verzeichnisbaum, simulierte
  CLI-Session, Tabelle — see Style Guide, Visuals).

Then present the complete Recherche-Protokoll and ask:

*"Sollen wir mit diesen Erkenntnissen, [empfohlenem Titel] und
[Praxisbeispiel] fortfahren? Oder möchtest du Titel, Artikeltyp,
Terminologie oder Beispiel anpassen?"*

Do not proceed to Step 4 until the user confirms.
