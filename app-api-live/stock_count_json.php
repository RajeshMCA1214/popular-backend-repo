<?php

header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json");

error_reporting(E_ALL);
ini_set('display_errors', 1);

include_once 'includes/variables.php';

$conn = mysql_connect(DB_HOST, DB_USER, DB_PASSWORD);
mysql_select_db(DB_NAME, $conn);

date_default_timezone_set("Asia/Kolkata");

$folder = "json_output/";
if (!file_exists($folder)) {
    mkdir($folder, 0777, true);
}

// ?? Get sheet numbers
$sheetQuery = "SELECT DISTINCT sheet_no FROM stock_count";
$sheetResult = mysql_query($sheetQuery);

if (!$sheetResult) {
    die("Sheet Query Error: " . mysql_error());
}

$response = array();

while ($sheetRow = mysql_fetch_assoc($sheetResult)) {

    $sheet_no = $sheetRow['sheet_no'];

    // ?? IMPORTANT FIXES HERE
    $dataQuery = "SELECT * FROM stock_count WHERE sheet_no = '$sheet_no'";
    // TRY ALSO:
    // $dataQuery = "SELECT * FROM stock_count WHERE sheet_no = $sheet_no";

    $dataResult = mysql_query($dataQuery);

    if (!$dataResult) {
        die("Data Query Error: " . mysql_error());
    }

    $dataArray = array();

    while ($row = mysql_fetch_assoc($dataResult)) {
        $dataArray[] = $row;
    }

    // ?? Skip empty
    if (count($dataArray) == 0) {
        continue;
    }

    $fileName = $folder . $sheet_no . ".json";

    file_put_contents($fileName, json_encode($dataArray));

    $response[] = array(
        "sheet_no" => $sheet_no,
        "file" => $fileName,
        "count" => count($dataArray)
    );
}

echo json_encode(array(
    "status" => "success",
    "total_sheets" => count($response),
    "files" => $response
));