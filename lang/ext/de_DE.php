<?php
# MobileDetect module — German language strings (de_DE)
# Place in lang/ext/ so user overrides survive module upgrades.

# Module metadata
$lang['friendlyname']           = 'Mobile Detect';
$lang['module_description']     = 'Geräteerkennung für Smarty-Templates. Weist $device, $devicetype und $os global zu. Autoload und Datenumfang in den Einstellungen konfigurieren.';
$lang['postinstall']            = 'MobileDetect wurde erfolgreich installiert.';
$lang['really_uninstall']       = 'MobileDetect deinstallieren? Das Smarty-Objekt $device steht in Templates danach nicht mehr zur Verfügung.';
$lang['postuninstall']          = 'MobileDetect wurde entfernt.';

# Admin settings page
$lang['settings_saved']         = 'Einstellungen gespeichert.';
$lang['settings_heading']       = 'Mobile Detect — Einstellungen';

$lang['legend_loading']         = 'Laden';
$lang['autoload_label']         = 'Auf jeder Seite automatisch laden';
$lang['autoload_desc_on']       = 'Wenn aktiviert, läuft die Geräteerkennung automatisch vor der Template-Verarbeitung — kein';
$lang['autoload_desc_between']  = 'Tag im Template erforderlich. Wenn deaktiviert, muss';
$lang['autoload_desc_off']      = 'explizit im Template aufgerufen werden.';

$lang['legend_core']            = 'Kern — immer zugewiesen';
$lang['core_intro']             = 'Die folgenden Werte werden unabhängig von den Optionen unten immer dem Smarty-Objekt $device zugewiesen:';

$lang['legend_optional']        = 'Optionale Daten';
$lang['ua_label']               = 'User-Agent-String — <code>$device->ua</code>';
$lang['platform_label']         = 'Plattform (Browser & Betriebssystem-String) — <code>$device->browser</code>, <code>$device->os</code>';
$lang['platform_desc']          = 'Erkennung per Regex-UA-Abgleich. Weist auch die globale Smarty-Variable <code>$os</code> zu.';
$lang['os_rules_label']         = 'Betriebssystem-Regeln — <code>$device->isAndroidOS</code>, <code>$device->isIOS</code>, <code>$device->isWindowsPhoneOS</code>, …';
$lang['os_rules_desc']          = 'Boolesche Flags für jedes von der Bibliothek erkannte mobile Betriebssystem.';
$lang['brand_rules_label']      = 'Browser- & Gerätehersteller-Regeln — <code>$device->isChrome</code>, <code>$device->isSamsung</code>, <code>$device->isLG</code>, …';
$lang['brand_rules_desc']       = 'Führt alle übrigen Erkennungsregeln der Bibliothek aus. Enthält mobile Browser (Chrome, Firefox, Safari…) und Gerätehersteller. Standardmäßig deaktiviert — erhöht den Aufwand.';
$lang['version_label']          = 'Versions-Array — <code>$device->version</code>';
$lang['version_desc']           = 'Array mit erkannten Software-Versionen (z.B. Android 13). Standardmäßig deaktiviert.';
$lang['btn_save']               = 'Einstellungen speichern';

# {mobileswitcher} tag defaults
$lang['desktop_version']        = 'Desktop-Version';
$lang['mobile_version']         = 'Mobile Version';

# Help page — intro
$lang['help_intro']             = 'Geräteerkennung auf Basis von Mobile-Detect 4.8.x. Stellt auf jeder Frontend-Seite ein <code>$device</code>-Smarty-Objekt bereit.';

# Help page — Smarty tags section
$lang['help_section_tags']      = 'Smarty-Tags';
$lang['help_th_tag']            = 'Tag';
$lang['help_th_purpose']        = 'Zweck';
$lang['help_mobiledetect_desc'] = 'Startet die Geräteerkennung und weist alle konfigurierten Smarty-Variablen global zu. Nur nötig, wenn <em>Automatisches Laden</em> in den Einstellungen <strong>deaktiviert</strong> ist. Bei aktiviertem Autoload ist das Tag im Template ein sicheres No-Op.';
$lang['help_mobileswitcher_desc'] = 'Gibt einen Link aus, über den mobile Besucher zwischen mobiler und Desktop-Ansicht wechseln können. Speichert die Auswahl in <code>$_SESSION[\'cmsms_layout\']</code>. Gibt nichts aus, wenn der Besucher kein Mobilgerät nutzt.';

# Help page — {mobileswitcher} parameters section
$lang['help_section_switcher']  = '{mobileswitcher}-Parameter';
$lang['help_th_parameter']      = 'Parameter';
$lang['help_th_default']        = 'Standard';
$lang['help_th_description']    = 'Beschreibung';

# Help page — $device object section
$lang['help_section_device']    = 'Das $device-Smarty-Objekt';
$lang['help_th_property']       = 'Eigenschaft';
$lang['help_th_type']           = 'Typ';
$lang['help_th_always']         = 'Immer gesetzt';
$lang['help_val_yes']           = 'Ja';
$lang['help_val_optional']      = 'Optional';
$lang['help_devicetype_note']   = 'Die globale Smarty-Variable <code>$devicetype</code> spiegelt <code>$device->type</code> wider und wird immer gesetzt.';
$lang['help_os_note']           = 'Die globale Variable <code>$os</code> spiegelt <code>$device->os</code> wider (setzt voraus, dass <em>Plattform</em> in den Einstellungen aktiviert ist).';

# Help page — session override section
$lang['help_section_session']   = 'Session-Überschreibung';
$lang['help_session_desc']      = 'Wenn {mobileswitcher} <code>$_SESSION[\'cmsms_layout\'] = \'desktop\'</code> setzt, wird <code>$device->isMobile</code> auf <code>false</code> erzwungen — alle Gerätetyp-Eigenschaften spiegeln den Desktop-Modus wider, unabhängig vom User-Agent.';
