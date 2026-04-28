<?php
#####Class For Adding Content Management ######
class Reports extends MysqlFns{
 /* class constructor */
 function Reports(){
	global $config;
 $this->LDDisplayPath= $config['SiteGlobalPath']."class.Reports.php";
   global $config,$objSmarty;
     $tbl = $config['DBPrefix'];
  $this->MysqlFns();
  $this->Limit = 50;
  }
/****************************************************Current Inventory Report*******************************************************************************/
	function CurrentInventoryReport()
	{
   global $config,$objSmarty;
   $cId = $_GET['x'];
   $wId = $_GET['y'];
 //$SelMaterialMaster = 'SELECT material_reg_master.customer_part_code,material_reg_master.companyId,material_reg_master.m_name, stock_location_master.material_code,COALESCE(SUM(stock_location_master.quantity),0) AS Val,COALESCE(group_concat(stock_location_master.location separator "~"),0) AS location FROM material_reg_master LEFT JOIN stock_location_master ON material_reg_master.customer_part_code = stock_location_master.material_code WHERE material_reg_master.companyId = "'.$cId.'" AND material_reg_master.warehouseId = "'.$wId.'" GROUP BY material_reg_master.customer_part_code ORDER BY material_reg_master.customer_part_code';
   $SelMaterialMaster = 'SELECT material_reg_master.customer_part_code,material_reg_master.companyId,material_reg_master.m_name, stock_transaction.material_code,COALESCE(SUM(stock_transaction.current_stock),0) AS Val,stock_transaction.stock_location AS location FROM material_reg_master LEFT JOIN stock_transaction ON material_reg_master.customer_part_code = stock_transaction.material_code  GROUP BY material_reg_master.customer_part_code ORDER BY material_reg_master.customer_part_code';
   $MaterialMasterRes = $this->ExecuteQuery($SelMaterialMaster,"select");
   $objSmarty->assign('MaterialMasterRes',$MaterialMasterRes);
	}
	function DailyInOutReport()
	{
	global $config,$objSmarty;
	if($_GET['d'] != '')
	{
		$fromDate = base64_decode($_GET['d']);
		$toDate = base64_decode($_GET['r']);
		$cId = base64_decode($_GET['x']);
		$wId = base64_decode($_GET['y']);
	}
	else
	{
		$fromDate = date("Y-m-d");
		$toDate = date("Y-m-d");
		$cId = $_GET['x'];
		$wId = $_GET['y'];
	}
	
	$SelMaterialTrans = 'SELECT material_reg_master.customer_part_code, stock_transaction.transaction_mode,material_reg_master.m_name, stock_transaction.material_code, DATE(stock_transaction.transaction_date) AS DOE,stock_transaction.current_stock AS Val,stock_transaction.inward_qty AS InQty,stock_transaction.outward_qty AS OutQty,COALESCE(group_concat(stock_transaction.stock_location separator "~"),0) AS location FROM material_reg_master,stock_transaction WHERE material_reg_master.customer_part_code=stock_transaction.material_code AND DATE(stock_transaction.transaction_date) BETWEEN "'.$fromDate.'" AND "'.$toDate.'"  AND stock_transaction.company_id = "'.$cId.'" AND stock_transaction.warehouse_id = "'.$wId.'" GROUP BY material_reg_master.customer_part_code ORDER BY stock_transaction.stock_trans_id DESC';
	$MaterialTransRes = $this->ExecuteQuery($SelMaterialTrans,"select");
	$objSmarty->assign('MaterialTransRes',$MaterialTransRes);
	}/****************************************************Pending PO Report*******************************************************************************/
	function PoPendingReport()
	{
	global $objSmarty,$_POST,$config;
	
	 $cId = $_GET['x'];
   $wId = $_GET['y'];
	$scode = $_GET['s'];
	$fdate = $_GET['d'];
	$tdate =$_GET['r'];
	/*if($fdate == '' && $tdate == '')
	{
	if($scode  == '')
	{
	$SelQuery = 'SELECT self_po_master.*,self_po_details.* FROM `self_po_master`,`self_po_details` WHERE self_po_master.company_id = "'.$cId.'" AND self_po_master.warehouse_id = "'.$wId.'" AND self_po_details.status="1" AND self_po_master.status="1" AND self_po_details.self_po_no= self_po_master.self_po_no AND self_po_master.g1_status="0" GROUP BY self_po_details.material_code,self_po_details.self_po_no ORDER BY self_po_master.self_po_no ' ;
	}
	else
	{
	$SelQuery = 'SELECT self_po_master.*,self_po_details.* FROM `self_po_master`,`self_po_details` WHERE self_po_master.company_id = "'.$cId.'" AND self_po_master.warehouse_id = "'.$wId.'" AND self_po_details.status="1" AND self_po_master.status="1" AND self_po_details.self_po_no= self_po_master.self_po_no AND self_po_master.g1_status="0"  AND self_po_master.supplier_code="'.$scode.'"  GROUP BY self_po_details.material_code,self_po_details.self_po_no ORDER BY self_po_master.self_po_no' ;
	}
	}
	elseif($fdate <> '' && $tdate <> '')
	{
	if($scode  == '')
	{
	$SelQuery = 'SELECT self_po_master.*,self_po_details.* FROM `self_po_master`,`inward_details` WHERE self_po_master.company_id = "'.$cId.'" AND self_po_master.warehouse_id = "'.$wId.'" AND self_po_details.status="1" AND self_po_master.status="1" AND self_po_details.self_po_no= inward_master.self_po_no AND self_po_master.g1_status="0" AND self_po_master.self_po_date between "'.$fdate.'" AND "'.$tdate.'" GROUP BY self_po_details.material_code,self_po_details.self_po_no ORDER BY self_po_master.self_po_no' ;
	}
	else
	{
	$SelQuery = 'SELECT self_po_master.*,self_po_details.* FROM `self_po_master`,`self_po_details` WHERE self_po_master.company_id = "'.$cId.'" AND self_po_master.warehouse_id = "'.$wId.'" AND self_po_details.status="1" AND self_po_master.status="1" AND self_po_details.inward_entry_id= self_po_master.inward_entry_id AND self_po_master.g1_status="0" AND self_po_master.supplier_code="'.$scode.'" AND self_po_master.self_po_date between "'.$fdate.'" AND "'.$tdate.'" GROUP BY self_po_details.material_code,self_po_details.self_po_no ORDER BY self_po_master.self_po_no ' ;
	}
	}*/
	
	if($fdate == '' && $tdate == '')
	{
	if($scode  == '')
	{
	$SelQuery = 'SELECT asn_master.*,asn_details.*,self_po_master.* FROM `asn_master`,`asn_details`,`self_po_master` WHERE asn_master.company_id = "'.$cId.'" AND asn_master.warehouse_id = "'.$wId.'" AND asn_details.status="1" AND asn_master.status="1" AND asn_details.asn_no= asn_master.asn_no AND asn_master.po_no= self_po_master.self_po_no AND asn_master.g1_status="0" GROUP BY asn_details.material_code,asn_details.asn_no ORDER BY asn_master.asn_no ' ;
	}
	else
	{
	$SelQuery = 'SELECT asn_master.*,asn_details.*,self_po_master.* FROM `asn_master`,`asn_details`,`self_po_master` WHERE asn_master.company_id = "'.$cId.'" AND asn_master.warehouse_id = "'.$wId.'" AND asn_details.status="1" AND asn_master.status="1" AND asn_details.asn_no= asn_master.asn_no AND asn_master.po_no= self_po_master.self_po_no AND asn_master.g1_status="0"  AND asn_master.supplier_code="'.$scode.'"  GROUP BY asn_details.material_code,asn_details.asn_no ORDER BY asn_master.asn_no' ;
	}
	}
	elseif($fdate <> '' && $tdate <> '')
	{
	if($scode  == '')
	{
	$SelQuery = 'SELECT asn_master.*,asn_details.*,self_po_master.* FROM `asn_master`,`asn_details`,`self_po_master` WHERE asn_master.company_id = "'.$cId.'" AND asn_master.warehouse_id = "'.$wId.'" AND asn_details.status="1" AND asn_master.status="1" AND asn_details.asn_no= asn_master.asn_no AND asn_master.po_no= self_po_master.self_po_no AND asn_master.g1_status="0" AND asn_master.asn_date between "'.$fdate.'" AND "'.$tdate.'" GROUP BY asn_details.material_code,asn_details.asn_no ORDER BY asn_master.asn_no' ;
	}
	else
	{
	$SelQuery = 'SELECT asn_master.*,asn_details.*,self_po_master.* FROM `asn_master`,`asn_details`,`self_po_master` WHERE asn_master.company_id = "'.$cId.'" AND asn_master.warehouse_id = "'.$wId.'" AND asn_details.status="1" AND asn_master.status="1" AND asn_details.asn_no= asn_master.asn_no AND asn_master.po_no= self_po_master.self_po_no AND asn_master.g1_status="0" AND asn_master.supplier_code="'.$scode.'" AND asn_master.asn_date between "'.$fdate.'" AND "'.$tdate.'" GROUP BY asn_details.material_code,asn_details.self_po_no ORDER BY asn_master.asn_no ' ;
	}
	}
	
	//echo $SelQuery;
	$PageList		= $this->ExecuteQuery($SelQuery, "select");
    $objSmarty->assign('PageList', $PageList);
		
	}
	function MaterialInOutReport()
	{
	global $config,$objSmarty;
	if($_GET['m']!='')
	{
		$m = base64_decode($_GET['m']);
		$cId = base64_decode($_GET['x']);
		$wId = $_GET['y'];
	$SelMaterial = 'SELECT material_reg_master.customer_part_code,material_reg_master.companyId,stock_transaction.transaction_mode,stock_transaction.transaction_mode_id,material_reg_master.m_name, stock_transaction.material_code, stock_transaction.transaction_date AS DOE,stock_transaction.stockInHand AS Val,stock_transaction.inward_qty AS InQty,stock_transaction.outward_qty AS OutQty,stock_transaction.stock_location AS location FROM material_reg_master,stock_transaction WHERE material_reg_master.customer_part_code=stock_transaction.material_code AND stock_transaction.company_id = "'.$cId.'" AND materialtransactionmaster.warehouse_id = "'.$wId.'" AND stock_transaction.material_code= "'.$m.'" ORDER BY stock_transaction.stock_trans_id DESC'; 			
	}
	else
	{
		$cId = $_GET['x'];
		$wId = $_GET['y'];
	$SelMaterial = 'SELECT material_reg_master.customer_part_code,material_reg_master.companyId,stock_transaction.transaction_mode,stock_transaction.transaction_mode_id,material_reg_master.m_name, stock_transaction.material_code, stock_transaction.transaction_date AS DOE,COALESCE(stock_transaction.current_stock,0) AS Val,stock_transaction.inward_qty AS InQty,stock_transaction.outward_qty AS OutQty,COALESCE(stock_transaction.stock_location,0) AS location FROM material_reg_master,stock_transaction WHERE material_reg_master.customer_part_code=stock_transaction.material_code AND stock_transaction.company_id = "'.$cId.'" AND stock_transaction.warehouse_id = "'.$wId.'" ORDER BY stock_transaction.stock_trans_id DESC';		
	}
	
//echo $SelMaterial;
	$MaterialRes = $this->ExecuteQuery($SelMaterial,"select");
	$objSmarty->assign('MaterialRes',$MaterialRes);
	}	
function MaterialInReport()
	{
	global $config,$objSmarty;
	if($_GET['m']!='')
	{
		$m = base64_decode($_GET['m']);
		$cId = base64_decode($_GET['x']);
		$wId = $_GET['y'];
	$SelMaterial = 'SELECT material_reg_master.customer_part_code,material_reg_master.companyId,materialtransactionmaster.transactionModeId,materialtransactionmaster.materialTransactionMode,material_reg_master.m_name, materialtransactionmaster.materialCode, materialtransactionmaster.materialTransactionDate AS DOE,materialtransactionmaster.stockInHand AS Val,materialtransactionmaster.materialInwardQty AS InQty,materialtransactionmaster.materialOutwardQty AS OutQty,materialtransactionmaster.stk_location AS location FROM material_reg_master,materialtransactionmaster WHERE material_reg_master.customer_part_code=materialtransactionmaster.materialCode AND materialtransactionmaster.company_id = "'.$cId.'" AND materialtransactionmaster.warehouse_id = "'.$wId.'" AND materialtransactionmaster.materialTransactionMode="Inward" AND materialtransactionmaster.materialCode= "'.$m.'" ORDER BY materialtransactionmaster.materialTransactionId DESC'; 			
	}
	else
	{
		$cId = $_GET['x'];
		$wId = $_GET['y'];
	$SelMaterial = 'SELECT material_reg_master.customer_part_code,material_reg_master.companyId,materialtransactionmaster.transactionModeId,materialtransactionmaster.materialTransactionMode,material_reg_master.m_name, materialtransactionmaster.materialCode, materialtransactionmaster.materialTransactionDate AS DOE,COALESCE(materialtransactionmaster.stockInHand,0) AS Val,COALESCE(materialtransactionmaster.stk_location,0) AS location FROM material_reg_master,materialtransactionmaster WHERE material_reg_master.customer_part_code=materialtransactionmaster.materialCode AND materialtransactionmaster.materialTransactionMode="Inward" AND materialtransactionmaster.company_id = "'.$cId.'" AND materialtransactionmaster.warehouse_id = "'.$wId.'" ORDER BY materialtransactionmaster.materialTransactionId DESC';		
	}
	

	$MaterialRes = $this->ExecuteQuery($SelMaterial,"select");
	$objSmarty->assign('MaterialRes',$MaterialRes);
	}
	function OutOfStockReport()
	{
	global $config,$objSmarty;
		$cId = $_GET['x'];
		$wId = $_GET['y'];	
	$SelOutOfStock = 'SELECT 
DATEDIFF(DATE(NOW()),DATE(stock_transaction.transaction_date)) AS nooflastdays, stock_transaction.transaction_date AS DOE,stock_transaction.current_stock, material_reg_master.customer_part_code,material_reg_master.m_name FROM material_reg_master,stock_transaction WHERE material_reg_master.customer_part_code=stock_transaction.material_code AND stock_transaction.company_id = "'.$cId.'" AND stock_transaction.warehouse_id = "'.$wId.'" AND stock_transaction.current_stock<="0" ORDER BY stock_transaction.stock_trans_id DESC';
	$OutOfStock = $this->ExecuteQuery($SelOutOfStock,"select");
	$objSmarty->assign('OutOfStock',$OutOfStock);
	}
	function SOOutOfStockReport()
	{
	global $config,$objSmarty;
		$cId = $_GET['x'];
		$wId = $_GET['y'];	
	$SelOutOfStock = 'SELECT 
DATEDIFF(DATE(NOW()), DATE(materialtransactionmaster.materialTransactionDate)) AS nooflastdays,so_quantity, materialtransactionmaster.materialTransactionDate AS DOE,materialtransactionmaster.stockInHand, so_details.material_code,so_details.material_name,so_master.customer_code ,so_master.customer_name,so_master.customer_po_date ,so_master.customer_po_no FROM so_master,so_details,materialtransactionmaster WHERE so_details.material_code=materialtransactionmaster.materialCode AND so_master.so_master_id=so_details.so_master_id AND materialtransactionmaster.company_id = "'.$cId.'" AND materialtransactionmaster.warehouse_id = "'.$wId.'" AND materialtransactionmaster.stockInHand<so_quantity ORDER BY materialtransactionmaster.materialTransactionId DESC';
	$SOOutOfStock = $this->ExecuteQuery($SelOutOfStock,"select");
	$objSmarty->assign('SOOutOfStock',$SOOutOfStock);
	}	
	function PackingListReport()
	{
	global $config,$objSmarty;
	if(isset($_GET['d']))
	{
		$fromDate = base64_decode($_GET['d']);
		$toDate = base64_decode($_GET['r']);
		$cId = base64_decode($_GET['x']);
		$wId = base64_decode($_GET['y']);
	}
	else
	{
		$fromDate = date("Y-m-d");
		$toDate = date("Y-m-d");
		$cId = $_GET['x'];
		$wId = $_GET['y'];
	}
	
	$SelPackingList = 'SELECT * FROM invoice_details WHERE invoice_details.company_id = "'.$cId.'" AND invoice_details.warehouse_id = "'.$wId.'" AND DATE(time_stamp)  BETWEEN "'.$fromDate.'" AND "'.$toDate.'" AND  invoice_details.pack_status = "1" ORDER BY invoice_details.invoice_details_id DESC';
	$PackingList = $this->ExecuteQuery($SelPackingList,"select");
	$objSmarty->assign('PackingList',$PackingList);
	}	
	function SalesReport()
	{
	global $config,$objSmarty;
	if(isset($_GET['d']))
	{
		$fromDate = base64_decode($_GET['d']);
		$toDate = base64_decode($_GET['r']);		
		$cId = base64_decode($_GET['x']);
		$wId = base64_decode($_GET['y']);
		$wId = base64_decode($_GET['y']);
		$Type = base64_decode($_GET['Type']);
If($Type=='CustomerWise')
	{	
$SelSalesReport = 'SELECT SUM(invoice_details.total) AS Val,DATE(invoice_details.time_stamp) AS Date,invoice_master.* FROM invoice_master,invoice_details WHERE invoice_details.company_id = "'.$cId.'" AND invoice_details.warehouse_id = "'.$wId.'" AND DATE(invoice_details.time_stamp)  BETWEEN "'.$fromDate.'" AND "'.$toDate.'"  AND invoice_details.invoice_no=invoice_master.invoice_no GROUP BY invoice_details.invoice_no ORDER BY invoice_details.invoice_details_id DESC';	
	
	}
else
	{
 $SelSalesReport = 'SELECT SUM(invoice_details.total) AS Val,DATE(time_stamp) AS Date FROM invoice_details WHERE invoice_details.company_id = "'.$cId.'" AND invoice_details.warehouse_id = "'.$wId.'" AND DATE(time_stamp)  BETWEEN "'.$fromDate.'" AND "'.$toDate.'" ORDER BY invoice_details.invoice_details_id DESC'; 
	}			
	}
	else
	{
		$fromDate = date("Y-m-d");
		$toDate = date("Y-m-d");
		$cId = $_GET['x'];
		$wId = $_GET['y'];
	$SelSalesReport = 'SELECT SUM(invoice_details.total) AS Val,DATE(time_stamp) AS Date FROM invoice_details WHERE invoice_details.company_id = "'.$cId.'" AND invoice_details.warehouse_id = "'.$wId.'" AND DATE(time_stamp)  BETWEEN "'.$fromDate.'" AND "'.$toDate.'" ORDER BY invoice_details.invoice_details_id DESC';
		
	}
	$SalesReport = $this->ExecuteQuery($SelSalesReport,"select");
	$objSmarty->assign('SalesReport',$SalesReport);
	}		
		
