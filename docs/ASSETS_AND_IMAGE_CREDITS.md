# Assets and image credits

All visual and runtime assets are served from `public/assets/` on the same
origin. The application makes no runtime request to a CDN, font service or
image host. This document records the origin, licence and local file for every
third-party asset in the repository.

## Photography

The four photographs are resized local copies of photos published on
[Pexels](https://www.pexels.com/). The [Pexels licence](https://www.pexels.com/license/)
allows free use, including commercial use, and does not require attribution.
Credit is still recorded here as good practice and to keep the provenance
auditable.

| Local file | Dimensions | Pexels photo | Photographer | Source page | Direct image URL |
| --- | --- | --- | --- | --- | --- |
| `public/assets/img/hero.jpg` | 1200 × 801 | 1438081 | Marta Klement | https://www.pexels.com/photo/1438081/ | https://images.pexels.com/photos/1438081/pexels-photo-1438081.jpeg?cs=srgb&dl=pexels-marta-klement-636760-1438081.jpg&fm=jpg |
| `public/assets/img/coding.jpg` | 800 × 534 | 1181675 | Christina Morillo | https://www.pexels.com/photo/1181675/ | https://images.pexels.com/photos/1181675/pexels-photo-1181675.jpeg?cs=srgb&dl=pexels-divinetechygirl-1181675.jpg&fm=jpg |
| `public/assets/img/books.jpg` | 800 × 532 | 159711 | Pixabay | https://www.pexels.com/photo/159711/ | https://images.pexels.com/photos/159711/books-bookstore-book-reading-159711.jpeg?cs=srgb&dl=pexels-pixabay-159711.jpg&fm=jpg |
| `public/assets/img/library.jpg` | 800 × 533 | 267885 | Pixabay | https://www.pexels.com/photo/267885/ | https://images.pexels.com/photos/267885/pexels-photo-267885.jpeg?cs=srgb&dl=pexels-pixabay-267885.jpg&fm=jpg |

The local files were downloaded on 2026-11-26 and resized for page weight. The
originals were verified against the source pages and direct URLs above on the
same date. `hero.jpg` is the home-page hero; `coding.jpg`, `books.jpg` and
`library.jpg` are selectable article covers. The cover allowlist in
`config/media.php` defines the curated local cover choices.

Use the Pexels direct URL only to re-download an original. Do not replace the
local files with hotlinks: the application must continue to work without an
external connection, and the Content Security Policy allows images from the
same origin only.

## Fonts

Both font families are self-hosted and subset for the characters used by the
Arabic and English interfaces.

| Family | Weights | Local files | Licence | Upstream |
| --- | --- | --- | --- | --- |
| Amiri | 400, 700 | `public/assets/fonts/amiri-400-arabic.woff2`, `amiri-400-latin.woff2`, `amiri-700-arabic.woff2`, `amiri-700-latin.woff2` | SIL Open Font License 1.1 | https://github.com/aliftype/amiri and https://fonts.google.com/specimen/Amiri |
| Source Serif 4 | 400 | `public/assets/fonts/source-serif-4-latin.woff2` | SIL Open Font License 1.1 | https://github.com/adobe-fonts/source-serif and https://fonts.google.com/specimen/Source+Serif+4 |

The complete licence texts are vendored beside the font files:

- `public/assets/fonts/OFL-Amiri.txt`
- `public/assets/fonts/OFL-SourceSerif4.txt`

The SIL OFL permits embedding, redistribution and commercial use, provided the
licence accompanies the font files and the reserved font names are respected.
The vendored files retain their original copyright notices.

## Bootstrap

| Component | Version | Local files | Licence |
| --- | --- | --- | --- |
| Bootstrap CSS (LTR) | 5.3.9 | `public/assets/vendor/bootstrap/5.3.9/css/bootstrap.min.css` | MIT |
| Bootstrap CSS (RTL) | 5.3.9 | `public/assets/vendor/bootstrap/5.3.9/css/bootstrap.rtl.min.css` | MIT |
| Bootstrap bundle JS | 5.3.9 | `public/assets/vendor/bootstrap/5.3.9/js/bootstrap.bundle.min.js` | MIT |

The MIT licence text is at
`public/assets/vendor/bootstrap/5.3.9/LICENSE`. Upstream project:
https://getbootstrap.com/. Bootstrap is used for the responsive grid,
navigation toggle, form base styles and accessible component behaviour; the
project's own design system lives in `public/assets/css/app.css`.

## Article cover images

In addition to the curated local images above, an administrator can use an
HTTPS image URL or upload a JPEG, PNG or WebP cover. Uploaded files are stored
under `public/uploads/covers/` with a generated filename; they are content
uploads, not assets distributed with the source repository.

Before using an uploaded or remote image, confirm that its licence permits the
intended use and record any required attribution with the article. Avoid
publishing identifiable people or private information without appropriate
permission. Remote image hosts may receive requests from readers who view the
article.

## Project-owned assets

- `public/assets/css/app.css` — the project stylesheet, including the
  `#F3F1E9`, `#193A43` and `#DDA64F` palette, logical properties and RTL rules.
- `public/assets/js/app.js` — small progressive-enhancement helpers written
  for this project; no third-party JavaScript beyond the Bootstrap bundle.
- All other images, icons and text are produced for this project or are
  ordinary HTML/CSS shapes.

## Adding an asset

1. Confirm the licence permits redistribution and commercial use.
2. Add the licence text beside the asset or in this document.
3. Store the file under `public/assets/` with a descriptive lowercase name.
4. Record the source URL, author, licence and local dimensions in this table.
5. If the asset is an article cover, add it to the allowlist in
   `config/media.php` and add bilingual labels and alt text in
   `app/Shared/Localization/locales/ar.php` and `en.php`.
6. Re-run the syntax check and the view smoke test before committing.

Do not add remote hotlinks, tracking pixels, web fonts from a CDN, or files
whose licence is unknown.
