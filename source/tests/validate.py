#!/usr/bin/env python3
"""Static contract checks for the Our Space Cassiopeia child template."""
from pathlib import Path
import json, re, subprocess, sys, xml.etree.ElementTree as ET
ROOT = Path(__file__).resolve().parents[1]
errors = []
required = [
    'templateDetails.xml', 'index.php', 'component.php', 'error.php', 'offline.php',
    'joomla.asset.json',
    'language/en-GB/tpl_ourspace.ini', 'language/en-GB/tpl_ourspace.sys.ini',
    'language/zh-CN/tpl_ourspace.ini', 'language/zh-CN/tpl_ourspace.sys.ini',
    'media/css/base.css', 'media/css/layout.css', 'media/css/content.css',
    'media/css/responsive.css', 'media/js/navigation.js', 'media/js/behavior.js',
    'tests/test_navigation.js', 'tests/test_module_region_containment.php', 'tests/test_hero_contract.php', 'tests/test_menu_accessibility_contract.php', 'tests/test_asset_loading_contract.php', 'tests/test_behavior_contract.php', 'tests/test_homepage_data_loading_contract.php', 'tests/test_language_switcher_contract.php', 'tests/test_module_chrome.php', 'tests/test_component_shell.php', 'tests/test_homepage_content.php', 'tests/test_homepage_selective_loading.php', 'tests/test_homepage_position_preview.php', 'tests/test_all_module_positions_preview.php', 'tests/test_article_presentation.php', 'tests/test_article_template_integration.php', 'tests/test_article_enhancements_contract.php', 'html/modules.php', 'src/HomepageContent.php', 'src/ArticlePresentation.php', 'src/ArticleNavigation.php', 'src/ArticleLanguageAlternates.php', 'src/ArticleRoutes.php', 'tests/test_article_routes.php', 'tests/test_article_navigation.php', 'tests/test_article_language_alternates.php', 'html/com_content/article/default.php', 'html/layouts/ourspace/homepage-sections.php', 'media/css/homepage-content.css', 'media/css/article-enhancements.css', 'media/js/article-enhancements.js', 'media/js/content-enhancements.js', 'tests/test_content_enhancements.js'
]
for name in required:
    if not (ROOT / name).is_file():
        errors.append(f'Missing required file: {name}')

expected = ['topbar','menu','search','banner','top-a','top-b','below-top'] + \
    [f'home-0{i}' for i in range(1,8)] + \
    ['main-top','main-bottom','sidebar-left','sidebar-right','breadcrumbs',
     'bottom-a','bottom-b','footer','debug']
