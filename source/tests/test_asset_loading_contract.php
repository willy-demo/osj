<?php
/** Regression contract for page-specific asset loading in the full template shell. */
$root = dirname(__DIR__);
$index = file_get_contents($root . '/index.php');
$registry = json_decode(file_get_contents($root . '/joomla.asset.json'), true);
$assets = [];
foreach (($registry['assets'] ?? []) as $asset) {
    $assets[$asset['name']] = $asset;
}
$homepage = $assets['template.ourspace.homepage'] ?? [];
$responsive = $assets['template.ourspace.responsive'] ?? [];
$component = file_get_contents($root . '/component.php');
$error = file_get_contents($root . '/error.php');
$offline = file_get_contents($root . '/offline.php');
$registryBootstrap = "\$wa->getRegistry()->addTemplateRegistryFile('cassiopeia', 0);";
$checks = [
    'active/default menu resolution precedes asset decisions' => strpos($index, '$isHome = $active && $default') < strpos($index, '$wa = $this->getWebAssetManager()'),
    'homepage stylesheet loads on the homepage and in module-position preview mode' => strpos($index, "if (\$isHome || \$previewPositions) {\n    \$wa->useStyle('template.ourspace.homepage');\n}") !== false,
    'homepage stylesheet is not unconditionally registered' => !preg_match('/useStyle\([^;]*template\\.ourspace\\.homepage[^;]*\);/', preg_replace('/if \(\$isHome \|\| \$previewPositions\) \{.*?\}/s', '', $index)),
    'responsive stylesheet does not depend on homepage-only CSS' => in_array('template.ourspace.content', $responsive['dependencies'] ?? [], true) && !in_array('template.ourspace.homepage', $responsive['dependencies'] ?? [], true),
    'homepage asset target remains valid' => ($homepage['uri'] ?? '') === 'homepage-content.css' && is_file($root . '/media/css/homepage-content.css'),
    'component-only shell does not load homepage CSS' => strpos(file_get_contents($root . '/component.php'), 'template.ourspace.homepage') === false,
    'parent Cassiopeia registry is loaded before preset use in the full shell' => strpos($index, $registryBootstrap) !== false && strpos($index, $registryBootstrap) < strpos($index, "usePreset('template.cassiopeia."),
    'parent Cassiopeia registry is loaded before preset use in component shell' => strpos($component, $registryBootstrap) !== false && strpos($component, $registryBootstrap) < strpos($component, "usePreset('template.cassiopeia."),
    'parent Cassiopeia registry is loaded before preset use in error shell' => strpos($error, $registryBootstrap) !== false && strpos($error, $registryBootstrap) < strpos($error, "usePreset('template.cassiopeia."),
    'parent Cassiopeia registry is loaded before preset use in offline shell' => strpos($offline, $registryBootstrap) !== false && strpos($offline, $registryBootstrap) < strpos($offline, "usePreset('template.cassiopeia."),
    'all four render shells register the site Cassiopeia asset manifest through Joomla registry API' => substr_count($index . $component . $error . $offline, "addTemplateRegistryFile('cassiopeia', 0)") === 4,
    'article assets remain conditionally loaded' => strpos($index, 'if ($isArticleView)') !== false,
    'Finder assets remain conditionally loaded' => strpos($index, 'if ($isFinderSearch)') !== false,
];
$failed = 0;
foreach ($checks as $label => $passed) {
    echo ($passed ? 'PASS' : 'FAIL') . ' - ' . $label . PHP_EOL;
    $failed += $passed ? 0 : 1;
}
echo count($checks) . ' checks, ' . $failed . ' failures' . PHP_EOL;
exit($failed ? 1 : 0);
