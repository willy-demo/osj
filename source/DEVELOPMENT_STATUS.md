# Our Space — audited development status (2027-01-01, installer batch42; CI passed)

## Authoritative source
- Current cumulative source of truth: repository `source/` directory; CI-generated batch42 source archive is published under `releases/`.
- Parent: local batch26 source snapshot; archive SHA-256 `a1e846070f579f992ca560ff4c1a2c650a8ef71e71c7414baaf3d3954d8f1426`. batch26 is the verified immediate parent, but its Library upload was throttled.
- Template/Web Asset Manager version: `0.2.6`.

## batch26 through batch28 changes
- batch26: fixed keyboard focus-leave behavior for the responsive primary navigation. Focus movement among menu, toggle and search is preserved; leaving the header closes the mobile disclosure.
- batch27: corrected a mismatch between Joomla 6.1 native submenu `aria-hidden` state and template CSS. Closed native submenus remain hidden on desktop/mobile; open submenus follow Joomla's native `aria-hidden="false"` state.
- Added seven assertions in `tests/test_menu_accessibility_contract.php` and `docs/JOOMLA_MENU_SUBMENU_ACCESSIBILITY.md`.
- Template and Web Asset Manager version: `0.2.4`.

## Verification
- `node tests/test_navigation.js`: PASS.
- `python3 tests/validate.py`: PASS.
- Clean extraction validation: PASS; inventory checksum verification and full validator passed from the extracted archive.
- batch28 menu accessibility contract: PASS (7 assertions).
- batch26 baseline and navigation tests passed before batch27 changes.
- `php tests/test_menu_accessibility_contract.php` — PASS, 7 assertions.
- `node tests/test_navigation.js` — PASS.
- `python3 tests/validate.py` — PASS, including recursive syntax and all registered contracts.

## Persistence
- batch28 archive: generated and clean-extracted; SHA-256 is recorded in the adjacent sidecar file. GitHub repository persistence: blocked because the connected account currently exposes zero repositories.
- batch27 archive SHA-256: `32052e2de6687db01a6846f958575e1a99d222d821e00482595f88e056ece098`.
- Local archive was cleanly extracted; all 70 inventory entries passed and the full validator passed after extraction.
- Library upload was rejected with the explicit upload-limit/throttling response. This batch is not yet Library-persistent.

## Not verified
- No real Joomla 6.1.2 runtime, live site, production database, browser, or assistive-technology test was performed.
- Joomla-generated menu variations and real device focus behavior remain to be verified in a controlled test environment.
- No deployment was performed.

## 2027-01-01 — homepage selective data retrieval
- The homepage template now passes only positions without published modules to the data provider; the provider filters its canonical definitions before any database access. This avoids category/article queries for module-supplied sections while preserving the default all-sections API for other callers.
- Added selective-loading coverage for canonical order, invalid/module-only positions, empty selections and exact category/article query counts. CI run 53108744711 passed complete source validation, installer build and source archive build; CI-generated publication was read back on main.
- No live Joomla 6.1.2 database or browser verification is claimed.

## Next development focus
- Continue checking Joomla 6 native menu behavior, nested-level settings, language module placement and cross-page navigation.
- Then complete installation-package integrity and compatibility review.
- Preserve Joomla-native routing and do not guess `Itemid` values.
## batch31 — secure reproducible Joomla package builder
- Added `tools/build_template_package.py` to build the template ZIP from the Joomla manifest-controlled payload.
- Added `tests/test_package_builder.py` covering package contents, path traversal rejection, symlink rejection, case-collision rejection, and deterministic output.
- The package builder emits a reproducible ZIP with normalized timestamps and permissions.
- GitHub Actions validates the complete PHP/JavaScript suites, aggregate validator, package-builder tests, then builds and publishes the installer and source archive.
- Verification is source/CI-level only; no live Joomla 6.1.2 installation, production database, browser, or deployment test is claimed.


## batch32 — cumulative source baseline and version parity (2026-12-31)
- Promoted the committed `source/` directory to the authoritative cumulative development baseline. CI now restores from this tree instead of repeatedly rebuilding from batch28 plus the batch31 patch.
- Corrected a release metadata defect: `templateDetails.xml` and `joomla.asset.json` now both declare version `0.2.6`; the prior source tree still declared `0.2.5` despite the batch31 installer being named `0.2.6`.
- CI removes stale `.orig` backup files and Python bytecode from the cumulative source snapshot before inventory generation and packaging.
- This batch is not considered verified until the complete CI run, source inventory check, package reproducibility tests, and GitHub read-back succeed.

