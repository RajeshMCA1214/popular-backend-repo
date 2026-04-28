<?php
#####Class For Adding Content Management ######
class CompanyMgmt extends MysqlFns
{

    /* class constructor */
    public function CompanyMgmt()
    {
        $this->LDDisplayPath = $config['SiteGlobalPath'] . "class.CompanyMgmt.php";
        global $objSmarty, $config;
        $tbl = $config['DBPrefix'];

        $this->MysqlFns();
        $this->Limit = 20;

    }

    public function InsertCompany($objArray, $objFiles)
    {
        global $config, $objSmarty, $objFiles, $_FILES;
        $tbl = $config['DBPrefix']; //echo $objArray['companyName'];exit;
        if (!$objArray['companyName']) {
            $objSmarty->assign('ErrorMessage', 'Company Name should not be blank');
            return false;
        } elseif (!$objArray['companyCode']) {
            $objSmarty->assign('ErrorMessage', 'Company Code should not be blank');
            return false;
        } elseif (!$objArray['phone']) {
            $objSmarty->assign('ErrorMessage', 'Phone should not be blank');
            return false;
        } elseif (!$objArray['email']) {
            $objSmarty->assign('ErrorMessage', 'Email should not be blank');
            return false;
        } elseif (!$objArray['city']) {
            $objSmarty->assign('ErrorMessage', 'City should not be blank');
            return false;
        } elseif (!$objArray['pincode']) {
            $objSmarty->assign('ErrorMessage', 'Pincode should not be blank');
            return false;
        } elseif (!$objArray['state']) {
            $objSmarty->assign('ErrorMessage', 'State should not be blank');
            return false;
        }

        list($name, $format) = split("[.]", $_FILES['companyLogo']['name'], 2);
        $uploadpath = $config['CompanyLogoPath'];
        //echo $uploadpath."<br>";
        $imgPath = $config['SiteGlobalPath'] . 'images/CompanyLogo/';
        //echo $_FILES['companyLogo']["name"];
        if ($_FILES['companyLogo']["name"] != "") {

            if ((!file_exists($config['CompanyLogoPath'] . $_FILES["companyLogo"]["name"]))) {$f1 = $_FILES['companyLogo']['name'];

                if (move_uploaded_file($_FILES['companyLogo']['tmp_name'], $uploadpath . $f1)) {
                    chmod($uploadpath . $f1, "0755");
                }

                //    echo $f1."if"; exit;
            } elseif ((file_exists($config['CompanyLogoPath'] . $_FILES["companyLogo"]["name"]))) {

                $f4 = explode(".", $_FILES['companyLogo']['name']);

                $newfilename = round(microtime(true)) . '.' . end($f4);
                if (move_uploaded_file($_FILES['companyLogo']['tmp_name'], $uploadpath . $newfilename)) {
                    chmod($uploadpath . $newfilename, "0755");
                }

                $f1 = $newfilename;
            }
        }

        if ($objArray['companyCode']) {
            echo $InsQuery = 'INSERT INTO `company_master`(`company_name`,`company_code`,`warehouse_limit`,`user_limit`,`phone`,`phone2`,`mail_id`,`address`,`area`,`city`,`pincode`,`state`,`zone`,`pan_no`,`gst_no`,`company_logo`, `created_by`,`isActive`, `record_status`) VALUES("' . trim(addslashes($objArray['companyName'])) . '","' . trim(addslashes($objArray['companyCode'])) . '","' . trim(addslashes($objArray['warehouseLimit'])) . '","' . trim(addslashes($objArray['userLimit'])) . '","' . trim(addslashes($objArray['phone'])) . '","' . trim(addslashes($objArray['phone2'])) . '","' . trim(addslashes($objArray['email'])) . '","' . trim(addslashes($objArray['address'])) . '","' . trim(addslashes($objArray['area'])) . '","' . trim(addslashes($objArray['city'])) . '","' . trim(addslashes($objArray['pincode'])) . '","' . trim(addslashes($objArray['state'])) . '","' . trim(addslashes($objArray['zoneTxt'])) . '","' . trim(addslashes($objArray['panNo'])) . '","' . trim(addslashes($objArray['gstNo'])) . '","' . $f1 . '","' . trim(addslashes($objArray['createdBy'])) . '","' . trim(addslashes($objArray['checkVal'])) . '","1")';
            $this->ExecuteQuery($InsQuery, 'insert');

            header('Location:companyList.php?q_mode=insert&startLimit=0&endLimit=50&q_type=company');
        }
    }

