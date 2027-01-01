<?php
defined('_JEXEC') or die;
use Joomla\CMS\Factory;
use Joomla\CMS\Language\Text;
$app = Factory::getApplication();
$wa = $this->getWebAssetManager();
// A child template has its own asset registry; explicitly load the parent registry before using Cassiopeia presets.
$wa->getRegistry()->addTemplateRegistryFile('cassiopeia', 0);
$wa->usePreset('template.cassiopeia.' . ($this->direction === 'rtl' ? 'rtl' : 'ltr'))
    ->useStyle('template.active.language');
$wa->useStyle('template.ourspace.base')->useStyle('template.ourspace.layout')->useStyle('template.ourspace.content')->useStyle('template.ourspace.responsive');
$componentOptionRaw = $app->input->getCmd('option', 'com_content');
$componentViewRaw = $app->input->getCmd('view', '');
$isComponentArticle = $componentOptionRaw === 'com_content' && $componentViewRaw === 'article';
$isComponentFinder = $componentOptionRaw === 'com_finder' && $componentViewRaw === 'search';
if ($isComponentArticle) {
    $wa->useStyle('template.ourspace.article.style')->useScript('template.ourspace.article.script');
}
if ($isComponentFinder) {
    $wa->useScript('template.ourspace.finder');
}
$componentOption = preg_replace('/[^a-zA-Z0-9_-]/', '', $app->input->getCmd('option', 'com_content'));
$componentView = preg_replace('/[^a-zA-Z0-9_-]/', '', $app->input->getCmd('view', ''));
$bodyClasses = ['os-component', $componentOption];
if ($componentView !== '') { $bodyClasses[] = $componentView; }
?>
<!DOCTYPE html><html lang="<?php echo htmlspecialchars($this->language, ENT_QUOTES, 'UTF-8'); ?>" dir="<?php echo htmlspecialchars($this->direction, ENT_QUOTES, 'UTF-8'); ?>" data-os-search-clear="<?php echo htmlspecialchars(Text::_('TPL_OURSPACE_SEARCH_CLEAR'), ENT_QUOTES, 'UTF-8'); ?>"><head>
<jdoc:include type="metas" /><jdoc:include type="styles" /><jdoc:include type="scripts" /><meta name="viewport" content="width=device-width, initial-scale=1">
</head><body class="<?php echo htmlspecialchars(implode(' ', $bodyClasses), ENT_QUOTES, 'UTF-8'); ?>"><a class="os-skip-link" href="#os-main"><?php echo htmlspecialchars(Text::_('TPL_OURSPACE_SKIP_TO_CONTENT'), ENT_QUOTES, 'UTF-8'); ?></a><main id="os-main" class="os-component__main" tabindex="-1"><jdoc:include type="message" /><jdoc:include type="component" /></main></body></html>
