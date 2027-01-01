<?php
$root = dirname(__DIR__);
$index = file_get_contents($root . '/index.php');
$chrome = file_get_contents($root . '/html/modules.php');
$layout = file_get_contents($root . '/media/css/layout.css');
$responsive = file_get_contents($root . '/media/css/responsive.css');
$checks = [
    'Hero must render through the dedicated Joomla banner position and Our Space module chrome' =>
        str_contains($index, '<jdoc:include type="modules" name="banner" style="ourspace" />'),
    'Our Space module chrome must provide the direct module wrapper used by Hero selectors' =>
        str_contains($chrome, 'echo \'<div class="moduletable\''),
    'desktop Hero image selector must target only the direct module image or explicit Hero image class' =>
        str_contains($layout, '.os-hero>.moduletable>img,.os-hero .os-hero__image{'),
    'mobile Hero image selector must preserve the same narrow image scope' =>
        str_contains($responsive, '.os-hero>.moduletable>img,.os-hero .os-hero__image{'),
    'generic nested images must not inherit full Hero viewport sizing' =>
        !str_contains($layout, '.os-hero img{') && !str_contains($responsive, '.os-hero img{'),
    'Hero image and module wrapper heights must align at desktop, mobile and small-phone breakpoints' =>
        str_contains($layout, 'height:max(66vh,420px)') &&
        str_contains($responsive, 'height:max(58vh,360px)') &&
        str_contains($responsive, 'height:max(52vh,300px)'),
];
$failed = [];
foreach ($checks as $label => $passed) {
    if (!$passed) $failed[] = $label;
}
if ($failed) {
    fwrite(STDERR, "FAIL: " . implode("; ", $failed) . PHP_EOL);
    exit(1);
}
echo 'PASS: Hero module/image structure contract (' . count($checks) . " assertions).\\n";