try:
    manifest = ET.parse(ROOT / 'templateDetails.xml').getroot()
    positions = [p.text for p in manifest.findall('./positions/position')]
    if positions != expected:
        errors.append(f'Module position contract mismatch: {positions}')
    if manifest.findtext('parent') != 'cassiopeia':
        errors.append('Cassiopeia parent missing')
    if manifest.findtext('inheritable') != '1':
        errors.append('Cassiopeia child template must declare inheritable=1 so Joomla recognises the parent template relationship')
    if manifest.findtext('version') != json.loads((ROOT / 'joomla.asset.json').read_text()).get('version'):
        errors.append('Template manifest and asset registry versions must match')
    if len(manifest.findall('./languages/language')) != 4:
        errors.append('Manifest must register four bilingual language files')
    declared = {e.text for e in manifest.findall('./files/filename')}
    declared_folders = {e.text for e in manifest.findall('./files/folder')}
    if 'html' not in declared_folders:
        errors.append('Install manifest must include the custom module chrome directory')
    if 'src' not in declared_folders:
        errors.append('Install manifest must include the homepage data provider source directory')
    for name in ['index.php','component.php','error.php','offline.php',
                 'templateDetails.xml','joomla.asset.json']:
        if name not in declared:
            errors.append(f'Install manifest does not include {name}')
    if 'DEVELOPMENT_STATUS.md' in declared or manifest.find('./files/folder[.="media"]') is not None:
        errors.append('Development notes or duplicate media folder must not be installed as template files')
    # Every source file that Joomla is expected to install must be covered by
    # an explicit filename/folder declaration or the dedicated media/language
    # payload declarations. This catches silent omissions in the ZIP manifest.
    install_files = set(declared)
    for folder_name in declared_folders:
        folder_path = ROOT / folder_name
        if not folder_path.is_dir():
            errors.append(f'Install manifest folder missing: {folder_name}')
            continue
        install_files.update(str(path.relative_to(ROOT)) for path in folder_path.rglob('*') if path.is_file())
    media_declared = set()
    media_node = manifest.find('./media')
    if media_node is not None:
        for folder_node in media_node.findall('./folder'):
            media_folder = ROOT / 'media' / (folder_node.text or '')
            if media_folder.is_dir():
                media_declared.update(str(path.relative_to(ROOT)) for path in media_folder.rglob('*') if path.is_file())
    language_declared = {'language/' + (node.text or '') for node in manifest.findall('./languages/language')}
    install_files.update(media_declared)
    install_files.update(language_declared)
    for required_path in ['component.php','error.php','index.php','offline.php','templateDetails.xml','joomla.asset.json']:
        if required_path not in install_files:
            errors.append(f'Install payload omits required template file: {required_path}')
    for payload_root in ('html','src'):
        for source_file in (ROOT / payload_root).rglob('*'):
            if source_file.is_file() and str(source_file.relative_to(ROOT)) not in install_files:
                errors.append(f'Install payload omits source file: {source_file.relative_to(ROOT)}')
    for media_file in (ROOT / 'media').rglob('*'):
        if media_file.is_file() and str(media_file.relative_to(ROOT)) not in media_declared:
            errors.append(f'Install payload omits media file: {media_file.relative_to(ROOT)}')
    for language_file in (ROOT / 'language').rglob('*'):
        if language_file.is_file() and str(language_file.relative_to(ROOT)) not in language_declared:
            errors.append(f'Install payload omits language file: {language_file.relative_to(ROOT)}')
    media = manifest.find('./media')
    if media is None or media.get('destination') != 'templates/site/ourspace':
        errors.append('Public media destination must be templates/site/ourspace')
    else:
        media_folders = {folder.text for folder in media.findall('./folder')}
        if media_folders != {'css', 'js'}:
            errors.append(f'Unexpected public media folders: {media_folders}')
        for folder in media.findall('./folder'):
            if not (ROOT / 'media' / (folder.text or '')).is_dir():
                errors.append(f'Manifest media folder missing: {folder.text}')
        if media.find('./filename[.="joomla.asset.json"]') is not None:
            errors.append('joomla.asset.json belongs in template root, not the public media payload')
except Exception as exc:
    errors.append(f'XML parse/manifest check: {exc}')

try:
    assets = json.loads((ROOT / 'joomla.asset.json').read_text())
    names = {a.get('name') for a in assets['assets']}
    if len(names) != len(assets['assets']):
        errors.append('Duplicate Web Asset Manager asset names')
    for asset in assets['assets']:
        uri = asset.get('uri', '')
        sub = 'css' if asset.get('type') == 'style' else 'js'
        if not (ROOT / 'media' / sub / uri).is_file():
            errors.append(f'Asset target missing: {uri}')
        for dep in asset.get('dependencies', []):
            if dep.startswith('template.ourspace.') and dep not in names:
                errors.append(f'Unknown internal asset dependency: {dep}')
    # Detect internal dependency cycles before Joomla attempts registry resolution.
    graph = {a.get('name'): [d for d in a.get('dependencies', []) if d in names] for a in assets['assets']}
    visiting, visited = set(), set()
    def visit_asset(name):
        if name in visiting:
            errors.append(f'Web Asset Manager dependency cycle at: {name}')
            return
        if name in visited:
            return
        visiting.add(name)
        for dependency in graph.get(name, []):
            visit_asset(dependency)
        visiting.remove(name)
        visited.add(name)
    for asset_name in graph:
        visit_asset(asset_name)
