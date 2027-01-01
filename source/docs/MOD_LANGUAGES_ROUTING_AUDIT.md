# Joomla 6.1 native `mod_languages` routing audit

## Source reviewed

The routing contract below was checked against Joomla's 6.1 development source for `modules/mod_languages/src/Helper/LanguagesHelper.php`:

- <https://raw.githubusercontent.com/joomla/joomla-cms/6.1-dev/modules/mod_languages/src/Helper/LanguagesHelper.php>
- The source currently identifies the `getLanguages()` flow at lines 39–128. Re-check the exact installed Joomla 6.1.x patch release before treating this as a production-runtime guarantee.

This is a source review, not a claim that the user's installed Joomla 6.1.2 runtime was executed. The upstream branch can change after this audit.

## Native resolution order

When multilingual support is enabled, the helper prepares the active menu item's associations and the current component's association map. For each available language, the current source applies this order:

1. **Component association** — if the current component association map contains the target `lang_code`, Joomla routes that associated component item. This takes precedence over the active menu item's association.
2. **Active menu association** — otherwise, if the active menu item has an associated menu item for the target language and `getItem()` can resolve it, Joomla routes with that associated menu item's `Itemid`.
3. **Wildcard active menu** — otherwise, if the active menu item is language `*`, Joomla retains that active menu item's `Itemid` and adds the target language's SEF code.
4. **No target association** — for a non-active target language, Joomla falls back to that language's default home menu item (or the `*` default where applicable). For the already-active language it retains the current request path and query.
5. **Multilingual disabled** — Joomla routes to the `*` default menu item.

The helper also filters languages by installed frontend language, existence of a default menu item, and the language access level. Do not assume that every configured Content Language will necessarily appear in the module.

## Implications for Our Space

- A translated article association can win over a menu association. This is Joomla's native behavior; the template must not reorder it or manufacture a menu target.
- A translated category association may be supplied by the component association service. Whether it is available depends on the active component and its association implementation.
- A valid menu association is the next fallback, not the first choice.
- If neither component nor menu association resolves, expect the target language home page unless the active menu item is `*`.
- A translated category can have a valid category-level association and still resolve to a component route without the site's preferred category menu alias. The template must not invent an `Itemid` to make the URL look cleaner.
- The template renders the native module in the `menu` position once, within the primary-navigation `<nav>`. It does not generate switch links or duplicate Joomla's association lookup.

## Required live-site verification matrix

Run these cases on the actual site after confirming the System - Language Filter plugin and Content Languages are configured:

| Current page | Target language setup | Expected native behavior to verify |
|---|---|---|
| Associated menu item | Both menu items associated | Switch to associated menu item and its native `Itemid` |
| Article with article association | Article translations associated | Component/article association route takes precedence |
| Category with category association | Category translations associated | Component/category association route is used when exposed by the component |
| Associated component item and menu item both exist | Both association types exist | Component association wins in Joomla 6.1 source |
| Unassociated item under language-specific menu | No component/menu association | Target language default home menu |
| Item under `*` menu | No target association | Retain active wildcard menu `Itemid` with target language |
| Target language lacks a default menu item | No default menu | Target language omitted by native helper |
| Restricted language | User lacks language access | Target language omitted by native helper |

Record the actual generated URL, resolved menu item, and final destination for each case. Do not mark this matrix complete based on source inspection or static tests.

## Known verification boundary

The repository does not include Joomla core or the production database. The static suite can prove only that Our Space delegates language switching to the native module and does not add a competing resolver. It cannot prove the live association rows, plugin configuration, access filtering, `Itemid`, SEF output, redirects, or browser behavior.
