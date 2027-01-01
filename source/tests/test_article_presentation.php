<?php
define('_JEXEC', 1);
require_once __DIR__ . '/joomla_date_stub.php';
require_once __DIR__ . '/../src/ArticlePresentation.php';

$assertions = 0;
$assert = static function (bool $condition, string $message) use (&$assertions): void {
    $assertions++;
    if (!$condition) {
        fwrite(STDERR, "FAIL: {$message}\n");
        exit(1);
    }
};

$html = '<p>Intro</p><h2>Markets &amp; Rates</h2><h3 id="existing-id">Policy outlook</h3><h2>Markets &amp; Rates</h2><h2></h2><script>ignore heading</script>';
$toc = OurSpaceArticlePresentation::buildTableOfContents($html);
$assert(count($toc['items']) === 3, 'TOC includes only non-empty H2/H3 headings');
$assert($toc['items'][0]['id'] === 'markets-rates', 'Generated heading ID is slugified');
$assert($toc['items'][1]['id'] === 'existing-id', 'Existing heading ID is preserved');
$assert($toc['items'][2]['id'] === 'markets-rates-2', 'Duplicate heading IDs are made unique');
$assert(strpos($toc['html'], 'id="markets-rates-2"') !== false, 'Generated unique ID is written into article HTML');
$collision = OurSpaceArticlePresentation::buildTableOfContents('<p id="markets-rates">Jump target</p><h2>Markets Rates</h2><a id="policy-outlook"></a><h2 id="policy-outlook">Policy outlook</h2>');
$assert($collision['items'][0]['id'] === 'markets-rates-2', 'Generated heading slug avoids IDs on non-heading elements');
$assert($collision['items'][1]['id'] === 'policy-outlook-2', 'Author-provided heading ID avoids IDs on non-heading elements');
$assert(substr_count($collision['html'], 'id="markets-rates"') === 1, 'Existing non-heading anchor ID remains unchanged');
$assert(substr_count($collision['html'], 'id="policy-outlook"') === 1, 'Existing non-heading ID remains unchanged when heading ID collides');
$unquoted = OurSpaceArticlePresentation::buildTableOfContents('<div id=macro-risk></div><h2>Macro Risk</h2>');
$assert($unquoted['items'][0]['id'] === 'macro-risk-2', 'Unquoted non-heading ID is reserved before generating heading slug');
$singleQuoted = OurSpaceArticlePresentation::buildTableOfContents("<p id='single-anchor'></p><h2 id='single-anchor'>Single anchor</h2>");
$assert($singleQuoted['items'][0]['id'] === 'single-anchor-2', 'Single-quoted non-heading ID is reserved before preserving heading ID');
$assert(strpos($toc['html'], '<script>ignore heading</script>') !== false, 'Non-heading content is preserved');

$unquotedHeading = OurSpaceArticlePresentation::buildTableOfContents('<h2 id=macro-risk>Macro Risk</h2>');
$assert($unquotedHeading['items'][0]['id'] === 'macro-risk', 'Unquoted heading ID is retained in the TOC model');
$assert(strpos($unquotedHeading['html'], 'id="macro-risk"') !== false, 'Unquoted heading ID is normalised in rendered HTML');
$unquotedCollision = OurSpaceArticlePresentation::buildTableOfContents('<p id=macro-risk></p><h2 id=macro-risk>Macro Risk</h2>');
$assert($unquotedCollision['items'][0]['id'] === 'macro-risk-2', 'Unquoted heading ID collision with body anchor is resolved');
$assert(strpos($unquotedCollision['html'], 'id="macro-risk-2"') !== false, 'Resolved unquoted heading ID is written to rendered HTML');

$dataIdOnly = OurSpaceArticlePresentation::buildTableOfContents('<p data-id=macro-risk></p><h2>Macro Risk</h2>');
$assert($dataIdOnly['items'][0]['id'] === 'macro-risk', 'data-id is not incorrectly reserved as a document ID');
$assert(strpos($dataIdOnly['html'], '<p data-id=macro-risk></p>') !== false, 'Non-id data attribute remains unchanged');
$dataIdHeading = OurSpaceArticlePresentation::buildTableOfContents('<h2 data-id=macro-risk>Macro Risk</h2>');
$assert($dataIdHeading['items'][0]['id'] === 'macro-risk', 'data-id on a heading does not masquerade as an author id');
$assert(strpos($dataIdHeading['html'], '<h2 data-id=macro-risk id="macro-risk">') !== false, 'Generated id is added without overwriting data-id');