## batch33 — date-boundary regression expansion
- Added 12 edge-case assertions for invalid input types, invalid month/time fields, ISO-8601 input rejection at the SQL boundary, explicit null-date sentinel handling, and clock normalization/fallback.
- GitHub Actions run 52994951832 completed successfully: all source tests, aggregate validation, package-builder tests, and installer construction passed.

## batch34 — ISO-8601 UTC article SEO timestamps
- Added `OurSpaceDateTime::displayIso8601Utc()`; conversion is performed through Joomla Factory Date only after strict SQL datetime and active-driver null-date validation.
- Article Open Graph published/modified timestamps and JSON-LD datePublished/dateModified now emit `YYYY-MM-DDTHH:MM:SSZ`. Visible article dates still use Joomla's localized formatting.
- Added two date-boundary regression assertions. GitHub Actions run `52996552356` passed the complete source validation, package build, source archive and publication workflow. No live Joomla runtime claim is made.


## batch35 — homepage publication date correctness
- Corrected a data/presentation mismatch: homepage cards previously displayed `created` even though query ordering used `publish_up`.
- Cards now display validated `publish_up`, falling back to validated `created` for Joomla null/invalid publish dates.
- Added two regression assertions. CI and release artifact verification pending.


## batch36 — homepage date renderer binding
- Fixed a template regression left by batch35: both the `<time datetime>` attribute and visible localized date now read the normalised `published` field, not the removed `created` key.
- This aligns the renderer with `HomepageContent::normaliseArticle()` and prevents undefined-key/blank-date output.
- CI and artifact read-back pending; no live Joomla 6.1.2 runtime test is claimed.


## batch37 — homepage renderer contract
- Completed the date migration: both machine-readable and visible homepage dates now use `published`.
- Added renderer-level regression checks against the actual PHP layout, specifically guarding against stale `created` references.
- The batch36 patch had only changed the first occurrence; this follow-up corrects the second and adds a test to prevent recurrence.
- CI pending; live Joomla 6.1.2 runtime remains unverified.


## batch38 — Joomla-native visible date formatting
- Article detail created/modified visible dates now use Joomla `HTMLHelper::_('date', ...)`, matching homepage cards.
- Strict timestamp validation remains at the database boundary; Joomla Date remains responsible for parsing/UTC metadata conversion. No separate display formatter is added.
- Added template-contract assertions for both visible article date expressions.
- CI and artifact read-back pending; no live Joomla 6.1.2 runtime/browser test is claimed.


## batch39 — homepage secondary feature rail
- Fixed the narrow `home-02` column: its article cards now remain a single vertical column across breakpoints, rather than inheriting the generic three/two-column card grid.
- The section heading and View All link can wrap within the secondary rail.
- Added a validator assertion for the single-column contract.
- CI and artifact/checksum read-back pending; no live Joomla 6.1.2/browser visual test is claimed.


## batch40 — article toolbar touch targets
- Article share links and toolbar buttons now have a consistent 40px minimum hit area and explicit padding/border treatment.
- Added a source contract assertion for the touch-target rule.
- CI and artifact/checksum read-back pending; no real mobile-device/browser validation is claimed.


## batch41 — idempotent release publication
- Diagnosed the batch40 retry failure: all tests and package/archive builds passed, but Git commit failed because regenerated deterministic files were unchanged (`nothing added to commit`).
- Updated the publication workflow to clean its temporary work directory and skip the commit/push when the staged diff is empty. A changed source/artifact set is still committed and pushed.
- Workflow CI verification is pending; do not mark the release artifact as refreshed until the new run and GitHub read-back confirm it.


## batch42 — current artifact naming
- Corrected the release workflow so the cumulative installer/source snapshot use batch42 filenames rather than overwriting batch31-named historical deliverables.
- Joomla template version remains 0.2.6. Batch42 identifies the source snapshot only.
- Awaiting CI and GitHub read-back of both generated files and SHA-256 sidecars.


## batch42 — release publication verified
- GitHub Actions run 53003963494 completed successfully; all source validation, installer build, source archive build and publish steps passed.
- GitHub `main` read-back confirms both batch42 release files and both checksum sidecars exist. Installer ZIP size: 44,876 bytes; source archive size: 116,749 bytes.
- The checksum values are read back from CI-generated sidecars. The connected GitHub file reader does not expose binary payload bytes for independent local SHA-256 recomputation; this limitation is explicit in `releases/ARCHIVE_STATUS.md`.
- No Joomla 6.1.2 live installation or browser validation is implied.

