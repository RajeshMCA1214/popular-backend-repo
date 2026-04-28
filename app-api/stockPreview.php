<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json");

include_once 'includes/variables.php';

// DB CONNECTION
$conn = @mysql_connect(DB_HOST, DB_USER, DB_PASSWORD) or die('DB Connection Failed');
@mysql_select_db(DB_NAME) or die('DB Selection Failed');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    if (isset($_POST['employeeCode']) && isset($_POST['rack_no'])) {

        $employeeCode = trim($_POST['employeeCode']);
        $rack_no = trim($_POST['rack_no']);

        if ($employeeCode == "" || $rack_no == "") {
            echo json_encode(array(
                "status" => false,
                "message" => "employeeCode and rack_no required"
            ));
            exit;
        }

        $employeeCode = mysql_real_escape_string($employeeCode);
        $rack_no = mysql_real_escape_string($rack_no);

        $sql = "SELECT slno, sheet_no, part_no,part_name, rack_no, stock_qty, mrp, employee_code, confirm_status, date 
                FROM stock_count
                WHERE employee_code = '$employeeCode'
                AND rack_no = '$rack_no'
                AND confirm_status = 0";

        $result = mysql_query($sql);

        if ($result && mysql_num_rows($result) > 0) {

            $data = array(); // ✅ FIXED HERE

            while ($row = mysql_fetch_assoc($result)) {
                $data[] = $row;
            }

            echo json_encode(array(
                "status" => true,
                "message" => "Data Found",
                "count" => count($data),
                "data" => $data
            ));

        } else {
            echo json_encode(array(
                "status" => false,
                "message" => "No Data Found",
                "data" => array()
            ));
        }

    } else {
        echo json_encode(array(
            "status" => false,
            "message" => "Missing Parameters"
        ));
    }

} else {
    echo json_encode(array(
        "status" => false,
        "message" => "Invalid Request Method"
    ));
}
?>