<?php
#####Class For Adding Content Management ######GetPalletMasterList
class MaterialItem extends MysqlFns{
 
 /* class constructor */
 function MaterialItem()
 {	
	$this->LDDisplayPath= $config['SiteGlobalPath']."class.MaterialItem.php";
	global $config , $objSmarty;
	$this->MysqlFns();
	//$this->Limit = 100000;

 }

/***Index For Methods***/
/************CategoryList() **** 				List Material Catetgory Master****/
/************InsertCategory() **** 			`Insert Material Catetgory Master****/

/********************************Get Material Count **************************************************************/
function GetMaterialCount()
{  
global $objSmarty,$config,$_POST;
//$tbl = $config['DBPrefix']; 
			$SelQuery	= 'SELECT COUNT(*) as MCNT FROM `part_master`';
			$materialCount = $this->ExecuteQuery($SelQuery, 'select');
		  	$objSmarty->assign('materialCount', $materialCount);
}
 
/********************************Get Material Count **************************************************************/
function GetCustomersList($objArray="")
{  
global $objSmarty,$config,$_GET;
//$tbl = $config['DBPrefix']; 

			$SelQuery1	= 'SELECT  supplier_master.supplier_name, part_master.customer_id, part_master.customer_part_code FROM part_master, `supplier_master` WHERE part_master.material_id= "'.$_GET['MaterialId'].'" AND part_master.customer_id=supplier_master.customer_id LIMIT 0,1';
			$customerId = $this->ExecuteQuery($SelQuery1, 'select');
			
			$cName = substr($customerId[0]['supplier_name'], 0, 10);
			$SelQuery	= 'SELECT supplier_name, customer_id FROM `supplier_master` WHERE supplier_name LIKE "%'.$cName.'%" AND customer_id NOT IN (SELECT customer_id FROM material_customer_mapping WHERE material_code="'.$customerId[0]["customer_part_code"].'")';
			$customerList = $this->ExecuteQuery($SelQuery, 'select');
		  	$objSmarty->assign('customerList', $customerList);
}

/*************************************************Edit Group Page***************************************************************/
function GetMappingCustomers($objArray)
{
global $objSmarty,$config;
$tbl = $config['DBPrefix'];

$SelQuery = 'SELECT material_customer_mapping.customer_id, supplier_master.supplier_name FROM `material_customer_mapping`,`supplier_master` WHERE material_customer_mapping.customer_id=supplier_master.customer_id AND material_customer_mapping.material_code= (SELECT customer_part_code FROM part_master WHERE material_id="'.$_GET['MaterialId'].'")' ;
$Mapping		= $this->ExecuteQuery($SelQuery, "select");
$objSmarty->assign('Mapping',$Mapping);

}

function GetWarehouseList()  
	{
		global $objSmarty, $_SESSION;
		 //$SelQuery5 = 'CALL sp_listMaster("'.$_GET["startLimit"].'", "'.$_GET["endLimit"].'" ,"'.$_GET["q_type"].'","'.$_GET["companyId"].'","'.$_SESSION["WarehouseId"].'")' ;
		 if($_SESSION['USER_GROUP'] == 'Warehouse Admin' || $_SESSION['USER_GROUP'] == 'Warehouse User')
		 {
			$SelQuery5 = 'SELECT * FROM `warehouse_master` WHERE record_status="1" AND company_id="'.$_SESSION['CompanyId'].'" AND warehouse_id="'.$_SESSION['WarehouseId'].'" ORDER BY warehouse_name' ;
		 }
		 else if ($_SESSION['USER_GROUP'] == 'Company Admin')
		 {
			$SelQuery5 = 'SELECT * FROM `warehouse_master` WHERE record_status="1" AND company_id="'.$_SESSION['CompanyId'].'"  ORDER BY warehouse_name' ;
		 }
		$WarehouseList		= $this->ExecuteQuery($SelQuery5, "select");
        $objSmarty->assign('WarehouseList', $WarehouseList);
	}	
	

