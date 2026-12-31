<?php
/** Static contract for avoiding unnecessary homepage data queries. */
$root = dirname(__DIR__);
$index = file_get_contents($root . '/index.php');
$provider = file_get_contents($root . '/src/HomepageContent.php');
$checks = [
    'data-driven slots are explicitly enumerated' => strpos($index, "['home-01', 'home-02', 'home-03', 'home-04', 'home-05', 'home-06']") !== false,
    'homepage data loading is gated by missing module content' => strpos($index, 'if (!$this->countModules($position))') !== false,
    'database provider loads only after the gate' => strpos($index, "if (\$needsHomepageData) {\n    require_once __DIR__ . '/src/HomepageContent.php';") !== false,
    'home-07 remains excluded from database-driven positions' => strpos($index, "['home-01', 'home-02', 'home-03', 'home-04', 'home-05', 'home-06']") !== false && strpos($index, "'home-07'") === false,
    'data-provider failure remains isolated from shell rendering' => strpos($index, 'catch (\\Throwable $exception)') !== false,
    'homepage article links use shared Joomla-native route adapter' => strpos($provider, 'OurSpaceArticleRoutes::articleRoute') !== false,
];
$failed = 0;
foreach ($checks as $label => $ok) {
    echo ($ok ? 'PASS' : 'FAIL') . ' - ' . $label . PHP_EOL;
    $failed += $ok ? 0 : 1;
}
echo count($checks) . ' checks, ' . $failed . ' failures' . PHP_EOL;
exit($failed ? 1 : 0);
