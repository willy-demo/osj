## 2027-01-02 — A站源码与模板安装清单复核（仅审计，无线上改动）
- 目标范围：A站 `space.xo.je` / `willy-demo/osj` 的当前 `source/` 树；未读取或修改 B 站文件。
- 重新读取 `source/templateDetails.xml`：当前源码明确为 `<inheritable>1</inheritable>` 与 `<parent>cassiopeia</parent>`，不是 `inheritable=0`。同时 `tests/validate.py` 已对这两个值设置硬性断言；因此当前 GitHub 源码中的该项是正确的。线上服务器是否已安装该最新包，不能由仓库状态推断。
- 核对 23 个 manifest positions 与 `index.php` 静态 `jdoc:include`；`tests/test_all_module_positions_preview.php` 对 23 个位置、`tp=1` 空位置预览、配对位置及 breadcrumbs 预览边界有显式回归检查。
- 核对 `index.php`：`tp=1` 会强制打开预览路径，不触发常规首页数据抓取；七个首页区域均有静态模块渲染点；`home-01/home-02` 单区显示使用自适应状态类；breadcrumbs 只在预览模式渲染。
- 读取 GitHub Actions：移动端分类列表修复测试提交 `c92a24d3c2f3593414e857eee92c10612aac2396` 的 run `53165412335` 已完成且 conclusion=success。随后发布提交 `3fe1b636763905299783f51fc3d8d926abb23fae` 更新了 batch42 归档与 checksum sidecar。
- 本次只完成源码审计和日志补记，没有生产代码变更、没有部署、没有声称 Joomla 6.1.2 实机/浏览器验收。
- 下一轮 A站开发继续做 Joomla 6.1.2 原生文章/分类/分页/语言切换 DOM 假设与响应式 CSS 的交叉审查；所有实际代码修复必须配套回归测试、完整 CI、安装包重建和 read-back。

## Current source-of-truth correction (2026-12-29, batch17)
- batch17 continues from the locally verified batch16 source tree; batch16 upstream archive SHA-256 was `d7ceb31d68e11daa9c6163960e85878c8f5a66b9fca4b98fe9e9721bb642eb21`.
- Current batch17 working tree: `/mnt/data/ourspace_batch17_work/ourspace_work/`.
- Library remains at batch15 as the last successfully read-back version; batch16 upload was throttled. batch17 has not been uploaded to Library.
- Do not use batch10 or stale workspace paths as the current baseline.

# Our Space Cassiopeia Child — persistent development log

This file is the handoff record for continuing work across ChatGPT conversation windows. The authoritative source is the sibling directory `ourspace_work/`; do not ask the user to upload the source ZIP again when this workspace is available.

## Current source of truth
- Workspace: `/mnt/data/ourspace_batch12_work/`
- Verified upstream source: user-provided `OurSpace_Cassiopeia_Child_Source_Snapshot_2026-12-28_batch12.tar(1).gz`
- Template: Joomla site Cassiopeia child (`ourspace`)
- Current template/asset registry version in source: `0.2.0` (development identifier only; not a release)
- User has no remaining upload quota. Continue from the saved workspace and this log.

## User operating requirements
1. Maintain this log and `DEVELOPMENT_STATUS.md` after meaningful development batches.
2. Save all source changes in `/mnt/data/ourspace_work/`; do not depend on the user to re-upload.
3. On a new conversation window, first inspect this log and the workspace, then continue from the last recorded task.
4. Make substantial, non-duplicative batches of real source changes. Do not send repetitive progress narration unless the user asks for a report.
5. Do not ask for online testing until local design/source work is complete.
6. Do not claim Joomla installation, browser, or visual tests that have not been run.
7. Final deliverable must be a complete Joomla-installable ZIP, not partial packages.

## 2026-12-26 — batch 1
- Restored source workspace from the uploaded development checkpoint.
- Fixed language keys, navigation landmark and conditional menu rendering, one-sided home feature classes, PHP output escaping, banner module chrome, asset manifest/media payload, and duplicate CSS declarations.
- Expanded `tests/validate.py`.
- Static validation passed.

## 2026-12-26 — batch 2
- Removed remaining CSS `:has()` dependency from hero styling.
- Fixed tablet header wrapping and added a 480px breakpoint.
- Converted directional layout rules to logical CSS properties for RTL support.
- Changed tablet sidebar order to show main content first.
- Improved active menu states, submenu focus, search controls, and content overflow resilience.
- Added bilingual template-configuration system-language strings.
- Expanded validator responsive/layout checks.
- Static validation passed after changes.

## Next development queue
1. Continue checking native Joomla 6 component markup assumptions and style coverage for article detail, category blog/list, pagination, finder, and language switcher output.
2. Review all template CSS for overflow, stacking contexts, hero image behavior, RTL consistency, and breakpoint conflicts.
3. Review PHP template entry points for Joomla 6 compatibility, correct asset registration, module output conditions, and semantic/accessibility edge cases.
4. Strengthen validator and add reproducible build/package checks.
5. Once all local source work and checks are complete, build the complete installable ZIP and separate source archive; only then hand off for the user's online Joomla 6.1.2 validation.

## Validation boundary
The local validator can establish source integrity and syntax only. It cannot prove Joomla runtime compatibility, real Web Asset Manager URL resolution, installed module markup, frontend appearance, keyboard behavior in a browser, or screen-reader behavior.

## 2026-12-26 — batch 3
- Fixed body component class generation to avoid `com-com_content` and similar duplicated prefixes.
- Corrected `home-03` through `home-07` to be independently full-width sections, matching the previously agreed module-position behavior.
- Added validator assertions for both contracts.
- Static validation passed.


## 2026-12-26 — batch 4
- Expanded native Joomla content presentation for article metadata, tags, previous/next page navigation, category list cards, Finder results, forms, validation feedback, and content links. These selectors are defensive styling assumptions and still require confirmation against the installed Joomla 6.1.2 DOM.
- Added bilingual language-switcher module styling within the existing `menu` position; preserved the agreed 23-position manifest without inventing a 24th position.
- Added forced-colors and print styles, including suppression of navigation/search/sidebar chrome for print output.
- Improved mobile navigation script event handling and breakpoint synchronization; retained graceful no-menu behavior and Escape focus restoration.
- Added a Node-based interaction test for navigation open/close, ARIA state, Escape, outside click, link click, desktop breakpoint reset, and no-menu fallback.
- Expanded the static validator with Web Asset Manager dependency-cycle detection, asset-name uniqueness, manifest/asset version parity, media-folder contract, bilingual module/content coverage, accessibility/print guards, and execution of the navigation interaction test.
- Validation: `python /mnt/data/ourspace_work/tests/validate.py` — PASS.
- Not tested: Joomla installation, live Joomla-generated module/component markup, actual browser rendering, responsive visual layout, or screen-reader behavior.

## 2026-12-26 — batch 5
- Replaced every `style="html5"` module-chrome reference with an explicit `style="ourspace"` chrome. This removes reliance on an assumed core chrome name and makes the `.moduletable` wrapper used by hero/region CSS part of the template source.
- Added `html/modules.php` with `modChrome_ourspace()`: stable `.moduletable` wrapper, module class suffix and title escaping, allowlisted heading tags, module ID metadata, and preserved Joomla-generated module content.
- Registered the `html` directory in the Joomla template install manifest.
- Added `tests/test_module_chrome.php` to exercise escaping, title output, safe heading-tag fallback, preservation of trusted module markup, empty-module suppression, and attribute-injection resistance.
- Expanded `tests/validate.py` to lint PHP recursively (including template chrome and tests), execute the module-chrome test, and verify that all statically rendered module positions have exactly one render point while breadcrumbs remains declared but unrendered. The five home-03..home-07 positions are verified through their single bounded PHP loop.
- Validation: `python /mnt/data/ourspace_work/tests/validate.py` — PASS.
- Not tested: actual Joomla module-chrome discovery/rendering on Joomla 6.1.2, installed template behavior, browser visuals, or live module output.

## 2026-12-26 — batch 6
- Audited the component-only rendering path and improved its accessibility: `component.php` now emits the same localized skip link as the full site shell, provides the matching `os-main` target and focus target, and adds sanitized component-option/view body classes for context-specific styling.
- Expanded Joomla native content styling for article title links and lead images, current category-blog BEM item wrappers, category child lists and pagination, Finder advanced filters/result URLs, disabled pagination states, responsive tables/audio/captions, component alerts, and Joomla form fieldsets/control/help text.
- Added visible keyboard focus styling for native component controls and anchor targets, without adding module positions or changing the established page architecture.
- Added `tests/test_component_shell.php`, an isolated PHP behavior test covering skip-link/landmark wiring, body-class sanitization against markup injection, and language output. Integrated it into the recursive validator.
- Extended validator assertions for the component shell and newly covered Joomla content structures.
- Validation: `python /mnt/data/ourspace_work/tests/validate.py` — PASS, including PHP syntax, navigation and module-chrome tests, new component-shell behavior test, asset/manifest/language checks, CSS balance/duplicate checks and responsive/content coverage.
- Not tested: actual Joomla 6.1.2 `tmpl=component` output, Joomla-generated DOM classes for all com_content/com_finder views, browser visuals, or assistive-technology behavior. These remain runtime/browser validation items.

## 2026-12-27 — Batch 6 checkpoint recovery and integration

- Identified the user-uploaded Batch 6 ZIP as the expected Cassiopeia child-template source checkpoint.
- Extracted it and verified all files listed in `SOURCE_INVENTORY.sha256` against their SHA-256 digests.
- Ran `python tests/validate.py`; it passed.
- Merged the verified source tree into the active workspace and preserved the current homepage progress note under `docs/`.
- Recorded missing homepage/article/language helper source files explicitly in `INTEGRATION_REPORT_2026-12-27.md`; status notes alone are not treated as source implementations.
- Joomla 6.1.2 runtime, live asset delivery, real routing/ACL behavior, browser verification and final release package remain unverified.

## 2026-12-27 — homepage data integration batch

### Source changes made
- Added `src/HomepageContent.php` as the actual homepage article data provider. It defines six editorial sections (`markets`, `investing`, `economy`, `companies`, `technology`, `insights`) and queries Joomla content/category/user tables by section alias.
- The query constrains article and category access levels to the current user's authorised view levels, accepts the active language and Joomla's `*` language, filters unpublished and expired content, sorts deterministically, and caps each result set.
- Normalises article rows into plain-text excerpts and safe site-relative intro-image paths; rejects external/scheme-based and traversal image paths.
- Integrated the provider into the existing `index.php`. On the homepage, a module assigned to a numbered position takes precedence; otherwise the category-driven section is rendered. Existing `home-01`/`home-02` ratio behavior remains in place. `home-07` remains a module-only extension point.
- Added `html/layouts/ourspace/homepage-sections.php` for semantic article cards and `media/css/homepage-content.css` for responsive card layouts.
- Registered the new stylesheet in `joomla.asset.json`, loaded it from `index.php`, included the `src` directory in the install manifest, and added English/Simplified Chinese section labels.
- Added `tests/test_homepage_content.php` with a fake database/query adapter to exercise query construction, language/access constraints, bounded results, route generation, normalisation, escaping and unsafe image rejection.
- Added `docs/HOMEPAGE_CONTENT_DATA.md` documenting data rules and runtime boundaries; expanded `tests/validate.py` to require and statically verify the integration.

### Verification actually run
- `php -l src/HomepageContent.php` — PASS.
- `php -l html/layouts/ourspace/homepage-sections.php` — PASS.
- `php -l index.php` — PASS.
- `php tests/test_homepage_content.php` — PASS, 27 assertions.
- `python tests/validate.py` — PASS, including recursive PHP lint, JavaScript checks, navigation/module chrome/component shell tests, homepage data test, XML/manifest/media checks, Web Asset Manager dependency checks, CSS checks, language parity and legacy-brand checks.

### Explicit limitations
- The database test uses a local fake database adapter; it does not connect to a Joomla database.
- No Joomla 6.1.2 runtime, route helper, template installation, browser, or Web Asset Manager delivery test was run.
- The six category aliases must match the actual category aliases in the user's bilingual Joomla site. No category records or aliases were changed.
- This batch is not a final installable release and no final installation ZIP was produced.

## 2026-12-27 — homepage section routing correction

### Source changes made
- Updated `src/HomepageContent.php` so each populated editorial section includes its category ID and a category URL generated through Joomla's Content `RouteHelper::getCategoryRoute()` and `Route::_()`.
- Updated `html/layouts/ourspace/homepage-sections.php` to consume the prebuilt category URL rather than manually constructing a category route.
- Rooted site-relative intro-image paths against `Joomla\\CMS\\Uri\\Uri::root(true)` during rendering, preventing nested-page relative URL resolution errors and preserving subdirectory installs.
- Extended the homepage data test with a category-route helper stub and assertions for section category ID and category URL.
- Updated the homepage data-layer documentation.

### Verification actually run
- `php -l src/HomepageContent.php` — PASS.
- `php -l html/layouts/ourspace/homepage-sections.php` — PASS.
- `php tests/test_homepage_content.php` — PASS, 29 assertions.
- `python3 tests/validate.py` — PASS.

### Boundaries
- Category routing is verified against a local stub, not the Joomla 6.1.2 runtime.
- The actual bilingual category association/alias resolver remains unimplemented; current section queries still use the configured canonical aliases.