	function GetInwardContainer()  
	{
		global $objSmarty, $_SESSION;
		$SelQuery5 = 'SELECT * FROM `pallet_master` WHERE record_status="1" AND container_type="inward" ORDER BY container_name' ;
		$InwardPalletList		= $this->ExecuteQuery($SelQuery5, "select");
        $objSmarty->assign('InwardPalletList', $InwardPalletList);
	}	
	function GetOutwardContainer()  
	{
		global $objSmarty, $_SESSION;
		$SelQuery5 = 'SELECT * FROM `pallet_master` WHERE record_status="1" AND container_type="outward" ORDER BY container_name' ;
		$OutwardPalletList		= $this->ExecuteQuery($SelQuery5, "select");
        $objSmarty->assign('OutwardPalletList', $OutwardPalletList);
	}
	
	function GetUoMList()  
	{
		global $objSmarty, $_SESSION;
		$SelQuery5 = 'SELECT * FROM `uom_master` WHERE record_status="1" ORDER BY uom' ;
		$UoMList		= $this->ExecuteQuery($SelQuery5, "select");
        $objSmarty->assign('UoMList', $UoMList);
	}	
	

function CategoryList()
	{
	global $config , $objSmarty;
	
	$CatList ="CALL sp_listMaster('0','10','ListCategory','".$_SESSION['CompanyId']."','".$_SESSION['WarehouseId']."')";
	$CatSmart = $this->ExecuteQuery($CatList,"select");
	$objSmarty->assign('CatSmart', $CatSmart);
	}
	
