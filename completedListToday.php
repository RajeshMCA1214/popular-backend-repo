<?php
  require('includes/common.php');
	
 	include_once $config['SiteClassPath']."class.Staff.php";
	include_once $config['SiteClassPath']."class.CompletedMaster.php";
	include_once $config['SiteClassPath']."class.split_page_results.php";
	
   $objStaff		= new Staff();
   $objStaff->chkSLogin($objArray);
   $objStaff->RolesLists($objArray);
   
   $objCompletedMaster	= new CompletedMaster();
   $objCompletedMaster->GetTodayCompletedPickList();
 
  $objSmarty->assign('IncludeTpl', 'completedListToday.tpl');
  $objSmarty->assign('OverallSiteTitle', $config['SiteTitle'].'-Pick List');
  $objSmarty->assign('author','rsureshit@hotmail.com');
  $objSmarty->assign('document-state','dynamic');
  $objSmarty->assign('address',$config['SiteGlobalPath']);

  
  /*Display page*/
  $objSmarty->assign('HeaderTpl', 'header.tpl');
  $objSmarty->assign('FooterTpl', 'footer.tpl');  
  //$objSmarty->assign('LeftTpl', 'left.tpl'); 
 
  $objSmarty->display('pagetemplate.tpl');
?>