except Exception as exc:
    errors.append(f'Asset JSON/target check: {exc}')

# Parent-template Web Asset Manager registry must be explicitly loaded before preset use in every render shell.
for shell_name in ('index.php', 'component.php', 'error.php', 'offline.php'):
    shell = (ROOT / shell_name).read_text()
    bootstrap = "$wa->getRegistry()->addTemplateRegistryFile('cassiopeia', 0);"
    preset = "usePreset('template.cassiopeia."
    if bootstrap not in shell or preset not in shell or shell.index(bootstrap) > shell.index(preset):
        errors.append(f'{shell_name} must register the Cassiopeia parent asset manifest before using its preset')

for php in ROOT.rglob('*.php'):
    result = subprocess.run(['php','-l',str(php)],capture_output=True,text=True)
    if result.returncode:
        errors.append(f'PHP lint {php.name}: {result.stdout}{result.stderr}')
for js in (ROOT / 'media/js').glob('*.js'):
    result = subprocess.run(['node','--check',str(js)],capture_output=True,text=True)
    if result.returncode:
        errors.append(f'JS syntax {js.name}: {result.stderr}')
nav_test = subprocess.run(['node', str(ROOT / 'tests/test_navigation.js')],capture_output=True,text=True)
if nav_test.returncode:
    errors.append(f'Navigation behavior test failed: {nav_test.stdout}{nav_test.stderr}')
chrome_test = subprocess.run(['php', str(ROOT / 'tests/test_module_chrome.php')],capture_output=True,text=True)
if chrome_test.returncode:
    errors.append(f'Module chrome test failed: {chrome_test.stdout}{chrome_test.stderr}')
hero_test = subprocess.run(['php', str(ROOT / 'tests/test_hero_contract.php')],capture_output=True,text=True)
if hero_test.returncode:
    errors.append(f'Hero structure contract failed: {hero_test.stdout}{hero_test.stderr}')
menu_accessibility_test = subprocess.run(['php', str(ROOT / 'tests/test_menu_accessibility_contract.php')],capture_output=True,text=True)
if menu_accessibility_test.returncode:
    errors.append(f'Menu accessibility contract failed: {menu_accessibility_test.stdout}{menu_accessibility_test.stderr}')
language_test = subprocess.run(['php', str(ROOT / 'tests/test_language_switcher_contract.php')],capture_output=True,text=True)
if language_test.returncode:
    errors.append(f'Language switcher contract failed: {language_test.stdout}{language_test.stderr}')
language_routing_test = subprocess.run(['php', str(ROOT / 'tests/test_language_switcher_routing_contract.php')],capture_output=True,text=True)
if language_routing_test.returncode:
    errors.append(f'Language switcher routing contract failed: {language_routing_test.stdout}{language_routing_test.stderr}')
component_test = subprocess.run(['php', str(ROOT / 'tests/test_component_shell.php')],capture_output=True,text=True)
if component_test.returncode:
    errors.append(f'Component shell behavior test failed: {component_test.stdout}{component_test.stderr}')
homepage_test = subprocess.run(['php', str(ROOT / 'tests/test_homepage_content.php')],capture_output=True,text=True)
if homepage_test.returncode:
    errors.append(f'Homepage content test failed: {homepage_test.stdout}{homepage_test.stderr}')
homepage_loading_test = subprocess.run(['php', str(ROOT / 'tests/test_homepage_data_loading_contract.php')],capture_output=True,text=True)
if homepage_loading_test.returncode:
    errors.append(f'Homepage data loading contract failed: {homepage_loading_test.stdout}{homepage_loading_test.stderr}')
asset_loading_test = subprocess.run(['php', str(ROOT / 'tests/test_asset_loading_contract.php')],capture_output=True,text=True)
behavior_test = subprocess.run(['php', str(ROOT / 'tests/test_behavior_contract.php')],capture_output=True,text=True)
if behavior_test.returncode: errors.append('Behavior contract test failed: ' + behavior_test.stdout + behavior_test.stderr)
if asset_loading_test.returncode:
    errors.append(f'Asset loading contract failed: {asset_loading_test.stdout}{asset_loading_test.stderr}')
