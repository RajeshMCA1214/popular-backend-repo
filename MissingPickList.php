<?php
  require('includes/common.php');
	
 	include_once $config['SiteClassPath']."class.Staff.php";
	include_once $config['SiteClassPath']."class.PickMaster.php";
	include_once $config['SiteClassPath']."class.split_page_results.php";
	
   $objStaff		= new Staff();
   $objStaff->chkSLogin($objArray);
   $objStaff->RolesLists($objArray);
   
   $objPickMaster	= new PickMaster();
   $objPickMaster->GetMissingPickLsit();
   
   if(isset($_GET['message']) && $_GET['q_mode']=='insert')
   	{
	$objSmarty->assign('SuccessMessage', 'Crate Inserted Successfully');
	}
    if(isset($_GET['message']) && $_GET['q_mode']=='update')
   	{
	$objSmarty->assign('SuccessMessage', ''.$_GET['id'].' Deleted Sucessfully');
		}
	 if(isset($_GET['error']))
   	{
	$objSmarty->assign('ErrorMessage', $_GET['error']);
	}
  
  $objSmarty->assign('IncludeTpl', 'MissingPickLsit.tpl');
  $objSmarty->assign('OverallSiteTitle', $config['SiteTitle'].'- Crate List');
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