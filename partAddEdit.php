<?php
  require('includes/common.php');
	include_once $config['SiteClassPath']."class.Staff.php";
	include_once $config['SiteClassPath']."class.PartMaster.php";
	include_once $config['SiteClassPath']."class.split_page_results.php";
	
	$objStaff		= new Staff();
	$objStaff->chkSLogin($objArray);
	$objPartMaster	= new PartMaster();
    $objPartMaster->GetUoMList();
	$objStaff->RolesLists($objArray);

			if(isset($_POST['hdAction']) && !isset($_GET['PartCode']))
			{
			$objPartMaster->InsertpartContent($_POST,$_FILES);
			}
			if(isset($_POST['hdAction']) && isset($_GET['PartCode']))
			{
			$objPartMaster->EditPart($_POST);
			
			}
			if(isset($_GET['PartCode']))
			{
			$objPartMaster->GetPartDetails($objArray);
			}
	
	$objSmarty->assign('IncludeTpl', 'partAddEdit.tpl');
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