<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json");

include_once 'includes/variables.php';

mysql_connect(DB_HOST, DB_USER, DB_PASSWORD);
mysql_select_db(DB_NAME);

if (
    isset($_POST['employee_code']) &&
    isset($_POST['rack_no']) &&
    isset($_POST['sheet_no']) &&
    isset($_POST['part_name']) &&
    isset($_POST['part_no'])
) {

    $employee_code = mysql_real_escape_string($_POST['employee_code']);
    $rack_no       = mysql_real_escape_string($_POST['rack_no']);
    $sheet_no      = mysql_real_escape_string($_POST['sheet_no']);
    $part_no       = mysql_real_escape_string($_POST['part_no']);
    $part_name     = mysql_real_escape_string($_POST['part_name']);
    $qty           = isset($_POST['qty']) ? mysql_real_escape_string($_POST['qty']) : 0;
    $mrp           = isset($_POST['mrp']) ? mysql_real_escape_string($_POST['mrp']) : 0;

    /// 🔹 1. CHECK DUPLICATE (same rack + part + employee)
    $check_query = "SELECT slno FROM stock_count 
                    WHERE employee_code = '$employee_code'
                    AND rack_no = '$rack_no'
                    AND part_no = '$part_no'
                    AND confirm_status = 0
                    LIMIT 1";

    $check_result = mysql_query($check_query);

    if ($check_result && mysql_num_rows($check_result) > 0) {
        echo json_encode(array(
            "is_success" => false,
            "type" => "duplicate",
            "message" => "Already scanned this part"
        ));
        exit;
    }

    /// 🔹 2. CHECK FIRST TIME RACK ENTRY IN SHEET_MASTER
    $sheet_check = "SELECT slno FROM sheet_master 
                    WHERE sheet_no = '$sheet_no'
                    AND employee_code = '$employee_code'
                    AND confirm_status = 0
                    LIMIT 1";

    $sheet_result = mysql_query($sheet_check);

    if (!$sheet_result || mysql_num_rows($sheet_result) == 0) {

        /// 🔥 FIRST TIME → INSERT INTO SHEET_MASTER
        $insert_sheet = "INSERT INTO sheet_master 
            (sheet_no, rack_no, no_of_item, employee_code, confirm_status, date, r_timestamp)
            VALUES (
                '$sheet_no',
                '$rack_no',
                0,
                '$employee_code',
                0,
                NOW(),
                NOW()
            )";

        mysql_query($insert_sheet);
    }

    /// 🔹 3. INSERT STOCK
    $insert_query = "INSERT INTO stock_count 
    (employee_code, sheet_no, part_no, part_name, stock_qty, mrp, rack_no, confirm_status, date, r_timestamp)
    VALUES (
        '$employee_code',
        '$sheet_no',
        '$part_no',
        '$part_name',
        '$qty',
        '$mrp',
        '$rack_no',
        0,
        NOW(),
        NOW()
    )";

    if (mysql_query($insert_query)) {

        /// 🔹 4. UPDATE ITEM COUNT
        $update_sheet = "UPDATE sheet_master SET 
                        no_of_item = no_of_item + 1,
                        rack_no = '$rack_no'
                        WHERE sheet_no = '$sheet_no'
                        AND employee_code = '$employee_code'
                        AND confirm_status = 0";

        mysql_query($update_sheet);

        echo json_encode(array(
            "is_success" => true,
            "message" => "Stock added successfully"
        ));

    } else {
        echo json_encode(array(
            "is_success" => false,
            "message" => "Insert failed",
            "error" => mysql_error()
        ));
    }

} else {
    echo json_encode(array(
        "is_success" => false,
        "message" => "Required parameters missing"
    ));
}
?>