	function AddEditMasterDetails($objArray="")
{
global $config , $objSmarty,$_POST;

echo $_POST['materialNameVal'];exit;
if($_POST['materialNameVal'] <> '')
{
echo $MatListQry ="SELECT * FROM `part_master` WHERE status='1' AND m_name LIKE  '%".$_POST["materialNameVal"]."%' ORDER BY material_id DESC";
}
else
{
echo $MatListQry ="SELECT * FROM `part_master` WHERE status='1' AND m_name='' ORDER BY material_id DESC";
}
$MatList = $this->ExecuteQuery($MatListQry,"select");
$objSmarty->assign('MatList', $MatList);
return $MatList;
}



function grpMaterialList($objArray="")
{
global $objSmarty,$config,$_POST;
$tbl = $config['DBPrefix'];
if($_GET['supplier_id'] <> '')
{
//$SelQuery1 = "SELECT * FROM `material_supplier_group_master` WHERE supplierId='".$_GET['supplier_id']."' AND status='1'";
$SelQuery1 = "SELECT part_master.m_name,part_master.m_code,part_master.cost_price,material_supplier_group_master.supplierId,material_supplier_group_master.MaterialId FROM `material_supplier_group_master`,part_master WHERE material_supplier_group_master.MaterialId=part_master.material_id AND supplierId='".$_GET['supplier_id']."' AND part_master.status='1' GROUP by material_supplier_group_master.MaterialId";
}
else
{
//$SelQuery1 = "SELECT * FROM `material_supplier_group_master` WHERE supplierId='".$objArray['supplierId']."' AND status='1'";
$SelQuery1 = "SELECT part_master.m_name,part_master.m_code,part_master.cost_price,material_supplier_group_master.supplierId,material_supplier_group_master.MaterialId FROM `material_supplier_group_master`,part_master WHERE material_supplier_group_master.MaterialId=part_master.material_id AND supplierId='".$objArray['supplierId']."' AND part_master.status='1' GROUP by material_supplier_group_master.MaterialId";
}
$grpMatList	= $this->ExecuteQuery($SelQuery1, 'select');
$objSmarty->assign('grpMatList', $grpMatList);
return $grpMatList;
}
function UpdateMaterialList($objArray="")
{
global $objSmarty,$config,$_POST;
$tbl = $config['DBPrefix'];
echo "i am in update";exit;
$SelQuery1 = "SELECT * FROM `part_master` WHERE m_code IN('".$objArray['item_id']."') AND status='1'";
$CusList2	= $this->ExecuteQuery($SelQuery1, 'select');

if(!empty($CusList2) && is_array($CusList2))
{
foreach($CusList2 as $key=>$value)
{
$InsQuery2 = 'INSERT INTO `material_supplier_group_master`(
`companyId`,
`warehouseId`,
`supplierId`,
`MaterialId`,
`materialName`,
`materialCode`,
`price`,
`status`
)
VALUES
(
"'.trim(addslashes($objArray['companyId'])).'",
"'.trim(addslashes($objArray['warehouseId'])).'",
"'.trim(addslashes($objArray['supplierId'])).'",
"'.$CusList2[$key]['sl_no'].'",
"'.$CusList2[$key]['m_name'].'",
"'.$CusList2[$key]['m_code'].'",
"'.$CusList2[$key]['cost_price'].'",
"1"
)';
$this->ExecuteQuery($InsQuery2, 'insert');
}
}
//$SelQuery1 = "SELECT * FROM `material_supplier_group_master` WHERE supplierId='".$objArray['supplierId']."' AND status='1'";
$SelQuery1 = "SELECT part_master.m_name,part_master.m_code,part_master.cost_price,material_supplier_group_master.supplierId,material_supplier_group_master.MaterialId FROM `material_supplier_group_master`,part_master WHERE material_supplier_group_master.MaterialId=part_master.material_id AND supplierId='".$objArray['supplierId']."' AND part_master.status='1' GROUP by material_supplier_group_master.MaterialId";

$grpMatList	= $this->ExecuteQuery($SelQuery1, 'select');
$objSmarty->assign('grpMatList', $grpMatList);
return $grpMatList;
}
function MaterialList()
	{
	global $config , $objSmarty;

	$SelQuery2 ="SELECT part_master.*,supplier_master.supplier_name FROM `part_master`, supplier_master WHERE supplier_master.customer_id=part_master.customer_id AND part_master.status='1' ORDER BY m_name ASC";
	$MatList	= $this->ExecuteQuery($SelQuery2, 'select');
	$objSmarty->assign('MatList', $MatList);

	}
		
	
	function SuppMaterialList()
	{
	global $config , $objSmarty;
	
	//$MatList ="SELECT * FROM `material_supplier_group_master` WHERE supplierId='".$_GET['supplier_id']."' AND status='1' ORDER BY slNo DESC";
	$MatList = "SELECT part_master.m_name,part_master.m_code,part_master.cost_price,material_supplier_group_master.supplierId,material_supplier_group_master.MaterialId,material_supplier_group_master.slNo,material_supplier_group_master.warehouseId,material_supplier_group_master.companyId FROM `material_supplier_group_master`,part_master WHERE material_supplier_group_master.MaterialId=part_master.material_id AND supplierId='".$_GET['supplier_id']."' AND part_master.status='1' GROUP by material_supplier_group_master.MaterialId";

	
	 $listing_split = new MsplitPageResults($MatList, $this->Limit);
  if ( ($listing_split->number_of_rows > 0) )  
  		{
   $objSmarty->assign('Contact_List_LinkPage',$listing_split->display_count(TEXT_DISPLAY_NUMBER_OF_RESULT));
   $objSmarty->assign('Contact_List_PerPageNavigation',TEXT_RESULT_PAGE1 . ' ' . $listing_split->display_links($this->Limit, get_all_get_params(array('page', 'info', 'x', 'y')))); 
			$MatSmart = $this->ExecuteQuery($listing_split->sql_query, 'selectassoc');
		}
	
	//$MatSmart = $this->ExecuteQuery($MatList,"select");
	$objSmarty->assign('MatSmart', $MatSmart);
	
	}
	
