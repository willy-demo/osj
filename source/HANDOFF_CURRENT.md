# Our Space — current handoff (installer batch42 refreshed; CI passed 2027-01-01)

## Current verified checkpoint — installer batch42 refreshed (2027-01-01)
- Latest source commit: `403d5503bd532c9412c1c24e60318a984f4aec1b`. GitHub Actions run `53135672502` completed successfully, including cumulative source validation, installer ZIP build, source archive build, and publication.
- Publication commit: `29e7b3b4ab8b684c2bbc50660b18687724f30c87`.
- Current installer: `releases/tpl_ourspace_0.2.6_batch42.zip`; current source snapshot: `releases/OurSpace_Cassiopeia_Child_Source_Snapshot_2027-01-01_batch42.tar.gz`. Read each adjacent `.sha256` sidecar for the current generated digest; the CI refresh changes the artifact bytes and sidecar values.
- Article navigation now accepts the same conservative BCP-47 language-tag pattern as the article route adapter. Regression coverage exercises `zh-Hans`, `sr-Latn-RS`, `es-419`, `en-GB`, and malformed tags. The original tag is passed unchanged into article and category language predicates.
- The Joomla 6.1.2 native category pagination/language routing audit found no reason to replace Joomla's own pagination or add a manually forced `lang` parameter.
- Git Tree guard before the language-tag correction: 118 entries / 99 blobs; only five explicitly reviewed source, test, work-log, status and documentation paths changed. CI then validated the committed cumulative source tree and generated installer/archive.
- Not verified: live Joomla 6.1.2 installation, production database association rows, real browser URL/Itemid behavior, visual/assistive-technology acceptance, and production deployment. CI success does not replace these checks.

## Restore point
- Authoritative baseline: committed repository `source/` directory. The latest verified cumulative archive is in `releases/`.
- Parent: local batch26 archive, SHA-256 `a1e846070f579f992ca560ff4c1a2c650a8ef71e71c7414baaf3d3954d8f1426`.
- Template and asset registry version: `0.2.6`.

## batch26 and batch27 work
- batch26: `media/js/navigation.js` closes the expanded mobile navigation when keyboard focus leaves the complete header; focus movement among navigation, toggle and search is preserved.
- batch27: `media/css/layout.css` and `media/css/responsive.css` now respect Joomla native `mod_menu` submenu `aria-hidden` state. Closed submenus cannot be visually exposed by hover/focus or mobile nested-list rules.
- Added `tests/test_menu_accessibility_contract.php` (7 assertions) and `docs/JOOMLA_MENU_SUBMENU_ACCESSIBILITY.md`.
- Template and Web Asset Manager version: `0.2.4`.

## Persistence
- batch27 archive SHA-256: `32052e2de6687db01a6846f958575e1a99d222d821e00482595f88e056ece098`.
- Clean extraction, all 70 inventory entries, and full validator passed.
- Library upload was blocked by the upload-limit throttle; batch27 is not Library-persistent.

## Validation boundary
- `php tests/test_menu_accessibility_contract.php` passed (7 assertions).
- `node tests/test_navigation.js` passed.
- `python3 tests/validate.py` passed.

## batch30 continuation
- Added manifest-driven install ZIP builder at `tools/build_template_package.py`.
- Expanded `tests/validate.py` to check that runtime source/media/language files are not omitted from the install manifest.
- Added `tests/test_package_builder.py`; the test ZIP contains 29 manifest-controlled files and excludes development-only directories.
- `bash tests/run_all.sh` passes. No real Joomla 6.1.2 installation test has been performed.