## 2026-12-27 — multilingual homepage category association

### Source changes
- Updated `src/HomepageContent.php` so each editorial section can match its canonical category alias or a category explicitly associated through Joomla's `#__associations` table (`com_categories.item` context).
- Kept the outer query's category publication, com_content extension, access-level, and active-language/`*` predicates. Association membership alone does not grant visibility.
- Added fail-closed validation for canonical aliases before composing the SQL predicate.
- Expanded `tests/test_homepage_content.php` from 29 to 33 assertions to check association-table/context usage, retention of the active-language predicate, and rejection of invalid aliases.
- Added `docs/HOMEPAGE_MULTILINGUAL_CATEGORY_ASSOCIATIONS.md` with implementation details and runtime verification limits.

### Verification actually run
- `php -l src/HomepageContent.php` — PASS.
- `php -l tests/test_homepage_content.php` — PASS.
- `php tests/test_homepage_content.php` — PASS, 33 assertions.
- `python3 tests/validate.py` — PASS.

### Limits
- The test inspects SQL generated by a fake database adapter; no real Joomla database query was executed.
- Joomla 6.1.2 category association schema/runtime behavior and actual English/Chinese category routing remain to be verified on the installed site.
- No final installable package was produced; this checkpoint is a complete source backup of the current worktree, not a release installer.

## 2026-12-27 — Native Joomla language switcher integration

- Re-inspected the recovered working tree before changes. The tree contains the Batch 6 template shell, homepage provider/layout and existing regression suite; it does **not** contain the previously mentioned standalone `LanguageMenuResolver.php` or an override for `mod_languages`.
- Chose Joomla's native `mod_languages` as the single source of truth for menu/content associations and route generation rather than inventing a parallel association resolver or `Itemid` logic.
- Confirmed `index.php` already renders the `menu` position exactly once inside the primary navigation. Multiple modules assigned to that position are emitted by the same Joomla module include, so the native language-switcher module can be placed alongside the primary menu without adding a 24th template position or duplicating navigation markup.
- Existing desktop and responsive CSS already target `.os-header__navigation .mod-languages`.
- Added `docs/LANGUAGE_SWITCHER_INTEGRATION.md` with administrator configuration and explicit runtime-test boundaries.
- Added `tests/test_language_switcher_contract.php` and wired it into `tests/validate.py`.
- Runtime association resolution against Joomla 6.1.2 has not been executed; this batch only verifies the template integration contract.

## 2026-12-27 — article detail override and presentation integration

### Recovery and baseline
- Restored the authoritative source tree from the previously generated `...language-switcher.zip` checkpoint because the current container initially exposed only status/log files. Verified the ZIP with `unzip -t` before extraction.
- Confirmed the recovered checkpoint contains 49 ZIP entries, including 42 source/document/test files plus directory entries; the archive's source inventory was present and the existing full validator passed before article changes.
- Searched the persistent Library/conversation sources for the older separately reported `ArticleEnhancements.php`, `ArticlePresentation.php`, and article override files. No recoverable source artifact for that earlier implementation was found. The present article presentation helper and override below are newly implemented in this batch, not falsely described as recovered historical code.

### Source changes made
- Added `src/ArticlePresentation.php` with stable H2/H3 anchor generation, duplicate-ID handling, a table-of-contents data structure, multilingual reading-time tokenisation (including CJK characters), safe absolute HTTP(S) URL validation, and UTF-8-safe excerpts when mbstring is unavailable.
- Added `html/com_content/article/default.php` as the Joomla article layout override. It displays article title, category, author, created/modified dates, estimated reading time and optional source attribution from custom fields (`source`/`source_name`, `source_url`). Existing Joomla article display flags for author/date/category are respected when present.
- Preserved Joomla article plugin event output for `afterDisplayTitle`, `beforeDisplayContent`, and `afterDisplayContent`.
- Added canonical URL, description, Open Graph, Twitter Card metadata and schema.org Article JSON-LD. JSON-LD uses JSON_HEX flags. Canonical routing uses Joomla Content RouteHelper when available, with a component-route fallback.
- Added article share links, copy-link and print controls; created `media/js/article-enhancements.js` with Clipboard API and fallback behavior.
- Added `media/css/article-enhancements.css` for article metadata, hero image/caption, toolbar, TOC, body typography, responsive layout and print behavior.
- Registered the article CSS and JS as distinct Web Asset Manager names and load them conditionally for `com_content` article views in `index.php`.
- Added bilingual article UI language keys, `docs/ARTICLE_DETAIL_INTEGRATION.md`, PHP helper tests, and an article override integration-contract test. Updated `tests/validate.py` to require and execute the new tests.

### Verification actually run
- `php -l src/ArticlePresentation.php` — PASS.
- `php -l html/com_content/article/default.php` — PASS.
- `php tests/test_article_presentation.php` — PASS, 21 assertions.
- `php tests/test_article_override_contract.php` — PASS, 12 assertions.
- Existing homepage data test — PASS, 33 assertions.
- Native language-switcher contract — PASS, 8 assertions.
- Component shell test — PASS, 5 assertions.
- Module chrome behavior test — PASS.
- Navigation behavior test under Node — PASS.
- `python3 tests/validate.py` — PASS, including recursive PHP lint, JavaScript syntax, XML/manifest, 23 module positions, all asset targets/dependencies, language-key parity, CSS checks, prior integration tests and new article tests.

### Explicit limits
- No Joomla 6.1.2 runtime or real article view was executed. RouteHelper discovery/behavior, Joomla document metadata serialization, custom-field hydration, content plugin event objects, template override discovery, actual module associations and installed asset URLs remain runtime-unverified.
- Source attribution only displays if the site defines the documented custom fields; this batch does not create Joomla custom-field definitions.
- Related articles, previous/next article links, image gallery/lightbox, tag rendering and live browser interaction remain outstanding.
- This is a development checkpoint, not the final installable release.
- Final checkpoint round-trip verification: extracted the generated ZIP into a clean verification directory, checked all 42 entries in `SOURCE_INVENTORY.sha256`, and reran `python3 tests/validate.py` from the extracted archive — PASS.

## 2026-12-27 — article media and content-discovery integration

### Recovery
- The user supplied the current `article-detail` development checkpoint in this conversation. The archive passed `unzip -t` and was extracted to `/mnt/data/ourspace_work/`; the source tree and previous regression tests were inspected before modification.
- This confirms the checkpoint contains the earlier article presentation/SEO/TOC/share implementation, but does not contain a second-batch related-article or previous/next implementation. No such completion is claimed here.

### Source changes made in this batch
- Added a native `<dialog>` image viewer to `media/js/article-enhancements.js`, limited to article-body images. It supports image-link detection, captions, previous/next navigation, left/right keyboard input, Escape via native dialog behavior, accessible labels, keyboard activation, and focus restoration.
- Added localized gallery labels to both frontend language files and passed them to the article-body element through escaped data attributes.
- Added Joomla-native tag rendering using `Joomla\\CMS\\Layout\\LayoutHelper::render('joomla.content.tags', ...)`, guarded by the presence of Joomla's hydrated `itemTags` collection.
- Extended article gallery styles for responsive image sizing, modal backdrop, controls, focus visibility and reduced motion.
- Expanded native Joomla category blog/list and Finder search result styling without replacing Joomla's core layouts or query models.
- Extended the article override contract test to cover tags, gallery accessibility/keyboard contracts and category/Finder page styling.

### Verification actually run
- `php -l html/com_content/article/default.php` — PASS.
- `php -l tests/test_article_override_contract.php` — PASS.
- `php tests/test_article_override_contract.php` — PASS, 18 assertions.
- `node --check media/js/article-enhancements.js` — PASS.
- `python3 tests/validate.py` — PASS, including recursive PHP/JS syntax, manifest/assets, all prior regression tests, CSS duplicate/balance checks, language parity and the expanded article contract.

### Remaining work / boundaries
- No browser, mobile Safari, keyboard-only or screen-reader run was possible; the image viewer remains statically verified, not runtime verified.
- Joomla 6.1.2 native tag hydration and `LayoutHelper` output remain unverified on the live site.
- Article related-content and previous/next navigation are not present in the recovered source and remain outstanding; do not treat the prior conversational claim as source evidence.
- Joomla category/Finder page styling is based on existing native selectors and still needs actual rendered-DOM review.
- No installation package was generated; the user requested phase-based packaging rather than a ZIP on every turn.

## 2026-12-27 — related and adjacent article navigation

### Source changes
- Added `src/ArticleNavigation.php` with a reusable Joomla database query provider for same-category related articles and immediate previous/next neighbours.
- Eligibility checks include published article/category states, article/category view access, active language plus language-neutral `*` content, and publish-up/publish-down windows.
- Adjacent ordering uses `(created, id)` as a deterministic tuple; related items are newest-first and exclude the current article.
- Integrated the provider into the article override with exception isolation, Joomla Content RouteHelper URLs and a component-route fallback.
- Added bilingual previous/next/related labels and responsive presentation styles.
- Extended article integration-contract coverage and the full validator's required source inventory.

### Verification boundary
- Local PHP lint and static contract tests validate source syntax and required query/rendering contracts.
- The query has not been run against the live Joomla database; actual Joomla 6.1.2 route helper behavior, SQL portability, category access/language semantics and frontend DOM still require runtime verification.
- Historical status at this checkpoint: related ranking used same-category recency. Superseded by the later tag-aware related-article batch.

## 2026-12-27 — related article card refinement and query regression coverage

### Implemented
- Extended the related-article query to select Joomla's standard `images` JSON field.
- Enhanced related cards with optional intro/full-text thumbnail, escaped 150-character plain-text excerpt, category label and title.
- Added fixed 16:9 thumbnail presentation, lazy loading, decorative image alt text, and visible keyboard focus styling.
- Added `tests/test_article_navigation.php` with a fluent fake database/query builder. It exercises invalid-input fail-closed behavior, integer-normalised access levels, active and `*` language eligibility, publication windows, same-category scoping, current-article exclusion, bounded result count, selected image metadata, and stable date/ID ordering.
- Wired the navigation test into the full validator and documented its verification boundary.

### Verification actually run
- `php -l src/ArticleNavigation.php` — PASS.
- `php -l html/com_content/article/default.php` — PASS.
- `php -l tests/test_article_override_contract.php` — PASS.
- `php -l tests/test_article_navigation.php` — PASS.
- `php tests/test_article_override_contract.php` — PASS, 28 assertions.
- `php tests/test_article_navigation.php` — PASS, 15 assertions.
- `python3 tests/validate.py` — PASS.

### Explicit limits
- Fake database tests inspect query construction and return-path handling; they do not prove MariaDB/MySQL execution or Joomla 6.1.2 runtime behavior.
- Historical status at this checkpoint: related ranking remained same-category recency. Superseded by the later tag-aware related-article batch.
- Actual browser/mobile rendering and Joomla route generation remain unverified.


## 2026-12-27 — tag-aware related article ranking

### Implemented
- Extended the related article provider with an optional, integer-normalised set of current article tag IDs.
- Added a grouped `#__contentitem_tag_map` derived-table join for `com_content.article`; distinct matching tags are counted so multiple shared tags do not duplicate article cards.
- Related articles now rank by shared-tag count descending, then creation date and ID descending. Articles without tags keep the original recency order and avoid the additional join.
- Passed the current article's hydrated Joomla tag IDs into the provider.
- Expanded the navigation regression test for deduplicated tag IDs, relevance ordering and the no-tag fallback.

### Verification actually run
- `php -l src/ArticleNavigation.php` — PASS.
- `php -l html/com_content/article/default.php` — PASS.
- `php tests/test_article_navigation.php` — PASS, 19 assertions.
- `php tests/test_article_override_contract.php` — PASS, 28 assertions.
- `python3 tests/validate.py` — PASS.

### Verification boundary
- The fake database verifies query construction, not MariaDB/MySQL execution. Joomla 6.1.2 tag hydration and the derived-table query remain unverified on the target installation.


## 2026-12-27 — article media path validation hardening

### Issue found during source audit
- The related-card thumbnail path used a malformed inline PCRE character class. PHP syntax lint did not detect the runtime regex compilation warning, so the related image branch could fail when rendering cards.
- Hero and related images also had separate path checks, increasing the chance of inconsistent handling.

### Implemented
- Added `OurSpaceArticlePresentation::safeMediaPath()` as a shared local-media path validator.
- Replaced both hero-image and related-card inline checks with the shared helper.
- Rejected external/protocol-relative paths, control characters, backslashes, literal traversal, and percent-encoded traversal segments.
- Added regression assertions and documented the helper's scope.

### Verification
- Article presentation helper test: 29 assertions PASS, with no PCRE warnings.
- Article override contract test: 30 assertions PASS.
- Full project validator and source checksum verification: pending final run for this batch.

### Final verification addendum
- Article helper: 29 assertions PASS, no runtime PCRE warnings.
- Article override contract: 30 assertions PASS.
- Article navigation: 19 assertions PASS.
- `python3 tests/validate.py`: PASS.
- All 43 source/document/test files in `SOURCE_INVENTORY.sha256`: PASS.
- Repacked source snapshot extracted into a clean directory; checksum, full validator and focused article tests all passed again.
- No Joomla runtime or browser test was performed.


## 2026-12-27 — Smart Search clear-query progressive enhancement