	function AjaxWarehouseName()
	{
		global $config,$objSmarty;
		$SelWarehouseName = 'SELECT warehouse_id,warehouse_name FROM warehouse_master WHERE company_id="'.trim($_POST['cId']).'"';
		$WarehouseName = $this->ExecuteQuery($SelWarehouseName,"select");
		echo json_encode($WarehouseName);
	}	
	
	function AjaxWarehouseAdmin()
	{
		global $config,$objSmarty;
		$SelWarehouseAdmin = 'SELECT warehouse_name FROM warehouse_master WHERE company_id="'.trim($_POST['cId2']).'" AND warehouse_id="'.trim($_POST['wareId']).'"';
		$WarehouseAdmin = $this->ExecuteQuery($SelWarehouseAdmin,"select");
		echo json_encode($WarehouseAdmin);
	}
	 
	function AjaxMaterialName()
	{
		global $config,$objSmarty;
	echo	$SelMaterialName = 'SELECT customer_part_code,m_name FROM material_reg_master WHERE companyId="'.trim($_POST['compId']).'"';
		$MaterialName = $this->ExecuteQuery($SelMaterialName,"select");
		echo json_encode($MaterialName);
	}
	function MaterialList()
 {
global $objSmarty,$config,$_POST;
$tbl = $config['DBPrefix'];

	 $SelQuery = 'SELECT * FROM `material_reg_master` WHERE companyId ="'.trim($_SESSION['CompanyId']).'" GROUP BY customer_part_code'; 
		 $LDList   = $this->ExecuteQuery($SelQuery, "select"); //print_r($LDList);
	$objSmarty->assign('LDList',$LDList);

}
function SupplierCustomerList($objArray="")
 {
    global $objSmarty,$config;

	
		$SelQuery = 'SELECT customer_id AS ID, customer_code AS CODE, customer_name AS NAME, customer_type FROM customer_reg_master WHERE (customer_type="Warehouse Customer" OR customer_type="Supplier" ) AND record_status=1';
	
		 $List		= $this->ExecuteQuery($SelQuery, "select");
		 $objSmarty->assign("List",$List);
}
function VehicleList()
 {
    global $objSmarty,$config;

	
		 $SelQuery = 'SELECT transportId AS ID, vehicle_no AS CODE FROM transport_master WHERE  record_status=1';
	
		 $VehicleList		= $this->ExecuteQuery($SelQuery, "select");
		 $objSmarty->assign("VehicleList",$VehicleList);
}


function CompanyDetails()
	{
	global $config,$objSmarty;
	$SelCompQuery =' SELECT company_id,company_code FROM `company_master` WHERE  company_id IN ("1","2")  ' ;
	$CompList		= $this->ExecuteQuery($SelCompQuery, "select");
    $objSmarty->assign('CompList', $CompList);
    
    
	}



