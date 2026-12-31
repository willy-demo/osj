# Primary navigation keyboard lifecycle

## Behavior
- The mobile menu is a disclosure controlled by the template toggle; `aria-expanded` reflects the open state.
- Escape closes an expanded menu and restores focus to the toggle.
- Activating a navigation link closes the mobile menu.
- Clicking outside the header closes the menu.
- Moving keyboard focus between the menu, toggle, and header search does not close it.
- Moving focus beyond the header (for example, tabbing past the last header control) closes the expanded menu.
- Crossing into the desktop breakpoint resets the mobile disclosure state.
- Without JavaScript, the navigation remains visible and the JS-only toggle remains hidden.

## Change in batch26
The previous implementation only closed the menu on Escape, link activation, outside click, or desktop breakpoint change. Keyboard focus could leave the header with Tab while the mobile menu remained visually expanded. A `focusout` handler on the header now closes the menu only when `relatedTarget` is outside the complete header. This preserves focus movement between navigation, toggle, and search controls.

## Verification boundary
The Node-based navigation harness verifies focus movement inside and outside the header. Actual assistive-technology announcements, Joomla-generated menu markup, and browser focus behavior still require testing in the deployed Joomla environment.
