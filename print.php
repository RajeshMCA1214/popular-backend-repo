<?php
  require('includes/common.php');
	
 	include_once $config['SiteClassPath']."class.Staff.php";
	include_once $config['SiteClassPath']."class.Invoice.php";
	include_once $config['SiteClassPath']."class.split_page_results.php";
	
	$objStaff		= new Staff();
	$objStaff->chkSLogin($objArray);
	$objStaff->chkStaffLogin($objArray);
	
	$objInvoice	= new Invoice();
   //$objInvoice->InvoiceDetailView();
   
   if(isset($_GET['invoiceNo']))
	{   
	$objInvoice->ViewPrint($_GET['invoiceNo']);
	}
//	$objStaff->RolesLists($objArray);
	
//	$ObjBillingReg	= new BillingReg();
//	$ObjBillingReg->BillingDetailView();

  $objSmarty->assign('IncludeTpl', 'print.tpl');
  $objSmarty->assign('OverallSiteTitle', $config['SiteTitle'].'- TASCA CRM');
  $objSmarty->assign('robots','index,follow');
  $objSmarty->assign('key_word','');
  $objSmarty->assign('generator','');
  $objSmarty->assign('author','rsureshit@hotmail.com');
  $objSmarty->assign('document-state','dynamic');
  $objSmarty->assign('address',$config['SiteGlobalPath']);
   
 $objSmarty->assign('IncludeJS', 
'<script type="text/javascript" src="' . $config['SiteGlobalPath'] . 'assets/bac07538/jquery.js?1475323904"></script>'. "\n" .
'<script type="text/javascript" src="' . $config['SiteGlobalPath'] . 'assets/bac07538/jquery-migrate.min.js?1475323904"></script>'. "\n" .
'<script type="text/javascript" src="' . $config['SiteGlobalPath'] . 'assets/bac07538/jui/js/jquery-ui.js?1475323904"></script>'. "\n" .
'<script type="text/javascript" src="' . $config['SiteGlobalPath'] . 'js/auxlib.js?1475323904"></script>');

 
 $objSmarty->assign('IncludeCSS', 
'<link rel="stylesheet" type="text/css" href="' . $config['SiteGlobalPath'] . 'assets/32eadfd5/css/productTable.css?1475323904" />'. "\n" .
'<link rel="stylesheet" type="text/css" href="' . $config['SiteGlobalPath'] . 'themes/css/printPage.css?1475323904" />'. "\n" .
'<link rel="stylesheet" type="text/css" href="' . $config['SiteGlobalPath'] . 'themes/css/ui-elements.css?1475323904" />'. "\n" .
'<link rel="stylesheet" type="text/css" href="' . $config['SiteGlobalPath'] . 'themes/css/fontAwesome/css/font-awesome.css?1475323904" />'. "\n" .
'<link rel="stylesheet" type="text/css" href="' . $config['SiteGlobalPath'] . 'themes/css/css-loaders/load8.css?1475323904" />'. "\n" .
'<link rel="stylesheet" type="text/css" href="' . $config['SiteGlobalPath'] . 'themes/css/global.css?1475323904" />');


 
  $objSmarty->display('pagetemplate.tpl');
?>