<?php
ini_set('display_errors', 0);
ini_set('display_startup_errors', 0);
error_reporting(0);
header("Access-Control-Allow-Origin: *");
include_once 'includes/variables.php';



$mysqli = @mysql_connect(DB_HOST, DB_USER, DB_PASSWORD) or die('Could not connect to MySQL');
@mysql_select_db(DB_NAME) or die('Could not select the database');

//$response = array("error" => FALSE);
//mysql_query("SET NAMES 'utf8'");

/**
 * Get user by Mobile and password
 */

//$_POST=json_decode(file_get_contents('php://input'), true);
    // receiving the post params
 
if (isset($_POST['itemCode'])  && isset($_POST['pickid']) && isset($_POST['pickedrate']) && isset($_POST['picked_qty'])) {

	 $querycnt = "SELECT * FROM pick_list_details  WHERE  partno='".$_POST['itemCode']."'  AND  pick_id='".$_POST['pickid']."' LIMIT 0,1 ";
    $resouter = mysql_query($querycnt)or die('Error:'.mysql_error());
	$total_records = mysql_num_rows($resouter);
	if ($total_records > 0) {
   			$pickedqty = mysql_fetch_assoc($resouter);
	 $pickedQty=$pickedqty['picked_qty']+$_POST['picked_qty'];
	 $pickedRate=$pickedqty['picked_rate']+$_POST['pickedrate'];
	 $picQty=$pickedqty['quantity'];
		
	 if($pickedQty<=$picQty){

	
  
				//$results[]={};
				$set['tascaSmartPick'][] = $results;
				$response["is_success"] = true;
				$response["messages"] = "New Pick Confirmed";
				//mysql_free_result($resouter);
			
						$queryinsert = "INSERT INTO picked_list_details (pick_id, partno, rate, rack_qrcode, part_qrcode, bin_qrcode, picked_qty, picked_date, picked_time) 
						VALUES ('".$pickedqty['pick_id']."', '".$pickedqty['partno']."', '".$_POST['pickedrate']."' , '".$_POST['rack_qrcode']."', '".$_POST['PartQRcode']."', '".$_POST['binQR']."' , '".$_POST['picked_qty']."', DATE(NOW()),TIME(NOW()))";
						
						$insresult = mysql_query($queryinsert)or die('Error:'.mysql_error());
						
						$queryinupdate = "UPDATE pick_list_details SET  picked_qty='".$pickedQty."',  picked_rate='".$pickedRate."' WHERE  pick_id='".$_POST['pickid']."'  AND  partno='".$_POST['itemCode']."' AND  record_status='1'";
						$insresult2 = mysql_query($queryinupdate)or die('Error:'.mysql_error());
					
		}
	else{
	
		
		$response["is_success"] = false;
        $response["messages"] = "Picked Item Higher Then pick Item ";
	}	
			
	}
	else
	{
		$response["is_success"] = false;
        $response["messages"] = "No Pick Item Avaialable";
		
		
	}
	
	
	
                 
	 echo json_encode($response);
	
} 
else {
    // required post params is missing
    $response["is_success"] = false;
    $response["messages"] = "Required Parameters Missing!";
    echo json_encode($response);
}

// echo $val= str_replace('\\/', '/', json_encode($set));
