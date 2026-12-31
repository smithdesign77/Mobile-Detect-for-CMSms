<?php
/**
 * Module: MobileDetect
 * Purpose: Device detection for Smarty templates via Mobile-Detect 4.11 library.
 *          Provides $device Smarty object and {mobileswitcher} tag.
 *          Detection can be auto-loaded on every frontend request or invoked explicitly
 *          via the {mobiledetect} Smarty tag.
 *
 * Replaces: assets/plugins/function.mobiledetect.php (embedded Mobile_Detect 2.8.x)
 * Library:  Mobile-Detect 4.11.0 — lib/Mobile-Detect/ (needs PHP 8.2+)
 */
class MobileDetect extends CMSModule
{
    const MODULE_VERSION = '1.1.0';

    /**
     * OS rule keys from Detection\MobileDetect::getOperatingSystems().
     * Used to separate OS rules from browser/brand rules when filtering getRules().
     */
    const OS_RULE_KEYS = [
        'AndroidOS', 'BlackBerryOS', 'PalmOS', 'SymbianOS',
        'WindowsMobileOS', 'WindowsPhoneOS', 'iOS', 'iPadOS',
        'SailfishOS', 'MeeGoOS', 'MaemoOS', 'JavaOS',
        'webOS', 'badaOS', 'BREWOS', 'HarmonyOS',
    ];

    /** Prevents double-detection when autoload is ON and {mobiledetect} is also in the template. */
    private bool $detected = false;

    public function GetName()             { return 'MobileDetect'; }
    public function GetFriendlyName()     { return $this->Lang('friendlyname'); }
    public function GetVersion()          { return self::MODULE_VERSION; }
    public function MinimumCMSVersion()   { return '2.2'; }
    public function GetAuthor()           { return 'Michael Smith'; }
    public function HasAdmin()            { return true; }
    public function InstallPostMessage()  { return $this->Lang('postinstall'); }
    public function UninstallPreMessage() { return $this->Lang('really_uninstall'); }
    public function UninstallPostMessage(){ return $this->Lang('postuninstall'); }

    public function VisibleToAdminUser()
    {
        return $this->CheckPermission('Modify Site Preferences');
    }

    public function GetAdminDescription() { return $this->Lang('module_description'); }

