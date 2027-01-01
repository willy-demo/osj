# Batch 58 — article excerpt sanitisation

- Applied the homepage excerpt correction to the shared article presentation helper used by article metadata/description output.
- Article excerpts now remove `script`, `style`, `noscript`, and `template` blocks before stripping markup and decoding HTML entities.
- Added regression coverage for hidden content and entity decoding.
- Batch 57 complete-source CI and installer build passed before this change.
- Batch 58 verification is pending GitHub Actions.
- No live Joomla 6.1.2 installation or browser verification is claimed.
