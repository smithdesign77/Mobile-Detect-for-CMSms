<?php
if (!isset($gCms)) exit;

$this->RemovePreference('autoload');
$this->RemovePreference('assign_ua');
$this->RemovePreference('assign_platform');
$this->RemovePreference('assign_os_rules');
$this->RemovePreference('assign_brand_rules');
$this->RemovePreference('assign_version');
