<?php
require('includes/common.php');
include_once $config['SiteClassPath']."class.Dashboard.php";

$objDashboard = new Dashboard();

$category = isset($_POST['category_name']) ? $_POST['category_name'] : '';
$status   = isset($_POST['status']) ? (int)$_POST['status'] : 0;

if ($category != '') {
//	echo $_POST['category_name'];
    $objDashboard->updatePickListStatus($category, $status);
    echo json_encode(array('message'=>"Pick List Priiority Changed Successfully"));
} else {
    echo json_encode(array('message'=>"Error Occured : Pick List Priiority Not Changed"));
}