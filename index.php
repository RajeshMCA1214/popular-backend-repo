<?php
//print_r($_SERVER);exit;
  	require('includes/common.php');
  	include_once $config['SiteClassPath']."class.Staff.php";
	require_once $config['SiteClassPath']."class.login.php";
	include_once $config['SiteClassPath']."class.split_page_results.php";
	
	$objStaff		= new Staff();
	
	if(isset($_SESSION['UserName']))
	{ 	
	 	 if($_SESSION['USER_GROUP'] =='Manager')
	  {
	 	 Redirect("dashboard-analytics.php");
	  }
	  else if($_SESSION['USER_GROUP'] =='Supervisor')
	  {
	 	 Redirect("dashboard.php");
	  } 
	 else if($_SESSION['USER_GROUP'] =='Manager')
	  {
	 	 Redirect("dashboard-analytics.php");
	  } 
	  }
	  else if(!isset($_SESSION['UserName']))
	  { 	 
		if($objStaff->chkStaffLogin($_POST))
		{
	 	 if($_SESSION['USER_GROUP'] =='Super Admin')
			  {
			   Redirect("dashboard-analytics.php");
			  }
			  else if($_SESSION['USER_GROUP'] =='Supervisor')
			  {
				 Redirect("dashboard.php");
			  } 
			   else if($_SESSION['USER_GROUP'] =='Manager')
			  {
	         	 Redirect("dashboard-analytics.php");
			  } 
		 }
		 }

	
	  if($_GET['session_expired'] == '1')
	 { 
   	 	$objSmarty->assign('ErrorMessage', 'Session Expired !');
     } 

  $objSmarty->assign('IncludeTpl', 'index.tpl');
  $objSmarty->assign('OverallSiteTitle', $config['SiteTitle'].' Galaxy Software - Cloud Software');
  $objSmarty->assign('robots','index,follow');
  $objSmarty->assign('key_word','');
  $objSmarty->assign('generator','');
  $objSmarty->assign('author','itsureshr@gmail.com');
  $objSmarty->assign('document-state','dynamic');
  

  
  
  /*Display page*/
 // $objSmarty->assign('HeaderTpl', 'header.tpl');
  //$objSmarty->assign('LeftTpl', 'left.tpl'); 
  //$objSmarty->assign('FooterTpl', 'footer.tpl');  
  $objSmarty->display('pagetemplate.tpl');
?>