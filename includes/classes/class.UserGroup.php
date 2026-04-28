<?php
#####Class For Adding User Group Management ######
class Usergroup extends MysqlFns{
/* class constructor */
function Usergroup(){
$this->LDDisplayPath= $config['SiteGlobalPath']."class.Usergroup.php";
global $config;
global $objSmarty,$config;
$tbl = $config['DBPrefix'];
$this->MysqlFns();
$this->Limit = 20;
$usrgroup_id = base64_decode($_GET["group_id"]);
 } 
 /*******************Check Duplicate User Group Name*******************************/
function ChkDuplicateUserGroup($groupname)
{
global $objSmarty,$config,$_POST;
$tbl = $config['DBPrefix'];
$SelQuery	= 'SELECT * FROM `group_master` WHERE `group_name` = "'.$groupname.'" AND record_status="1" Limit 0,1';
$GroupName = $this->ExecuteQuery($SelQuery, 'select');

if(!empty($GroupName) && is_array($GroupName))
	{	
  			 return false;
		}
		else
		{
			return true;
		}
		
		
 }
/*************************************************Insert Group/***************************************************************/
function InsertUserGroup($objArray="")
{
global $objSmarty,$config;
$tbl = $config['DBPrefix'];
if(!$objArray['group_name']){
$objSmarty->assign('ErrorMessage', 'Group Name should not be blank');
return false;
}
if($this->ChkDuplicateUserGroup(trim(addslashes($objArray['group_name'])))){
$InsQuery = 'INSERT INTO `group_master` (`group_name`) VALUES ("'.trim(addslashes($objArray['group_name'])).'")';
$this->ExecuteQuery($InsQuery, 'insert');

$SelQuery = 'SELECT * FROM `group_master` WHERE group_name="'.trim(addslashes($objArray['group_name'])).'" ';
$sView = $this->ExecuteQuery($SelQuery, "select");
$objSmarty->assign('sView', $sView);

$arrs = $objArray["dexam16"];
//print_r($arrs);	 
foreach($arrs as $key=>$value)
{
$SelQuery = 'SELECT * FROM `user_role_master` WHERE slNo="'.$value.'"';
$ListView = $this->ExecuteQuery($SelQuery, "select");
$objSmarty->assign('ListView', $ListView);

$InsQuery = 'INSERT INTO `group_mapping`(
 `group_id`,
 `group_name`,
 `role_id`,
 `role_name`,
 `record_status`)  
VALUES(
"'.$sView[0]['group_id'].'",
"'.$sView[0]['group_name'].'",
"'.$ListView[0]['slNo'].'",
"'.$ListView[0]['menuName'].'",
 "'.trim(addslashes($objArray['checkVal'])).'")';
$this->ExecuteQuery($InsQuery, 'insert');
}
header('Location:userGroupList.php?q_mode=insert&serverresponse=success');  
}
else{
//echo "records found";exit;
$objSmarty->assign('ErrorMessage', "User already exists");
}
}
/****************************************Update User Group*****************************************************************/
function UpdateUserGroup($objArray)
 {
   global $objSmarty,$_POST,$_GET;
$tbl = $config['DBPrefix'];
 $UpQuery = 'UPDATE `group_master` SET `group_name` = "'.trim($objArray['group_name']).'",`record_status`="'.trim($objArray['checkVal']).'"
									   WHERE `group_id` ="'.$_GET['groupId'].'"'; 
$this->ExecuteQuery($UpQuery, 'update');

$DelQuery = 'DELETE FROM `group_mapping` WHERE `group_id` ="'.$_GET['groupId'].'"';
$this->ExecuteQuery($DelQuery, 'delete');
$objSmarty->assign('SuccessMessage', 'Group Deleted Successfully');
	//print_r($objArray["dexam16"]);
$arrs = $objArray["dexam16"];

$SelQuery = 'select * from `group_master` where group_id="'.$_GET['groupId'].'"';
$sView = $this->ExecuteQuery($SelQuery, "select");
$objSmarty->assign('sView', $sView);
	 
foreach($arrs as $key=>$value)
{
 $SelQuery = 'SELECT * FROM `user_role_master` WHERE slNo="'.$value.'"';
$ListView = $this->ExecuteQuery($SelQuery, "select");
$objSmarty->assign('ListView', $ListView);

 $InsQuery = 'INSERT INTO `group_mapping`(
 `group_id`,
 `group_name`,
 `role_id`,
 `role_name`) 
VALUES(
"'.$sView[0]['group_id'].'",
"'.$sView[0]['group_name'].'",
"'.$ListView[0]['slNo'].'",
"'.$ListView[0]['menuName'].'")';
$this->ExecuteQuery($InsQuery, 'insert');
}	
header('Location:userGroupList.php?q_mode=update&serverresponse=success');  
}
 /*************************************************List Group/***************************************************************/
 function GetUserGroupCount()
 {
	global $objSmarty,$config;
	$SelQuery = 'SELECT  COUNT(*) AS UGCNT FROM `group_master` WHERE record_status = "1"';
	$usergroupCount=$this->ExecuteQuery($SelQuery, "select");
	$objSmarty->assign('usergroupCount', $usergroupCount);
}
function GetUserGroupList($objArray)
 {
	global $objSmarty,$config;
	$tbl = $config['DBPrefix'];
	
	$SelQuery = 'SELECT  * FROM `group_master` ORDER BY group_name ASC';
	$GroupList = $this->ExecuteQuery($SelQuery, "select");
	$objSmarty->assign('GroupList', $GroupList);//print_r($ListView);exit;
	return $GroupList;
 }	
