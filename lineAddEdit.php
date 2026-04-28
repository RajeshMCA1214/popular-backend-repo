<?php
  require('includes/common.php');
	include_once $config['SiteClassPath']."class.Staff.php";
	include_once $config['SiteClassPath']."class.LineMaster.php";
	include_once $config['SiteClassPath']."class.split_page_results.php";
	
	$objStaff		= new Staff();
	$objStaff->chkSLogin($objArray);
	$objLineMaster	= new LineMaster();
	$objStaff->RolesLists($objArray);
    if(isset($_POST['hdAction']) && !isset($_GET['lineNo']))
    {
	$objLineMaster->InsertlineContent($_POST);
    }
    if(isset($_POST['hdAction']) && isset($_GET['lineNo']))
	{
		$objLineMaster->EditLine($_POST);
	
	}
	if(isset($_GET['lineNo']))
	{
	 	$objLineMaster->GetLineDetails($objArray);
	}
	$objSmarty->assign('IncludeTpl', 'lineAddEdit.tpl');
	$objSmarty->assign('OverallSiteTitle', $config['SiteTitle'].'- Line Reg');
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