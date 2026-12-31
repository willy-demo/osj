<?php
/** Regression contract for responsive header offset lifecycle. */
$root = dirname(__DIR__);
$js = file_get_contents($root . '/media/js/behavior.js');
$checks = [
    'overlay offset is measured from visible topbar geometry' => strpos($js, "topbar.getBoundingClientRect().height") !== false,
    'overlay offset is recalculated on viewport resize' => strpos($js, "window.addEventListener('resize', setOverlayOffset") !== false,
    'overlay offset is recalculated after page load' => strpos($js, "window.addEventListener('load', setOverlayOffset") !== false,
    'dynamic topbar height is observed when ResizeObserver exists' => strpos($js, "new window.ResizeObserver(setOverlayOffset)") !== false && strpos($js, 'topbarObserver.observe(topbar)') !== false,
    'dynamic observer is limited to pages with an overlay header and topbar' => strpos($js, 'if (topbar && typeof window.ResizeObserver') !== false,
];
$failed = 0;
foreach ($checks as $label => $passed) {
    echo ($passed ? 'PASS' : 'FAIL') . ' - ' . $label . PHP_EOL;
    $failed += $passed ? 0 : 1;
}
echo count($checks) . ' checks, ' . $failed . ' failures' . PHP_EOL;
exit($failed ? 1 : 0);
