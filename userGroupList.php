<?php
  require('includes/common.php');
	
 	include_once $config['SiteClassPath']."class.Staff.php";
	include_once $config['SiteClassPath']."class.UserGroup.php";
	include_once $config['SiteClassPath']."class.split_page_results.php";
	
   $objStaff		= new Staff();
   $objStaff->chkSLogin($objArray);

   $objStaff->RolesLists($objArray);
   $objUserGroup	= new UserGroup();
   	$objUserGroup->GetUserGroupTotalCount();
	$objUserGroup->GetUserGroupActiveCount();
	$objUserGroup->GetUserGroupInActiveCount();
   
   $objUserGroup->GetUserGroupList($objArray);
 $objUserGroup->GetUserGroupCount($objArray);
	
			if(isset($_GET['groupId']) && isset($_GET['q_mode']))
				{
					$objUserGroup->DeleteID($_GET);
				}

	
	if($_GET['q_mode'] == 'insert')
    {
    $objSmarty->assign('SuccessMessage', 'User Group Created Successfully');
    } 
	if($_GET['q_mode'] == 'update')
    {
    $objSmarty->assign('SuccessMessage', ' User Group Updated Successfully');
    } 	
		if($_GET['q_mode'] == 'delete' && $_GET['result'] == 'success')
    {
    $objSmarty->assign('SuccessMessage', ' User Group Deleted Successfully');
    } 	
	if($_GET['q_mode'] == 'delete' && $_GET['result'] == 'error' )
    {
    $objSmarty->assign('ErrorMessage', ' This User Group has users in User Master, So you cant delete it...');
    } 	

  $objSmarty->assign('IncludeTpl', 'userGroupList.tpl');
  $objSmarty->assign('OverallSiteTitle', $config['SiteTitle'].'- User Role List');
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