function GetVendorDetails($objArray='')  
	{
		global $objSmarty;
	  $SelQuery4 = 'SELECT * FROM `supplier_reg_master` WHERE sl_no ="'.$_GET['supplier_id'].'" AND record_status="1"' ; 
		$PageList2		= $this->ExecuteQuery($SelQuery4, "select");
        $objSmarty->assign('PageList2', $PageList2);
	}
function GetMaterialEdit()
	{
	global $config , $objSmarty;
	
	//echo $MatMaster ="SELECT part_master.*,pallet_master.container_name,pallet_master.container_id, supplier_master.supplier_name, supplier_master.customer_id FROM `part_master`, supplier_master,pallet_master WHERE pallet_master.container_id=part_master.inward_container_id AND material_id='".$_GET['MaterialId']."' AND supplier_master.customer_id=part_master.customer_id";  

	$MatMaster ="SELECT part_master.*, supplier_master.supplier_name, supplier_master.customer_id FROM `part_master`, supplier_master WHERE material_id='".$_GET['MaterialId']."' AND supplier_master.customer_id=part_master.customer_id"; 
	$MatEdit = $this->ExecuteQuery($MatMaster,"select");
	$objSmarty->assign('MatEdit', $MatEdit);	
	return $MatEdit;
	

	}	
function GetMaterialDetails()
	{
	global $config , $objSmarty;
	 $MatMaster ="SELECT * FROM `part_master` WHERE companyId='".$_GET['companyId']."' AND warehouseId='".$_GET['warehouse_id']."' AND material_id='".$_GET['s']."'"; 
	$MatEdit = $this->ExecuteQuery($MatMaster,"select");
	$objSmarty->assign('MatEdit', $MatEdit);	
	return $MatEdit;
	}
function AjaxGetMaterialDetails($objArray)
	{
	global $config, $objSmarty;
	$MatMaster ="SELECT part_master.*, pallet_master.container_name, pallet_master.container_id FROM `part_master`, `pallet_master` WHERE part_master.inward_container_id=pallet_master.container_id AND customer_part_code='".$_GET['customer_part_code']."'"; 
	$MList = $this->ExecuteQuery($MatMaster,"select");
	foreach($MList as $keys=>$value)
		{
         echo $MList[$keys]["m_name"]."_".$MList[$keys]["hsncode"]."_".$MList[$keys]["purchased_price"]."_".$MList[$keys]["uom"]."_".$MList[$keys]["gst_per"]."_".$MList[$keys]["container_name"]."_".$MList[$keys]["container_id"]."|$|";
		}

	}	

	function AjaxGetMaterialDetailsGateEntry($objArray)
	{
	global $config, $objSmarty;
	$MatMaster ="SELECT part_master.*, pallet_master.container_name, pallet_master.container_id FROM `part_master`, `pallet_master` WHERE part_master.inward_container_id=pallet_master.container_id AND material_id='".$_GET['customer_part_code']."'"; 
	$MList = $this->ExecuteQuery($MatMaster,"select");
	foreach($MList as $keys=>$value)
		{
         echo $MList[$keys]["m_name"]."_".$MList[$keys]["hsncode"]."_".$MList[$keys]["purchased_price"]."_".$MList[$keys]["uom"]."_".$MList[$keys]["gst_per"]."_".$MList[$keys]["container_name"]."_".$MList[$keys]["container_id"]."|$|";
		}

	}	

	function AjaxEndCusGetMaterialDetails($objArray='')
	{
	global $config, $objSmarty;
	$MatMaster ="SELECT part_master.*, pallet_master.container_name, pallet_master.container_id FROM `part_master`, `pallet_master` WHERE part_master.inward_container_id=pallet_master.container_id AND end_customer_part_code='".$_GET['customer_part_code']."'"; 
	$MList = $this->ExecuteQuery($MatMaster,"select");
	foreach($MList as $keys=>$value)
		{
			echo $MList[$keys]["m_name"]."_".$MList[$keys]["hsncode"]."_".$MList[$keys]["purchased_price"]."_".$MList[$keys]["uom"]."_".$MList[$keys]["gst_per"]."_".$MList[$keys]["container_name"]."_".$MList[$keys]["container_id"]."|$|";
		}
	

	}	


