# Standalone Films — WordPress Theme

Custom cinematic theme for [Standalone Films](https://standalonefilms.com) — an independent studio producing reels, short films, series, and feature films.

## Stack

- WordPress 6.4+
- PHP 8.0+
- Vanilla CSS + JS (no build step required)
- Google Fonts: Anton, Caveat, Inter

## Local development

This theme is developed against a [Local](https://localwp.com) WordPress site:

```
~/Local Sites/standalonefilms/app/public/wp-content/themes/standalone-films/
```

Activate it in **Appearance → Themes** after the site boots.

### After first activation

1. **Settings → Reading**: set "Your homepage displays" → *A static page*. Create pages titled `Home`, `About`, `Films`, `Services`, `Contact`.
2. Assign each page its matching template (`About`, `Services`, `Films`, `Contact`) via the page editor sidebar.
3. **Appearance → Menus**: create a menu, assign to *Primary* (and *Footer*).
4. **Appearance → Customize → Site Identity**: upload the real logo PNG when ready.
5. **Settings → Permalinks**: re-save (any change) to flush rewrite rules so `/films/` archive resolves.

## Structure

```
standalone-films/
├── style.css                      Theme header
├── functions.php                  Bootstrap
├── header.php / footer.php
├── front-page.php                 Home
├── page.php                       Default page fallback
├── page-about.php                 Template: About
├── page-services.php              Template: Services
├── page-films.php                 Template: Films (CPT listing)
├── page-contact.php               Template: Contact
├── single-film.php                Single film
├── archive-film.php               Films archive
├── taxonomy-film_category.php     Category archive
├── 404.php
├── index.php                      Generic fallback
├── inc/
│   ├── theme-setup.php
│   ├── enqueue.php
│   ├── post-types.php             `film` CPT + `film_category` taxonomy
│   └── template-helpers.php
└── assets/
    ├── css/main.css
    ├── js/main.js
    └── images/
```

## Custom post type: `film`

Categories seeded on activation:
- `reel` — Content & Reels
- `short-film` — Short Films
- `series` — Series
- `feature` — Feature Films

## Brand tokens

| Token | Value |
| --- | --- |
| `--sf-black` | `#0E0E0E` |
| `--sf-red` | `#B7331C` (logo) |
| `--sf-red-bright` | `#D43E22` |
| `--sf-cream` | `#F4EFE6` |
| Display font | Anton |
| Hand-drawn accent | Caveat |
| Body font | Inter |

## Roadmap

- [ ] Replace SVG logo fallback with the real wordmark
- [ ] Wire contact form to a plugin (Fluent Forms or WPForms) on live site
- [ ] Hook up SMTP (e.g. FluentSMTP + transactional provider)
- [ ] Add structured data (JSON-LD `Movie` / `Organization`)
- [ ] Performance audit + image lazy-loading + CDN setup on Stellar
- [ ] Deploy to Namecheap Stellar via SFTP/Git

## License

Proprietary — © Standalone Films.
