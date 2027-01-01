Our Space Cassiopeia Child — Persistent Development Checkpoint

This ZIP is a source-development checkpoint, not the final Joomla installation/release package.

Authoritative source tree (batch22 working tree):
  /mnt/data/ourspace_batch22_work/

Continuity rule:
- Preserve and retrieve the actual source files, tests, docs, logs and checksums across conversation windows.
- Do not treat a previous progress message as proof that a file exists.
- At the end of each meaningful batch, save source changes, run the relevant tests, update WORK_LOG.md and DEVELOPMENT_STATUS.md, and refresh SOURCE_INVENTORY.sha256. Create a complete source/install ZIP only at a deliberate handoff or release checkpoint, not after every batch.
- When a later uploaded ZIP arrives, merge it with the accumulated persistent source tree; do not discard work created between uploads.

Contents include:
- Cassiopeia child template entry/component/error/offline shells and template manifest.
- 23 agreed module positions and custom module chrome.
- Joomla Web Asset Manager registry plus CSS/JS media.
- English and Simplified Chinese language files.
- Homepage content data provider, multilingual category-association predicate, article-card layout and responsive styles.
- Local PHP/JavaScript/Python tests and validation script.
- Documentation, work log, status report and SHA-256 source inventory.

Run local checks from the extracted source root:
  python3 tests/validate.py
  php tests/test_homepage_content.php

Verification boundary:
Local tests use CLI and fake Joomla adapters where indicated. They do not establish Joomla 6.1.2 installation/runtime compatibility, real database schema behavior, actual Web Asset Manager URL delivery, frontend appearance or browser accessibility. Those remain explicitly unverified until tested against a live Joomla installation.

Latest update (2026-12-27): native Joomla mod_languages integration contract documented. Assign the Language Switcher module to the existing `menu` position alongside the primary menu; Joomla's native module remains responsible for association resolution and URL generation. Static contract test: 8 assertions. Live Joomla 6.1.2 association routing remains unverified.

Latest update (2026-12-27): article detail integration added. The source tree now includes an article presentation helper, a com_content article layout override, conditional article CSS/JS Web Asset Manager registrations, bilingual labels, source-attribution custom-field conventions, SEO metadata/JSON-LD, reading time, TOC anchors, share/copy/print controls, and local tests. Run `python3 tests/validate.py` from the source root. Joomla 6.1.2 runtime and browser behavior remain unverified.

Latest update (2026-12-27): added related articles and previous/next article navigation via src/ArticleNavigation.php. Same-category selection is constrained by publication state/window, language and access levels. Local contract tests pass; live Joomla database and route behavior remain unverified.

Latest recovery/audit note (2026-12-28): see AUDIT_REPORT_2026-12-28.md. The active tree was reconstructed from the persistent batch10 baseline plus explicitly documented corrections; unknown unpersisted changes are not claimed as recovered.

Latest verified continuation: 2026-12-29 batch13, based on exact batch12 archive recovery. See DEVELOPMENT_STATUS.md and WORK_LOG.md.

Latest verified continuation: 2026-12-29 batch21. Joomla article routing preserves valid multi-subtag language tags. See DEVELOPMENT_STATUS.md, HANDOFF_CURRENT.md and WORK_LOG.md.

Latest update (2026-12-29): batch22 separates translated homepage category resolution from article results. See DEVELOPMENT_STATUS.md, HANDOFF_CURRENT.md, WORK_LOG.md and docs/HOMEPAGE_MULTILINGUAL_CATEGORY_ASSOCIATIONS.md. Homepage content suite: 82 assertions.

Latest update (2026-12-31, batch23): audited Joomla 6.1 native `mod_languages` routing precedence and fallback behavior; added `docs/MOD_LANGUAGES_ROUTING_AUDIT.md`, expanded the administrator integration guide, and added a 15-assertion routing contract test. This remains a static/source audit; live language switching on Joomla 6.1.2 is unverified. The manifest's `<inheritable>0</inheritable><parent>cassiopeia</parent>` is correct for a Cassiopeia child template.

Library persistence (2026-12-31): batch23 source archive, SHA-256 sidecar and handoff uploaded. Raw-byte readback matched the original archive SHA exactly; clean extraction, inventory verification, validator, PHP and JavaScript suites passed.
