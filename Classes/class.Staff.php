<?php
	/*	Class Function for Admin	*/
	class Staff extends MysqlFns
	{
	static $Gname,$Uid,$Cid; 
	/* class constructor */
	function Staff(){
	
		include_once "class.split_page_results.php";
	  	$this->MysqlFns();}

		  public function ViewUser()
		  {
			  global $objSmarty;
			  $SelQuery = 'SELECT * FROM user_master where email_id="' . $_SESSION['Email'] . '" and record_status="1" ';
			  $ViewUser = $this->ExecuteQuery($SelQuery, "select");
			  $objSmarty->assign('ViewUser', $ViewUser);
			  return $ViewUser;
		  }
	
	function chkSLogin($objArray){
		
		$this->ViewUser();
	  global $_SESSION;
	/*	$login_session_duration = 3600; 
		$current_time = time(); 
	  if(isset($_SESSION['loggedin_time']) || isset($_SESSION["UserName"])){  
		if(((time() - $_SESSION['loggedin_time']) > $login_session_duration)){ 
			Redirect("logout.php?session_expired=1");	
			//  echo "if";
		} 
		else
		{
			 // echo "else";exit;
			//  Redirect("logout.php?logout=true");	
			  return true;
		}
	    
	}
	else*/ if(!isset($_SESSION["UserName"]))
	{
		// echo "else hii";exit;
		 Redirect("index.php?logout=true");
		return false;
	}
}


function chkStaffLogin($objArray){
//print_r($_POST);
global $objSmarty;
  if ($_POST["email"] &&  $_POST["password"])
  {
	  $Login	= $_POST["email"];	
	  $Password	= $_POST["password"];

		 $SelQuery	= "SELECT * FROM user_master WHERE `email_id` = '".($_POST["email"])."' AND `password` = '" .($_POST["password"]). "' LIMIT 0,1";  
	  	$SelResult	= $this->ExecuteQuery($SelQuery, "select");
		
	  	 /*$SelQuery4	= "SELECT * FROM supplier_master WHERE `supplier_code` = '".($SelResult[0]["supplier_code"])."' AND `record_status` = '1'";  
	  	$SelResult4	= $this->ExecuteQuery($SelQuery4, "select");*/
	  
		
	 	if(!empty($SelResult)) {
		//session_destroy();

		session_start();
		
		$_SESSION['CompanyId']	 = $StaffLogin	= $SelResult[0]['company_id'];
		$_SESSION['WarehouseId'] = $StaffLogin	= $SelResult[0]['warehouse_id'];
		$_SESSION['User_ID']	= $StaffLogin	= $SelResult[0]['user_id'];
	    $_SESSION['USER_GROUP']	= $StaffGroup	= $SelResult[0]['user_group'];
		$_SESSION['DEPT']	= $StaffGroup	= $SelResult[0]['department'];
		$_SESSION['UserName']	= $StaffLogin	= $SelResult[0]['username'];
		$_SESSION['UserImage']	= $StaffLogin	= $SelResult[0]['logo_image'];
		$_SESSION['Mobile']	= $StaffLogin	= $SelResult[0]['mobile'];
		$_SESSION['Email']	= $StaffLogin	= $SelResult[0]['email_id'];
		$_SESSION['Password']	= $StaffLogin	= $SelResult[0]['password'];
		$_SESSION['Phone']	= $StaffLogin	= $SelResult[0]['phone'];
		/*$_SESSION['supplier_code']	= $StaffLogin	= $SelResult[0]['supplier_code'];*/
		$_SESSION['loggedin_time'] = time(); 
		$Gname	= $_SESSION['USER_GROUP'];
	
	//session_register("User_ID");
	/*User Login date and time details maintenance written in text file by shanmugakani*/	
$cdate = date('Y-m-d');
$ctime = date('h:i:sa');
	
    
$data = "User ID :".$SelResult[0]['user_id'].','."User Name:".$SelResult[0]['username'].','."Email:".$SelResult[0]['email_id'].','."User Group:".$SelResult[0]['user_group'].','."Date:".$cdate.','."Time:".$ctime;
	
$fp = fopen('userLoginDateTimeDetails.txt', 'a');
fwrite($fp, $data);
fclose($fp);

		return true;
	  		}
	  	else {
	    $objSmarty->assign('ErrorMessage', "Invalid User Email or Password !");
	//	$objSmarty->assign('ErrorMessage', 'Email should not be blank');
		return false;
	  }
	  }
	}

function chkLineLogin($objArray){
//print_r($_POST);
global $objSmarty;
  if ($_POST["line_no"] &&  $_POST["shift_no"])
  {
	  $LineNo	= $_POST["line_no"];	
	  $ShiftNo	= $_POST["shift_no"];

	$SelQuery	= "SELECT line_master.*, shift_master.*  FROM line_master, shift_master WHERE line_master.`Slno` = '".($_POST["line_no"])."' AND shift_master.`shift_no` = '" .($_POST["shift_no"]). "' LIMIT 0,1"; 
	  $SelResult	= $this->ExecuteQuery($SelQuery, "select");
	
	 	if(!empty($SelResult)) {
		session_start();
     	$_SESSION['LineNo']	= $SelResult[0]['line_no'];
		$_SESSION['LineName']= $SelResult[0]['line_name'];
		$_SESSION['MacId'] = $SelResult[0]['mac_id'];
	    $_SESSION['Ip']= $SelResult[0]['ip_address'];
		$_SESSION['PrintQR']= $SelResult[0]['print_qr'];
		$_SESSION['ScanQR']	= $SelResult[0]['scan_qr'];
		$_SESSION['ScanLaserQR'] = $SelResult[0]['scan_laser_qr'];
		$_SESSION['ShiftNo']= $SelResult[0]['shift_no'];
		$_SESSION['ShiftName']= $SelResult[0]['shift_name'];
		$_SESSION['loggedin_time'] = time(); 
		
$cdate = date('Y-m-d');
$ctime = date('h:i:sa');
	
    
$data = "Line No :".$SelResult[0]['line_no'].','."Line Name:".$SelResult[0]['line_name'].','."MacId:".$SelResult[0]['mac_id'].','."IP:".$SelResult[0]['ip_address'].','."Date:".$cdate.','."Time:".$ctime;
	
$fp = fopen('userLoginDateTimeDetails.txt', 'a');
fwrite($fp, $data);
fclose($fp);


		return true;
	  		}
	  	else {
	    $objSmarty->assign('ErrorMessage', "Invalid Line or Shift !");
	//	$objSmarty->assign('ErrorMessage', 'Email should not be blank');
		return false;
	  }
	  }
	}

	/******************************************************************************************************************/
	function CompanyDetails()
	{
	global $config,$objSmarty;
	$SelCompQuery = 'SELECT company_master.* FROM `company_master` WHERE  company_master.company_id="'.$_SESSION['CompanyId'].'" AND record_status="1"' ;
	$CompList		= $this->ExecuteQuery($SelCompQuery, "select");
    $objSmarty->assign('CompList', $CompList);
    
    
	}
	/*******************************************************************************************Login User Roles list *********************************************/
  function RolesLists(){
	global $objSmarty;
	
	
 
	 $SelQuery1	= 'SELECT * FROM group_mapping WHERE `group_name` = "'.$_SESSION['USER_GROUP'].'" AND `record_status` <> 0 ORDER BY group_mapping_id';
	 $RList		= $this->ExecuteQuery($SelQuery1, "select");
	 $objSmarty->assign('RList', $RList);
	// return $RList;
	
	$SelQuery2	= 'SELECT group_mapping.*,user_role_master.url,user_role_master.faIcon, user_role_master.menuName FROM group_mapping, user_role_master WHERE group_mapping.role_id=user_role_master.slNo AND user_role_master.menuType="Masters" AND `group_name` = "'.$_SESSION['USER_GROUP'].'" AND group_mapping.record_status <> 0 ORDER BY priority';
	 $MasterRolesList		= $this->ExecuteQuery($SelQuery2, "select");
	 $objSmarty->assign('MasterRolesList', $MasterRolesList);
	 
	  $SelQuery3	= 'SELECT group_mapping.*,user_role_master.url,user_role_master.faIcon, user_role_master.menuName FROM group_mapping, user_role_master WHERE group_mapping.role_id=user_role_master.slNo AND user_role_master.menuType="OutWard Process" AND `group_name` = "'.$_SESSION['USER_GROUP'].'" AND group_mapping.record_status <> 0 ORDER BY priority';
	 $OutWardProcessRoleList		= $this->ExecuteQuery($SelQuery3, "select");
	 $objSmarty->assign('OutWardProcessRoleList', $OutWardProcessRoleList);
	 
	 $SelQuery4	= 'SELECT group_mapping.*,user_role_master.url,user_role_master.faIcon, user_role_master.menuName FROM group_mapping, user_role_master WHERE group_mapping.role_id=user_role_master.slNo AND user_role_master.menuType="Pick List" AND `group_name` = "'.$_SESSION['USER_GROUP'].'" AND group_mapping.record_status <> 0 ORDER BY priority';
	 $PickRoleList		= $this->ExecuteQuery($SelQuery4, "select");
	 $objSmarty->assign('PickRoleList', $PickRoleList);
	 
	  $SelQuery6	= 'SELECT group_mapping.*,user_role_master.url,user_role_master.faIcon, user_role_master.menuName FROM group_mapping, user_role_master WHERE group_mapping.role_id=user_role_master.slNo AND user_role_master.menuType="Check List" AND `group_name` = "'.$_SESSION['USER_GROUP'].'" AND group_mapping.record_status <> 0 ORDER BY priority';
	 $CheckRoleList		= $this->ExecuteQuery($SelQuery6, "select");
	 $objSmarty->assign('CheckRoleList', $CheckRoleList);
	
	 $SelQuery5	= 'SELECT group_mapping.*,user_role_master.url,user_role_master.faIcon, user_role_master.menuName FROM group_mapping, user_role_master WHERE group_mapping.role_id=user_role_master.slNo AND user_role_master.menuType="Reports" AND `group_name` = "'.$_SESSION['USER_GROUP'].'" AND group_mapping.record_status <> 0 ORDER BY priority';
	 $ReportList		= $this->ExecuteQuery($SelQuery5, "select");
	 $objSmarty->assign('ReportList', $ReportList);


	// return $MasterRolesList;
	}

}
?>