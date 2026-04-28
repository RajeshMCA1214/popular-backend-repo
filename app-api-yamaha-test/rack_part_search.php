<?php
header("Access-Control-Allow-Origin: *");
include_once 'includes/variables.php';
 
if (isset($_POST['searchdata'])) {
  $querycnt = "SELECT rack_location,part_name
        FROM rack_part_master 
        WHERE rack_location LIKE  '".$_POST['searchdata']."%' OR part_name LIKE '%".$_POST['searchdata']."%'";
    $resouter = mysql_query($querycnt)or die('Error:'.mysql_error());
    $set = array();
    $total_records = mysql_num_rows($resouter);
	$i = 0;
    $results='';
    if ($total_records >= 1) {
        //$results[]={};
		$set['tascaSmartPick'][] = $results;
        $response["is_success"] = true;
        $response["messages"] = "Record Found";
		while ($results = mysql_fetch_array($resouter, MYSQL_ASSOC)){
				$response["AssignedPickList"][$i] = $results;
		$i++;
		}

    }
	else
	{
        //$results[]={};
        $response["is_success"] = true;
        $response["messages"] = "No Record Found";
		$response["AssignedPickList"] = array();
    }              
	 echo json_encode($response);
} 
else {
    // required post params is missing
    $response["error"] = true;
    $response["error_msg"] = "Required Parameters Missing!";
    echo json_encode($response);
}