- Added a localized clear button to Joomla Finder search fields without altering the native search request or form submission.
- Added Finder-only asset registration/loading, responsive styling, keyboard focus treatment and a 6-assertion DOM test-double suite.
- Documented supported selectors and the runtime-verification boundary in `docs/CONTENT_DISCOVERY_INTEGRATION.md`.
- Full validator and all focused regression suites passed. Actual Joomla/Finder browser DOM remains unverified.

## 2026-12-27 — category lead-story and discovery-page hierarchy (batch 6)

### Implemented
- Promoted the first Joomla native category blog item to a full-width lead story with a wider image crop and stronger headline hierarchy; the remaining items preserve the existing two-column listing.
- Added responsive fallback to 16:9 lead imagery on narrow screens.
- Styled native child-category links as wrapping editorial chips without changing their Joomla-generated routes.
- Improved Finder result title/description measure and query-term emphasis styling.
- Added reduced-motion handling and a focused content-presentation contract test; registered it in the full validator.

### Verification boundary
- CSS contract and static validation can confirm selectors and responsive rules, but actual Joomla 6.1.2 category/Finder markup, visual balance with real content, and keyboard/screen-reader behavior still require browser testing.

## 2026-12-27 — homepage data-query gating and integration performance pass

### Implemented
- Audited the template entry point's homepage data-loading path.
- Found that the homepage provider was queried on every homepage request, including configurations where all six data-driven slots (`home-01`–`home-06`) were already supplied by Joomla modules and therefore would never display provider output.
- Added a module-precedence gate: the homepage provider is loaded and queried only when the homepage has at least one data-driven slot without a published module.
- Kept `home-07` module-only, matching the agreed position contract.
- Preserved exception isolation so an unavailable provider does not prevent the page shell from rendering.
- Added `tests/test_homepage_data_loading_contract.php` and registered it in the full validator.

### Verification
- Homepage data-loading contract: 5 checks PASS.
- Full validator, recursive PHP/JS syntax and all registered regression suites: PASS.
- SHA-256 inventory refreshed and checked after the change.

### Boundary
- This is a source-level performance improvement. Query counts and rendered output still need confirmation on Joomla 6.1.2 with the actual published module configuration.

## 2026-12-27 — component-only asset parity and conditional loading audit

### Issue found
- The Joomla component-only shell (`tmpl=component`) rendered the same article override/Finder component output but did not register the article enhancement stylesheet/script or Finder clear-query enhancement.
- Finder's clear button also relied on a localized `data-os-search-clear` attribute that existed on the main shell but was absent from the component-only shell, causing the fallback English label to appear on Chinese component views.
- The article enhancement script declared the global navigation script as a dependency even though it has no navigation dependency; this unnecessarily loaded navigation code in component-only article views.

### Implemented
- Added article and Finder asset conditions to `component.php`, matching the main shell's component/view checks.
- Added the localized Finder clear-label data attribute to the component-only document root.
- Removed the unused homepage stylesheet and global navigation dependency from the component-only asset path; the article script is now dependency-free.
- Added regression checks for the component-only shell and extended the full validator to enforce conditional asset registration and localized Finder label parity.

### Verification actually run
- `php -l component.php` — PASS.
- `php -l tests/test_component_shell.php` — PASS.
- `php tests/test_component_shell.php` — PASS, 7 assertions.
- `php tests/test_article_override_contract.php` — PASS, 30 assertions.
- `python3 tests/validate.py` — PASS.

### Verification boundary
- These are source-level and isolated contract tests. Joomla's actual `tmpl=component` request dispatch, Web Asset Manager output and rendered browser behavior still require Joomla 6.1.2 runtime testing.

## 2026-12-27 — homepage stylesheet isolation and asset graph correction (batch 10)

### Audit finding
- The full template shell registered `template.ourspace.homepage` unconditionally, so category, article, search and other non-homepage requests downloaded homepage-only CSS.
- The responsive stylesheet also declared a dependency on the homepage stylesheet, which forced that asset into the graph even if the direct registration were removed.

### Implemented
- Resolve the active/default menu item and homepage state before registering page assets.
- Register `homepage-content.css` only for the active default homepage.
- Correct the responsive stylesheet dependency to the shared content stylesheet rather than the homepage-only stylesheet.
- Preserve conditional article and Finder assets and keep the component-only shell free of homepage CSS.
- Added `tests/test_asset_loading_contract.php` with eight assertions and registered it in the full validator.

### Verification actually run
- `php -l index.php` — PASS.
- `php -l tests/test_asset_loading_contract.php` — PASS.
- `php tests/test_asset_loading_contract.php` — PASS, 8 assertions.
- `python3 tests/validate.py` — PASS, including recursive PHP/JS syntax and registered regression suites.

### Verification boundary
- The asset contract validates source registration and dependency topology. Actual Joomla 6.1.2 Web Asset Manager output, HTTP request count, caching and browser network waterfall remain unverified.


## 2026-12-28 — recovery, audit corrections and hreflang implementation

### Recovery boundary
- The previous runtime worktree did not exist at the start of this window.
- Restored the latest Library baseline (`batch10`) without representing it as containing later, unpersisted audit edits. Reconstructed only the post-checkpoint changes explicitly described in the prior handoff; unknown intervening edits remain unrecoverable from current evidence.

### Implemented
- Restored HomepageContent safe media path helper and unified homepage image normalization.
- Hardened ArticlePresentation safe media path handling to three bounded decoding passes; fixed one-backslash rejection and encoded slash/backslash/control-character checks.
- Added strict article SQL datetime validator and applied it consistently to publication/modified metadata, JSON-LD and visible dates.
- Added Joomla native article-association hreflang integration. Uses `AssociationHelper::getAssociations($id, 'article')` route map, rejects current/wildcard/duplicate language tags and cross-origin/out-of-installation-path URLs.
- Changed homepage and article-navigation publish window comparisons to use the Joomla UTC application clock; updated index to pass `Factory::getDate('now', 'UTC')->toSql()` and canonical language tag.
- Set Cassiopeia child manifest `inheritable=0`.
- Added hreflang documentation and updated validator/test coverage.

### Verification
- All PHP tests executed individually; all passed.
- JavaScript tests executed individually; all passed.
- `python3 tests/validate.py` — PASS.
- Detailed assertion counts and remaining verification boundaries are in `AUDIT_REPORT_2026-12-28.md`.

### Not completed
- No Joomla runtime/browser/database test, no final install ZIP, and no current Library sync. Do not mark these complete until actual evidence exists.


### Follow-up hardening in the same development batch
- Added same-origin canonical URL validation with installation-subdirectory enforcement, query preservation, fragment removal, and bounded encoded path-traversal checks.
- Added equivalent encoded traversal/control-character rejection to hreflang routes and strict BCP-47-like language-tag validation.
- Added homepage SQL date validation so Joomla zero/malformed dates do not leak into visible homepage timestamps.
- Made homepage excerpt truncation UTF-8 safe when `mbstring` is unavailable.
- Added corresponding regression assertions; final focused counts: article presentation 50, article language alternates 13, homepage content 51, article override contract 35.

- Homepage ordering now uses `publish_up` when valid and falls back to `created` for null/zero `publish_up` values, preventing immediately published articles from being sorted as oldest. Added a query-contract assertion.


## 2026-12-28 — article discovery eligibility hardening

### Source change
- Updated `src/ArticleNavigation.php` shared base query to require `c.extension = 'com_content'`. Joomla's `#__categories` table is shared across extensions; the prior query constrained publication, language and access but did not explicitly constrain the category extension.
- Added a regression assertion in `tests/test_article_navigation.php`.
- Corrected stale chronological status statements in `DEVELOPMENT_STATUS.md` and this log so earlier category-recency-only descriptions are clearly marked historical and superseded by the later tag-aware ranking implementation.

### Verification
- `php -l src/ArticleNavigation.php` — PASS.
- `php -l tests/test_article_navigation.php` — PASS.
- `php tests/test_article_navigation.php` — PASS, 20 assertions.
- All PHP suites and JavaScript suites — PASS.
- `python3 tests/validate.py` — PASS.
- SHA-256 inventory regenerated; 54 files verify.

### Limits
- The navigation SQL remains validated by the local fake database/query adapter only; it has not been executed against the live Joomla 6.1.2 database.
- No browser, accessibility technology, Joomla installation, or production runtime test was performed.


## 2026-12-29 — batch13 (verified batch12 continuation)
- Recovered the user-provided batch12 archive; its SHA-256 exactly matches the previously recorded digest `d7b7e1578a1b914e8ada5e567baaca39df72485439a7f1050bb797faeae055f7`.
- Extracted all source files and verified every one of the 54 entries in `SOURCE_INVENTORY.sha256`; no inventory mismatches.
- Hardened `src/ArticleLanguageAlternates.php`: both public hreflang APIs now share a strict same-site URL validator, including origin/port, HTTP(S), installation path, bounded decoding against traversal and encoded separators, control/backslash and credential rejection. Fragments are stripped; Joomla query routes remain supported.
- Added regression tests covering encoded/triple-encoded traversal, encoded separators, malformed language tags, sibling-path prefix confusion, and fragments. Hreflang tests increased to 22 assertions.
- Full validator, all PHP suites, and both JavaScript suites pass.
- No Joomla runtime, production database, browser, or deployed-site tests were run.


## 2026-12-29 — batch14 path-validation hardening

### Implemented
- Extended bounded percent-decoding checks in `ArticlePresentation::safeCanonicalUrl()`, `ArticlePresentation::safeMediaPath()`, `ArticleLanguageAlternates::safeSameSiteUrl()`, and `HomepageContent::safeMediaPath()` from three to eight passes.
- Added a fail-closed check for residual percent-encoded dot, slash, backslash and control octets after the decode bound. This closes the gap where a path with more encoding layers than the previous bound could remain partially encoded and pass validation.
- Added deep-encoding regression cases to article media, homepage media and both hreflang APIs.

### Verification actually run
- `python3 tests/validate.py` — PASS.
- All PHP suites — PASS; hreflang 24 assertions, article presentation 51 assertions, homepage content 53 assertions.
- `node tests/test_navigation.js` — PASS.
- `node tests/test_content_enhancements.js` — PASS, 6 assertions.
- Source inventory regeneration and clean-archive round-trip are part of the batch14 handoff process.

### Verification boundary
- These are local unit/contract checks. Joomla 6.1.2 runtime, live database, browser, production hosting and deployed-site behavior remain unverified.


## 2026-12-29 — batch15 article-navigation clock validation

### Implemented
- Hardened `OurSpaceArticleNavigation::fetch()` against malformed caller-supplied SQL clock values. The provider now accepts only a real UTC SQL datetime with a valid calendar date and time; impossible values, zero dates and malformed strings are replaced with a valid UTC clock before publication-window predicates are built.
- Added a focused regression test using an impossible date/time (`2026-02-31 25:61:61`) and verified the generated publication predicate receives a valid SQL datetime.
- Hardened `ArticlePresentation::safeHttpUrl()` for custom source-attribution URLs: validate DNS-label/IP host syntax and reject empty DNS labels, malformed hosts, and ports outside 1–65535 while retaining valid bracketed IPv6 URLs.

### Verification actually run
- `php -l src/ArticleNavigation.php` — PASS.
- `php -l tests/test_article_navigation.php` — PASS.
- `php tests/test_article_navigation.php` — PASS, 21 assertions.
- `php tests/test_article_presentation.php` — PASS, 56 assertions.
- Full validator, all PHP tests and both JavaScript suites — PASS (see batch15 handoff).

### Verification boundary
- This protects the provider's input contract but does not prove the SQL against Joomla 6.1.2 or a production database. No live Joomla, browser, deployment or visual test was performed.

## 2026-12-29 — batch16: strict homepage publication clock
- Restored the authoritative batch15 archive from `/OurSpace Development/` as raw bytes; its SHA-256 matched `99b8d0b62457854d09728019dbdd70fcb48a8fb796fa65b2b1a1b53f361db853` and all 55 upstream inventory entries passed.
- Found a consistency gap: `ArticleNavigation` rejected impossible SQL datetimes, but `HomepageContent::fetch()` accepted any value matching the datetime string shape (for example `2026-02-30 12:00:00`). Such a value could distort homepage publish-window filtering.
- Added `OurSpaceHomepageContent::normaliseSqlDateTime()` to validate real UTC calendar/time values, reject zero/malformed/impossible dates, and fall back to a valid UTC clock. Homepage SQL now uses this normalised value.
- Added regression coverage for valid time, impossible day/month, out-of-range hour, zero date and malformed text; each case also verifies the actual query receives the validated clock.
- Homepage content suite now passes 64 assertions.
- Full local validator and all PHP/JavaScript suites are recorded below after execution.
- Not tested: Joomla 6.1.2 runtime, live database, browser visuals/accessibility, or deployed site.


## 2026-12-29 — batch17: database null-date consistency and navigation date integrity

### Implemented
- `src/HomepageContent.php`: homepage publication-expiry filtering and `publish_up` ordering now use the active Joomla database driver's `getNullDate()` sentinel instead of hard-coding `0000-00-00 00:00:00`. This aligns homepage query semantics with Joomla's database abstraction and with `ArticleNavigation`. A fallback is retained only for compatible test doubles/drivers that do not expose the method.
- `src/ArticleNavigation.php`: after loading the current article's stored `created` value, the provider now validates it as a real calendar/time SQL datetime before using it in previous/next tuple comparisons. Zero, malformed and impossible dates keep related results but suppress unreliable chronological neighbours.
- Tests now cover a non-MySQL null-date sentinel and malformed/zero current article creation dates.

