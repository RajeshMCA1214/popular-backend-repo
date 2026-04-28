<?php
 		require('includes/common.php');
		include_once $config['SiteClassPath']."class.Users.php";
		
			$ObjUsers= new Users();
		if(isset($_POST['employee_code']))
			{
			//	echo json_encode($_POST['employee_code']);exit;
				 $ObjUsers->UpdateLogin($_POST['employee_code']);
			}
		
?>