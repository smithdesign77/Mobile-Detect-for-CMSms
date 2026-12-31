<?php
if (!isset($gCms)) exit;

if (version_compare(PHP_VERSION, '8.2.0', '<')) return 'MobileDetect requires PHP 8.2 or newer.';
