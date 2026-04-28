<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json");

// 🔥 Prevent HTML errors in response
error_reporting(0);
ini_set('display_errors', 0);

include_once 'includes/variables.php';

mysql_connect(DB_HOST, DB_USER, DB_PASSWORD);
mysql_select_db(DB_NAME);

date_default_timezone_set("Asia/Kolkata");

/// 🔹 GET POST DATA (SAFE)
$part_no  = isset($_POST['part_no']) ? mysql_real_escape_string($_POST['part_no']) : '';
$qty      = isset($_POST['qty']) ? mysql_real_escape_string($_POST['qty']) : '';
$employee = isset($_POST['employee_code']) ? mysql_real_escape_string($_POST['employee_code']) : '';
$sheet_no = isset($_POST['sheet_no']) ? mysql_real_escape_string($_POST['sheet_no']) : '';
$rack_no = isset($_POST['rack_no']) ? mysql_real_escape_string($_POST['rack_no']) : '';
$mrp = isset($_POST['mrp']) ? mysql_real_escape_string($_POST['mrp']) : '';

$date = date("Y-m-d H:i:s");

/// 🔹 VALIDATION
if ($part_no == "" || $qty == "" || $employee == "" || $rack_no == "") {
    echo json_encode(array(
        "is_success" => false,
        "message" => "Required fields missing"
    ));
    exit;
}

/// 🔹 1. CHECK PART IN stock_rack_master
$check = "SELECT rack_no, part_name, mrp 
          FROM stock_rack_master 
          WHERE part_no = '$part_no'";

$res_check = mysql_query($check);

if (!$res_check || mysql_num_rows($res_check) == 0) {
    echo json_encode(array(
        "is_success" => false,
        "message" => "Part not available in rack master"
    ));
    exit;
}

/// 🔹 2. FETCH MASTER DATA
$row = mysql_fetch_assoc($res_check);

$part_name = $row['part_name'];
//$mrp      = $row['mrp'];

/// 🔹 3. PREVENT DUPLICATE ENTRY (OPTIONAL BUT RECOMMENDED)
$dup = "SELECT id FROM stock_count 
        WHERE part_no = '$part_no' AND sheet_no = '$sheet_no'";

$res_dup = mysql_query($dup);

if ($res_dup && mysql_num_rows($res_dup) > 0) {
    echo json_encode(array(
        "is_success" => false,
        "message" => "Part already added"
    ));
    exit;
}

/// 4. INSERT INTO stock_count
$insert = "INSERT INTO stock_count 
(sheet_no, part_no, part_name, rack_no, stock_qty, mrp, employee_code, confirm_status, date)
VALUES 
('$sheet_no', '$part_no', '$part_name', '$rack_no', '$qty', '$mrp', '$employee', 0, '$date')";

$res_insert = mysql_query($insert);

if (!$res_insert) {
    echo json_encode(array(
        "is_success" => false,
        "message" => "Insert Failed: " . mysql_error()
    ));
    exit;
}


/// 2. CHECK EXIST IN stock_rack_master
$finalcheck = "SELECT part_no FROM stock_rack_master 
               WHERE part_no = '$part_no'";

$final_res_check = mysql_query($finalcheck);

if ($final_res_check && mysql_num_rows($final_res_check) > 0) {

    $update = "UPDATE stock_rack_master 
               SET rack_no = CONCAT(rack_no, '/', '$rack_no')
               WHERE part_no = '$part_no'
               AND FIND_IN_SET('$rack_no', REPLACE(rack_no, '/', ',')) = 0";

    mysql_query($update);
}

/// 🔹 SUCCESS RESPONSE
echo json_encode(array(
    "is_success" => true,
    "message" => "Part added successfully",
    "data" => array(
        "part_no" => $part_no,
        "part_name" => $part_name,
        "rack_no" => $rack_no,
        "mrp" => $mrp,
        "qty" => $qty
    )
));
?>