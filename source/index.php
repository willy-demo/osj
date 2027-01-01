<?php
/** @package OurSpace */
defined('_JEXEC') or die;

use Joomla\CMS\Factory;
use Joomla\CMS\Language\Text;
use Joomla\CMS\Router\Route;

$app = Factory::getApplication();
$menu = $app->getMenu();
$active = $menu->getActive();
$default = $menu->getDefault();
$isHome = $active && $default && (int) $active->id === (int) $default->id;
// Joomla's tp=1 preview must be able to expose empty homepage module slots.
$previewPositions = $app->input->getInt('tp', 0) === 1;
// Template-manager preview can force this template while active/default menu detection
// does not identify the default home item. Expose all home slots in preview mode.
$renderHomepage = $isHome || $previewPositions;

$wa = $this->getWebAssetManager();
// A child template has its own asset registry; explicitly load the parent registry before using Cassiopeia presets.
$wa->getRegistry()->addTemplateRegistryFile('cassiopeia', 0);
$wa->usePreset('template.cassiopeia.' . ($this->direction === 'rtl' ? 'rtl' : 'ltr'))
    ->useStyle('template.active.language');
$wa->useStyle('template.ourspace.base')->useStyle('template.ourspace.layout')->useStyle('template.ourspace.content')->useStyle('template.ourspace.responsive');
if ($isHome || $previewPositions) {
    $wa->useStyle('template.ourspace.homepage');
}
$wa->useScript('template.ourspace.navigation')->useScript('template.ourspace.behavior');
$isArticleView = $app->input->getCmd('option') === 'com_content' && $app->input->getCmd('view') === 'article';
$isFinderSearch = $app->input->getCmd('option') === 'com_finder' && $app->input->getCmd('view') === 'search';
if ($isFinderSearch) {
    $wa->useScript('template.ourspace.finder');
}
if ($isArticleView) {
    $wa->useStyle('template.ourspace.article.style')->useScript('template.ourspace.article.script');
}
$hasMenu = $this->countModules('menu') || $previewPositions;
$hasLeft = $this->countModules('sidebar-left') || $previewPositions;
$hasRight = $this->countModules('sidebar-right') || $previewPositions;
$ratio = (string) $this->params->get('home_columns_ratio', '70:30');
if (!in_array($ratio, ['70:30', '65:35', '75:25'], true)) { $ratio = '70:30'; }
$ratioParts = array_map('intval', explode(':', $ratio));
$ratioPrimary = $ratioParts[0] . 'fr';
$ratioSecondary = $ratioParts[1] . 'fr';
$componentClass = preg_replace('/[^a-zA-Z0-9_-]/', '', $app->input->getCmd('option', 'com_content'));
$bodyClasses = ['site', $componentClass];
if ($isHome) { $bodyClasses[] = 'os-home'; }
if ($hasLeft) { $bodyClasses[] = 'has-left-sidebar'; }
if ($hasRight) { $bodyClasses[] = 'has-right-sidebar'; }
if ($hasLeft && $hasRight) { $bodyClasses[] = 'has-two-sidebars'; }
$pageClass = $active ? trim((string) $active->getParams()->get('pageclass_sfx', '')) : '';
if ($pageClass !== '') { $bodyClasses[] = preg_replace('/[^a-zA-Z0-9_ -]/', '', $pageClass); }
$hasHero = ($isHome && $this->countModules('banner')) || $previewPositions;
$homepageSections = [];
// Module content takes precedence. Avoid a homepage database query when every
// data-driven slot is already supplied by a published module.
$homepageDataPositions = ['home-01', 'home-02', 'home-03', 'home-04', 'home-05', 'home-06'];
$missingHomepageDataPositions = [];
if ($isHome) {
    foreach ($homepageDataPositions as $position) {
        if (!$this->countModules($position)) {
            $missingHomepageDataPositions[] = $position;
        }
    }
}
$needsHomepageData = $missingHomepageDataPositions !== [];
if ($needsHomepageData) {
    require_once __DIR__ . '/src/HomepageContent.php';
    try {
        $homepageSections = OurSpaceHomepageContent::fetch(
            Factory::getDbo(),
            (string) Factory::getLanguage()->getTag(),
            \Joomla\CMS\Access\Access::getAuthorisedViewLevels(),
            4,
            OurSpaceDateTime::nowSql(),
            $missingHomepageDataPositions
        );
    } catch (\Throwable $exception) {
        // An unavailable data source must not prevent the site shell from rendering.
        $homepageSections = [];
    }
}
$homepageSectionsByPosition = [];
foreach ($homepageSections as $homepageSection) {
    $homepageSectionsByPosition[$homepageSection['position']] = $homepageSection;
}
$hasHomePrimary = $isHome && ($this->countModules('home-01') || !empty($homepageSectionsByPosition['home-01']['articles']));
$hasHomeSecondary = $isHome && ($this->countModules('home-02') || !empty($homepageSectionsByPosition['home-02']['articles']));
$showHomePrimary = $hasHomePrimary || $previewPositions;
$showHomeSecondary = $hasHomeSecondary || $previewPositions;
$homeFeatureClass = $hasHomePrimary && !$hasHomeSecondary ? ' os-home-feature--primary-only' : ((!$hasHomePrimary && $hasHomeSecondary) ? ' os-home-feature--secondary-only' : '');
$showBackToTop = (bool) $this->params->get('show_back_to_top', 1);
?>
<!DOCTYPE html>
<html lang="<?php echo htmlspecialchars($this->language, ENT_QUOTES, 'UTF-8'); ?>" dir="<?php echo htmlspecialchars($this->direction, ENT_QUOTES, 'UTF-8'); ?>" data-os-search-clear="<?php echo htmlspecialchars(Text::_('TPL_OURSPACE_SEARCH_CLEAR'), ENT_QUOTES, 'UTF-8'); ?>">
<head>
  <jdoc:include type="metas" />
  <jdoc:include type="styles" />
  <jdoc:include type="scripts" />
  <meta name="viewport" content="width=device-width, initial-scale=1">
