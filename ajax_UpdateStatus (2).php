<?php
   require('includes/common.php');
	//include_once $config['SiteClassPath']."class.Staff.php";
	include_once $config['SiteClassPath']."class.PickMaster.php";
    
    $objPickMaster	= new PickMaster();

	if(isset($_POST['pick_id']))
	{ //echo "hi";
		//echo json_encode("Hi");exit;
        $objPickMaster->AjaxUpdatePriority($_POST);		
	}
	
?>

