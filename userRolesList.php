<?php
  require('includes/common.php');
	
 	include_once $config['SiteClassPath']."class.Staff.php";
	include_once $config['SiteClassPath']."class.UserRoleReg.php";
	include_once $config['SiteClassPath']."class.split_page_results.php";
	
	$objStaff		= new Staff();
	$objStaff->chkSLogin($objArray);
	$objStaff->chkStaffLogin($objArray);
	$objStaff->RolesLists($objArray);

	
	
	$ObjUserRoleReg= new UserRoleReg();
	$ObjUserRoleReg->ListRole($objArray);
	if(isset($_POST['search']))
	{
	$ObjUserRoleReg->ListRole($_POST);
	}
	if($_GET['del']<>"")
	{
		$ObjUserRoleReg->DeleteMaster($_GET['role_id']);
	}
	if(isset($_GET['succs_msg_for_insert']))
         {
          $objSmarty->assign('SuccessMessage', 'User Role Added Successfully');
         }
		 
		 if(isset($_GET['succs_msg_for_update']))
         {
          $objSmarty->assign('SuccessMessage', 'User Role Updated Successfully');
         }
	if(isset($_GET['succs_msg_for_del']))
         {
          $objSmarty->assign('SuccessMessage', 'User Role Deleted Successfully');
         } 
if(isset($_POST['search']))
	{
	$ObjUserRoleReg->ListRole($_POST);
	}
  $objSmarty->assign('IncludeTpl', 'userRoleList.tpl');
  $objSmarty->assign('OverallSiteTitle', $config['SiteTitle'].'- User Role List');
  $objSmarty->assign('robots','index,follow');
  $objSmarty->assign('key_word','');
  $objSmarty->assign('generator','');
  $objSmarty->assign('author','rsureshit@hotmail.com');
  $objSmarty->assign('document-state','dynamic');
  $objSmarty->assign('address',$config['SiteGlobalPath']);

 
  
  
  
  /*Display page*/
  $objSmarty->assign('HeaderTpl', 'header.tpl');
 // $objSmarty->assign('FooterTpl', 'footer.tpl');  
  $objSmarty->assign('LeftTpl', 'left.tpl'); 
 
  $objSmarty->display('pagetemplate.tpl');
?>