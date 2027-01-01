<?php
declare(strict_types=1);
$root = dirname(__DIR__);
$index = file_get_contents($root . '/index.php');
if ($index === false) { fwrite(STDERR, "Unable to read index.php\n"); exit(1); }
$required = [
    '$renderHomepage = $isHome || $previewPositions;',
    '<?php if ($renderHomepage) : ?>',
    '$showHomePrimary = $hasHomePrimary || $previewPositions;',
    '$showHomeSecondary = $hasHomeSecondary || $previewPositions;',
];
foreach ($required as $token) {
    if (!str_contains($index, $token)) { fwrite(STDERR, "Missing preview contract: {$token}\n"); exit(1); }
}
$start = strpos($index, '<?php if ($renderHomepage) : ?>');
if ($start === false) { fwrite(STDERR, "Homepage preview wrapper missing\n"); exit(1); }
$end = strpos($index, "<?php if (\$this->countModules('top-a or top-b') || \$previewPositions)", $start + strlen('<?php if ($renderHomepage) : ?>'));
if ($end === false || $end <= $start) { fwrite(STDERR, "Homepage preview wrapper boundary missing or invalid\n"); exit(1); }
$block = substr($index, $start, $end - $start);
for ($i = 1; $i <= 7; $i++) {
    $position = sprintf('home-%02d', $i);
    if (!str_contains($block, 'name="' . $position . '"')) { fwrite(STDERR, "Preview wrapper does not render {$position}\n"); exit(1); }
}
echo "PASS: all seven homepage positions render in tp=1 preview independently of active home-menu detection.\n";
