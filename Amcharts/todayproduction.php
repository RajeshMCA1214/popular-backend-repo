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


							$querycnt1 = "SELECT SUM(`total_amt`) AS Amount, pick_category FROM pick_list_master WHERE MONTH(pick_date)=MONTH(DATE(NOW())) GROUP BY pick_category";
							$resouter1 = mysql_query($querycnt1)or die('Error:'.mysql_error());
					$i=0;
				while ($results1 = mysql_fetch_array($resouter1, MYSQL_ASSOC))
					{
					
							$responses["total_amount"] = $results1['Amount'];
							$responses["pick_category"] = $results1['pick_category'];
							$response[] = $responses;
							
						}
						echo json_encode($response);
					
?>