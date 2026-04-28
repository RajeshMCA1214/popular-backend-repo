<?php
#####Class For Adding Content Management ######
class BinMgmt extends MysqlFns
{

    /* class constructor */
    public function BinMgmt()
    {
        $this->LDDisplayPath = $config['SiteGlobalPath'] . "class.BinMgmt.php";
        global $config, $objSmarty;
        $this->MysqlFns();
        $this->Limit = 20;

        $ComList = "SELECT * FROM company_master WHERE record_status='1' AND Company_id='" . $_GET['companyId'] . "'";
        $ComSmart = $this->ExecuteQuery($ComList, "select");
        $objSmarty->assign('ComSmart', $ComSmart);

        $WareList = "SELECT * FROM warehouse_master WHERE record_status='1' AND warehouse_id='" . $_GET['warehouse_id'] . "'";
        $WareSmart = $this->ExecuteQuery($WareList, "select");
        $objSmarty->assign('WareSmart', $WareSmart);

    }

    /********************************Get Warehouse Count **************************************************************/
   

    public function GetPalletMasterList()
    {
        global $objSmarty, $_SESSION;
        $SelQuery5 = 'SELECT * FROM `pallet_master` WHERE record_status="1" ORDER BY bin_name';
        $PalletList = $this->ExecuteQuery($SelQuery5, "select");
        $objSmarty->assign('PalletList', $PalletList);
    }

    public function AddEditMasterDetails($objArray = "")
    {
        global $config, $objSmarty, $_POST;

/*echo $_POST['materialNameVal'];exit;
 */
        if ($_POST['materialNameVal'] != '') {
            echo $MatListQry = "SELECT * FROM `pallet_master` WHERE record_status='1' AND container_name LIKE  '%" . $_POST["materialNameVal"] . "%' ORDER BY bin_id DESC";
        } else {
            echo $MatListQry = "SELECT * FROM `pallet_master` WHERE record_status='1' AND container_name='' ORDER BY bin_id DESC";
        }
        $PatList = $this->ExecuteQuery($PatListQry, "select");
        $objSmarty->assign('PatList', $PatList);
        return $PatList;
    }

    public function ContainerList()
    {
        global $config, $objSmarty;

        $SelQuery2 = "SELECT pallet_master.* FROM `pallet_master` WHERE pallet_master.record_status='1' ORDER BY bin_type ASC";
        $PalletList = $this->ExecuteQuery($SelQuery2, 'select');
        $objSmarty->assign('PalletList', $PalletList);

    }

    public function GetBinEdit()
    {
        global $config, $objSmarty;

        $PatMaster = "SELECT pallet_master.* FROM `pallet_master`  WHERE record_status='1' AND bin_id='" . $_GET['bin_id'] . "'";
        $PatEdit = $this->ExecuteQuery($PatMaster, "select");
        $objSmarty->assign('PatEdit', $PatEdit);
        return $PatEdit;

    }

    public function GetContainerDetails()
    {
        global $config, $objSmarty;
        $PatMaster = "SELECT * FROM `pallet_master` WHERE company_id='" . $_GET['company_id'] . "' AND warehouseId='" . $_GET['warehouse_id'] . "' AND bin_id='" . $_GET['s'] . "'";
        $PatEdit = $this->ExecuteQuery($PatMaster, "select");
        $objSmarty->assign('PatEdit', $PatEdit);
        return $PatEdit;
    }

    public function AjaxGetMaterialDetails($objArray)
    {
        global $config, $objSmarty;
        $MatMaster = "SELECT pallet_master.*, pallet_master.bin_name, pallet_master.bin_id FROM `pallet_master`, `pallet_master` WHERE pallet_master.inward_bin_id=pallet_master.bin_id AND customer_part_code='" . $_GET['customer_part_code'] . "'";
        $MList = $this->ExecuteQuery($MatMaster, "select");
        foreach ($MList as $keys => $value) {
            echo $MList[$keys]["m_name"] . "_" . $MList[$keys]["hsncode"] . "_" . $MList[$keys]["purchased_price"] . "_" . $MList[$keys]["uom"] . "_" . $MList[$keys]["gst_per"] . "_" . $MList[$keys]["bin_name"] . "_" . $MList[$keys]["bin_id"] . "|$|";
        }

    }
    public function AjaxGetCustomerMaterialDetails($objArray)
    {
        global $config, $objSmarty;
        $MatMaster = "SELECT customer_part_code FROM `pallet_master` WHERE customer_id='" . $_POST['supplier_id'] . "'";
        $Materials = $this->ExecuteQuery($MatMaster, "selectassoc");
        //$Material = array();
        foreach ($Materials as $keys => $value) {
            //$Material[] = $Materials[$keys]["customer_part_code"];
            $mlist .= '<option value="' . $Materials[$keys]["customer_part_code"] . '">' . $Materials[$keys]["customer_part_code"] . '</option>';
        }

        echo json_encode($mlist);

    }
    public function GetCustomerMaterialDetails($objArray)
    {
        global $config, $objSmarty;

        $CusMaster = "SELECT supplier_customer_id FROM `gate_entry_master` WHERE grn_no='" . $_GET['GRN'] . "'";
        $Customers = $this->ExecuteQuery($CusMaster, "selectassoc");

        $MatMaster = "SELECT customer_part_code FROM `pallet_master` WHERE customer_id='" . $Customers[0]['supplier_customer_id'] . "'";
        $Materials = $this->ExecuteQuery($MatMaster, "select");
        $objSmarty->assign('Materials', $Materials);
        return $Materials;

    }

