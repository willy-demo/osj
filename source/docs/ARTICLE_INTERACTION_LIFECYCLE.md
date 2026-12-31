# Article interaction lifecycle (batch24)

## Scope
This change hardens the existing article share-copy fallback and native image-gallery lifecycle without changing article markup, route generation, or the visual design.

## Changes
- The temporary textarea used by the legacy clipboard fallback is now removed in a `finally` block, including when selection or `execCommand('copy')` throws.
- Native `<dialog>` closure (including the browser's Escape-key path) restores focus to the image that opened the gallery.
- The non-native-dialog fallback now handles Escape and restores focus to its trigger.
- The stored trigger reference is cleared after focus restoration to avoid retaining stale DOM references.
- Template/asset version advanced from 0.2.0 to 0.2.1 so Joomla can distinguish the updated asset manifest/template revision.

## Verification
`tests/test_article_enhancements_contract.php` checks the lifecycle guarantees and is included in `tests/validate.py`.

## Runtime boundary
These are source-level regression contracts. Actual clipboard permissions, native dialog behavior, browser assistive-technology behavior, and fallback behavior on older browsers still require browser testing on the deployed Joomla site.
