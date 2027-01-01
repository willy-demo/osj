# Joomla 6 menu ARIA compatibility

## Issue
Joomla 6.1 menu JavaScript uses `aria-hidden="true"` for closed submenus and `aria-hidden="false"` for open submenus. A later Joomla 6.2 development change removes `aria-hidden="true"` from closed submenus; absence of the attribute must therefore not be interpreted as an open state.

## Template contract
- A submenu is considered open only when `aria-hidden="false"` is present.
- Desktop hover/focus styling must not expose a submenu whose state is closed or unspecified.
- With template JavaScript active, `:not([aria-hidden="false"])` hides both the Joomla 6.1 closed state (`true`) and the newer absent-attribute closed state.
- Mobile rules apply the same state contract with `display:none!important` to override generic nested-list display declarations.
- The template does not replace Joomla menu markup, toggle buttons, or route generation.

## Verification boundary
The static contract test checks both closed-state representations and the explicit open state. A live Joomla 6.1.2 and later 6.2 runtime/browser check remains required before deployment.
