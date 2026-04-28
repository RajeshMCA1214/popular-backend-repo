<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json");
include_once 'includes/variables.php'; // your DB connection info




$mysqli = @mysql_connect(DB_HOST, DB_USER, DB_PASSWORD) or die('Could not connect to MySQL');
@mysql_select_db(DB_NAME) or die('Could not select the database');

if (isset($_POST['searchdata'])) {
    $search = trim($_POST['searchdata']);
    if (empty($search)) {
        echo json_encode(array(
            "is_success" => false,
            "messages" => "Search data is empty",
            "parts" => array()
        ));
        exit;
    }



    // Query rows where part_name contains the search text
    $query = "SELECT part_name FROM rack_part_master WHERE part_name LIKE '%" . mysql_real_escape_string($search) . "%'";
    $result = mysql_query($query) or die("Query Error: " . mysql_error());

    $parts = array(); // use old-style array

    if ($result && mysql_num_rows($result) > 0) {
        while ($row = mysql_fetch_assoc($result)) {
            $splitParts = explode('~', $row['part_name']); // split multiple parts
            foreach ($splitParts as $part) {
                $part = trim($part);
                if (stripos($part, $search) !== false) {
                    $parts[] = $part;
                }
            }
        }
        // Remove duplicates
        $parts = array_values(array_unique($parts));

        echo json_encode(array(
            "is_success" => true,
            "messages" => "Parts Found",
            "parts" => $parts
        ));
    } else {
        echo json_encode(array(
            "is_success" => true,
            "messages" => "No Parts Found",
            "parts" => array()
        ));
    }

    mysql_close($mysqli);

} else {
    echo json_encode(array(
        "error" => true,
        "error_msg" => "Required Parameters Missing!"
    ));
}