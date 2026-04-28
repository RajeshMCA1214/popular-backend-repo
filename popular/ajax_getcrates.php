<?php
   require('includes/common.php');
	//include_once $config['SiteClassPath']."class.Staff.php";
	include_once $config['SiteClassPath']."class.PartCrateMapping.php";
    
    $objPartCrateMapping	= new PartCrateMapping();

	if(isset($_POST['part_code']))
	{ //echo "hi";
		//echo json_encode("Hi");exit;
        $objPartCrateMapping->AjaxGetCrates($_POST);		
	}
	
?>