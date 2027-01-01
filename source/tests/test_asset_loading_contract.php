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
$checks = [
    'active/default menu resolution precedes asset decisions' => strpos($index, '$isHome = $active && $default') < strpos($index, '$wa = $this->getWebAssetManager()'),
    'homepage stylesheet is conditional on the homepage' => strpos($index, "if (\$isHome) {\n    \$wa->useStyle('template.ourspace.homepage');\n}") !== false,
    'homepage stylesheet is not unconditionally registered' => !preg_match('/useStyle\([^;]*template\\.ourspace\\.homepage[^;]*\);/', preg_replace('/if \(\$isHome\) \{.*?\}/s', '', $index)),
    'responsive stylesheet does not depend on homepage-only CSS' => in_array('template.ourspace.content', $responsive['dependencies'] ?? [], true) && !in_array('template.ourspace.homepage', $responsive['dependencies'] ?? [], true),
    'homepage asset target remains valid' => ($homepage['uri'] ?? '') === 'homepage-content.css' && is_file($root . '/media/css/homepage-content.css'),
    'component-only shell does not load homepage CSS' => strpos(file_get_contents($root . '/component.php'), 'template.ourspace.homepage') === false,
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
