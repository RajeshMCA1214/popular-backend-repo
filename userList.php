<?php
   require('includes/common.php');
	include_once $config['SiteClassPath']."class.Staff.php";
   	include_once $config['SiteClassPath']."class.Users.php";
	include_once $config['SiteClassPath']."class.split_page_results.php";

	$objStaff		= new Staff();
	$objStaff->chkSLogin($objArray);
	$objStaff->RolesLists($objArray);
    $objUsers	= new Users();
	$objUsers->GetUserList();
	$objUsers->GetUserTotalCount();
	$objUsers->GetUserActiveCount();
	$objUsers->GetUserInActiveCount();
	
					if(isset($_GET['userId']))
				{
					$objUsers->DeleteID($_GET);
				}

				
	if(($_GET['q_mode'] =="insert") &&  ($_GET['message'] =="success"))
		$objSmarty->assign('SuccessMessage', "New User Added Successfully");
		
		if($_GET['q_mode'] == 'delete')
	{
		$objSmarty->assign('SuccessMessage', 'User Deleted Successfully');
	}
		if($_GET['q_mode'] == 'update')
	{
		$objSmarty->assign('SuccessMessage','User Updated Successfully');
	} 
	
	
	$objSmarty->assign('IncludeTpl', 'userList.tpl');
	//$objSmarty->assign('OverallSiteTitle', $config['SiteTitle'].' -::-WMS -::- Software');
	$objSmarty->assign('document-state','dynamic');  
	$objSmarty->assign('address',$config['SiteGlobalPath']);

              /*Display page*/
  $objSmarty->assign('HeaderTpl', 'header.tpl');
  $objSmarty->assign('FooterTpl', 'footer.tpl');  
  //$objSmarty->assign('LeftTpl', 'left.tpl'); 
 
  $objSmarty->display('pagetemplate.tpl');
?>