$short = str_repeat('market ', 100);
$assert(OurSpaceArticlePresentation::readingTime($short) === 1, 'Reading time rounds up for short content');
$assert(OurSpaceArticlePresentation::readingTime(str_repeat('word ', 221)) === 2, 'Reading time rounds up after WPM threshold');
$assert(OurSpaceArticlePresentation::readingTime('<script>hidden hidden</script><p>visible</p>') === 1, 'Script text is excluded from reading time');
$assert(OurSpaceArticlePresentation::readingTime(str_repeat('中', 221)) === 2, 'CJK characters contribute to reading time');
$assert(OurSpaceArticlePresentation::readingTime('word', 20) === 1, 'Invalid reading speed falls back safely');

$assert(OurSpaceArticlePresentation::safeCanonicalUrl('https://example.test/site/article?id=2#section', 'https://example.test/site/') === 'https://example.test/site/article?id=2', 'Canonical URL preserves query and strips fragment under site subdirectory');
$assert(OurSpaceArticlePresentation::safeCanonicalUrl('https://evil.test/site/article', 'https://example.test/site/') === '', 'Canonical URL rejects another host');
$assert(OurSpaceArticlePresentation::safeCanonicalUrl('https://example.test/site/%2e%2e/admin', 'https://example.test/site/') === '', 'Canonical URL rejects encoded path traversal');
$assert(OurSpaceArticlePresentation::safeCanonicalUrl('https://example.test/site/%252e%252e/admin', 'https://example.test/site/') === '', 'Canonical URL rejects double-encoded path traversal');
$assert(OurSpaceArticlePresentation::safeCanonicalUrl("https://example.test/site/a\nInjected: yes", 'https://example.test/site/') === '', 'Canonical URL rejects control characters');
$assert(OurSpaceArticlePresentation::safeCanonicalUrl('https://example.test/escape/article', 'https://example.test/site/') === '', 'Canonical URL rejects paths outside installation subdirectory');
$assert(OurSpaceArticlePresentation::safeCanonicalUrl('//example.test/site/article', 'https://example.test/site/') === '', 'Canonical URL rejects protocol-relative input');
$assert(OurSpaceArticlePresentation::safeCanonicalUrl('http://example.test/site/article', 'https://example.test/site/') === '', 'Canonical URL rejects scheme mismatch');

$assert(OurSpaceArticlePresentation::safeDateTime('2026-12-27 09:30:00') === '2026-12-27 09:30:00', 'Valid Joomla SQL datetime is retained');
$assert(OurSpaceArticlePresentation::safeDateTime('1900-01-01 00:00:00') === '', 'Configured database null-date sentinel is hidden from article metadata');
$assert(OurSpaceArticlePresentation::safeDateTime('') === '', 'Empty datetime is rejected');
$assert(OurSpaceArticlePresentation::safeDateTime('0000-00-00 00:00:00') === '', 'Joomla zero datetime is rejected');
$assert(OurSpaceArticlePresentation::safeDateTime('0000-00-00') === '', 'Joomla zero date without time is rejected');
$assert(OurSpaceArticlePresentation::safeDateTime('2026-02-30 12:00:00') === '', 'Impossible calendar date is rejected');
$assert(OurSpaceArticlePresentation::safeDateTime('2026-12-27') === '', 'Date without SQL time is rejected');
$assert(OurSpaceArticlePresentation::safeDateTime('2026-12-27 25:61:61') === '', 'Out-of-range time is rejected');
$assert(OurSpaceArticlePresentation::safeDateTime(null) === '', 'Null datetime is rejected');

