# Our Space article detail integration

## Files added in this development batch

- `src/ArticlePresentation.php`: runtime-independent helpers for H2/H3 table-of-contents anchors, reading-time estimation, safe absolute HTTP(S) URLs, and excerpts.
- `html/com_content/article/default.php`: Joomla `com_content` article layout override. It keeps Joomla content plugin event output (`afterDisplayTitle`, `beforeDisplayContent`, `afterDisplayContent`) and uses the article item prepared by the component.
- `media/css/article-enhancements.css`: article header, metadata, hero image/caption, toolbar, table of contents, body typography, and print behavior.
- `media/js/article-enhancements.js`: accessible copy-link interaction with Clipboard API and a legacy fallback.

## Metadata and source fields

The override reads the standard Joomla article properties for title, author, created/modified/publish dates, category, metadata description and image JSON. Joomla article display parameters for author, created date, modified date and category are respected when available.

Optional source attribution is read from Joomla custom fields with aliases:

- `source` or `source_name`: displayed source label.
- `source_url`: linked only when it is an absolute HTTP(S) URL without credentials or unsafe characters.

Create those fields in Joomla if source attribution is required. The template does not create or alter custom-field definitions.

## SEO behavior

The override sets page description, Open Graph article metadata, Twitter card metadata, canonical link, and schema.org Article JSON-LD. JSON-LD is encoded with the JSON_HEX flags to prevent script-context injection. The canonical route uses Joomla's Content RouteHelper when available and a component route fallback otherwise.

## Asset loading

The article CSS and JS are registered in `joomla.asset.json` and loaded by `index.php` only for `com_content` article views. They are included in the existing media CSS/JS install payload through the manifest's folder declarations.

## Runtime boundaries

Local tests validate helper behavior, PHP syntax, static integration contracts, manifest/asset registration, and language-key parity. They do not execute Joomla's real article view, Content RouteHelper, plugin events, custom-field hydration, document metadata rendering, database access, or browser clipboard/print behavior. Those require Joomla 6.1.2 runtime/browser testing.

## Follow-up integration: body image viewer and native tags

- Article body images now receive a dependency-free gallery viewer when their source is a normal image URL. Images linked to non-image resources are deliberately excluded so document/download links keep their native behavior.
- The viewer uses the native `<dialog>` element where supported, provides previous/next controls for multi-image articles, supports left/right keyboard navigation and Escape through dialog semantics, restores focus to the activating image, and exposes localized accessible labels.
- Captions are taken from the containing figure's `figcaption`, then `data-caption`/`title`; alt text remains the image alternative text and is not misused as a caption.
- Native Joomla article tags are rendered through `Joomla\CMS\Layout\LayoutHelper::render('joomla.content.tags', ...)` only when Joomla has populated `itemTags`.
- Joomla-native category blog/list and Finder result pages receive additional editorial layout styling without replacing their core layouts or data models.

### Follow-up verification boundary

The gallery has been syntax-checked and statically contract-tested. It has not been exercised in a real browser, mobile Safari, or assistive technology. Native tag hydration and category/Finder markup still require verification on the installed Joomla 6.1.2 site.

## Related and adjacent article navigation

The article override now uses `src/ArticleNavigation.php` to retrieve up to three related articles from the same category and the immediate previous/next articles from that category. All three groups use the active language (plus Joomla's `*` language-neutral content), current user's authorised view levels, published article/category states, and current publish-up/publish-down windows. Adjacent ordering is deterministic by `created` and then `id`, so articles sharing a timestamp do not produce unstable neighbours. Joomla `RouteHelper` generates article routes; a component-route fallback is used if route generation throws.

This is a best-effort supplementary feature: lookup exceptions are caught so a database/query issue cannot take down the article body. Related articles are category-based in this implementation; tag-weighted ranking is not yet implemented. The query contract is covered by local source-level tests, but it has not been executed against the installed Joomla 6.1.2 database. Confirm category language/access behavior and route output on the live site before treating runtime integration as verified.

### Related-card presentation refinement

Related article records now include Joomla's `images` JSON field. The article layout renders an optional 16:9 intro/full-text image, an escaped plain-text excerpt capped at 150 characters, category label and title. Missing or unsafe image paths are omitted; thumbnails are lazy-loaded and decorative (`alt=""`) because the linked title supplies the card's accessible name. The summary remains plain text and is escaped at output.

A dedicated fake-database test now exercises early rejection of invalid article IDs/language/access levels, query count, capped result limit, language-neutral eligibility, publication windows, category scoping, current-article exclusion, image metadata selection, and deterministic neighbour ordering. This validates the generated query contract, not execution against Joomla's real database driver.


### Related article ranking update

Related article lookup accepts the current article's Joomla tag IDs. When tags exist, it aggregates matching rows from `#__contentitem_tag_map` for `com_content.article`, counts distinct shared tags, and ranks by shared-tag count before the stable `(created DESC, id DESC)` tie-break. Aggregation prevents duplicate cards when multiple tags match. When the current article has no tags, the provider omits the tag-map join and retains same-category recency ranking. This query contract is covered by the fake database test; it still requires execution against the target Joomla 6.1.2 database to validate the installed database driver's derived-table syntax and actual tag hydration.


## Media path validation hardening — 2026-12-27

Hero and related-card image paths now pass through `OurSpaceArticlePresentation::safeMediaPath()` before being prefixed with the Joomla site root. The helper accepts only site-relative media paths and rejects external schemes, protocol-relative paths, control characters, backslashes, and literal or percent-encoded traversal segments. This also removes the duplicated inline regular expressions that previously handled the two image contexts differently.

Local regression coverage includes accepted Joomla image paths and rejected external, protocol-relative, traversal, encoded traversal, backslash, and script-scheme inputs. This is path validation at the template layer; it does not replace filesystem/media-manager permissions.


## Native article page-break pagination preservation

The custom article override now preserves Joomla's prepared `item->pagination` markup and its four native placement combinations: top/bottom relative to the article, and top/bottom inline with the article body. It does not generate page URLs or replace Joomla's pagination model. The template integration contract asserts that all four placement branches remain present; CSS supplies wrapping, touch target sizing and visible keyboard focus. Static checks do not prove plugin-generated pagination behavior in the live Joomla runtime, so multi-page articles must still be exercised on the target site.
