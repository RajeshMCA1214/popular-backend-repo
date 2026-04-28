<?php
//print_r($_SERVER);exit;
  	require('includes/common.php');
  	include_once $config['SiteClassPath']."class.Staff.php";
	require_once $config['SiteClassPath']."class.SelectLine.php";
	include_once $config['SiteClassPath']."class.split_page_results.php";
	
	$objStaff		= new Staff();
	$objLines		= new SelectLine();
	$objLines->ListLines();
	$objLines->ListShift();
	
	if(!isset($_SESSION['LineNo'])){ 	
	//echo "Hiii";exit;
		if($objStaff->chkLineLogin($_POST))
		{
			Redirect("batchSelection.php");
		  
	 	}
	  }
	  else if(!isset($_SESSION['LineNo'])){ 	
		 	Redirect("index.php");
		 }

	
	  if($_GET['session_expired'] == '1')
	 { 
   	 	$objSmarty->assign('ErrorMessage', 'Session Expired !');
     } 

  $objSmarty->assign('IncludeTpl', 'selectLine.tpl');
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