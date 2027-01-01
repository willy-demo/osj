# Homepage multilingual category associations

## Purpose

The homepage editorial sections retain stable canonical English aliases (`markets`, `investing`, `economy`, `companies`, `technology`, `insights`) while allowing translated Joomla categories to use different aliases and category IDs.

## Resolution model

`OurSpaceHomepageContent::resolveCategoryId()` resolves the category row separately from the article query. It does not infer a translated category from a matching alias or from the first returned article.

- The association anchor is located by the stable alias, `extension = com_content`, and canonical taxonomy language `en-GB` or `*`. This prevents an unrelated category in another language with a coincidentally identical alias from selecting a different association group.
- The anchor's association group is resolved through `#__associations` using Joomla's `com_categories.item` context. A canonical anchor must have exactly one distinct association key in that context; duplicate rows with the same key are harmless, but multiple distinct keys fail closed rather than merging unrelated groups.
- The selected category row must itself be published, belong to `com_content`, be accessible to one of the current user's authorised view levels, and have the active language or `*`.
- Exact active-language rows are preferred over `*` fallback rows. When both are available, the canonical alias is preferred as a deterministic tie-breaker.
- Invalid aliases/languages, missing associations, unpublished categories, wrong extensions, and inaccessible categories fail closed to category ID `0` and no category route.
- The category route is generated from the resolved category ID with Joomla's native `ContentRouteHelper::getCategoryRoute()` and `Route::_()`. The template does not invent menu `Itemid` values.

Article retrieval is bound to the exact resolved category ID used by the section's “View all” route. It also enforces article and category publication, extension, access, active-language/`*`, and publication-window constraints. It does not repeat the alias/association-group predicate: doing so could mix articles from duplicate canonical-alias groups while the category route targets only one resolved row. The resolved category ID does not depend on whether any articles exist, so an empty but valid translated category still has a working “View all” destination.

## Verification

The homepage suite executes the generated category resolver SQL against an in-memory SQLite schema. Coverage includes translated categories, duplicate canonical aliases in separate groups, duplicate wildcard aliases, en-GB-over-wildcard anchor priority, malformed anchors with multiple distinct association keys (fail closed), wrong association contexts, published/access/extension/language filters, and missing canonical anchors. It also executes the generated article query against SQLite to verify exact category binding, language, access, state, and publication windows. The suite additionally retains fake-database contract coverage.

## Runtime boundary

SQLite integration proves that the generated SQL executes and that the covered association edge cases behave as expected on SQLite. It does **not** prove behavior on a live Joomla database, MySQL/PostgreSQL, the installed site's actual `#__associations` rows, menu `Itemid`, or Joomla 6.1.2 SEF routing. Those still require verification on the installed site.
