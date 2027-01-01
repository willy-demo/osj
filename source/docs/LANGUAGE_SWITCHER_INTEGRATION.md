# Our Space language switcher integration

## Implementation decision

Our Space uses Joomla's native `mod_languages` module as the association and routing authority. No standalone `LanguageMenuResolver.php` exists in the recovered source tree, and the template does not implement a parallel language-routing layer.

The module is assigned to the existing `menu` module position, inside the single primary-navigation landmark. Joomla's native module determines the target URL from component associations, menu associations, wildcard menu context, and its home-menu fallback. The exact Joomla 6.1.2 source review, native markup contract and live verification matrix are documented in `docs/MOD_LANGUAGES_ROUTING_AUDIT.md`.

## Administrator configuration

In the Simplified Chinese Joomla administrator:

1. Open **内容 / 网站模块** (wording can vary slightly with administrator language).
2. Create or edit the **语言切换** (`mod_languages`) module.
3. Set its position to `menu` — the same position as the primary menu.
4. Publish it on all pages and for the intended visitor access level.
5. Set module ordering after the primary menu module so the language links follow the main navigation.
6. Recommended presentation: **inline list**, show active language, native language names; flags are optional. Avoid dropdown mode unless its Bootstrap dropdown behavior is separately verified in the site's installed template/runtime.
7. Confirm that **System - Language Filter** is enabled, the English and Chinese Content Languages are published, and each language has a published default home menu item.
8. Associate corresponding English and Chinese menu items in Joomla's menu association interface. Associate translated articles and categories where those translations exist.

The module is rendered once by `index.php` because Joomla renders all published modules assigned to a position in one `<jdoc:include>` call. The Joomla 6.1.2 inline layout uses `.mod-languages__list.lang-inline`, `.lang-active`, and `aria-current="true"`; existing `.mod-languages` rules in `media/css/layout.css` and `media/css/responsive.css` style it within the navigation.

## Routing behavior and boundaries

- Joomla's native `mod_languages` generates the switch links and resolves associations; the template does not construct `Itemid` values.
- The Joomla 6.1.2 source precedence is: component association, active-menu association, wildcard active-menu context, then target-language default home menu. The already-active language retains the current request path/query.
- Missing component/menu associations do not cause the template to guess a translation from titles, aliases, or numeric IDs.
- The native module filters languages that lack a frontend language, a language-specific default home menu item, or the required access level.
- In the default inline layout, the active-language anchor points to the current URI and carries `aria-current="true"`; do not treat that anchor as proof of a translated article association.
- This source review does not execute the installed Joomla 6.1.2 runtime or verify the real site's association rows, plugin settings, SEF output, or browser behavior.

## Regression checks

- `tests/test_language_switcher_contract.php` checks the menu position, single render point, navigation landmark, and responsive styling.
- `tests/test_language_switcher_routing_contract.php` checks native-module delegation, the pinned Joomla 6.1.2 source reference, native inline markup semantics, and the documented fallback/live-verification matrix.
- These are repository/source-contract checks only. They do not execute Joomla's module helper or prove actual language-switch destinations.
