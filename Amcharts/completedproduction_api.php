<?php
header("Access-Control-Allow-Origin: *");
DEFINE('DB_HOST', "localhost");
DEFINE('DB_USER', "root");
DEFINE('DB_PASSWORD', "");
DEFINE('DB_NAME', "popular_honda");

$mysqli = @mysql_connect(DB_HOST, DB_USER, DB_PASSWORD) or die('Could not connect to MySQL');
@mysql_select_db(DB_NAME) or die('Could not select the database');
							$querycnt1 = "SELECT COUNT(`pick_id`) AS countvalue,pick_category FROM pick_list_master WHERE pick_date=DATE(NOW()) AND record_status='1' AND pick_status='Completed' GROUP BY pick_category";
							
							$resouter1 = mysql_query($querycnt1)or die('Error:'.mysql_error());
					$i=0;
				    while ($results1 = mysql_fetch_array($resouter1, MYSQL_ASSOC))
					{
					
							$responses["pick_category"] = $results1['pick_category'];
							$responses["Complted"] = $results1['countvalue'];
							$response[] = $responses;
							
						}
						echo json_encode($response);
					
?>