## batch31 continuation
- Package builder now validates all manifest path classes, rejects symlinks and case-fold collisions, and emits normalized fixed-timestamp ZIP entries.
- Tests verify unsafe path rejection and byte-for-byte reproducibility.
- Run `bash tests/run_all.sh` and `sha256sum -c SOURCE_INVENTORY.sha256` from the source root.
- Latest verified package builder test digest: `80b71a96d8cf82bfc7ea17ba16ea8d8cc6351254ac9b358fc309cbb10152638c`.
- Runtime template version remains `0.2.6`; no real Joomla 6.1.2 deployment test has occurred.
- Actual Joomla 6.1.2, browser, assistive technology and live site remain unverified.
- batch27 is local only until Library/GitHub persistence is verified by raw-byte retrieval and SHA-256 readback.

## Resume instruction
Use batch27 as the sole baseline. Continue auditing route generation, Joomla module output, page contexts and installation integrity. Do not revert to batch25 or older batches.


## batch28 update (2026-12-31)
- Current template/Web Asset Manager version: 0.2.5.
- Menu CSS now treats only `aria-hidden="false"` as open. This supports Joomla 6.1 (`aria-hidden="true"` when closed) and later 6.2 development behavior (closed state may omit the attribute).
- Added `docs/JOOMLA_6_MENU_ARIA_COMPATIBILITY.md`; expanded `tests/test_menu_accessibility_contract.php`.
- Run `php tests/test_menu_accessibility_contract.php`, `node tests/test_navigation.js`, and `python3 tests/validate.py`; the direct source-tree checks have passed; clean-extract the generated archive and repeat validation before using it as the next baseline.
- No live Joomla runtime or browser verification is claimed.
## batch31 verified continuation
- Current release: template version 0.2.6, package builder hardened for path safety and reproducibility.
- Run `bash tests/run_all.sh` and `python3 tests/test_package_builder.py` before packaging.
- Build with `python3 tools/build_template_package.py <output.zip>`.
- GitHub Actions run 52993741138 completed successfully; the cumulative source archive and installer were committed under `releases/`.
- The source was reconstructed from the verified batch28 baseline plus the batch31 delta. Some historical documentation/inventory patch hunks did not match the older baseline; this workflow explicitly reconciles the handoff/status records and regenerates `SOURCE_INVENTORY.sha256` before tests and packaging.
- Live Joomla 6.1.2, browser, database and production deployment remain unverified.


## batch32 continuation — 2026-12-31
- Authoritative development baseline is the committed repository `source/` directory. Do not reconstruct from batch28 or replay the legacy batch31 patch when this directory exists.
- Template manifest and Web Asset Manager registry are aligned at version `0.2.6`.
- CI removes `.orig` backup files and `__pycache__` artifacts before regenerating the inventory, testing, archiving, and building the install ZIP.
- Runtime boundary unchanged: source/CI checks do not prove a real Joomla 6.1.2 installation or browser behavior.


## batch33 verification
- GitHub Actions run 52994951832 passed the complete source test suite and rebuilt the installer. The date-boundary regression additions are included in the current source tree.

## batch34 verification
- GitHub Actions run `52996552356` passed complete source validation, installer build, source archive creation and publication.
- `displayIso8601Utc()` emits validated UTC ISO-8601 values for article Open Graph and JSON-LD timestamps. Visible dates remain Joomla-localized.
- This is CI/source verification only; no real Joomla 6.1.2 installation or browser test has been performed.


## batch35 continuation
- Homepage card dates now use the actual publication timestamp (`publish_up`) with a validated creation-date fallback. The display data key is `published`.
- Tests cover publication timestamp precedence and Joomla null-date fallback. Await CI and artifact read-back before calling this batch verified.


## batch36 continuation — homepage publication date renderer
- Corrected both homepage `<time>` output references to use `$article['published']`, matching the provider's normalized output contract.
- The batch35 date-field migration had updated the condition but left the actual render expressions on `created`; this audit caught and repaired the mismatch.
- Await CI and artifact verification. Live Joomla 6.1.2/browser testing remains outstanding.


