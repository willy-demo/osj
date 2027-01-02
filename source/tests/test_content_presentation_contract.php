<?php
$root = dirname(__DIR__);
$css = file_get_contents($root . '/media/css/content.css');
$doc = file_get_contents($root . '/docs/CONTENT_DISCOVERY_INTEGRATION.md');
$articleCss = file_get_contents($root . '/media/css/article-enhancements.css');
$checks = [
    'article adjacent and related-card titles wrap long unbroken strings' => str_contains($articleCss, '.os-article__adjacent-link strong') && str_contains($articleCss, '.os-article__related-card h3') && substr_count($articleCss, 'overflow-wrap:anywhere') >= 2,
    'article title wrapping declarations stay inside valid CSS rule blocks' => str_contains($articleCss, 'line-height:1.4;overflow-wrap:anywhere}') && !str_contains($articleCss, '};overflow-wrap:anywhere.'),
    'mobile category blog and leading items collapse to one column' => str_contains($css, '@media(max-width:700px){.com-content-category-blog .blog-items,.com-content-category-blog .items-leading{display:grid;grid-template-columns:minmax(0,1fr)}'),
    'mobile category child cards collapse to one column' => str_contains($css, '.os-main .com-content-category.category-list .cat-children {') && str_contains($css, 'grid-template-columns: minmax(0, 1fr);'),
    'Joomla 6.1.2 category article table remains scrollable on mobile' => str_contains($css, '.com-content-category__table') && str_contains($css, 'min-width: 560px') && str_contains($css, '.com-content-category__articles'),
    'category list targets the native Joomla 6 wrapper rather than the removed legacy wrapper' => str_contains($css, '.com-content-category.category-list') && !str_contains($css, '.com-content-category-list'),
    'Joomla 6 leading items use the shared blog-items/blog-item markup and receive lead-story styling' => str_contains($css, '.com-content-category-blog .blog-items,.com-content-category-blog .items-leading') && str_contains($css, '.blog-items > .blog-item:first-child') && str_contains($css, 'grid-column: 1 / -1') && !str_contains($css, '.items-leading > .leading:first-child'),
    'Joomla 6 leading article image receives wide ratio through its blog-item wrapper' => str_contains($css, '.blog-items > .blog-item:first-child .item-image img') && str_contains($css, 'aspect-ratio: 21 / 9') && str_contains($css, 'aspect-ratio: 16 / 9'),
    'lead image receives wide editorial ratio' => str_contains($css, 'aspect-ratio: 21 / 9'),
    'mobile lead image returns to standard ratio' => str_contains($css, 'aspect-ratio: 16 / 9'),
    'Joomla category child groups use native div wrappers' => str_contains($css, '.com-content-category.category-list .cat-children') && str_contains($css, '.com-content-category.category-list .com-content-category__children') && str_contains($css, 'grid-template-columns: repeat(2, minmax(0, 1fr))'),
    'finder result descriptions receive readable measure' => str_contains($css, '.com-finder__result__description') && str_contains($css, 'line-height: 1.7'),
    'reduced-motion behavior is respected' => str_contains($css, '@media (prefers-reduced-motion: reduce)'),
    'content presentation scope documents the native Joomla leading-item markup' => str_contains($doc, 'blog-items items-leading') && str_contains($doc, 'blog-item') && str_contains($doc, 'Child-category links'),
    'category pagination has clear active and disabled states' => str_contains($css, '.pagination .page-item.active .page-link') && str_contains($css, '.pagination .page-item.disabled .page-link'),
    'pagination controls retain touch-friendly dimensions' => str_contains($css, 'min-width: 42px') && str_contains($css, 'min-height: 42px'),
    'Finder pagination retains native Joomla pagination markup with touch-sized links' => str_contains($css, '.com-finder-search .com-finder__pagination .pagination') && str_contains($css, '.com-finder-search .com-finder__pagination .page-link') && str_contains($css, 'min-width: 42px') && str_contains($css, 'min-height: 42px'),
    'Finder pagination active and disabled states remain distinguishable' => str_contains($css, '.com-finder-search .com-finder__pagination .page-item.active .page-link') && str_contains($css, '.com-finder-search .com-finder__pagination .page-item.disabled .page-link'),
    'Finder pagination has a visible keyboard focus indicator' => str_contains($css, '.com-finder-search .com-finder__pagination .page-link:focus-visible') && str_contains($css, 'outline-offset: 2px'),
    'Finder advanced filters use a responsive two-column layout' => str_contains($css, '.com-finder-search .com-finder__advanced') && str_contains($css, 'grid-template-columns: repeat(2, minmax(0, 1fr))'),
    'Finder advanced filters collapse on mobile' => str_contains($css, '@media (max-width: 700px)') && str_contains($css, 'grid-template-columns: minmax(0, 1fr)'),
    'Finder filter labels are block-level and readable' => str_contains($css, '.com-finder-search .com-finder__advanced label') && str_contains($css, 'font-size: .88rem'),
    'result taxonomy metadata receives compact treatment' => str_contains($css, '.com-finder-search .com-finder__result__taxonomy'),
    'empty search results have an editorial message surface' => str_contains($css, '.com-finder-search .no-results'),
    'pagination counters are visually subordinate' => str_contains($css, '.com-finder-search .counter') && str_contains($css, 'font-variant-numeric: tabular-nums'),
];
$failed = 0;
foreach ($checks as $label => $ok) {
    echo ($ok ? 'PASS' : 'FAIL') . " - {$label}\n";
    $failed += $ok ? 0 : 1;
}
echo count($checks) . ' checks, ' . $failed . " failures\n";
exit($failed ? 1 : 0);
