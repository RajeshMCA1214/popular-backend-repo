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
	
	$objWarehouseMgmt->GetWarehouseList();
	//echo hash('sha256', "33AABCI6747A1ZY2020-21INVST0000500464");
	//exit;
	
		if((isset($_SESSION['CompanyId'])))
		{
			$objWarehouseMgmt->GetWarehouseList();
		}
		if($_GET['del'] <> "")
	  { 
	    //echo"am here"; exit;
		$objWarehouseMgmt->DeleteID($_GET['warehouse_id']);		
       }
	   if($_GET['q_mode'] == 'insert' && $_GET['message'] == 'success')
	 { 
    $objSmarty->assign('SuccessMessage', 'New Warehouse Created Successfully');
    } 
	if($_GET['q_mode'] == 'update')
    {
    $objSmarty->assign('SuccessMessage', ' Warehouse Updated Successfully');
    }
	if($_GET['q_mode'] == 'delete')
    {
    $objSmarty->assign('SuccessMessage', ' Warehouse Deleted Successfully');
    }

	$objSmarty->assign('IncludeTpl', 'warehouseList.tpl');
	$objSmarty->assign('document-state','dynamic');  
	$objSmarty->assign('address',$config['SiteGlobalPath']);

 

	

              /*Display page*/
  $objSmarty->assign('HeaderTpl', 'header.tpl');
  $objSmarty->assign('FooterTpl', 'footer.tpl');  
 // $objSmarty->assign('LeftTpl', 'left.tpl'); 
 
  $objSmarty->display('pagetemplate.tpl');
?>