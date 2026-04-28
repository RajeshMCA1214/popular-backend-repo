<?php
  require('includes/common.php');
	include_once $config['SiteClassPath']."class.Staff.php";
	include_once $config['SiteClassPath']."class.MaterialItem.php";
	include_once $config['SiteClassPath']."class.split_page_results.php";
	
	$objStaff		= new Staff();
	$objStaff->chkSLogin($objArray);
	$objMaterialItem	= new MaterialItem();
	$objMaterialItem->GetMaterialCount();
	$objMaterialItem->GetInwardContainer();
	$objMaterialItem->GetOutwardContainer();
	$objStaff->RolesLists($objArray);

	if(isset($_GET['MaterialId']))
	{
		$objMaterialItem->GetMaterialEdit($objArray);
		$objMaterialItem->GetCustomersList($objArray);
		$objMaterialItem->GetMappingCustomers($objArray);		
	}

	if(isset($_POST['hdAction']) && isset($_GET['MaterialId']))
{
	//echo "hi";exit;
	$objMaterialItem->UpdateMapping($_POST,$_FILES);
}
	if($_GET['q_mode'] == 'update')
    {
    $objSmarty->assign('SuccessMessage', ' Material and Customer Mapping Successfull!..');
    } 	
	$objSmarty->assign('IncludeTpl', 'materialView.tpl');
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
	//$objSmarty->assign('LeftTpl', 'left.tpl');  
	$objSmarty->display('pagetemplate.tpl');
?>