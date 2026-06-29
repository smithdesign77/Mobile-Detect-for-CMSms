<?php
if (!isset($gCms)) exit;

$this->SetPreference('autoload',           1);
$this->SetPreference('assign_ua',          1);
$this->SetPreference('assign_platform',    1);
$this->SetPreference('assign_os_rules',    1);
$this->SetPreference('assign_brand_rules', 0);
$this->SetPreference('assign_version',     0);
