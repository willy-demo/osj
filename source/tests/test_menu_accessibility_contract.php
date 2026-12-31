<?php
$root = dirname(__DIR__);
$layout = file_get_contents($root . '/media/css/layout.css');
$responsive = file_get_contents($root . '/media/css/responsive.css');
$index = file_get_contents($root . '/index.php');
$checks = [
    'desktop hover must reveal only a submenu explicitly opened by Joomla' => str_contains($layout, 'li:hover>ul[aria-hidden="false"]'),
    'desktop focus-within must reveal only a submenu explicitly opened by Joomla' => str_contains($layout, 'li:focus-within>ul[aria-hidden="false"]'),
    'desktop closed submenu must remain hidden for aria-hidden=true and for an absent attribute' => str_contains($layout, '.os-js .os-header__navigation .mod-menu__sub:not([aria-hidden="false"]){display:none}'),
    'open Joomla submenu must be exposed only from aria-hidden=false' => str_contains($layout, '.os-js .os-header__navigation .mod-menu__sub[aria-hidden="false"]{display:block;opacity:1;visibility:visible;transform:none}'),
    'mobile closed submenu must remain hidden for aria-hidden=true and for an absent attribute' => str_contains($responsive, '.os-js .os-header__navigation .mod-menu__sub:not([aria-hidden="false"]){display:none!important}'),
    'mobile open submenu must be displayed from its native ARIA state' => str_contains($responsive, '.os-js .os-header__navigation .mod-menu__sub[aria-hidden="false"]{display:block;opacity:1;visibility:visible;transform:none}'),
    'template must keep Joomla native menu module output and not replace its routing' => str_contains($index, '<jdoc:include type="modules" name="menu" style="none" />'),
];
$failed = [];
foreach ($checks as $label => $passed) {
    if (!$passed) $failed[] = $label;
}
if ($failed) {
    fwrite(STDERR, "FAIL: " . implode("; ", $failed) . PHP_EOL);
    exit(1);
}
echo 'PASS: Joomla native submenu ARIA visibility contract (' . count($checks) . " assertions).\n";
