# JIS UIN Palopo [WordPress Theme]

An Apple-inspired, performance- and SEO-first WordPress theme for an
Academic Journal Discovery Platform, built for the Journal of Islamic
Studies (JIS) portal at Universitas Islam Negeri Palopo.

---

## 1. What's included

```
jis-uinpalopo/
├── style.css                 (required WP theme header)
├── functions.php
├── index.php                 (standard posts / announcements archive)
├── front-page.php            (homepage)
├── header.php / footer.php
├── single.php                (standard post)
├── single-jis_journal.php    (Journal Detail Page)
├── single-jis_publication.php(Article Detail Page)
├── archive-jis_journal.php   (Journal Archive)
├── archive-jis_publication.php (Latest Publications / Most Read)
├── taxonomy-jis_category.php (Research Category Archive)
├── page.php, search.php, 404.php
├── screenshot.png
├── assets/css/style.css      (all presentational CSS)
├── assets/css/editor-style.css
├── assets/js/main.js         (vanilla JS — menu, search, reveal-on-scroll)
├── assets/images/            (theme-level assets only — see its README)
└── inc/
    ├── cpt-journal.php        (Journal post type + Research Category taxonomy)
    ├── cpt-publication.php    (Publication/Article post type)
    ├── meta-boxes.php         (custom fields: ISSN, publisher, DOI, etc.)
    ├── admin-columns.php      (admin list table columns & sorting)
    ├── customizer.php         (hero text, contact info, social links)
    ├── seo-schema.php         (JSON-LD: Organization/WebSite/Periodical/ScholarlyArticle)
    ├── seo-technical.php      (noindex search, sitemap hooks)
    ├── breadcrumbs.php
    ├── helpers.php            (shared template functions)
    ├── sample-data.php        (one-click starter-content importer)
    └── security.php
```

## 2. Installation

1. Zip the `jis-uinpalopo` folder (or use the ZIP you were given) and go to
   **Appearance → Themes → Add New → Upload Theme** in WordPress admin.
2. Activate the theme.
3. Go to **Settings → Permalinks** and click **Save Changes** once (this
   registers the `/journals/`, `/publications/` and `/research/` URL
   structures — required, otherwise journal pages will 404).
4. Install and activate **Yoast SEO** (recommended, not required — the
   theme works standalone and adds its own JSON-LD/meta if Yoast is
   absent, and avoids duplicating anything Yoast already outputs).

## 3. First-time content setup

### Option A — import verified starter content (recommended)
Go to **Journals → Import Starter Content** and click the button. This
creates 14 journal entries using **real titles, real cover images, and
real ISSNs** pulled from the institution's own existing journal
repository (Rumah Jurnal UIN Palopo) — nothing is invented. Any field
that could not be verified (e.g. Sinta accreditation) is left blank on
purpose rather than guessed. You can edit, reorder, or delete any of
these afterwards like any normal post.

Cover images are copied into *this* site's Media Library (not hotlinked)
so performance and uptime don't depend on another server. For
production, re-upload the institution's official high-resolution covers
under each journal's Featured Image if you have them.

### Option B — add journals manually
**Journals → Add New**:
1. Title = journal name, Excerpt = one-line description.
2. Featured Image = journal cover (upload the real cover; if you don't
   have one yet, leave it blank — the card shows a clean text
   placeholder instead of a broken image or a generic stock graphic).
3. Fill in the **Journal Details** box: ISSN/E-ISSN, publisher,
   frequency, language, focus & scope, indexing, and the URLs for
   editorial team / author guidelines / publication ethics / visit
   journal / current issue / submit article. Leave anything you can't
   verify blank.
4. Assign one or more **Research Categories** in the sidebar.
5. Set **Featured journal** and **Display order** in the side box if you
   want it pinned to the top of the homepage collection.

**Publications → Add New** the same way: fill author(s), year, volume,
issue, DOI, and the link to the original article; use the Excerpt box as
the abstract.

## 4. Customizer (Appearance → Customize)

- **Hero Section** — headline, subtitle, both button labels/links, and an
  optional hero illustration (if you don't upload one, a lightweight
  inline SVG motif is used instead — zero extra image weight).
- **Institution & Contact** — name, footer tagline, address, phone,
  email, and social links, shown in the footer.
- **Menus** — go to **Appearance → Menus** to set a **Primary Menu** and
  optional **Footer Quick Links** menu. Until you do, the theme shows a
  sensible auto-generated fallback menu.
- **Site Identity** → upload your logo there (shown in header and footer).

## 5. Design tokens

Colors, radii and spacing are CSS custom properties at the top of
`assets/css/style.css` (`:root { --jis-primary: #087A5B; … }`) — change
them there if brand colors ever need to shift; every component reads
from the same tokens.

## 6. Performance notes

- No external font request by default (system font stack); no jQuery;
  `assets/js/main.js` is a single small vanilla-JS file loaded with
  `defer`.
- The hero image (if set) is **preloaded** and marked `fetchpriority="high"`
  — it is the LCP element and is deliberately never lazy-loaded. Every
  other image (`journal covers below the fold`, `article thumbnails`) uses
  `loading="lazy"`.
- Journal covers use `object-fit: contain` inside a fixed-ratio box, so a
  portrait or landscape cover never gets cropped or has its title cut off.
- Run a real Lighthouse/PageSpeed Insights test against your live URL
  after adding real content and images — target numbers in the project
  brief (90–100 performance, 95+ accessibility) depend partly on your
  hosting, image sizes, and any additional plugins you install, not the
  theme code alone.

## 7. SEO notes

- Works standalone, and defers to Yoast SEO for Organization/WebSite/
  meta title & description/XML sitemap if Yoast is active — the theme's
  own `inc/seo-schema.php` only ever adds what Yoast does *not* already
  generate (Periodical for journals, ScholarlyArticle for publications),
  so nothing is duplicated.
- Internal `?s=` search results are set to `noindex, follow`.
- Research Category archives have unique, crawlable URLs
  (`/research/<category>/`) with their own H1 and intro text.

## 8. Accessibility & security

- Skip-to-content link, visible focus states, `aria-expanded`/
  `aria-controls` on the mobile menu and search toggle, Escape-to-close
  on both, and `aria-current="page"` on the active breadcrumb.
- All meta-box output is escaped (`esc_html`/`esc_url`/`esc_attr`) and all
  saves are nonce-protected and capability-checked
  (`current_user_can( 'edit_post', … )`).
- No hardcoded credentials or remote code execution anywhere in the theme.

## 9. Known limitations / what you still need to do

- `screenshot.png` is a simple placeholder generated for this project —
  swap it for a real homepage screenshot once the live site has content,
  for a nicer Appearance → Themes thumbnail (purely cosmetic, admin-only).
- Accreditation (e.g. Sinta rank) is only populated where the reference
  repository explicitly stated it; verify and fill in the rest yourself
  under **Journal Details**, since this is the kind of fact the brief
  asks never to be guessed.
- Translation `.pot` file is not included; the theme is translation-ready
  (`load_theme_textdomain`, text domain `jis-uinpalopo`) if you want to
  generate one with WP-CLI (`wp i18n make-pot . languages/jis-uinpalopo.pot`).
