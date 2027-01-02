<?php
/**
 * @package OurSpace
 * Joomla com_content article layout override.
 */
defined('_JEXEC') or die;

use Joomla\CMS\Factory;
use Joomla\CMS\HTML\HTMLHelper;
use Joomla\CMS\Language\Text;
use Joomla\CMS\Router\Route;
use Joomla\CMS\Uri\Uri;

$app = Factory::getApplication();
require_once JPATH_THEMES . '/' . $app->getTemplate() . '/src/ArticlePresentation.php';
require_once JPATH_THEMES . '/' . $app->getTemplate() . '/src/ArticleNavigation.php';
require_once JPATH_THEMES . '/' . $app->getTemplate() . '/src/ArticleLanguageAlternates.php';
require_once JPATH_THEMES . '/' . $app->getTemplate() . '/src/ArticleRoutes.php';

$item = $this->item;
if (!$item) {
    return;
}

$document = Factory::getApplication()->getDocument();
$params = $item->params ?? null;
$showAuthor = $params && method_exists($params, 'get') ? (bool) $params->get('show_author', 1) : true;
$showCreateDate = $params && method_exists($params, 'get') ? (bool) $params->get('show_create_date', 1) : true;
$showModifyDate = $params && method_exists($params, 'get') ? (bool) $params->get('show_modify_date', 1) : true;
$showCategory = $params && method_exists($params, 'get') ? (bool) $params->get('show_category', 1) : true;
$title = (string) ($item->title ?? '');
$intro = (string) ($item->introtext ?? '');
$body = (string) ($item->text ?? '');
$body = $body !== '' ? $body : $intro;
$tocData = OurSpaceArticlePresentation::buildTableOfContents($body);
$body = $tocData['html'];
$readMinutes = OurSpaceArticlePresentation::readingTime($body);
$description = trim((string) ($item->metadesc ?? ''));
if ($description === '') {
    $description = OurSpaceArticlePresentation::excerpt($intro !== '' ? $intro : $body, 300);
}
// Canonical, previous/next, related and homepage article links all use
// the same Joomla-native id:alias/category/language route boundary.
$getArticleRoute = static function ($row): string {
    return OurSpaceArticleRoutes::articleRoute(
        $row,
        static function (string $idAlias, int $catid, string $language): string {
            return \Joomla\Component\Content\Site\Helper\RouteHelper::getArticleRoute($idAlias, $catid, $language);
        }
    );
};
$canonical = '';
try {
    $route = $getArticleRoute($item);
    if ($route !== '') {
        $canonicalCandidate = Uri::root() . ltrim(Route::_($route, false), '/');
        $canonical = OurSpaceArticlePresentation::safeCanonicalUrl($canonicalCandidate, Uri::root());
    }
} catch (\Throwable $exception) {
    $canonical = '';
}
if ($canonical !== '') {
    $document->addHeadLink($canonical, 'canonical');
}

