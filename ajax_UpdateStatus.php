<?php
   require('includes/common.php');
	//include_once $config['SiteClassPath']."class.Staff.php";
	include_once $config['SiteClassPath']."class.PickMaster.php";
   // echo json_encode("Hi");exit;
    $objPickMaster	= new PickMaster();

	if(isset($_POST['pick_id']))
	{ //echo $_POST['pick_id'];
		//echo json_encode("Hi");exit;
        $objPickMaster->AjaxUpdateStatus($_POST);		
	}
	
?>