</head>
<body class="<?php echo htmlspecialchars(implode(' ', $bodyClasses), ENT_QUOTES, 'UTF-8'); ?>">
<a class="os-skip-link" href="#os-main"><?php echo htmlspecialchars(Text::_('TPL_OURSPACE_SKIP_TO_CONTENT'), ENT_QUOTES, 'UTF-8'); ?></a>
<?php if ($this->countModules('topbar') || $previewPositions) : ?>
  <div class="os-topbar"><jdoc:include type="modules" name="topbar" style="ourspace" /></div>
<?php endif; ?>
<header class="os-header<?php echo $hasHero ? ' os-header--overlay' : ''; ?>" data-os-header>
  <div class="os-header__inner">
    <a class="os-brand" href="<?php echo Route::_('index.php'); ?>" aria-label="<?php echo htmlspecialchars(Text::_('TPL_OURSPACE_HOME'), ENT_QUOTES, 'UTF-8'); ?>">Our Space</a>
    <?php if ($hasMenu) : ?>
      <nav class="os-header__navigation" id="os-navigation-panel" data-os-navigation aria-label="<?php echo htmlspecialchars(Text::_('TPL_OURSPACE_PRIMARY_NAVIGATION'), ENT_QUOTES, 'UTF-8'); ?>">
        <jdoc:include type="modules" name="menu" style="none" />
      </nav>
    <?php endif; ?>
    <?php if ($this->countModules('search') || $previewPositions) : ?><div class="os-header__search"><jdoc:include type="modules" name="search" style="none" /></div><?php endif; ?>
    <?php if ($hasMenu) : ?>
      <button class="os-menu-toggle" type="button" aria-expanded="false" aria-controls="os-navigation-panel" data-os-menu-toggle>
        <span class="os-menu-toggle__label"><?php echo htmlspecialchars(Text::_('TPL_OURSPACE_MENU'), ENT_QUOTES, 'UTF-8'); ?></span><span class="os-menu-toggle__icon" aria-hidden="true"></span>
      </button>
    <?php endif; ?>
  </div>
