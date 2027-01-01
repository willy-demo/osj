<?php
/** Ensure Our Space delegates multilingual switch routing to Joomla core. */
$root = dirname(__DIR__);
$index = file_get_contents($root . '/index.php');
$manifest = file_get_contents($root . '/templateDetails.xml');
$integration = file_get_contents($root . '/docs/LANGUAGE_SWITCHER_INTEGRATION.md');
$audit = file_get_contents($root . '/docs/MOD_LANGUAGES_ROUTING_AUDIT.md');
$checks = 0;
$assert = static function ($condition, $message) use (&$checks) {
    $checks++;
    if (!$condition) {
        fwrite(STDERR, "FAIL: {$message}\n");
        exit(1);
    }
};

$assert(substr_count($index, 'name="menu"') === 1, 'native menu position is rendered once');
$assert(strpos($index, '<nav class="os-header__navigation"') !== false, 'menu modules are inside primary navigation');
$assert(strpos($manifest, '<position>menu</position>') !== false, 'menu module position is declared');
$assert(strpos($index, 'mod_languages') === false, 'template does not hard-code module internals');
$assert(strpos($index, 'Itemid=') === false, 'template does not invent Itemid values');
$assert(!preg_match('/[?&]lang=/', $index), 'template does not construct language-switch URLs');
$assert(strpos($index, 'LanguageMenuResolver') === false, 'no competing custom language resolver is wired in');
$assert(strpos($integration, 'System - Language Filter') !== false, 'administrator guide covers language-filter prerequisite');
$assert(strpos($integration, 'default home menu item') !== false, 'administrator guide covers per-language home menu');
$assert(strpos($audit, 'Joomla CMS **6.1.2** release tag') !== false, 'routing audit pins the exact Joomla 6.1.2 source tag');
$assert(strpos($audit, 'modules/mod_languages/src/Helper/LanguagesHelper.php') !== false, 'routing audit identifies the native language helper source');
$assert(strpos($audit, 'modules/mod_languages/tmpl/default.php') !== false, 'routing audit identifies the native frontend layout source');
$assert(strpos($audit, 'mod-languages__list lang-inline') !== false, 'native inline language-list markup is documented');
$assert(strpos($audit, 'aria-current="true"') !== false, 'native active-language ARIA state is documented exactly');
$assert(strpos($audit, 'Component association') !== false, 'routing audit documents component association precedence');
$assert(strpos($audit, 'Active menu association') !== false, 'routing audit documents menu association fallback');
$assert(strpos($audit, 'Wildcard active menu') !== false, 'routing audit documents wildcard menu fallback');
$assert(strpos($audit, 'default home menu') !== false, 'routing audit documents home-menu fallback');
$assert(strpos($audit, 'Required live-site verification matrix') !== false, 'runtime verification matrix exists');
$assert(strpos($audit, 'cannot prove live association rows') !== false, 'verification boundary is explicit');
$assert(strpos($integration, 'aria-current="true"') !== false, 'administrator guide distinguishes the active-language link');

echo "Language switcher routing contract: {$checks} assertions passed.\n";