### Verification actually run
- Every `tests/test_*.php` suite — PASS; article navigation 24 assertions, homepage content 66 assertions.
- `node tests/test_navigation.js` — PASS.
- `node tests/test_content_enhancements.js` — PASS, 6 assertions.
- `python3 tests/validate.py` — PASS.

### Verification boundary
- SQL remains verified through local fake database/query adapters, not a live Joomla 6.1.2 database. No Joomla runtime, production hosting, browser visual, responsive, keyboard or screen-reader test was performed.

## 2026-12-29 — batch18: centralise all template date handling on Joomla Date
- Replaced feature-specific PHP `DateTimeImmutable` parsing and `gmdate()` fallback logic in homepage content, article navigation, and article presentation with one `OurSpaceDateTime` boundary (`src/DateTime.php`).
- The shared boundary generates UTC SQL clocks using `Factory::getDate('now', 'UTC')->toSql()`, parses stored SQL dates using `Factory::getDate($value, 'UTC')`, and verifies a round-trip format to reject impossible calendar/time values.
- The shared boundary obtains the active database driver's `getNullDate()` for display validation; homepage SQL and article-neighbour comparisons use that same driver sentinel. Removed the hard-coded null-date fallback from the homepage provider.
- Updated homepage and article-navigation entry points to use the shared clock method. Human-readable article dates continue through Joomla's own `Factory::getDate(...)->format(...)` and Joomla language date-format strings.
- Added `tests/test_datetime.php` (8 assertions), a test-only Joomla Date adapter, custom database-null-date display tests, and validator guards prohibiting parallel native PHP date conversion in template source.
- Verification: all PHP test files PASS; article presentation 57 assertions; homepage content 67; article navigation 24; Joomla date boundary 8; both JS suites PASS; `python3 tests/validate.py` PASS.
- Runtime boundary: Joomla 6.1.2, the live production database driver, and rendered timezone behavior remain unverified. This batch is a source-level unification, not a claim of live-site validation.

## 2026-12-29 — batch19: Joomla native article route consistency

### Audit finding
- Homepage article cards already called Joomla's `Content RouteHelper` with an `id:alias`, category ID and language.
- Related/previous/next article links called the same helper with an integer ID only. Their exception fallback dropped category and language context entirely. This created inconsistent routing inputs and could produce different menu/SEF resolution across page components.

### Changes
- Added `src/ArticleRoutes.php` as a shared route adapter.
- Adapter normalises object/array records, requires a positive article ID, validates Joomla content language tags, and passes `id:alias`, category ID and language to the native Joomla route helper.
- If the native helper throws or returns an empty route, the adapter builds a complete non-SEF `com_content` query retaining article ID, category ID and valid language. Invalid IDs fail closed.
- Homepage cards and article detail related/adjacent links now use the same adapter before `Route::_()`.
- Added `docs/JOOMLA_ROUTING_BOUNDARY.md` to document native route and Itemid responsibilities. The template does not invent Itemid values; Joomla's router remains responsible for menu context and SEF conversion.
- Added six route-adapter assertions and extended homepage/article call-site contracts.

### Verification
- All PHP test suites PASS; article route adapter: 6 assertions; article override contract: 37; homepage data contract: 6.
- Both JavaScript suites PASS; content enhancement: 6 assertions.
- `python3 tests/validate.py` PASS, including recursive syntax, manifest and source-contract checks.
- Live Joomla 6.1.2 menu/SEF/Itemid resolution remains unverified; no production site/browser test was performed.


## 2026-12-29 — batch20: canonical article URL uses the shared Joomla route boundary

### Audit finding
- After batch19 unified homepage and article-card navigation inputs, the article detail canonical URL still called Joomla `RouteHelper::getArticleRoute()` directly with an integer article ID. It omitted the alias, so canonical metadata and visible article links were not using identical route inputs.

### Changes
- Updated `html/com_content/article/default.php` to construct one `$getArticleRoute` callback through `OurSpaceArticleRoutes::articleRoute()`.
- Canonical URL generation now uses the shared adapter with `id:alias`, category ID and language, followed by Joomla `Route::_()` and the existing same-origin canonical URL validator.
- Reused the same callback for previous/next and related article links; removed the duplicate route-helper closure.
- Updated `docs/JOOMLA_ROUTING_BOUNDARY.md` to make canonical URL parity an explicit rule.
- Extended the article override contract to assert canonical URL adoption of the shared route boundary and consistent route arguments.

### Verification
- `php -l html/com_content/article/default.php` — PASS.
- `php -l tests/test_article_override_contract.php` — PASS.
- `php tests/test_article_routes.php` — PASS, 6 assertions.
- `php tests/test_article_override_contract.php` — PASS, 39 assertions.
- `python3 tests/validate.py` — PASS.
- All individual PHP test files and both JavaScript suites are run again in the batch20 full verification below.

### Verification boundary
- This proves source-level route input consistency and contract behavior. It does not prove Joomla 6.1.2's actual canonical URL, menu Itemid selection, SEF output, or translated-category routing on the production site.


## 2026-12-29 — batch21: preserve valid Joomla language tags in article routes

### Audit finding
- The shared article route adapter accepted only `xx-YY` language tags. That is narrower than the language-tag format already accepted by the hreflang validator and can silently replace valid custom Joomla content-language tags (for example `zh-Hans`, `sr-Latn-RS`, or `es-419`) with `*`.
- This created a route-context mismatch: article associations could be correctly resolved by Joomla, but the shared route adapter could discard the associated article's valid language when constructing its route.

### Changes
- Expanded `OurSpaceArticleRoutes` language validation to accept two- or three-letter primary subtags followed by valid-length alphanumeric subtags, while continuing to reject malformed separators, whitespace, script injection, and other invalid values.
- Valid language tags are passed unchanged to Joomla's native `RouteHelper`; the non-SEF fallback URL-encodes the validated language value.
- Added regression tests for `zh-Hans`, `sr-Latn-RS`, `es-419`, and `en-GB`, plus malformed/injection-like tags.
- Updated `docs/JOOMLA_ROUTING_BOUNDARY.md` with the accepted language-tag contract.

### Verification
- `php -l src/ArticleRoutes.php` — PASS.
- `php -l tests/test_article_routes.php` — PASS.
- `php tests/test_article_routes.php` — PASS, 15 assertions.
- Full PHP/JS/static verification and clean-extraction checks recorded in the batch21 handoff after execution.

### Verification boundary
- This closes a source-level validation mismatch. It does not prove that custom content-language tags are installed/configured on the live Joomla site or that Joomla 6.1.2 generates the expected translated menu/SEF route at runtime.

### Full batch21 verification actually run
- Every `tests/test_*.php` file executed individually — PASS.
- Article language alternates: 24 assertions; article navigation: 24; article override contract: 39; article presentation: 57; article routes: 15; homepage content: 67; Joomla Date boundary: 8.
- Asset loading contract: 8 checks; component shell: 7 assertions; content presentation contract: 15 checks; homepage data-loading contract: 6 checks; language switcher contract: 8 assertions; module chrome: PASS.
- `node tests/test_navigation.js` — PASS.
- `node tests/test_content_enhancements.js` — PASS, 6 assertions.
- `python3 tests/validate.py` — PASS.
- Refreshed 62-entry `SOURCE_INVENTORY.sha256`; after packaging, extracted the archive into a clean directory, verified all 62 entries, and repeated the full validator, PHP suite, and JavaScript suites — PASS.
- Library upload of batch21 archive, handoff and SHA sidecar was attempted; all three were rejected with `throttled`. No cross-window persistence claim is made.


## 2026-12-29 — batch22: resolve translated homepage categories independently of article rows

### Audit finding
- Homepage section `category_id` and `category_url` were derived from the first successfully normalised article. A valid translated category with no currently published/accessible articles therefore lost its “View all” route.
- Category resolution also needed a stricter anchor: a same-alias category in another language must not be allowed to select an unrelated association group.

### Changes
- Added `OurSpaceHomepageContent::resolveCategoryId()` to resolve the category row directly through Joomla's `#__associations` table and `com_categories.item` context, independently of article rows.
- The association anchor is restricted to the stable canonical English taxonomy (`en-GB` or `*`) and `extension = com_content`; no translated alias is guessed.
- The resolved category must itself be published, belong to `com_content`, be accessible to the current user's view levels, and match the active language or `*`. Exact-language rows take precedence over wildcard fallback.
- Category routes continue through Joomla's native `ContentRouteHelper::getCategoryRoute()` and `Route::_()`; no template-generated `Itemid` is introduced.
- A valid empty category now retains its category route. Missing/unpublished/inaccessible/wrong-extension/unassociated categories fail closed with no route.
- Expanded `tests/test_homepage_content.php` to 82 assertions and documented the resolution contract in `docs/HOMEPAGE_MULTILINGUAL_CATEGORY_ASSOCIATIONS.md`.

### Verification
- Every `tests/test_*.php` file — PASS.
- Homepage content: 82 assertions; article routes: 15; language alternates: 24; navigation: 24; article override: 39; article presentation: 57; Joomla Date boundary: 8.
- Both JavaScript suites — PASS; content enhancement: 6 assertions.
- `python3 tests/validate.py` — PASS.
- Fake database tests validate generated SQL predicates and simulated category IDs; no live Joomla database query was executed.

### Verification boundary
- Actual Joomla 6.1.2 `#__associations` data, database-driver SQL execution, translated category menu `Itemid`, SEF output and browser behavior remain unverified.
- batch21 could not be uploaded to Library because of upload throttling. batch22 remains local until Library upload and raw-byte readback can be completed.

## 2026-12-31 — batch23: audit Joomla native language-switch routing precedence

### Audit finding
- The existing integration documented that `mod_languages` owns routing, but it did not specify the actual resolution precedence or the fallback behavior when article/category/menu associations are missing.
- Without that distinction, a translated content association could be incorrectly expected to follow a menu association, and a missing association could be mistaken for a broken template link.
- The manifest still contains `<inheritable>0</inheritable><parent>cassiopeia</parent>`. This is correct for a Cassiopeia child template: the parent template must be inheritable (`1`), while the child is not itself a parent (`0`) and names `cassiopeia` as its parent. Joomla's current user guide confirms this distinction; changing the child to `1` would be incorrect.

### Changes
- Reviewed Joomla's 6.1 development implementation of `modules/mod_languages/src/Helper/LanguagesHelper.php`.
- Added `docs/MOD_LANGUAGES_ROUTING_AUDIT.md` with the observed order: component association, active-menu association, wildcard active-menu fallback, target-language home-menu fallback, and the multilingual-disabled path.
- Documented language visibility filters (installed frontend language, default home menu, access level), expected route outcomes, and an eight-case live-site verification matrix.
- Reworked `docs/LANGUAGE_SWITCHER_INTEGRATION.md` so administrator setup includes System - Language Filter, published Content Languages, default home menu items, module ordering, and associations.
- Added `tests/test_language_switcher_routing_contract.php` (15 assertions) and wired it into `tests/validate.py`. The test guards the no-custom-routing boundary and the presence of the routing/fallback documentation.
- No Joomla core files or template-generated language URLs/Itemid values were added.

### Verification
- Batch22 uploaded archive SHA-256 verified before extraction: `7e817bfa642ffd02d924994a138158cb74716397e5f4a9f3d3e62b831554fea0`.
- Extracted batch22 `SOURCE_INVENTORY.sha256`: all 62 pre-existing entries PASS before modification.
- New language-switch routing contract: 15 assertions PASS.
- Existing language-switch contract: 8 assertions PASS.
- All PHP test files, both JavaScript suites, and `python3 tests/validate.py` — PASS.

### Verification boundary
- The source reviewed is Joomla's `6.1-dev` branch, not a runtime copy of the user's exact Joomla 6.1.2 installation. Recheck the installed patch release before relying on exact behavior.
- No production `#__associations` or `#__menu` rows, System - Language Filter settings, live `Itemid`, SEF URLs, redirects, browser rendering, or actual language switching were tested.
- Initial Library upload succeeded for the archive, SHA sidecar and handoff. The archive was materialized back as raw bytes; its SHA-256 matched exactly, and a clean extraction passed the full test suite. Library persistence is confirmed for this batch.

## 2026-12-31 — batch24 article interaction lifecycle
- Restored batch23 archive and verified input SHA-256: `5d27604235db730d5bff67f135d96ef7222ee90332bb6e712c572c6d1d01f3e0`.
- Baseline validator and individual PHP/JS suites passed before changes.
- Hardened article clipboard fallback cleanup with `try/finally`.
- Added focus restoration for native gallery dialog close/Escape and explicit Escape handling for the non-native fallback; clear retained trigger reference after restoration.
- Added five source-level lifecycle assertions and wired them into the master validator.
- Bumped template and Web Asset Manager version to 0.2.1 for cache/version parity.
- Added `docs/ARTICLE_INTERACTION_LIFECYCLE.md`.
- Runtime browser/Joomla verification remains outstanding; no live deployment claims.


