<?php
  require('includes/common.php');
	include_once $config['SiteClassPath']."class.Staff.php";
	include_once $config['SiteClassPath']."class.login.php";
	include_once $config['SiteClassPath']."class.Users.php";
	include_once $config['SiteClassPath']."class.split_page_results.php";
	
	$objStaff		= new Staff();
	$objStaff->chkSLogin($objArray);
	$objStaff->chkStaffLogin($objArray);
	$objStaff->RolesLists($objArray);

	
	$Objlogin= new login();
	$Objlogin->ListUserGroup($objArray);
	$Objlogin->UserEditView($objArray);

	if(isset($_POST['hdAction']))
	 { 
 	//echo("am in php"); exit;
    $Objlogin->changeProfile($_POST,$_FILES);

 }
 $Objlogin->ViewUser();
 if(isset($_GET['user_id'])){
	  echo "?USERID=".$_GET['user_id'];
	}
  	$Objlogin->chkPassword();
		
  	if(isset($_GET['sm']))
	{ 
	//$msg_got=base64_decode($_GET['sm']);            
	$objSmarty->assign('SuccessMessage', "Profile updated successfully");
	}	
	if(isset($_GET['em']))
	{ 
	$msg_got=base64_decode($_GET['em']);            
	$objSmarty->assign('ErrorMessage', $msg_got);
	}			



	$objSmarty->assign('IncludeTpl', 'profile.tpl');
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
//	$objSmarty->assign('LeftTpl', 'left.tpl');  
	$objSmarty->display('pagetemplate.tpl');
?>