	//--------------------------------


function SummaryStockDetails($objArray='')
	{
	global $config,$objSmarty,$_POST;
	
	//if(($_POST['warehoue_id']=="All") && $_POST['supplier_name'] =!"All") 

	if($_POST['supplier_name']=="All Customers")
	{
	$SelQuery = 'SELECT stock_transaction.*,customer_reg_master.customer_name FROM `stock_transaction`,customer_reg_master WHERE stock_transaction.transaction_date >="'.$_POST['From_Date'].'" AND stock_transaction.transaction_date <= "'.$_POST['To_Date'].'" AND stock_transaction.warehouse_id= "'.$_POST['warehouse_id'].'" AND stock_transaction.company_id= "'.$_POST['company_name'].'"  AND stock_transaction.supplier_customer_id=customer_reg_master.customer_id ' ; 
	$ValueList		= $this->ExecuteQuery($SelQuery, "select");
	}
	else{
	    $SelQuery = 'SELECT stock_transaction.*,customer_reg_master.customer_name FROM `stock_transaction`,customer_reg_master WHERE stock_transaction.transaction_date >="'.$_POST['From_Date'].'" AND stock_transaction.transaction_date <= "'.$_POST['To_Date'].'" AND stock_transaction.warehouse_id= "'.$_POST['warehouse_id'].'" AND stock_transaction.company_id= "'.$_POST['company_name'].'" AND stock_transaction.supplier_customer_id="'.$_POST['supplier_name'].'"  AND stock_transaction.supplier_customer_id=customer_reg_master.customer_id' ; 
		$ValueList		= $this->ExecuteQuery($SelQuery, "select");
	    
	}	
		
	
    $objSmarty->assign('ValueList', $ValueList);
    
    
	}

//------------------------------------------------------------------------------

function DateWiseStockReport($objArray='')
	{
	global $config,$objSmarty,$_POST;
	
	//if(($_POST['warehoue_id']=="All") && $_POST['supplier_name'] =!"All") 

	if($_POST['supplier_name']=="All Customers")
	{
	$SelQuery = 'SELECT stock_transaction_master.*,customer_reg_master.customer_name FROM `stock_transaction_master`,customer_reg_master WHERE stock_transaction_master.transaction_date >="'.$_POST['From_Date'].'" AND stock_transaction_master.transaction_date <= "'.$_POST['To_Date'].'" AND stock_transaction_master.warehouse_id= "'.$_POST['warehouse_id'].'" AND stock_transaction_master.company_id= "'.$_POST['company_name'].'"  AND stock_transaction_master.supplier_customer_id=customer_reg_master.customer_id ORDER BY transaction_date ASC' ; 
	$ValueList		= $this->ExecuteQuery($SelQuery, "select");
	}
	else{
	    $SelQuery = 'SELECT stock_transaction_master.*,customer_reg_master.customer_name FROM `stock_transaction_master`,customer_reg_master WHERE stock_transaction_master.transaction_date >="'.$_POST['From_Date'].'" AND stock_transaction_master.transaction_date <= "'.$_POST['To_Date'].'" AND stock_transaction_master.warehouse_id= "'.$_POST['warehouse_id'].'" AND stock_transaction_master.company_id= "'.$_POST['company_name'].'" AND stock_transaction_master.supplier_customer_id="'.$_POST['supplier_name'].'"  AND stock_transaction_master.supplier_customer_id=customer_reg_master.customer_id ORDER BY transaction_date ASC' ; 
		$ValueList		= $this->ExecuteQuery($SelQuery, "select");
	    
	}	
		
	
    $objSmarty->assign('ValueList', $ValueList);
    
    
	}
	//---------------------------------


