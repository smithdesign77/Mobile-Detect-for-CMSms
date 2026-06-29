<?php
/**
 * Smarty {mobileswitcher} function plugin
 *
 * Type:    function
 * Name:    mobileswitcher
 * Purpose: Renders a link (or returns a URL) that lets mobile visitors toggle between
 *          the mobile and desktop layout by appending ?layout=desktop|mobile to the
 *          current page URL and storing the choice in $_SESSION['cmsms_layout'].
 *
 * Parameters:
 *   hrefonly    (int,    optional) — return only the URL string, not an <a> tag
 *   class       (string, optional) — CSS class attribute for the <a> tag
 *   title       (string, optional) — title attribute for the <a> tag
 *   tabindex    (int,    optional) — tabindex attribute
 *   accesskey   (string, optional) — accesskey attribute
 *   desktoptext (string, optional) — link text shown on mobile devices (default: "Desktop version")
 *   mobiletext  (string, optional) — link text shown when desktop mode is active (default: "Mobile version")
 *   assign      (string, optional) — assign output to a named Smarty variable instead of returning it
 */
function smarty_function_mobileswitcher($params, &$smarty)
{
    $modpath = dirname(__DIR__);
    require_once $modpath . '/lib/Mobile-Detect-4.8.x/src/MobileDetectStandalone.php';

    $detect       = new \Detection\MobileDetect();
    $query_string = 'desktop';
    $return       = null;

    $hrefonly    = !empty($params['hrefonly']);
    $class       = isset($params['class'])     ? ' class="'     . htmlspecialchars($params['class'],     ENT_QUOTES) . '"' : '';
    $title       = isset($params['title'])     ? ' title="'     . htmlspecialchars($params['title'],     ENT_QUOTES) . '"' : '';
    $tabindex    = isset($params['tabindex'])  ? ' tabindex="'  . (int) $params['tabindex']              . '"' : '';
    $accesskey   = isset($params['accesskey']) ? ' accesskey="' . htmlspecialchars($params['accesskey'], ENT_QUOTES) . '"' : '';
    $module      = cms_utils::get_module('MobileDetect');
    $desktoptext = $params['desktoptext'] ?? ($module ? $module->Lang('desktop_version') : 'Desktop version');
    $mobiletext  = $params['mobiletext']  ?? ($module ? $module->Lang('mobile_version')  : 'Mobile version');

    $linktext = $desktoptext;
    if (isset($_SESSION['cmsms_layout']) && $_SESSION['cmsms_layout'] === 'desktop') {
        $query_string = 'mobile';
        $linktext     = $mobiletext;
    }

    if ($detect->isMobile()) {
        $url = mobiledetect_switcher_url(['layout' => $query_string], $smarty);
        $return = $hrefonly
            ? $url
            : '<a href="' . $url . '"' . $class . $title . $tabindex . $accesskey . '>' . $linktext . '</a>';
    }

    if (isset($params['assign'])) {
        $smarty->assignGlobal($params['assign'], $return);
        return;
    }

    $smarty->assignGlobal('linktext', $linktext);
    return $return;
}

/**
 * Build the current page URL with additional query parameters appended.
 * Used internally by smarty_function_mobileswitcher().
 */
if (!function_exists('mobiledetect_switcher_url')) {
    function mobiledetect_switcher_url(array $params, &$smarty): string
    {
        $config      = cmsms()->GetConfig();
        $ignore_keys = [$config['query_var']];
        $content_obj = cmsms()->get_variable('content_obj');
        $page_url    = is_object($content_obj) ? $content_obj->GetURL() : '';

        foreach ($params as $key => $value) {
            if (in_array($key, $ignore_keys, true) || $value === '' || $value === null) {
                continue;
            }
            $sep       = (strlen($_SERVER['QUERY_STRING'] ?? '') > 0) ? '&amp;' : '?';
            $page_url .= $sep . cms_htmlentities($key) . '=' . rawurlencode($value);
        }

        return $page_url;
    }
}