## 2026-12-31 — batch25 responsive header and cross-page asset audit
- Restored batch24 as the sole baseline; its archive SHA-256 matched `735a023a294c7331da0623fd88cb98470b931a3a5e9756c42c09115c2099c7d8`; baseline `python3 tests/validate.py` passed.
- Audited `index.php`, `component.php`, `error.php`, and `offline.php` WebAssetManager usage. Shared shells load the shared base/layout assets; homepage, article and Finder assets remain context-gated; error/offline shells avoid loading unrelated interactive assets.
- Found a responsive overlay-header edge case: the header top offset was recalculated on window resize/load only, so a topbar changing height after initial layout (for example translated text wrapping or a dynamic notice) could leave a stale overlay offset.
- Updated `media/js/behavior.js` to observe topbar size changes with `ResizeObserver`, while retaining load/resize recalculation as fallback. The observer is created only when an overlay header and topbar both exist.
- Added `tests/test_behavior_contract.php` with five assertions and registered it in `tests/validate.py` and required-file inventory.
- Bumped template and Web Asset Manager version to `0.2.2` so browsers do not retain the previous behavior.js cache.
- `python3 tests/validate.py` passed after changes, including PHP/JS syntax and the new five-assertion behavior contract.
- Live Joomla/browser verification is not performed; ResizeObserver runtime behavior and translated/dynamic topbar layout remain to be checked on the actual site.


## 2026-12-31 — batch26 keyboard navigation lifecycle
- batch27 continues from the local batch26 source tree. batch26 archive SHA-256: `a1e846070f579f992ca560ff4c1a2c650a8ef71e71c7414baaf3d3954d8f1426`.
- Baseline `python3 tests/validate.py` passed before changes.
- Found a keyboard interaction gap: tabbing focus beyond the mobile header did not close an expanded navigation panel, because the prior close paths covered Escape, link activation, outside click, and desktop breakpoint changes only.
- Added a header-level `focusout` handler. Focus movement among the menu, toggle, and search remains inside the header and does not close the menu; focus leaving the header closes it.
- Extended `tests/test_navigation.js` to cover both internal and external focus transitions.
- Added `docs/NAVIGATION_KEYBOARD_LIFECYCLE.md`.
- Bumped template and Web Asset Manager version to `0.2.3`.
- `node tests/test_navigation.js` and `python3 tests/validate.py` passed after changes.
- No live Joomla 6.1.2/browser/assistive-technology test or deployment was performed.


## 2026-12-31 — batch27: align native Joomla submenu visibility with ARIA state

### Audit finding
- Reviewed Joomla 6.1 native `mod_menu` default layout and submenu behavior against the 6.1 source layout and Joomla's current accessibility explanation.
- The template's mobile CSS forced every nested menu list to `display:block`, `visibility:visible`, and `opacity:1`, while Joomla's native menu script marks closed submenus `aria-hidden="true"`.
- This allowed a mismatch in which a submenu could be visually exposed and keyboard reachable while assistive technology was told it was hidden. The desktop hover/focus selector could also reveal a submenu whose native ARIA state remained closed.

### Changes
- `media/css/layout.css`: desktop hover/focus reveal now excludes lists with `aria-hidden="true"`; when template JS is active, closed native submenus are not displayed and open state follows `aria-hidden="false"`.
- `media/css/responsive.css`: mobile nested-list styling now respects Joomla's native `aria-hidden` state rather than forcing closed submenus visible.
- Added `tests/test_menu_accessibility_contract.php` with seven assertions and registered it in `tests/validate.py`.
- Added `docs/JOOMLA_MENU_SUBMENU_ACCESSIBILITY.md` describing the issue, correction and verification boundary.
- Bumped template and Web Asset Manager version from `0.2.3` to `0.2.4`.

### Verification
- `php tests/test_menu_accessibility_contract.php` — PASS, 7 assertions.
- `python3 tests/validate.py` — PASS, including recursive PHP/JS syntax, asset/manifest checks and all existing contracts.

### Verification boundary
- Archive SHA-256: `32052e2de6687db01a6846f958575e1a99d222d821e00482595f88e056ece098`; clean extraction passed, all 70 inventory entries passed, and the full validator passed after extraction.
- Library upload was rejected by the upload-limit throttle; this batch is not yet Library-persistent.
- The source review used Joomla 6.1 native menu layout documentation/source and is not a runtime execution of the user's exact Joomla 6.1.2 installation.
- No live menu module, browser keyboard sequence, screen-reader, real device, production site or deployment test was performed.
- batch27 source snapshot has not yet been uploaded to Library or independently recovered in a separate conversation.


## 2026-12-31 — batch28 (template version 0.2.5)
- Audited Joomla 6 menu ARIA state evolution: closed submenus may be represented by `aria-hidden="true"` in 6.1 and by an absent `aria-hidden` attribute in later 6.2 development.
- Updated desktop and mobile CSS so a submenu is exposed only when Joomla explicitly sets `aria-hidden="false"`; unspecified/closed states remain hidden.
- Tightened the menu accessibility contract test and added `docs/JOOMLA_6_MENU_ARIA_COMPATIBILITY.md`.
- No Joomla menu override or custom routing was introduced.
- Verification: menu contract (7 assertions), navigation test, and full validator passed. Clean extraction: PASS; all inventory entries verified; the complete validator passed again from the extracted archive.


## 2026-12-31 — batch30 installer payload audit and package builder

### Changes
- Audited the Joomla template install manifest against the runtime source tree. The prior validator checked selected manifest entries but did not prove that every file under `html/`, `src/`, `media/`, and `language/` was included in the installation payload.
- Extended `tests/validate.py` to enforce full manifest coverage for those runtime trees and required template root files.
- Added `tools/build_template_package.py`: reads `templateDetails.xml`, validates relative paths and declared folders, gathers root files, `html/`, `src/`, media folders and language files, builds a deterministic manifest-controlled ZIP, then reopens it and verifies exact payload equality.
- Added `tests/test_package_builder.py` and integrated it into `tests/run_all.sh`.

### Verification
- `python3 tests/test_package_builder.py` — PASS; generated and inspected a 29-file Joomla template ZIP.
- `python3 tests/validate.py` — PASS; expanded install-manifest payload coverage included.
- `bash tests/run_all.sh` — PASS after all batch30 changes.
- No real Joomla 6.1.2 runtime install was performed; ZIP is structurally validated only.

### Archival status
- The original batch29 archive remains at `/mnt/data/OurSpace_batch29_0.2.6_2026-12-31.tar.gz`, SHA-256 `cb99efcfba414cda753db7a9a896481f248f66919c7ae7d99c7811b31809cf91`.
- Library upload attempt returned `throttled` (21-hour retry window). GitHub `main` was verified at `8f14b0277e446acf0f2e593e355785335014ada3`; the binary archive itself has not yet been uploaded. Do not describe batch29 as archived on either destination until the actual file and digest are verified there.


## 2026-12-31 — batch31: secure and reproducible install package generation

### Audit findings
- The batch30 package builder described its output as deterministic, but `ZipFile.write()` inherited each source file's modification timestamp and host file metadata. Identical source contents could therefore produce different ZIP bytes.
- Path traversal validation covered only a subset of manifest path types and did not reject Windows-style separators or symlinks.

### Changes
- Added one POSIX-semantics manifest path validator and applied it to files, folders, media folders, and language entries.
- Rejected absolute paths, traversal/dot segments, backslashes, drive-prefix/colon paths, NUL bytes, symlinks, and case-insensitive duplicate archive names.
- Replaced filesystem-derived ZIP metadata with normalized regular-file permissions and a fixed timestamp.
- Expanded the package-builder regression test to cover malicious paths and byte-identical repeat builds.

### Verification
- Python compile check passed.
- Package-builder test passed with 29 payload files and SHA-256 `80b71a96d8cf82bfc7ea17ba16ea8d8cc6351254ac9b358fc309cbb10152638c`.
- Full suite and source inventory verification are run after final documentation/inventory refresh.
- No live Joomla 6.1.2 installation or production browser validation is claimed.

## 2026-12-31 — batch32: cumulative baseline and release metadata correction
- Promoted the validated `source/` tree to the ongoing development baseline so subsequent work can modify the actual committed source rather than replaying an old patch against batch28.
- Corrected `templateDetails.xml` and `joomla.asset.json` from `0.2.5` to `0.2.6`. This resolves the mismatch between the package/release label (`0.2.6`) and the internal template/asset registry metadata (`0.2.5`).
- Updated the CI workflow to use the committed cumulative source, skip legacy patch replay, remove stale `.orig` and Python bytecode artifacts, and trigger on source changes.
- Verification is pending until the current GitHub Actions run completes and its generated files/checksums are read back.

## 2026-12-31 — batch33: date-boundary regression expansion
- Expanded `tests/test_datetime.php` with 12 edge-case assertions covering invalid value types, invalid calendar/time fields, non-SQL timestamp formats, explicit driver null-date sentinels, and clock normalization/fallback.
- No production date behavior was changed in this batch; the change is test coverage around the existing Joomla Date/database boundary.
- GitHub Actions run 52994951832 passed the complete source validation and installer build.


## 2027-01-01 — batch34: normalize article SEO timestamps to ISO-8601 UTC

### Audit finding
- Article Open Graph timestamp properties and JSON-LD `datePublished`/`dateModified` were populated with validated SQL datetime strings (`YYYY-MM-DD HH:MM:SS`). The source values are UTC, but the emitted values lacked the ISO-8601 `T` separator and explicit UTC designator.

### Changes
- Added `OurSpaceDateTime::displayIso8601Utc()` as a single conversion at the existing Joomla Date boundary. It first applies the strict SQL/null-date validation, then formats through `Factory::getDate(..., 'UTC')` as `YYYY-MM-DDTHH:MM:SSZ`.
- Article visible dates remain unchanged and continue to use Joomla's localized date format.
- Open Graph article published/modified timestamps and JSON-LD date fields now use the ISO-8601 UTC representation.
- Added two regression assertions for valid conversion and invalid-date omission.

### Verification boundary
- GitHub Actions run is pending. Do not mark batch34 verified until the full test suite, installer build, source archive, checksums, and GitHub read-back succeed.
- No live Joomla 6.1.2 runtime or browser test is claimed.


## 2027-01-01 — batch35: correct homepage article date semantics

### Audit finding
- Homepage article queries already selected both `publish_up` and `created`, and sorted by publication time, but card rendering displayed `created`. For articles created well before publication, the displayed date therefore disagreed with the editorial publication date and the section ordering.

### Changes
- Homepage normalisation now exposes a `published` display field: validated `publish_up` first, falling back to validated `created` when Joomla's configured null-date sentinel or another invalid value is present.
- Homepage section cards render the `published` field.
- Added regression assertions for publication-date precedence and null-date fallback.

### Verification boundary
- Batch35 GitHub Actions validation and regenerated artifacts are pending. No live Joomla 6.1.2 runtime test is claimed.


## 2027-01-01 — batch36: repair homepage publication-date renderer binding

### Audit finding
- The batch35 normaliser and card condition had been changed to the `published` field, but the `<time>` element still read the removed `created` key for both its machine-readable value and visible date. This caused a missing/incorrect date despite the new data contract.

### Changes
- Updated both `<time datetime>` and Joomla localized date formatting to read the validated `published` field exclusively.
- This keeps the machine-readable timestamp and visible label aligned with the publication-date precedence established in batch35.

### Verification boundary
- Awaiting CI and generated-artifact read-back. No live Joomla runtime or browser test is claimed.


## 2027-01-01 — batch37: complete homepage publication-date renderer contract

### Audit finding
- A prior batch36 edit changed the `<time datetime>` attribute but left the visible date formatter reading `created`. The single-occurrence replacement had not migrated both references.

### Changes
- Migrated the visible Joomla date formatter to the normalised `published` field as well.
- Added regression assertions that inspect the actual homepage renderer and fail if it references `created` or omits `published`.
- This closes the gap between data normalisation and rendered HTML, rather than relying only on provider-level date tests.

### Verification boundary
- CI and artifact read-back pending. No live Joomla 6.1.2 installation/browser test is claimed.


## 2027-01-01 — batch38: standardise visible article dates on Joomla HTMLHelper

### Audit finding
- Homepage cards already render visible dates with `HTMLHelper::_('date', ...)`, but the article detail override used direct `Factory::getDate(...)->format(...)` calls for created and modified dates. Both were Joomla APIs, but the display path was inconsistent and made it easier to reintroduce a parallel formatter.

### Changes
- Article detail created/modified visible dates now use Joomla `HTMLHelper::_('date', ..., Text::_('DATE_FORMAT_LC3'))`, matching homepage date rendering and Joomla language/time-zone formatting.
- Added article override contract assertions for the Joomla HTMLHelper import, both visible date calls, and absence of direct Factory Date formatting in those visible output expressions.
- Retained strict validation of stored SQL timestamps and Joomla Date conversion for UTC SEO metadata; no custom display formatter was introduced.

### Verification boundary
- CI and regenerated artifact read-back pending. No live Joomla 6.1.2 runtime/browser test is claimed.


## 2027-01-01 — batch39: correct narrow homepage secondary feature rail

### Audit finding
- The homepage feature area uses a configurable 70:30 / 65:35 / 75:25 split. The generic homepage card grid used three columns on wide screens and two columns below 980px, including inside the narrow `home-02` secondary rail. This could compress the secondary cards to an unreadable width.

