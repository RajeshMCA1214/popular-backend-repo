<?php
  require('includes/common.php');
	include_once $config['SiteClassPath']."class.Staff.php";
	include_once $config['SiteClassPath']."class.Container.php";
	include_once $config['SiteClassPath']."class.CustomerMgmt.php";
	include_once $config['SiteClassPath']."class.split_page_results.php";
	
	$objStaff		= new Staff();
	$objStaff->chkSLogin($objArray);
	$objContainer	= new Container();
	

	$objStaff->RolesLists($objArray);
//	$objContainer->GetWarehouseList();
	$objContainer->GetPalletMasterList();
	//$objContainer->GetUoMList();

	$objCustomerMgmt	= new CustomerMgmt();
	$objCustomerMgmt->GetMatCustomerList();
	
   // $objContainer->ListOfComp($objArray);
	//$objContainer->ListOfGroup($objArray);
    //$objContainer->CategoryOption();
	//$objContainer->GetCompanyId();
if(isset($_POST['hdAction']) && !isset($_GET['container_id']))
{
	$objContainer->InsertContainer($_POST,$_FILES);
}
if(isset($_POST['hdAction']) && isset($_GET['container_id']))
{
	$objContainer->EditContainer($_POST,$_FILES);
}
if(isset($_GET['container_id']))
	{
		$objContainer->GetContainerEdit($objArray);
	}

if(isset($_GET['sm']))
	{
		$objSmarty->assign('SuccessMessage', str_rot13($_GET['sm']).' '.str_rot13($_GET['status']));
	}
	if(isset($_GET['em']))
	{
	$objSmarty->assign('ErrorMessage', str_rot13($_GET['em']).' Already Exists..!');
	}	
	if(isset($_GET['eim']))
	{
	$objSmarty->assign('ErrorMessage', str_rot13($_GET['eim']).' '.str_rot13($_GET['error']));
	}
 

	$objSmarty->assign('IncludeTpl', 'containerAddEdit.tpl');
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