    public function CheckBin($PatName)
    {
        global $config, $objSmarty;

        $PatCheck = "SELECT bin_name FROM pallet_master WHERE record_status='1' AND bin_name='" . $PatName . "'";
        $PatCheckExe = $this->ExecuteQuery($PatCheck, "select");
        if (!empty($PatCheckExe) && is_array($PatCheckExe)) {
            return false;
        } else {
            return true;
        }

    }

    public function InsertBin($CatIns)
    {

        if (isset($_GET['companyId'])) {
            $cId = $_GET['companyId'];
        } else {
            $cId = $_SESSION['CompanyId'];
        }
        global $config, $objSmarty, $_POST, $_FILES;
        if ($this->CheckBin(trim(addslashes($CatIns['bin_name'])) == false)) {

            $InsCatMas = "INSERT INTO pallet_master(company_id,
														warehouse_id,
														supplier_customer_id,
														bin_type,
														bin_name,
														length,
														breadth,
														height,
														sqft,
														record_status)
											VALUES('" . $_SESSION['CompanyId'] . "',
													'" . $_SESSION['WarehouseId'] . "',
													'" . $CatIns['supplier_customer_id'] . "',
													'" . $CatIns['bin_type'] . "',
													'" . $CatIns['bin_name'] . "',
													'" . $CatIns['length'] . "',
													'" . $CatIns['breadth'] . "',
													'" . $CatIns['height'] . "',
													'" . $CatIns['sqft'] . "',
													'" . $CatIns['checkVal'] . "')";
            $this->ExecuteQuery($InsCatMas, "insert");
            $success = 'Created Successfully..!';
            header("Location:./binList.php?q_mode=insert&message=success");
        } else {
            $error = 'Already Exists..!';
            header("Location:./binAddEdit.php?warehouse_id=" . $_GET['warehouse_id'] . "&companyId=" . $cId . "&em=" . str_rot13($CatIns['bin_name']) . "&error=" . str_rot13($error));
        }
    }
    public function EditBin($CatIns)
    {

        if (isset($_GET['companyId'])) {
            $cId = $_GET['companyId'];
        } else {
            $cId = $_SESSION['CompanyId'];
        }
        global $config, $objSmarty, $_POST, $_FILES;
        $UpCatMas = "UPDATE pallet_master SET 	bin_type='" . $CatIns['bin_type'] . "',
												bin_name='" . $CatIns['bin_name'] . "',
												length='" . $CatIns['length'] . "',
												breadth='" . $CatIns['breadth'] . "',
												height='" . $CatIns['height'] . "',
												sqft='" . $CatIns['sqft'] . "',
												record_status='" . $CatIns['checkVal'] . "'
												WHERE bin_id='" . $_GET['bin_id'] . "'";
        $this->ExecuteQuery($UpCatMas, "update");
        $success = 'Updated Successfully..!';
        header("Location:./binList.php?q_mode=update&message=success");

        $cdate = date('Y-m-d');
        $ctime = date('h:i:sa');

        /* For record delete log maintenance(written in text file) by shanmugakani*/
        $data = PHP_EOL . "Action Done By:" . $_SESSION['UserName'] . ',' . "Action:Update" . ',' . "Table Name:pallet_master" . ',' . "Record ID:" . $_GET['MaterialId'] . ',' . "Date:" . $cdate . ',' . "Time:" . $ctime;

        $fp = fopen('RecordsLog.txt', 'a');
        fwrite($fp, $data);
        fclose($fp);
    }
    public function UploadExcel($objFiles)
    {

        global $objSmarty, $_POST, $config;
        $file = $objFiles['excel_csv']['tmp_name'];
        $handle = fopen($file, "r");

        while (($filesop = fgetcsv($handle, ",")) !== false) {
            //echo"am here2"; exit;
            $i++;
            if ($i == 1) {
                continue;
            }

            {
                $m_code = $filesop[0];
                $m_name = $filesop[1];
                $m_cat = $filesop[2];
                $m_option = $filesop[3];
                $m_weight = $filesop[4];
                $m_depth = $filesop[5];
                $m_width = $filesop[6];
                $m_height = $filesop[7];
                $moq = $filesop[8];
                $m_image = $filesop[9];
                $m_desc = $filesop[10];
                $price = $filesop[11];
                $datestamp = date('Y-m-d');

                if ($m_code != '') {
                    $sql_mas2 = "INSERT INTO pallet_master(
				companyId,
				created_by,
				warehouseId,
				m_cat,
				cat_option,
				m_name,
				m_code,
				m_width,
				m_height,
				m_depth,
				m_weight,
				price,
				doe,
				moq,
				description,
				status)
				VALUES('" . $_SESSION['CompanyId'] . "',
				'" . $_SESSION['UserName'] . "',
				'" . $_SESSION['WarehouseId'] . "',
				'" . $m_cat . "',
				'" . $m_option . "',
				'" . $m_name . "',
				'" . $m_code . "',
				'" . $m_width . "',
				'" . $m_height . "',
				'" . $m_depth . "',
				'" . $m_weight . "',
				'" . $price . "',
				'" . $datestamp . "',
				'" . $moq . "',
				'" . $m_desc . "',
				'1')";
                    $this->ExecuteQuery($sql_mas2, 'insert');
                }
            }
        }
        fclose($handle);
        header("Location:./materialList.php?warehouse_id=" . $_SESSION['WarehouseId'] . "&companyId=" . $_SESSION['CompanyId'] . "&c_type=upload");
    }

    public function DeleteMat($id)
    {
        global $config, $objSmarty;
        echo $DeleteId = "UPDATE pallet_master SET status='0' WHERE material_id='" . $id . "'";
        $this->ExecuteQuery($DeleteId, "update");
        //$success = 'Record Deleted Successfully..!';
        header("Location:./materialList.php?q_mode=delete");
    }

    public function GetCompanyId()
    {
        global $config, $objSmarty;
        $this->MysqlFns();
        $this->Limit = 20;

        if (isset($_GET['companyId'])) {
            $cId = $_GET['companyId'];
        } else {
            $cId = $_SESSION['CompanyId'];
        }
        $ComList = "SELECT * FROM company_master WHERE record_status='1' AND Company_id='" . $cId . "'";
        $ComSmart = $this->ExecuteQuery($ComList, "select");
        $objSmarty->assign('ComSmart', $ComSmart);

        $CusList = "SELECT * FROM customer_reg_master WHERE record_status='1' AND `customer_id`='" . $_SESSION['customer_id'] . "'";
        $CusSmart = $this->ExecuteQuery($CusList, "select");
        $objSmarty->assign('CusSmart', $CusSmart);

        $WareList = "SELECT * FROM warehouse_master WHERE record_status='1' AND warehouse_id='" . $_SESSION['WarehouseId'] . "'";
        $WareSmart = $this->ExecuteQuery($WareList, "select");
        $objSmarty->assign('WareSmart', $WareSmart);

    }
    function GetContainerCount()
 {
	global $objSmarty,$config;
	$SelQuery = 'SELECT  COUNT(*) AS ConCNT FROM `pallet_master` WHERE record_status = "1"';
	$palletCount=$this->ExecuteQuery($SelQuery, "select");
	$objSmarty->assign('palletCount', $palletCount);
}

    function RackList()
 {
	global $objSmarty,$config;
	$SelQuery = 'SELECT * FROM `rack_master` WHERE status = "1" OR status = "2"';
	$RackList=$this->ExecuteQuery($SelQuery, "select");
	$objSmarty->assign('RackList', $RackList);
}

 public function createAfterRack()
    {

      
        global $config, $objSmarty, $_POST, $_FILES;
    
            $createAfter = "INSERT INTO rack_master(rack_id,
														rack_location,
														status
                                                        )
											VALUES('" . $_POST['rack_id'] . "',
													'" . $_POST['rack_name'] . "',
													'" . $_POST['status'] . "'
													)";
            $this->ExecuteQuery($createAfter, "insert");
            $success = 'Rack Created Successfully..!';
            header("Location:./rackList.php?q_mode=insert&message=success");
        
    }

}
