<?php
	/*	Class Function for Admin	*/
	class UserRoleReg extends MysqlFns
	{
	/* class constructor */
 function UserRoleReg(){
 $this->LDDisplayPath= $config['SiteGlobalPath']."class.UserRoleReg.php";
global $config;global $objSmarty,$config;
$tbl = $config['DBPrefix'];
  $this->MysqlFns();
  $this->Limit = 1000;
  $ussrol_id = base64_decode($_GET["role_id"]);
  /**************************************Role Id Auto Increment*********************************************************/
			$SelQuerys	= 'SELECT max(slNo) as last FROM `user_role_master` Limit 0,1';
			$RoleDetail	= $this->ExecuteQuery($SelQuerys, 'select');
			if($RoleDetail[0]['last']!="")
			{
			$RoleDetail[0]['slNo'] = stripslashes($RoleDetail[0]['last']);
			$r_id1 = preg_replace("/[^0-9\.]/", '', $RoleDetail[0]['role_id']);
			$r_id1= $r_id1 + 1;
			//$str = str_split($RoleDetail[0]['last'],2);//CUS
			$r_id = $r_id1;
			}
			else
			{
			$r_id="01";
			}
			$objSmarty->assign('r_id', $r_id);
}
	
	 
  
	 /*************************************************Insert Customer***************************************************************/
  function InsertRole($objArray="")
 { 
 
 global $objSmarty,$config,$_POST;
$tbl = $config['DBPrefix'];


			if(!$objArray['role_name']){
			
			$objSmarty->assign('ErrorMessage', 'FirstName should not be blank');
			return false;
			}/*elseif(!$objArray['category']){
			$objSmarty->assign('ErrorMessage', 'LastName should not be blank');
			return false;
			}*/
			$objSmarty->assign('role_id', $objArray['role_id']);
			if($objArray['role_id'] && $objArray['role_name']){
 $InsQuery = 'INSERT INTO `user_role_master`
 (`role_id`,
 `role_name`,
  `isActive`,
 `created_date`,
 `created_time`,
 `record_status`) 
 VALUES("'.trim(addslashes($objArray['role_id'])).'",
 "'.trim(addslashes($objArray['role_name'])).'",
  "'.trim(addslashes($objArray['checkVal'])).'",
 "'.trim(addslashes($objArray['createdDateTxt'])).'",
 "'.trim(addslashes($objArray['createdTimeTxt'])).'",
 "1")'; 
$this->ExecuteQuery($InsQuery, 'insert');
//Success Message
header('Location:userRoleList.php?'.'succs_msg_for_insert');
return true;
 }
}
 /*************************************************List Role/***************************************************************/
 function ListRole($objArray="")
 {global $objSmarty,$config,$_POST;
$tbl = $config['DBPrefix'];

			$SelQuery = 'SELECT * FROM `user_role_master` WHERE record_status="1" ';
			
			$listing_split = new MsplitPageResults($SelQuery, $this->Limit);
  if ( ($listing_split->number_of_rows > 0) )  
  		{
   $objSmarty->assign('Contact_List_LinkPage',$listing_split->display_count(TEXT_DISPLAY_NUMBER_OF_RESULT));
   $objSmarty->assign('Contact_List_PerPageNavigation',TEXT_RESULT_PAGE1 . ' ' . $listing_split->display_links($this->Limit, get_all_get_params(array('page', 'info', 'x', 'y')))); 
			$ListView = $this->ExecuteQuery($listing_split->sql_query, 'selectassoc');
		}
			
			//$ListView = $this->ExecuteQuery($SelQuery, "select");
			$objSmarty->assign('ListView', $ListView);
			return $ListView;
 }
 /********************************************************List from Role Master/*******************************************/
 
  function ListMaster()
 {  
 
// $ussrol_id = base64_decode($_GET["id"]); 
 global $objSmarty,$config;    
$tbl = $config['DBPrefix'];

		    $SelQuery = 'SELECT * FROM `user_user_role_master` WHERE record_status = "1" AND slNo="'.$_GET["role_id"].'"';
			$ListMas1 = $this->ExecuteQuery($SelQuery, "select");
			$objSmarty->assign('ListMas1', $ListMas1);
			return $ListMas1;

 }
 
  /**********************************************Delete Contact/*********************************************************************/
 function DeleteMaster($CatIdent)
 {global $objSmarty,$config;
$tbl = $config['DBPrefix'];
			$DelQuery = 'update `user_role_master` set `record_status` = 0 WHERE `role_id` ="'.$CatIdent.'"'; 
			$this->ExecuteQuery($DelQuery, 'update');
            header('Location:' .$_SERVER['PHP_SELF'].'?succs_msg_for_del');  

 }
 


 /*************************************************Edit Role/***************************************************************/
function EditRole($objArray="")
 {  

  
global $objSmarty,$config;
$tbl = $config['DBPrefix'];
//$role = base64_decode($_GET["id"]);
			if(!$objArray['role_name']){
			$objSmarty->assign('ErrorMessage', 'Name of the Role should not be blank');
			return false;
			}/*elseif((!$objArray['category'])){
			$objSmarty->assign('ErrorMessage', 'Category should not be blank');
			return false;
			}*/
			$objSmarty->assign('role_id', $objArray['role_id']);
			if($objArray['role_id'] && $objArray['role_name']){

 $UpQuery = 'UPDATE `user_role_master` SET 
`role_name` = "'.trim($objArray['role_name']).'", 
`isActive` = "'.trim($objArray['checkVal']).'", 
`created_date` = "'.trim($objArray['createdDateTxt']).'",
`created_time` = "'.trim($objArray['createdTimeTxt']).'",
`record_status` = "1" 
WHERE `role_id` ="'.$_GET["role_id"].'"'; 
$this->ExecuteQuery($UpQuery, 'update');

header('Location:userRoleList.php?'.'succs_msg_for_update');
return true;
}
}
 
}


?>