	function GoodsInwardReport($objArray="")
	{
	global $config,$objSmarty,$_POST;
	
	
	if($_POST['supplier_name']=="All Customers") 
	{
		$SelQuery='SELECT gate_entry_details.grn_no AS GRNNo, DATE(gate_entry_master.gate_entry_datetime) AS GRNDate, gate_entry_master.invoice_no AS InvoiceNo , material_reg_master.customer_part_code AS MaterialCode, material_reg_master.m_name AS MaterialName, gate_entry_details.invoice_quantity AS InvoiceQty,customer_reg_master.customer_name AS SupCusName FROM material_reg_master,customer_reg_master, gate_entry_master,gate_entry_details,transport_master WHERE gate_entry_master.gate_entry_datetime >="'.$_POST['From_Date'].'" AND gate_entry_master.gate_entry_datetime <= "'.$_POST['To_Date'].'" AND gate_entry_master.warehouse_id= "'.$_POST['warehouse_id'].'" AND gate_entry_master.company_id = "'.$_POST['company_name'].'" AND gate_entry_details.grn_no=gate_entry_master.grn_no  AND  customer_reg_master.customer_id=gate_entry_details.supplier_customer_id AND material_reg_master.material_id=gate_entry_details.material_id AND gate_entry_master.warehouse_id=gate_entry_details.warehouse_id AND gate_entry_master.company_id=gate_entry_details.company_id GROUP BY gate_entry_details.sl_no ORDER BY gate_entry_details.sl_no DESC';
		$GoodsInwardList		= $this->ExecuteQuery($SelQuery, "select");
	}
	else
	{
		$SelQuery='SELECT gate_entry_details.grn_no AS GRNNo, DATE(gate_entry_master.gate_entry_datetime) AS GRNDate, gate_entry_master.invoice_no AS InvoiceNo , material_reg_master.customer_part_code AS MaterialCode, material_reg_master.m_name AS MaterialName, gate_entry_details.invoice_quantity AS InvoiceQty,customer_reg_master.customer_name AS SupCusName FROM material_reg_master,customer_reg_master, gate_entry_master,gate_entry_details,transport_master WHERE gate_entry_master.gate_entry_datetime >="'.$_POST['From_Date'].'" AND gate_entry_master.gate_entry_datetime <= "'.$_POST['To_Date'].'" AND gate_entry_master.warehouse_id= "'.$_POST['warehouse_id'].'" AND gate_entry_master.company_id = "'.$_POST['company_name'].'" AND gate_entry_details.supplier_customer_id="'.$_POST['supplier_name'].'" AND gate_entry_details.grn_no=gate_entry_master.grn_no  AND  customer_reg_master.customer_id=gate_entry_details.supplier_customer_id AND material_reg_master.material_id=gate_entry_details.material_id AND gate_entry_master.warehouse_id=gate_entry_details.warehouse_id AND gate_entry_master.company_id=gate_entry_details.company_id GROUP BY gate_entry_details.sl_no ORDER BY gate_entry_details.sl_no DESC';
		$GoodsInwardList		= $this->ExecuteQuery($SelQuery, "select");
	}
	


	
	
	
	$objSmarty->assign('GoodsInwardList', $GoodsInwardList);

	
    
        
	}
	

	//--------------------------------------


	function GoodsOutwardReport($objArray="")
{
	global $config,$objSmarty,$_POST;
	
	
	if($_POST['supplier_name']=="All Customers") 
	{

		$SelQuery='SELECT trip_master.trip_id AS ID, trip_master.trip_date AS TDate, transport_master.vehicle_no AS VNo, warehouse_master.warehouse_name AS WName,company_master.company_code AS CCode,customer_reg_master.customer_name AS CName, stock_master.material_name AS MName, trip_details.trip_qty AS TQty FROM trip_master, transport_master, warehouse_master, company_master,customer_reg_master, stock_master,trip_details WHERE trip_master.trip_date >="'.$_POST['From_Date'].'" AND trip_master.trip_date <= "'.$_POST['To_Date'].'" AND trip_master.warehouse_id= "'.$_POST['warehouse_id'].'" AND trip_master.company_id = "'.$_POST['company_name'].'" AND  trip_master.trip_id =trip_details.trip_detail_id AND transport_master.transportId= trip_master.vehicle_no AND company_master.company_id = trip_master.company_id AND  trip_master.warehouse_id=warehouse_master.warehouse_id AND trip_master.end_customer_id =customer_reg_master.customer_id GROUP BY trip_master.trip_id';
		$GoodsOutwardList = $this->ExecuteQuery($SelQuery, "select");
	}
	else
	{
		$SelQuery='SELECT trip_master.trip_id AS ID, trip_master.trip_date AS TDate, transport_master.vehicle_no AS VNo, warehouse_master.warehouse_name AS WName,company_master.company_code AS CCode,customer_reg_master.customer_name AS CName, stock_master.material_name AS MName, trip_details.trip_qty AS TQty FROM trip_master, transport_master, warehouse_master, company_master,customer_reg_master, stock_master,trip_details WHERE trip_master.trip_date >="'.$_POST['From_Date'].'" AND trip_master.trip_date <= "'.$_POST['To_Date'].'" AND trip_master.warehouse_id= "'.$_POST['warehouse_id'].'" AND trip_master.company_id = "'.$_POST['company_name'].'" AND trip_master.end_customer_id="'.$_POST['supplier_name'].'" AND trip_master.trip_id =trip_details.trip_detail_id AND transport_master.transportId= trip_master.vehicle_no AND company_master.company_id = trip_master.company_id AND  trip_master.warehouse_id=warehouse_master.warehouse_id AND trip_master.end_customer_id =customer_reg_master.customer_id GROUP BY trip_master.trip_id';
		$GoodsOutwardList = $this->ExecuteQuery($SelQuery, "select");
	}
	
	$objSmarty->assign('GoodsOutwardList', $GoodsOutwardList);


   

}
	

//----------------------------------------------


	function AjaxWarehouseDetails($objArray="")
	{
	global $config,$objSmarty,$_POST,$wlist;
	$SelCompQuery = 'SELECT warehouse_id,warehouse_name FROM `warehouse_master` WHERE company_id="'.$_POST['company_id'].'"' ; 
	$WarehouseList		= $this->ExecuteQuery($SelCompQuery, "select");
    foreach($WarehouseList as $keys=>$value)
		{
			//$Material[] = $Materials[$keys]["customer_part_code"];
			$wlist .='<option value="'.$WarehouseList[$keys]["warehouse_id"].'">'.$WarehouseList[$keys]["warehouse_name"].'</option>';
		}
  
		echo json_encode($wlist);
    
	}

	function WarehouseDetails()
	{
	global $config,$objSmarty,$_POST,$wlist;
	$SelCompQuery = 'SELECT warehouse_id,warehouse_name FROM `warehouse_master` WHERE company_id="'.$_SESSION['CompanyId'].'"' ; 
	$SWarehouseList		= $this->ExecuteQuery($SelCompQuery, "select");
    
  
	$objSmarty->assign('SWarehouseList', $SWarehouseList);
    
	}
	//-----------------------------------------------