## batch43 — homepage feature gutter correction
- Removed duplicate horizontal padding from data-driven content rendered inside the already padded home-01/home-02 feature wrapper.
- Standalone home-03 through home-06 content sections keep their own horizontal gutter.
- Added a validator assertion for the scoped CSS contract. CI pending.


## batch43 — homepage feature gutters verified
- GitHub Actions run 53004603956 completed successfully; all 11 workflow steps passed, including complete source validation, installer ZIP build, source archive build, and publication.
- The scoped nested-gutter CSS and regression assertion are included in the verified source tree.
- No live Joomla/browser visual test is claimed.

## batch44 — hero height consistency
- Unified desktop, mobile, and small-phone hero wrapper/image minimum heights to prevent image overflow being cropped by the hero container at short viewport heights.
- Added static assertions for each responsive breakpoint.
- CI pending; do not mark batch44 verified until the workflow completes.
## batch45 — executable header behavior tests
- Added a Node-based simulated DOM test that executes the actual `behavior.js` and checks overlay topbar offset lifecycle, ResizeObserver updates, hidden/missing topbar, scroll state, back-to-top accessibility state, smooth scrolling, and reduced-motion behavior.
- Added the test to the aggregate validator. CI and release artifact refresh are pending; no real-browser/Joomla rendering is claimed.


## batch44 — hero height consistency verified
- GitHub Actions run 53004920840 passed all 11 workflow steps, including full source validation, installer build, source archive build, and publication.
- Installer sidecar SHA-256: `dcc7e40ecf5d1383acb28899659bf41ef7a6488b546620c47131e8d5472709f1`.
- Source archive sidecar SHA-256: `2a3d2d4aa6659f2ddd5eddcd5bf386e29fb66e4fbf509ef4301b20de9c70140c`.
- Hashes were read back from CI-generated sidecars; binary payload bytes were not independently downloaded/re-hashed. No live browser/Joomla test is claimed.

## batch45 CI correction
- First batch45 CI run `53005467149` exposed a test-harness defect: the fake `classList` lacked the DOM `toggle()` method used by production code. This was not a production `behavior.js` failure.
- Added `classList.toggle()` support to the simulated DOM. The corrected test is awaiting the next CI run.
## batch45 — header behavior regression test verified
- GitHub Actions run `53005530752` passed the complete 11-step workflow, including the new `tests/test_behavior.js` runtime test, aggregate validation, package build, source archive build, and publication.
- Runtime test passed: topbar offset initialization/resize, hidden and missing topbar, overlay scroll state, back-to-top keyboard visibility, smooth scrolling, and reduced-motion behavior.
- Installer sidecar SHA-256: `dcc7e40ecf5d1383acb28899659bf41ef7a6488b546620c47131e8d5472709f1`.
- Source archive sidecar SHA-256: `57c1abe913f48b66aae18decc4e6e081b281eadfd781366b889284550b4dc617`.
- Hashes were read back from CI-generated sidecars; binary payload bytes were not independently downloaded/re-hashed. No live Joomla/browser test is claimed.
- A later queued run failed only during publication because it checked out an older event SHA and conflicted on generated binary archives. batch46 changes checkout to the current `main` tip before building.
## batch46 — Hero image scope and queued workflow checkout verified
- GitHub Actions run `53006487699` passed all 11 workflow steps, including full aggregate validation, package builder, installer publication, and source archive publication.
- Broad `.os-hero img` sizing was removed. Only a direct image child of the banner module or an explicitly marked `.os-hero__image` receives Hero geometry. This prevents inline logos/icons/content images from being expanded to viewport-height.
- Desktop, mobile and small-phone height contracts are covered by validator assertions.
- GitHub Actions now checks out `main` when a queued run starts, avoiding stale event-SHA builds that could collide with generated binary archives.
- Installer SHA-256: `32b8d9816f106a70a817faa82fc60c88d9cb008e1b1eef187b8bdec1c899860f`.
- Source archive SHA-256: `2b14b871aced0b1c423f468a56ae38c8f1c18e02e870420696ffda184547a98c`.
- Hashes are CI-generated and sidecar-read-back verified; binary payload bytes were not independently downloaded/re-hashed. No live Joomla/browser test is claimed.

## batch47 — mobile navigation wiring audit
- Expanded the menu accessibility contract test to cover the navigation panel ID / toggle `aria-controls` relationship, initial `aria-expanded=false`, mobile closed/open visibility, and CSS/JavaScript breakpoint agreement (900px / 901px).
- Production navigation markup and behavior were inspected; no production change was justified by this audit.
- CI and cumulative release refresh pending. No live Joomla/browser accessibility test is claimed.

