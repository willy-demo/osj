# Cassiopeia parent Web Asset registry integration

## Failure observed
The live site returned HTTP 500 with Joomla\'s `UnknownAssetException`:

```text
There is no "template.cassiopeia.ltr" asset of a "preset" type in the registry.
```

The stack trace entered `WebAssetRegistry::get()` while `WebAssetManager::usePreset()` attempted to resolve the preset.

## Root cause
Our Space is a child template with its own `joomla.asset.json`. The child template called the parent Cassiopeia preset but had not explicitly registered the parent template's asset manifest in the active registry. Joomla 6.1.2 provides `WebAssetRegistry::addTemplateRegistryFile(string $template, int $client)` for this purpose. The Cassiopeia 6.1.2 manifest defines `template.cassiopeia.ltr` and `template.cassiopeia.rtl` presets.

## Correct integration
All four render entry points (`index.php`, `component.php`, `error.php` and `offline.php`) now execute the following before calling `usePreset()`:

```php
$wa = $this->getWebAssetManager();
$wa->getRegistry()->addTemplateRegistryFile('cassiopeia', 0);
$wa->usePreset('template.cassiopeia.' . ($this->direction === 'rtl' ? 'rtl' : 'ltr'));
```

The parent manifest remains authoritative for Cassiopeia assets and dependencies. Our Space's `joomla.asset.json` continues to define only Our Space assets; no copied or duplicated parent preset definitions are introduced.

## Regression coverage
- Full page shell registers the parent manifest before preset resolution.
- Component-only shell registers the parent manifest before preset resolution.
- Error shell registers the parent manifest before preset resolution.
- Offline shell registers the parent manifest before preset resolution.
- The aggregate validator checks the same call-order contract.

## Verification boundary
Source regression checks and CI packaging must pass. The production fix is only confirmed after the new ZIP is installed on the target Joomla 6.1.2 site and both normal and component-only page requests render without HTTP 500.