	function GoodsShortageReport($objArray="")
{
	global $config,$objSmarty,$_POST;

	if($_POST['supplier_name']=="All Customers") 
	{
		$SelQuery = 'SELECT gate_entry_master.grn_no AS GRNNo, DATE(gate_entry_master.gate_entry_datetime) AS GRNDate, customer_reg_master.customer_name AS CName, customer_reg_master.customer_type AS CType, gate_entry_master.invoice_no AS InvoiceNo, gate_entry_details.material_code AS MaterialCode, gate_entry_details.material_name AS MaterialName, gate_entry_details.invoice_quantity AS InvoiceQty, gate_entry_details.shortage_qty AS SQty, gate_entry_details.po_no AS PoNo, warehouse_master.warehouse_name AS WName, company_master.company_code AS CCode FROM `gate_entry_details`, gate_entry_master, warehouse_master, company_master, customer_reg_master WHERE gate_entry_details.shortage_qty>"0" AND gate_entry_master.gate_entry_datetime >="'.$_POST['From_Date'].'" AND gate_entry_master.gate_entry_datetime <= "'.$_POST['To_Date'].'" AND gate_entry_master.warehouse_id= "'.$_POST['warehouse_id'].'" AND gate_entry_master.company_id = "'.$_POST['company_name'].'"  AND company_master.company_id =gate_entry_details.company_id AND warehouse_master.warehouse_id=gate_entry_details.warehouse_id  AND gate_entry_details.supplier_customer_id= customer_reg_master.customer_id AND gate_entry_master.grn_no=gate_entry_details.grn_no GROUP BY gate_entry_details.grn_no DESC ';

		$GoodsShortageList = $this->ExecuteQuery($SelQuery, "select");
	
	}
	else
	{
		$SelQuery = 'SELECT gate_entry_master.grn_no AS GRNNo, DATE(gate_entry_master.gate_entry_datetime) AS GRNDate, customer_reg_master.customer_name AS CName, customer_reg_master.customer_type AS CType, gate_entry_master.invoice_no AS InvoiceNo, gate_entry_details.material_code AS MaterialCode, gate_entry_details.material_name AS MaterialName, gate_entry_details.invoice_quantity AS InvoiceQty, gate_entry_details.shortage_qty AS SQty, gate_entry_details.po_no AS PoNo, warehouse_master.warehouse_name AS WName, company_master.company_code AS CCode FROM `gate_entry_details`, gate_entry_master, warehouse_master, company_master, customer_reg_master WHERE gate_entry_details.shortage_qty>"0" AND gate_entry_master.gate_entry_datetime >="'.$_POST['From_Date'].'" AND gate_entry_master.gate_entry_datetime <= "'.$_POST['To_Date'].'" AND gate_entry_master.warehouse_id= "'.$_POST['warehouse_id'].'" AND gate_entry_master.company_id = "'.$_POST['company_name'].'"  AND company_master.company_id =gate_entry_details.company_id AND warehouse_master.warehouse_id=gate_entry_details.warehouse_id  AND gate_entry_master.supplier_customer_id="'.$_POST['supplier_name'].'"  AND gate_entry_details.supplier_customer_id= customer_reg_master.customer_id AND gate_entry_master.grn_no=gate_entry_details.grn_no GROUP BY gate_entry_details.grn_no DESC ';

		$GoodsShortageList = $this->ExecuteQuery($SelQuery, "select");	
		
	}
	
    $objSmarty->assign('GoodsShortageList', $GoodsShortageList);
}

//---------------------------------------------

function GoodsRejectionReport($objArray="")
	{
	global $config,$objSmarty,$_POST;

	if($_POST['supplier_name']=="All Customers") 
	{
		$SelQuery = 'SELECT gate_entry_master.grn_no AS GRNNo, DATE(gate_entry_master.gate_entry_datetime) AS GRNDate, customer_reg_master.customer_name AS CName, customer_reg_master.customer_type AS CType, gate_entry_master.invoice_no AS InvoiceNo, gate_entry_details.material_code AS MaterialCode, gate_entry_details.material_name AS MaterialName, gate_entry_details.invoice_quantity AS InvoiceQty, gate_entry_details.rejection_qty AS RQty, gate_entry_details.po_no AS PoNo, warehouse_master.warehouse_name AS WName, company_master.company_code AS CCode FROM `gate_entry_details`, gate_entry_master, warehouse_master, company_master, customer_reg_master WHERE gate_entry_details.rejection_qty>"0" AND gate_entry_master.gate_entry_datetime >="'.$_POST['From_Date'].'" AND gate_entry_master.gate_entry_datetime <= "'.$_POST['To_Date'].'" AND gate_entry_master.warehouse_id= "'.$_POST['warehouse_id'].'" AND gate_entry_master.company_id = "'.$_POST['company_name'].'"  AND company_master.company_id =gate_entry_details.company_id AND warehouse_master.warehouse_id=gate_entry_details.warehouse_id  AND gate_entry_details.supplier_customer_id= customer_reg_master.customer_id AND gate_entry_master.grn_no=gate_entry_details.grn_no GROUP BY gate_entry_details.grn_no DESC ';
	$GoodsRejectionList = $this->ExecuteQuery($SelQuery, "select");
	}
	else
	{
		$SelQuery = 'SELECT gate_entry_master.grn_no AS GRNNo, DATE(gate_entry_master.gate_entry_datetime) AS GRNDate, customer_reg_master.customer_name AS CName, customer_reg_master.customer_type AS CType, gate_entry_master.invoice_no AS InvoiceNo, gate_entry_details.material_code AS MaterialCode, gate_entry_details.material_name AS MaterialName, gate_entry_details.invoice_quantity AS InvoiceQty, gate_entry_details.rejection_qty AS RQty, gate_entry_details.po_no AS PoNo, warehouse_master.warehouse_name AS WName, company_master.company_code AS CCode FROM `gate_entry_details`, gate_entry_master, warehouse_master, company_master, customer_reg_master WHERE gate_entry_details.rejection_qty>"0" AND gate_entry_master.gate_entry_datetime >="'.$_POST['From_Date'].'" AND gate_entry_master.gate_entry_datetime <= "'.$_POST['To_Date'].'" AND gate_entry_master.warehouse_id= "'.$_POST['warehouse_id'].'" AND gate_entry_master.company_id = "'.$_POST['company_name'].'"  AND company_master.company_id =gate_entry_details.company_id AND warehouse_master.warehouse_id=gate_entry_details.warehouse_id  AND gate_entry_master.supplier_customer_id="'.$_POST['supplier_name'].'"  AND gate_entry_details.supplier_customer_id= customer_reg_master.customer_id AND gate_entry_master.grn_no=gate_entry_details.grn_no GROUP BY gate_entry_details.grn_no DESC ';
		$GoodsRejectionList = $this->ExecuteQuery($SelQuery, "select");
		
		
	}
	


		
    $objSmarty->assign('GoodsRejectionList', $GoodsRejectionList);
}

//----------------------------------------------------

//============================== Goods Excess Reports

function GoodsExcessReport($objArray="")
{
	global $config,$objSmarty,$_POST;

	if($_POST['supplier_name']=="All Customers")
	{
		$SelQuery='SELECT gate_entry_master.grn_no AS GRNNo, DATE(gate_entry_master.gate_entry_datetime) AS GRNDate, customer_reg_master.customer_name AS CName, gate_entry_master.invoice_no AS InvoiceNo, gate_entry_details.material_code AS MaterialCode, gate_entry_details.material_name AS MaterialName, gate_entry_details.invoice_quantity AS InvoiceQty, gate_entry_details.excess_qty AS EQty, gate_entry_details.po_no AS PoNo, warehouse_master.warehouse_name AS WName, company_master.company_code AS CCode FROM `gate_entry_details`, gate_entry_master, warehouse_master, company_master, customer_reg_master WHERE gate_entry_details.excess_qty>"0" AND gate_entry_master.gate_entry_datetime >="'.$_POST['From_Date'].'" AND gate_entry_master.gate_entry_datetime <= "'.$_POST['To_Date'].'" AND gate_entry_master.warehouse_id= "'.$_POST['warehouse_id'].'" AND gate_entry_master.company_id = "'.$_POST['company_name'].'"  AND company_master.company_id =gate_entry_details.company_id AND warehouse_master.warehouse_id=gate_entry_details.warehouse_id  AND gate_entry_details.supplier_customer_id= customer_reg_master.customer_id AND gate_entry_master.grn_no=gate_entry_details.grn_no GROUP BY gate_entry_details.grn_no DESC ';
		$GoodsExcessList = $this->ExecuteQuery($SelQuery, "select");
	}
	else
	{
		$SelQuery='SELECT gate_entry_master.grn_no AS GRNNo, DATE(gate_entry_master.gate_entry_datetime) AS GRNDate, customer_reg_master.customer_name AS CName, gate_entry_master.invoice_no AS InvoiceNo, gate_entry_details.material_code AS MaterialCode, gate_entry_details.material_name AS MaterialName, gate_entry_details.invoice_quantity AS InvoiceQty, gate_entry_details.excess_qty AS EQty, gate_entry_details.po_no AS PoNo, warehouse_master.warehouse_name AS WName, company_master.company_code AS CCode FROM `gate_entry_details`, gate_entry_master, warehouse_master, company_master, customer_reg_master WHERE gate_entry_details.excess_qty>"0" AND gate_entry_master.gate_entry_datetime >="'.$_POST['From_Date'].'" AND gate_entry_master.gate_entry_datetime <= "'.$_POST['To_Date'].'" AND gate_entry_master.warehouse_id= "'.$_POST['warehouse_id'].'" AND gate_entry_master.company_id = "'.$_POST['company_name'].'"  AND company_master.company_id =gate_entry_details.company_id AND warehouse_master.warehouse_id=gate_entry_details.warehouse_id  AND gate_entry_master.supplier_customer_id="'.$_POST['supplier_name'].'"  AND gate_entry_details.supplier_customer_id= customer_reg_master.customer_id AND gate_entry_master.grn_no=gate_entry_details.grn_no GROUP BY gate_entry_details.grn_no DESC ';
		$GoodsExcessList = $this->ExecuteQuery($SelQuery, "select");
		
	}
	
    $objSmarty->assign('GoodsExcessList', $GoodsExcessList);

}


function TripsReport($objArray="")
{
	global $config,$objSmarty;

	$SelQuery='SELECT c1.customer_name AS customer_name,c2.customer_name AS end_customer_name,trip_master.trip_no,trip_master.trip_date,trip_master.invoice_no,trip_master.trip_type,trip_master.trip_qty,trip_master.`warehouse_customer_trip_no`,transport_master.vehicle_no,warehouse_master.warehouse_name FROM trip_master  JOIN customer_reg_master c1 ON c1.customer_id= trip_master.warehouse_customer_id JOIN customer_reg_master c2 ON c2.customer_id= trip_master.end_customer_id ,transport_master,warehouse_master WHERE transport_master.transportId=trip_master.vehicle_no AND warehouse_master.warehouse_id=trip_master.warehouse_id AND trip_master.trip_date >="'.$_POST['From_Date'].'" AND trip_master.trip_date <= "'.$_POST['To_Date'].'" AND trip_master.company_id="'.$_POST['company_name'].'" AND trip_master.warehouse_id="'.$_POST['warehouse_id'].'" ';
	$TripList = $this->ExecuteQuery($SelQuery, "select");
    $objSmarty->assign('TripList', $TripList);

}
function VehicleWiseReport($objArray="")
{
	global $config,$objSmarty;
if($_POST['vehicle_no']=="All Vehicle")
{
	$SelQuery='SELECT transport_expense_master.vehicle_no AS VehicleNo, DATE( transport_expense_master.expense_date) AS EXPDate,transport_expense_master.trip_date,trip_master.invoice_no,trip_master.trip_type,trip_master.trip_qty,trip_master.`warehouse_customer_trip_no`,transport_master.vehicle_no AS vehicleNum,trip_master.starting_kms,trip_master.ending_kms FROM trip_master  JOIN customer_reg_master c1 ON c1.customer_id= trip_master.warehouse_customer_id JOIN customer_reg_master c2 ON c2.customer_id= trip_master.end_customer_id ,transport_master,warehouse_master,company_master WHERE transport_master.transportId=trip_master.vehicle_no  AND trip_master.trip_date >="'.$_POST['From_Date'].'" AND trip_master.trip_date <= "'.$_POST['To_Date'].'"  AND trip_master.warehouse_id=warehouse_master.warehouse_id AND company_master.company_id =trip_master.company_id  ORDER BY trip_master.trip_no DESC';
	$VehicleReportList = $this->ExecuteQuery($SelQuery, "select");
}
else
{
	$SelQuery='SELECT c1.customer_name AS customer_name,c2.customer_name AS end_customer_name,trip_master.trip_no,trip_master.trip_date,trip_master.invoice_no,trip_master.trip_type,trip_master.trip_qty,trip_master.`warehouse_customer_trip_no`,transport_master.vehicle_no AS vehicleNum,trip_master.starting_kms,trip_master.ending_kms FROM trip_master  JOIN customer_reg_master c1 ON c1.customer_id= trip_master.warehouse_customer_id JOIN customer_reg_master c2 ON c2.customer_id= trip_master.end_customer_id ,transport_master,warehouse_master,company_master WHERE transport_master.transportId=trip_master.vehicle_no AND trip_master.trip_date >="'.$_POST['From_Date'].'" AND trip_master.trip_date <= "'.$_POST['To_Date'].'" AND trip_master.vehicle_no = "'.$_POST['vehicle_no'].'"  AND trip_master.warehouse_id=warehouse_master.warehouse_id AND company_master.company_id =trip_master.company_id  ORDER BY trip_master.trip_no DESC';
	$VehicleReportList = $this->ExecuteQuery($SelQuery, "select");
}
	
    $objSmarty->assign('VehicleReportList', $VehicleReportList);
	//header('Location:vehicleWiseReports.php?vehicleNo='.$_POST['vehicle_no']);
}

function VehicleWiseKmsReport($objArray="")
{
	global $config,$objSmarty;

	 $SelQuery='SELECT c1.customer_name AS customer_name,c2.customer_name AS end_customer_name,trip_master.trip_no,trip_master.trip_date,trip_master.trip_type,trip_master.`warehouse_customer_trip_no`,transport_master.vehicle_no AS vehicleNum,transport_trip_kms_master.starting_kms,transport_trip_kms_master.ending_kms FROM trip_master  JOIN customer_reg_master c1 ON c1.customer_id= trip_master.warehouse_customer_id JOIN customer_reg_master c2 ON c2.customer_id= trip_master.end_customer_id ,transport_master,transport_trip_kms_master WHERE transport_master.transportId=trip_master.vehicle_no AND trip_master.trip_date >="'.$_POST['From_Date'].'" AND trip_master.trip_date <= "'.$_POST['To_Date'].'" AND trip_master.vehicle_no = "'.$_POST['vehicle_no'].'" AND transport_trip_kms_master.trip_id=trip_master.trip_no AND trip_master.trip_type="new" GROUP BY trip_master.trip_id ORDER BY trip_master.trip_no DESC';
	$VehicleKmsReportList = $this->ExecuteQuery($SelQuery, "select");

	
    $objSmarty->assign('VehicleKmsReportList', $VehicleKmsReportList);
	//header('Location:vehicleWiseReports.php?vehicleNo='.$_POST['vehicle_no']);
}

function pettyCashReport($objArray="")
{
	global $config,$objSmarty;
	$SelQuery='SELECT daybook_master.*,ledger_master.ledger_name,company_master.company_code FROM ledger_master,daybook_master,company_master WHERE daybook_master.ledger_name=ledger_master.slno AND company_master.company_id=daybook_master.company_id AND daybook_master.daybook_date >="'.$_POST['From_Date'].'" AND daybook_master.daybook_date <= "'.$_POST['To_Date'].'" AND daybook_master.company_id="'.$_POST['company_name'].'" AND (daybook_master.petty_cash_credit <> "0.00" OR  daybook_master.petty_cash_debit <> "0.00")';

	$pettyCashReportList = $this->ExecuteQuery($SelQuery, "select");
    $objSmarty->assign('pettyCashReportList', $pettyCashReportList);



}

function CompanyDayBookReport($objArray="")
{
	global $config,$objSmarty;

	if($_POST['ledger_name']=='All Ledgers')
	{

		$SelQuery='SELECT daybook_master.*,ledger_master.ledger_name,company_master.company_code FROM ledger_master,daybook_master,company_master WHERE daybook_master.ledger_name=ledger_master.slno AND company_master.company_id=daybook_master.company_id AND daybook_master.daybook_date >="'.$_POST['From_Date'].'" AND daybook_master.daybook_date <= "'.$_POST['To_Date'].'" AND daybook_master.company_id="'.$_POST['company_name'].'" AND (daybook_master.credit <> "0.00" OR  daybook_master.debit <> "0.00")';
		$ComDayBookReportList = $this->ExecuteQuery($SelQuery, "select");

	}
	else
	{
		$SelQuery='SELECT daybook_master.*,ledger_master.ledger_name,company_master.company_code FROM ledger_master,daybook_master,company_master WHERE daybook_master.ledger_name="'.$_POST['ledger_name'].'" AND daybook_master.ledger_name=ledger_master.slno AND company_master.company_id=daybook_master.company_id AND daybook_master.daybook_date >="'.$_POST['From_Date'].'" AND daybook_master.daybook_date <= "'.$_POST['To_Date'].'" AND daybook_master.company_id="'.$_POST['company_name'].'" AND (daybook_master.credit <> "0.00" OR  daybook_master.debit <> "0.00")';
	$ComDayBookReportList = $this->ExecuteQuery($SelQuery, "select");

	}
	 

	$objSmarty->assign('ComDayBookReportList', $ComDayBookReportList);


}




