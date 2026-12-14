---
name: marp
description: >-
  Creates and updates readable Marp Markdown slide presentations using a
  consistent branded cover, clear structure, and the blue/turquoise visual
  style. Use whenever the user asks for a presentation, slideshow, slides, or
  a Marp deck.
version: 1.0.0
---

# Marp Presentations

## Mission

Create or update a Marp Markdown presentation that follows the user's topic,
audience, reference style, and requested output path.

## When to use

- Use when the user asks to create, edit, format, or structure a presentation,
  slideshow, or slide deck.
- Use this skill for a Marp `.md` presentation unless the user requests another
  format.
- If the user supplies a reference deck, inspect it and match its style and
  structure while writing original content for the requested topic.

## Workflow

1. Inspect the requested file, nearby project instructions, and any supplied
   references before editing. Preserve existing content that is outside scope.
2. Identify the presentation's purpose, audience, topic, and required output.
   Ask a focused question if a missing fact would materially change the deck.
3. Use only facts supplied by the user or verified in project sources. Do not
   invent project requirements, results, personas, dates, or technical details.
   Mark unresolved details as `[À CONFIRMER]` or ask the user.
4. Structure the deck for its purpose. A typical deck has a cover, plan,
   context, key concepts, main argument or product needs, supporting details,
   scope or next steps, and a conclusion when useful. Adapt or omit sections
   that do not fit; do not force a technical-lab structure onto other topics.
5. Create a clear cover slide. In Solicode project presentations, include
   **Mohammed Yassir Mesbahi** and **ES-SARRAJ Fouad** when relevant and not
   overridden by the user. For other contexts, use provided names or omit
   personal details rather than guessing.
6. Use the bundled logos `assets/ofppt-logo.png` and
   `assets/solicode-logo.png` from this skill. Reference them with paths
   relative to the presentation file; do not use absolute file URLs.
7. Keep each slide focused and readable. Split dense content across slides,
   use language suitable for the audience, and declare languages on code
   fences. Use tables only when they remain readable and workspace rules allow.
8. Use the default style below unless the user supplies another visual
   reference. Use `title` on the cover and `dark` sparingly for emphasis.
9. Validate frontmatter, slide separators, and relative asset paths. When
   available, export with the Marp exporter to confirm the deck renders. Remove
   temporary exports unless the user requested them.

## Technical lab presentations

- Read the lab assignment and its project instructions before choosing the
  slide order. Follow any required sections or speaker-note format instead of
  imposing a generic structure.
- For a technical coding lab, include a Quick Start and runnable Hello World
  when the assignment does not exclude them. Add a demonstration when it
  supports the learning objective.
- When a lab rubric requires pitch and speaker notes, put them in HTML
  comments, not visible slide text. For the established Solicode lab
  convention, each has exactly three simple French A1 sentences.
- Verify commands and code against the real environment before presenting
  them as working. Follow a lab's instruction to finish with a solution rather
  than a conclusion when that instruction applies.
- Do not invent the learner's problem, solution, test results, or technical
  versions. Ask for missing core details or mark them for confirmation.

## Default Marp frontmatter

Use this configuration as the starting point; adapt the header and footer to
the presentation:

```yaml
---
marp: true
theme: default
paginate: true
size: 16:9
header: "Solicode — Présentation"
footer: "Projet Technique individuel"
style: |
  @import url('https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;700&family=Space+Grotesk:wght@500;600;700&display=swap');
  :root { --ink: #10243e; --blue: #0866c6; --aqua: #00a9b7; --lime: #c8e93a; --paper: #f6f9fc; --muted: #64748b; }
  section { font-family: 'DM Sans', Arial, sans-serif; color: var(--ink); background: var(--paper); padding: 54px 70px 50px; font-size: 24px; line-height: 1.35; }
  h1, h2, h3 { font-family: 'Space Grotesk', Arial, sans-serif; color: var(--ink); }
  h1 { font-size: 54px; letter-spacing: -1.8px; margin: 0 0 12px; }
  h2 { font-size: 36px; letter-spacing: -1px; margin: 0 0 25px; }
  h3 { font-size: 23px; margin: 0 0 9px; color: var(--blue); }
  h2::after { content: ''; display: block; width: 56px; height: 5px; margin-top: 11px; background: var(--lime); border-radius: 4px; }
  p, li { font-size: 23px; }
  ul { padding-left: 1.15em; }
  li { margin: 9px 0; }
  strong { color: var(--blue); }
  table { width: 100%; border-collapse: separate; border-spacing: 0; overflow: hidden; border-radius: 12px; font-size: 20px; }
  th { background: var(--blue); color: white; padding: 12px 16px; text-align: left; }
  td { padding: 13px 16px; background: white; border-bottom: 2px solid var(--paper); }
  tr:last-child td { border-bottom: 0; }
  code { font-size: 17px; }
  a { color: var(--blue); }
  section::after { color: var(--blue); font-weight: 700; }
  section.title { color: white; background: linear-gradient(125deg, #06264a 0%, #0866c6 62%, #00a9b7 100%); }
  section.title h1, section.title h2, section.title strong { color: white; }
  section.title h2::after { background: var(--lime); }
  section.title::before { content: ''; position: absolute; width: 520px; height: 520px; border: 70px solid rgba(200,233,58,.22); border-radius: 50%; right: -210px; top: -260px; }
  section.dark { color: #eef7ff; background: #10243e; }
  section.dark h1, section.dark h2, section.dark h3, section.dark strong { color: white; }
  section.dark h2::after { background: var(--lime); }
  section.dark td { color: var(--ink); }
  .logos { position: absolute; top: 44px; right: 65px; display: flex; gap: 18px; align-items: center; }
  .logos img { height: 46px; max-width: 130px; object-fit: contain; }
---
```

Add the logo element to the cover only when both logo files exist. Replace the
paths with relative paths from the presentation file to this skill's `assets`
folder:

```html
<div class="logos"><img src="RELATIVE_PATH_TO_OFPPT_LOGO" alt="Logo OFPPT"><img src="RELATIVE_PATH_TO_SOLICODE_LOGO" alt="Logo Solicode"></div>
```

## Completion checklist

- The deck is a valid Marp Markdown file and has a cover slide.
- The content follows the user's requested structure and is grounded in
  available sources.
- The visual style and slide density are consistent and readable.
- Relative image paths resolve, and export validation is reported accurately.