</header>
<?php if ($hasHero) : ?><section class="os-hero" aria-label="<?php echo htmlspecialchars(Text::_('TPL_OURSPACE_FEATURED'), ENT_QUOTES, 'UTF-8'); ?>"><jdoc:include type="modules" name="banner" style="ourspace" /></section><?php endif; ?>
<?php if ($this->countModules('below-top') || $previewPositions) : ?><div class="os-below-top"><jdoc:include type="modules" name="below-top" style="ourspace" /></div><?php endif; ?>
<?php if ($renderHomepage) : ?>
  <?php if ($showHomePrimary || $showHomeSecondary) : ?>
    <section class="os-home-feature<?php echo $homeFeatureClass; ?>" style="--os-home-primary:<?php echo $ratioPrimary; ?>;--os-home-secondary:<?php echo $ratioSecondary; ?>">
      <?php if ($showHomePrimary) : ?><div class="os-home-feature__primary"><?php if ($this->countModules('home-01')) : ?><jdoc:include type="modules" name="home-01" style="ourspace" /><?php elseif (!empty($homepageSectionsByPosition['home-01']['articles'])) : $sections = [$homepageSectionsByPosition['home-01']]; include __DIR__ . '/html/layouts/ourspace/homepage-sections.php'; ?><?php elseif ($previewPositions) : ?><jdoc:include type="modules" name="home-01" style="ourspace" /><?php endif; ?></div><?php endif; ?>
      <?php if ($showHomeSecondary) : ?><div class="os-home-feature__secondary"><?php if ($this->countModules('home-02')) : ?><jdoc:include type="modules" name="home-02" style="ourspace" /><?php elseif (!empty($homepageSectionsByPosition['home-02']['articles'])) : $sections = [$homepageSectionsByPosition['home-02']]; include __DIR__ . '/html/layouts/ourspace/homepage-sections.php'; ?><?php elseif ($previewPositions) : ?><jdoc:include type="modules" name="home-02" style="ourspace" /><?php endif; ?></div><?php endif; ?>
    </section>
  <?php endif; ?>
  <?php if ($this->countModules('home-03')) : ?><section class="os-home-section os-home-section--3"><jdoc:include type="modules" name="home-03" style="ourspace" /></section><?php elseif (!empty($homepageSectionsByPosition['home-03']['articles'])) : $sections = [$homepageSectionsByPosition['home-03']]; include __DIR__ . '/html/layouts/ourspace/homepage-sections.php'; ?><?php elseif ($previewPositions) : ?><section class="os-home-section os-home-section--3"><jdoc:include type="modules" name="home-03" style="ourspace" /></section><?php endif; ?>
  <?php if ($this->countModules('home-04')) : ?><section class="os-home-section os-home-section--4"><jdoc:include type="modules" name="home-04" style="ourspace" /></section><?php elseif (!empty($homepageSectionsByPosition['home-04']['articles'])) : $sections = [$homepageSectionsByPosition['home-04']]; include __DIR__ . '/html/layouts/ourspace/homepage-sections.php'; ?><?php elseif ($previewPositions) : ?><section class="os-home-section os-home-section--4"><jdoc:include type="modules" name="home-04" style="ourspace" /></section><?php endif; ?>
  <?php if ($this->countModules('home-05')) : ?><section class="os-home-section os-home-section--5"><jdoc:include type="modules" name="home-05" style="ourspace" /></section><?php elseif (!empty($homepageSectionsByPosition['home-05']['articles'])) : $sections = [$homepageSectionsByPosition['home-05']]; include __DIR__ . '/html/layouts/ourspace/homepage-sections.php'; ?><?php elseif ($previewPositions) : ?><section class="os-home-section os-home-section--5"><jdoc:include type="modules" name="home-05" style="ourspace" /></section><?php endif; ?>
  <?php if ($this->countModules('home-06')) : ?><section class="os-home-section os-home-section--6"><jdoc:include type="modules" name="home-06" style="ourspace" /></section><?php elseif (!empty($homepageSectionsByPosition['home-06']['articles'])) : $sections = [$homepageSectionsByPosition['home-06']]; include __DIR__ . '/html/layouts/ourspace/homepage-sections.php'; ?><?php elseif ($previewPositions) : ?><section class="os-home-section os-home-section--6"><jdoc:include type="modules" name="home-06" style="ourspace" /></section><?php endif; ?>
  <?php if ($this->countModules('home-07') || $previewPositions) : ?><section class="os-home-section os-home-section--7"><jdoc:include type="modules" name="home-07" style="ourspace" /></section><?php endif; ?>