  function GetGateEntryConsolidatedList($objArray='')  
	{
		global $objSmarty;
		if($_POST['supplier_name']== "All Customers")
		{
		$SelQuery5 = 'SELECT gate_entry_master.*, warehouse_master.warehouse_name, company_master.company_code,user_master.username,customer_reg_master.customer_name FROM customer_reg_master, gate_entry_master
			INNER JOIN warehouse_master ON warehouse_master.warehouse_id = gate_entry_master.warehouse_id
		   INNER JOIN company_master ON company_master.company_id = gate_entry_master.company_id
			INNER JOIN user_master ON user_master.user_id = gate_entry_master.user_id WHERE gate_entry_master.record_status="1"  AND gate_entry_master.company_id="'.$_POST['company_name'].'" AND gate_entry_master.warehouse_id="'.$_POST['warehouse_id'].'" AND DATE(gate_entry_master.gate_entry_datetime) >="'.$_POST['From_Date'].'" AND DATE(gate_entry_master.gate_entry_datetime) <= "'.$_POST['To_Date'].'" AND company_master.company_id =gate_entry_master.company_id AND warehouse_master.warehouse_id=gate_entry_master.warehouse_id  AND put_status="1" AND  gate_entry_master.supplier_customer_id=customer_reg_master.customer_id  ORDER BY gate_entry_id DESC';
			$PageList11		= $this->ExecuteQuery($SelQuery5, "select");
			$objSmarty->assign('PageList11', $PageList11);

		}
		else
		{
		$SelQuery5 = 'SELECT gate_entry_master.*, warehouse_master.warehouse_name, company_master.company_code,user_master.username,customer_reg_master.customer_name FROM customer_reg_master, gate_entry_master
		INNER JOIN warehouse_master ON warehouse_master.warehouse_id = gate_entry_master.warehouse_id
		INNER JOIN company_master ON company_master.company_id = gate_entry_master.company_id
		INNER JOIN user_master ON user_master.user_id = gate_entry_master.user_id WHERE gate_entry_master.record_status="1" AND  gate_entry_master.company_id="'.$_POST['company_name'].'" AND gate_entry_master.warehouse_id="'.$_POST['warehouse_id'].'" AND DATE(gate_entry_master.gate_entry_datetime) >="'.$_POST['From_Date'].'" AND DATE(gate_entry_master.gate_entry_datetime) <= "'.$_POST['To_Date'].'" AND company_master.company_id =gate_entry_master.company_id AND gate_entry_master.supplier_customer_id="'.$_POST['supplier_name'].'" AND  gate_entry_master.supplier_customer_id=customer_reg_master.customer_id  AND warehouse_master.warehouse_id=gate_entry_master.warehouse_id  AND put_status="1" ORDER BY gate_entry_id DESC';

		$PageList11		= $this->ExecuteQuery($SelQuery5, "select");
        $objSmarty->assign('PageList11', $PageList11);
	}
}	

