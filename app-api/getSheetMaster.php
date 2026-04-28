<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json");

include_once 'includes/variables.php';

$mysqli = @mysql_connect(DB_HOST, DB_USER, DB_PASSWORD) or die('Could not connect to MySQL');
@mysql_select_db(DB_NAME) or die('Could not select the database');

if (isset($_POST['employee_code'])) {

    $employee_code = mysql_real_escape_string($_POST['employee_code']);

    if (empty($employee_code)) {
        echo json_encode(array(
            "is_success" => false,
            "message" => "Employee code empty"
        ));
        exit;
    }

    /// 🔹 1. CHECK EXISTING SHEET
    $check_query = "SELECT * FROM sheet_master 
                    WHERE employee_code = '$employee_code' 
                    AND confirm_status = 0 
                    LIMIT 1";

    $check_result = mysql_query($check_query);

    if ($check_result && mysql_num_rows($check_result) > 0) {

        $sheet = mysql_fetch_assoc($check_result);
        $sheet_no = $sheet['sheet_no'];

        /// 🔹 2. FETCH STOCK COUNT DATA
        $stock_query = "SELECT * FROM stock_count 
                        WHERE employee_code = '$employee_code'
                        AND sheet_no = '$sheet_no'
                        AND confirm_status = 0";

        $stock_result = mysql_query($stock_query);

        $stock_data = array();

        if ($stock_result && mysql_num_rows($stock_result) > 0) {
            while ($row = mysql_fetch_assoc($stock_result)) {
                $stock_data[] = $row;
            }
        }

        echo json_encode(array(
            "is_success" => true,
            "type" => "existing",
            "sheet_data" => $sheet,
            "stock_data" => $stock_data
        ));

        mysql_close($mysqli);
        exit;
    }

    /// 🔹 3. GET NEXT SHEET NO
    $max_query = "SELECT MAX(sheet_no) as max_sheet FROM sheet_master";
    $max_result = mysql_query($max_query);
    $max_row = mysql_fetch_assoc($max_result);

    $next_sheet_no = ($max_row['max_sheet'] != null) ? $max_row['max_sheet'] + 1 : 1;

    /// 🔹 4. INSERT NEW SHEET
    $insert_query = "INSERT INTO sheet_master 
    (sheet_no, no_of_item, max_of_item_limite, employee_code, helper, confirm_status, date, r_timestamp)
    VALUES (
        '$next_sheet_no',
        0,
        0,
        '$employee_code',
        '',
        0,
        NOW(),
        NOW()
    )";

    if (mysql_query($insert_query)) {

        $new_id = mysql_insert_id();

        $get_new = mysql_query("SELECT * FROM sheet_master WHERE slno = '$new_id'");
        $new_sheet = mysql_fetch_assoc($get_new);

        echo json_encode(array(
            "is_success" => true,
            "type" => "new",
            "sheet_data" => $new_sheet,
            "stock_data" => array() // empty
        ));

    } else {
        echo json_encode(array(
            "is_success" => false,
            "message" => "Insert failed"
        ));
    }

    mysql_close($mysqli);

} else {
    echo json_encode(array(
        "is_success" => false,
        "message" => "Required parameter missing"
    ));
}
?>