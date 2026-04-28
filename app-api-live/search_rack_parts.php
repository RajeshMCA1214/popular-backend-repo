<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json");

include_once 'includes/variables.php';

mysql_connect(DB_HOST, DB_USER, DB_PASSWORD);
mysql_select_db(DB_NAME);

if (isset($_POST['rack_no']) && isset($_POST['employee_code'])) {

    $rack_no = mysql_real_escape_string(trim($_POST['rack_no']));
    $employee_code = mysql_real_escape_string(trim($_POST['employee_code']));

    if ($rack_no == "" || $employee_code == "") {
        echo json_encode(array(
            "is_success" => false,
            "message" => "Rack No / Employee required"
        ));
        exit;
    }

    /// 🔹 1. CHECK ALREADY COMPLETED
    $check_complete = "SELECT slno FROM sheet_master 
                       WHERE rack_no = '$rack_no'
                       AND employee_code = '$employee_code'
                       AND confirm_status = 1
                       LIMIT 1";

    $res_complete = mysql_query($check_complete);

    if ($res_complete && mysql_num_rows($res_complete) > 0) {

        // ❌ ALREADY COMPLETED
        echo json_encode(array(
            "is_success" => false,
            "type" => "completed",
            "message" => "This rack is already completed"
        ));
        exit;
    }


    $sql0 = "SELECT * 
            FROM sheet_master sm
            WHERE sm.rack_no LIKE '%$rack_no%'
            AND confirm_status='0'";

    $result0 = mysql_query($sql0);
      if ($result0 && mysql_num_rows($result0) > 0) {
    

      
    /// 🔹 2. FETCH PARTS (EXCLUDE SCANNED)
    $sql = "SELECT * 
            FROM stock_rack_master rm
            WHERE rm.rack_no LIKE '%$rack_no%'

            AND rm.part_no NOT IN (
                SELECT sc.part_no 
                FROM stock_count sc
                WHERE sc.employee_code = '$employee_code'
                AND sc.rack_no = '$rack_no'
                AND sc.confirm_status = 0
            )
            GROUP BY rm.part_no";

    $result = mysql_query($sql);

    if ($result && mysql_num_rows($result) > 0) {

        $data = array();

        while ($row = mysql_fetch_assoc($result)) {
            $data[] = $row;
        }

        echo json_encode(array(
            "is_success" => true,
            "data" => $data
        ));

    } else {
          echo json_encode(array(
            "is_success" => true,
            "message" => "Pls Check Preview Page"
        ));
    }

      } 
      else
        {

      /// 🔹 2. FETCH PARTS (EXCLUDE SCANNED)
    $sql = "SELECT * 
            FROM stock_rack_master rm
            WHERE rm.rack_no LIKE '%$rack_no%'

            AND rm.part_no NOT IN (
                SELECT sc.part_no 
                FROM stock_count sc
                WHERE sc.employee_code = '$employee_code'
                AND sc.rack_no = '$rack_no'
                AND sc.confirm_status = 0
            )
            GROUP BY rm.part_no";

    $result = mysql_query($sql);

    if ($result && mysql_num_rows($result) > 0) {

        $data = array();

        while ($row = mysql_fetch_assoc($result)) {
            $data[] = $row;
        }

        echo json_encode(array(
            "is_success" => true,
            "data" => $data
        ));

    } else {
          echo json_encode(array(
            "is_success" => false,
            "message" => "No Record Found"
        ));
    }


        }

} else {
    echo json_encode(array(
        "is_success" => false,
        "message" => "Invalid request"
    ));
}
?>