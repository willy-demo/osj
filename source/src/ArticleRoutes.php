<?php
/**
 * @package OurSpace
 * Joomla com_content route argument normalisation and safe fallback.
 */
defined('_JEXEC') or die;

final class OurSpaceArticleRoutes
{
    /**
     * Build a com_content article route using Joomla's native RouteHelper.
     * The callback receives Joomla's canonical id:alias, category id and
     * content language. The fallback retains category/language context instead
     * of dropping them from a bare id-only URL.
     */
    public static function articleRoute($row, callable $nativeRouteBuilder): string
    {
        $data = is_array($row) ? $row : (is_object($row) ? get_object_vars($row) : []);
        $id = (int) ($data['id'] ?? 0);
        $catid = (int) ($data['catid'] ?? 0);
        $alias = trim((string) ($data['alias'] ?? ''));
        $language = trim((string) ($data['language'] ?? '*'));

        if ($id < 1) {
            return '';
        }

        if ($language === '' || !preg_match('/^(?:[a-z]{2,3}(?:-[a-z0-9]{2,8})*|\*)$/i', $language)) {
            $language = '*';
        }

        $idAlias = $id . ($alias !== '' ? ':' . $alias : '');
        try {
            $route = (string) $nativeRouteBuilder($idAlias, $catid, $language);
            if ($route !== '') {
                return $route;
            }
        } catch (\Throwable $exception) {
            // Fall through to a complete non-SEF com_content route.
        }

        $query = 'index.php?option=com_content&view=article&id=' . $id;
        if ($catid > 0) {
            $query .= '&catid=' . $catid;
        }
        if ($language !== '*') {
            $query .= '&lang=' . rawurlencode($language);
        }

        return $query;
    }
}
