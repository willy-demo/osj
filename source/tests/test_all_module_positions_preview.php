<?php
declare(strict_types=1);

$root = dirname(__DIR__);
$index = file_get_contents($root . '/index.php');
$manifest = file_get_contents($root . '/templateDetails.xml');
if ($index === false || $manifest === false) {
    fwrite(STDERR, "Unable to read template source or manifest\n");
    exit(1);
}

$expected = [
    'topbar', 'menu', 'search', 'banner', 'top-a', 'top-b', 'below-top',
    'home-01', 'home-02', 'home-03', 'home-04', 'home-05', 'home-06', 'home-07',
    'main-top', 'main-bottom', 'sidebar-left', 'sidebar-right', 'breadcrumbs',
    'bottom-a', 'bottom-b', 'footer', 'debug',
];

preg_match_all('/<position>([^<]+)<\\/position>/', $manifest, $manifestMatches);
$declared = $manifestMatches[1] ?? [];
if ($declared !== $expected) {
    fwrite(STDERR, "Manifest position list differs from the approved 23-position contract\n");
    exit(1);
}

preg_match_all('/<jdoc:include type="modules" name="([^"]+)"/', $index, $includeMatches);
$rendered = $includeMatches[1] ?? [];
foreach ($expected as $position) {
    if (!in_array($position, $rendered, true)) {
        fwrite(STDERR, "Position has no static jdoc include: {$position}\n");
        exit(1);
    }
}

$requiredPreviewContracts = [
    "$"."previewPositions = $"."app->input->getInt('tp', 0) === 1;",
    "$"."hasMenu = $"."this->countModules('menu') || $"."previewPositions;",
    "$"."hasLeft = $"."this->countModules('sidebar-left') || $"."previewPositions;",
    "$"."hasRight = $"."this->countModules('sidebar-right') || $"."previewPositions;",
    "$"."hasHero = ($"."isHome && $"."this->countModules('banner')) || $"."previewPositions;",
    "if ($"."this->countModules('topbar') || $"."previewPositions)",
    "if ($"."this->countModules('search') || $"."previewPositions)",
    "if ($"."this->countModules('below-top') || $"."previewPositions)",
    "if ($"."this->countModules('top-a or top-b') || $"."previewPositions)",
    "if ($"."this->countModules('main-top') || $"."previewPositions)",
    "if ($"."this->countModules('main-bottom') || $"."previewPositions)",
    "if ($"."this->countModules('bottom-a or bottom-b') || $"."previewPositions)",
    "if ($"."this->countModules('footer') || $"."previewPositions)",
    "if ($"."this->countModules('debug') || $"."previewPositions)",
    '<?php if ($hasHero) : ?><section class="os-hero"',
    "if ($"."previewPositions) : ?><div class=\"os-breadcrumbs\"><jdoc:include type=\"modules\" name=\"breadcrumbs\" style=\"ourspace\" /></div><?php endif; ?>",
    '<?php if ($renderHomepage) : ?>',
    '$showHomePrimary = $hasHomePrimary || $previewPositions;',
    '$showHomeSecondary = $hasHomeSecondary || $previewPositions;',
];
if (str_contains($index, "countModules('breadcrumbs')")) {
    fwrite(STDERR, "Breadcrumb modules must not render on normal pages; keep the position preview-only.\\n");
    exit(1);
}

foreach ($requiredPreviewContracts as $token) {
    if (!str_contains($index, $token)) {
        fwrite(STDERR, "Missing all-position preview contract: {$token}\n");
        exit(1);
    }
}
foreach (['top-a', 'top-b', 'bottom-a', 'bottom-b'] as $position) {
    $token = "if ($"."this->countModules('{$position}') || $"."previewPositions)";
    if (!str_contains($index, $token)) {
        fwrite(STDERR, "Paired slot is not exposed when empty in preview: {$position}\n");
        exit(1);
    }
}
echo "PASS: all 23 declared module positions have static jdoc includes and render empty slots in tp=1 preview mode.\n";
