<?php
  require('includes/common.php');
  	include_once $config['SiteClassPath']."class.Staff.php";
	include_once $config['SiteClassPath']."class.split_page_results.php";
	include_once $config['SiteClassPath']."class.Dashboard.php";
	
	$objStaff		= new Staff();
//	$objSupplierPo		= new SupplierPo();
	$objStaff->chkStaffLogin($objArray);
	$objStaff->RolesLists();
  $objDashboard		= new Dashboard();


   
	
	
  $objSmarty->assign('IncludeTpl', 'companyAdminDashboard.tpl');
  $objSmarty->assign('OverallSiteTitle', $config['SiteTitle'].' -::-WMS -::- Software');
  $objSmarty->assign('robots','index,follow');
  $objSmarty->assign('key_word','');
  $objSmarty->assign('generator','');
  $objSmarty->assign('author','rsureshit@hotmail.com');
  $objSmarty->assign('document-state','dynamic');
  

  
  
  /*Display page*/
   
  $objSmarty->assign('HeaderTpl', 'header.tpl');
  $objSmarty->assign('FooterTpl', 'footer.tpl');
 // $objSmarty->assign('LeftTpl', 'left.tpl'); 
  $objSmarty->display('pagetemplate.tpl');
?>