### Changes
- Forced the `home-02` secondary feature rail to a single card column at all viewport widths while leaving the primary column's three/two/one-column responsive behavior unchanged.
- Allowed the secondary section heading and View All link to wrap cleanly in the narrow rail.
- Added a validator contract that fails if the secondary rail loses its single-column rule.

### Verification boundary
- Awaiting CI and generated-artifact/checksum read-back. No live Joomla 6.1.2 browser rendering has been performed; final visual proportions still require a real viewport test.


## 2027-01-01 — batch40: improve article toolbar touch targets

### Audit finding
- Article share links and toolbar buttons had no explicit minimum height or padding, leaving their interactive hit areas dependent on browser defaults and potentially too small on touch devices.

### Changes
- Converted toolbar links and buttons to centered inline-flex controls with a 40px minimum height, consistent padding, and a visible border treatment.
- Added a regression assertion to the article enhancement contract test.

### Verification boundary
- Awaiting CI and generated-artifact/checksum read-back. No live mobile-device or Joomla browser test is claimed.


## 2027-01-01 — batch41: make release publication idempotent

### Audit finding
- The batch40 retry completed every source test and built the installer and source archive, but the final Git step failed with `nothing added to commit`.
- The generated source and deterministic release artifacts were byte-identical to the committed files. This is a valid no-op publication, not a source/test failure. The workflow treated the no-op as an error and left the generated `work/` directory untracked.

### Changes
- The publication step now removes the temporary `work/` directory before staging.
- It checks the staged diff and creates/pushes a publication commit only when source or release artifacts actually changed.
- Identical regenerated artifacts now produce a successful, explicit no-op instead of a false CI failure.
- Workflow concurrency remains serialized (`cancel-in-progress: false`).

### Verification boundary
- The change is committed; the subsequent workflow run must confirm the new no-op path. No Joomla runtime/browser validation is implied.


## 2027-01-01 — batch42: version cumulative release artifact names

### Audit finding
- The cumulative source and installer were being regenerated under filenames ending in `batch31`, even after subsequent source batches. The file contents could be current while the release labels remained misleading.

### Changes
- Changed CI output targets to `tpl_ourspace_0.2.6_batch42.zip` and `OurSpace_Cassiopeia_Child_Source_Snapshot_2027-01-01_batch42.tar.gz`, with SHA-256 sidecars.
- Preserved the Joomla template version `0.2.6`; batch42 is a source/release snapshot identifier, not a template compatibility version bump.
- Updated the archive registry with a pending entry. The entry must only be marked published after CI and repository read-back verify the exact files and hashes.


## 2027-01-01 — batch43: remove nested homepage feature gutters
### Audit finding
- The homepage feature wrapper `.os-home-feature` already applies the site gutter on both sides.
- The data-driven `.os-home-content` section applied the same horizontal gutter again inside home-01/home-02, producing double horizontal padding and unnecessarily narrowing both feature columns.
### Change
- Added a scoped rule to remove only the inner horizontal padding when homepage content is rendered inside `.os-home-feature`. Standalone home-03 through home-06 sections retain their own outer gutter.
- Added a static regression assertion to ensure the nested-gutter rule remains present.
### Verification boundary
- Source change committed; complete CI validation is pending. No live Joomla/browser visual test is claimed.


## 2027-01-01 — batch44: align hero container and image heights
### Audit finding
- The hero wrapper and module used viewport-height minimums, while the image had a larger pixel minimum (420px desktop, 360px mobile, 300px small phone).
- At short viewport heights, the image could exceed the hero wrapper and be cropped by `overflow:hidden`, rather than the wrapper accommodating the declared image minimum.
### Change
- Unified the hero wrapper, direct module wrapper, and image height expressions using matching `max()` constraints: desktop 66vh/420px, mobile 58vh/360px, and small phone 52vh/300px.
- Made the hero image block-level and explicitly centered its crop.
- Added validator assertions for all three breakpoint contracts.
### Verification boundary
- Batch43 CI passed. Batch44 GitHub Actions run `53004920840` passed all 11 steps and rebuilt/published the cumulative installer and source archive. CI-generated sidecar hashes were read back; binary bytes were not independently re-hashed. No live browser or Joomla runtime visual test is claimed.
## 2027-01-01 — batch45: add executable header-behavior regression coverage

### Audit finding
- The overlay header and back-to-top behavior had only source-string contract checks. The actual JavaScript lifecycle (topbar resize, hidden topbar, scroll state, keyboard exposure, and reduced-motion handling) was not exercised by a runtime test.

### Changes
- Added `tests/test_behavior.js`, a lightweight DOM/window harness that executes the production `media/js/behavior.js`.
- The test covers initial topbar offset, ResizeObserver updates, hidden/missing topbar handling, overlay header scroll state, back-to-top visibility and tab order, smooth scrolling, and reduced-motion behavior.
- Registered the runtime test in the aggregate `tests/validate.py`; the existing shell runner already discovers all JavaScript tests.

### Verification boundary
- Source changes are committed; batch45 CI and regenerated installer/source archive are pending. This is a simulated DOM contract test, not a real browser, Joomla runtime, or device test.


### batch45 first CI attempt and harness correction
- Run `53005467149` reached the new JavaScript test and failed because the simulated `classList` omitted the standard `toggle()` method called by the existing production script.
- Added the missing method to the test harness. This is a test-fixture correction, not a production JavaScript change. Await the rerun.
## 2027-01-01 — batch46: scope Hero image sizing and stabilize queued CI
### Audit findings
- The Hero CSS used the broad selector `.os-hero img`, which also forced logos, icons, and inline images inside banner module content to the full Hero height.
- A queued workflow run checked out its original push-event SHA. Later commits landed before it started, so the stale run attempted to rebase generated binary archives and failed with a binary merge conflict.
### Changes
- Scope Hero image geometry to a direct image child of the Our Space banner module or an explicitly marked `.os-hero__image`. Nested content images are no longer resized as Hero backgrounds.
- Updated desktop, mobile, and small-phone image height rules consistently.
- Changed GitHub Actions checkout to `ref: main`, so queued runs restore the latest branch tip before source validation and packaging.
- Added validator assertions preventing the broad nested-image selector from returning.
### Verification boundary
- Source and workflow changes are committed. CI and refreshed release artifacts are pending. This change does not claim live browser rendering.
### batch46 verification
- GitHub Actions run `53006487699` completed successfully; all 11 workflow steps passed, including complete source validation, secure 29-file installer build, reproducible source archive generation, and publication.
- Installer SHA-256 sidecar: `32b8d9816f106a70a817faa82fc60c88d9cb008e1b1eef187b8bdec1c899860f`.
- Source archive SHA-256 sidecar: `2b14b871aced0b1c423f468a56ae38c8f1c18e02e870420696ffda184547a98c`.
- Sidecar values were read back from GitHub. Binary payload bytes were not independently downloaded/re-hashed. No live browser/Joomla runtime validation is claimed.

## 2027-01-01 — batch47: audit mobile navigation wiring
### Audit finding
- The navigation script already handled Escape, outside clicks, link activation, focus leaving the header, and breakpoint changes. The test suite exercised those behaviors, but the markup-to-script wiring and the exact CSS/JavaScript breakpoint agreement were not directly guarded.
### Changes
- Expanded the Joomla menu accessibility contract test to assert the navigation panel's controlled ID, the toggle's matching `aria-controls`, its initial collapsed state, the hidden/open mobile panel states, and matching 900px/901px CSS and JavaScript breakpoints.
- No production markup, CSS, or JavaScript was changed because the audited implementation already satisfies these contracts.
### Verification boundary
- Await CI and cumulative release read-back. Static source contract checks do not replace Joomla 6.1.2 or real-browser keyboard/mobile testing.

## 2027-01-01 — batch48: Hero module/image structure contract
### Audit finding
- The Hero CSS intentionally supports either a direct image child emitted by the banner module or an image explicitly marked `.os-hero__image`. This narrow selector prevents logos, icons and editorial images nested inside banner content from being expanded to viewport height.
- The previous validator checked selector strings and breakpoints, but did not bind those assumptions to the Joomla banner position and the template's actual module chrome wrapper.
### Changes
- Added a dedicated six-assertion Hero contract test covering the banner position/module chrome, wrapper structure, narrow desktop/mobile image selectors, exclusion of broad nested-image sizing, and aligned image heights across breakpoints.
- Registered the test in aggregate validation. No production markup or styling changed.
### Verification boundary
- CI pending. This contract does not replace checking real module content variants in a Joomla browser.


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
- batch51 CI failed at the TOC collision regression: the double-quoted PHP regex was over-escaped, so it matched a literal backslash sequence rather than HTML id attributes. The failure was isolated to the ID-reservation scan; PHP parsing and earlier suites passed.
- Corrected the regex escaping and expanded the scan to quoted and unquoted HTML id attributes. Added regression coverage for unquoted body IDs and single-quoted IDs colliding with heading IDs.
- Await full CI, package rebuild and artifact read-back. No live Joomla/browser test is claimed.

## batch53 — close TOC reservation guard block
- batch52 CI run 53009436224 caught a missing opening brace after the new preg_match_all() condition. This was a PHP parse error; no package was built.
- Added the missing block delimiter. The quoted/unquoted ID matcher and its expanded regression tests remain in place. Await full CI and package publication; no live Joomla/browser test claimed.


## Batch 54 — Table-of-contents unquoted heading IDs
- Fixed a concrete TOC defect: an author-provided heading `id` without quotes was not read by the heading parser, and the later replacement only handled quoted attributes. This could leave the rendered heading ID inconsistent with the TOC link after collision resolution.
- Heading ID extraction and replacement now accept double-quoted, single-quoted, and unquoted HTML attribute values; replacement normalises the attribute to a safely escaped double-quoted value.
- Added regression coverage for retaining an unquoted heading ID, normalising its HTML output, and resolving a collision with an unquoted body anchor.
- Validation is pending GitHub Actions; no Joomla runtime/browser validation is claimed.


## Batch 55 — Distinguish `id` from `data-id` in article TOC
- Fixed an attribute-boundary defect in the document-wide ID reservation scan and heading ID extraction/replacement. A `data-id` attribute could previously be mistaken for an actual HTML `id`, causing false collisions or replacement of the wrong attribute.
- The ID matcher now rejects attribute-name prefixes such as `data-id` and `aria:id` while retaining quoted and unquoted real `id` attributes.
- Added regression tests proving `data-id` is neither reserved as an anchor nor overwritten, and that a real generated `id` is added separately.
- CI validation pending; no Joomla runtime/browser validation is claimed.


## Batch 56 — Complete `data-id` boundary correction
- Follow-up review found one remaining presence-check that still used the old word-boundary expression, even though extraction and replacement had been narrowed. That check could still misclassify `data-id` as a real `id` and skip inserting the generated ID.
- Updated the presence-check to use the same attribute-name boundary as extraction and replacement. Batch 55 regression tests now exercise this path.
- CI pending.


## 2027-01-01 — article visible publication-date source alignment
- Corrected the article detail override: the visible publication date now uses the same validated `publish_up` value as `article:published_time` and JSON-LD `datePublished`, with Joomla's `created` value retained only as fallback when `publish_up` is null/invalid.
- Both the `<time datetime>` attribute and visible localized text use that exact `$publishedDate` value; rendering remains through `HTMLHelper::_('date', ..., DATE_FORMAT_LC3)`.
- Modified-date comparison now compares against the publication date actually displayed, preventing duplicate or misleading update labels.
- Added regression assertions that reject any independent `$createdDate` display source and bind the visible date formatter to `$publishedDate`.
- Verification boundary: source/CI validation only; no live Joomla 6.1.2 browser rendering is claimed.


## 2027-01-01 — publication-date regression test harness correction
- CI run `53095067426` caught a PHP string-interpolation defect in the newly added source-contract assertion; the production article override passed syntax validation, but the assertion interpolated variables in the test scope.
- Corrected the assertion to use a single-quoted PHP search string with escaped inner quotes. Production date behavior is unchanged.
- The previous CI run failed at `test_article_override_contract.php`; full validation must pass before this fix is considered complete.


## 2027-01-01 — article date contract test hardening
- The article override contract test contained a double-quoted PHP search string with `$publishedDate`, causing PHP variable interpolation inside the test itself. This could make the assertion search for a different string (and emit an undefined-variable notice) rather than verify the production template expression.
- Replaced it with a single-quoted literal search string so the exact `$publishedDate` token is tested. This is a test-harness correction; it does not change the production article date renderer.
- CI verification pending. No live Joomla runtime/browser validation is claimed.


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


## 2027-01-01 — batch59: fail closed on ambiguous Joomla category associations

### Audit finding
- The category resolver selected one canonical category row deterministically, but its association expansion joined every `#__associations` row for that anchor.
- If damaged or manually edited association data contained multiple distinct keys for the same canonical item/context, the query could union unrelated translation groups even though duplicate canonical aliases were otherwise isolated.

### Changes
- Changed association expansion to use one scalar association key only when the canonical anchor has exactly one distinct key in Joomla's `com_categories.item` context.
- Duplicate rows carrying the same key remain valid; multiple distinct keys produce no associated categories (fail closed).
- Added SQLite execution cases for en-GB precedence over wildcard, deterministic duplicate wildcard aliases, and ambiguous multi-key canonical anchors.
- Updated the multilingual association design note to distinguish SQLite integration coverage from live Joomla/MySQL/PostgreSQL validation.

