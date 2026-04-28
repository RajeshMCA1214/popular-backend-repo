<?php
  require('includes/common.php');
  	include_once $config['SiteClassPath']."class.Staff.php";
  	include_once $config['SiteClassPath']."class.Dashboard.php";
	include_once $config['SiteClassPath']."class.split_page_results.php";

	
	$objStaff = new Staff();
	$objDashboard = new Dashboard();
	$objStaff->chkStaffLogin($objArray);
	$objStaff->chkSLogin($objArray);
	$objStaff->RolesLists();
	$objDashboard->PickStatusCount();
$objDashboard->PickCancelledCount();
$objDashboard->YesterdayPickCancelledCount();
$objDashboard->ThismonthPickCancelledCount();
$objDashboard->LastmonthPickCancelledCount();
	
  $objSmarty->assign('IncludeTpl', 'dashboard-analytics.tpl');
  $objSmarty->assign('OverallSiteTitle', $config['SiteTitle'].' -::-WMS -::- Software');
  $objSmarty->assign('robots','index,follow');
  $objSmarty->assign('key_word','');
  $objSmarty->assign('generator','');
  $objSmarty->assign('author','rsureshit@hotmail.com');
  $objSmarty->assign('document-state','dynamic');
  

  
  
  /*Display page*/
   
  $objSmarty->assign('HeaderTpl', 'header.tpl');
 // $objSmarty->assign('FooterTpl', 'footer.tpl');
  $objSmarty->assign('LeftTpl', 'left.tpl'); 
  $objSmarty->display('pagetemplate.tpl');
?>