article_test = subprocess.run(['php', str(ROOT / 'tests/test_article_presentation.php')],capture_output=True,text=True)
if article_test.returncode:
    errors.append(f'Article presentation test failed: {article_test.stdout}{article_test.stderr}')
article_contract = subprocess.run(['php', str(ROOT / 'tests/test_article_template_integration.php')],capture_output=True,text=True)
if article_contract.returncode:
    errors.append(f'Article template integration failed: {article_contract.stdout}{article_contract.stderr}')
article_enhancements = subprocess.run(['php', str(ROOT / 'tests/test_article_enhancements_contract.php')],capture_output=True,text=True)
if article_enhancements.returncode:
    errors.append(f'Article enhancements contract failed: {article_enhancements.stdout}{article_enhancements.stderr}')
article_navigation = subprocess.run(['php', str(ROOT / 'tests/test_article_navigation.php')],capture_output=True,text=True)
if article_navigation.returncode:
    errors.append(f'Article navigation test failed: {article_navigation.stdout}{article_navigation.stderr}')
article_language_alternates = subprocess.run(['php', str(ROOT / 'tests/test_article_language_alternates.php')],capture_output=True,text=True)
article_routes = subprocess.run(['php', str(ROOT / 'tests/test_article_routes.php')],capture_output=True,text=True)
if article_routes.returncode != 0:
    print(article_routes.stdout + article_routes.stderr)
    errors.append('article route tests failed')
else:
    print(article_routes.stdout.strip())
if article_language_alternates.returncode:
    errors.append(f'Article language alternate test failed: {article_language_alternates.stdout}{article_language_alternates.stderr}')
content_presentation = subprocess.run(['php', str(ROOT / 'tests/test_content_presentation_contract.php')],capture_output=True,text=True)
if content_presentation.returncode:
    errors.append(f'Content presentation contract failed: {content_presentation.stdout}{content_presentation.stderr}')

# CSS delimiter balance and exact duplicate selector declarations within each file.
for css in (ROOT / 'media/css').glob('*.css'):
    source = css.read_text()
    if source.count('{') != source.count('}'):
        errors.append(f'CSS brace mismatch: {css.name}')
    # Track qualified selectors per enclosing at-rule so responsive overrides
    # in different breakpoints are not incorrectly treated as duplicates.
    def collect_rules(block, scope=''):
        found, pos = [], 0
        while pos < len(block):
            while pos < len(block) and (block[pos].isspace() or block.startswith('/*', pos)):
                if block.startswith('/*', pos):
                    end_comment = block.find('*/', pos + 2)
                    pos = len(block) if end_comment < 0 else end_comment + 2
                else:
                    pos += 1
            open_brace = block.find('{', pos)
            if open_brace < 0:
                break
            prelude = re.sub(r'\s+', ' ', block[pos:open_brace].strip())
            depth, close_brace, quote = 1, open_brace + 1, None
            while close_brace < len(block) and depth:
                ch = block[close_brace]
                if quote:
                    if ch == quote and block[close_brace - 1] != '\\\\':
                        quote = None
                elif ch in ('"', "'"):
                    quote = ch
                elif ch == '{':
                    depth += 1
                elif ch == '}':
                    depth -= 1
                close_brace += 1
            inner = block[open_brace + 1:close_brace - 1]
            if prelude.startswith('@'):
                found.extend(collect_rules(inner, scope + prelude + ' '))
            elif prelude:
                found.append((scope, prelude))
            pos = close_brace
        return found
    selector_scopes = collect_rules(source)
    # Guard against malformed logical-property edits and legacy relational selectors.
    if ':has(' in source:
        errors.append(f'Unsupported relational selector :has() remains in {css.name}')
    if 'margin-inset-' in source or 'padding-inset-' in source:
        errors.append(f'Invalid logical CSS property in {css.name}')
    seen = set()
    for scope, selector in selector_scopes:
        key = (scope, selector)
        if key in seen:
            errors.append(f'Duplicate CSS selector in {css.name} ({scope.strip()}): {selector}')
        seen.add(key)