// Emit hreflang only for Joomla-associated articles that are currently
// published, accessible to this visitor, and routed to this same site.
$currentLanguage = trim((string) ($item->language ?? '*'));
if ($canonical !== '' && preg_match('/^[a-z]{2,3}(?:-[a-z0-9]{2,8})*$/i', $currentLanguage) && $currentLanguage !== '*') {
    $document->addHeadLink($canonical, 'alternate', 'rel', ['hreflang' => $currentLanguage]);
    try {
        $associationClass = '\Joomla\Component\Content\Site\Helper\AssociationHelper';
        $associationRoutes = class_exists($associationClass) && method_exists($associationClass, 'getAssociations')
            ? (array) $associationClass::getAssociations((int) $item->id, 'article')
            : [];
        $alternateLinks = OurSpaceArticleLanguageAlternates::buildFromRoutes(
            $associationRoutes,
            $currentLanguage,
            static function (string $route): string {
                return Uri::root() . ltrim(Route::_($route, false), '/');
            },
            Uri::root()
        );
        foreach ($alternateLinks as $languageTag => $alternateUrl) {
            $document->addHeadLink($alternateUrl, 'alternate', 'rel', ['hreflang' => $languageTag]);
        }
    } catch (\Throwable $exception) {
        // SEO alternates are optional; association failures must not break content.
    }
}
if ($description !== '') {
    $document->setDescription($description);
    $document->setMetaData('og:description', $description, 'property');
    $document->setMetaData('twitter:description', $description);
}
$document->setMetaData('og:type', 'article', 'property');
$document->setMetaData('og:title', $title, 'property');
$document->setMetaData('twitter:card', 'summary_large_image');
$document->setMetaData('twitter:title', $title);
$published = OurSpaceArticlePresentation::safeDateTime($item->publish_up ?? '') ?: OurSpaceArticlePresentation::safeDateTime($item->created ?? '');
$modified = OurSpaceArticlePresentation::safeDateTime($item->modified ?? '');
$publishedIso = OurSpaceDateTime::displayIso8601Utc($published);
$modifiedIso = OurSpaceDateTime::displayIso8601Utc($modified);
if ($published !== '') {
    $document->setMetaData('article:published_time', $publishedIso, 'property');
}
if ($modified !== '') {
    $document->setMetaData('article:modified_time', $modifiedIso, 'property');
}
$author = trim((string) ($item->author ?? $item->created_by_alias ?? ''));
if ($author !== '') {
    $document->setMetaData('author', $author);
    $document->setMetaData('article:author', $author, 'property');
}
$categoryTitle = (string) ($item->category_title ?? '');
$sourceName = '';
$sourceUrl = '';
foreach (($item->jcfields ?? []) as $customField) {
    $fieldName = strtolower((string) ($customField->name ?? ''));
    if ($fieldName === 'source' || $fieldName === 'source_name') {
        $sourceName = trim(strip_tags((string) ($customField->value ?? '')));
    } elseif ($fieldName === 'source_url') {
        $sourceUrl = OurSpaceArticlePresentation::safeHttpUrl((string) ($customField->value ?? ''));
    }
}
if ($categoryTitle !== '') {
    $document->setMetaData('article:section', $categoryTitle, 'property');
}

$image = '';
$imageAlt = $title;
$imageCaption = '';
$images = json_decode((string) ($item->images ?? '{}'));
if (is_object($images)) {
    // Select the first valid local image and keep its alt/caption metadata paired
    // with that same source. An invalid full-text path must not suppress a valid
    // intro image fallback.
    foreach (['fulltext', 'intro'] as $imageType) {
        $candidate = OurSpaceArticlePresentation::safeMediaPath((string) ($images->{'image_' . $imageType} ?? ''));
        if ($candidate === '') {
            continue;
        }

        $image = Uri::root() . $candidate;
        $imageAlt = trim((string) ($images->{'image_' . $imageType . '_alt'} ?? ''));
        $imageCaption = trim((string) ($images->{'image_' . $imageType . '_caption'} ?? ''));
        break;
    }

    if ($imageAlt === '') {
        $imageAlt = $title;
    }
}
if ($image !== '') {
    $document->setMetaData('og:image', $image, 'property');
    $document->setMetaData('twitter:image', $image);
}

$schema = [
    '@context' => 'https://schema.org',
    '@type' => 'Article',
    'headline' => $title,
    'description' => $description,
    'datePublished' => $publishedIso !== '' ? $publishedIso : null,
    'dateModified' => $modifiedIso !== '' ? $modifiedIso : null,
    'author' => $author !== '' ? ['@type' => 'Person', 'name' => $author] : null,
    'image' => $image !== '' ? [$image] : null,
    'mainEntityOfPage' => $canonical !== '' ? $canonical : null,
    'citation' => $sourceUrl !== '' ? $sourceUrl : null,
];
$schema = array_filter($schema, static fn($value) => $value !== null && $value !== '');
$document->addCustomTag('<script type="application/ld+json">' . json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) . '</script>');

