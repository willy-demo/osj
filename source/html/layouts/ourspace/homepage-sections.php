<?php
/** @var array $sections */
defined('_JEXEC') or die;

foreach ($sections as $section) :
    if (empty($section['articles'])) {
        continue;
    }
    $alias = preg_replace('/[^a-z0-9-]/', '', (string) $section['alias']);
    $headingKey = 'TPL_OURSPACE_SECTION_' . $section['key'];
    $categoryUrl = (string) ($section['category_url'] ?? '');
    ?>
    <section class="os-home-content os-home-content--<?php echo htmlspecialchars($alias, ENT_QUOTES, 'UTF-8'); ?>" aria-labelledby="os-home-heading-<?php echo htmlspecialchars($alias, ENT_QUOTES, 'UTF-8'); ?>">
      <div class="os-home-content__inner">
        <div class="os-home-content__heading">
          <h2 id="os-home-heading-<?php echo htmlspecialchars($alias, ENT_QUOTES, 'UTF-8'); ?>"><?php echo htmlspecialchars(Joomla\CMS\Language\Text::_($headingKey), ENT_QUOTES, 'UTF-8'); ?></h2>
          <?php if ($categoryUrl !== '') : ?><a class="os-home-content__all" href="<?php echo htmlspecialchars($categoryUrl, ENT_QUOTES, 'UTF-8'); ?>"><?php echo htmlspecialchars(Joomla\CMS\Language\Text::_('TPL_OURSPACE_VIEW_ALL'), ENT_QUOTES, 'UTF-8'); ?></a><?php endif; ?>
        </div>
        <div class="os-home-cards">
          <?php foreach ($section['articles'] as $article) : ?>
            <article class="os-home-card">
              <?php if ($article['image'] !== '') : ?>
                <a class="os-home-card__image" href="<?php echo htmlspecialchars($article['url'], ENT_QUOTES, 'UTF-8'); ?>" tabindex="-1" aria-hidden="true">
                  <img src="<?php echo htmlspecialchars(rtrim(Joomla\CMS\Uri\Uri::root(true), '/') . '/' . ltrim($article['image'], '/'), ENT_QUOTES, 'UTF-8'); ?>" alt="<?php echo htmlspecialchars($article['image_alt'], ENT_QUOTES, 'UTF-8'); ?>" loading="lazy">
                </a>
              <?php endif; ?>
              <div class="os-home-card__body">
                <?php if ($article['category_title'] !== '') : ?><p class="os-home-card__eyebrow"><?php echo htmlspecialchars($article['category_title'], ENT_QUOTES, 'UTF-8'); ?></p><?php endif; ?>
                <h3><a href="<?php echo htmlspecialchars($article['url'], ENT_QUOTES, 'UTF-8'); ?>"><?php echo htmlspecialchars($article['title'], ENT_QUOTES, 'UTF-8'); ?></a></h3>
                <?php if ($article['introtext'] !== '') : ?><p><?php echo htmlspecialchars($article['introtext'], ENT_QUOTES, 'UTF-8'); ?></p><?php endif; ?>
                <?php if ($article['published'] !== '') : ?><time datetime="<?php echo htmlspecialchars(OurSpaceDateTime::displayIso8601Utc($article['published']), ENT_QUOTES, 'UTF-8'); ?>"><?php echo htmlspecialchars(Joomla\CMS\HTML\HTMLHelper::_('date', $article['published'], Joomla\CMS\Language\Text::_('DATE_FORMAT_LC3')), ENT_QUOTES, 'UTF-8'); ?></time><?php endif; ?>
              </div>
            </article>
          <?php endforeach; ?>
        </div>
      </div>
    </section>
<?php endforeach; ?>
