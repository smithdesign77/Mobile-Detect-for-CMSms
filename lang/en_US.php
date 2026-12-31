<?php
# MobileDetect module — English language strings

# Module metadata
$lang['friendlyname']           = 'Mobile Detect';
$lang['module_description']     = 'Device detection for Smarty templates. Assigns $device, $devicetype and $os globally. Configure auto-load and data scope via the settings page.';
$lang['postinstall']            = 'MobileDetect installed successfully.';
$lang['really_uninstall']       = 'Remove MobileDetect? The $device Smarty object will no longer be available in templates.';
$lang['postuninstall']          = 'MobileDetect removed.';

# Admin settings page
$lang['settings_saved']         = 'Settings saved.';
$lang['settings_heading']       = 'Mobile Detect — Settings';

$lang['legend_loading']         = 'Loading';
$lang['autoload_label']         = 'Auto-load on every page';
$lang['autoload_desc_on']       = 'When enabled, device detection runs automatically before template processing — no';
$lang['autoload_desc_between']  = 'tag is needed in the template. When disabled, place';
$lang['autoload_desc_off']      = 'explicitly in the template to trigger detection.';

$lang['legend_core']            = 'Core — always assigned';
$lang['core_intro']             = 'The following are always assigned to the Smarty $device object regardless of the options below:';

$lang['legend_optional']        = 'Optional data';
$lang['ua_label']               = 'User-Agent string — <code>$device->ua</code>';
$lang['platform_label']         = 'Platform (browser & OS string) — <code>$device->browser</code>, <code>$device->os</code>';
$lang['platform_desc']          = 'Detected via regex UA matching. Also assigns the global <code>$os</code> Smarty var.';
$lang['os_rules_label']         = 'OS / platform rules — <code>$device->isAndroidOS</code>, <code>$device->isiOS</code>, <code>$device->isWindowsPhoneOS</code>, …';
$lang['os_rules_desc']          = 'Boolean flags for each mobile operating system detected by the library.';
$lang['brand_rules_label']      = 'Browser & device brand rules — <code>$device->isChrome</code>, <code>$device->isSamsung</code>, <code>$device->isLG</code>, …';
$lang['brand_rules_desc']       = 'Runs all remaining library detection rules. Includes mobile browser names (Chrome, Firefox, Safari…) and device manufacturer names. Off by default — adds overhead.';
$lang['version_label']          = 'Version array — <code>$device->version</code>';
$lang['version_desc']           = 'Array of detected software versions (e.g. Android 13). Off by default.';
$lang['btn_save']               = 'Save Settings';

# {mobileswitcher} tag defaults
$lang['desktop_version']        = 'Desktop version';
$lang['mobile_version']         = 'Mobile version';

# Help page — intro
$lang['help_intro']             = 'Device detection module based on Mobile-Detect 4.11. Provides a <code>$device</code> Smarty object on every frontend page.';

# Help page — Smarty tags section
$lang['help_section_tags']      = 'Smarty tags';
$lang['help_th_tag']            = 'Tag';
$lang['help_th_purpose']        = 'Purpose';
$lang['help_mobiledetect_desc'] = 'Triggers detection and assigns all configured Smarty variables globally. Only needed when <em>Auto-load</em> is <strong>disabled</strong> in settings. When auto-load is on, leaving this tag in a template is a safe no-op.';
$lang['help_mobileswitcher_desc'] = 'Renders a link letting mobile visitors toggle between mobile and desktop layout. Stores the choice in the cookie <code>cmsms_layout</code> until the browser is closed.' . ' Outputs nothing when the visitor is not on a mobile device.';

# Help page — {mobileswitcher} parameters section
$lang['help_section_switcher']  = '{mobileswitcher} parameters';
$lang['help_th_parameter']      = 'Parameter';
$lang['help_th_default']        = 'Default';
$lang['help_th_description']    = 'Description';

# Help page — $device object section
$lang['help_section_device']    = 'The $device Smarty object';
$lang['help_th_property']       = 'Property';
$lang['help_th_type']           = 'Type';
$lang['help_th_always']         = 'Always set';
$lang['help_val_yes']           = 'Yes';
$lang['help_val_optional']      = 'Optional';
$lang['help_devicetype_note']   = 'The global Smarty variable <code>$devicetype</code> mirrors <code>$device->type</code> and is always assigned.';
$lang['help_os_note']           = 'The global <code>$os</code> variable mirrors <code>$device->os</code> (requires the <em>Platform</em> option enabled in settings).';

# Help page — session override section
$lang['help_section_session']   = 'Desktop mode';
$lang['help_session_desc']      = 'After a visitor follows the {mobileswitcher} link (<code>?layout=desktop</code>), <code>$device->isMobile</code> is <code>false</code> and all device-type properties reflect desktop mode regardless of the User-Agent. <code>?layout=mobile</code> switches back. The choice is kept in the cookie <code>cmsms_layout</code> (do not full-page-cache across both views).';
$lang['help_flags_note'] = 'The OS and brand flags are only <em>true</em> on phones and tablets (and not while desktop mode is active). <code>$device->ua</code> is sent by the visitor: always escape it before output (<code>{$device->ua|escape}</code>). Requires PHP 8.2 or newer.';
