# Article language alternates (hreflang)

## Implementation

- The article override uses Joomla's native `Joomla\Component\Content\Site\Helper\AssociationHelper::getAssociations($id, 'article')` route map.
- Joomla's helper is responsible for resolving actual `com_content.item` associations and applying its native publication/date-window/access filtering. The template does not guess associations from matching titles, aliases, or article IDs.
- `OurSpaceArticleLanguageAlternates::buildFromRoutes()` removes the current language, wildcard `*`, empty tags, duplicate language tags, invalid routes, and any route that escapes the configured site's scheme/host/port or installation subdirectory.
- The current article's canonical URL is emitted as its self-referencing hreflang link only when its language is not `*`.
- Each accepted associated route is emitted as `<link rel="alternate" hreflang="...">` through Joomla's document API.
- The resolver fails closed. If Joomla's association helper is unavailable or throws, the canonical page still renders and no guessed alternate is emitted.

## Verification

- `tests/test_article_language_alternates.php`: 12 assertions covering valid routes, current-language exclusion, wildcard exclusion, duplicate tags, cross-domain routes, invalid roots and relative routes.
- `tests/test_article_override_contract.php`: verifies native helper integration and output contract.
- Full local validator and PHP lint pass.

## Runtime boundary

Not yet verified against the site's live Joomla 6.1.2 installation, its real article association records, language menu Itemid routing, multilingual SEF configuration, or rendered response headers/head markup. The native Joomla helper's filtering behavior is based on the Joomla 6.1.x source API; live behavior must still be confirmed on the deployed site.


## Navigation language-tag consistency

The adjacent/related navigation helper validates language tags using the same conservative BCP-47 token pattern as the article route adapter. This allows Joomla content language tags with script, variant, or numeric-region subtags (for example `zh-Hans`, `sr-Latn-RS`, `es-419`) to reach the native route adapter unchanged. Malformed tags still fail closed. This is covered by `tests/test_article_navigation.php`; production language records and rendered links still require live-site verification.