    public function GetHelp()
    {
        $intro    = $this->Lang('help_intro');
        $secTags  = $this->Lang('help_section_tags');
        $thTag    = $this->Lang('help_th_tag');
        $thPurp   = $this->Lang('help_th_purpose');
        $mdDesc   = $this->Lang('help_mobiledetect_desc');
        $msDesc   = $this->Lang('help_mobileswitcher_desc');
        $secSw    = $this->Lang('help_section_switcher');
        $thParam  = $this->Lang('help_th_parameter');
        $thDef    = $this->Lang('help_th_default');
        $thDescr  = $this->Lang('help_th_description');
        $dv       = $this->Lang('desktop_version');
        $mv       = $this->Lang('mobile_version');
        $secDev   = $this->Lang('help_section_device');
        $thProp   = $this->Lang('help_th_property');
        $thType   = $this->Lang('help_th_type');
        $thAlways = $this->Lang('help_th_always');
        $yes      = $this->Lang('help_val_yes');
        $opt      = $this->Lang('help_val_optional');
        $dtNote   = $this->Lang('help_devicetype_note');
        $osNote   = $this->Lang('help_os_note');
        $flagNote = $this->Lang('help_flags_note');
        $secSess  = $this->Lang('help_section_session');
        $sessDesc = $this->Lang('help_session_desc');
        return <<<HTML
<div class="pageoverflow">

  <p>$intro</p>

  <hr>
  <h4>$secTags</h4>
  <table class="pagetable">
    <thead><tr><th>$thTag</th><th>$thPurp</th></tr></thead>
    <tbody>
      <tr>
        <td><code>{mobiledetect}</code></td>
        <td>$mdDesc</td>
      </tr>
      <tr>
        <td><code>{mobileswitcher}</code></td>
        <td>$msDesc</td>
      </tr>
    </tbody>
  </table>

  <h4>$secSw</h4>
  <table class="pagetable">
    <thead><tr><th>$thParam</th><th>$thDef</th><th>$thDescr</th></tr></thead>
    <tbody>
      <tr><td>desktoptext</td><td>$dv</td><td>Link text shown on a mobile device</td></tr>
      <tr><td>mobiletext</td><td>$mv</td><td>Link text when desktop mode is active</td></tr>
      <tr><td>hrefonly</td><td>0</td><td>Return URL only, no &lt;a&gt; tag</td></tr>
      <tr><td>class</td><td></td><td>CSS class for the &lt;a&gt; tag</td></tr>
      <tr><td>title</td><td></td><td>title attribute</td></tr>
      <tr><td>tabindex</td><td></td><td>tabindex attribute</td></tr>
      <tr><td>accesskey</td><td></td><td>accesskey attribute</td></tr>
      <tr><td>assign</td><td></td><td>Assign output to a named Smarty variable</td></tr>
    </tbody>
  </table>

  <h4>$secDev</h4>
  <table class="pagetable">
    <thead><tr><th>$thProp</th><th>$thType</th><th>$thDescr</th><th>$thAlways</th></tr></thead>
    <tbody>
      <tr><td><code>\$device->type</code></td><td>string</td><td><em>computer</em>, <em>phone</em>, <em>tablet</em></td><td>$yes</td></tr>
      <tr><td><code>\$device->isMobile</code></td><td>bool</td><td>true for phones and tablets</td><td>$yes</td></tr>
      <tr><td><code>\$device->isTablet</code></td><td>bool</td><td>true for tablets only</td><td>$yes</td></tr>
      <tr><td><code>\$device->isPhone</code></td><td>bool</td><td>true for phones only</td><td>$yes</td></tr>
      <tr><td><code>\$device->ua</code></td><td>string</td><td>Raw User-Agent string</td><td>$opt</td></tr>
      <tr><td><code>\$device->browser</code></td><td>string</td><td>Browser name (e.g. Chrome)</td><td>$opt</td></tr>
      <tr><td><code>\$device->os</code></td><td>string</td><td>OS string (e.g. Android)</td><td>$opt</td></tr>
      <tr><td><code>\$device->isAndroidOS</code> etc.</td><td>bool</td><td>OS / platform rule flags</td><td>$opt</td></tr>
      <tr><td><code>\$device->isChrome</code> etc.</td><td>bool</td><td>Browser &amp; brand rule flags</td><td>$opt</td></tr>
      <tr><td><code>\$device->version</code></td><td>array</td><td>Detected software versions</td><td>$opt</td></tr>
    </tbody>
  </table>

  <p>$dtNote</p>
  <p>$osNote</p>
  <p>$flagNote</p>

  <h4>$secSess</h4>
  <p>$sessDesc</p>

  <hr>
  <p><small>Uses the <strong>Mobile-Detect</strong> library 4.11.0 by <strong>Serban Ghita</strong> (MIT). Browser/OS names and <code>{mobileswitcher}</code> are based on the earlier <code>{mobiledetect}</code> plugin by <strong>Goran Ilic</strong>.</small></p>

</div>
HTML;
    }

    public function HasCapability($capability, $params = [])
    {
        if ($capability === CmsCoreCapabilities::PLUGIN_MODULE) {
            return true;
        }
        return false;
    }

