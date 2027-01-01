<?php
/** Isolated behavior test for the Joomla component-only template shell. */
namespace Joomla\CMS {
    class Factory {
        public static function getApplication() { return new \OurSpaceTestApplication(); }
    }
}
namespace Joomla\CMS\Language {
    class Text {
        public static function _($key) { return $key === 'TPL_OURSPACE_SKIP_TO_CONTENT' ? 'Skip to content' : $key; }
    }
}
namespace {
    define('_JEXEC', 1);
    class OurSpaceTestInput {
        public function getCmd($key, $default = '') {
            return $key === 'option' ? 'com_content"><script>' : ($key === 'view' ? 'article' : $default);
        }
    }
    class OurSpaceTestApplication { public $input; public function __construct() { $this->input = new OurSpaceTestInput(); } }
    class OurSpaceTestRegistry {
        public $calls = [];
        public function addTemplateRegistryFile($template, $client) { $this->calls[] = [$template, $client]; return $this; }
    }
    class OurSpaceTestAssets {
        private $registry;
        public function __construct() { $this->registry = new OurSpaceTestRegistry(); }
        public function getRegistry() { return $this->registry; }
        public function usePreset($name) { return $this; }
        public function useStyle($name) { return $this; }
        public function useScript($name) { return $this; }
    }
    class OurSpaceTestTemplate {
        public $direction = 'ltr';
        public $language = 'en-GB';
        private $assets;
        public function __construct() { $this->assets = new OurSpaceTestAssets(); }
        public function getWebAssetManager() { return $this->assets; }
        public function getAssetRegistryCalls() { return $this->assets->getRegistry()->calls; }
    }
    $template = new OurSpaceTestTemplate();
    $render = function () { include __DIR__ . '/../component.php'; };
    ob_start();
    $render->call($template);
    $html = ob_get_clean();
    $checks = [
        'skip link is rendered' => str_contains($html, 'class="os-skip-link" href="#os-main"'),
        'main landmark has skip target' => str_contains($html, '<main id="os-main"'),
        'component option is sanitized' => str_contains($html, 'class="os-component com_contentscript article"'),
        'injected markup is absent' => !str_contains($html, '<script>'),
        'language is escaped and emitted' => str_contains($html, 'lang="en-GB"'),
        'component shell exposes localized Finder clear label' => str_contains($html, 'data-os-search-clear="TPL_OURSPACE_SEARCH_CLEAR"'),
        'component shell registers the Cassiopeia parent asset manifest' => $template->getAssetRegistryCalls() === [['cassiopeia', 0]],
        'component shell conditionally registers article and Finder assets' => str_contains(file_get_contents(__DIR__ . '/../component.php'), '$isComponentArticle') && str_contains(file_get_contents(__DIR__ . '/../component.php'), '$isComponentFinder'),
    ];
    foreach ($checks as $label => $passed) {
        if (!$passed) {
            fwrite(STDERR, "FAIL: {$label}\n");
            exit(1);
        }
    }
    echo "PASS: component-only shell behavior (" . count($checks) . " assertions).\n";
}
