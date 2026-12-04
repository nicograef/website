# Post-write checklist

Step 7 of the write-article workflow.

#### SEO Description

Propose the `description` value for `articles.json`. Rules:

- **Max. 155 characters** — show the character count next to the proposal.
- Answer the article's core question in one complete sentence.
- Make the reader want to click (concrete benefit, not a vague summary).

| | Beispiel |
|---|---|
| ❌ Schlecht | `"Ein Artikel über Event Sourcing und wie es funktioniert."` (57 Zeichen) |
| ✅ Gut | `"Wie du mit Event Sourcing jeden Zustandswechsel nachvollziehbar speicherst und warum das dein Debugging revolutioniert."` (119 Zeichen) |

Present the proposal as: `"<description>"` **(N Zeichen)**. Adjust until it
fits within 155 characters and the user approves it.

#### articles.json entry

After the user approves the description, insert the entry yourself at the
**top** of the array in `public/content/articles.json` (newest first):

```json
{
    "slug": "<slug>",
    "title": "<exact H1 title from the article>",
    "description": "<approved SEO description, max 155 characters>",
    "date": "<YYYY-MM-DD>"
}
```

The schema has exactly these four fields — no `author`, no `tags`. Match the
existing 4-space indentation.

#### Checklist

After completing the above, remind the user:

- [ ] Verify the article renders correctly with the dev server
      (`php -S 0.0.0.0:8080 -t public router.php`) — especially any
      ASCII-Art blocks (no syntax coloring, no horizontal scrolling on
      mobile width).
