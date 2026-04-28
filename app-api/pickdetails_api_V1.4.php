<?php
header("Access-Control-Allow-Origin: *");
include_once 'includes/variables.php';



$mysqli = @mysql_connect(DB_HOST, DB_USER, DB_PASSWORD) or die('Could not connect to MySQL');
@mysql_select_db(DB_NAME) or die('Could not select the database');


 
if (isset($_POST['compCode']) && isset($_POST['employeeCode'])  && isset($_POST['category'])   && isset($_POST['pickid'])) {


		if($_POST['category']=='PRO COURIER'){
 $querycnt = "SELECT * FROM pick_list_master  WHERE  pick_assigned_status='1' AND (pick_category='".$_POST['category']."' OR pick_category='DIRECT')  AND picker_emp_code='".$_POST['employeeCode']."' AND  compcode='".$_POST['compCode']."' AND  pick_id='".$_POST['pickid']."'";
 
 
  }
else{
    $querycnt = "SELECT * FROM pick_list_master  WHERE  pick_assigned_status='1' AND pick_category='".$_POST['category']."' AND picker_emp_code='".$_POST['employeeCode']."' AND  compcode='".$_POST['compCode']."' AND  pick_id='".$_POST['pickid']."'";
	
   }
    $resouter = mysql_query($querycnt)or die('Error:'.mysql_error());
    $set = array();
    $total_records = mysql_num_rows($resouter);
	
	
	$i = 0;
    $results='';
    if ($total_records >= 1) {
  
		$set['tascaSmartPick'][] = $results;
        $response1["is_success"] = true;
        $response1["messages"] = "Record Found";

		while ($results = mysql_fetch_array($resouter, MYSQL_ASSOC)){
				$response1["PickListMaster"][$i] = $results;
				
		$i++;
		}
		
		 $querycnt1 = "SELECT pick_list_details.* FROM pick_list_details  WHERE pick_id='".$_POST['pickid']."' AND (pick_status='Not Picked' OR pick_status='Active' OR pick_status='MFCancelled' OR pick_status='MFCompleted')";
		 $resouter1 = mysql_query($querycnt1)or die('Error:'.mysql_error());
    	 $total_records1 = mysql_num_rows($resouter1);
			 if ($total_records1 >= 1) {
			 
			 
   		 $queryab = "SELECT pld.*,rm.status AS rackstatus, (pld.quantity-pld.picked_qty) as pending_qty 
		FROM pick_list_details AS pld LEFT JOIN rack_master AS rm ON rm.rack_location=pld.rackno
		WHERE  pld.pick_id='".$_POST['pickid']."' 
		AND (pld.pick_status='Not Picked' OR pld.pick_status='Active' OR pld.pick_status='MFCancelled' OR pld.pick_status='MFCompleted')  
		ORDER BY  pld.rackno,pld.pick_status ASC";
		
		 $resultab = mysql_query($queryab)or die('Error:'.mysql_error());
    	 $totalrec_ab = mysql_num_rows($resultab);
		 $ab = 0;
   		 $resultsab='';
    		if($totalrec_ab >= 1) {
				while ($resultsab = mysql_fetch_array($resultab, MYSQL_ASSOC)){
				$response["PickListDetails"][$ab] = $resultsab;
				$ab++;
				}
				}
			
		 }
	
		else{
			
	
		//    $querycnt3 = " SELECT pld1.*,rm1.status AS rackstatus, (pld1.quantity-pld1.picked_qty) as pending_qty 
		//    FROM pick_list_details AS pld1 LEFT JOIN rack_master AS rm1 ON rm1.rack_location=pld1.rackno
		//    WHERE  pld1.pick_id='".$_POST['pickid']."' 
		//    ORDER BY  pld1.rackno,pld1.pick_status ASC";

		$querycnt3 = "
SELECT 
    pld1.*, 
    rm1.status AS rackstatus, 
    (pld1.quantity - pld1.picked_qty) AS pending_qty,
    SUBSTRING(pld1.rackno, 1, 1) AS row,
    SUBSTRING(pld1.rackno, 2, 1) AS rack,
    SUBSTRING(pld1.rackno, 2, 2) AS rack2
FROM 
    pick_list_details AS pld1
LEFT JOIN 
    rack_master AS rm1 
    ON rm1.rack_location = pld1.rackno
WHERE 
    pld1.pick_id = '".$_POST['pickid']."'
ORDER BY 
    SUBSTRING(pld1.rackno,2,10)*1, 
    row, 
    CAST(rack2 AS UNSIGNED) ASC, 
    pld1.pick_status ASC
";

		    //  $querycnt3 = " SELECT pick_list_details.*, SUBSTRING(rackno, 1, 1) AS row, 
			//  SUBSTRING(rackno, 2, 1) AS rack, SUBSTRING(rackno, 2, 2) AS 
			//  rack2, (quantity-picked_qty) as pending_qty 
			//  FROM pick_list_details 
			//  WHERE  pick_id='".$_POST['pickid']."' ORDER BY SUBSTRING(rackno,2,10)*1, row, CAST(rack2 AS UNSIGNED) ASC";

		   

		 
	$resouter3 = mysql_query($querycnt3)or die('Error:'.mysql_error());
    $total_records3 = mysql_num_rows($resouter3);
	$k = 0;
    $results3='';
    if ($total_records3 >= 1) {
				while ($results3 = mysql_fetch_array($resouter3, MYSQL_ASSOC)){
				$response["PickListDetails"][$k] = $results3;
				$k++;
				}
				}
			else{
				$response["is_success"] = true;
        		$response["messages"] = "No Details Record Found";
				$response["PickLisDetails"] = array();
				}
		}
		
    }
	
	else
	{
        //$results[]={};
        $response["is_success"] = true;
        $response["messages"] = "No Record Found";
		$response["PickListMaster"] = array();
       

    }
	
	  $querycnt1 = "SELECT pld2.*,rm2.status AS rackstatus 
	  FROM pick_list_details AS pld2 LEFT JOIN rack_master AS rm2 ON rm2.rack_location=pld2.rackno
	  WHERE pld2.pick_id='".$_POST['pickid']."' 
	  AND (pld2.pick_status='Not Picked' OR pld2.pick_status='Active' OR pld2.pick_status='MFCancelled' OR pld2.pick_status='MFCompleted')";
		 $resouter1 = mysql_query($querycnt1)or die('Error:'.mysql_error());
    	 $total_records1 = mysql_num_rows($resouter1);
			 if ($total_records1 >= 1) {
		if(count($response["PickListDetails"])>=5){
		$response1["PickListDetails"] = array_slice($response["PickListDetails"], 0,5);            
	    echo json_encode($response1);
		}
		else if(count($response["PickListDetails"])==4)
		{
		$response1["PickListDetails"] = array_slice($response["PickListDetails"], 0,4);            
	    echo json_encode($response1);
		}
		else if(count($response["PickListDetails"])==3)
		{
		$response1["PickListDetails"] = array_slice($response["PickListDetails"], 0,3);            
	    echo json_encode($response1);
		}
		else if(count($response["PickListDetails"])==2)
		{
		$response1["PickListDetails"] = array_slice($response["PickListDetails"], 0,2);            
	    echo json_encode($response1);
		}
		else if(count($response["PickListDetails"])==1)
		{
		$response1["PickListDetails"] = array_slice($response["PickListDetails"], 0,1);            
	    echo json_encode($response1);
		}
		}
		else{
		
		$response1["PickListDetails"] = $response["PickListDetails"]; 
		echo json_encode($response1);
		}
	
} 
else {
    // required post params is missing
    $response["error"] = true;
    $response["error_msg"] = "Required Parameters Missing!";
    echo json_encode($response);
}

?>