index = (ROOT / 'index.php').read_text()
homepage_data = (ROOT / 'src/HomepageContent.php').read_text()
homepage_layout = (ROOT / 'html/layouts/ourspace/homepage-sections.php').read_text()
if "require_once __DIR__ . '/src/HomepageContent.php'" not in index:
    errors.append('Homepage data provider is not loaded by index.php')
if 'OurSpaceHomepageContent::fetch' not in index:
    errors.append('Homepage data provider is not called from index.php')
if 'OurSpaceDateTime::nowSql()' not in index or 'OurSpaceDateTime::normaliseClock' not in homepage_data or 'CURRENT_TIMESTAMP' in homepage_data:
    errors.append('Homepage publication windows must use the Joomla UTC application clock')
for alias in ['markets','investing','economy','companies','technology','insights']:
    if "'alias' => '" + alias + "'" not in homepage_data:
        errors.append(f'Homepage section alias missing: {alias}')
if 'Access::getAuthorisedViewLevels' not in index:
    errors.append('Homepage query must receive the current authorised view levels')
if 'os-home-cards' not in homepage_layout or 'loading=\"lazy\"' not in homepage_layout:
    errors.append('Homepage card layout or lazy image loading contract missing')
if 'tabindex=\"-1\" aria-hidden=\"true\"' not in homepage_layout or 'alt=\"\" loading=\"lazy\"' not in homepage_layout:
    errors.append('Decorative linked homepage thumbnails must be removed from the accessibility tree and use empty alt text')
for position in expected:
    if position != 'breadcrumbs' and position not in index:
        errors.append(f'Declared position not referenced in template: {position}')
# All seven homepage positions must have static jdoc names so Joomla's tp=1
# preview renderer can identify empty positions; a PHP-generated name is opaque.
for position_number in range(1, 8):
    position = f'home-0{position_number}'
    if f'name="{position}"' not in index:
        errors.append(f'Homepage position preview requires a static jdoc include for {position}')
if 'name="<?php echo $position; ?>"' in index:
    errors.append('Homepage positions must not use a dynamic jdoc name; Joomla preview cannot discover it reliably')
if "$previewPositions = $app->input->getInt('tp', 0) === 1;" not in index:
    errors.append('Homepage module positions must detect Joomla tp=1 preview mode')
if '$renderHomepage = $isHome || $previewPositions;' not in index or '<?php if ($renderHomepage) :' not in index:
    errors.append('All seven homepage positions must render during tp=1 preview even when active-menu detection does not identify the home item')
if '$showHomePrimary = $hasHomePrimary || $previewPositions;' not in index or '$showHomeSecondary = $hasHomeSecondary || $previewPositions;' not in index:
    errors.append('Empty home-01/home-02 slots must remain renderable in Joomla position preview mode')
preview_test = subprocess.run(['php', str(ROOT / 'tests/test_homepage_position_preview.php')],capture_output=True,text=True)
if preview_test.returncode:
    errors.append('Homepage position preview regression failed: ' + preview_test.stdout + preview_test.stderr)
if 'name="banner" style="ourspace"' not in index:
    errors.append('Hero banner must use the registered Our Space module chrome')
if 'style="html5"' in index:
    errors.append('Template must not rely on an unregistered html5 module chrome')
chrome = (ROOT / 'html/modules.php').read_text()
for token in ['function modChrome_ourspace', 'class=\"moduletable', 'htmlspecialchars', '$module->content']:
    if token not in chrome:
        errors.append(f'Custom module chrome contract missing: {token}')
if not re.search(r"style=\"ourspace\"", index):
    errors.append('Our Space module chrome is not used by module positions')