## batch37 continuation — homepage date contract
- The homepage `<time>` attribute and localized visible date both use `$article['published']` now.
- A regression test reads the real layout source and asserts the `published` field is present and the stale `created` field is absent.
- Do not treat the prior batch36 renderer fix as fully complete; batch37 closes the remaining stale binding. Await CI/artifact verification; no live runtime test claimed.


## batch38 continuation — Joomla-native date rendering
- Homepage and article-detail visible dates use Joomla `HTMLHelper::_('date', ...)` with Joomla's `DATE_FORMAT_LC3` language key.
- Article Open Graph/JSON-LD timestamps continue to use validated UTC ISO-8601 values through Joomla Date; validation does not replace Joomla's display formatter.
- Article contract tests assert both created/modified visible date outputs use HTMLHelper and do not call a parallel direct formatter.
- Await the final CI run and artifact/checksum read-back. Do not claim live Joomla 6.1.2/browser validation.


## batch39 continuation — homepage feature rail
- `home-02` now has a dedicated one-column card layout at all breakpoints; `home-01` retains the general responsive card grid.
- Added a source validator assertion to prevent regression.
- Await CI and artifact/checksum read-back. Real Joomla 6.1.2 rendering and viewport review remain outstanding.


## batch40 continuation — article toolbar
- Article share and action controls now use a 40px minimum height with consistent padding and borders.
- `tests/test_article_enhancements_contract.php` guards the minimum touch-target contract.
- Await CI and artifact/checksum read-back. Real Joomla/browser/mobile validation remains outstanding.


## batch41 continuation — publication no-op handling
- Workflow now treats byte-identical source/release regeneration as a successful no-op instead of failing at `git commit`.
- Temporary `work/` output is removed before staging. Actual source or artifact changes still follow the normal commit/rebase/push path.
- Confirm the new workflow run and inspect `releases/` plus checksum sidecars before calling the latest installer published. Live Joomla 6.1.2/browser validation remains outstanding.


## batch42 continuation — cumulative release artifacts
- Current release targets are `releases/tpl_ourspace_0.2.6_batch42.zip` and `releases/OurSpace_Cassiopeia_Child_Source_Snapshot_2027-01-01_batch42.tar.gz`, each with a SHA-256 sidecar.
- Keep template version 0.2.6 unless an actual Joomla compatibility/asset version change is made. Batch42 is a snapshot label only.
- Do not use the older batch31 filenames as the latest deliverables. Verify CI completion and read back both checksums before handoff.


## batch42 release read-back
- GitHub Actions run 53003963494 passed.
- Confirmed in the GitHub tree that `releases/tpl_ourspace_0.2.6_batch42.zip` (44,876 bytes), its SHA-256 sidecar, `releases/OurSpace_Cassiopeia_Child_Source_Snapshot_2027-01-01_batch42.tar.gz` (116,749 bytes), and its sidecar are present.
- The sidecar hashes were read back, but binary bytes were not independently downloaded/re-hashed by the connected GitHub reader. Do not describe that as an independent checksum recomputation.

## batch43 continuation — homepage feature gutters
- Scoped `.os-home-feature .os-home-content{padding-inline:0}` prevents double horizontal gutters inside the padded home-01/home-02 feature wrapper.
- Standalone home-03 through home-06 sections retain their own gutter.
- Validator assertion added. Await CI before marking batch43 verified.


## batch43 verification
- GitHub Actions run 53004603956 passed all 11 steps, including full source validation, installable ZIP build and source archive build.
- The home-01/home-02 nested-gutter correction is committed and CI-verified. No live visual validation is claimed.