	function ConsolidatedOutward($objArray='')  
	{
		global $objSmarty;

		if($_POST['supplier_name']== "All Customers")
		{

		$SelQuery6='SELECT outward_master.*,c1.customer_name AS customer_name,c2.customer_name AS end_customer_name,transport_master.vehicle_no , warehouse_master.warehouse_name, company_master.company_code FROM outward_master  JOIN customer_reg_master c1 ON c1.customer_id= outward_master.warehouse_customer_id JOIN customer_reg_master c2 ON c2.customer_id= outward_master.end_customer_id ,customer_reg_master,transport_master,warehouse_master,company_master WHERE  outward_master.company_id="'.$_POST['company_name'].'" AND outward_master.warehouse_id="'.$_POST['warehouse_id'].'" AND DATE(outward_master.outward_date) >="'.$_POST['From_Date'].'" AND DATE(outward_master.outward_date) <= "'.$_POST['To_Date'].'"AND company_master.company_id =outward_master.company_id AND warehouse_master.warehouse_id=outward_master.warehouse_id   AND transport_master.transportId=outward_master.vehicle_id  GROUP BY outward_master.outward_entry_no ';
		$ConsolidatedOutwardList	= $this->ExecuteQuery($SelQuery6, "select");
	}
		else
		{
		$SelQuery6='SELECT outward_master.*,c1.customer_name AS customer_name,c2.customer_name AS end_customer_name,transport_master.vehicle_no , warehouse_master.warehouse_name, company_master.company_code FROM outward_master  JOIN customer_reg_master c1 ON c1.customer_id= outward_master.warehouse_customer_id JOIN customer_reg_master c2 ON c2.customer_id= outward_master.end_customer_id ,customer_reg_master,transport_master,warehouse_master,company_master WHERE  outward_master.company_id="'.$_POST['company_name'].'" AND outward_master.warehouse_id="'.$_POST['warehouse_id'].'" AND DATE(outward_master.outward_date) >="'.$_POST['From_Date'].'" AND DATE(outward_master.outward_date) <= "'.$_POST['To_Date'].'"AND company_master.company_id =outward_master.company_id AND warehouse_master.warehouse_id=outward_master.warehouse_id  AND outward_master.warehouse_customer_id="'.$_POST['supplier_name'].'" AND transport_master.transportId=outward_master.vehicle_id  GROUP BY outward_master.outward_entry_no ';

		$ConsolidatedOutwardList	= $this->ExecuteQuery($SelQuery6, "select");
		}
		  
        $objSmarty->assign('ConsolidatedOutwardList', $ConsolidatedOutwardList);
		
	}

