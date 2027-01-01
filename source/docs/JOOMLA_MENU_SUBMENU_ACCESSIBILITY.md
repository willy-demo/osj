# Joomla native menu submenu accessibility boundary

## Finding
The template keeps Joomla's native `mod_menu` output and native submenu toggle behavior. The responsive stylesheet previously forced every nested menu list to `display:block`, `visibility:visible`, and `opacity:1`. Joomla 6.1's native menu script marks closed submenu lists with `aria-hidden="true"` and updates that state when the native submenu toggle is activated.

That created a state mismatch on mobile: CSS could expose descendants visually and to keyboard focus while Joomla still marked the same submenu hidden to assistive technology. Desktop hover/focus rules could also reveal a submenu whose native state was still closed.

## Change
- Desktop hover/focus reveal is restricted to submenus not marked `aria-hidden="true"`.
- When template JavaScript is active, a native submenu with `aria-hidden="true"` is removed from display.
- A submenu with `aria-hidden="false"` is shown using Joomla's native state.
- The mobile layout no longer overrides the closed state with its generic nested-list display rule.
- When JavaScript is unavailable, the existing CSS fallback remains: nested lists are visible on mobile and hover/focus can expose desktop submenus because no `aria-hidden` state is present.
- No Joomla core files, `mod_menu` overrides, route construction, or custom submenu state manager were introduced.

## Verification
`tests/test_menu_accessibility_contract.php` guards the state-aware selectors and native module render point. The master validator runs this contract.

## Boundary
The source behavior was checked against Joomla 6.1 source documentation and the 6.1.0-rc2 default menu layout. This is not a live Joomla 6.1.2 runtime test. The installed patch release, actual `mod_menu` settings, browser focus sequence, screen-reader output, and nested-menu interaction must still be verified on the site.
