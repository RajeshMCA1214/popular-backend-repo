<?php
header("Content-Type: application/json");
error_reporting(E_ALL);
ini_set('display_errors', 1);

include_once 'includes/variables.php';

$user = 'administrator';
$password = 'Admin@123';

mysql_connect(DB_HOST, DB_USER, DB_PASSWORD) or die("DB Connection Failed");
mysql_select_db(DB_NAME) or die("DB Select Failed");

/// 🔹 GET & CLEAN INPUT
$employee_code = isset($_POST['employee_code']) ? trim($_POST['employee_code']) : '';
$sheet_no      = isset($_POST['sheet_no']) ? (int)$_POST['sheet_no'] : 0;
$rack_no       = isset($_POST['rack_no']) ? trim($_POST['rack_no']) : '';
$helper        = isset($_POST['helper']) ? trim($_POST['helper']) : '';

/// 🔹 VALIDATION
if ($employee_code == '' || $sheet_no == 0) {
    echo json_encode(array(
        "is_success" => false,
        "message" => "Missing required fields",
        "debug" => $_POST
    ));
    exit;
}

/// 🔹 CHECK SHEET EXISTS
$check_sheet = "SELECT slno FROM sheet_master 
                WHERE sheet_no = $sheet_no 
                AND employee_code = '$employee_code' 
                LIMIT 1";

$check_result = mysql_query($check_sheet);

if (!$check_result || mysql_num_rows($check_result) == 0) {
    echo json_encode(array(
        "is_success" => false,
        "message" => "Sheet not found",
        "debug" => array(
            "sheet_no" => $sheet_no,
            "employee_code" => $employee_code
        )
    ));
    exit;
}

/// 🔹 1. DELETE ZERO QTY
$delete_zero = "DELETE FROM stock_count 
                WHERE stock_qty = 0 
                AND sheet_no = $sheet_no
                AND employee_code = '$employee_code'";

if (!mysql_query($delete_zero)) {
    echo json_encode(array(
        "is_success" => false,
        "message" => "Delete zero qty failed",
        "error" => mysql_error()
    ));
    exit;
}

/// 🔹 2. UPDATE STOCK COUNT
$update_stock = "UPDATE stock_count SET 
                confirm_status = 1,
                helper = '$helper'
                WHERE sheet_no = $sheet_no
                AND employee_code = '$employee_code'";

if (!mysql_query($update_stock)) {
    echo json_encode(array(
        "is_success" => false,
        "message" => "Stock update failed",
        "error" => mysql_error()
    ));
    exit;
}

/// 🔹 3. GET COUNT
$count_query = "SELECT COUNT(*) as total FROM stock_count 
                WHERE sheet_no = $sheet_no
                AND employee_code = '$employee_code'";

$count_result = mysql_query($count_query);

if (!$count_result) {
    echo json_encode(array(
        "is_success" => false,
        "message" => "Count query failed",
        "error" => mysql_error()
    ));
    exit;
}

$count_row = mysql_fetch_assoc($count_result);
$total_items = $count_row['total'];

/// 🔹 4. UPDATE SHEET MASTER
$update_sheet = "UPDATE sheet_master SET
                rack_no = '$rack_no',
                no_of_item = '$total_items',
                helper = '$helper',
                confirm_status = 1
                WHERE sheet_no = $sheet_no
                AND employee_code = '$employee_code'";

$result = mysql_query($update_sheet);

if (!$result) {
    echo json_encode(array(
        "is_success" => false,
        "message" => "Sheet update failed",
        "error" => mysql_error()
    ));
    exit;
}

/// 🔥 CHECK IF ROW UPDATED
if (mysql_affected_rows() == 0) {
    echo json_encode(array(
        "is_success" => false,
        "message" => "No matching sheet row updated",
        "debug" => array(
            "sheet_no" => $sheet_no,
            "employee_code" => $employee_code
        )
    ));
    exit;
}


// ?? Create folder if not exists
/*$folderpath = "json_output/";
if (!file_exists($folderpath)) {
    mkdir($folderpath, 0777, true);
}*/

exec('net use \\\192.168.1.25\d\abspopular-honda /user:"'.$user.'" "'.$password.'" /persistent:no');
    $folderpath = '\\\192.168.1.25\\d\\abspopular-honda\\absdata\\mobileapp\\stock\\2627\\head\\';
// ?? Fetch stock data for this sheet
$get_data = "SELECT 
                sheet_no,
                part_no,
                part_name,
                rack_no,
                stock_qty,
                mrp,
                employee_code,
                helper,
                confirm_status,
                date
            FROM stock_count
            WHERE sheet_no = $sheet_no
            AND employee_code = '$employee_code' AND 
			confirm_status = '1'";

$data_result = mysql_query($get_data);

if (!$data_result) {
    echo json_encode(array(
        "is_success" => false,
        "message" => "JSON fetch failed",
        "error" => mysql_error()
    ));
    exit;
}

$data_array = array();

while ($row = mysql_fetch_assoc($data_result)) {
    $data_array[] = $row;
}

// ? Avoid empty JSON file
if (count($data_array) > 0) {

    // ?? File name using sheet_no
    $file_name = $folderpath . $sheet_no . ".json";

    file_put_contents($file_name, json_encode($data_array));
}
/// ✅ SUCCESS RESPONSE
echo json_encode(array(
    "is_success" => true,
    "message" => "Stock completed successfully",
    "total_items" => $total_items
));

?>