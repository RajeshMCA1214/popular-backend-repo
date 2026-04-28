<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json");

include_once 'includes/variables.php';
$mysqli = @mysql_connect(DB_HOST, DB_USER, DB_PASSWORD) or die('Could not connect to MySQL');
@mysql_select_db(DB_NAME) or die('Could not select the database');

if (!isset($_POST['slno'])) {
   

       echo json_encode(array(
            "is_success" => false,
        "message" => "Missing slno"
        ));
        exit;
}

$slno = $_POST['slno'];

$query = "DELETE FROM stock_count WHERE slno = '$slno'";

if (mysql_query($query)) {
    echo json_encode(array(
        "is_success" => true,
        "message" => "Deleted successfully"
    ));
} else {
    echo json_encode(array(
        "is_success" => false,
        "message" => "Delete failed"
    ));
}
?>