<?php
defined('_JEXEC') or die;
use Joomla\CMS\Language\Text;
use Joomla\CMS\Router\Route;
$error = $this->error ?? null;
$code = is_object($error) && method_exists($error, 'getCode') ? (int) $error->getCode() : 500;
if ($code < 400 || $code > 599) { $code = 500; }
http_response_code($code);
$title = $code === 404 ? Text::_('TPL_OURSPACE_ERROR_404_TITLE') : Text::_('TPL_OURSPACE_ERROR_TITLE');
$message = $code === 404 ? Text::_('TPL_OURSPACE_ERROR_404_MESSAGE') : Text::_('TPL_OURSPACE_ERROR_MESSAGE');
$wa = $this->getWebAssetManager();
// A child template has its own asset registry; explicitly load the parent registry before using Cassiopeia presets.
$wa->getRegistry()->addTemplateRegistryFile('cassiopeia', 0);
$wa->usePreset('template.cassiopeia.' . ($this->direction === 'rtl' ? 'rtl' : 'ltr'))
    ->useStyle('template.active.language');
$wa->useStyle('template.ourspace.base')->useStyle('template.ourspace.layout')->useStyle('template.ourspace.responsive');
?>
<!DOCTYPE html><html lang="<?php echo htmlspecialchars($this->language, ENT_QUOTES, 'UTF-8'); ?>" dir="<?php echo htmlspecialchars($this->direction, ENT_QUOTES, 'UTF-8'); ?>"><head><jdoc:include type="metas" /><jdoc:include type="styles" /><jdoc:include type="scripts" /><meta name="viewport" content="width=device-width, initial-scale=1"></head><body class="os-error"><main class="os-error__content"><p class="os-error__code"><?php echo $code; ?></p><h1><?php echo htmlspecialchars($title, ENT_QUOTES, 'UTF-8'); ?></h1><p><?php echo htmlspecialchars($message, ENT_QUOTES, 'UTF-8'); ?></p><p><a href="<?php echo htmlspecialchars(Route::_('index.php'), ENT_QUOTES, 'UTF-8'); ?>"><?php echo htmlspecialchars(Text::_('TPL_OURSPACE_RETURN_HOME'), ENT_QUOTES, 'UTF-8'); ?></a></p></main></body></html>
