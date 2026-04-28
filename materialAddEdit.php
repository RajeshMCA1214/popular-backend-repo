<?php
  require('includes/common.php');
	include_once $config['SiteClassPath']."class.Staff.php";
	include_once $config['SiteClassPath']."class.MaterialItem.php";
	include_once $config['SiteClassPath']."class.CustomerMgmt.php";
	include_once $config['SiteClassPath']."class.split_page_results.php";
	
	$objStaff		= new Staff();
	$objStaff->chkSLogin($objArray);
	$objMaterialItem	= new MaterialItem();
	$objMaterialItem->GetMaterialCount();

	$objStaff->RolesLists($objArray);
	$objMaterialItem->GetInwardContainer();
	$objMaterialItem->GetOutwardContainer();
	$objMaterialItem->GetUoMList();

	$objCustomerMgmt	= new CustomerMgmt();
	$objCustomerMgmt->GetMatCustomerList();

if(isset($_POST['hdAction']) && !isset($_GET['MaterialId']))
{
	$objMaterialItem->InsertMaterial($_POST,$_FILES);
}
if(isset($_POST['hdAction']) && isset($_GET['MaterialId']))
{
	$objMaterialItem->EditMaterial($_POST,$_FILES);
}
if(isset($_GET['MaterialId']))
	{
		$objMaterialItem->GetMaterialEdit($objArray);
	}

	
 

	$objSmarty->assign('IncludeTpl', 'materialAddEdit.tpl');
	$objSmarty->assign('OverallSiteTitle', $config['SiteTitle'].'- User Reg');
	$objSmarty->assign('robots','index,follow');
	$objSmarty->assign('key_word','');
	$objSmarty->assign('generator','');
	$objSmarty->assign('author','rsureshit@hotmail.com');
	$objSmarty->assign('document-state','dynamic');
	$objSmarty->assign('address',$config['SiteGlobalPath']);
  
	
	
	/*Display page*/
	$objSmarty->assign('HeaderTpl', 'header.tpl');
	$objSmarty->assign('FooterTpl', 'footer.tpl');  
	$objSmarty->assign('LeftTpl', 'left.tpl');  
	$objSmarty->display('pagetemplate.tpl');
?>