## batch48 — Hero module/image structure contract
- Added six assertions binding the Hero selector assumptions to the Joomla banner module position and Our Space module chrome wrapper.
- Checks direct banner image / explicit `.os-hero__image` support, exclusion of broad nested image sizing, and desktop/mobile/small-phone height alignment.
- Registered in aggregate validation. No production code changed; CI pending. Real Joomla module-content variants remain to be visually tested.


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
- batch51 was not verified: CI run 53009147769 failed in test_article_presentation.php because the over-escaped regex did not reserve existing non-heading IDs.
- batch52 corrects the PCRE word-boundary/whitespace escapes and scans double-quoted, single-quoted and unquoted id attributes. Two targeted regression assertions were added. CI pending.

## batch53 — close TOC reservation guard block
- batch52 did not pass: CI run 53009436224 stopped at a PHP parse error caused by a missing opening brace after the ID-scan condition.
- batch53 adds the missing brace only; full suite and package build remain pending.


### Batch 54 (in progress)
Addressed unquoted HTML `id` attributes on H2/H3 headings in TOC generation. Added regression tests for preservation, output normalisation, and collisions against unquoted body IDs. CI result pending; this batch is not yet considered validated.


### Batch 55 (in progress)
Corrected HTML attribute-name boundary handling so `data-id` cannot be confused with `id`; added regression coverage. CI pending.


### Batch 56 (in progress)
Completed the attribute-boundary correction by aligning the `id` presence check with the extraction/replacement regex. The Batch 55 `data-id` regression test covers the defect. CI pending.


## 2027-01-01 — article visible publication-date source alignment
- Corrected the article detail override: the visible publication date now uses the same validated `publish_up` value as `article:published_time` and JSON-LD `datePublished`, with Joomla's `created` value retained only as fallback when `publish_up` is null/invalid.
- Both the `<time datetime>` attribute and visible localized text use that exact `$publishedDate` value; rendering remains through `HTMLHelper::_('date', ..., DATE_FORMAT_LC3)`.
- Modified-date comparison now compares against the publication date actually displayed, preventing duplicate or misleading update labels.
- Added regression assertions that reject any independent `$createdDate` display source and bind the visible date formatter to `$publishedDate`.
- Verification boundary: source/CI validation only; no live Joomla 6.1.2 browser rendering is claimed.


## 2027-01-01 — date regression test follow-up
- CI run `53095067426` identified PHP interpolation in one newly added contract assertion. Corrected the test string and recorded the failure transparently; rerun pending.


## 2027-01-01 — article date test literal correction
- Corrected a PHP interpolation defect in `test_article_override_contract.php`: the visible-date formatter assertion now searches for the literal `$publishedDate` token rather than interpolating it in the test process.
- Production article markup is unchanged in this change. CI must pass before this test correction is considered verified.
- Live Joomla 6.1.2 runtime and browser rendering remain unverified.


## 2027-01-01 — correct article date renderer contract
- CI run `53096179197` failed at the newly added visible-date assertion. The test searched for a call shape that does not exist in the production override: the actual Joomla call includes `Text::_('DATE_FORMAT_LC3')` as its format argument. This was a test expectation defect, not evidence that the production renderer had regressed.
- Replaced the assertion with the exact production call shape: `HTMLHelper::_('date', $publishedDate, Text::_('DATE_FORMAT_LC3'))`. The assertion now binds the visible publication date to the shared validated `$publishedDate` value and Joomla's localized format key.
- The complete suite must pass before this correction is marked verified. No live Joomla 6.1.2/browser validation is claimed.


## 2027-01-01 — article navigation publication chronology alignment
- Found a real presentation/query mismatch: article detail displays `publish_up` first (falling back to `created`), while related ordering and previous/next navigation still used `created` exclusively.
- Updated related ordering and adjacent-article tuple comparisons to use the same effective publication date expression: `COALESCE(NULLIF(publish_up, Joomla driver null-date), created)`. The current article's comparison date is selected with the same expression and validated through the shared Joomla date boundary before neighbours are queried.
- Extended navigation regression tests to assert the current-date selection, related ordering, previous tuple and next ordering all use the effective publication date, while retaining deterministic ID tie-breaking and null-date fallback.
- CI verification pending. This change is source-level only; no live Joomla 6.1.2 database/browser test is claimed.