## batch44 continuation — hero geometry
- Hero wrapper, direct module wrapper and image now share the same height constraints: `max(66vh,420px)` desktop, `max(58vh,360px)` at <=700px, and `max(52vh,300px)` at <=480px.
- Hero image is block-level with centered object positioning.
- Validator assertions cover all three ranges. GitHub Actions run `53004920840` passed all 11 steps and republished the cumulative installer/source archive. CI-generated checksum sidecars were read back; binary payloads were not independently re-hashed. No live browser/Joomla test is claimed.
## batch45 continuation — header behavior regression coverage
- Added `tests/test_behavior.js` to execute production header behavior against a simulated DOM/window.
- Coverage includes topbar geometry and ResizeObserver changes, missing/hidden topbar, overlay scroll state, back-to-top keyboard visibility, and reduced-motion behavior.
- `tests/validate.py` now runs this test. Await CI and artifact read-back. The simulated DOM test does not replace live browser/Joomla testing.


## batch45 CI correction
- First CI run `53005467149` failed in the new simulated DOM harness because its fake `classList` omitted the native `toggle()` method. Production code was not the failure source.
- The harness now implements `toggle()`; await the corrected CI run before marking batch45 verified.
## batch45 — verified
- Run `53005530752` passed all 11 steps. The new simulated-DOM test executes the actual `behavior.js` and passes all header/back-to-top behavior checks.
- Refreshed CI installer and source archive sidecars were read back. Their hashes are recorded in `DEVELOPMENT_STATUS.md` and `releases/ARCHIVE_STATUS.md`; binary payloads were not independently re-hashed.
- A later queued run failed at the final git rebase due to stale push-event checkout and binary archive conflicts; batch46 updates checkout to current `main`.
## batch46 — verified
- Hero image sizing is limited to the direct banner-module image or explicit `.os-hero__image` class. Nested inline images are no longer forced to full Hero height.
- GitHub Actions checks out current `main` on queued starts to avoid stale event SHA / generated binary rebase conflicts.
- Run `53006487699` passed all 11 steps and republished the cumulative installer/source archive. Hashes are recorded in `DEVELOPMENT_STATUS.md` and `releases/ARCHIVE_STATUS.md`.
- No live Joomla/browser rendering is claimed.

## batch47 continuation — mobile navigation contract
- The existing navigation JavaScript already closes on Escape, outside click, link activation, focus leaving the header, and desktop breakpoint transition; the Node test covers these flows.
- Added static assertions tying the navigation panel ID to the toggle's `aria-controls`, checking initial `aria-expanded=false`, and verifying mobile panel hidden/open states plus CSS/JavaScript breakpoint agreement.
- No production navigation code was changed. Await CI and artifact read-back. Live Joomla/browser and assistive-technology testing remain outstanding.

## batch48 continuation — Hero structure regression test
- Added and registered `tests/test_hero_contract.php` with six assertions for banner position, Our Space module chrome wrapper, scoped image selectors, nested-image protection and responsive height alignment.
- No production code changed. Await CI and cumulative installer/source refresh; browser validation of real Joomla banner module content is still outstanding.


## 2027-01-01 — batch49: preserve tag relevance in related-article ordering
- Audit found a real query-construction defect in `src/ArticleNavigation.php`: the related-article query called Joomla `DatabaseQuery::order()` once for tag relevance and again for recency. Joomla's default `order()` behavior replaces the previous ORDER BY clause, so the second call discarded tag relevance. The existing fake query test incorrectly accumulated both calls and therefore masked the defect.
- Corrected the query to build one ORDER BY clause: `tag_match_count DESC, a.created DESC, a.id DESC` when tag matches are available; without tags it remains `a.created DESC, a.id DESC`.
- Corrected the fake query adapter to model Joomla's default replacement behavior and updated the regression assertion. This test now fails if a later `order()` call overwrites relevance ordering.
- Verification pending GitHub Actions. No live Joomla database or browser test is claimed.

