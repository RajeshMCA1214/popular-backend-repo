<?php
error_reporting(0);
ob_start();

require_once 'includes/classes/class.PickMaster.php';

$obj = new PickMaster();
$obj->DownloadRackMasterCSV();

exit;
