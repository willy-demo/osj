# Joomla com_content routing boundary

## Current rule

- Article links must be built through Joomla's `Joomla\\Component\\Content\\Site\\Helper\\RouteHelper::getArticleRoute()` and then passed through `Joomla\\CMS\\Router\\Route::_()`.
- The route helper receives the canonical `id:alias`, category ID, and article language. Do not replace it with a hand-built SEF path or an ID-only URL.
- `OurSpaceArticleRoutes` is the shared adapter for homepage cards, the article canonical URL, related articles, and previous/next navigation. It validates the record ID and a BCP-47-style Joomla language tag (including script and numeric-region subtags such as `zh-Hans`, `sr-Latn-RS`, and `es-419`) and retains category/language context in its non-SEF fallback. Invalid tags fail closed to Joomla’s all-language marker rather than being forwarded into a route.
- The article canonical URL must use the same `id:alias`, category ID, and language inputs as visible article links. This prevents SEO canonical metadata from describing a route generated with different inputs than the page navigation.
- The Joomla router is responsible for active menu context and SEF conversion. The template must not invent Itemid values or copy an unrelated active menu Itemid into a content route.
- Multilingual article alternates continue to originate from Joomla `AssociationHelper::getAssociations()`; the template only converts and validates the returned routes.

## Verification boundary

Automated tests cover route-helper arguments, fallback query context, valid multi-subtag language preservation, malformed input rejection, and call-site adoption. They do not prove actual Joomla 6.1.2 router output, menu-item selection, SEF behavior, or multilingual route resolution. Those require a live Joomla site with representative menu items and associated articles.
