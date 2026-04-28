<?php
#####Class For Adding Content Management ######
class Users extends MysqlFns{
 
 /* class constructor */
function Users(){
 $this->LDDisplayPath= $config['SiteGlobalPath']."class.Users.php";
  global $config;
  global $objSmarty;
  $this->MysqlFns();
  $this->Limit = 50;

   
}

function InsertUserContent($objArray)
 {
   global $objSmarty, $_POST;
  //  echo $_GET['type'];echo $objArray['userGroupTxt'];
 if(!$objArray['wuser_email']){
    $objSmarty->assign('ErrorMessage', 'Email Field should not be blank');
	return false;
   }
   elseif(!$objArray['employee_code']){
    $objSmarty->assign('ErrorMessage', 'Employee Code Field should not be blank');
	return false;
   }
   elseif(!$objArray['wuser_password']){
    $objSmarty->assign('ErrorMessage', 'Password Field should not be blank');
	return false;
   }
   elseif(!$objArray['warehouse_user_group']){
    $objSmarty->assign('ErrorMessage', 'userGroup should not be blank');
	return false;
   }
   elseif((!$objArray['wuser_mobile_no']) && (!$objArray['userPhoneNoTxt'])){
    $objSmarty->assign('ErrorMessage', 'Mobile or Phone Number should not be blank');
	return false;
   }
   elseif(!$objArray['wuser_designation']){
    $objSmarty->assign('ErrorMessage', 'Designation should not be blank');
	return false;
   }
   elseif(!$objArray['warehouse_employee_name']){
    $objSmarty->assign('ErrorMessage', 'Employee Name should not be blank');
	return false;
   }
   
   
     if($this->ChkDupUser(trim(addslashes($_POST['wuser_email'])),trim(addslashes($_POST['employee_code'])),trim(addslashes($_POST['wuser_mobile_no']))))
	 {
	 
  		//echo "no records";exit;
   $InsQuery = 'INSERT INTO `user_master`(`username`,
   												`password`,
												`employee_code`,
												`user_group`,
												`designation`,
												 `mobile_no`,
												  `email_id`,
												  `created_by`,
												  `record_status`) 
												  VALUES("'.trim(addslashes($objArray['warehouse_employee_name'])).'",
												  "'.trim(addslashes($objArray['wuser_password'])).'",
												    "'.trim(addslashes($objArray['employee_code'])).'",
												  "'.trim(addslashes($objArray['warehouse_user_group'])).'",
												  "'.trim(addslashes($objArray['wuser_designation'])).'",
												  "'.trim(addslashes($objArray['wuser_mobile_no'])).'",
												  "'.trim(addslashes($objArray['wuser_email'])).'",
												  "'.$_SESSION['UserName'].'",
												  "'.trim(addslashes($objArray['checkVal'])).'")';
    $this->ExecuteQuery($InsQuery, 'insert');
    header('Location:userList.php?q_mode=insert&message=success');

}
else{
//echo "records found";exit;
$objSmarty->assign('ErrorMessage', "User already exists");
}
} 
//*************************************************************************************************************************************************
function ChkDupUser($wuser_email,$wuser_mobile_no,$employee_code){
  global $objSmarty,$_POST;
  if(!empty($wuser_email) || !empty($wuser_mobile_no) || !empty($employee_code) )
  {
 $USelQuery	= 'SELECT * FROM `user_master` WHERE `email_id` = "'.$wuser_email.'" AND `mobile_no` = "'.$wuser_mobile_no.'" AND `employee_code` = "'.$employee_code.'" AND record_status="1" Limit 0,1';
 }
$UserName = $this->ExecuteQuery($USelQuery, 'select');
if(!empty($UserName) && is_array($UserName))
	{	
  			 return false;
		}
		else
		{
			return true;
		}
		
		
 }
 
 //*************************************************************************************************************************************************
function ChkDupEditUser($wuser_email,$wuser_mobile_no,$employee_code,$userId){
  global $objSmarty,$_POST;
  if(!empty($wuser_email) || !empty($wuser_mobile_no) || !empty($employee_code) )
  {
$USelQuery	= 'SELECT * FROM `user_master` WHERE `email_id` = "'.$wuser_email.'" AND `mobile_no` = "'.$wuser_mobile_no.'" AND `employee_code` = "'.$employee_code.'" AND `user_id` <> "'.$userId.'"  Limit 0,1';
 }
$UserName = $this->ExecuteQuery($USelQuery, 'select');
if(!empty($UserName) && is_array($UserName))
	{	
  			 return false;
		}
		else
		{
			return true;
		}
		
 }
  /************************************************************************ Edit the Customer Details*******************************************/
 function EditUser($objArray) {
   global $objSmarty,$_POST,$_GET;
     if($this->ChkDupEditUser(trim(addslashes($objArray['wuser_email'])),trim(addslashes($objArray['wuser_mobile_no'])),trim(addslashes($objArray['employee_code'])),trim(addslashes($_GET['userId'])))){

  $UpQuery = 'UPDATE `user_master` SET `username` = "'.trim($objArray['warehouse_employee_name']).'", `user_group` = "'.trim($objArray['warehouse_user_group']).'", `mobile_no` = "'.trim($objArray['wuser_mobile_no']).'", `employee_code` = "'.trim($objArray['employee_code']).'", `designation` = "'.trim($objArray['wuser_designation']).'",`email_id` = "'.trim($objArray['wuser_email']).'",`password` = "'.trim($objArray['wuser_password']).'",`record_status`="'.trim($objArray['checkVal']).'" WHERE `user_id` = "'.$_GET['userId'].'"';	 
 $this->ExecuteQuery($UpQuery, 'update');
   header('Location:userList.php?q_mode=update&message=success');
   }
   else{
$objSmarty->assign('ErrorMessage', "User already exists");
}
   }
   //,trim(addslashes($objArray['email_id'])),trim(addslashes($objArray['mobile_no']))
