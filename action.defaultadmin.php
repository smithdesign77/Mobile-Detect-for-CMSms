<?php
if (!defined('CMS_VERSION')) exit;
if (!$this->CheckPermission('Modify Site Preferences')) return;

// Save preferences on form submit
if (isset($params['submit'])) {
    $this->SetPreference('autoload',           isset($params['autoload'])           ? 1 : 0);
    $this->SetPreference('assign_ua',          isset($params['assign_ua'])          ? 1 : 0);
    $this->SetPreference('assign_platform',    isset($params['assign_platform'])    ? 1 : 0);
    $this->SetPreference('assign_os_rules',    isset($params['assign_os_rules'])    ? 1 : 0);
    $this->SetPreference('assign_brand_rules', isset($params['assign_brand_rules']) ? 1 : 0);
    $this->SetPreference('assign_version',     isset($params['assign_version'])     ? 1 : 0);
    $this->SetMessage($this->Lang('settings_saved'));
}

$smarty = \CmsApp::get_instance()->GetSmarty();
$tpl    = $smarty->CreateTemplate($this->GetTemplateResource('admin_settings.tpl'), null, null, $smarty);

$tpl->assign('mod',      $this);
$tpl->assign('id',       $id);
$tpl->assign('returnid', $returnid);

$tpl->assign('autoload',           (bool) $this->GetPreference('autoload',           1));
$tpl->assign('assign_ua',          (bool) $this->GetPreference('assign_ua',          1));
$tpl->assign('assign_platform',    (bool) $this->GetPreference('assign_platform',    1));
$tpl->assign('assign_os_rules',    (bool) $this->GetPreference('assign_os_rules',    1));
$tpl->assign('assign_brand_rules', (bool) $this->GetPreference('assign_brand_rules', 0));
$tpl->assign('assign_version',     (bool) $this->GetPreference('assign_version',     0));

echo $tpl->fetch();
