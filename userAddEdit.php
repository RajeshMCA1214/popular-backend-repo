<?php
  require('includes/common.php');
	include_once $config['SiteClassPath']."class.Staff.php";
	include_once $config['SiteClassPath']."class.Users.php";
	include_once $config['SiteClassPath']."class.UserGroup.php";
	include_once $config['SiteClassPath']."class.split_page_results.php";
	
	$objStaff		= new Staff();
	$objStaff->chkSLogin($objArray);
	$objUsers	= new Users();
	$objUsers->GetUserTotalCount();
	$objUsers->GetUserActiveCount();
	$objUsers->GetUserInActiveCount();

	$objStaff->RolesLists($objArray);

	$objUserGroup		= new UserGroup();

 	//$objUsers->GetCustomerList($objArray);
	//$objUsers->GetWarehouseList($objArray);
	$objUsers->UserGroupList($objArray);
	
if(isset($_POST['hdAction']) && !isset($_GET['userId']))
{
	$objUsers->InsertUserContent($_POST);
}
	if(isset($_GET['userId']))
	{
	 	$objUsers->GetUserDetails($objArray);
	}
	if(isset($_POST['hdAction']) && isset($_GET['userId']) )
	{
	//echo("hi"); exit;
    $objUsers->EditUser($_POST);
    } 

 

	$objSmarty->assign('IncludeTpl', 'userAddEdit.tpl');
	$objSmarty->assign('OverallSiteTitle', $config['SiteTitle'].'- User Reg');
	$objSmarty->assign('robots','index,follow');
	$objSmarty->assign('key_word','');
	$objSmarty->assign('generator','');
	$objSmarty->assign('author','rsureshit@hotmail.com');
	$objSmarty->assign('document-state','dynamic');
	$objSmarty->assign('address',$config['SiteGlobalPath']);
  
	
	
	/*Display page*/
	$objSmarty->assign('HeaderTpl', 'header.tpl');
	$objSmarty->assign('FooterTpl', 'footer.tpl');  
	//$objSmarty->assign('LeftTpl', 'left.tpl');  
	$objSmarty->display('pagetemplate.tpl');
?>