## batch50 — article TOC document-wide ID uniqueness
- Fixed an anchor collision in the article table-of-contents builder: uniqueness was previously tracked only among H2/H3 headings, so a generated slug or preserved heading ID could duplicate an ID already used by a paragraph, link, figure, embedded widget or other non-heading element.
- The builder now reserves IDs found outside H2/H3 headings before assigning heading IDs. Existing non-heading IDs are preserved; colliding heading IDs receive deterministic numeric suffixes.
- Added regression assertions for both generated-slug and author-provided-heading-ID collisions with existing non-heading anchors.
- CI verification pending; no live Joomla/browser test is claimed.

## batch51 — repair TOC ID scan regex and verify
- batch50 CI caught a PHP parse error in the new ID-reservation regex: a single-quoted PHP string contained an incorrectly escaped apostrophe. The implementation change did not pass validation and was not packaged.
- Replaced the expression with a double-quoted PHP regex string, preserving the intended matching of both single- and double-quoted HTML id attributes.
- batch51 CI must validate the PHP parser, TOC collision regressions, complete suite and installer build before this change is considered verified.

## batch52 — repair document-wide TOC ID reservation scan
- Current branch includes the batch51 TOC scan attempt, but that attempt failed its collision test and must not be treated as a release.
- batch52 corrects the PHP regex escaping and extends coverage to single-quoted and unquoted body IDs. Run the full suite and inspect generated installer/source artifacts before handoff. No live Joomla/browser verification claimed.

## batch53 — close TOC reservation guard block
- batch52 remains unverified because its CI run failed at PHP parsing. batch53 adds the missing opening brace in the TOC ID reservation guard. Do not treat either batch as released until CI passes and artifacts are read back.


### Current handoff — Batch 54
Latest change fixes TOC handling for unquoted heading IDs and adds regression tests. Wait for the matching GitHub Actions run and inspect all job steps before treating this batch as validated. Real Joomla installation/browser visual verification remains outstanding.


### Batch 55 handoff
TOC ID matching now distinguishes the actual `id` attribute from `data-id` and similar names. Verify the associated GitHub Actions run before treating the batch as validated.


### Batch 56 handoff
A final review caught and corrected a remaining legacy `\bid` presence-check in TOC rendering. Await CI for Batch 56 and inspect the full result.


## 2027-01-01 — live HTTP 500 correction (pending CI)
- Root cause: child template called Cassiopeia LTR/RTL preset before loading the parent template's Web Asset registry manifest.
- Corrected both `index.php` and `component.php` using Joomla 6.1.2's `WebAssetRegistry::addTemplateRegistryFile('cassiopeia', 0)` before preset use.
- Regression contract and aggregate validator now enforce this dependency and ordering.
- Do not call the production issue resolved until the corrected installer is built, installed on `space.xo.je`, and the homepage plus component-only route are reloaded without HTTP 500.


## Parent asset registry call-site closure
- All four render entry points now register the site Cassiopeia asset manifest before using the LTR/RTL preset: `index.php`, `component.php`, `error.php`, and `offline.php`.
- Regression tests enforce all four call sites and call ordering. The earlier two-shell fix is superseded by this complete four-shell correction.


## Homepage module-position preview follow-up
- User reported that empty `home-01` through `home-07` positions were absent from Joomla template position preview.
- Source correction now detects `tp=1`, exposes empty home slots in preview only, and uses explicit static jdoc names for each of the seven positions. Ordinary homepage output remains conditional.
- Added regression coverage and installation documentation. Await CI and installer publication; then verify the preview on the live Joomla site.


## Homepage preview test follow-up
- Test-only follow-up corrects PHP quote escaping and jdoc occurrence checks for the preview-only fallback tags. Production implementation unchanged.


## Current blocker — homepage module position preview
- The prior preview change did not make empty home slots reachable in every template-preview request: their render points remained nested inside the strict active/default home-menu check.
- Current source corrects this with `$renderHomepage = $isHome || $previewPositions` and a dedicated regression test for all seven slots.
- Wait for CI and the new installer before production re-test. Live Joomla verification is still outstanding.


