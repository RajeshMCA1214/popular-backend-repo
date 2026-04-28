<?php
header("Access-Control-Allow-Origin: *");
DEFINE('DB_HOST', "localhost");
DEFINE('DB_USER', "root");
DEFINE('DB_PASSWORD', "");
DEFINE('DB_NAME', "popular_honda");
$mysqli = @mysql_connect(DB_HOST, DB_USER, DB_PASSWORD) or die('Could not connect to MySQL');
@mysql_select_db(DB_NAME) or die('Could not select the database');
					$querycnt1 = "SELECT COUNT(`pick_status`) AS countvalue,pick_list_master.picker_emp_code,user_master.username FROM pick_list_master,user_master WHERE MONTH(pick_date)=MONTH(DATE(NOW())) AND pick_list_master.picker_emp_code=user_master.employee_code AND pick_list_master.pick_status='Completed' AND pick_list_master.record_status='1' GROUP BY pick_list_master.picker_emp_code";
					
					$resouter1 = mysql_query($querycnt1)or die('Error:'.mysql_error());
					$i=0;
				    while ($results1 = mysql_fetch_array($resouter1, MYSQL_ASSOC))
					{
							$responses["countvalue"] = $results1['countvalue'];
							$responses["username"] = $results1['username'];
							$response[] = $responses;
					}
					echo json_encode($response);
?>