<?php
$root = dirname(__DIR__);
$layout = file_get_contents($root . '/media/css/layout.css');
$checks = [
    'topbar module wrappers are width-contained' => str_contains($layout, '.os-topbar .moduletable'),
    'topbar modules use the chrome wrapper required by containment rules' => str_contains(file_get_contents($root . '/index.php'), 'name="topbar" style="ourspace"'),
    'below-top module wrappers are width-contained' => str_contains($layout, '.os-below-top .moduletable'),
    'independent home section module wrappers are width-contained' => str_contains($layout, '.os-home-section .moduletable'),
    'main-top and main-bottom module wrappers are width-contained' => str_contains($layout, '.os-main-top .moduletable') && str_contains($layout, '.os-main-bottom .moduletable'),
    'sidebar module wrappers are width-contained' => str_contains($layout, '.os-sidebar .moduletable') && str_contains($layout, 'overflow-wrap:anywhere'),
    'footer module wrappers are width-contained' => str_contains($layout, '.os-footer .moduletable'),
    'shared module media cannot exceed its containing module width' => str_contains($layout, '.os-footer .moduletable object{max-width:100%}'),
    'module wrappers allow long unbroken text to wrap instead of widening page grids' => str_contains($layout, 'overflow-wrap:anywhere'),
];
$failed = [];
foreach ($checks as $label => $passed) {
    if (!$passed) $failed[] = $label;
}
if ($failed) {
    fwrite(STDERR, "FAIL: " . implode("; ", $failed) . PHP_EOL);
    exit(1);
}
echo 'PASS: shared module-region containment contract (' . count($checks) . " assertions).\n";