    public function EditCompany($objArray, $objFiles)
    {

        global $config, $objSmarty, $objFiles, $_FILES;
        $tbl = $config['DBPrefix'];

        // $CusIdent=$_REQUEST['s_code'];
        $objSmarty->assign('Keyword', $this->Keyword);
        $objSmarty->assign('Operator', $this->Operator);
        $objSmarty->assign('Offset', $this->Offset);
        $objSmarty->assign('PerPage', $this->PerPage);

        if (!$objArray['companyName']) {
            $objSmarty->assign('ErrorMessage', 'Company name should not be blank');
            return false;
        } elseif (!$objArray['companyCode']) {
            $objSmarty->assign('ErrorMessage', 'Company Code should not be blank');
            return false;
        } elseif (!$objArray['pincode']) {
            $objSmarty->assign('ErrorMessage', 'Pincode should not be blank');
            return false;
        } elseif (!$objArray['state']) {
            $objSmarty->assign('ErrorMessage', 'State should not be blank');
            return false;
        }
        list($name, $format) = split("[.]", $_FILES['companyLogo']['name'], 2);
        $uploadpath = $config['CompanyLogoPath'];
        //echo $uploadpath."<br>";
        $imgPath = $config['SiteGlobalPath'] . 'images/CompanyLogo/';
        //echo $_FILES['companyLogo']["name"];

//    echo $_FILES['companyLogo']['name']; exit;
        if ($_FILES['companyLogo']["name"] != "") {
            if ((!file_exists($config['CompanyLogoPath'] . $_FILES["companyLogo"]["name"]))) {$f1 = $_FILES['companyLogo']['name'];
                if (move_uploaded_file($_FILES['companyLogo']['tmp_name'], $uploadpath . $f1)) {
                    chmod($uploadpath . $f1, "0755");
                }

                //echo $f1; exit;
            } elseif ((file_exists($config['CompanyLogoPath'] . $_FILES["companyLogo"]["name"]))) {
                $f4 = explode(".", $_FILES['companyLogo']['name']);
                $newfilename = round(microtime(true)) . '.' . end($f4);
                if (move_uploaded_file($_FILES['companyLogo']['tmp_name'], $uploadpath . $newfilename)) {
                    chmod($uploadpath . $newfilename, "0755");
                }

                $f1 = $newfilename;
                //echo $f1; exit;
            }
        }

        $imgName = $f1;
        //echo $imgName; exit;

        if ($imgName == "") {
            //echo $imgName."if"; exit;
            $filename = $_POST['companyLogo2'];
            $pathName = $_POST['imagePath'];
        } else {
            //echo $imgName."else"; exit;
            $filename = $f1;
            $pathName = $imgPath . $f1;
        }

        if ($objArray['companyName']) {

            $UpQuery = 'UPDATE `company_master` SET `company_name` = "' . trim($objArray['companyName']) . '",`company_code` = "' . trim($objArray['companyCode']) . '",`warehouse_limit` = "' . trim($objArray['warehouseLimit']) . '",`user_limit` = "' . trim($objArray['userLimit']) . '",`phone` = "' . trim($objArray['phone']) . '",`phone2` = "' . trim($objArray['phone2']) . '",`mail_id` = "' . trim($objArray['email']) . '",`address` = "' . trim($objArray['address']) . '",`area` = "' . trim($objArray['area']) . '",`city` = "' . trim($objArray['city']) . '",`pincode` = "' . trim($objArray['pincode']) . '", `state` = "' . trim($objArray['state']) . '", `zone` = "' . trim($objArray['zoneTxt']) . '", `pan_no` = "' . trim($objArray['panNo']) . '", `gst_no` = "' . trim($objArray['gstNo']) . '",`company_logo` = "' . $filename . '",`updated_by` = "' . trim($objArray['createdBy']) . '",`isActive` = "' . trim($objArray['checkVal']) . '", `record_status` = "1" WHERE `company_id` ="' . $_GET['companyId'] . '"';
            $this->ExecuteQuery($UpQuery, 'update');

            $cdate = date('Y-m-d');
            $ctime = date('h:i:sa');

/* For record update log maintenance(written in text file) by shanmugakani*/
            $data = "Action Done By:" . $_SESSION['UserName'] . ',' . "Action:Update" . ',' . "Table Name:company_master" . ',' . "Record ID:" . $_GET['company_id'] . ',' . "Date:" . $cdate . ',' . "Time:" . $ctime;

            $fp = fopen('UpdateAndRemoveRecordDetails.txt', 'a');
            fwrite($fp, $data);
            fclose($fp);

            header('Location:companyList.php?q_mode=update&startLimit=0&endLimit=50&q_mode=update');
        }
    }