## 2027-01-01 — navigation chronology contract test correction
- CI run `53097326991` correctly rejected the navigation change because an older article-override contract assertion still required `a.created`-only ordering. The production navigation test itself passed (25 assertions); this was a stale cross-file contract expectation.
- Updated the article-override contract to require the effective publication-date expression (`publish_up`, with Joomla null-date fallback to `created`) and deterministic ID tie-breakers in both sort directions. No production code was changed in this follow-up.
- CI rerun required; no live Joomla 6.1.2 runtime/browser validation is claimed.


## 2027-01-01 — homepage feature module intrinsic-width containment
- Scoped `.os-home-feature .moduletable` to `min-width:0;max-width:100%` so Joomla's actual module chrome wrappers cannot impose intrinsic minimum widths or exceed their assigned homepage feature column.
- Added an aggregate-validator regression assertion. CI result and published package status are recorded after the workflow completes.
- This is a source/CSS contract correction; it does not claim live browser or Joomla 6.1.2 visual verification.


## 2027-01-01 — paired-region module intrinsic-width containment
- Extended the existing intrinsic-width audit from the homepage feature grid to the two paired module regions (`top-a/top-b` and `bottom-a/bottom-b`). The outer grid items already used `min-width:0`, but Joomla's rendered `.moduletable` wrappers inside them did not have an explicit width cap.
- Added a narrowly scoped `.os-paired-region .moduletable` rule with `min-width:0;max-width:100%`. This prevents long unbreakable content, wide tables, or fixed-width embeds inside a paired module from forcing the two-column region beyond its container. The rule does not affect unrelated module positions.
- Extended the existing aggregate validator rather than creating a duplicate test file; the assertion binds the new CSS rule to both paired regions through their shared wrapper class.
- CI and package publication are pending. This is source-level CSS contract verification, not a live Joomla/browser layout test.


## 2027-01-01 — remove stale homepage status contradictions
- Audited the homepage-specific status note against the current source tree. Its 2026-12-26 checkpoint incorrectly stated that no complete template `index.php` existed and that homepage rendering was not integrated, although the active entry point now renders module and data-driven homepage positions.
- Replaced the obsolete implementation claims with a historical-checkpoint notice and pointers to the canonical current status and chronological work log. This avoids maintaining two competing homepage status reports.
- No production template behavior changed. Real Joomla 6.1.2 installation, database, browser and assistive-technology acceptance remain unverified unless separately recorded as performed.


## 2027-01-01 — skip empty article query when homepage category is unresolved
- Extended the homepage provider audit beyond the newly fixed position filter. A requested section whose category resolver returns no visible category still proceeded to execute an article query constrained to `c.id = 0`; that query is guaranteed to return no rows.
- The provider now preserves the full section result shape (`key`, `alias`, `position`, zero category ID, empty category URL, empty articles) and continues without building/executing the article query.
- Added an integration assertion that records database executions and proves an unresolved category performs only the category-resolution query, while preserving the expected empty section contract.
- CI and package verification for this follow-up are pending. This does not claim live Joomla 6.1.2 database/browser verification.

## 2027-01-01 — shared module-region intrinsic-width containment
- Extended the intrinsic-width audit beyond the homepage feature and paired grids. The shared Joomla module chrome in topbar, below-top, home-03..home-07, main-top/main-bottom, sidebars and footer could still contain long unbroken text or fixed-width embedded media without a region-level width cap.
- Added scoped min-width:0 / max-width:100% / overflow-wrap:anywhere constraints to those module wrappers and capped common embedded media at the module width. Existing homepage feature and paired-region rules remain unchanged.
- Added an eight-assertion contract test and registered it in the complete PHP test glob and aggregate validator.
- CI and package publication are pending. This is source-level containment coverage, not live Joomla/browser layout acceptance.


## 2027-01-01 — make topbar containment rules effective
- Cross-checked the shared module-region CSS against every Joomla module render point in `index.php`.
- Found that the topbar was the only region styled with `style="none"`, which bypasses the custom `.moduletable` chrome wrapper. The recently added topbar wrapper constraints therefore had no matching DOM element and could not constrain topbar module content.
- Switched the topbar render point to the registered `ourspace` chrome, preserving Joomla-generated module content while supplying the stable wrapper required by the CSS.
- Extended the existing shared module-region regression test and aggregate validator to bind the topbar render point to that chrome. This closes the selector-to-renderer contract rather than merely asserting that a CSS selector exists.
- CI verification pending. No live Joomla 6.1.2/browser rendering is claimed.


