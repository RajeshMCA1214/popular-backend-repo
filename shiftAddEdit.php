<?php
  require('includes/common.php');
	include_once $config['SiteClassPath']."class.Staff.php";
	include_once $config['SiteClassPath']."class.ShiftMaster.php";
	include_once $config['SiteClassPath']."class.split_page_results.php";
	
	$objStaff		= new Staff();
	$objStaff->chkSLogin($objArray);
	$objStaff->RolesLists($objArray);
	$objShiftMaster	= new ShiftMaster();
	
		if(isset($_POST['hdAction']) && !isset($_GET['ShiftNo']))
		{
		$objShiftMaster->InsertshiftContent($_POST);
		}
		if(isset($_POST['hdAction']) && isset($_GET['ShiftNo']) )
		{
		$objShiftMaster->EditShift($_POST);
		} 
		if(isset($_GET['ShiftNo']))
		{
		$objShiftMaster->GetShiftDetails($objArray);
		}
	
	$objSmarty->assign('IncludeTpl', 'shiftAddEdit.tpl');
	$objSmarty->assign('OverallSiteTitle', $config['SiteTitle'].'- Shift Add Edit Reg');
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