# Our Space archive registry

## batch29 — 2026-12-31
- Version: 0.2.6
- Intended archive: `OurSpace_batch29_0.2.6_2026-12-31.tar.gz`
- Local archive SHA-256: `cb99efcfba414cda753db7a9a896481f248f66919c7ae7d99c7811b31809cf91`
- Archive size: 107,207 bytes
- Status: **PENDING — complete archive bytes are not present in this repository.**
- Do not treat this registry entry as the source archive.

## batch30 — 2026-12-31
- Version: 0.2.6 plus installer-payload audit and initial package builder.
- Local source archive SHA-256: `78e62bba4a56b1b413c965d77c03fe160ac3207402425064bab711963321d572`
- Status: **LOCAL ONLY — not yet uploaded as a complete source archive.**

## batch31 — 2026-12-31
- Version: 0.2.6 plus secure, reproducible package-builder hardening.
- Local source archive SHA-256: `6deb3adbcedbbaee328f203ea937eae64b54e25e1189065061a46833b8c65026`
- Installer ZIP SHA-256: `80b71a96d8cf82bfc7ea17ba16ea8d8cc6351254ac9b358fc309cbb10152638c`
- Reconstructed cumulative source archive in GitHub: `releases/OurSpace_Cassiopeia_Child_Source_Snapshot_2026-12-31_batch31.tar.gz`
- Published archive SHA-256: `231ac3bf5ed32a23284d205e61063359e304fe5d05709c1dcbbf5193acc31b5e` (134,230 bytes)
- Published installer: `releases/tpl_ourspace_0.2.6_batch31.zip`
- Published installer SHA-256: `91c23f71023798a80a3dd27c21ebf6f138eda779f36fabf17e2af031e4b37b3c` (44,621 bytes)
- GitHub Actions run 52993741138: **SUCCESS** — source validation, package build, archive creation and commit all succeeded.
- Status: **PUBLISHED AND CI-VERIFIED**. The workflow regenerated the cumulative archive from the verified batch28 baseline plus the recoverable batch31 delta. This is a rebuilt archive, so its SHA-256 and size differ from the former local-only tarball above.
- Library uploads are paused at the user's instruction; do not retry.


## batch42 — 2027-01-01 cumulative installer and source snapshot
- Template version: 0.2.6 (no Joomla template version bump; this is a source batch identifier).
- Installer target: `releases/tpl_ourspace_0.2.6_batch42.zip`.
- Source archive target: `releases/OurSpace_Cassiopeia_Child_Source_Snapshot_2027-01-01_batch42.tar.gz`.
- Both files and SHA-256 sidecars are generated from the cumulative `source/` tree after the complete regression suite and secure package-builder checks.
- Publication status: **PUBLISHED — CI run 53003963494 succeeded**. GitHub `main` read-back confirms both batch42 binary blobs and both SHA-256 sidecars exist. Installer ZIP: 44,876 bytes; source archive: 116,749 bytes. Sidecars record SHA-256 `0f80ccf42beccacc0bd3cacafe75b18a9a96ba4857a81125f2b841ff518271bb` (installer) and `9703d76bf62b87c1d347f416dee2fa608138c2cef5ccf7cb10f57952d520c195` (source archive). The connector can read the sidecar text and Git blob metadata but cannot independently download/re-hash the binary payload; hashes are therefore CI-generated and repository-read-back verified, not independently recomputed here.
- Earlier batch31-named artifacts are retained as historical files; they are not the batch42 deliverables.


## Current cumulative source refresh — batch43
- Batch43 source passed GitHub Actions run 53004603956. The workflow rebuilt and republished the cumulative installer and source archive using the existing batch42 artifact filenames.
- The filenames identify the release naming batch; after this refresh, the payload includes batch43 source. Binary re-hashing remains unavailable through the connected GitHub read interface.

