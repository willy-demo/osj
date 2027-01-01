# Our Space source audit and corrective development report — 2026-12-28

## Source recovery boundary

The prior active runtime worktree `/mnt/data/ourspace_work/` was not present at the start of this conversation. The latest persistent Library archive available was `OurSpace_Cassiopeia_Child_Source_Snapshot_2026-12-27_batch10.tar.gz`. It predates the later audit changes described in the previous project handoff. The archive was restored without claiming it contained those later changes. The current tree was then reconstructed from the available project handoff facts and revalidated. Any post-batch10 edits not represented in that handoff could not be recovered and are not represented as recovered.

## Corrective work in this batch

1. Restored the homepage media-path hardening: bounded three-pass URL decoding; reject traversal, encoded separators, control characters, backslashes, schemes and protocol-relative paths. `normaliseArticle()` now uses the helper.
2. Added the same three-pass media-path checks to article hero and related-card image handling, correcting the prior single-pass/incorrect backslash check.
3. Added strict `safeDateTime()` validation for article metadata and visible create/modify dates. It rejects null, empty, Joomla zero-date, malformed, impossible calendar and out-of-range time values. The same validated values are used for Open Graph article timestamps, JSON-LD and visible `<time>` elements. Homepage article dates are also validated before rendering.
4. Implemented article hreflang output using Joomla's native content `AssociationHelper` route map. Current-language self link is emitted when the article has a concrete language; alternates are restricted to valid same-site URLs and the configured installation path; encoded dot-segment traversal, control characters and malformed language tags are rejected. No title/alias guessing is used.
5. Corrected homepage publication-window comparison to use the Joomla application UTC clock passed from `index.php`, rather than database-server `CURRENT_TIMESTAMP` timezone. Invalid/missing injected timestamps safely fall back to UTC `gmdate()`. Ordering falls back to `created` when `publish_up` is null or zero-date.
6. Normalized homepage language input using `Factory::getLanguage()->getTag()` rather than the template object's possibly differently-cased language property.
7. Corrected `templateDetails.xml` to `<inheritable>0</inheritable>` for the Cassiopeia child-template contract.
8. Added tests and documentation for these behaviors; updated validator enforcement.

## Verification run

All PHP test files executed individually and passed:
- Article language alternates: 13 assertions.
- Article navigation: 19 assertions.
- Article override contract: 35 assertions.
- Article presentation: 50 assertions.
- Asset loading contract: 8 checks.
- Component shell: 7 assertions.
- Content presentation contract: 15 checks.
- Homepage content: 52 assertions.
- Homepage data-loading contract: 5 checks.
- Language switcher contract: 8 assertions.
- Module chrome: PASS.

JavaScript tests:
- Content enhancements: 6 assertions.
- Navigation: PASS (open/close, ARIA, Escape focus restoration, outside click, link click, breakpoint reset, no-menu fallback).

`python3 tests/validate.py` — PASS after the latest source edits. PHP syntax checks are included recursively by the validator.

## Implemented source coverage (static source evidence)

- Cassiopeia child manifest, 23 agreed module positions, `ourspace` module chrome.
- Full template, component-only, error and offline shells.
- Bilingual English/Simplified Chinese language files and native Joomla language-switcher integration contract.
- Responsive navigation, accessibility states, skip links, forced-colors and print styles.
- Conditional Web Asset Manager assets; homepage CSS only on homepage, article/Finder assets only on matching views, component-only asset parity.
- Homepage data provider, category association resolution, access/language/publication filters, section layout, module precedence and safe local image paths.
- Article override: metadata, validated dates, canonical URL, Open Graph/Twitter, JSON-LD, source custom fields, hero image/caption, plugin events, reading time, TOC, share/copy/print, gallery, related articles and previous/next navigation.
- Native article association-based hreflang route map with same-site validation.
- Category/Finder content presentation, pagination, advanced search and clear-query enhancement.

## Still not verified / outstanding

