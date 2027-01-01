<?php
defined('_JEXEC') or die;
use Joomla\CMS\Language\Text;
$wa = $this->getWebAssetManager();
// A child template has its own asset registry; explicitly load the parent registry before using Cassiopeia presets.
$wa->getRegistry()->addTemplateRegistryFile('cassiopeia', 0);
$wa->usePreset('template.cassiopeia.' . ($this->direction === 'rtl' ? 'rtl' : 'ltr'))
    ->useStyle('template.active.language');
$wa->useStyle('template.ourspace.base')->useStyle('template.ourspace.layout')->useStyle('template.ourspace.responsive');
?>
<!DOCTYPE html><html lang="<?php echo htmlspecialchars($this->language, ENT_QUOTES, 'UTF-8'); ?>" dir="<?php echo htmlspecialchars($this->direction, ENT_QUOTES, 'UTF-8'); ?>"><head><jdoc:include type="metas" /><jdoc:include type="styles" /><jdoc:include type="scripts" /><meta name="viewport" content="width=device-width, initial-scale=1"></head><body class="os-offline"><main class="os-offline__content"><span class="os-brand">Our Space</span><h1><?php echo htmlspecialchars(Text::_('TPL_OURSPACE_OFFLINE_TITLE'), ENT_QUOTES, 'UTF-8'); ?></h1><p><?php echo htmlspecialchars(Text::_('TPL_OURSPACE_OFFLINE_MESSAGE'), ENT_QUOTES, 'UTF-8'); ?></p><jdoc:include type="message" /></main></body></html>
