<?php
/*	Class Function for Admin	*/
class login extends MysqlFns
{
	/* class constructor */
	function login()
	{
		global $objSmarty, $config;
		$this->LDDisplayPath = $config['SiteGlobalPath'] . "class.login.php";
		$tbl = $config['DBPrefix'];
		$this->MysqlFns();
		$this->Limit = 20;
		$ussrol_id = base64_decode($_GET["role_id"]);
		/**************************************Role Id Auto Increment*********************************************************/
		$SelQuerys	= 'SELECT max(user_id) as last FROM `user_master` Limit 0,1';
		$RoleDetail	= $this->ExecuteQuery($SelQuerys, 'select');
		if ($RoleDetail[0]['last'] != "") {
			$RoleDetail[0]['role_id'] = stripslashes($RoleDetail[0]['last']);
			$r_id1 = preg_replace("/[^0-9\.]/", '', $RoleDetail[0]['role_id']);
			$r_id1 = $r_id1 + 1;
			//$str = str_split($RoleDetail[0]['last'],2);//CUS
			$r_id = $r_id1;
		} else {
			$r_id = "01";
		}
		$objSmarty->assign('r_id', $r_id);
	}

	function chkPassword($objArray = '')
	{
		global $objSmarty;
		$SelQuery	= "SELECT * FROM `user_master` WHERE `username` = '" . $_SESSION['UserName'] . "'";
		$SelResultUser	= $this->ExecuteQuery($SelQuery, "select");
		$objSmarty->assign("SelResultUser", $SelResultUser);
	}

	function changeProfile($objArray)
	{
		//echo("am here");exit;
		// global $objSmarty,$_POST;

		global $objSmarty, $config, $_POST, $_FILES;
		//$tbl = $config['DBPrefix'];

		/*if(!$objArray['userLogo']){
$objSmarty->assign('ErrorMessage', 'User Image should not be blank');
return false;
}elseif(!$objArray['isActive']){
$objSmarty->assign('ErrorMessage', 'Is Active should not be blank');
return false;
}*/
		list($name, $format) = split("[.]", $_FILES['userLogo']['name'], 2);

		$uploadpath = $config['UserImageUpload'];
		if ($_FILES['userLogo']["name"] <> "") {
			//echo $_FILES['userLogo']["name"];exit;
			$errors     = array();
			$maxsize    = 728800;
			$acceptable = array(
				'image/jpeg', 'image/jpg', 'image/gif', 'image/png'
			);
			if (($_FILES['userLogo']['size'] >= $maxsize) || ($_FILES["userLogo"]["size"] == 0)) {
				//echo $_FILES['userLogo']["name"];exit;
				$errors2[] = ' User Image is too large. Image must be less than 2 MB';
			}

			if ((!in_array($_FILES['userLogo']['type'], $acceptable)) && (!empty($_FILES["userLogo"]["type"]))) { //echo"format";
				$errors3[] = 'Only PDF, JPG, JPEG, GIF and PNG types are accepted';
			}

			if (count($errors2)  === 0 && count($errors3)  === 0) {
				if ((!file_exists($config['UserImageUpload'] . $_FILES["userLogo"]["name"]))) {
					$f1 = explode(".", $_FILES['userLogo']['name']);
					$f1 = round(microtime(true)) . '.' . end($f1);
					if (move_uploaded_file($_FILES['userLogo']['tmp_name'], $uploadpath . $f1))
						$chmod = "0755";
					chmod($uploadpath . $f1, octdec($chmod));
					///chmod($uploadpath.$f1,"0777");

				} elseif ((file_exists($config['UserImageUpload'] . $_FILES["userLogo"]["name"]))) {
					$f1 = explode(".", $_FILES['userLogo']['name']);
					$newfilename = round(microtime(true)) . '.' . end($f1);
					if (move_uploaded_file($_FILES['userLogo']['tmp_name'], $uploadpath . $newfilename))
						$chmod = "0755";
					chmod($uploadpath . $newfilename, octdec($chmod));
					//	chmod($uploadpath.$newfilename,"0777");
					$f1 = $newfilename;
				}
			} else {
				if (is_array($errors2) || is_object($errors2)) {
					foreach ($errors2 as $error2) {
						$objSmarty->assign('ErrorMessage', $error2);
						return false;
					}
				}
				if (is_array($errors3) || is_object($errors3)) {
					foreach ($errors3 as $error3) {
						$objSmarty->assign('ErrorMessage', $error3);
						return false;
					}
				}
			}
		} else {
			//echo"file not uploaded"; exit;
			$f1 ="";
		}


		//  echo("am inside function");exit;

		// $UpQuery = "UPDATE `user_master` SET `password` = '".addslashes($_POST['new_password'])."' WHERE `username` ='". $_SESSION['UserName']."' "; 
		if ($_FILES['userLogo']["name"] <> "") 
		{
		 $UpQuery = 'UPDATE `user_master` SET `username` = "' . addslashes($_POST['username']) . '",  `user_group` = "' . addslashes($_POST['user_group']) . '", `mobile_no` = "' . addslashes($_POST['mobile_no']) . '",`email_id` = "' . addslashes($_POST['email_id']) . '",`password` = "' . addslashes($_POST['password']) . '",`user_image` = "' . $f1 . '" WHERE `user_id` = "' . $_SESSION['User_ID'] . '" ';
		$UpResult	= $this->ExecuteQuery($UpQuery, "update"); 

		}
		else{
			 $UpQuery = 'UPDATE `user_master` SET `username` = "' . addslashes($_POST['username']) . '",  `user_group` = "' . addslashes($_POST['user_group']) . '", `mobile_no` = "' . addslashes($_POST['mobile_no']) . '",`email_id` = "' . addslashes($_POST['email_id']) . '",`password` = "' . addslashes($_POST['password']) . '" WHERE `user_id` = "' . $_SESSION['User_ID'] . '" ';
		$UpResult	= $this->ExecuteQuery($UpQuery, "update"); 

		}
		if (count($errors2)  != 0 || count($errors3)  != 0) {
			header('Location:profile.php?em=ErrorMessage' . '&userId=' . $_GET['userId']);
		} else {

			header('Location:profile.php?sm=SuccessMessage' . '&userId=' . $_GET['userId']);
		}
		//$objSmarty->assign("SuccessMessage", "Password has been updated successfully");

	}
	/*************************************************List User Group/***************************************************************/
	function ListUserGroup($objArray)
	{
		global $objSmarty, $config;
		//$tbl = $config['DBPrefix'];
		$SelQuery = 'SELECT  * FROM `group_master` WHERE group_name !="Super Admin" AND record_status="1"';
		$ListGroup = $this->ExecuteQuery($SelQuery, "select");
		$objSmarty->assign('ListGroup', $ListGroup);
		return $ListGroup;
	}
	/*************************************************View User Detail***************************************************************/
	function UserEditView($objArray)
	{
		global $objSmarty, $config;
		$tbl = $config['DBPrefix'];
		if ($_GET['userId'] <> '') {
			// $sid = base64_decode($_GET['userId']);
			$sid = $_GET['userId'];
		} else {
			$sid = $_SESSION['User_ID'];
		}
		$SelQuery = 'SELECT * FROM `' . $tbl . 'user_master` WHERE user_id="' . $sid . '" AND record_status="1"';
		$ListEditView = $this->ExecuteQuery($SelQuery, "select");
		$objSmarty->assign('ListEditView', $ListEditView);
		return $ListEditView;
		//header('Location:' .$_SERVER['PHP_SELF'].'?userId='.$objArray['userId'].'&server_profile=opened succeed');
	}

