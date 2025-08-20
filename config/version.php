<?php

// Enhanced version status; W0CHP

include_once $_SERVER['DOCUMENT_ROOT'].'/mmdvmhost/tools.php';

// format = YYYYMMDDnn
$configUpdateRequired = 2023010400;

$versionCmd = "Not Found";
$local_calc_file = "/etc/.WPSD_local_version_calc";

if (file_exists($local_calc_file)) {
    $key = (isDVmegaCast() == 1) ? "WPSD_CAST" : "WPSD";
    $versionCmd = trim(shell_exec("grep '^{$key}=' {$local_calc_file} | cut -d'=' -f2"));
}

$verNo = "<span title='WPSD Main Version # $versionCmd'>WPSD Ver.# $versionCmd</span>";
$version = "$verNo";