	function VehicleWiseExpensesReport($objArray="")
{
	global $config,$objSmarty;
	if($_POST['vehicle_no']== "All Vehicle")
	{
	  $SelQuery='SELECT transport_expense_master.*,ledger_master.ledger_name FROM transport_expense_master,ledger_master WHERE  ledger_master.slno=transport_expense_master.ledger_id AND transport_expense_master.expense_date >="'.$_POST['From_Date'].'" AND transport_expense_master.expense_date <= "'.$_POST['To_Date'].'"   ORDER BY transport_expense_master.sl_no DESC';
	$VehicleExpenseReportList = $this->ExecuteQuery($SelQuery, "select");

	}
	else
	{
		$SelQuery='SELECT transport_expense_master.*,ledger_master.ledger_name FROM transport_expense_master,ledger_master WHERE  ledger_master.slno=transport_expense_master.ledger_id AND transport_expense_master.expense_date >="'.$_POST['From_Date'].'" AND transport_expense_master.expense_date <= "'.$_POST['To_Date'].'"AND transport_expense_master.vehicle_id = "'.$_POST['vehicle_no'].'"  ORDER BY transport_expense_master.sl_no DESC';
	$VehicleExpenseReportList = $this->ExecuteQuery($SelQuery, "select");

	}
    $objSmarty->assign('VehicleExpenseReportList', $VehicleExpenseReportList);
}

function PutMasterReport()
{
	global $objSmarty;
	$SelQuery='SELECT put_list_master.*,customer_reg_master.customer_name FROM put_list_master,customer_reg_master WHERE customer_reg_master.customer_id= put_list_master.customer_id AND put_list_master.customer_id="'.$_POST['supplier_name'].'" AND put_list_master.put_date >="'.$_POST['From_Date'].'" AND put_list_master.put_date <="'.$_POST['To_Date'].'" AND put_list_master.company_id="'.$_POST['company_name'].'" AND put_list_master.warehouse_id="'.$_POST['warehouse_id'].'" AND put_list_master.record_status="1" ';
	$PutMaster=$this->ExecuteQuery($SelQuery,'select');
	$objSmarty->assign('PutMaster', $PutMaster);
}
function PutDetailReport($objArray='')
{
	global $objSmarty;
	$SelMaster='SELECT put_list_master.*,customer_reg_master.customer_name FROM put_list_master,customer_reg_master WHERE customer_reg_master.customer_id= put_list_master.customer_id AND  put_list_master.put_id= "'.$_GET['PutId'].'" AND put_list_master.record_status="1"';
	$PutDetailMaster=$this->ExecuteQuery($SelMaster,'select');
	$objSmarty->assign('PutDetailMaster', $PutDetailMaster);

	$SelQuery='SELECT put_list_details.* FROM put_list_details WHERE put_list_details.put_master_id="'.$_GET['PutId'].'"';
	$PutDetails=$this->ExecuteQuery($SelQuery,'select');
	$objSmarty->assign('PutDetails', $PutDetails);

}
function pickMasterReport($objArray='')
{
	global $objSmarty;
	$SelQuery= 'SELECT pick_list_master.*,customer_reg_master.customer_name FROM pick_list_master,customer_reg_master WHERE customer_reg_master.customer_id=pick_list_master.warehouse_customer_id AND pick_list_master.pick_date >="'.$_POST['From_Date'].'" AND pick_list_master.pick_date <="'.$_POST['To_Date'].'" AND pick_list_master.company_id = "' .$_POST['company_name'].'" AND pick_list_master.warehouse_id= "' .$_POST['warehouse_id'].'" AND pick_list_master.record_status="1"'; 
	$PickMaster=$this->ExecuteQuery($SelQuery,'select');
	$objSmarty->assign('PickMaster',$PickMaster);
}
function PickDetailReport($objArray='')
{
	global $objSmarty;
	$SelMaster='SELECT pick_list_master.*,customer_reg_master.customer_name FROM pick_list_master,customer_reg_master WHERE customer_reg_master.customer_id=pick_list_master.warehouse_customer_id AND pick_list_master.pick_id="'.$_GET['PickId'].'" AND pick_list_master.record_status="1"';
	$PickDetailMaster=$this->ExecuteQuery($SelMaster,'select');
	$objSmarty->assign('PickDetailMaster',$PickDetailMaster);

	$SelQuery='SELECT pick_list_details.* FROM pick_list_details WHERE pick_list_details.pick_master_id="'.$_GET['PickId'].'"';
	$PickDetails=$this->ExecuteQuery($SelQuery,'select');
	$objSmarty->assign('PickDetails',$PickDetails);
}

function StockTransactionIn($objArray='')
{
	global $objSmarty;
	if($_POST['supplier_name']== "All Customers")
	{
		$SelQuery='SELECT gate_entry_details.*,customer_reg_master.customer_name,gate_entry_master.* FROM gate_entry_details,customer_reg_master,gate_entry_master WHERE gate_entry_details.r_timestamp >="'.$_POST['From_Date'].'" AND gate_entry_details.r_timestamp <="'.$_POST['To_Date'].'" AND gate_entry_details.company_id="'.$_POST['company_name'].'" AND gate_entry_details.warehouse_id="'.$_POST['warehouse_id'].'" AND gate_entry_details.record_status="1" AND gate_entry_details.supplier_customer_id=customer_reg_master.customer_id AND gate_entry_details.isTransferIn="1" AND gate_entry_master.grn_no=gate_entry_details.grn_no';
		$StockTransferIn=$this->ExecuteQuery($SelQuery,'select');
	}
	else
	{
		$SelQuery='SELECT gate_entry_details.*,customer_reg_master.customer_name FROM gate_entry_details,customer_reg_master WHERE gate_entry_details.r_timestamp >="'.$_POST['From_Date'].'" AND gate_entry_details.r_timestamp <="'.$_POST['To_Date'].'" AND gate_entry_details.company_id="'.$_POST['company_name'].'" AND gate_entry_details.warehouse_id="'.$_POST['warehouse_id'].'" AND gate_entry_details.record_status="1" AND gate_entry_details.supplier_customer_id="'.$_POST['supplier_name'].'" AND gate_entry_details.supplier_customer_id=customer_reg_master.customer_id AND gate_entry_details.isTransferIn="1"';
		$StockTransferIn=$this->ExecuteQuery($SelQuery,'select');
	}
	
	$objSmarty->assign('StockTransferIn', $StockTransferIn);
}

function StockTransactionOut($objArray='')
{
	global $objSmarty;
	if($_POST['supplier_name']== "All Customers")
	{
		$SelQuery='SELECT stock_transferout_details.*,stock_transferout_master.*,customer_reg_master.customer_name,w1.warehouse_name AS FromWarehouse, w2.warehouse_name AS ToWarehouse, c1.company_code AS FromCompany,c2.company_code AS ToCompany  FROM stock_transferOut_master  JOIN warehouse_master w1 ON w1.warehouse_id= stock_transferOut_master.warehouse_id JOIN warehouse_master w2 ON w2.warehouse_id= stock_transferOut_master.transferTo_warehouse_id JOIN company_master c1 ON c1.company_id=   stock_transferOut_master.company_id JOIN  company_master c2 ON c2.company_id=stock_transferOut_master.transferTo_company_id,	stock_transferout_details,customer_reg_master WHERE stock_transferout_details.stock_transferOut_id=	stock_transferOut_master.stock_transferOut_id AND stock_transferout_details.grn_date >="'.$_POST['From_Date'].'" AND stock_transferout_details.grn_date <="'.$_POST['To_Date'].'" AND stock_transferout_details.company_id="'.$_POST['company_name'].'"  AND stock_transferout_details.warehouse_id="'.$_POST['warehouse_id'].'" AND stock_transferout_details.record_status="1" AND stock_transferOut_master.warehouse_customer_id=customer_reg_master.customer_id';
		$stockTransferOut=$this->ExecuteQuery($SelQuery,'select');
	}
	else
	{
		$SelQuery='SELECT stock_transferout_details.*,stock_transferout_master.*,customer_reg_master.customer_name,w1.warehouse_name AS FromWarehouse, w2.warehouse_name AS ToWarehouse, c1.company_code AS FromCompany,c2.company_code AS ToCompany  FROM stock_transferOut_master  JOIN warehouse_master w1 ON w1.warehouse_id= stock_transferOut_master.warehouse_id JOIN warehouse_master w2 ON w2.warehouse_id= stock_transferOut_master.transferTo_warehouse_id JOIN company_master c1 ON c1.company_id=   stock_transferOut_master.company_id JOIN  company_master c2 ON c2.company_id=stock_transferOut_master.transferTo_company_id,	stock_transferout_details,customer_reg_master WHERE stock_transferout_details.stock_transferOut_id=	stock_transferOut_master.stock_transferOut_id AND stock_transferout_details.grn_date >="'.$_POST['From_Date'].'" AND stock_transferout_details.grn_date <="'.$_POST['To_Date'].'" AND stock_transferout_details.company_id="'.$_POST['company_name'].'" AND stock_transferOut_master.warehouse_customer_id = "'.$_POST['supplier_name'].'" AND stock_transferout_details.warehouse_id="'.$_POST['warehouse_id'].'" AND stock_transferout_details.record_status="1" AND stock_transferOut_master.warehouse_customer_id=customer_reg_master.customer_id';
		$stockTransferOut=$this->ExecuteQuery($SelQuery,'select');
	}
	$objSmarty->assign('stockTransferOut', $stockTransferOut);	
}

function DcReports($objArray='')
{
	global $objSmarty;
	if($_POST['supplier_name']== "All Customers")
	{
		$SelQuery = 'SELECT dc_master.*,dc_details.*,customer_reg_master.customer_name,user_master.username,company_master.company_code	,warehouse_master.warehouse_name FROM dc_master, user_master, customer_reg_master,warehouse_master,company_master,dc_details WHERE  dc_master.dc_date >="'.$_POST['From_Date'].'" AND dc_master.dc_date <="'.$_POST['To_Date'].'" AND   customer_reg_master.customer_id=dc_master.supplier_id AND dc_master.record_status="1"AND company_master.company_id=dc_master.company_id AND dc_master.company_id="'.$_POST['company_name'].'" AND dc_master.warehouse_id="'.$_POST['warehouse_id'].'"  AND user_master.user_id=dc_master.user_id AND warehouse_master.warehouse_id=dc_master.warehouse_id AND dc_master.slno=dc_details.dc_master_id ';	
		$DcList=$this->ExecuteQuery($SelQuery,'select');
	}
	else
	{
		$SelQuery = 'SELECT dc_master.*,dc_details.*,customer_reg_master.customer_name,user_master.username,company_master.company_code	,warehouse_master.warehouse_name FROM dc_master, user_master, customer_reg_master,warehouse_master,company_master,dc_details WHERE  dc_master.dc_date >="'.$_POST['From_Date'].'" AND dc_master.dc_date <="'.$_POST['To_Date'].'" AND   customer_reg_master.customer_id=dc_master.supplier_id AND dc_master.record_status="1"AND company_master.company_id=dc_master.company_id AND dc_master.company_id="'.$_POST['company_name'].'" AND dc_master.warehouse_id="'.$_POST['warehouse_id'].'" AND dc_master.supplier_id="'.$_POST['supplier_name'].'" AND user_master.user_id=dc_master.user_id AND warehouse_master.warehouse_id=dc_master.warehouse_id AND dc_master.slno=dc_details.dc_master_id '; 
		$DcList=$this->ExecuteQuery($SelQuery,'select');
	}
	$objSmarty->assign('DcList', $DcList);	
}


function CustomerWiseStockReport($objArray='')
{
	global $objSmarty;
	if($_POST['supplier_name']== "All Customers")
	{
	$SelQuery		= 'SELECT stock_master.*, customer_reg_master.customer_name,warehouse_master.warehouse_name,company_master.company_code FROM `stock_master`,`customer_reg_master`,`warehouse_master`,`company_master` WHERE  customer_reg_master.customer_id= stock_master.supplier_customer_id AND stock_master.company_id="' .$_POST['company_name'].'" AND stock_master.warehouse_id="' .$_POST['warehouse_id'] .'" AND warehouse_master.warehouse_id=stock_master.warehouse_id AND company_master.company_id=stock_master.company_id AND stock_master.record_status="1"';
	$StockList		= $this->ExecuteQuery($SelQuery, 'select');
	
}
else
{
	$SelQuery		= 'SELECT stock_master.*, customer_reg_master.customer_name,warehouse_master.warehouse_name,company_master.company_code FROM `stock_master`,`customer_reg_master`,`warehouse_master`,`company_master` WHERE stock_master.supplier_customer_id="' .$_POST['supplier_name'].'" AND customer_reg_master.customer_id= stock_master.supplier_customer_id AND stock_master.company_id="' .$_POST['company_name'].'" AND stock_master.warehouse_id="' .$_POST['warehouse_id'] .'" AND warehouse_master.warehouse_id=stock_master.warehouse_id AND company_master.company_id=stock_master.company_id AND stock_master.record_status="1"';
	$StockList		= $this->ExecuteQuery($SelQuery, 'select');
}
$objSmarty->assign('StockList',$StockList);
}


function CustomrWiseTripReport($objArray="")
{
	global $config,$objSmarty;
if($_POST['supplier_name']=="All Customers")
{
	$SelQuery='SELECT trip_master.*,transport_master.vehicle_no AS vehicleNo,c1.customer_name,warehouse_master.warehouse_name,company_master.company_code FROM trip_master JOIN customer_reg_master c1 ON c1.customer_id= trip_master.warehouse_customer_id ,warehouse_master,company_master,transport_master WHERE transport_master.transportId=trip_master.vehicle_no AND trip_master.warehouse_id=warehouse_master.warehouse_id AND company_master.company_id =trip_master.company_id AND  trip_master.trip_date >="'.$_POST['From_Date'].'" AND trip_master.trip_date <= "'.$_POST['To_Date'].'" AND trip_master.company_id="' .$_POST['company_name'].'" AND trip_master.warehouse_id="' .$_POST['warehouse_id'] .'" ORDER BY trip_master.trip_no DESC';


	$customerTripReport = $this->ExecuteQuery($SelQuery, "select");
}
else
{
	$SelQuery='SELECT trip_master.*,transport_master.vehicle_no AS vehicleNo,c1.customer_name,warehouse_master.warehouse_name,company_master.company_code FROM trip_master JOIN customer_reg_master c1 ON c1.customer_id= trip_master.warehouse_customer_id ,warehouse_master,company_master,transport_master WHERE transport_master.transportId=trip_master.vehicle_no  AND trip_master.warehouse_id=warehouse_master.warehouse_id AND company_master.company_id =trip_master.company_id  AND trip_master.trip_date >="'.$_POST['From_Date'].'" AND trip_master.trip_date <= "'.$_POST['To_Date'].'" AND trip_master.warehouse_customer_id = "'.$_POST['supplier_name'].'" AND trip_master.company_id="' .$_POST['company_name'].'" AND trip_master.warehouse_id="' .$_POST['warehouse_id'] .'" ORDER BY trip_master.trip_no DESC';

	
	$customerTripReport = $this->ExecuteQuery($SelQuery, "select");
}
	
    $objSmarty->assign('customerTripReport', $customerTripReport);
	//header('Location:vehicleWiseReports.php?vehicleNo='.$_POST['vehicle_no']);
}


}




 ?>