	function ViewUser()
	{
		global $objSmarty;
		$SelQuery = 'SELECT * FROM user_master where email_id="' . $_SESSION['Email'] . '" and record_status="1" ';
		$ViewUser = $this->ExecuteQuery($SelQuery, "select");
		$objSmarty->assign('ViewUser', $ViewUser);
		return $ViewUser;
	}
	function AjaxUpdateEmail($objArray)
	{
		global $objSmarty, $config;
		$tbl = $config['DBPrefix'];
		 $UpQuery = 'UPDATE `user_master` SET `email_id`="' . trim($objArray['email_id']) . '" WHERE `username` = "' . $_SESSION['UserName'] . '"';
		
		$this->ExecuteQuery($UpQuery, "update");
	}

	function AjaxUpdateMobileNo($objArray)
	{
		global $objSmarty, $config;
		$tbl = $config['DBPrefix'];
		$UpQuery = 'UPDATE `user_master` SET `mobile_no`="' . trim($objArray['mobile_no']) . '" WHERE `username` = "' . $_SESSION['UserName'] . '"';
		$this->ExecuteQuery($UpQuery, "update");
	}
	function AjaxUpdatePassword($objArray)
	{
		global $objSmarty, $config;
		$tbl = $config['DBPrefix'];
		$UpQuery = 'UPDATE `user_master` SET `password`="' . trim($objArray['password']) . '" WHERE `username` = "' . $_SESSION['UserName'] . '"';
		$this->ExecuteQuery($UpQuery, "update");
	}
	function chkCustomerLogin($objArray)
	{
		//	print_r($_POST);
		global $objSmarty;
		if ($_POST["cid"] &&  $_POST["uid"] &&  $_POST["pword"]) {
			$Cusid	= $_POST["cid"];
			$Usrid	= $_POST["uid"];
			$Password	= $_POST["pword"];


			$SelQuery1	= "SELECT * FROM user_master WHERE BINARY `user_id` = '" . ($_POST["uid"]) . "' AND `password` = '" . ($_POST["pword"]) . "' AND customer_id ='" . ($_POST["cid"]) . "' LIMIT 0,1";
			$SelResult1	= $this->ExecuteQuery($SelQuery1, "select");
			if (!empty($SelResult1)) {
				$_SESSION['User_ID']	= $CustomerLogin	= $SelResult1[0]['user_id'];
				$_SESSION['USER_GROUP']	= $CustomerGroup	= $SelResult1[0]['user_group'];
				$_SESSION['USER_NAME']	= $UserName	= $SelResult1[0]['username'];
				$_SESSION['CUSTOMER_ID'] = $CustomerLogin	    = $SelResult1[0]['customer_id'];
				$_SESSION['CUSTOMER_NAME'] = $CustomerName	    = $SelResult1[0]['customer_name'];
				$_SESSION['PHONE'] = $CustomerPhone	    = $SelResult1[0]['phone'];
				$_SESSION['MOBILE'] = $CustomerMobile	    = $SelResult1[0]['mobile'];
				$_SESSION['EMAIL'] = $CustomerEmail	    = $SelResult1[0]['email_id'];
				$_SESSION['TYPE'] = $CustomerType	    = $SelResult1[0]['type'];
				$Gname	= $_SESSION['USER_GROUP'];
				$Uid	= $_SESSION['User_ID'];
				$Cid	= $_SESSION['CUSTOMER_ID'];
				//print_r($_SESSION['USER_GROUP']);
				//	session_register("User_ID");
				return true;
			} else {
				$objSmarty->assign('ErrorMessage', "Invalid User Name or Password !");
				return false;
			}
		}
	}
}