### Verification boundary
- Awaiting CI. SQLite integration is not a substitute for the live Joomla 6.1.2 database and SEF-routing test.


## 2027-01-01 — batch60: align decorative homepage thumbnail accessibility semantics

### Audit finding
- Homepage card thumbnails were intentionally hidden from assistive technology and removed from keyboard tab order because the adjacent article heading already provides the actionable link.
- Despite that decorative treatment, the image still emitted the article's authored `image_intro_alt` text. That created contradictory semantics: non-empty alternative text was being hidden by the ancestor link's `aria-hidden="true"`.

### Change
- Kept the thumbnail link decorative and non-focusable to avoid a duplicate keyboard/screen-reader link to the same article.
- Changed the nested image alternative text to `alt=""`, matching the explicit `aria-hidden="true"` treatment. The visible article title remains the accessible navigation link.
- Added a validator assertion so the hidden decorative thumbnail cannot silently regain a non-empty alt value.

### Verification boundary
- Await CI. This is source-level accessibility contract coverage; no real screen-reader or browser audit is claimed.


## 2027-01-01 — homepage feature module intrinsic-width containment
- Audited the current homepage feature grid and the custom Joomla module chrome. The grid columns and feature containers already declare `min-width:0`, but the actual `.moduletable` wrappers emitted inside those columns had no corresponding intrinsic-width constraint.
- Added a scoped rule for `.os-home-feature .moduletable` with `min-width:0` and `max-width:100%`. This prevents a wide module wrapper (for example, a module containing a long unbreakable child or fixed-width embed) from forcing the 70:30/65:35/75:25 feature grid wider than its available column.
- Added an aggregate-validator assertion for the wrapper constraint. No generic global module rule was introduced, so unrelated Joomla module regions retain their existing sizing behavior.
- Validation must pass in CI before this change is treated as complete. Browser/device layout and live Joomla module rendering remain unverified.


## 2027-01-01 — paired-region module intrinsic-width containment
- Extended the existing intrinsic-width audit from the homepage feature grid to the two paired module regions (`top-a/top-b` and `bottom-a/bottom-b`). The outer grid items already used `min-width:0`, but Joomla's rendered `.moduletable` wrappers inside them did not have an explicit width cap.
- Added a narrowly scoped `.os-paired-region .moduletable` rule with `min-width:0;max-width:100%`. This prevents long unbreakable content, wide tables, or fixed-width embeds inside a paired module from forcing the two-column region beyond its container. The rule does not affect unrelated module positions.
- Extended the existing aggregate validator rather than creating a duplicate test file; the assertion binds the new CSS rule to both paired regions through their shared wrapper class.
- CI and package publication are pending. This is source-level CSS contract verification, not a live Joomla/browser layout test.


## 2027-01-01 — retire contradictory homepage checkpoint

### Audit finding
- `DEVELOPMENT_STATUS_HOMEPAGE.md` still contained 2026-12-26 statements that the active template `index.php` did not exist and homepage positions were not integrated. Those claims contradicted the current source tree and canonical development status.

### Change
- Converted the file into a short historical-checkpoint notice. Current status now has one canonical home in `DEVELOPMENT_STATUS.md`, while `WORK_LOG.md` remains the chronological record.
- Preserved explicit verification boundaries: source/CI validation is not live Joomla 6.1.2, database, browser, or assistive-technology acceptance.

### Scope
- Documentation consistency only; no production CSS, PHP, JavaScript, or template behavior changed.

## 2027-01-01 — homepage selective data retrieval

### Audit finding
- The homepage template correctly skipped the provider when all six data-driven positions had published modules, but when even one position lacked a module it fetched all six editorial sections. This caused unnecessary category-resolution and article queries for sections already supplied by Joomla modules.
- The audit followed the complete path across `index.php`, the provider API and definitions, the homepage loading contract, the aggregate validator and the shell test runner. Existing rendering precedence, category resolution, access/language/publication filters, routes, module chrome and CSS layout were checked for compatibility; no changes were needed in those downstream contracts.

### Changes
- The template now collects the exact missing data-driven positions and passes that list to `OurSpaceHomepageContent::fetch()`.
- The provider filters its canonical six-section definitions to the requested positions before touching the database. The default `null` argument preserves the previous all-sections API behaviour for existing callers; an empty selection returns before database clock/sentinel access.
- Added regression coverage for canonical order, deduplication, invalid positions, the module-only `home-07` position and empty selections. Added a database-adapter integration assertion proving one requested section triggers only one category-resolution query plus one article query, and that unrelated categories are not resolved. Registered the new test in both the standalone test glob and the aggregate validator.

### Verification boundary
- CI run 53108744711 completed successfully: full source validation, installer ZIP build and reproducible source archive build passed; the CI-generated publication was read back from main.
- The test database adapter and SQLite integration checks are not a live Joomla 6.1.2 database or browser verification.

## 2027-01-01 — skip homepage article query for unresolved categories

### Audit finding
- The selective-loading change correctly restricted work to missing data-driven positions, but the provider still issued an article query when category resolution returned ID 0. Since the article query is constrained by `c.id = 0`, it cannot return a row and is unnecessary database work.

### Change
- Preserve the normal empty section record and skip article query construction/execution whenever the requested category is unresolved or not visible to the current language/access context.
- Added an integration test that checks the exact query count and validates the empty-section output shape.

### Verification boundary
- CI and package build for this follow-up are pending. The previous selective-loading CI success does not count as verification of this new change.
- No live Joomla 6.1.2 runtime/database/browser verification is claimed.


## 2027-01-01 — repair Cassiopeia parent Web Asset registry bootstrap
- Production evidence: the live Joomla site returned HTTP 500 with `UnknownAssetException` for missing preset `template.cassiopeia.ltr`; the trace pointed to Joomla's `WebAssetRegistry::get()` and `WebAssetManager::usePreset()`.
- Root cause confirmed against the official Joomla 6.1.2 source: `WebAssetRegistry::addTemplateRegistryFile(string $template, int $client)` exists, and the Cassiopeia 6.1.2 asset manifest defines both LTR/RTL presets. Our child template was calling the parent preset without first registering the parent template's asset manifest in the active registry.
- Fixed both `index.php` and `component.php` to register the site Cassiopeia manifest through Joomla's registry API before calling `usePreset()`. This preserves the native Cassiopeia preset dependency graph rather than copying/duplicating parent assets or bypassing the preset.
- Expanded the existing asset-loading regression contract and aggregate validator to require the parent registry bootstrap in both render shells and to enforce call order.
- Related-scope audit: both template entry points that use the Cassiopeia preset are covered; the existing Our Space asset JSON remains responsible only for Our Space assets, while Joomla loads the actual parent manifest from `templates/cassiopeia/joomla.asset.json`.
- CI and package publication pending. Static/CI verification is not equivalent to a live Joomla 6.1.2 installation or browser retest; production confirmation still requires reloading the site after installing the corrected ZIP.


## 2027-01-01 — asset registry test adapter alignment
- The first CI run after the production fix passed the new 11-assertion asset-loading contract but exposed that the isolated component-shell test double did not implement Joomla's `getRegistry()` API. This was a test adapter gap, not a production failure.
- Updated the test adapter with a registry double that records `addTemplateRegistryFile('cassiopeia', 0)`, and asserted the component shell invokes it. The production change remains unchanged.
- Re-run the complete suite and package build before release.


## 2027-01-01 — complete the parent asset-registry call-site audit
- A follow-up full render-entry-point audit found two additional Cassiopeia preset call sites beyond the main and component shells: `error.php` and `offline.php`. Leaving either unchanged could reproduce the same HTTP 500 on error/offline requests.
- Applied the same Joomla 6.1.2 parent-registry bootstrap to both files before preset resolution.
- Expanded the existing asset-loading contract and aggregate validator from two to all four render entry points. The regression contract now requires exactly four registrations and validates ordering in each shell.
- This closes the call-site scope for the four template PHP render entry points. CI/package verification pending; production confirmation still requires installing the corrected ZIP and testing normal, component-only, error and offline rendering on the target site.


## 2027-01-01 — expose empty homepage module positions in Joomla preview
- User reported that the Joomla template module-position preview did not show the seven homepage slots when no modules had been assigned.
- Root cause: homepage output was guarded by `countModules()`/data availability, so empty slots never reached Joomla's `tp=1` position-preview renderer. The `home-03` through `home-07` jdoc names were also generated dynamically inside a PHP loop, preventing reliable static discovery of each position.
- Added explicit `tp=1` detection and preview-only empty-slot output for `home-01` through `home-07`; replaced the dynamic jdoc name loop with seven explicit static module includes. Normal frontend output remains conditional and empty slots are not rendered during ordinary visits.
- Expanded homepage data-loading tests and the aggregate validator to require all seven static jdoc position names and preview-mode empty-slot behavior. Added Joomla backend steps to the installation guide.
- CI/package verification pending. Production preview must be rechecked on `space.xo.je` after installing the refreshed package with Joomla's Preview Module Positions option enabled.


## CI test-contract correction — homepage preview position assertions
- Corrected PHP test string escaping and aligned the aggregate validator with preview-only fallback jdoc includes. Each home position must have at least one static jdoc render point; all other rendered positions retain the exact-one assertion.
- The production template implementation is unchanged in this test-only correction. Re-run full CI before publishing the refreshed installer.


## 2027-01-01 — homepage position preview root-cause correction
- Production report: after installing the prior preview patch, Joomla `?tp=1` still did not show the seven `home-01`–`home-07` positions.
- Root cause: all seven home-position render points were nested inside the strict `$isHome` menu-ID comparison. A template-manager preview can force this template while active/default menu detection does not satisfy that comparison, making preview-only branches unreachable.
- Added `$renderHomepage = $isHome || $previewPositions`; preview mode now renders all seven slots independently of active-menu detection, while ordinary requests remain home-only. The home-01/home-02 preview flags no longer redundantly require `$isHome`.
- Added dedicated regression coverage and aggregate-validator checks. CI and release publication are pending; production behavior remains unverified until the updated package is installed and checked on space.xo.je.


## 2027-01-01 — category lead story coverage for Joomla leading-items output
- Continued the category-page editorial presentation work, leaving the unresolved template-position preview issue untouched as requested.
- Audit found the lead-story rule only targeted the regular `.blog-items > .blog-item:first-child` path. Joomla can render featured/leading entries separately under `.items-leading > .leading`, so that output path did not receive the full-width lead treatment or wide image ratio.
- Added a scoped leading-container first-item rule, matching 21:9 desktop and 16:9 narrow-screen image behavior, while preserving the existing regular-grid rule.
- Expanded the content presentation contract to cover both Joomla category blog output paths and documented the distinction.
- CI verification and package refresh are required before this change is considered released. No live Joomla 6.1.2/browser rendering is claimed.


## 2027-01-01 — full 23-position tp=1 preview coverage
- Resumed the module-position issue in parallel with category/article presentation development after the user reported that the previous seven-home-slot-only correction still did not appear.
- Re-audited the complete templateDetails.xml position contract against index.php. The earlier implementation exposed only home-01 through home-07 in preview; other positions remained behind countModules() gates, and the declared breadcrumbs position had no jdoc:include call at all.
- Updated preview detection to an explicit integer check for tp=1. In preview mode, every declared position now bypasses its empty-module gate: topbar, menu, search, banner, paired top/bottom regions, below-top, all seven home slots, main-top/main-bottom, both sidebars, breadcrumbs, footer and debug.
- Added the missing breadcrumbs module include. Normal non-preview requests retain the existing module-presence conditions and do not create empty layout regions.
- Added a full manifest-to-template regression test that requires all 23 static jdoc includes and preview-only empty-slot gates; aggregate validation now requires this test. Updated Joomla 6 installation guidance to distinguish global Preview Module Positions from template-style preview.
- The category lead-story correction is also in this same development stream; its previous CI run completed successfully and published a refreshed package. This 23-position correction is a new source change and awaits its own full CI/package validation.
- Live Joomla 6.1.2 browser behavior is not claimed until this exact package is installed and verified.


## 2027-01-01 — preview test adapter alignment
- The first full CI run for the 23-position preview patch correctly caught one stale assertion in the existing homepage data-loading contract, which still expected the previous getBool('tp') implementation.
- Updated that test to assert the explicit integer tp=1 contract. The new 23-position test itself passed, and the existing homepage preview tests passed; the suite stopped only on this stale assertion.
- Re-run the complete CI suite and package build before treating this patch as validated.


## 2027-01-01 — preview boundary regression-test alignment
- The next full CI run passed the new 23-position test and the updated homepage data-loading contract, then caught a second stale test boundary that still searched for the old top-a/top-b condition.
- Updated the existing seven-home-slot test boundary to stop at the new preview-aware top-a/top-b wrapper. No production code change was required for this test-only correction.
- Run the complete suite again before packaging.


## 2027-01-01 — article hero image metadata/source alignment
- Fixed an article-detail media-selection defect: the renderer previously chose full-text image before intro image, but if the full-text path failed local-media validation it did not fall back to a valid intro image.
- The previous renderer also selected alt text and caption independently of the image actually chosen (and always used the full-text caption), which could attach incorrect accessibility text or caption to an intro image.
- The renderer now tries full-text then intro image, validates each candidate through the shared safeMediaPath boundary, and selects alt text/caption from the same winning image source. Empty alt text falls back to the article title; caption is emitted only when non-empty.
- Added four article-template integration assertions covering fallback ordering, source-matched alt text, source-matched caption, and conditional caption rendering.
- CI validation and installer refresh are pending. This source-level correction is not a claim of live Joomla 6.1.2/browser verification.