if 'name="topbar" style="ourspace"' not in index:
    errors.append('Topbar must use Our Space module chrome so its shared module containment styles have a matching wrapper')
if len(re.findall(r'<jdoc:include\s+type="modules"\s+name="menu"', index)) != 1:
    errors.append('Menu module must be rendered exactly once')
module_renders = re.findall(r'<jdoc:include\s+type="modules"\s+name="([^"]+)"', index)
for position in expected:
    if position == 'breadcrumbs':
        if module_renders.count(position) != 1:
            errors.append(f'Breadcrumbs position must have exactly one render point; found {module_renders.count(position)}')
        continue
    if position.startswith('home-'):
        if module_renders.count(position) < 1:
            errors.append(f'Homepage module position {position} has no static jdoc render point')
    elif module_renders.count(position) != 1:
        errors.append(f'Module position {position} must have exactly one render point; found {module_renders.count(position)}')
if 'id="os-navigation-panel"' not in index or 'aria-controls="os-navigation-panel"' not in index:
    errors.append('Menu toggle aria-controls target is missing')
if 'aria-expanded="false"' not in index or 'type="button"' not in index:
    errors.append('Mobile menu toggle must expose its initial state and explicit button type')
if '<nav class="os-header__navigation"' not in index or 'TPL_OURSPACE_PRIMARY_NAVIGATION' not in index:
    errors.append('Primary navigation landmark or localized label is missing')
if '$hasMenu' not in index or '<?php if ($hasMenu) :' not in index:
    errors.append('Menu wrapper and toggle must be conditional on a published menu module')
if "$bodyClasses = ['site', $componentClass];" not in index:
    errors.append('Body class must use the Joomla component option without a duplicated com- prefix')
component_shell = (ROOT / 'component.php').read_text()
for token in ['id=\"os-main\"', 'TPL_OURSPACE_SKIP_TO_CONTENT', '$componentOption', '$componentView']:
    if token not in component_shell:
        errors.append(f'Component-only shell accessibility/context contract missing: {token}')
if 'htmlspecialchars(implode(' not in component_shell:
    errors.append('Component-only shell body classes must be escaped before output')
if '$isComponentArticle' not in component_shell or '$isComponentFinder' not in component_shell:
    errors.append('Component-only shell must conditionally load article and Finder assets')
if 'data-os-search-clear' not in component_shell:
    errors.append('Component-only shell must expose the localized Finder clear label')

responsive = (ROOT / 'media/css/responsive.css').read_text()
base_css = (ROOT / 'media/css/base.css').read_text()
content_css = (ROOT / 'media/css/content.css').read_text()
if '@media print' not in base_css or '@media(forced-colors:active)' not in base_css:
    errors.append('Print and forced-colors accessibility styles are missing')
if '.os-header__navigation .mod-languages' not in (ROOT / 'media/css/layout.css').read_text():
    errors.append('Bilingual language-switcher module styling is missing')
for required_selector in ['.os-main .tags', '.os-main .pagenavigation', '.os-main .form-control', '.os-main .com-finder__result', '.os-main .com-content-category-blog__items', '.os-main .com-finder__advanced', '.os-main form fieldset', '.os-main .com-content-article__image']:
    if required_selector not in content_css:
        errors.append(f'Native Joomla content coverage missing: {required_selector}')
finder_script = (ROOT / 'media/js/content-enhancements.js').read_text()
if 'template.ourspace.finder' not in index or '$isFinderSearch' not in index:
    errors.append('Finder enhancement script must load only on Finder search views')
if 'content-enhancements.js' not in json.loads((ROOT / 'joomla.asset.json').read_text()).get('assets', [{}])[0].get('uri', '') and not any(a.get('name') == 'template.ourspace.finder' and a.get('uri') == 'content-enhancements.js' for a in json.loads((ROOT / 'joomla.asset.json').read_text()).get('assets', [])):
    errors.append('Finder enhancement asset is not registered')
if 'data-os-search-clear' not in index or 'os-finder-clear' not in finder_script or 'dispatchEvent' not in finder_script:
    errors.append('Finder clear control must be localized and dispatch input state changes')
