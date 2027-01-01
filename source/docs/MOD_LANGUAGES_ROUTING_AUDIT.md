# Joomla 6.1.2 native `mod_languages` routing and markup audit

## Exact source reviewed

This audit is pinned to the official Joomla CMS **6.1.2** release tag, not a moving development branch:

- `modules/mod_languages/src/Helper/LanguagesHelper.php` — language availability, associations, URL selection and fallback.
- `modules/mod_languages/tmpl/default.php` — actual frontend module markup for inline and dropdown modes.
- `libraries/src/Component/Router/Rules/MenuRules.php` — component menu lookup and language-aware `Itemid` preprocessing.
- `libraries/src/Component/Router/Rules/NomenuRules.php` — menu-less route construction.
- `components/com_content/src/Helper/RouteHelper.php` and `components/com_content/src/Service/Router.php` — article/category route query and nested category segments.

Official source tag: `https://github.com/joomla/joomla-cms/tree/6.1.2`.

This is a source review against the 6.1.2 tag. It does **not** mean the user's installed Joomla runtime, database associations, or browser output have been executed or verified.

## Native resolution order

When multilingual support is enabled, `LanguagesHelper::getLanguages()` prepares active-menu associations and the current component's association map. For each available language, it applies this order:

1. **Component association** — if the current component association map contains the target `lang_code`, Joomla routes that associated component item. This takes precedence over the active menu item's association.
2. **Active menu association** — otherwise, if the active menu item has an associated menu item for the target language and `getItem()` resolves it, Joomla routes with that associated menu item's `Itemid`.
3. **Wildcard active menu** — otherwise, if the active menu item is language `*`, Joomla retains that active menu item's `Itemid` and adds the target language's SEF code.
4. **No target association** — for a non-active target language, Joomla falls back to that language's default home menu item (or the `*` default where applicable). For the already-active language it retains the current request path and query.
5. **Multilingual disabled** — Joomla routes to the `*` default menu item.

The helper also filters languages by installed frontend language, existence of a language-specific default home menu item, and language access level. A configured Content Language is not guaranteed to appear in the module.

## Native module markup and template styling contract

The Joomla 6.1.2 default **inline** layout emits this structure (omitting dynamic IDs and link attributes):

```html
<div class="mod-languages">
  <p class="visually-hidden">...</p>
  <ul class="mod-languages__list lang-inline">
    <li><a href="...">English</a></li>
    <li class="lang-active">
      <a aria-current="true" href="...">中文</a>
    </li>
  </ul>
</div>
```

Important details:

- The language list is a `ul.mod-languages__list` with direct `li` children; the active item uses `.lang-active`.
- The active link uses `aria-current="true"`, not necessarily `aria-current="page"`.
- With the default inline layout, the active-language link points to the current URI; other language links use Joomla's `Route::_()` on the URL selected by the helper.
- Dropdown mode has a different `.mod-languages__select` / `.dropdown-menu` structure and loads Bootstrap dropdown behavior. The current Our Space styling recommendation is **inline list**, not dropdown.
- The template must style the native module without replacing its markup or assuming the active link is a translated association URL.

Our Space renders the module once inside the primary-navigation `<nav>`. The generic navigation list rules and the scoped `.mod-languages` rules apply to the native inline list. The mobile navigation disclosure controls the containing navigation panel; the language list remains inside that panel.

## Implications for Our Space

- A translated article association can win over a menu association. This is Joomla's native behavior; the template must not reorder it or manufacture a menu target.
- A translated category association may be supplied by the component association service. Whether it is available depends on the active component and its association implementation.
- A valid menu association is the next fallback, not the first choice.
- If neither component nor menu association resolves, expect the target language home page unless the active menu item is `*`.
- A translated category can have a valid category-level association and still resolve to a component route without the site's preferred category menu alias. The template must not invent an `Itemid` to make the URL look cleaner.
- The template renders the native module in the `menu` position once, within the primary-navigation landmark. It does not generate switch links or duplicate Joomla's association lookup.

## Required live-site verification matrix

Run these cases on the actual site after confirming the System - Language Filter plugin and Content Languages are configured:

| Current page | Target language setup | Expected native behavior to verify |
|---|---|---|
| Associated menu item | Both menu items associated | Switch to associated menu item and its native `Itemid` |
| Article with article association | Article translations associated | Component/article association route takes precedence |
| Category with category association | Category translations associated | Component/category association route is used when exposed by the component |
| Associated component item and menu item both exist | Both association types exist | Component association wins in Joomla 6.1.2 source |
| Unassociated item under language-specific menu | No component/menu association | Target language default home menu |
| Item under `*` menu | No target association | Retain active wildcard menu `Itemid` with target language |
| Target language lacks a default menu item | No default menu | Target language omitted by native helper |
| Restricted language | User lacks language access | Target language omitted by native helper |
| Active language display | Inline layout, active item shown | Active link uses current URI and `aria-current="true"` |
| Mobile navigation | Viewport at/below 700px | Menu and language module remain inside the toggled navigation panel |

Record the actual generated URL, resolved menu item, and final destination for each case. Do not mark this matrix complete based on source inspection or static tests.

## Known verification boundary

The repository does not include Joomla core or the production database. The static suite can prove only that Our Space delegates language switching to the native module and documents the exact native markup contract. It cannot prove live association rows, plugin configuration, access filtering, `Itemid`, SEF output, redirects, visual layout, or browser behavior.