    /* Validation for Static Pages */
    public function ChkDupliCust($c_id)
    {
        global $objSmarty;
        if (!empty($c_id)) {
            echo $c_id;
        }

        // $WhereClause    = ' AND `id` != '.$Ident;
        $SelQuery2 = 'SELECT * FROM `supplier_reg_master` WHERE `supplier_code` = "' . $c_id['cst_no'] . '" Limit 0,1';
        $CusDetail = $this->ExecuteQuery($SelQuery2, 'select');
        if (!empty($CusDetail) && is_array($CusDetail)) {
            return false;
        } else {
            return true;
        }

    }

/********************************Get Stale List**************************************************************/
    public function GetStateList()
    {
        global $objSmarty, $config, $_POST;
//$tbl = $config['DBPrefix'];
        $SelQuery = 'SELECT * FROM `state_list`';
        $stateDet = $this->ExecuteQuery($SelQuery, 'select');
        $objSmarty->assign('stateDet', $stateDet);
    }

    /* Delete the Static Page */
    public function DeleteID($id)
    {
        global $objSmarty;
        $UpQuery1 = 'update `company_master` set record_status ="0" WHERE `company_id`="' . $id . '"';
        $this->ExecuteQuery($UpQuery1, 'delete');

        $cdate = date('Y-m-d');
        $ctime = date('h:i:sa');

/* For record delete log maintenance(written in text file) by shanmugakani*/
        $data = "Action Done By:" . $_SESSION['UserName'] . ',' . "Action:Delete" . ',' . "Table Name:company_master" . ',' . "Record ID:" . $_GET['company_id'] . ',' . "Date:" . $cdate . ',' . "Time:" . $ctime;

        $fp = fopen('UpdateAndRemoveRecordDetails.txt', 'a');
        fwrite($fp, $data);
        fclose($fp);

        header('Location:companyList.php?q_mode=delete&startLimit=0&endLimit=50&q_mode=delete');
    }
    /*Roles list */

    public function RoleList()
    {
        global $objSmarty;
        $SelQuery1 = 'SELECT role_name FROM group_mapping WHERE `group_name` = "' . $_SESSION['USER_GROUP'] . '" ORDER BY sl_no';
        $RL = $this->ExecuteQuery($SelQuery1, "select");

        if (!empty($RL) && is_array($RL)) {
            foreach ($RL as $key => $value) {
                $RL[$key]['role_id'] = stripslashes($RL[$key]['role_id']);
                $RL[$key]['role_name'] = stripslashes($RL[$key]['role_name']);
                $objSmarty->assign('RList', $RL);
                return $RL;
            }
        }

    }

    public function GetCompanyDetails($objArray = '')
    {
        global $objSmarty;
        $SelQuery4 = 'SELECT * FROM `company_master` WHERE company_id ="' . $_GET['companyId'] . '" AND record_status="1"';
        $PageList2 = $this->ExecuteQuery($SelQuery4, "select");
        $objSmarty->assign('PageList2', $PageList2);
    }
    public function GetCompanyList($objArray)
    {
        global $objSmarty;
        //$test = $_SESSION['CompanyId'].$_SESSION['USER_GROUP'];
        //echo $test;
        $SelQuery5 = 'SELECT * FROM `company_master` WHERE record_status="1"';
        //$SelQuery5 = 'CALL sp_listMaster("'.$_GET["startLimit"].'", "'.$_GET["endLimit"].'","","","")' ;
        $listing_split = new MsplitPageResults($SelQuery5, $this->Limit);
        if (($listing_split->number_of_rows > 0)) {
            $objSmarty->assign('Contact_List_LinkPage', $listing_split->display_count(TEXT_DISPLAY_NUMBER_OF_RESULT));
            $objSmarty->assign('Contact_List_PerPageNavigation', TEXT_RESULT_PAGE1 . ' ' . $listing_split->display_links($this->Limit, get_all_get_params(array('page', 'info', 'x', 'y'))));
            $PageList = $this->ExecuteQuery($listing_split->sql_query, 'selectassoc');
        }
        $objSmarty->assign('PageList', $PageList);
    }

}
