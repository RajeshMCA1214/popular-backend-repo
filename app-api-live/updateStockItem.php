<?php
header("Content-Type: application/json");

include_once 'includes/variables.php';

$conn = mysql_connect(DB_HOST, DB_USER, DB_PASSWORD);
mysql_select_db(DB_NAME);

$part_no = $_POST['part_no'];
$sheet_no = $_POST['sheet_no'];
$employee_code = $_POST['employee_code'];
$qty = $_POST['qty'];
$mrp = $_POST['mrp'];

$query = "UPDATE stock_count SET 
            stock_qty = '$qty',
            mrp = '$mrp'
          WHERE part_no = '$part_no'
          AND sheet_no = '$sheet_no'
          AND employee_code = '$employee_code'
          AND confirm_status = 0";

if (mysql_query($query)) {
    echo json_encode(array("is_success" => true));
} else {
    echo json_encode(array(
        "is_success" => false,
        "error" => mysql_error()
    ));
}
?>