<?php
/** Regression checks for article interaction lifecycle and fallback cleanup. */
$root = dirname(__DIR__);
$source = file_get_contents($root . '/media/js/article-enhancements.js');
$checks = [
    'clipboard fallback always removes temporary textarea' => preg_match('/try \{\s*field\.select\(\);\s*copied = document\.execCommand\(\'copy\'\);\s*\} finally \{\s*field\.remove\(\);/s', $source) === 1,
    'native dialog close restores focus to image trigger' => strpos($source, "dialog.addEventListener('close', restoreTriggerFocus)") !== false,
    'non-dialog fallback handles Escape' => strpos($source, "event.key === 'Escape' && typeof dialog.close !== 'function'") !== false,
    'focus restoration clears stale trigger reference' => strpos($source, '$PLACEHOLDER') === false && strpos($source, 'returnFocus = null;') !== false,
    'gallery keyboard navigation remains available' => strpos($source, "event.key === 'ArrowLeft'") !== false && strpos($source, "event.key === 'ArrowRight'") !== false,
];
$failed = 0;
foreach ($checks as $label => $passed) {
    echo ($passed ? 'PASS' : 'FAIL') . ' - ' . $label . PHP_EOL;
    $failed += $passed ? 0 : 1;
}
echo count($checks) . ' checks, ' . $failed . ' failures' . PHP_EOL;
exit($failed ? 1 : 0);