function AjaxGetCustomerMaterialDetails($objArray)
	{
	global $config, $objSmarty,$_POST;
	//echo json_encode("Hids");exit;
	$MatMaster ="SELECT customer_part_code as material_code, end_customer_part_code,part_master.material_id  FROM `part_master`, `material_customer_mapping` WHERE material_customer_mapping.customer_id='".$_POST['supplier_id']."' AND part_master.customer_part_code=material_customer_mapping.material_code AND part_master.status='1' ";
	$Materials = $this->ExecuteQuery($MatMaster,"selectassoc");
	//$Material = array();
	foreach($Materials as $keys=>$value)
		{
			//$Material[] = $Materials[$keys]["customer_part_code"];
			$mlist .='<option value="'.$Materials[$keys]["material_id"].'">'.$Materials[$keys]["material_code"].' - '.$Materials[$keys]["end_customer_part_code"].'</option>';
		}
  
		echo json_encode($mlist);

	}	

	
function GetCustomerMaterialDetails($objArray)
		{
		global $config, $objSmarty;

		$CusMaster ="SELECT supplier_customer_id FROM `gate_entry_master` WHERE grn_no='".$_GET['GRN']."'";
		$Customers = $this->ExecuteQuery($CusMaster,"selectassoc");

		$MatMaster ="SELECT material_code,end_customer_material_code AS end_customer_part_code,material_id FROM `material_customer_mapping` WHERE customer_id='".$Customers[0]['supplier_customer_id']."'  ";
		$Materials = $this->ExecuteQuery($MatMaster,"select");
		$objSmarty->assign('Materials', $Materials);
		return $Materials;

	}			
function CategoryOption()
	{
	global $config , $objSmarty;
	$CatOpt ="SELECT * FROM material_category WHERE Status='1' AND Company_id='".$_SESSION['CompanyId']."'AND isActive='1'";
	$OptSmart = $this->ExecuteQuery($CatOpt,"select");
	$objSmarty->assign('OptSmart', $OptSmart);
	return $OptSmart;
	}	
	
function EditCategory($id)
	{
	global $config , $objSmarty;
	
	 $EditCatList ="CALL sp_EditCategory('".$id."','".$com_id."','select')";
	$CatEdit = $this->ExecuteQuery($EditCatList,"select");
	$objSmarty->assign('CatEdit', $CatEdit);
	}
function CheckCategory($CatgName)	
	{
	global $config , $objSmarty;

	$CatCheck ="SELECT CategoryName FROM material_category WHERE Status='1' AND CategoryName='".$CatgName."'";
	$CatCheckExe = $this->ExecuteQuery($CatCheck,"select");
	if(!empty($CatCheckExe) && is_array($CatCheckExe))
	return false;
	else
	return true;
	}	
function CheckMaterial($MatName)	
	{
	global $config , $objSmarty;

	$MatCheck ="SELECT m_name FROM part_master WHERE status='1' AND m_name='".$MatName."'";
	$MatCheckExe = $this->ExecuteQuery($MatCheck,"select");
	if(!empty($MatCheckExe) && is_array($MatCheckExe))
		return false;
	else
		return true;
	}	
