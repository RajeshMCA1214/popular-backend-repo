	<?php
  require('includes/common.php');
	
 	include_once $config['SiteClassPath']."class.Staff.php";
	include_once $config['SiteClassPath']."class.ReportMaster.php";
	include_once $config['SiteClassPath']."class.split_page_results.php";
	
   $objStaff		= new Staff();
   $objStaff->chkSLogin($objArray);
   $objStaff->RolesLists($objArray);
   $objReportMaster	= new ReportMaster();
   $objReportMaster->ReportsLeft2324();
   $objReportMaster->ReportsLeft();
   $objReportMaster->PickerusernameList();
   $objReportMaster->PickerusernameListpicker();
   $objReportMaster->PickList();
   if(isset($_POST['pick_category'])){
		//echo"hi"; exit;
	 $objReportMaster->PickedReports($_POST);
	}
	
  
  $objSmarty->assign('IncludeTpl', 'pickedListReports2324.tpl');
  $objSmarty->assign('OverallSiteTitle', $config['SiteTitle'].'- Report List');
  $objSmarty->assign('author','rsureshit@hotmail.com');
  $objSmarty->assign('document-state','dynamic');
  $objSmarty->assign('address',$config['SiteGlobalPath']);

  
  /*Display page*/
  $objSmarty->assign('HeaderTpl', 'header.tpl');
  $objSmarty->assign('FooterTpl', 'footer.tpl');  
 // $objSmarty->assign('LeftTpl', 'reportsMasterLeft.tpl'); 
 
  $objSmarty->display('pagetemplate.tpl');
?>