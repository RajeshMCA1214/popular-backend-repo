<?php
  require('includes/common.php');
	include_once $config['SiteClassPath']."class.Staff.php";
	include_once $config['SiteClassPath']."class.UserGroup.php";
	include_once $config['SiteClassPath']."class.split_page_results.php";
	
	$objStaff		= new Staff();
	$objStaff->chkSLogin($objArray);
	$objStaff->chkStaffLogin($objArray);
	$objStaff->RolesLists($objArray);

	
	$ObjUserGroup= new UserGroup();
	
	$ObjUserGroup->ListOfRoles();
	$ObjUserGroup->GetUserGroupDetails($objArray);
	//$ObjUserGroup->viewGetRoles($_REQUEST);
	$ObjUserGroup->GetGroupMap($_GET['group_id']); 
	if(isset($_POST['hdAction']))
	{ //echo("am here");exit;
  		$ObjUserGroup->InsertUserGroupContent($_POST);
		}
	if(isset($_POST['hdAction2']))
		{
    	$ObjUserGroup->EditUserGroup($_POST);
		}
	if(isset($_GET['succs_msg_for_insert']))
         {
          $objSmarty->assign('SuccessMessage', 'New User Added Successfully');
         }
		 if(isset($_GET['ErrorMessage']))
         {
          $objSmarty->assign('ErrorMessage', 'User Group Name already exist');
         } 

	$objSmarty->assign('IncludeTpl', 'userGroupView.tpl');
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