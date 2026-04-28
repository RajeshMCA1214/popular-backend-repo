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
DEFINE('DB_NAME', "superautoforge");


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
					
				$querycnt0 = "SELECT DAY(LAST_DAY('2023-03-01')) AS DAYSCNT";
				$resouter0 = mysql_query($querycnt0)or die('Error:'.mysql_error());
				$no_of_days = mysql_fetch_array($resouter0, MYSQL_ASSOC);
							//$responses["PartCode"][$i]= $results1['part_code'];
					for($j=1; $j<=$no_of_days['DAYSCNT']; $j++)
						{
							if($j<10)
								$j= '0'.$j;
								//'.date("m").'
							$passeddates = date("Y").'-03-'.$j;
							$querycnt1 = "SELECT part_code FROM part_master WHERE record_status='1'";
							$resouter1 = mysql_query($querycnt1)or die('Error:'.mysql_error());
					$i=0;
				while ($results1 = mysql_fetch_array($resouter1, MYSQL_ASSOC))
					{
					
							$querycnt = "SELECT COALESCE( COUNT(b.part_code),0) AS PARTCNT, a.part_code FROM  assembly_batch_details AS b LEFT OUTER JOIN  part_master a ON b.part_code=a.part_code WHERE batch_date='".$passeddates."' AND a.part_code='".$results1['part_code']."' GROUP BY a.part_code ";
							//'
							$resouter = mysql_query($querycnt)or die('Error:'.mysql_error());
							$results2 = mysql_fetch_assoc($resouter);
							//date("d-m-Y", strtotime($originalDate));
							$responses["date"] = date("Y-M-d",strtotime($passeddates));	
							$total_records2 = mysql_num_rows($resouter);
							if($total_records2 >= 1)
							{
								$responses[$results1['part_code']] = $results2['PARTCNT'];
							}
							else
							{
								$responses[$results1['part_code']] = 0;
							}
							
							
							//$response = array($results2);
								
								
								
						}
						 $response[] = $responses;
							
					$i++;
						
  	}
	// $response["Data"] = $response;
	echo json_encode($response);

?>