- Joomla 6.1.2 live installation, template inheritance discovery and actual PHP runtime integration.
- Actual Joomla association records and generated language-specific routes/Itemid behavior on `space.xo.je`.
- Real MariaDB query execution, schema/collation behavior and UTC publication boundary behavior on the host.
- Web Asset Manager output, HTTP asset requests/cache behavior and real Joomla component/module DOM.
- Browser visual review, responsive viewport testing, keyboard and screen-reader testing.
- Source custom fields `source`, `source_name`, `source_url` must exist in Joomla admin; template does not auto-create them.
- Final complete installable ZIP, clean extraction/install package verification and deployed-site smoke test.
- Current Library synchronization. The previous upload quota failure means no claim is made that this source is synced to Library.

## Integrity notes

The current source tree in `/mnt/data/ourspace_work/` is the active working copy in this runtime. The old batch10 archive is a recovery baseline only. Do not overwrite the active tree with batch10. A fresh complete source snapshot should be created at the next handoff after local checks and SHA-256 inventory generation.


## Continuation audit — article navigation category-extension boundary

The article navigation provider joined Joomla's shared `#__categories` table and filtered published/access/language state, but did not explicitly constrain `c.extension`. Added `c.extension = 'com_content'` to the common query builder so related and adjacent article candidates cannot be accepted through a category row owned by another Joomla component. Added a focused regression assertion.

Also reconciled stale chronological progress statements: tag-aware related ranking is implemented in a later batch; older recency-only descriptions now explicitly state they are historical.

Verification: all PHP and JavaScript test suites pass; `tests/validate.py` passes; all 54 SHA-256 inventory entries verify. Runtime/database/browser testing remains outstanding.


## 2026-12-29 — batch12 exact recovery and batch13 continuation

The user supplied the exact batch12 archive as a conversation attachment. Its actual archive SHA-256 was computed and matched the historical recorded value `d7b7e1578a1b914e8ada5e567baaca39df72485439a7f1050bb797faeae055f7`. The archive was listed and extracted; all 54 files in the embedded source inventory passed SHA-256 verification. This supersedes the earlier inability to read the Library imported archive.

Batch13 changed `src/ArticleLanguageAlternates.php` and `tests/test_article_language_alternates.php`. The URL validation formerly differed between the candidate-row and Joomla route-map APIs; it is now centralized. Both APIs reject malformed language tags, foreign origins/ports, paths outside the installation directory, encoded traversal/separators (up to three decode passes), control characters, backslashes and credentials. Fragments are removed from emitted alternate URLs; query strings are preserved for Joomla non-SEF routes.

Verification: `tests/validate.py` PASS; all 11 PHP suites PASS (hreflang 22 assertions); both JS suites PASS. Joomla 6.1.2 runtime, production DB, browser and deployed-site behavior remain unverified.


## 2026-12-29 — batch14 continuation audit

Batch13 was restored from Library by materializing the exact raw archive, confirming archive SHA-256 `438cfce0264142477d00f00d735faa2368715b4ce009c2e7c31e2c8cf59121c28`, extracting it, and verifying all 55 inventory entries before editing.

Batch14 identified a boundary weakness in the three-pass URL-path decoding checks: a path encoded more times than the bound could remain partially encoded. Four validators now decode up to eight times and additionally reject residual encoded dot/separator/backslash/control octets. Regression coverage was added for deeper encoding in local media paths and both hreflang APIs.

Verification: `python3 tests/validate.py` PASS; all PHP and JavaScript suites PASS. Latest focused counts: hreflang 24, article presentation 51, homepage content 53, article navigation 20, article override 35. No live Joomla, database, browser or deployment test was performed.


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

## batch24 follow-up audit (2026-12-31)
- Article clipboard fallback now guarantees temporary textarea cleanup via `finally`.
- Gallery focus restoration covers native dialog close and non-native Escape fallback.
- Five regression assertions added and included in the master validator.
- Master validator passes. Browser and deployed Joomla verification remain outstanding.