$publishedDate = OurSpaceArticlePresentation::safeDateTime($item->publish_up ?? '') ?: OurSpaceArticlePresentation::safeDateTime($item->created ?? '');
$modifiedDate = OurSpaceArticlePresentation::safeDateTime($item->modified ?? '');
$articleUrl = $canonical !== '' ? $canonical : Uri::current();
$shareUrl = rawurlencode($articleUrl);
$shareTitle = rawurlencode($title);
$shareLinks = [
    'x' => 'https://twitter.com/intent/tweet?url=' . $shareUrl . '&text=' . $shareTitle,
    'linkedin' => 'https://www.linkedin.com/sharing/share-offsite/?url=' . $shareUrl,
    'email' => 'mailto:?subject=' . $shareTitle . '&body=' . $shareUrl,
];
$events = $item->event ?? null;
$navigation = ['related' => [], 'previous' => null, 'next' => null];
try {
    $navigation = OurSpaceArticleNavigation::fetch(
        Factory::getDbo(),
        (int) ($item->id ?? 0),
        (int) ($item->catid ?? 0),
        (string) ($item->language ?? '*') === '*' ? (string) $app->getLanguage()->getTag() : (string) $item->language,
        Factory::getUser()->getAuthorisedViewLevels(),
        OurSpaceDateTime::nowSql(),
        3,
        array_map(static fn($tag) => (int) ($tag->tag_id ?? $tag->id ?? 0), (array) ($item->tags->itemTags ?? []))
    );
} catch (\Throwable $exception) {
    // Navigation is supplementary; a lookup failure must never break article rendering.
}
$articleRoute = static function ($row) use ($getArticleRoute): string {
    $route = $getArticleRoute($row);
    return $route !== '' ? Route::_($route) : '';
};
?>
<?php
// Preserve Joomla's native multi-page article navigation and its configured
// top/bottom + relative/inline placement semantics.
$articlePagination = (string) ($item->pagination ?? '');
$paginationAtTop = empty($item->paginationposition);
$paginationRelative = !empty($item->paginationrelative);
?>
<?php if ($articlePagination !== '' && $paginationAtTop && $paginationRelative) : ?>
  <div class="os-article__pagination os-article__pagination--relative os-article__pagination--top"><?php echo $articlePagination; ?></div>