function InsertMaterial($CatIns)
	{
	if(isset($_GET['companyId'])){
    $cId = $_GET['companyId'];
	 }else{
	$cId = $_SESSION['CompanyId'];
	}
	global $config , $objSmarty,$_POST,$_FILES;
	if($this->CheckMaterial(trim(addslashes($CatIns['part_name']))==false))
			{
			
			$InsCatMas="INSERT INTO part_master(created_by,
														customer_id,
														m_name,
														customer_part_code,
														end_customer_part_code,
														inward_container_id,
														outward_container_id,
														m_weight,
														m_depth,
														m_width,
														m_height,
														purchased_price,
														mrp_price, 
														moq,
														uom,
														hsncode,
														gst_per,
														`description`) 
											VALUES('".$_SESSION['UserName']."',
													'".$CatIns['supplier_name']."',
													'".$CatIns['part_name']."',
													'".$CatIns['customer_part_no']."',
													'".$CatIns['endcustomer_part_no']."',
													'".$CatIns['inward_container_name']."',
													'".$CatIns['outward_container_name']."',													
													'".$CatIns['m_weight']."',
													'".$CatIns['m_depth']."',
													'".$CatIns['m_width']."',
													'".$CatIns['m_height']."',
													'".$CatIns['mat_price']."',
													'".$CatIns['mat_sell_price']."',
													'".$CatIns['moq']."',
													'".$CatIns['uom']."',
													'".$CatIns['hsncode']."',
													'".$CatIns['gst_per']."',
													'".$CatIns['mat_desc']."')";
			$this->ExecuteQuery($InsCatMas,"insert");
			$success = 'Created Successfully..!';
			
			$InsMapping="INSERT INTO material_customer_mapping(material_code,
														customer_id) 
											VALUES('".$CatIns['customer_part_no']."',
													'".$CatIns['supplier_name']."')";
			$this->ExecuteQuery($InsMapping,"insert");
			header("Location:./materialList.php?q_mode=insert&message=success");
			}
			else
			{
			$error = 'Already Exists..!';			
			header("Location:./materialAddEdit.php?&error=".str_rot13($error));
			}
		}
function EditMaterial($CatIns)
		{
		
		if(isset($_GET['companyId'])){
		$cId = $_GET['companyId'];
		 }else{
		$cId = $_SESSION['CompanyId'];
		}
		global $config , $objSmarty,$_POST,$_FILES;
		$UpCatMas="UPDATE part_master SET
												created_by='".$_SESSION['UserName']."',
												m_name='".$CatIns['part_name']."',
												customer_part_code='".$CatIns['customer_part_no']."',
												end_customer_part_code='".$CatIns['endcustomer_part_no']."',
												m_weight='".$CatIns['m_weight']."',
												m_depth='".$CatIns['m_depth']."',
												m_width='".$CatIns['m_width']."',
												m_height='".$CatIns['m_height']."',
												purchased_price='".$CatIns['mat_price']."',
												mrp_price='".$CatIns['mat_sell_price']."',
												moq='".$CatIns['moq']."',
												uom='".$CatIns['uom']."',
												hsncode='".$CatIns['hsncode']."',
												description='".$CatIns['mat_desc']."',
												gst_per='".$CatIns['gst_per']."',
												inward_container_id='".$CatIns['inward_container_name']."',
												outward_container_id='".$CatIns['outward_container_name']."'
												WHERE material_id='".$_GET['MaterialId']."'";  
		$this->ExecuteQuery($UpCatMas,"update");
		$UpMapping="UPDATE material_customer_mapping SET
												customer_id='".$CatIns['supplier_name']."'
												WHERE material_code='".$CatIns['customer_part_no']."'";  
		$this->ExecuteQuery($UpMapping,"update");
		
		$success = 'Updated Successfully..!';
		header("Location:./materialList.php?q_mode=update&message=success");
		
		$cdate = date('Y-m-d');
		$ctime = date('h:i:sa');
			
		/* For record delete log maintenance(written in text file) by shanmugakani*/
		$data = PHP_EOL."Action Done By:".$_SESSION['UserName'].','."Action:Update".','."Table Name:part_master".','."Record ID:".$_GET['MaterialId'].','."Date:".$cdate.','."Time:".$ctime;
			
		$fp = fopen('RecordsLog.txt', 'a');
		fwrite($fp, $data);
		fclose($fp);
			}		
			