## batch44 — verified
- GitHub Actions run `53004920840` passed all 11 workflow steps and republished the cumulative installer/source archive.
- Installer sidecar SHA-256: `dcc7e40ecf5d1383acb28899659bf41ef7a6488b546620c47131e8d5472709f1`.
- Source archive sidecar SHA-256: `2a3d2d4aa6659f2ddd5eddcd5bf386e29fb66e4fbf509ef4301b20de9c70140c`.
- Sidecar values are repository-read-back verified; the connected GitHub reader does not independently download/re-hash binary payload bytes.
## batch45
- Added executable regression coverage for the existing header behavior lifecycle and registered it in aggregate validation.
- CI and cumulative artifact refresh pending. This is simulated-DOM coverage, not live browser validation.


## batch45 CI correction
- Initial run `53005467149` failed in the simulated DOM test fixture because `classList.toggle()` was missing. The fixture was corrected; the rerun is pending.
## batch45 — verified
- Run `53005530752` passed all 11 steps, including the header behavior runtime test and cumulative package/source archive publication.
- Installer SHA-256 sidecar: `dcc7e40ecf5d1383acb28899659bf41ef7a6488b546620c47131e8d5472709f1`.
- Source archive SHA-256 sidecar: `57c1abe913f48b66aae18decc4e6e081b281eadfd781366b889284550b4dc617`.
- Sidecar values are read-back verified; binary payload bytes were not independently re-hashed.
## batch46 — verified
- GitHub Actions run `53006487699` passed all 11 steps and republished the cumulative installer and source archive.
- Installer SHA-256 sidecar: `32b8d9816f106a70a817faa82fc60c88d9cb008e1b1eef187b8bdec1c899860f`.
- Source archive SHA-256 sidecar: `2b14b871aced0b1c423f468a56ae38c8f1c18e02e870420696ffda184547a98c`.
- Sidecar values are repository-read-back verified; binary payload bytes were not independently re-hashed.

## batch47 — mobile navigation contract audit
- Added source assertions for navigation panel/toggle ARIA wiring, initial collapsed state, mobile visibility states, and the 900px/901px CSS/JavaScript breakpoint contract.
- No production behavior was changed. CI and cumulative artifact refresh pending; no live browser validation is implied.

## batch48 — Hero module/image structure contract
- Added six source assertions linking Hero CSS assumptions to the Joomla banner module and Our Space module chrome output.
- Registered in aggregate validation. CI and cumulative artifact refresh pending. This does not claim live browser rendering.


## 2027-01-01 — batch49: preserve tag relevance in related-article ordering
- Audit found a real query-construction defect in `src/ArticleNavigation.php`: the related-article query called Joomla `DatabaseQuery::order()` once for tag relevance and again for recency. Joomla's default `order()` behavior replaces the previous ORDER BY clause, so the second call discarded tag relevance. The existing fake query test incorrectly accumulated both calls and therefore masked the defect.
- Corrected the query to build one ORDER BY clause: `tag_match_count DESC, a.created DESC, a.id DESC` when tag matches are available; without tags it remains `a.created DESC, a.id DESC`.
- Corrected the fake query adapter to model Joomla's default replacement behavior and updated the regression assertion. This test now fails if a later `order()` call overwrites relevance ordering.
- CI and cumulative artifact refresh pending. No live Joomla database or browser test is claimed.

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
- batch51 CI run 53009147769 failed in the article-presentation TOC collision test; no installer/source archive was generated from that change.
- batch52 corrects the regex and adds single-quoted/unquoted ID collision tests. Publication remains pending successful CI.

## batch53 — close TOC reservation guard block
- batch52 CI run 53009436224 failed at PHP parsing; no installer/source archive was produced.
- batch53 is the brace correction. Publication pending CI.


## Batch 54
Pending CI validation: TOC heading ID parser/replacement now supports quoted and unquoted HTML id attributes; regression tests cover normalization and body-anchor collisions. Do not mark as released until the workflow succeeds.


## Batch 55
Pending CI validation: correct HTML attribute boundary matching for TOC IDs; regression tests added for `data-id` preservation and generated ID insertion.


## Batch 56
Pending CI validation: aligned the final TOC heading-ID presence check with the stricter HTML attribute boundary, completing the `data-id` correction.
