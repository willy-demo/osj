<?php
// Isolated CLI test for the template's Joomla module chrome.
define('_JEXEC', 1);

class TestParams
{
    private array $values;
    public function __construct(array $values = []) { $this->values = $values; }
    public function get(string $key, $default = null) { return $this->values[$key] ?? $default; }
}

require dirname(__DIR__) . '/html/modules.php';

$module = (object) [
    'id' => 42,
    'title' => 'Markets <script>alert(1)</script>',
    'showtitle' => 1,
    'content' => '<p>Trusted Joomla module markup</p>',
];
$params = new TestParams([
    'moduleclass_sfx' => 'feature" onclick="bad',
    'header_tag' => 'h2',
    'header_class' => 'custom-heading',
]);
$attribs = [];
ob_start();
modChrome_ourspace($module, $params, $attribs);
$output = ob_get_clean();

$checks = [
    'stable module wrapper' => str_contains($output, 'class="moduletable feature&quot; onclick=&quot;bad"')
        && !str_contains($output, '<div class="moduletable feature" onclick="bad"'),
    'configured heading tag' => str_contains($output, '<h2 class="os-module-title custom-heading">'),
    'escaped title' => str_contains($output, 'Markets &lt;script&gt;alert(1)&lt;/script&gt;'),
    'trusted module markup preserved' => str_contains($output, '<p>Trusted Joomla module markup</p>'),
    'module id emitted' => str_contains($output, 'data-module-id="42"'),
    'no executable title markup' => !str_contains($output, '<script>'),
];

$unsafeParams = new TestParams(['header_tag' => 'script']);
$module->title = 'Safe title';
ob_start();
modChrome_ourspace($module, $unsafeParams, $attribs);
$unsafeOutput = ob_get_clean();
$checks['unsafe heading tag falls back'] = str_contains($unsafeOutput, '<h3 class="os-module-title">');
$checks['module class cannot create an event attribute'] = !preg_match('/<div[^>]*\"\s+onclick=/i', $output);

$emptyModule = (object) ['content' => '', 'showtitle' => 1, 'title' => 'Empty'];
ob_start();
modChrome_ourspace($emptyModule, $params, $attribs);
$emptyOutput = ob_get_clean();
$checks['empty module omitted'] = $emptyOutput === '';

$failed = array_keys(array_filter($checks, static fn ($passed) => !$passed));
if ($failed) {
    fwrite(STDERR, "FAIL: " . implode(', ', $failed) . PHP_EOL);
    exit(1);
}

echo 'PASS: custom module chrome wrapper, escaping, title semantics, safe tag allowlist, content preservation, empty output.' . PHP_EOL;