## CI-preflight correction — article image test literal escaping
- Corrected PHP test literals to prevent `$imageType` / `$images` interpolation while checking the production source text. Production article rendering is unchanged. Full CI remains the acceptance gate.


## 2027-01-01 — batch47 article media correction verified and published
- Verified current main ref and publication commit. Run 149 (53130842753) for source commit 10022f341b8f8f4dbe47e0b3cedaefc55cd39e8f completed successfully; all 14 steps passed.
- CI validated the full cumulative source, built the installer and reproducible source archive, exposed the validated source tree and committed the generated release artifacts. Main publication commit: f22c64363ee0d1763a557b065cce660e6ba9865f.
- Installer and archive sizes and their CI-published SHA-256 sidecars are recorded in DEVELOPMENT_STATUS.md and HANDOFF_CURRENT.md. Sidecar values were read back from GitHub; independent binary re-hashing was not performed in this session.
- The article image fix is source/CI verified only. No live Joomla 6.1.2 installation or browser acceptance is claimed.
- Next audit: Joomla native category/blog and category-list output, leading items, images, child categories, pagination, access/language filtering and responsive CSS; continue broader module-position and navigation integration review.


## 2027-01-01 — Joomla 6.1 category leading-item selector correction
- Compared the category blog presentation selectors with the Joomla core category blog layout. Joomla renders the leading container as `blog-items items-leading` and each article as `com-content-category-blog__item blog-item`; it does not wrap the leading article in `.leading`.
- Found that a later CSS block targeted `.items-leading > .leading:first-child`, so that block never matched the actual Joomla 6 markup. The earlier `.blog-items > .blog-item:first-child` lead-story rules already cover leading items because the core leading container also has `blog-items`.
- Removed the dead selector block, corrected the presentation contract to assert the actual core class relationship and prevent regression, and documented the verified markup. No component override was added; Joomla native rendering and its article/pagination/access/language behavior remain intact.
- Validation still required: full CI on this exact source commit, installer rebuild/read-back, then live Joomla 6.1.2 browser verification. Do not claim live acceptance.


## 2027-01-01 — load homepage content styles during full module-position preview
- Audit found that the 23-position `tp=1` preview correctly emitted homepage module slots even when Joomla's active/default menu resolution did not identify the home item, but the homepage-only stylesheet still loaded only when `$isHome` was true.
- Updated the homepage asset gate to use the same `$isHome || $previewPositions` condition as the homepage render gate. This keeps the stylesheet page-specific on normal requests while ensuring homepage modules rendered in template-position preview receive their card/layout styling.
- Updated the existing asset-loading regression contract to require the preview-aware condition and continue rejecting unconditional homepage CSS loading. No new test file was added.
- Verification boundary: pending full CI and installer publication; Joomla 6.1.2 live `tp=1` preview still requires confirmation after installing the CI-generated package.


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


## 2027-01-01 — Joomla 6.1.2 category pagination and language route audit
- Reviewed the official Joomla CMS 6.1.2 tag for `com_content` CategoryModel, ArticlesModel, category HtmlView, core Pagination, and System - Language Filter router source.
- CategoryModel reads `limitstart`, applies the configured list limit, and forwards `filter.language` when Multilanguage is enabled. ArticlesModel filters category articles to the active application language plus `*` language-neutral items.
- The native category HtmlView uses Joomla's pagination object and hides empty `limitstart`. Pagination carries the allowed `id` and `Itemid` request values; it does not carry a raw `lang` parameter. This is consistent with LanguageFilter's router rules: build preprocessing supplies the active language, SEF routing applies the language prefix and removes the query variable, and non-SEF routing emits the configured language code.
- Conclusion: no template-level category pagination override or manually appended `lang` parameter is justified. Keep the native Joomla category and pagination path. This is source review only; actual page-2/page-1 URLs, Itemid resolution, and multilingual content filtering still require live Joomla 6.1.2 browser/database verification.
- Joomla 6.1.2 source references: `components/com_content/src/Model/CategoryModel.php` (blob `8d5dd236b65d6d4d6de6a718cea17b06e8aa0a26`); `components/com_content/src/View/Category/HtmlView.php` (blob `b735e92b17ca486d09859b81696d3d97b4cd6d87`); `libraries/src/Pagination/Pagination.php` (blob `5efee357530ee1e5f25c907b321ddf53a802e020`); `plugins/system/languagefilter/src/Extension/LanguageFilter.php` (blob `7f9b094b086786ee439080b4cc650fc963a46482`).
- The associated article-helper namespace correction is included in source commit `7918df8f560fd88178da4e457b92d4d553cee63a`; Actions run `53134451068` passed and publication commit `938c9003d5a4f12fd0aaad2ba5ee6912fb3710cd` contains installer batch42 (47,632 bytes). Its sidecar records SHA-256 `491dcba2760c41754b948d42817fc30c51d60e1c2c1554620c807ca15f7af09a`; the ZIP bytes were not independently downloaded and re-hashed.


## 2027-01-01 — support full Joomla language tags in article navigation
- Cross-checked the article route adapter and navigation query boundary. The route adapter and hreflang validator already accept BCP-47-style Joomla tags (for example `zh-Hans`, `sr-Latn-RS`, and `es-419`), but `OurSpaceArticleNavigation::fetch()` used the narrower case-sensitive `xx-YY` pattern. For any supported non-country or script/variant tag, the helper returned an empty navigation result before issuing queries; this silently removed related/previous/next links despite valid Joomla routes.
- Widened only the language-tag validation to the same conservative BCP-47 token pattern used by the article route adapter. The original language tag is passed unchanged into article and category language predicates; malformed values still fail closed before database access.
- Added regression coverage for `zh-Hans`, `sr-Latn-RS`, `es-419`, and `en-GB`, plus malformed tags. No SQL route construction, access-level filtering, publication filtering, category scoping, or route helper behavior was changed.
- Source-level tests run through CI are required; live Joomla 6.1.2 language-tag records and rendered navigation links remain a runtime verification item.


## 2027-01-01 — CI verification for article navigation language-tag correction
- Source commit `403d5503bd532c9412c1c24e60318a984f4aec1b` was validated by GitHub Actions run `53135672502`; the complete validation suite, installer build, reproducible source archive build, source exposure and publication steps all succeeded.
- Publication commit `29e7b3b4ab8b684c2bbc50660b18687724f30c87` refreshed the installer and source archive under their batch42 release paths. Their adjacent SHA-256 sidecars are the authoritative current digests; prior batch42 sidecar values were superseded by this refresh.
- Live Joomla 6.1.2 installation, database association rows, browser navigation and deployment remain unverified.



## 2027-01-01 — pin language-switcher audit to Joomla 6.1.2 and verify native module markup
- Replaced the moving Joomla 6.1 development-branch reference in the language-switcher routing audit with the exact official 6.1.2 release tag. Reviewed the tagged `mod_languages` helper and default frontend layout alongside Joomla's menu and no-menu router rules.
- Confirmed the native inline layout emits `.mod-languages__list.lang-inline`, a `.lang-active` list item, and `aria-current="true"` on the active language anchor. The active-language URL is the current URI; non-active URLs are generated from the helper's component/menu/wildcard/home fallback result. Dropdown mode has a distinct Bootstrap-dependent markup path, so the administrator guide now explicitly recommends inline list unless dropdown behavior is separately runtime-verified.
- Expanded the language-switcher routing contract to assert the exact Joomla 6.1.2 source pin, helper/layout source references, inline markup class, and active-link ARIA semantics.
- No production template routing or CSS was changed: the existing native-module integration is consistent with the 6.1.2 source. This is a documentation and source-contract improvement, not a live Joomla runtime/browser test.
- Full cumulative tree integrity guard, CI, installer rebuild, source archive rebuild, and publication read-back remain required.


## 2027-01-01 — Joomla 6.1.2 native submenu toggle click-target compatibility
- Reviewed the exact Joomla CMS 6.1.2 tag: `modules/mod_menu/tmpl/default.php`, `build/media_source/mod_menu/js/menu.es6.js`, and `modules/mod_menu/src/Helper/MenuHelper.php`.
- Found that the native `Nav.onClick()` guard calls `closest('[aria-expanded')` when the click target is a child span, but the CSS selector is missing its closing bracket. A click on the chevron/label span inside `button.mod-menu__toggle-sub` can therefore throw a DOM `SyntaxError` before Joomla toggles the submenu.
- Added a narrowly scoped CSS compatibility rule setting `pointer-events:none` on direct children of Joomla's native submenu toggle buttons inside the Our Space primary navigation. Pointer clicks now target the button itself and pass the native handler's existing `aria-expanded` guard. No Joomla core file or custom submenu state manager was added.
- Extended the menu accessibility contract to guard the workaround. This is source-derived compatibility handling; live pointer, keyboard, ARIA and screen-reader behavior still require browser verification on Joomla 6.1.2.
- Full tree integrity guard, CI, installer/source rebuild and publication read-back are required.


## 2027-01-01 — mobile category-list layout correction
- A-site scope only: `space.xo.je` / Our Space Cassiopeia child. During the Joomla-native category presentation audit, found that category-list items were explicitly configured as a two-column grid but had no mobile breakpoint override. Category-blog and Finder layouts already collapsed on narrow screens; category-list pages did not.
- Added a mobile rule at the existing 700px breakpoint to collapse both supported Joomla category-list item containers (`.com-content-category-list__items` and `.category-list`) to one column.
- Extended the existing content-presentation contract test to require the mobile category-list rule. No Joomla core, component override, menu, language, or database behavior was changed.
- Source commits: CSS `06e146dcd2d2aa74420d94959673e067b81f710f`; test `c92a24d3c2f3593414e857eee92c10612aac2396`. GitHub Actions run `53165412335` was queued at the time of this note; CI/package publication and live browser verification are not yet confirmed.

## Parallel B-site track — Purity III
- B-site scope only: `ohyeah.gt.tc`, Joomla 6.0.0, installed Purity III + T3. The intended task is a front-end restyle using the installed Purity III/T3 architecture and the previously agreed Bain-inspired design; do not migrate or copy the A-site template source.
- A separate working branch `purity-iii-bain-prototype` was created from the current repository baseline as a placeholder only. It contains no B-site implementation yet and must not be used to store A-site changes. B-site source inspection is blocked until the exact installed Purity III template/T3 files are available for inspection; do not infer installed positions or overrides from generic documentation.
- Public JoomlArt documentation describes Purity III as a T3/Bootstrap 3 template and recommends customizations in the Purity III template rather than the T3 framework. The exact Quickstart package currently installed by the user remains the authoritative source for implementation decisions.


## 2027-01-02 — Joomla 6.1.2 category-list DOM correction
- A-site scope only: `space.xo.je` / Cassiopeia child. Rechecked the exact Joomla `6.1.2` tag rather than relying on older generic class assumptions. Core `components/com_content/tmpl/category/default.php` wraps the list as `.com-content-category.category-list`; `default_articles.php` renders articles in `form.com-content-category__articles` and `table.com-content-category__table.category`; `default_children.php` renders child categories as `.cat-children` containing `.com-content-category__children` divs.
- This disproves the earlier 2027-01-01 assumption that Joomla category-list articles themselves are a two-column `.com-content-category-list__items` grid. That earlier mobile-grid rationale is superseded. The correct responsive behavior is: preserve the semantic article table and allow horizontal scrolling on narrow screens; collapse only the child-category card grid to one column.
- Updated `source/media/css/content.css` to target the actual Joomla 6.1.2 wrapper, table, pagination and child-category markup; removed stale `.com-content-category-list` selector references and the false mobile article-grid rule. Existing category-blog/Finder responsive behavior remains separate.
- Updated `source/tests/test_content_presentation_contract.php` to assert the current wrapper, native table, mobile overflow behavior and child-card breakpoint instead of obsolete list-grid selectors.
- Joomla core source baseline: `default_articles.php` blob `2088fc2e2c84c65fed759a2a5b76240ef34619c8`; `default_children.php` blob `cd39ed88c60793b04696291d1a4bb706f5091c9e`; `default.php` blob `d2d44df12463c51ce5adc3722c0108fe6056b922`, all from `joomla/joomla-cms` tag `6.1.2`.
- Static contract updated. PHP test/aggregate validator and GitHub Actions must still be run and read back; no live Joomla 6.1.2 browser verification or deployment is claimed.


## 2027-01-02 — 同步开发轮次：分类呈现契约复核
- A站（`space.xo.je` / Joomla 6.1.2 / Cassiopeia）继续独立推进；本轮不触碰 B 站 Purity III 文件、位置或配置。
- 复核上一轮分类列表 DOM 修正：文章列表使用 Joomla 原生语义表格，子分类使用卡片容器；CSS 与静态契约的修正边界保持一致。
- 当前提交已进入 GitHub Actions；需以该提交对应的实际运行结果作为 CI 证据。CI 通过不代表线上 Joomla 浏览器验收或安装包验收。
- 下一项 A 站工作为完整关联范围复核：分类 CSS、文章详情 CSS、模块 chrome、分页/路由、移动端表格滚动和模板资源加载；发现具体失败后再修复，不做无证据改动。
