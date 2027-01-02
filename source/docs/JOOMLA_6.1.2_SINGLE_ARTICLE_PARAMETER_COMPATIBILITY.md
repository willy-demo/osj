# Joomla 6.1.2 Single Article parameter compatibility audit

Date: 2027-01-03
Site: A — Our Space / Cassiopeia
Target runtime recorded for A: Joomla 6.1.2
Scope: template-level article presentation and native com_content parameter resolution.

## Finding

Joomla 6.1.2 has a documented upstream regression in the Single Article menu-item parameter merge introduced by the use_article resolution change. When an article is opened through a Single Article menu item, article-level Options values such as an alternative article layout can be omitted from the resolved item parameters because the Single Article menu type does not expose the corresponding use_article sentinel.

The Joomla issue discussion identifies the affected model path as ArticleModel::getItem() and records that a subsequent Joomla fix was prepared. This is a CMS model/parameter-resolution concern, not a defect that should be patched by duplicating or hard-coding article settings in the Our Space template override.

## Template implications

- Keep the article override dependent on the resolved Joomla article item and its params; do not invent a second parameter-precedence system in the template.
- Do not force a layout name in html/com_content/article/default.php to compensate for a core model regression.
- Preserve the article layout's existing use of Joomla-provided params for author/date/category and content display.
- Before claiming compatibility, establish the exact Joomla patch level installed on A. “6.1.2” and a later maintenance release must not be treated as interchangeable.
- If A remains on the affected 6.1.2 build, test at least: article-level alternative layout vs global default; article-level show/hide flags; Single Article menu item; Category Blog route. Record resolved output and do not alter the template solely to mask a core issue.

## Evidence and verification boundary

- Upstream Joomla issue #48157 describes the Single Article use_article parameter gap and reports a later core fix.
- Upstream Joomla issue #48257 separately describes the article alternative-layout symptom and its relationship to the same parameter merge.
- These issue records are diagnostic references, not proof of the exact patch state of the user's installed site.
- No production database, Joomla runtime, or browser was accessed in this audit.
- No production source file was changed based on this finding.

## Next action

At the next A-site validation checkpoint, confirm the exact Joomla 6.1.2 maintenance build from the administrator System Information page or package metadata. Then run the route/parameter matrix above against that exact build before changing any template code.