<?php
header("Access-Control-Allow-Origin: *");
include_once 'includes/variables.php';

$mysqli = @mysql_connect(DB_HOST, DB_USER, DB_PASSWORD) or die('Could not connect to MySQL');
@mysql_select_db(DB_NAME) or die('Could not select the database');

if (
    isset($_POST['compCode']) &&
    isset($_POST['employeeCode']) &&
    isset($_POST['category']) &&
    isset($_POST['pickid'])
) {

    $compCode     = mysql_real_escape_string($_POST['compCode']);
    $employeeCode = mysql_real_escape_string($_POST['employeeCode']);
    $category     = mysql_real_escape_string($_POST['category']);
    $pickid       = mysql_real_escape_string($_POST['pickid']);

    $response1 = array(
        "is_success" => true,
        "messages" => "",
        "PickListMaster" => array(),
        "PickListDetails" => array()
    );

    // STEP 1: Get stock_with_zero flag (TINYINT)
    $stockZeroFlag = 0;
    $stockQuery = "SELECT stock_with_zero FROM stock_settings LIMIT 1";
    $resStock = mysql_query($stockQuery);

    if ($resStock && mysql_num_rows($resStock) > 0) {
        $stockRow = mysql_fetch_assoc($resStock);
        $stockZeroFlag = (int)$stockRow['stock_with_zero'];
    }

    //  STEP 2: Build dynamic condition
    $stockCondition = ($stockZeroFlag === 1)
        ? "1=1"                 // allow stockqty = 0
        : "pld.stockqty > 0";   // restrict

    //  STEP 3: MASTER QUERY (with dynamic count)
    if ($category == 'PRO COURIER') {
        $queryMaster = "SELECT pm.*,
        (
            SELECT COUNT(*)
            FROM pick_list_details pld
            WHERE pld.pick_id = pm.pick_id
            AND $stockCondition
        ) AS total_item_count
        FROM pick_list_master pm
        WHERE pm.pick_assigned_status='1'
        AND (pm.pick_category='$category' OR pm.pick_category='DIRECT')
        AND pm.picker_emp_code='$employeeCode'
        AND pm.compcode='$compCode'
        AND pm.pick_id='$pickid'";
    } else {
        $queryMaster = "SELECT pm.*,
        (
            SELECT COUNT(*)
            FROM pick_list_details pld
            WHERE pld.pick_id = pm.pick_id
            AND $stockCondition
        ) AS total_item_count
        FROM pick_list_master pm
        WHERE pm.pick_assigned_status='1'
        AND pm.pick_category='$category'
        AND pm.picker_emp_code='$employeeCode'
        AND pm.compcode='$compCode'
        AND pm.pick_id='$pickid'";
    }

    $resMaster = mysql_query($queryMaster) or die('Error: ' . mysql_error());

    if (mysql_num_rows($resMaster) >= 1) {

        $response1["messages"] = "Record Found";

        $i = 0;
        while ($row = mysql_fetch_assoc($resMaster)) {
            $response1["PickListMaster"][$i] = $row;
            $i++;
        }

        //  STEP 4: DETAILS QUERY (same condition)
       $queryDetails = "SELECT 
 pld.*,
 rm.status AS rackstatus,
 (pld.quantity - pld.picked_qty) AS pending_qty,
 SUBSTRING(pld.rackno,1,1) AS row,
 SUBSTRING(pld.rackno,2,1) AS rack,
 SUBSTRING(pld.rackno,2,2) AS rack2,
 rm.rack_id AS rack_order 

FROM pick_list_details AS pld
LEFT JOIN rack_master AS rm
 ON rm.rack_location = pld.rackno

WHERE pld.pick_id='$pickid'
AND $stockCondition
AND (pld.pick_status='Not Picked' 
     OR pld.pick_status='Active' 
     OR pld.pick_status='MFCancelled' 
     OR pld.pick_status='MFCompleted')

GROUP BY pld.Slno  

ORDER BY rack_order ASC";

        $resDetails = mysql_query($queryDetails) or die('Error: ' . mysql_error());

        $details = array();
        while ($row = mysql_fetch_assoc($resDetails)) {
            $details[] = $row;
        }

        //STEP 5: Optional limit (UI optimization)
        $response1["PickListDetails"] = (count($details) > 5)
            ? array_slice($details, 0, 5)
            : $details;

    } else {

        $response1["messages"] = "No Record Found";
        $response1["PickListMaster"] = array();
        $response1["PickListDetails"] = array();
    }

    echo json_encode($response1);

} else {
    echo json_encode(array(
        "error" => true,
        "error_msg" => "Required Parameters Missing!"
    ));
}
?>