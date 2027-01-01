# Joomla native menu submenu accessibility boundary

## Exact Joomla 6.1.2 source reviewed

This review is pinned to the official Joomla CMS **6.1.2** release tag:

- `modules/mod_menu/tmpl/default.php` — native menu and submenu-toggle markup.
- `build/media_source/mod_menu/js/menu.es6.js` — submenu initialization, ARIA state, pointer and keyboard behavior.
- `modules/mod_menu/src/Helper/MenuHelper.php` — menu-item selection and link preparation.

The native module renders a root `ul.mod-menu.mod-list.nav`, nested `ul.mod-menu__sub` lists, and `button.mod-menu__toggle-sub[aria-expanded]` controls. The native script initializes nested lists with `aria-hidden="true"`, assigns IDs and `aria-controls`, and updates `aria-hidden` / `aria-expanded` as submenus open and close. It also provides keyboard navigation.

## Finding: nested-span click target in Joomla 6.1.2

The 6.1.2 source's `Nav.onClick()` guard contains this selector:

```js
event.target?.closest('[aria-expanded')
```

The selector is missing its closing `]`. When the click target is a child element inside the submenu toggle button (the native chevron or visually-hidden label span), the button itself does not become `event.target`; the guard attempts to evaluate the malformed selector and the browser's `Element.closest()` throws a `SyntaxError`. The native submenu toggle handler therefore does not reach its toggle logic for that click target. Clicking the button surface itself does not take that failing branch.

This is an upstream Joomla 6.1.2 source defect, not a template-owned routing or state-management defect. Our Space does not modify Joomla core files.

## Our Space compatibility correction

The template applies:

```css
.os-header__navigation .mod-menu__toggle-sub>*{pointer-events:none}
```

This makes pointer clicks on the native icon/label descendants target the button itself, whose `aria-expanded` attribute satisfies the native handler's first guard condition. It preserves the Joomla button, its accessible name, keyboard operation, and native ARIA state machine; it does not introduce a parallel submenu controller.

The template continues to:
- Reveal only submenus whose native state is `aria-hidden="false"` when template JavaScript is active.
- Hide closed native submenus from display and keyboard focus.
- Keep the no-template-JavaScript fallback, where nested lists remain visible.
- Keep Joomla's native `mod_menu` module output and its native routing.

## Verification

`tests/test_menu_accessibility_contract.php` guards:
- Native Joomla menu render point and disclosure control wiring.
- State-aware desktop and mobile submenu selectors.
- The child-span pointer-target compatibility rule.

The contract test is static. It does not execute Joomla's bundled menu script in a browser.

## Live verification still required

On the installed Joomla 6.1.2 site, test:
1. Click the submenu toggle button surface.
2. Click directly on its chevron icon and visually-hidden label hit area.
3. Operate the submenu with keyboard Space, Enter, arrow keys, and Escape.
4. Verify `aria-expanded` and `aria-hidden` remain synchronized.
5. Verify desktop hover/focus and mobile disclosure behavior at the 900px breakpoint.
6. Confirm focus visibility and screen-reader announcements.

Do not mark this matrix complete from source review or static CI alone.
