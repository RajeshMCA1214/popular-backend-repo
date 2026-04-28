<?php
ini_set('display_errors', 0);
ini_set('display_startup_errors', 0);
error_reporting(0);
header("Access-Control-Allow-Origin: *");
include_once 'includes/variables.php';




 
if (isset($_POST['slno']) &&  isset($_POST['cancelReason']) && isset($_POST['pickid'])) {

	$queryupdate= "UPDATE pick_list_details 
				SET  pick_status='MFCancelled',
				remarks='".$_POST['cancelReason']."', 
				picked_date=CURDATE(),  
				picked_time=CURTIME()
				WHERE Slno='".$_POST['slno']."'";
				$update = mysql_query($queryupdate)or die('Error:'.mysql_error());

				$getcount="SELECT * FROM pick_list_details AS pld 
				INNER JOIN rack_master AS rm ON rm.rack_location=pld.rackno WHERE rm.status=2 
				AND pld.pick_id='".$_POST['pickid']."'
				HAVING COUNT(CASE WHEN pld.pick_status = 'Active' THEN 1 END) > 0";

				 $resouter = mysql_query($getcount)or die('Error:'.mysql_error());
   				 $total_records = mysql_num_rows($resouter);
				 if ($total_records >= 1) {
					$response["is_success"] = true;
					$response["messages"] = "Record Available";
				 }else{
					$response["is_success"] = true;
					$response["messages"] = "Record Complited";
				 }
				
				echo json_encode($response);


	
}
 
else {
    // required post params is missing
    $response["is_success"] = false;
    $response["messages"] = "Required Parameters Missing!";
    echo json_encode($response);
}

?>