/*************************************************Edit Group Page***************************************************************/
function GroupDetailview($objArray)
{
global $objSmarty,$config;
$tbl = $config['DBPrefix'];
$SelQuery = 'SELECT * FROM `group_master` WHERE group_id="'.$_GET['groupId'].'"';
$UserGroupEdit = $this->ExecuteQuery($SelQuery, "select");
$objSmarty->assign('UserGroupEdit', $UserGroupEdit);

//$SelQuery = 'SELECT * FROM `user_group_mapping` WHERE groupName="'.$_GET['groupId'].'" ORDER BY menuName' ;
$SelQuery = 'SELECT group_mapping.*,user_role_master.menuName, user_role_master.slNo FROM `group_mapping`,`user_role_master` WHERE group_mapping.group_id="'.$_GET['groupId'].'" AND group_mapping.role_id= user_role_master.slNo ORDER BY group_mapping.group_mapping_id' ;
$groupMapping		= $this->ExecuteQuery($SelQuery, "select");
$objSmarty->assign('groupMapping',$groupMapping);

$SelQuery1 = 'SELECT DISTINCT slNo,menuName FROM user_role_master where slNo not in(SELECT role_id FROM group_mapping where group_id="'.$_GET['groupId'].'") order by user_role_master.slNo';
$uRoleList = $this->ExecuteQuery($SelQuery1, 'selectassoc');
$objSmarty->assign('uRoleList',$uRoleList);

return $uRoleList;
}
   /*************************************************Add Roles To Group Reg Page***************************************************************/
function AddGroupRoles($objArray)
 {global $objSmarty,$config;
$tbl = $config['DBPrefix'];
$usrgroup_id = base64_decode($_GET["group_id"]);
			$SelQuery = 'SELECT * FROM `role_master` ';
			$ListRoles = $this->ExecuteQuery($SelQuery, "select");
			$objSmarty->assign('ListRoles', $ListRoles);
			return $ListRoles;
 }
/*************************************Delete/*******************************************************************
function DeleteID($CatIdent)
{
global $objSmarty,$config;
$tbl = $config['DBPrefix'];
$DelQuery = 'update `group_master` set `record_status` = 0 WHERE `group_id` ="'.$CatIdent.'"';
$this->ExecuteQuery($DelQuery, 'update');
header('Location:' .$_SERVER['PHP_SELF'].'?succs_msg_for_del');  
}*/

function DeleteID($id){
  global $objSmarty;
  
 			$SelQuery = 'SELECT * FROM `user_master`, `group_master` WHERE user_master.user_group=group_master.group_name AND group_master.group_id="'.$_GET['groupId'].'"';
			$ListUsers = $this->ExecuteQuery($SelQuery, "select");
			$ListUsersCnt = $this->ExecuteQuery($SelQuery, "numrows");
			if($ListUsersCnt<=0)
			{
 		$DelQuery = 'DELETE FROM `group_master` WHERE  group_id="'.$_GET['groupId'].'" ';
		$this->ExecuteQuery($DelQuery, 'update');
  
$cdate = date('Y-m-d');
$ctime = date('h:i:sa');
	
	/* For record delete log maintenance(written in text file) by shanmugakani*/
$data = "Action Done By:".$_SESSION['UserName'].','."Action:Delete".','."Table Name:group_master".','."Record ID:".$_GET['groupId'].','."Date:".$cdate.','."Time:".$ctime;
	
$fp = fopen('UpdateAndRemoveRecordDetails.txt', 'a');
fwrite($fp, $data);
fclose($fp);
		header('Location:userGroupList.php?q_mode=delete&result=success');
	 }
	 else
	 {
	 	header('Location:userGroupList.php?q_mode=delete&result=error&msg=userexists');
	 }
   	 //header('Location:' .$_SERVER['PHP_SELF'].'?succs_msg_for_del');

 }
  public function GetUserGroupTotalCount($objArray = '')
    {
        global $objSmarty;
         $SelQuery = 'SELECT COUNT(*) as USERTOTALCOUNT FROM `group_master`';
        $usertotalCount = $this->ExecuteQuery($SelQuery, 'select');
        $objSmarty->assign('usertotalCount', $usertotalCount);
    }	
 public function GetUserGroupActiveCount($objArray = '')
    {
        global $objSmarty;
     $SelQuery = 'SELECT COUNT(*) as USERACTIVECOUNT FROM `group_master` WHERE `record_status`="1"'; 
        $useractiveCount = $this->ExecuteQuery($SelQuery, 'select');
        $objSmarty->assign('useractiveCount', $useractiveCount);
    }	
 	
	
	public function GetUserGroupInActiveCount($objArray = '')
    {
        global $objSmarty;
     $SelQuery = 'SELECT COUNT(*) as USERINACTIVECOUNT FROM `group_master` WHERE `record_status`="0"'; 
        $userinactiveCount = $this->ExecuteQuery($SelQuery, 'select');
        $objSmarty->assign('userinactiveCount', $userinactiveCount);
    }

/************************************Roles/**************************************************************************************/
function RoleList($objArray="")
{
global $objSmarty,$config;
$tbl = $config['DBPrefix'];
$SelQuery = 'SELECT  * FROM `user_role_master` WHERE isActive = "1"';
$RoleList = $this->ExecuteQuery($SelQuery, "select");
$objSmarty->assign('RoleList', $RoleList);
return $RoleList;
}
}
?>