function UpdateMapping($objArray="")
		{
			
		global $config , $objSmarty,$_POST;
		
		$MatCode ="SELECT material_id,end_customer_part_code,customer_part_code FROM part_master WHERE material_id='".$_GET['MaterialId']."'";
		$MatCodeRes = $this->ExecuteQuery($MatCode,"select");
	
		 $DeleteMapping="DELETE FROM material_customer_mapping WHERE material_code='".$MatCodeRes[0]['customer_part_code']."'";  
		$this->ExecuteQuery($DeleteMapping,"delete");
		
		
			$arrs = $objArray["dexam16"];
		//	print_r($arrs);	exit;
		
			foreach($arrs as $key=>$value)
			{
			if($value !== 'None')
			{
				$InsQuery = 'INSERT INTO `material_customer_mapping`(`material_code`, `customer_id`,material_id,end_customer_material_code,`user_id`) VALUES("'.$MatCodeRes[0]['customer_part_code'].'", "'.$value.'","'.$MatCodeRes[0]['material_id'].'","'.$MatCodeRes[0]['end_customer_part_code'].'","'.$_SESSION['User_ID'].'")';
			$this->ExecuteQuery($InsQuery, 'insert');

			}
			}
	//	echo " no input";exit;
		$success = 'Updated Successfully..!';
		header("Location:./materialView.php?MaterialId=".$_GET['MaterialId']."&q_mode=update&message=success");
		
			}	
function UploadExcel($objFiles)
	{
	
		global $objSmarty,$_POST,$config;
		$file = $objFiles['excel_csv']['tmp_name'];
		$handle = fopen($file, "r");
		
		while(($filesop = fgetcsv($handle, ",")) !== false)
			{
			//echo"am here2"; exit;
			 $i++;
			if($i==1) continue;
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
				
				if($m_code!='')
				{
			   $sql_mas2 = "INSERT INTO part_master(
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
				VALUES('".$_SESSION['CompanyId']."',
				'".$_SESSION['UserName']."',
				'".$_SESSION['WarehouseId']."',
				'".$m_cat."',
				'".$m_option."',
				'".$m_name."',
				'".$m_code."',
				'".$m_width."',
				'".$m_height."',
				'".$m_depth."',
				'".$m_weight."',
				'".$price."',		
				'".$datestamp."',
				'".$moq."',
				'".$m_desc."',
				'1')";  
				$this->ExecuteQuery($sql_mas2, 'insert');
				}
				}
		  }	
		  fclose($handle);
		  header("Location:./materialList.php?warehouse_id=".$_SESSION['WarehouseId']."&companyId=".$_SESSION['CompanyId']."&c_type=upload");
	}
function InsertCategory($CatIns)
	{
	global $config , $objSmarty,$_POST;
		if(isset($_POST['hdAction']))
		{
			if($this->CheckCategory($CatIns['Category_name'])==true)
			{
			$InsCatMas = "CALL sp_InsertCatergory('insert','".$_SESSION['CompanyId']."','".$CatIns['Category_name']."','".$_SESSION['UserName']."','','')";
			$this->ExecuteQuery($InsCatMas,"insert");
			$success = 'Inserted Successfully..!';
			header("Location:./MaterialCatergoryList.php?sm=".str_rot13($CatIns['Category_name'])."&companyId=".$_GET['companyId']."&status=".str_rot13($success));
			}
			else
			{
			$error = 'Already Exists..!';			
			header("Location:./MaterialCategoryAddEdit.php?companyId=".$_GET['companyId']."&em=".str_rot13($CatIns['Category_name'])."&companyId=".$_GET['companyId']."&error=".str_rot13($error));
			}
		}
		else
		{
			if($this->CheckCategory($CatIns['Category_name'])==true)
			{		
			$UpCatMas = "CALL sp_InsertCatergory('update','0','".$CatIns['Category_name']."','".$_SESSION['UserName']."','".$CatIns['Category_id']."','')";
			$this->ExecuteQuery($UpCatMas,"update");
			$success = 'Updated Successfully..!';
			
			$cdate = date('Y-m-d');
			$ctime = date('h:i:sa');
				
			/* For record update log maintenance(written in text file) by shanmugakani*/
			$data = "Action Done By:".$_SESSION['UserName'].','."Action:Update".','."Table Name:material_category".','."Record ID:".$CatIns['Category_id'].','."Date:".$cdate.','."Time:".$ctime;
				
			$fp = fopen('UpdateAndRemoveRecordDetails.txt', 'a');
			fwrite($fp, $data);
			fclose($fp);

			header("Location:./MaterialCatergoryList.php?companyId=".$_GET['companyId']."&sm=".str_rot13($CatIns['Category_name'])."&status=".str_rot13($success));
			}
			else
			{
			$error = 'Already Exists..!';			
			header("Location:./MaterialCategoryAddEdit.php?companyId=".$_GET['companyId']."&em=".str_rot13($CatIns['Category_name'])."&error=".str_rot13($error)."&mci=".$CatIns['Category_id']);
			}

		}
	}

