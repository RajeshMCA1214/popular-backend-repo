<?php
  require('includes/common.php');
	include_once $config['SiteClassPath']."class.Staff.php";
	include_once $config['SiteClassPath']."class.WarehouseMgmt.php";
	include_once $config['SiteClassPath']."class.split_page_results.php";
	
	$objStaff		= new Staff();
	$objStaff->chkSLogin($objArray);
	
	$objStaff->RolesLists($objArray);

	$objWarehouseMgmt	= new WarehouseMgmt();
	$objWarehouseMgmt->GetWarhouseCount();
	
	$objWarehouseMgmt->GetStateList();
    $objWarehouseMgmt->GetCompanyList();
	
		 
 	  if(!isset($_GET['warehouse_id']) && isset($_POST['hdAction'])) 
	  {
	//	echo "Hiiiii";exit;
  		$objWarehouseMgmt->InsertWarehouse($_POST);	
	
       }
	
		
	if(isset($_GET['warehouse_id']))
	{
		$objWarehouseMgmt->GetWarehouseDetails();
	}
	if(isset($_GET['warehouse_id']) && isset($_POST['hdAction']))
	{
		$objWarehouseMgmt->EditWarehouse($_POST);
	}
  
 

	$objSmarty->assign('IncludeTpl', 'warehouseAddEdit.tpl');
	$objSmarty->assign('OverallSiteTitle', $config['SiteTitle'].'- Warehouse Add Edit Page');
	$objSmarty->assign('robots','index,follow');
	$objSmarty->assign('author','rsureshit@hotmail.com');
	$objSmarty->assign('document-state','dynamic');
	$objSmarty->assign('address',$config['SiteGlobalPath']);
  
	
	
	/*Display page*/
	$objSmarty->assign('HeaderTpl', 'header.tpl');
	$objSmarty->assign('FooterTpl', 'footer.tpl');  
//	$objSmarty->assign('LeftTpl', 'left.tpl');  
	$objSmarty->display('pagetemplate.tpl');
?>