## 2027-01-01 — Joomla 6 installation runbook
- Added `docs/INSTALLATION_JOOMLA_6.md` covering pre-install checks, backend ZIP upload, setting the child style as default, all 23 module positions, menu/Hero setup, bilingual configuration, post-install acceptance and rollback.
- The guide explicitly distinguishes Joomla template installation from site-content/module configuration and records the live-runtime verification boundary.
- Documentation-only change; production template behavior is unchanged. The existing CI workflow must still pass and publish the refreshed cumulative source/archive before this documentation is considered persisted.


## 2027-01-01 — production HTTP 500: Cassiopeia preset registry
- Received the live error screenshot from `space.xo.je`: `UnknownAssetException` for `template.cassiopeia.ltr` preset.
- Confirmed the missing parent-registry bootstrap in both the full page entry point and component-only entry point. The fix now calls Joomla 6.1.2's `WebAssetRegistry::addTemplateRegistryFile('cassiopeia', 0)` before `usePreset()`.
- Added regression checks for both shells and aggregate validation. CI/package verification is pending; live-site confirmation remains pending installation of the corrected package.


## CI correction — component-shell registry test adapter
- Initial run 53116959449 failed because the component-shell test double lacked `getRegistry()`; the new production registry bootstrap itself passed its dedicated contract checks.
- Updated the test double to model Joomla's registry API and assert the parent Cassiopeia manifest registration call. Corrected CI run pending.


## 2027-01-01 — expanded parent asset fix to all render shells
- Follow-up audit found the same Cassiopeia preset call in `error.php` and `offline.php`; both now register the parent manifest before calling `usePreset()`.
- Asset regression checks now cover `index.php`, `component.php`, `error.php` and `offline.php`. Corrected CI/package run pending.


## 2027-01-01 — homepage module-position preview correction
- Fixed missing empty `home-01` to `home-07` markers in Joomla `tp=1` preview. Empty positions are now emitted only in preview mode; normal frontend layout remains unchanged.
- Replaced PHP-generated jdoc position names with explicit static includes for all seven home positions so Joomla can discover them reliably.
- Regression tests, validator and installation guide updated. CI/package verification pending.


## CI test-contract correction — homepage preview positions
- Corrected PHP quote escaping and aggregate jdoc occurrence checks for the preview-only fallback tags. Await the matching full CI run.


## Homepage position preview — root-cause fix pending CI
- Confirmed the prior preview patch left all seven render points inside the strict active/default home-menu check.
- Changed the outer gate to `$isHome || $previewPositions`, keeping ordinary page rendering unchanged and exposing all seven positions in template preview mode.
- Added dedicated PHP regression coverage plus aggregate-validator enforcement. Do not call fixed/released until CI passes, package artifacts are read back, and the user verifies on production.


## 2027-01-01 — category lead story coverage for Joomla leading-items output
- Category editorial styling now covers both regular `.blog-items` and separate Joomla `.items-leading` output. The leading article spans its grid and receives the wide desktop image ratio with a mobile fallback.
- Added regression coverage for the separate leading container. This is source/contract work; the live category markup still requires Joomla 6.1.2 browser confirmation.


## 2027-01-01 — full 23-position tp=1 preview coverage
- Reworked the tp=1 rendering contract from home-only coverage to all 23 manifest-declared positions. Empty positions are emitted only in preview mode; normal rendering remains conditional on published modules.
- Added the previously missing breadcrumbs jdoc include and a dedicated regression test comparing the manifest position list with static template include points and preview gates.
- Clarified in the Joomla 6 installation guide that Preview Module Positions is a Joomla global template option, distinct from the template-style preview link.
- CI and refreshed installer pending; no live Joomla 6.1.2 result is claimed.


## 2027-01-01 — preview contract test correction
- Updated the pre-existing homepage data-loading contract to match the explicit Joomla input getInt('tp', 0) === 1 check introduced by the full 23-position preview implementation.
- The new all-23-position regression test passed in CI; this correction addresses the one stale test expectation that stopped the first run. Full CI/package rerun pending.


## 2027-01-01 — preview boundary test alignment
- Updated the legacy homepage-only preview test to recognize the preview-aware top-a/top-b boundary introduced when all 23 module positions were made visible in tp=1 mode.
- The all-position preview test and homepage data-loading contract both passed in the preceding run; the remaining failure was only the stale boundary token. Full rerun pending.


