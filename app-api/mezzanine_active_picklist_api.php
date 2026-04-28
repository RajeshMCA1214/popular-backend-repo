<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json"); // important for valid JSON

include_once 'includes/variables.php';

if (isset($_POST['compCode']) && ($_POST['employeeCode'] != "")) {

    $compCode = mysql_real_escape_string($_POST['compCode']); // sanitize input

     $querycnt = "
        SELECT 
            plm.pick_id,
            plm.billno,
            plm.billdate,
            plm.custcode,
            plm.custname,
            plm.picklisttime,
            plm.r_timestamp,
            plm.remarks,
            plm.pick_status,
            plm.total_amt,
            COUNT(pld.pick_id) AS total_item_count
        FROM 
            pick_list_master AS plm
        LEFT JOIN 
            pick_list_details AS pld ON pld.pick_id = plm.pick_id
        LEFT JOIN 
            rack_master AS rm ON pld.rackno = rm.rack_location
        WHERE 
            rm.status = 2
            AND plm.pick_assigned_status = '1'
            AND plm.pick_status = 'Active'
            AND plm.compcode = '".$_POST['compCode']."'
        GROUP BY 
            plm.pick_id HAVING 
    COUNT(CASE WHEN pld.pick_status = 'Active' THEN 1 END) > 0
    ";
$resouter = mysql_query($querycnt) or die(json_encode(array(
    "error" => true,
    "error_msg" => "MySQL Error: " . mysql_error()
)));

$response = array();

if (mysql_num_rows($resouter) > 0) {
    $response["is_success"] = true;
    $response["messages"] = "Record Found";
    $response["AssignedPickList"] = array();

    while ($row = mysql_fetch_array($resouter, MYSQL_ASSOC)) {
        $response["AssignedPickList"][] = $row;
    }

} else {
    $response["is_success"] = true;
    $response["messages"] = "No Record Found";
    $response["AssignedPickList"] = array();
}

    // Final JSON encoding with error checking
   $json = json_encode($response);

if ($json === false) {
    echo json_encode(array(
        "error" => true,
        "error_msg" => "JSON encoding error: " . json_last_error_msg()
    ));
} else {
    echo $json;
}

} else {
    // required post params are missing
    echo json_encode(array(
        "error" => true,
        "error_msg" => "Required Parameters Missing!"
    ));
}
