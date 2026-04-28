<?php
  require('includes/common.php');
	
 	include_once $config['SiteClassPath']."class.Staff.php";
	include_once $config['SiteClassPath']."class.BinMgmt.php";
	include_once $config['SiteClassPath']."class.split_page_results.php";
	
   $objStaff		= new Staff();
   $objStaff->chkSLogin($objArray);

   $objStaff->RolesLists($objArray);
   $objBinMgmt	= new BinMgmt();
   $objBinMgmt->GetContainerCount();
   $objBinMgmt->ContainerList();
   
    
  //$objContainer->GetWarehouseList();
   if($_GET['del']== 'delete'){
    $objBinMgmt->DeleteMat($_GET['sl_no']);
	
	}
	if(isset($_POST['Upload1']))
		{
		$objBinMgmt->UploadExcel($_FILES);
		}
		if($_GET['c_type'] == 'upload')
    {
    $objSmarty->assign('SuccessMessage', ' Excel Uploaded Successfully');
    }
	if($_GET['q_mode'] == 'insert')
    {
    $objSmarty->assign('SuccessMessage', 'Container Created Successfully');
    } 
	if($_GET['q_mode'] == 'update')
    {
    $objSmarty->assign('SuccessMessage', ' Container Updated Successfully');
    } 	
		if($_GET['q_mode'] == 'delete')
    {
    $objSmarty->assign('SuccessMessage', ' Record Deleted Successfully');
    } 	

	  	if(isset($_GET['sm']))
	{ 
//	$msg_got=base64_decode($_GET['sm']);            
	$objSmarty->assign('SuccessMessage', 'Container Updated Successfully');
	}	
	if(isset($_GET['em']))
	{ 
	$msg_got=base64_decode($_GET['em']);            
	$objSmarty->assign('ErrorMessage', $msg_got);
	}	
  
  $objSmarty->assign('IncludeTpl', 'binList.tpl');
  $objSmarty->assign('OverallSiteTitle', $config['SiteTitle'].'- User Role List');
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