$assert(OurSpaceArticlePresentation::safeHttpUrl('https://example.com/article') === 'https://example.com/article', 'HTTPS URL accepted');
$assert(OurSpaceArticlePresentation::safeHttpUrl('http://example.com') === 'http://example.com', 'HTTP URL accepted');
$assert(OurSpaceArticlePresentation::safeHttpUrl('javascript:alert(1)') === '', 'Javascript URL rejected');
$assert(OurSpaceArticlePresentation::safeHttpUrl('//example.com/path') === '', 'Protocol-relative URL rejected');
$assert(OurSpaceArticlePresentation::safeHttpUrl('/relative/path') === '', 'Relative URL rejected');
$assert(OurSpaceArticlePresentation::safeHttpUrl('https://user:pass@example.com') === '', 'Credential-bearing URL rejected');
$assert(OurSpaceArticlePresentation::safeHttpUrl("https://example.com/\\evil") === '', 'Backslash URL rejected');
$assert(OurSpaceArticlePresentation::safeHttpUrl('https://exa mple.com/article') === '', 'Whitespace in URL host rejected');
$assert(OurSpaceArticlePresentation::safeHttpUrl('https://example..com/article') === '', 'Empty DNS label rejected');
$assert(OurSpaceArticlePresentation::safeHttpUrl('https://example.com:0/article') === '', 'Out-of-range low URL port rejected');
$assert(OurSpaceArticlePresentation::safeHttpUrl('https://example.com:65536/article') === '', 'Out-of-range high URL port rejected');
$assert(OurSpaceArticlePresentation::safeHttpUrl('https://[::1]/article') === 'https://[::1]/article', 'Bracketed IPv6 source URL accepted');

$assert(OurSpaceArticlePresentation::safeMediaPath('images/stories/market.jpg') === 'images/stories/market.jpg', 'Site-relative media path accepted');
$assert(OurSpaceArticlePresentation::safeMediaPath('/images/stories/market.jpg') === 'images/stories/market.jpg', 'Root-relative Joomla media path normalised');
$assert(OurSpaceArticlePresentation::safeMediaPath('https://cdn.example.com/image.jpg') === '', 'External media URL rejected');
$assert(OurSpaceArticlePresentation::safeMediaPath('//cdn.example.com/image.jpg') === '', 'Protocol-relative media URL rejected');
$assert(OurSpaceArticlePresentation::safeMediaPath('../private/image.jpg') === '', 'Parent traversal media path rejected');
$assert(OurSpaceArticlePresentation::safeMediaPath('images/%2e%2e/private.jpg') === '', 'Encoded traversal media path rejected');
$assert(OurSpaceArticlePresentation::safeMediaPath('images/%252e%252e/private.jpg') === '', 'Double-encoded traversal media path rejected');
$assert(OurSpaceArticlePresentation::safeMediaPath('images/%25252e%25252e/private.jpg') === '', 'Triple-encoded traversal media path rejected');
$assert(OurSpaceArticlePresentation::safeMediaPath('images/%25252525252525252e%25252525252525252e/private.jpg') === '', 'Deeply encoded traversal beyond the decode bound is rejected');
$assert(OurSpaceArticlePresentation::safeMediaPath('images/%2fprivate.jpg') === '', 'Encoded slash media path rejected');
$assert(OurSpaceArticlePresentation::safeMediaPath('images/%5cprivate.jpg') === '', 'Encoded backslash media path rejected');
$assert(OurSpaceArticlePresentation::safeMediaPath("images/\x01bad.jpg") === '', 'Control character media path rejected');
$assert(OurSpaceArticlePresentation::safeMediaPath('images\\private.jpg') === '', 'Backslash media path rejected');
$assert(OurSpaceArticlePresentation::safeMediaPath('javascript:alert(1)') === '', 'Script-scheme media path rejected');

$assert(OurSpaceArticlePresentation::excerpt('<p>Market&nbsp;context</p>') === 'Market context', 'Excerpt strips markup and decodes entities');
$assert(OurSpaceArticlePresentation::excerpt('<p>Rates &amp; credit</p><script>secretToken()</script><style>.private{display:none}</style><noscript>fallback tracker</noscript><template>hidden card</template>') === 'Rates & credit', 'Excerpt excludes hidden element contents and decodes entities');
$assert(OurSpaceArticlePresentation::excerpt(str_repeat('x', 80), 40) === str_repeat('x', 39) . '…', 'Excerpt truncates at configured length');
$assert(OurSpaceArticlePresentation::excerpt(str_repeat('中', 50), 40) === str_repeat('中', 39) . '…', 'Excerpt truncation preserves UTF-8 characters without mbstring');

fwrite(STDOUT, "PASS: {$assertions} article-presentation assertions\n");