function DeleteCat($id,$name,$companyId)
	{		
			global $config , $objSmarty;
			$DeleteId ="CALL sp_EditCategory('".$id."','".$_SESSION['UserName']."','update')";
			$this->ExecuteQuery($DeleteId,"update");
			$success = 'Deleted Successfully..!';
			
$cdate = date('Y-m-d');
$ctime = date('h:i:sa');
	
/* For record delete log maintenance(written in text file) by shanmugakani*/
$data = "Action Done By:".$_SESSION['UserName'].','."Action:Delete".','."Table Name:material_category".','."Record ID:".$id.','."Date:".$cdate.','."Time:".$ctime;
	
$fp = fopen('UpdateAndRemoveRecordDetails.txt', 'a');
fwrite($fp, $data);
fclose($fp);


			header("Location:./MaterialCatergoryList.php?companyId=".$_SESSION['CompanyId']."&sm=".str_rot13($name)."&status=".str_rot13($success));
	}
	
function DeleteMat($id)
	{
			global $config , $objSmarty;
			echo $DeleteId ="UPDATE part_master SET status='0' WHERE material_id='".$id."'"; 
			$this->ExecuteQuery($DeleteId,"update");
			//$success = 'Record Deleted Successfully..!';
			header("Location:./materialList.php?q_mode=delete");
	}
	
function DeleteSuppMat($sid,$suppid,$matid,$cid,$wid)
	{
			global $config , $objSmarty;
			 $DeleteId ="DELETE FROM material_supplier_group_master WHERE slNo='".$sid."' AND supplierId='".$suppid."' AND MaterialId='".$matid."' AND companyId='".$cid."'";
			$this->ExecuteQuery($DeleteId,"update");
			//$success = 'Record Deleted Successfully..!';
			header("Location:./supplierMaterialList.php?supplier_id=".$suppid.'&companyId='.$cid.'&q_mode='.delete);
	}
	
function GetCompanyId()
 {	
	global $config , $objSmarty;
	$this->MysqlFns();
	$this->Limit = 10000;
    
    if(isset($_GET['companyId'])){
    $cId = $_GET['companyId'];
	 }else{
	$cId = $_SESSION['CompanyId'];
	}
    $ComList ="SELECT * FROM company_master WHERE record_status='1' AND Company_id='".$cId."'";  
	$ComSmart = $this->ExecuteQuery($ComList,"select");
	$objSmarty->assign('ComSmart', $ComSmart);
	
	$CusList ="SELECT * FROM supplier_master WHERE record_status='1' AND `customer_id`='".$_SESSION['customer_id']."'";
	$CusSmart = $this->ExecuteQuery($CusList,"select");
	$objSmarty->assign('CusSmart', $CusSmart);
	
	$WareList ="SELECT * FROM warehouse_master WHERE record_status='1' AND warehouse_id='".$_SESSION['WarehouseId']."'";
	$WareSmart = $this->ExecuteQuery($WareList,"select");
	$objSmarty->assign('WareSmart', $WareSmart);

 }
	
}
?>


