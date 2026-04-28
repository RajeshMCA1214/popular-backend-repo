<?php
/*ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
*/
header("Access-Control-Allow-Origin: *");
//include_once 'includes/variables.php';

DEFINE('DB_HOST', "localhost");
DEFINE('DB_USER', "root");
DEFINE('DB_PASSWORD', "");
DEFINE('DB_NAME', "popular_honda");


$mysqli = @mysql_connect(DB_HOST, DB_USER, DB_PASSWORD) or die('Could not connect to MySQL');
@mysql_select_db(DB_NAME) or die('Could not select the database');

//$response = array("error" => FALSE);
//mysql_query("SET NAMES 'utf8'");

/**
 * Get user by Mobile and password
 */

//$_POST=json_decode(file_get_contents('php://input'), true);
    // receiving the post params
			//	$response["Data"] = array();
					
			
							$querycnt1 = "SELECT COUNT(pick_id),pick_category FROM pick_list_master  GROUP BY pick_category";
							$resouter1 = mysql_query($querycnt1)or die('Error:'.mysql_error());
					$i=0;
				/*while ($results1 = mysql_fetch_array($resouter1, MYSQL_ASSOC))
					{
					
							$querycnt = "SELECT COALESCE( COUNT(b.part_code),0) AS PARTCNT, a.part_code FROM  assembly_batch_details AS b LEFT OUTER JOIN  part_master a ON b.part_code=a.part_code WHERE batch_date='2023-03-17' AND a.part_code='".$results1['part_code']."' GROUP BY a.part_code ";
							//'
							$resouter = mysql_query($querycnt)or die('Error:'.mysql_error());.
							
							
							
							
							
							
							
							$results2 = mysql_fetch_assoc($resouter);
							//date("d-m-Y", strtotime($originalDate));
							$responses["part_code"] = $results1['part_code'];	
							$total_records2 = mysql_num_rows($resouter);
							if($total_records2 >= 1)
							{
								$responses["part_count"] = $results2['PARTCNT'];
							}
							else
							{
								$responses["part_count"] = 0;
							}
							
							//$response = array($results2);
								
								 $response[] = $responses;
								
						}*/
						echo json_encode(mysql_fetch_array($resouter1, MYSQL_ASSOC));
							
				//	$i++;
						

	// $response["Data"] = $response;
	
	
/*
	else
	{
        //$results[]={};
        $response["is_success"] = true;
		$response["PartCode"] = array();
        echo json_encode($response, JSON_FORCE_OBJECT);

    }
	*/
/*
	$querycnt4 = "SELECT put_list_master.put_id,put_list_master.put_status, put_list_master.r_timestamp, put_list_master.put_date, customer_reg_master.customer_name, customer_reg_master.customer_code FROM put_list_master,customer_reg_master WHERE put_list_master.put_date=DATE(NOW()) AND put_list_master.company_id='".$_POST['company_id']."' AND put_list_master.warehouse_id ='".$_POST['warehouse_id']."' AND customer_reg_master.customer_id=put_list_master.customer_id AND put_list_master.put_status<>1";
    $resouter4 = mysql_query($querycnt4) or die('Error:'.mysql_error());
	$total_records4 = mysql_num_rows($resouter4);
    if ($total_records4 >= 1) {
			$response["is_success"] = true;
        	$response["putmessages"] = "Record Found";
			while ($results4 = mysql_fetch_array($resouter4, MYSQL_ASSOC)){
				$response["PendingPut"][] = $results4;
		}
	
	}
	else
	{
		$response["is_success"] = true;
        $response["putmessages"] = "No Record Found";
		$response["PendingPut"]=array();
	}
	 echo json_encode($response, JSON_UNESCAPED_SLASHES);
} 
else {
    // required post params is missing
    $response["error"] = true;
    $response["error_msg"] = "Required Parameters Missing!";
    echo json_encode($response);
}
*/
// echo $val= str_replace('\\/', '/', json_encode($set));
?>