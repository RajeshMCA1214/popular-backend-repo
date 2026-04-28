<?php
   require('includes/common.php');
	include_once $config['SiteClassPath']."class.Staff.php";
   	include_once $config['SiteClassPath']."class.UserEdit.php";
	include_once $config['SiteClassPath']."class.split_page_results.php";

	$objStaff		= new Staff();
	$objStaff->chkSLogin($objArray);
	$objStaff->RolesLists($objArray);
    $objUserEdit	= new UserEdit();
	//$objUsers->RolesLists();
	//$objUserEdit->Users123();
	
	//$objUsers->userLimit($objArray);
	//$objUserEdit->GetUserList();
	
		if(isset($_GET['companyId']) || (isset($_SESSION['CompanyId'])))
		{
		
		}
		if($_GET['del']<>"")
	{
		$objUserEdit->DeleteID($id);
	}
	if($_GET['q_mode'] == 'insert')
    {
    $objSmarty->assign('SuccessMessage1', 'Record Created Successfully');
    } 
	if($_GET['q_mode'] == 'update')
    {
    $objSmarty->assign('SuccessMessage', ' Record Updated Successfully');
    } 
		if($_GET['q_mode'] == 'delete')
    {
    $objSmarty->assign('SuccessMessage', ' Record Deleted Successfully');
    } 
	if(isset($_GET['succs_msg_for_insert']))
{
	$objSmarty->assign('SuccessMessage', 'New User Added Successfully');
}

	if(isset($_GET['succs_msg_for_del']))
	 {
	  $objSmarty->assign('SuccessMessage1', 'Record Deleted Successfully');
	 }
	$objSmarty->assign('IncludeTpl', 'userEdit.tpl');
	//$objSmarty->assign('OverallSiteTitle', $config['SiteTitle'].' -::-WMS -::- Software');
	$objSmarty->assign('document-state','dynamic');  
	$objSmarty->assign('address',$config['SiteGlobalPath']);

 

	

              /*Display page*/
  $objSmarty->assign('HeaderTpl', 'header.tpl');
  $objSmarty->assign('FooterTpl', 'footer.tpl');  
  //$objSmarty->assign('LeftTpl', 'left.tpl'); 
 
  $objSmarty->display('pagetemplate.tpl');
?>