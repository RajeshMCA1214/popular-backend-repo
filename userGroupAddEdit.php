<?php
  require('includes/common.php');
	include_once $config['SiteClassPath']."class.Staff.php";
	include_once $config['SiteClassPath']."class.UserGroup.php";
	include_once $config['SiteClassPath']."class.split_page_results.php";
	
	$objStaff		= new Staff();
	$objStaff->chkSLogin($objArray);
	$objStaff->chkStaffLogin($objArray);
	$objStaff->RolesLists($objArray);

	$objUsergroupReg	= new Usergroup();
	 	$objUsergroupReg->GetUserGroupTotalCount();
	$objUsergroupReg->GetUserGroupActiveCount();
	$objUsergroupReg->GetUserGroupInActiveCount();

	$objUsergroupReg->RoleList($objArray);
//	$objContactMaster -> GetCompanyName($objArray);
    if(isset($_POST['hdAction']) && !isset($_GET['groupId']))
	{
	$objUsergroupReg->InsertUserGroup($_POST);
	}
	  if(!isset($_POST['hdAction']) && isset($_GET['groupId']))
	{
	$objUsergroupReg->GroupDetailview($_GET['groupId']);
	}
	if(isset($_POST['hdAction']) && isset($_GET['groupId']))
	{
	$objUsergroupReg->UpdateUserGroup($_POST);
	}
	
	if(isset($_GET['success_msg_for_insert']))
    {
    $objSmarty->assign('SuccessMessage', 'New Record Created Successfully');
    } 
	
	if(isset($_GET['success_msg_for_update']))
    {
    $objSmarty->assign('ErrorMessage', 'Record Updated Successfully');
    } 

	$objSmarty->assign('IncludeTpl', 'userGroupAddEdit.tpl');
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
	$objSmarty->assign('LeftTpl', 'left.tpl');  
	$objSmarty->display('pagetemplate.tpl');
?>