    /**
     * Called on every frontend page request (because HasCapability PLUGIN_MODULE = true).
     * Registers {mobiledetect} and {mobileswitcher} Smarty tags.
     * When the autoload preference is enabled, also runs detection immediately.
     */
    public function InitializeFrontend()
    {
        $smarty  = \CmsApp::get_instance()->GetSmarty();
        $modpath = $this->GetModulePath();

        // Register {mobiledetect} tag
        require_once $modpath . '/plugins/function.mobiledetect.php';
        $smarty->registerPlugin('function', 'mobiledetect', 'smarty_function_mobiledetect');

        // Register {mobileswitcher} tag
        require_once $modpath . '/plugins/function.mobileswitcher.php';
        $smarty->registerPlugin('function', 'mobileswitcher', 'smarty_function_mobileswitcher');

        // {mobileswitcher} links carry ?layout=desktop|mobile; remember the choice.
        // A cookie, not the session: CMSms starts the session only after modules are loaded.
        $layout = $_GET['layout'] ?? null;
        if (($layout === 'desktop' || $layout === 'mobile') && !headers_sent()) {
            setcookie('cmsms_layout', $layout, [
                'path'     => '/',
                'secure'   => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
                'httponly' => true,
                'samesite' => 'Lax',
            ]);
            $_COOKIE['cmsms_layout'] = $layout;
        }

        // Auto-load: run detection before template processing if preference is set
        if ((bool) $this->GetPreference('autoload', 1)) {
            $this->runDetection($smarty);
        }
    }

    /**
     * Run device detection and assign $device (and helper vars $devicetype, $os) to
     * Smarty globally.
     *
     * Called from two paths:
     *   1. InitializeFrontend()     — when autoload preference is ON
     *   2. {mobiledetect} Smarty tag — when autoload is OFF (explicit invocation)
     *
     * @param object $smarty  The active Smarty instance.
     */
    public function runDetection($smarty): void
    {
        if ($this->detected) {
            return;
        }
        $this->detected = true;

        $modpath = $this->GetModulePath();
        require_once $modpath . '/lib/Mobile-Detect/src/MobileDetectStandalone.php';
        require_once $modpath . '/lib/class.PlatformDetect.php';

        $detect = new \Detection\MobileDetect();
        $device = new stdClass();

        // Determine mobile status, respecting the "force desktop" choice
        $isMobile = $detect->isMobile();
        if (($_COOKIE['cmsms_layout'] ?? '') === 'desktop') {
            $isMobile = false;
        }

        // --- Core (always assigned) ---
        $device->isMobile = $isMobile;
        $device->isTablet = $isMobile && $detect->isTablet();
        $device->isPhone  = $isMobile && !$device->isTablet;
        $device->type     = $isMobile ? ($device->isTablet ? 'tablet' : 'phone') : 'computer';

        // --- UA string ---
        if ((bool) $this->GetPreference('assign_ua', 1)) {
            $device->ua = $detect->getUserAgent() ?? '';
        }

        // --- Platform: browser + OS string (via PlatformDetect) ---
        $device->browser = '';
        $device->os      = '';
        if ((bool) $this->GetPreference('assign_platform', 1)) {
            $platform        = new PlatformDetect();
            $device->browser = $platform->getBrowser() ?? '';
            $device->os      = $platform->getOperatingSystem() ?? '';
        }

        // --- OS / platform rules: isAndroidOS, isiOS, isWindowsPhoneOS, etc. ---
        if ((bool) $this->GetPreference('assign_os_rules', 1)) {
            $osKeys = self::OS_RULE_KEYS;
            foreach ($detect->getRules() as $name => $regex) {
                if (in_array($name, $osKeys, true)) {
                    $device->{'is' . $name} = $isMobile ? $detect->{'is' . $name}() : false;
                }
            }
        }

        // --- Browser & device brand rules: isChrome, isSamsung, isLG, etc. ---
        if ((bool) $this->GetPreference('assign_brand_rules', 0)) {
            $osKeys = self::OS_RULE_KEYS;
            foreach ($detect->getRules() as $name => $regex) {
                if (!in_array($name, $osKeys, true)) {
                    $device->{'is' . $name} = $isMobile ? $detect->{'is' . $name}() : false;
                }
            }
        }

        // --- Version array ---
        if ((bool) $this->GetPreference('assign_version', 0)) {
            $device->version = [];
            foreach ($detect->getProperties() as $propName => $match) {
                $v = $detect->version($propName);
                if ($v !== false) {
                    $device->version[] = $propName . ' ' . $v;
                }
            }
        }

        // Assign to Smarty globally
        $smarty->assignGlobal('device',     $device);
        $smarty->assignGlobal('devicetype', $device->type);
        $smarty->assignGlobal('os',         $device->os);
    }
}
