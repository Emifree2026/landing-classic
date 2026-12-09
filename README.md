# emifree-landing-classic

The **classic PHP theme** that runs `emifree.com` — the WordPress theme
behind the Emifree GmbH air-filtration landing page. This repository is
the deployable source of truth for that theme.

- **Theme version:** 1.8.24 (see `wp-content/themes/emifree-landing/style.css`)
- **Production:** https://emifree.com/
- **Layout:** `wp-content/themes/emifree-landing/` — the same path layout
  the theme has always used, so the history here stays graftable with the
  other Emifree repositories.

## What this repository is NOT

The landing page has a **stage 2**: the same design rebuilt as an
Elementor document, so that people without coding skills can change the
copy, the images and the sections directly in Elementor. That work lives
elsewhere:

| repository | holds |
| --- | --- |
| `Emifree2026/themeWP_SEP_26` | the theme's history up to the Elementor product-page migration (`version_oct_2026` and earlier) |
| `Emifree2026/elementor` | the Elementor landing-page pipeline (`pipeline/src/*.mjs` is the source of truth for the documents; the JSON exports are generated) |

This repository is the **classic line**: the theme exactly as it ships
to production, with no half-finished Elementor migration mixed in. When
the Elementor landing page goes live, the classic theme stays here as
the fallback and the reference the Elementor build is derived from.

## Deploying

The theme is deployed as a ZIP through **Appearance → Themes → Add New →
Upload Theme**. The upload artifact must be named exactly
`emifree-landing.zip` — WordPress derives the destination folder from the
ZIP basename, so a suffixed name installs a *second* copy of the theme
next to the active one.

The ZIP is built with the .NET zip API (never `Compress-Archive`, which
writes `\` separators that break extraction on Linux). The verified build
script lives at `C:\Users\vpedr\AppData\Local\Temp\build-emifree-zip.ps1`
and writes both `Downloads\emifree-landing.zip` (upload this) and a
versioned `Downloads\emifree-landing-<version>-<date>.zip` archive.

**Bump `Version:` in `style.css` before every build** — WordPress refuses
an upload whose version is not newer than the installed one.

## After every upload

1. **Purge WP Fastest Cache.** The cached HTML carries the homepage's
   language redirect, the `emifree_lang` cookie and the consent CSS; a
   stale cache also freezes the contact form's nonce, which shows up as a
   403 "Security check failed" on the contact form.
2. **Import `wp-content/themes/emifree-landing/seed/de-air-pressure-loss-cluster.sql`**
   into a fresh production database — it seeds the German blog articles
   that the `blog_post` CPT table needs.

## Working on the theme

The CSS is Tailwind v3, compiled and **committed** (`assets/css/main.css`)
so the theme is install-and-go with no Node toolchain on the server.

```bash
cd wp-content/themes/emifree-landing
npm install
npm run build      # recompiles assets/css/main.css from tailwind.src.css
```

Two gotchas that have cost real time here:

- **New utility classes need a rebuild.** A class that is only in the PHP
  does nothing until `npm run build` regenerates `main.css`.
- **Rules added inside a `@layer` block can be silently dropped by the
  build** — the build reports "Done", the output is byte-identical to the
  previous build and nothing errors. State styles (chip colours, the
  scroll-cue animation) therefore live **unlayered at the end of
  `tailwind.src.css`**, with literal hex values rather than `@apply`.

## Layout

```
emifree-landing-classic/
├── .gitignore
└── wp-content/themes/emifree-landing/    # the theme itself — see its own README.md
```