## Parallel work update — full module-position preview
- User requested that the unresolved tp=1 issue and the existing content/design work proceed concurrently. The previous category lead-story change is already CI-verified and published.
- Current source now targets all 23 declared module positions, not only the seven homepage slots. A missing breadcrumbs jdoc insertion was found and added. The new regression test checks manifest parity, static include coverage and preview-only gates.
- The current patch is pending full CI and package publication. The Joomla global Preview Module Positions option must also be enabled; the installation guide now states this dependency clearly.


## tp=1 full-position preview — CI follow-up
- First run for commit b52bef1a60adc8c420e7f93ee77fe1f04aaf4f8e confirmed the new all-23-position preview test passed. The suite failed on an older homepage data-loading test that still expected getBool('tp').
- Updated that stale assertion to expect the new explicit getInt('tp', 0) === 1 contract. Await the next complete CI run and package publication.


## tp=1 preview test follow-up
- CI run after the getInt assertion correction passed the new 23-position test and homepage data-loading test, then stopped on an old boundary search in test_homepage_position_preview.php.
- Updated that boundary to the preview-aware top-a/top-b wrapper. This is a test-only alignment; re-run full CI and package generation.


## 2027-01-01 — article hero image metadata/source alignment
- Fixed an article-detail media-selection defect: the renderer previously chose full-text image before intro image, but if the full-text path failed local-media validation it did not fall back to a valid intro image.
- The previous renderer also selected alt text and caption independently of the image actually chosen (and always used the full-text caption), which could attach incorrect accessibility text or caption to an intro image.
- The renderer now tries full-text then intro image, validates each candidate through the shared safeMediaPath boundary, and selects alt text/caption from the same winning image source. Empty alt text falls back to the article title; caption is emitted only when non-empty.
- Added four article-template integration assertions covering fallback ordering, source-matched alt text, source-matched caption, and conditional caption rendering.
- CI validation and installer refresh are pending. This source-level correction is not a claim of live Joomla 6.1.2/browser verification.


## Current handoff — batch47 article media fix published
- Current main: f22c64363ee0d1763a557b065cce660e6ba9865f (publication commit; parent validated source commit 10022f341b8f8f4dbe47e0b3cedaefc55cd39e8f).
- Run 149 (53130842753) passed all 14 steps, including complete source validation and installer/source archive generation.
- Published installer: releases/tpl_ourspace_0.2.6_batch42.zip, 47,722 bytes; SHA-256 sidecar: 343ec6f43cd2786177efd1200fc35d3324c0d806542bc39a938ac57881fde548.
- Published source archive: releases/OurSpace_Cassiopeia_Child_Source_Snapshot_2027-01-01_batch42.tar.gz, 161,187 bytes; SHA-256 sidecar: 5de94629b3c6b3a2f1c226728b391545d3f35f2868fb86522e3262dbd95176dc.
- Article hero image fallback, alt and caption source alignment is CI-verified. It is not yet live-site verified.
- Next: audit Joomla 6 category/blog and category-list native layouts, pagination/children/access/language behavior and their CSS contracts. Then continue module-position, navigation and install compatibility audit.
- Hard boundary: no live Joomla 6.1.2 install/browser acceptance is claimed. Do not mark final delivery complete until full scope and real install acceptance are done.


## Current handoff — Joomla 6.1 category leading markup correction
- Current parent before this correction: `bd572c22120624d5134bd3a9cda2525f33cdae6f`.
- Joomla category blog core markup uses a `blog-items items-leading` container and `blog-item` article wrappers. A previous supplementary selector targeted `.items-leading > .leading:first-child`, which does not match Joomla 6 output. The main `.blog-items > .blog-item:first-child` lead-story selector already covers leading items.
- Removed the ineffective selector block; corrected the presentation regression test to assert the actual class contract and reject the stale `.leading` assumption; documented the source comparison.
- Await exact-commit CI and installer publication. Live Joomla 6.1.2 visual/browser verification is not complete.