// **********************************************************************************************************************************************


function GetUserList()  {
		global $objSmarty;
		 if($_SESSION['USER_GROUP']=='Super Admin')
	     {
	       $SelQuery = "SELECT * FROM user_master ORDER BY username ASC";
	     }
	    
		 $UserList = $this->ExecuteQuery($SelQuery, 'select');
         $objSmarty->assign('UserList', $UserList);
	}	
	
function GetUserLimitDetail($objArray='')  {
		global $objSmarty;
	    $SelQuery = 'SELECT * FROM `user_master` WHERE company_id="'.$_GET['userId'].'"' ;
		$PageList		= $this->ExecuteQuery($SelQuery, "select");
        $objSmarty->assign('PageList', $PageList);
	}	
function GetUserDetails($objArray)  {
//echo("am here");exit;
		global $objSmarty;
		$SelQuery = 'SELECT `user_master`.* FROM `user_master` WHERE `user_id`="'.$_GET['userId'].'" ' ;
		$PageList2		= $this->ExecuteQuery($SelQuery, "select");
        $objSmarty->assign('PageList2', $PageList2);
	}
function GetUserProfile($objArray=''){
		global $objSmarty;
		$SelQuery = 'SELECT * FROM `user_master` WHERE username= "'.$_SESSION['UserName'].'"' ;
		$PageList		= $this->ExecuteQuery($SelQuery, "select");
        $objSmarty->assign('PageList', $PageList);
	}
function GetWarehouseList($objArray=''){
		global $objSmarty;
		if ($_SESSION['USER_GROUP'] == 'Company Admin' || $_SESSION['USER_GROUP'] == 'Company User' || $_SESSION['USER_GROUP'] == 'Accounts Admin' || $_SESSION['USER_GROUP'] == 'Accounts User')
		 {
			$SelQuery = 'SELECT * FROM `warehouse_master` WHERE record_status= "1" AND company_id="'.$_SESSION['CompanyId'].'"' ;
			$WarehouseList	= $this->ExecuteQuery($SelQuery, "select");
		}
		else if ($_SESSION['USER_GROUP'] == 'Super Admin')
		 {
		 	$SelQuery = 'SELECT * FROM `warehouse_master` WHERE record_status= "1" AND company_id<>0' ;
			$WarehouseList	= $this->ExecuteQuery($SelQuery, "select");
		}
        $objSmarty->assign('WarehouseList', $WarehouseList);
	}
function GetUpdateProfile($objArray=''){
		global $objSmarty, $_POST;
		//echo $_POST['userId'];exit;
		echo $UpQuery1 = 'UPDATE `user_master` SET `password` = "'.$_POST['new_password'].'" WHERE `user_id` = "'.$_POST['userId'].'"';
 		$this->ExecuteQuery($UpQuery1, 'update');
	 	header('Location:' .$_SERVER['PHP_SELF'].'?userId='.$objArray['userId'].'&server_profile=update succeed');	
	}
	

function UserGroupList($objArray='')  {
		 global $objSmarty;
		$SelQuery = 'SELECT * FROM `group_master` WHERE `record_status`="1" AND `group_name`<> "Super Admin"' ;
		$GroupList	= $this->ExecuteQuery($SelQuery, "select");
        $objSmarty->assign('GroupList', $GroupList);
	}	
	
 public function GetUserTotalCount($objArray = '')
    {
        global $objSmarty;
         $SelQuery = 'SELECT COUNT(*) as USERTOTALCOUNT FROM `user_master`';
        $usertotalCount = $this->ExecuteQuery($SelQuery, 'select');
        $objSmarty->assign('usertotalCount', $usertotalCount);
    }	
 public function GetUserActiveCount($objArray = '')
    {
        global $objSmarty;
     $SelQuery = 'SELECT COUNT(*) as USERACTIVECOUNT FROM `user_master` WHERE `record_status`="1"'; 
        $useractiveCount = $this->ExecuteQuery($SelQuery, 'select');
        $objSmarty->assign('useractiveCount', $useractiveCount);
    }	
 public function GetUserGroup($objArray = '')
    {
        global $objSmarty;
     $SelQuery = 'SELECT DISTINCT group_master FROM  group_name'; 
        $userinactiveCount = $this->ExecuteQuery($SelQuery, 'select');
        $objSmarty->assign('userinactiveCount', $userinactiveCount);
    }	
	
	public function GetUserInActiveCount($objArray = '')
    {
        global $objSmarty;
     $SelQuery = 'SELECT COUNT(*) as USERINACTIVECOUNT FROM `user_master` WHERE `record_status`="0"'; 
        $userinactiveCount = $this->ExecuteQuery($SelQuery, 'select');
        $objSmarty->assign('userinactiveCount', $userinactiveCount);
    }	
 
 function UpdateLogin($objArray)  {
		global $objSmarty;
		$UpQuery = 'UPDATE `user_master` SET login_status="inactive" WHERE `employee_code`="'.$_POST['employee_code'].'" ' ;
		$PageList2		= $this->ExecuteQuery($UpQuery, "update");
       	//echo json_encode($PageList2); exit;
		if($PageList2==1)
			{
			echo json_encode("Reset Success");
			}
			else if($PageList2==0)
			{
			echo json_encode("User Already in InActive Status");
			}
			else
			{
			echo json_encode("Reset Failed");
			}
	}
	