<?php endif; ?>
<article class="os-article" itemscope itemtype="https://schema.org/Article">
  <?php if ($events && !empty($events->afterDisplayTitle)) : ?>
    <div class="os-article__plugin os-article__plugin--after-title"><?php echo $events->afterDisplayTitle; ?></div>
  <?php endif; ?>
  <header class="os-article__header">
    <?php if ($showCategory && $categoryTitle !== '') : ?><div class="os-article__eyebrow"><?php echo htmlspecialchars($categoryTitle, ENT_QUOTES, 'UTF-8'); ?></div><?php endif; ?>
    <h1 class="os-article__title" itemprop="headline"><?php echo htmlspecialchars($title, ENT_QUOTES, 'UTF-8'); ?></h1>
    <div class="os-article__meta">
      <?php if ($showAuthor && $author !== '') : ?><span><?php echo Text::_('TPL_OURSPACE_ARTICLE_BY'); ?> <?php echo htmlspecialchars($author, ENT_QUOTES, 'UTF-8'); ?></span><?php endif; ?>
      <?php if ($showCreateDate && $publishedDate !== '') : ?><span><time datetime="<?php echo htmlspecialchars($publishedDate, ENT_QUOTES, 'UTF-8'); ?>"><?php echo htmlspecialchars(HTMLHelper::_('date', $publishedDate, Text::_('DATE_FORMAT_LC3')), ENT_QUOTES, 'UTF-8'); ?></time></span><?php endif; ?>
      <?php if ($showModifyDate && $modifiedDate !== '' && $modifiedDate !== $publishedDate) : ?><span><?php echo Text::_('TPL_OURSPACE_ARTICLE_UPDATED'); ?> <time datetime="<?php echo htmlspecialchars($modifiedDate, ENT_QUOTES, 'UTF-8'); ?>"><?php echo htmlspecialchars(HTMLHelper::_('date', $modifiedDate, Text::_('DATE_FORMAT_LC3')), ENT_QUOTES, 'UTF-8'); ?></time></span><?php endif; ?>
      <?php if ($sourceName !== '') : ?><span><?php echo Text::_('TPL_OURSPACE_ARTICLE_SOURCE'); ?> <?php if ($sourceUrl !== '') : ?><a href="<?php echo htmlspecialchars($sourceUrl, ENT_QUOTES, 'UTF-8'); ?>" target="_blank" rel="noopener noreferrer"><?php echo htmlspecialchars($sourceName, ENT_QUOTES, 'UTF-8'); ?></a><?php else : ?><?php echo htmlspecialchars($sourceName, ENT_QUOTES, 'UTF-8'); ?><?php endif; ?></span><?php endif; ?>
      <span><?php echo Text::sprintf('TPL_OURSPACE_ARTICLE_READ_TIME', $readMinutes); ?></span>
    </div>
  </header>

  <?php if ($events && !empty($events->beforeDisplayContent)) : ?><div class="os-article__plugin"><?php echo $events->beforeDisplayContent; ?></div><?php endif; ?>

  <?php if ($image !== '') : ?><figure class="os-article__hero-image"><img src="<?php echo htmlspecialchars($image, ENT_QUOTES, 'UTF-8'); ?>" alt="<?php echo htmlspecialchars($imageAlt, ENT_QUOTES, 'UTF-8'); ?>" loading="eager"><?php if ($imageCaption !== '') : ?><figcaption><?php echo htmlspecialchars($imageCaption, ENT_QUOTES, 'UTF-8'); ?></figcaption><?php endif; ?></figure><?php endif; ?>

  <div class="os-article__toolbar">
    <div class="os-article__share"><span><?php echo Text::_('TPL_OURSPACE_ARTICLE_SHARE'); ?></span>
      <a href="<?php echo htmlspecialchars($shareLinks['x'], ENT_QUOTES, 'UTF-8'); ?>" target="_blank" rel="noopener noreferrer">X</a>
      <a href="<?php echo htmlspecialchars($shareLinks['linkedin'], ENT_QUOTES, 'UTF-8'); ?>" target="_blank" rel="noopener noreferrer">LinkedIn</a>
      <a href="<?php echo htmlspecialchars($shareLinks['email'], ENT_QUOTES, 'UTF-8'); ?>">Email</a>
    </div>
    <button type="button" data-os-copy-link data-copy-text="<?php echo htmlspecialchars($articleUrl, ENT_QUOTES, 'UTF-8'); ?>" data-success-text="<?php echo htmlspecialchars(Text::_('TPL_OURSPACE_ARTICLE_COPY_SUCCESS'), ENT_QUOTES, 'UTF-8'); ?>" data-failure-text="<?php echo htmlspecialchars(Text::_('TPL_OURSPACE_ARTICLE_COPY_FAILURE'), ENT_QUOTES, 'UTF-8'); ?>"><?php echo Text::_('TPL_OURSPACE_ARTICLE_COPY_LINK'); ?></button>
    <button type="button" onclick="window.print()"><?php echo Text::_('TPL_OURSPACE_ARTICLE_PRINT'); ?></button>
    <span class="os-article__copy-status" data-os-copy-status aria-live="polite"></span>
  </div>

  <?php if (count($tocData['items']) >= 3) : ?>
    <nav class="os-article__toc" aria-label="<?php echo htmlspecialchars(Text::_('TPL_OURSPACE_ARTICLE_CONTENTS'), ENT_QUOTES, 'UTF-8'); ?>">
      <h2><?php echo Text::_('TPL_OURSPACE_ARTICLE_CONTENTS'); ?></h2>
      <ol><?php foreach ($tocData['items'] as $tocItem) : ?><li class="os-article__toc-level-<?php echo (int) $tocItem['level']; ?>"><a href="#<?php echo rawurlencode($tocItem['id']); ?>"><?php echo htmlspecialchars($tocItem['title'], ENT_QUOTES, 'UTF-8'); ?></a></li><?php endforeach; ?></ol>
    </nav>
  <?php endif; ?>

  <?php if ($articlePagination !== '' && $paginationAtTop && !$paginationRelative) : ?>
    <div class="os-article__pagination os-article__pagination--inline os-article__pagination--top"><?php echo $articlePagination; ?></div>
  <?php endif; ?>

  <div class="os-article__body" itemprop="articleBody"
       data-os-gallery-label="<?php echo htmlspecialchars(Text::_('TPL_OURSPACE_GALLERY_LABEL'), ENT_QUOTES, 'UTF-8'); ?>"
       data-os-gallery-close="<?php echo htmlspecialchars(Text::_('TPL_OURSPACE_GALLERY_CLOSE'), ENT_QUOTES, 'UTF-8'); ?>"
       data-os-gallery-previous="<?php echo htmlspecialchars(Text::_('TPL_OURSPACE_GALLERY_PREVIOUS'), ENT_QUOTES, 'UTF-8'); ?>"
       data-os-gallery-next="<?php echo htmlspecialchars(Text::_('TPL_OURSPACE_GALLERY_NEXT'), ENT_QUOTES, 'UTF-8'); ?>"><?php echo $body; ?></div>

  <?php if ($articlePagination !== '' && !$paginationAtTop && !$paginationRelative) : ?>
    <div class="os-article__pagination os-article__pagination--inline os-article__pagination--bottom"><?php echo $articlePagination; ?></div>
  <?php endif; ?>

  <?php if (!empty($item->tags->itemTags)) : ?>
    <div class="os-article__tags" aria-label="<?php echo htmlspecialchars(Text::_('TPL_OURSPACE_ARTICLE_TAGS'), ENT_QUOTES, 'UTF-8'); ?>">
      <?php echo Joomla\CMS\Layout\LayoutHelper::render('joomla.content.tags', $item->tags->itemTags); ?>
    </div>
  <?php endif; ?>

  <?php if ($events && !empty($events->afterDisplayContent)) : ?><div class="os-article__plugin"><?php echo $events->afterDisplayContent; ?></div><?php endif; ?>

  <?php if ($navigation['previous'] || $navigation['next']) : ?>
    <nav class="os-article__adjacent" aria-label="<?php echo htmlspecialchars(Text::_('TPL_OURSPACE_ARTICLE_ADJACENT'), ENT_QUOTES, 'UTF-8'); ?>">
      <?php if ($navigation['previous']) : ?><a class="os-article__adjacent-link os-article__adjacent-link--previous" href="<?php echo htmlspecialchars($articleRoute($navigation['previous']), ENT_QUOTES, 'UTF-8'); ?>"><span><?php echo Text::_('TPL_OURSPACE_ARTICLE_PREVIOUS'); ?></span><strong><?php echo htmlspecialchars((string) $navigation['previous']->title, ENT_QUOTES, 'UTF-8'); ?></strong></a><?php endif; ?>
      <?php if ($navigation['next']) : ?><a class="os-article__adjacent-link os-article__adjacent-link--next" href="<?php echo htmlspecialchars($articleRoute($navigation['next']), ENT_QUOTES, 'UTF-8'); ?>"><span><?php echo Text::_('TPL_OURSPACE_ARTICLE_NEXT'); ?></span><strong><?php echo htmlspecialchars((string) $navigation['next']->title, ENT_QUOTES, 'UTF-8'); ?></strong></a><?php endif; ?>
    </nav>
  <?php endif; ?>

  <?php if (!empty($navigation['related'])) : ?>
    <section class="os-article__related" aria-labelledby="os-related-title">
      <h2 id="os-related-title"><?php echo Text::_('TPL_OURSPACE_ARTICLE_RELATED'); ?></h2>
      <div class="os-article__related-grid">
        <?php foreach ($navigation['related'] as $related) : ?>
          <?php
          $relatedImage = '';
          $relatedImages = json_decode((string) ($related->images ?? '{}'));
          if (is_object($relatedImages)) {
              $relatedImagePath = OurSpaceArticlePresentation::safeMediaPath((string) (($relatedImages->image_intro ?? '') ?: ($relatedImages->image_fulltext ?? '')));
              if ($relatedImagePath !== '') {
                  $relatedImage = Uri::root() . $relatedImagePath;
              }
          }
          $relatedExcerpt = OurSpaceArticlePresentation::excerpt((string) ($related->introtext ?? ''), 150);
          ?>
          <article class="os-article__related-card">
            <a href="<?php echo htmlspecialchars($articleRoute($related), ENT_QUOTES, 'UTF-8'); ?>">
              <?php if ($relatedImage !== '') : ?><img class="os-article__related-image" src="<?php echo htmlspecialchars($relatedImage, ENT_QUOTES, 'UTF-8'); ?>" alt="" loading="lazy" decoding="async"><?php endif; ?>
              <span><?php echo htmlspecialchars((string) ($related->category_title ?? $categoryTitle), ENT_QUOTES, 'UTF-8'); ?></span>
              <h3><?php echo htmlspecialchars((string) $related->title, ENT_QUOTES, 'UTF-8'); ?></h3>
              <?php if ($relatedExcerpt !== '') : ?><p><?php echo htmlspecialchars($relatedExcerpt, ENT_QUOTES, 'UTF-8'); ?></p><?php endif; ?>
            </a>
          </article>
        <?php endforeach; ?>
      </div>
    </section>
  <?php endif; ?>
</article>
<?php if ($articlePagination !== '' && !$paginationAtTop && $paginationRelative) : ?>
  <div class="os-article__pagination os-article__pagination--relative os-article__pagination--bottom"><?php echo $articlePagination; ?></div>
<?php endif; ?>
