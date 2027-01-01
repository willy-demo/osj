# Batch 57 — homepage excerpt sanitisation

- Corrected homepage article excerpt extraction in `src/HomepageContent.php`.
- The previous `strip_tags()`-only path removed markup but retained the text inside `script`, `style`, and `noscript` elements. That hidden content could be surfaced as visible homepage card copy.
- Excerpts now remove `script`, `style`, `noscript`, and `template` blocks before stripping remaining markup, decode HTML entities, then normalise whitespace and apply the existing UTF-8-safe length limit.
- Added a regression test covering HTML entity decoding and removal of hidden element contents.
- Verification status: pending GitHub Actions complete-source validation and package build.
- Runtime boundary: no live Joomla database, Joomla 6.1.2 installation, or browser visual test is claimed.