function DeleteID($userId){
  global $objSmarty;
  //echo $_GET['userId'];exit;
 $DelQuery = 'DELETE FROM `user_master` WHERE  user_id="'.$_GET['userId'].'" ';
  $this->ExecuteQuery($DelQuery, 'update');
  
$cdate = date('Y-m-d');
$ctime = date('h:i:sa');
	
	/* For record delete log maintenance(written in text file) by shanmugakani*/
$data = "Action Done By:".$_SESSION['UserName'].','."Action:Delete".','."Table Name:user_master".','."Record ID:".$_GET['userId'].','."Date:".$cdate.','."Time:".$ctime;
	
$fp = fopen('UpdateAndRemoveRecordDetails.txt', 'a');
fwrite($fp, $data);
fclose($fp);

	 
	 header('Location:userList.php?q_mode=delete');
   	 //header('Location:' .$_SERVER['PHP_SELF'].'?succs_msg_for_del');

 }

 /*******************************************************************************************Login User Roles list *********************************************/
  function RolesLists(){
 // echo("rolelist");exit;
	global $objSmarty;
	 $SelQuery1	= 'SELECT * FROM group_mapping WHERE `group_name` = "'.$_SESSION['USER_GROUP'].'" AND `record_status` <> 0 ORDER BY group_mapping_id';
	  $RList		= $this->ExecuteQuery($SelQuery1, "select");
		
  if(!empty($RList) && is_array($RList))
   foreach($RList as $key=>$value){
    $RList[$key]['role_id'] = stripslashes($RList[$key]['role_id']);
	$RList[$key]['role_name'] = stripslashes($RList[$key]['role_name']);
	$objSmarty->assign('RList', $RList);
  return $RList;
		} 
	}
	function GetUserCount()
 {
	global $objSmarty,$config;
	if($_SESSION['USER_GROUP'] == 'Super Admin')
{
	$SelQuery = 'SELECT  COUNT(*) AS UCNT FROM user_master,company_master, warehouse_master WHERE  company_master.company_id=user_master.company_id AND warehouse_master.warehouse_id=user_master.warehouse_id AND user_master.record_status = "1"';
	$userCount=$this->ExecuteQuery($SelQuery, "select");

}


	elseif($_SESSION['USER_GROUP'] == 'Company Admin')
{
	$SelQuery = 'SELECT  COUNT(*) AS UCNT FROM `user_master`,company_master, warehouse_master WHERE  company_master.company_id=user_master.company_id AND warehouse_master.warehouse_id=user_master.warehouse_id AND user_master.record_status = "1" AND user_master.company_id="'.$_SESSION['CompanyId'].'"';
	$userCount=$this->ExecuteQuery($SelQuery, "select");

}
	elseif($_SESSION['USER_GROUP'] == 'Company User')
	{
		$SelQuery = 'SELECT  COUNT(*) AS UCNT FROM `user_master`,company_master, warehouse_master WHERE  company_master.company_id=user_master.company_id AND warehouse_master.warehouse_id=user_master.warehouse_id AND  user_master.record_status = "1" AND user_master.company_id="'.$_SESSION['CompanyId'].'" ';
	$userCount=$this->ExecuteQuery($SelQuery, "select");


	}
	elseif($_SESSION['USER_GROUP'] == 'Warehouse Admin')
{
	$SelQuery = 'SELECT  COUNT(*) AS UCNT FROM `user_master` ,company_master, warehouse_master WHERE  company_master.company_id=user_master.company_id AND warehouse_master.warehouse_id=user_master.warehouse_id AND user_master.record_status = "1" AND user_master.company_id="'.$_SESSION['CompanyId'].'" AND user_master.warehouse_id="'.$_SESSION['WarehouseId'].'"	';
	$userCount=$this->ExecuteQuery($SelQuery, "select");

}
	$objSmarty->assign('userCount', $userCount);
}
	
 }
?>


