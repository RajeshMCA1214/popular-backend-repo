<?php
 		require('includes/common.php');
		include_once $config['SiteClassPath']."class.PickMaster.php";
		
			$ObjPickMaster= new PickMaster();
		if(isset($_POST['bid']))
			{
				//echo json_encode($_POST['bid']);exit;
				 $ObjPickMaster->localPickDelete($_POST['bid']);
			}
		
?>