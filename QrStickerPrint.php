<?php
   require('includes/common.php');
	include_once $config['SiteClassPath']."class.Staff.php";
   	include_once $config['SiteClassPath']."class.GateEntry.php";
	include_once $config['SiteClassPath']."class.split_page_results.php";

	$objStaff		= new Staff();
	$objStaff->chkSLogin($objArray);
	$objStaff->Roleslists();
	$objGateEntry	= new GateEntry();
//	$objStockInward->GetInwardDetailsView1();

	if(isset($_GET['GRN']))
		{
			$objGateEntry->GetGateEntryMaster($_GET);
			$objGateEntry->GetGateEntryDetails($objArray);                  
		}
	

  $objSmarty->assign('IncludeTpl', 'QrStickerPrint.tpl');
  $objSmarty->assign('OverallSiteTitle', $config['SiteTitle'].' -::-WMS -::- Software');
  $objSmarty->assign('document-state','dynamic');
  $objSmarty->assign('address',$config['SiteGlobalPath']);
  

					
			
            /*Display page*/
  $objSmarty->assign('HeaderTpl', 'header.tpl');
  $objSmarty->assign('FooterTpl', 'footer.tpl');  
  $objSmarty->assign('LeftTpl', 'left.tpl'); 
 
  $objSmarty->display('pagetemplate.tpl');
?>