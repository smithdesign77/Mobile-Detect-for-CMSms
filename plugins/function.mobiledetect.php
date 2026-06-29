<?php
/**
 * Smarty {mobiledetect} function plugin
 *
 * Type:    function
 * Name:    mobiledetect
 * Purpose: Triggers device detection and assigns the $device Smarty object globally.
 *          Used when the MobileDetect module's autoload preference is OFF.
 *          When autoload is ON this tag is a no-op (detection already ran).
 */
function smarty_function_mobiledetect($params, &$smarty)
{
    $module = cms_utils::get_module('MobileDetect');
    if ($module) {
        $module->runDetection($smarty);
    }
}
