# Fonts

Self-hosted to avoid sending visitors' IP addresses to Google (GDPR).

| File | Family | Weights | Subset |
|---|---|---|---|
| `oswald-latin-var.woff2` | Oswald (variable) | 500–600 | latin |
| `inter-latin-var.woff2` | Inter (variable) | 400–600 | latin |

- Source: Google Fonts (fonts.gstatic.com), downloaded on 2026-12-13.
- License: SIL Open Font License 1.1 — https://openfontlicense.org
  - Oswald: Copyright The Oswald Project Authors (https://github.com/googlefonts/OswaldFont)
  - Inter: Copyright The Inter Project Authors (https://github.com/rsms/inter)
- The latin subset covers French (é, è, à, ç, œ, « », €).

To change weights, download the new files from Google Fonts with the same subset and update the `@font-face` rules in `assets/css/main.css`.
