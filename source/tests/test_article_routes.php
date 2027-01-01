<?php
define('_JEXEC', 1);
require_once dirname(__DIR__) . '/src/ArticleRoutes.php';
$checks = 0;
$assert = static function (bool $ok, string $message) use (&$checks): void {
    $checks++;
    if (!$ok) { fwrite(STDERR, "FAIL: {$message}\n"); exit(1); }
};
$row = (object) ['id' => 42, 'alias' => 'market-outlook', 'catid' => 9, 'language' => 'en-GB'];
$captured = null;
$route = OurSpaceArticleRoutes::articleRoute($row, static function ($idAlias, $catid, $language) use (&$captured) {
    $captured = [$idAlias, $catid, $language];
    return 'index.php?option=com_content&view=article&id=' . $idAlias . '&catid=' . $catid;
});
$assert($captured === ['42:market-outlook', 9, 'en-GB'], 'native route helper receives id:alias, category and language');
$assert(str_contains($route, 'id=42:market-outlook'), 'native route helper result is preserved');
$fallback = OurSpaceArticleRoutes::articleRoute($row, static function () { throw new RuntimeException('route helper unavailable'); });
$assert(str_contains($fallback, 'id=42') && str_contains($fallback, 'catid=9') && str_contains($fallback, 'lang=en-GB'), 'fallback retains article, category and language context');
$assert(OurSpaceArticleRoutes::articleRoute((object) ['id' => 0], static fn() => 'bad') === '', 'invalid article id fails closed');
$badLanguage = OurSpaceArticleRoutes::articleRoute((object) ['id' => 7, 'catid' => 3, 'language' => 'javascript:alert(1)'], static fn() => throw new RuntimeException());
$assert(!str_contains($badLanguage, 'javascript'), 'invalid language cannot enter fallback query');
$arrayRow = ['id' => 8, 'alias' => 'company-results', 'catid' => 5, 'language' => '*'];
$arrayRoute = OurSpaceArticleRoutes::articleRoute($arrayRow, static fn($idAlias, $catid, $language) => $idAlias . '/' . $catid . '/' . $language);
$assert($arrayRoute === '8:company-results/5/*', 'array records are supported for data-provider use');
$customLanguageCalls = [];
foreach (['zh-Hans', 'sr-Latn-RS', 'es-419', 'en-GB'] as $customLanguage) {
    $customRoute = OurSpaceArticleRoutes::articleRoute(
        (object) ['id' => 51, 'alias' => 'translated-story', 'catid' => 12, 'language' => $customLanguage],
        static function ($idAlias, $catid, $language) use (&$customLanguageCalls) {
            $customLanguageCalls[] = $language;
            return 'native:' . $idAlias . ':' . $catid . ':' . $language;
        }
    );
    $assert($customRoute === 'native:51:translated-story:12:' . $customLanguage, 'valid BCP-47-style Joomla language tag is preserved: ' . $customLanguage);
}
$assert($customLanguageCalls === ['zh-Hans', 'sr-Latn-RS', 'es-419', 'en-GB'], 'all valid language tags reach Joomla native RouteHelper unchanged');
foreach (['en--GB', 'en GB', 'javascript:alert(1)', 'en-GB<script>'] as $invalidLanguage) {
    $invalidRoute = OurSpaceArticleRoutes::articleRoute(
        (object) ['id' => 52, 'catid' => 13, 'language' => $invalidLanguage],
        static function ($idAlias, $catid, $language) { return 'native:' . $language; }
    );
    $assert(!str_contains($invalidRoute, $invalidLanguage), 'malformed language tag is not forwarded: ' . $invalidLanguage);
}
echo "Article route tests: {$checks} assertions passed.\n";