if '@media(max-width:900px)' not in responsive or 'flex-wrap:wrap' not in responsive:
    errors.append('Tablet header must wrap its navigation/search controls')
if '@media(max-width:480px)' not in responsive:
    errors.append('Small-phone breakpoint is missing')
if 'min-width:320px' not in (ROOT / 'media/css/base.css').read_text():
    errors.append('Base layout must define its minimum supported viewport width')
if 'flex-direction:column' not in responsive or '.os-main{order:1}' not in responsive:
    errors.append('Tablet sidebar stacking must prioritize main content before sidebars')
layout = (ROOT / 'media/css/layout.css').read_text()
if '.os-home-section{max-width:none;width:100%' not in layout:
    errors.append('home-03 through home-07 must remain independent full-width sections')

homepage_css = (ROOT / 'media/css/homepage-content.css').read_text()
if '.os-home-feature__secondary .os-home-cards{grid-template-columns:minmax(0,1fr)}' not in homepage_css:
    errors.append('home-02 secondary column must use a single card column to avoid narrow three-column cards')
if '.os-home-feature .os-home-content{padding-inline:0}' not in homepage_css:
    errors.append('home-01/home-02 must not double the horizontal gutter inside the padded feature wrapper')
if '.os-home-feature .moduletable{min-width:0;max-width:100%}' not in layout:
    errors.append('home-01/home-02 module chrome must not impose intrinsic minimum widths or exceed its feature grid column')
if '.os-paired-region .moduletable{min-width:0;max-width:100%}' not in layout:
    errors.append('top-a/top-b and bottom-a/bottom-b module chrome must not impose intrinsic widths or exceed their paired grid columns')
layout_css = (ROOT / 'media/css/layout.css').read_text()
module_region_test = subprocess.run(['php', str(ROOT / 'tests/test_module_region_containment.php')],capture_output=True,text=True)
if module_region_test.returncode:
    errors.append('Shared module-region containment contract failed: ' + module_region_test.stdout + module_region_test.stderr)
if '.os-hero{position:relative;min-height:max(66vh,420px)' not in layout_css or '.os-hero>.moduletable>img,.os-hero .os-hero__image{display:block;width:100%;height:max(66vh,420px)' not in layout_css:
    errors.append('Desktop hero container and explicitly designated hero image must share a 420px/66vh minimum height')
if '.os-hero img{' in layout_css or '.os-hero img{' in responsive:
    errors.append('Hero image sizing must not affect every nested image in banner module content')
if 'min-height:max(58vh,360px)' not in responsive or '.os-hero>.moduletable>img,.os-hero .os-hero__image{height:max(58vh,360px)}' not in responsive:
    errors.append('Mobile hero container and image must share a 360px/58vh minimum height')
if 'min-height:max(52vh,300px)' not in responsive or '.os-hero>.moduletable>img,.os-hero .os-hero__image{height:max(52vh,300px)}' not in responsive:
    errors.append('Small-phone hero container and image must share a 300px/52vh minimum height')

# Language keys: exact parity, no duplicate declarations, and every template Text key exists.
lang_files = {}
for locale in ('en-GB','zh-CN'):
    for suffix in ('ini','sys.ini'):
        path = ROOT / 'language' / locale / f'tpl_ourspace.{suffix}'
        content = path.read_text()
        keys = re.findall(r'^(TPL_OURSPACE_[A-Z0-9_]+)=', content, re.M)
        if len(keys) != len(set(keys)):
            errors.append(f'Duplicate language key in {locale}/{path.name}')
        lang_files[(locale,suffix)] = set(keys)
for suffix in ('ini','sys.ini'):
    en = lang_files.get(('en-GB',suffix), set())
    zh = lang_files.get(('zh-CN',suffix), set())
    if en != zh:
        errors.append(f'Language key mismatch ({suffix}): en-only={en-zh}, zh-only={zh-en}')
