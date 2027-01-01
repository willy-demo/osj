<?php
/** Static contract for avoiding unnecessary homepage data queries. */
$root = dirname(__DIR__);
$index = file_get_contents($root . '/index.php');
$provider = file_get_contents($root . '/src/HomepageContent.php');
$checks = [
    'data-driven slots are explicitly enumerated' => strpos($index, "['home-01', 'home-02', 'home-03', 'home-04', 'home-05', 'home-06']") !== false,
    'homepage data loading collects every missing data-driven position' => strpos($index, '$missingHomepageDataPositions[] = $position;') !== false,
    'only missing data-driven positions are passed as the provider filter' => strpos($index, "OurSpaceDateTime::nowSql(),\n            \$missingHomepageDataPositions") !== false,
    'database provider loads only after the gate' => strpos($index, "if (\$needsHomepageData) {\n    require_once __DIR__ . '/src/HomepageContent.php';") !== false,
    'home-07 remains excluded from database-driven positions' => strpos($index, "['home-01', 'home-02', 'home-03', 'home-04', 'home-05', 'home-06']") !== false,
    'Joomla tp=1 preview flag is read explicitly' => strpos($index, '$app->input->getInt(\'tp\', 0) === 1') !== false,
    'empty home-01 and home-02 slots remain renderable in position preview' => strpos($index, '$showHomePrimary = $hasHomePrimary || $previewPositions;') !== false && strpos($index, '$showHomeSecondary = $hasHomeSecondary || $previewPositions;') !== false && strpos($index, 'elseif ($previewPositions) : ?><jdoc:include type="modules" name="home-01"') !== false && strpos($index, 'elseif ($previewPositions) : ?><jdoc:include type="modules" name="home-02"') !== false,
    'all seven homepage module positions have static jdoc include names' => (function () use ($index) { for ($i = 1; $i <= 7; $i++) { if (strpos($index, 'name="home-0' . $i . '"') === false) return false; } return true; })(),
    'homepage position preview does not rely on a dynamic jdoc position name' => strpos($index, 'name="<?php echo $position; ?>"') === false,
    'data-provider failure remains isolated from shell rendering' => strpos($index, 'catch (\\Throwable $exception)') !== false,
    'provider filters definitions to requested positions' => strpos($provider, 'self::definitions($positions)') !== false,
    'homepage article links use shared Joomla-native route adapter' => strpos($provider, 'OurSpaceArticleRoutes::articleRoute') !== false,
];
$failed = 0;
foreach ($checks as $label => $ok) {
    echo ($ok ? 'PASS' : 'FAIL') . ' - ' . $label . PHP_EOL;
    $failed += $ok ? 0 : 1;
}
echo count($checks) . ' checks, ' . $failed . ' failures' . PHP_EOL;
exit($failed ? 1 : 0);