<?php endif; ?>
<?php if ($this->countModules('top-a or top-b') || $previewPositions) : ?><div class="os-paired-region os-paired-region--top">
  <?php if ($this->countModules('top-a') || $previewPositions) : ?><div><jdoc:include type="modules" name="top-a" style="ourspace" /></div><?php endif; ?>
  <?php if ($this->countModules('top-b') || $previewPositions) : ?><div><jdoc:include type="modules" name="top-b" style="ourspace" /></div><?php endif; ?>
</div><?php endif; ?>
<?php if ($this->countModules('main-top') || $previewPositions) : ?><div class="os-main-top"><jdoc:include type="modules" name="main-top" style="ourspace" /></div><?php endif; ?>
<div class="os-page-layout">
  <?php if ($hasLeft) : ?><aside class="os-sidebar os-sidebar--left"><jdoc:include type="modules" name="sidebar-left" style="ourspace" /></aside><?php endif; ?>
  <main id="os-main" class="os-main" tabindex="-1">
    <?php if ($this->countModules('breadcrumbs') || $previewPositions) : ?><div class="os-breadcrumbs"><jdoc:include type="modules" name="breadcrumbs" style="ourspace" /></div><?php endif; ?>
    <jdoc:include type="message" />
    <jdoc:include type="component" />
  </main>
  <?php if ($hasRight) : ?><aside class="os-sidebar os-sidebar--right"><jdoc:include type="modules" name="sidebar-right" style="ourspace" /></aside><?php endif; ?>
</div>
<?php if ($this->countModules('main-bottom') || $previewPositions) : ?><div class="os-main-bottom"><jdoc:include type="modules" name="main-bottom" style="ourspace" /></div><?php endif; ?>
<?php if ($this->countModules('bottom-a or bottom-b') || $previewPositions) : ?><div class="os-paired-region os-paired-region--bottom">
  <?php if ($this->countModules('bottom-a') || $previewPositions) : ?><div><jdoc:include type="modules" name="bottom-a" style="ourspace" /></div><?php endif; ?>
  <?php if ($this->countModules('bottom-b') || $previewPositions) : ?><div><jdoc:include type="modules" name="bottom-b" style="ourspace" /></div><?php endif; ?>
</div><?php endif; ?>
<?php if ($this->countModules('footer') || $previewPositions) : ?><footer class="os-footer"><jdoc:include type="modules" name="footer" style="ourspace" /></footer><?php endif; ?>
<?php if ($showBackToTop) : ?><button class="os-back-to-top" type="button" data-os-back-to-top aria-label="<?php echo htmlspecialchars(Text::_('TPL_OURSPACE_BACK_TO_TOP'), ENT_QUOTES, 'UTF-8'); ?>" hidden>↑</button><?php endif; ?>
<?php if ($this->countModules('debug') || $previewPositions) : ?><jdoc:include type="modules" name="debug" style="none" /><?php endif; ?>
</body>
</html>
