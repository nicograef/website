# Ubiquitous Language

## Website content

| Term | Definition | Aliases to avoid |
| --- | --- | --- |
| **Article** | A Markdown blog post authored in German, covering a software architecture topic | Blog post, post, entry |
| **Project** | A portfolio item displayed on the homepage, defined in `public/content/projects.json` | Work, case study |
| **Article entry** | An **Article**'s record in `public/content/articles.json` (slug, title, description, date); it publishes the **Article** | Frontmatter, metadata, header |
| **Layout** | The shared PHP page template in `public/templates/layout.php` that wraps every page's HTML shell | Page template, wrapper, shell |
| **Vendor** | A third-party library manually copied into the `public/vendor/` directory — no package manager involved | Dependency, package, library |

## Handbook sync workflow

| Term | Definition | Aliases to avoid |
| --- | --- | --- |
| **Handbook** | The personal reference knowledge base that defines canonical patterns for projects | Guide, docs, wiki |
| **Target project** | The project being audited against the **Handbook** | Repo, codebase, project |
| **Handbook sync** | The process of comparing a **Target project** against the **Handbook** to identify and apply improvements | Audit, review, alignment check |
| **Finding** | A single discrepancy identified during a **Handbook sync**, classified as Missing, Outdated, Divergent, or Aligned | Issue, recommendation, gap |
| **Handbook area** | A specific guide or template in the **Handbook** that applies to the **Target project**'s stack | Section, reference, handbook file |

## Deployment

| Term | Definition | Aliases to avoid |
| --- | --- | --- |
| **Deploy** | The act of syncing project files to the production server via `rsync` over SSH, triggered by a site change pushed to `main` or by hand | Push, publish, release, upload |
| **SSH key** | The asymmetric key pair that authenticates the CI runner with the production server during a **Deploy** | Password, FTP credentials |

## Relationships

- An **Article** is published only while an **Article entry** names its slug; the first matching entry wins
- A **Project** is independent of **Articles** — they share only the **Layout**
- A **Finding** belongs to exactly one **Handbook area**
- A **Handbook sync** produces one or more **Findings**
- A **Deploy** runs in CI; it is not part of a **Handbook sync**

## Example dialogue

> **Dev:** "I added a new **Article** about CQRS. Does it need anything beyond the Markdown file?"

> **Domain expert:** "Yes, an **Article entry** with slug, title, description and date. The **Layout** handles everything else."

> **Dev:** "The **Handbook sync** reported the CI workflow as an Outdated **Finding**. What does that mean?"

> **Domain expert:** "The **Target project** has the right pattern but lags the **Handbook**. Example: `checkout@v4` where the **Handbook area** names `@v5`."

> **Dev:** "And a Divergent **Finding**?"

> **Domain expert:** "The **Target project** deliberately differs, like having no Composer because the project rules forbid it. We flag it but never auto-fix it."

## Flagged ambiguities

- **"template"** — used in two unrelated senses: (1) `public/templates/layout.php`, the PHP page **Layout**; (2) `handbook/templates/`, the **Handbook**'s reference files. These are entirely different concepts. Use **Layout** for (1) and **Handbook template** or **handbook area** for (2).
- **"vendor"** — in standard PHP/Composer projects, `vendor/` means Composer-managed packages. Here it means manually copied libraries with no package manager involved. The distinction is material: nothing in `public/vendor/` should ever be auto-updated or gitignored.