## 2027-01-01 — article hero image metadata/source alignment
- Fixed an article-detail media-selection defect: the renderer previously chose full-text image before intro image, but if the full-text path failed local-media validation it did not fall back to a valid intro image.
- The previous renderer also selected alt text and caption independently of the image actually chosen (and always used the full-text caption), which could attach incorrect accessibility text or caption to an intro image.
- The renderer now tries full-text then intro image, validates each candidate through the shared safeMediaPath boundary, and selects alt text/caption from the same winning image source. Empty alt text falls back to the article title; caption is emitted only when non-empty.
- Added four article-template integration assertions covering fallback ordering, source-matched alt text, source-matched caption, and conditional caption rendering.
- CI validation and installer refresh are pending. This source-level correction is not a claim of live Joomla 6.1.2/browser verification.


## batch47 — article hero image fallback and metadata alignment verified
- The article image fallback correction is now included in the cumulative source and published installer. The renderer tries full-text then intro media, validates each candidate with the shared local-path validator, and binds alt text/caption to the winning image source.
- GitHub Actions run 149 (53130842753) for source commit 10022f341b8f8f4dbe47e0b3cedaefc55cd39e8f completed successfully. All 14 job steps passed, including complete source validation, installer ZIP build, reproducible source archive build, source exposure and publication commit.
- CI-generated installer: releases/tpl_ourspace_0.2.6_batch42.zip (47,722 bytes), SHA-256 sidecar 343ec6f43cd2786177efd1200fc35d3324c0d806542bc39a938ac57881fde548. Source archive: 161,187 bytes, SHA-256 sidecar 5de94629b3c6b3a2f1c226728b391545d3f35f2868fb86522e3262dbd95176dc.
- Publication commit: f22c64363ee0d1763a557b065cce660e6ba9865f; its parent is the validated source commit above. GitHub read-back confirms both artifacts and sidecars exist. Binary bytes were not independently downloaded and rehashed in this session; the recorded hashes are CI-published sidecar values.
- No Joomla 6.1.2 live installation, production browser, or visual acceptance is claimed.

## Next development focus
- Audit Joomla-native category/blog and category-list rendering against the actual Joomla 6.1 output contract, including leading items, intro images, empty descriptions, pagination, child categories, language/access filtering and responsive behavior.
- Audit all 23 module positions and every jdoc include against the installation manifest and module chrome, then re-check menu/language routing and article interaction lifecycle.
- Continue full source validation and package reproducibility checks after each change. Live Joomla 6.1.2 acceptance remains outstanding.


## 2027-01-01 — Joomla 6.1 category leading-item selector correction
- Compared the category blog presentation selectors with the Joomla core category blog layout. Joomla renders the leading container as `blog-items items-leading` and each article as `com-content-category-blog__item blog-item`; it does not wrap the leading article in `.leading`.
- Found that a later CSS block targeted `.items-leading > .leading:first-child`, so that block never matched the actual Joomla 6 markup. The earlier `.blog-items > .blog-item:first-child` lead-story rules already cover leading items because the core leading container also has `blog-items`.
- Removed the dead selector block, corrected the presentation contract to assert the actual core class relationship and prevent regression, and documented the verified markup. No component override was added; Joomla native rendering and its article/pagination/access/language behavior remain intact.
- Validation still required: full CI on this exact source commit, installer rebuild/read-back, then live Joomla 6.1.2 browser verification. Do not claim live acceptance.


## 2027-01-01 — keep breadcrumbs position preview-only
- Auditing the 23-position preview against the site's presentation requirement found that the `breadcrumbs` module was still rendered on normal requests whenever a module was published there. That contradicted the approved page design: no breadcrumb/category path in article or category pages, while retaining the named position for Joomla's `tp=1` template-position preview.
- Changed the render gate so `breadcrumbs` is emitted only when `tp=1` is active. The manifest declaration and static `jdoc:include` remain intact; normal pages no longer display breadcrumb modules even if one is assigned to that position.
- Extended the existing all-position preview contract to assert the preview-only gate and reject a normal `countModules('breadcrumbs')` render path. No duplicate test file was introduced.
- Verification boundary: pending complete CI/package rebuild and publication read-back; actual Joomla 6.1.2 browser verification remains outstanding.


## 2027-01-01 — second-pass audit of all 23 Joomla module-position preview paths
- Reconciled the complete `templateDetails.xml` position list against every static `jdoc:include` in `index.php`, then traced the preview gate through the shared regions, paired regions, sidebars, breadcrumbs, and the seven homepage slots.
- Confirmed the `tp=1` branch is isolated from normal homepage data retrieval; the homepage stylesheet is loaded for preview mode; `home-01`/`home-02` retain adaptive single-column classes on normal requests; and breadcrumbs are emitted only in preview mode.
- The cross-path review found one regression-test blind spot: the test checked the `$hasHero` preview flag but did not assert that the flag actually gates the Hero wrapper. Added that explicit assertion and made the test success message describe the actual contract.
- No additional production-code change was justified by this pass. CI/package verification is pending for the test-only change; live Joomla 6.1.2 `tp=1` visibility still requires browser confirmation on the installed site.


