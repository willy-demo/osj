<?php
/** Static integration contract for Joomla's native mod_languages module. */
$root = dirname(__DIR__);
$index = file_get_contents($root . '/index.php');
$manifest = file_get_contents($root . '/templateDetails.xml');
$layout = file_get_contents($root . '/media/css/layout.css');
$responsive = file_get_contents($root . '/media/css/responsive.css');
$checks = 0;
$assert = static function ($condition, $message) use (&$checks) {
    $checks++;
    if (!$condition) {
        fwrite(STDERR, "FAIL: {$message}\n");
        exit(1);
    }
};

$assert(strpos($manifest, '<position>menu</position>') !== false, 'menu position is declared');
$assert(substr_count($index, 'name="menu"') === 1, 'menu position has one jdoc render point');
$assert(strpos($index, '<nav class="os-header__navigation"') !== false, 'menu position is inside primary navigation');
$assert(strpos($index, 'name="menu" style="none"') !== false, 'all modules assigned to menu position are rendered together');
$assert(strpos($layout, '.os-header__navigation .mod-languages') !== false, 'language module has desktop navigation styling');
$assert(strpos($responsive, '.os-header__navigation .mod-languages') !== false, 'language module has responsive navigation styling');
$assert(strpos($index, 'Itemid=') === false, 'template does not invent menu Itemid values');
$assert(is_file($root . '/docs/LANGUAGE_SWITCHER_INTEGRATION.md'), 'administrator integration instructions exist');

echo "Language switcher contract: {$checks} assertions passed.\n";
