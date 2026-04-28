<?php
   require('includes/common.php');
	//include_once $config['SiteClassPath']."class.Staff.php";
	include_once $config['SiteClassPath']."class.BatchSelectionMaster.php";
    
    $objBatchSelectionMaster	= new BatchSelectionMaster();

	if(isset($_POST['crate_name']) && isset($_POST['part_code']))
	{ 
        $objBatchSelectionMaster->AjaxGetPendingAssembly($_POST);		
	}
	
?>