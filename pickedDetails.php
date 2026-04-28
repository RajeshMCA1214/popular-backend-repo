<?php
    require('includes/common.php');
	include_once $config['SiteClassPath']."class.Staff.php";
	include_once $config['SiteClassPath']."class.PickMaster.php";
	include_once $config['SiteClassPath']."class.split_page_results.php";
	$objStaff		= new Staff();
	$objStaff->chkSLogin($objArray);
	$objPickMaster	= new PickMaster();
	$objPickMaster->GetPendingPickCount();
	$objPickMaster->GetCompletedPickCount();
	//$objPickMaster->GetLocalPickCount();
	$objStaff->RolesLists($objArray);
	if(isset($_POST['hdAction']) && !isset($_GET['PickID']))
	{
		$objPickMaster->InsertCrate($_POST);
	
	}
		if(isset($_POST['hdAction']) && isset($_GET['PickID']))
	{
		$objPickMaster->EditCrate($_POST);
	
	}
	if(isset($_GET['PickID']))
	{
	 	$objPickMaster->GetPickedDetails($objArray);
	}
    $objSmarty->assign('IncludeTpl', 'pickedDetails.tpl');
	$objSmarty->assign('OverallSiteTitle', $config['SiteTitle'].'- Pick List Details');

	$objSmarty->assign('author','rsureshit@hotmail.com');
	$objSmarty->assign('document-state','dynamic');
	$objSmarty->assign('address',$config['SiteGlobalPath']);
  
	
	
	/*Display page*/
	$objSmarty->assign('HeaderTpl', 'header.tpl');
	$objSmarty->assign('FooterTpl', 'footer.tpl');  
	//$objSmarty->assign('LeftTpl', 'left.tpl');  
	$objSmarty->display('pagetemplate.tpl');
?>