frontend_keys = lang_files.get(('en-GB','ini'), set())
system_keys = lang_files.get(('en-GB','sys.ini'), set())
for php in ROOT.rglob('*.php'):
    source = php.read_text()
    for key in re.findall(r"Text::_\(['\"](TPL_OURSPACE_[A-Z0-9_]+)['\"]\)", source):
        if key not in frontend_keys:
            errors.append(f'PHP language key missing from frontend language files: {key} ({php.name})')
for key in re.findall(r'(TPL_OURSPACE_[A-Z0-9_]+)', (ROOT/'templateDetails.xml').read_text()):
    if key not in system_keys:
        errors.append(f'Manifest language key missing from system language files: {key}')

for path in list(ROOT.glob('*.php')) + list((ROOT/'language').rglob('*.ini')):
    text = path.read_text(errors='ignore').lower()
    if '醉晚资本' in text or 'zw capital' in text:
        errors.append(f'Forbidden legacy brand text in {path.relative_to(ROOT)}')

datetime_test = subprocess.run(['php', str(ROOT / 'tests/test_datetime.php')], cwd=ROOT, capture_output=True, text=True)
if datetime_test.returncode:
    errors.append('Joomla date boundary test failed: ' + datetime_test.stderr.strip())

behavior_runtime_test = subprocess.run(['node', str(ROOT / 'tests/test_behavior.js')], cwd=ROOT, capture_output=True, text=True)
if behavior_runtime_test.returncode:
    errors.append('Header behavior runtime test failed: ' + behavior_runtime_test.stdout + behavior_runtime_test.stderr)

content_script_test = subprocess.run(['node', str(ROOT / 'tests/test_content_enhancements.js')], cwd=ROOT, capture_output=True, text=True)
if content_script_test.returncode:
    errors.append('Content enhancement behavior test failed: ' + content_script_test.stderr.strip())
article_override_source = (ROOT / 'html/com_content/article/default.php').read_text()
article_helpers_source = (ROOT / 'src/ArticlePresentation.php').read_text()
if 'OurSpaceArticleLanguageAlternates::buildFromRoutes' not in article_override_source:
    errors.append('Article hreflang route validation is not integrated')
if 'OurSpaceArticlePresentation::safeDateTime' not in article_override_source or 'public static function safeDateTime' not in article_helpers_source:
    errors.append('Strict article datetime validation is not integrated')
if 'public static function safeCanonicalUrl' not in article_helpers_source:
    errors.append('Same-origin canonical URL validation helper is missing')
if 'OurSpaceDateTime::nowSql()' not in article_override_source:
    errors.append('Article navigation publication windows must use the shared Joomla UTC application clock')
datetime_source = (ROOT / 'src/DateTime.php').read_text()
if "Factory::getDate('now', 'UTC')->toSql()" not in datetime_source or "Factory::getDate($value, 'UTC')" not in datetime_source:
    errors.append('Shared date boundary must use Joomla Factory::getDate for clock generation and parsing')
if 'DateTimeImmutable' in ''.join(path.read_text(errors='ignore') for path in (ROOT / 'src').glob('*.php')) or 'gmdate(' in ''.join(path.read_text(errors='ignore') for path in (ROOT / 'src').glob('*.php')):
    errors.append('Template source must not implement a parallel PHP-native date/time conversion path')

if errors:
    print('FAIL')
    print('\n'.join('- ' + error for error in errors))
    sys.exit(1)
print('PASS: files, install manifest payload coverage, media/language payload, XML/version parity, Cassiopeia parent, 23 positions, custom module chrome, asset targets/dependency graph, recursive PHP/JS syntax, navigation, module-chrome, component-shell, homepage-data/loading, article-presentation, article-override/gallery/tag/navigation and hreflang-alternate behavior, CSS balance/duplicates, responsive/accessibility/content coverage, native Joomla submenu ARIA visibility contract, Hero module/image structure contract, menu render, native language-switcher contract, Finder clear-query behavior, language parity/references, legacy-brand check.')

