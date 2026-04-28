<?php
header("Access-Control-Allow-Origin: *");
include_once 'includes/variables.php';

$mysqli = @mysql_connect(DB_HOST, DB_USER, DB_PASSWORD) or die('Could not connect to MySQL');
@mysql_select_db(DB_NAME) or die('Could not select the database');

if (isset($_POST['compCode']) && isset($_POST['employeeCode']) && isset($_POST['category']) && isset($_POST['pickid'])) {

    $compCode = mysql_real_escape_string($_POST['compCode']);
    $employeeCode = mysql_real_escape_string($_POST['employeeCode']);
    $category = mysql_real_escape_string($_POST['category']);
    $pickid = mysql_real_escape_string($_POST['pickid']);

    $response1 = array();
    $response1["is_success"] = true;
    $response1["messages"] = "";
    $response1["PickListMaster"] = array();
    $response1["PickListDetails"] = array();

    // Fetch Pick List Master
    if ($category == 'PRO COURIER') {
        $queryMaster = "SELECT * FROM pick_list_master WHERE pick_assigned_status='1' AND (pick_category='$category' OR pick_category='DIRECT') AND picker_emp_code='$employeeCode' AND compcode='$compCode' AND pick_id='$pickid'";
    } else {
        $queryMaster = "SELECT * FROM pick_list_master WHERE pick_assigned_status='1' AND pick_category='$category' AND picker_emp_code='$employeeCode' AND compcode='$compCode' AND pick_id='$pickid'";
    }

    $resMaster = mysql_query($queryMaster) or die('Error:'.mysql_error());

    if (mysql_num_rows($resMaster) >= 1) {
        $response1["messages"] = "Record Found";

        $i = 0;
        while ($row = mysql_fetch_assoc($resMaster)) {
            $response1["PickListMaster"][$i] = $row;
            $i++;
        }

        // Fetch Pick List Details
        $queryDetails = "SELECT pld.*, rm.status AS rackstatus, (pld.quantity - pld.picked_qty) AS pending_qty, ".
                        "SUBSTRING(pld.rackno,1,1) AS row, SUBSTRING(pld.rackno,2,1) AS rack, SUBSTRING(pld.rackno,2,2) AS rack2 ".
                        "FROM pick_list_details AS pld ".
                        "LEFT JOIN rack_master AS rm ON rm.rack_location = pld.rackno ".
                        "WHERE pld.pick_id='$pickid' AND (pld.pick_status='Not Picked' OR pld.pick_status='Active' OR pld.pick_status='MFCancelled' OR pld.pick_status='MFCompleted') ".
                        "ORDER BY rm.rack_id ASC";

        $resDetails = mysql_query($queryDetails) or die('Error:'.mysql_error());

        $details = array();
        while ($row = mysql_fetch_assoc($resDetails)) {
            $details[] = $row;
        }

        // Slice to max 5
        $count = count($details);
        if ($count > 5) {
            $response1["PickListDetails"] = array_slice($details, 0, 5);
        } else {
            $response1["PickListDetails"] = $details;
        }

    } else {
        $response1["messages"] = "No Record Found";
        $response1["PickListMaster"] = array();
        $response1["PickListDetails"] = array();
    }

    echo json_encode($response1);

} else {
    echo json_encode(array("error" => true, "error_msg" => "Required Parameters Missing!"));
}
?>