## 2027-01-01 — collapse native category blog grids on mobile
- The responsive audit found that the category-blog mobile media query only re-declared `display:grid`; it did not override the desktop two-column `grid-template-columns`. As a result, Joomla category listings could remain two columns on narrow screens despite the mobile breakpoint.
- Updated the actual Joomla 6 containers (`.blog-items` and `.items-leading`) to use a single `minmax(0,1fr)` column below 700px. This keeps leading and regular article cards aligned and prevents narrow two-column text/image cards.
- Added a regression assertion to the existing content-presentation contract. The change is limited to the category-blog responsive layout; article, pagination, Finder and desktop grid behavior are unchanged.
- Full CI/package rebuild and publication read-back are required. No live Joomla 6.1.2 browser verification is claimed.


## 2027-01-01 — prevent long adjacent and related article titles overflowing cards
- The article-detail responsive audit traced previous/next navigation and related-story cards to their actual template classes. Both title elements sit inside `min-width:0` grid/flex items, but long unbroken titles (for example long ticker-like strings or URLs) can still paint beyond their card because min-width alone does not create line-break opportunities.
- Added `overflow-wrap:anywhere` to adjacent-story strong titles and related-card headings. This is deliberately scoped to those title surfaces; it does not change normal word wrapping or global article body typography.
- Extended the existing content presentation contract to read the article-enhancement stylesheet and assert both title selectors carry the overflow protection.
- Full CI and installer rebuild required; live Joomla 6.1.2 browser checks remain outstanding.


## 2027-01-01 — repair Joomla article association helper class resolution
- The article-language alternate audit found a runtime namespace-string defect that static coverage had missed: the `AssociationHelper` class name was stored with two leading namespace separators. PHP's class lookup therefore could not reliably resolve Joomla's `Joomla\\Component\\Content\\Site\\Helper\\AssociationHelper`, causing associated translations to be silently omitted while the exception-safe article page continued rendering.
- Corrected the class-name string to exactly one leading namespace separator. Added a regression assertion against the exact assignment in the article-template integration contract so the issue cannot regress behind a generic `AssociationHelper` substring check.
- The shared article route adapter, Joomla association route map, hreflang URL validation, and article rendering behavior are otherwise unchanged. This is a source-level correction; Joomla 6.1.2 live association data and browser output still require installation/runtime verification.
- Full cumulative tree guard, CI validation, installer rebuild and publication read-back are required for this source change.


## Latest verified checkpoint — 2027-01-01 (installer batch42)
- Source correction commit: `7918df8f560fd88178da4e457b92d4d553cee63a`; Actions run `53134451068` passed all source validation and installer/source archive build steps. Publication commit: `938c9003d5a4f12fd0aaad2ba5ee6912fb3710cd`.
- Current installer artifact: `releases/tpl_ourspace_0.2.6_batch42.zip`, 47,632 bytes. SHA-256 sidecar value: `491dcba2760c41754b948d42817fc30c51d60e1c2c1554620c807ca15f7af09a` (sidecar read back; binary not independently re-hashed).
- Current source snapshot: `releases/OurSpace_Cassiopeia_Child_Source_Snapshot_2027-01-01_batch42.tar.gz`, 167,764 bytes. SHA-256 sidecar value: `ccfe7636e14f128bb349311f58b3e6a541cd83c4c8bfac58eb61a0178c138e28` (sidecar read back; archive not independently re-hashed).
- The Joomla 6.1.2 native category pagination/language routing source audit found no reason to override Joomla's category or pagination implementation. Live URL and content-filter verification remains outstanding.
- No live Joomla 6.1.2 installation, production database, browser, visual, assistive-technology, or deployment acceptance is claimed.


## 2027-01-01 — article navigation language-tag correction
- Corrected a mismatch between article route validation and adjacent/related article lookup: navigation now accepts the same valid BCP-47-style Joomla language tags as the route adapter, rather than only `xx-YY` tags.
- Regression coverage includes script tags, multi-subtag tags, numeric region tags, normal Joomla tags, and malformed inputs. The helper preserves the supplied tag in both article and category SQL language predicates.
- Runtime verification against the deployed Joomla 6.1.2 language configuration and actual multilingual article records remains outstanding.
