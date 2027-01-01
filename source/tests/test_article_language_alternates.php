<?php
require_once __DIR__ . '/../src/ArticleLanguageAlternates.php';
$checks = 0;
$assert = static function (bool $ok, string $message) use (&$checks): void { $checks++; if (!$ok) { fwrite(STDERR, "FAIL: {$message}\n"); exit(1); } };
$current = (object) ['id' => 10, 'language' => 'en-GB'];
$candidates = [
 (object)['id'=>10,'language'=>'en-GB','state'=>1,'access'=>1],
 (object)['id'=>11,'language'=>'zh-CN','state'=>1,'access'=>1],
 (object)['id'=>12,'language'=>'fr-FR','state'=>0,'access'=>1],
 (object)['id'=>13,'language'=>'de-DE','state'=>1,'access'=>9],
 (object)['id'=>14,'language'=>'*','state'=>1,'access'=>1],
 (object)['id'=>15,'language'=>'zh-CN','state'=>1,'access'=>1],
 (object)['id'=>16,'language'=>'es-ES','state'=>1,'access'=>1],
 (object)['id'=>17,'language'=>'it-IT','state'=>1,'access'=>1],
 (object)['id'=>18,'language'=>'pt-BR','state'=>1,'access'=>1],
 (object)['id'=>19,'language'=>'xx<script>','state'=>1,'access'=>1],
 (object)['id'=>20,'language'=>'nl-NL','state'=>1,'access'=>1],
];
$routes = static function ($row): string {
    return match ((int) $row->id) {
        16 => 'https://evil.example/es/article',
        17 => 'https://example.test/site/%2e%2e/private',
        18 => 'https://example.test/site/%25252e%25252e/private',
        20 => 'https://example.test/siteevil/article',
        default => 'https://example.test/site/' . (int) $row->id,
    };
};
$result = OurSpaceArticleLanguageAlternates::build($current,$candidates,[1,2],$routes,'https://example.test/site/');
$assert(array_keys($result) === ['zh-cn'], 'Only one valid associated language is returned; duplicate language ignored');
$assert($result['zh-cn'] === 'https://example.test/site/11', 'Valid alternate URL retained');
$assert(!isset($result['fr-fr']), 'Unpublished translation excluded');
$assert(!isset($result['de-de']), 'Unauthorised translation excluded');
$assert(!isset($result['*']), 'Wildcard language excluded');
$assert(!isset($result['en-gb']), 'Current language and article excluded');
$assert(!isset($result['es-es']), 'Cross-domain alternate URL excluded');
$assert(!isset($result['it-it']), 'Encoded traversal route excluded by the candidate-row API');
$assert(!isset($result['pt-br']), 'Triple-encoded traversal route excluded by the candidate-row API');
$deepEncoded = OurSpaceArticleLanguageAlternates::build($current, [(object) ['id' => 12, 'language' => 'de-DE', 'state' => 1, 'access' => 1]], [1], static fn() => 'https://example.com/site/%25252525252525252e%25252525252525252e/private', 'https://example.com/site');
$assert(!isset($deepEncoded['de-de']), 'Deeply encoded traversal beyond the decode bound is rejected by the candidate-row API');
$assert(!isset($result['xx<script>']), 'Malformed language tag excluded by the candidate-row API');
$assert(!isset($result['nl-nl']), 'Sibling path outside the configured installation directory excluded');
$assert(OurSpaceArticleLanguageAlternates::build((object)['id'=>0,'language'=>'en-GB'],$candidates,[1],$routes,'https://example.test/') === [], 'Invalid current article returns no alternates');
$assert(OurSpaceArticleLanguageAlternates::build($current,$candidates,[1],$routes,'not-a-url') === [], 'Invalid site root returns no alternates');
$assert(OurSpaceArticleLanguageAlternates::build($current,[(object)['id'=>17,'language'=>'fr-FR','state'=>1,'access'=>1]],[1],static fn($r)=>'/relative','https://example.test/') === [], 'Relative route excluded');
$routeMap = OurSpaceArticleLanguageAlternates::buildFromRoutes(
 ['en-GB'=>'index.php?option=com_content&view=article&id=10','zh-CN'=>'index.php?option=com_content&view=article&id=11','*'=>'index.php?option=com_content&id=99','fr-FR'=>'https://evil.example/fr','de-DE'=>'https://example.test/site/%2e%2e/private','fr-CA'=>'https://example.test/site/%25252e%25252e/private','it-IT'=>'https://example.test/site/%2fprivate','nl-NL'=>'https://example.test/siteevil/article','xx<script>'=>'https://example.test/site/bad','pt-BR'=>'https://example.test/site/article#section'],
 'en-GB',
 static fn($route) => str_starts_with($route, 'http') ? $route : 'https://example.test/site/' . ltrim($route, '/'),
 'https://example.test/site/'
);
$assert(array_keys($routeMap) === ['zh-cn', 'pt-br'], 'Joomla route map excludes current, wildcard, cross-domain and encoded traversal routes');
$assert(str_starts_with($routeMap['zh-cn'], 'https://example.test/site/'), 'Joomla SEF/non-SEF route is rooted under the configured site path');
$assert(!isset($routeMap['xx<script>']), 'Malformed language tags are rejected');
$assert(!isset($routeMap['fr-ca']), 'Triple-encoded traversal is rejected by the Joomla route-map API');
$deepRouteMap = OurSpaceArticleLanguageAlternates::buildFromRoutes(['de-DE' => 'article'], 'en-GB', static fn() => 'https://example.com/site/%25252525252525252e%25252525252525252e/private', 'https://example.com/site');
$assert(!isset($deepRouteMap['de-de']), 'Deeply encoded traversal beyond the decode bound is rejected by the Joomla route-map API');
$assert(!isset($routeMap['it-it']), 'Encoded path separators are rejected by the Joomla route-map API');
$assert(!isset($routeMap['nl-nl']), 'Sibling installation paths are rejected');
$assert($routeMap['pt-br'] === 'https://example.test/site/article', 'Fragments are removed from alternate destinations');
$assert(OurSpaceArticleLanguageAlternates::build((object)['id'=>10,'language'=>'invalid tag'],$candidates,[1],$routes,'https://example.test/site/') === [], 'Malformed current language tag fails closed');
echo "Article language alternate tests: {$checks} assertions passed.\n";
