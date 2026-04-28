<?php
header("Access-Control-Allow-Origin: *");
include_once 'includes/variables.php';
if ( isset($_POST['pickid'])) {

  $querycnt = "SELECT * FROM pick_list_master   WHERE  pick_assigned_status='1' AND   pick_id='".$_POST['pickid']."'";
	
   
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
		
		 $querycnt1 = "SELECT pick_list_details.* 
		 FROM pick_list_details  
		 WHERE pick_id='".$_POST['pickid']."' 
		 AND (pick_status='Not Picked' OR pick_status='Active')";

		 $resouter1 = mysql_query($querycnt1)or die('Error:'.mysql_error());
    	 $total_records1 = mysql_num_rows($resouter1);
			 if ($total_records1 >= 1) {
			 
			 
			$queryab = "SELECT pld.*,rm.status AS rackstatus, (
			SELECT COUNT(*)
			FROM pick_list_details AS sub_pld
			WHERE sub_pld.pick_id = pld.pick_id
			AND (sub_pld.pick_status = 'MFCompleted' OR sub_pld.pick_status = 'MFCancelled')
			) as pending_qty
			FROM pick_list_details AS pld
			INNER JOIN rack_master AS rm ON rm.rack_location=pld.rackno WHERE rm.status=2
			AND pld.pick_id='".$_POST['pickid']."'
			AND (pld.pick_status='Not Picked' OR pld.pick_status='Active') ORDER BY pld.rackno,pld.pick_status ASC"; 
		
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
			

		   $querycnt3 = " SELECT pld1.*,rm1.status AS rackstatus, (pld1.quantity-pld1.picked_qty) as pending_qty 
		   FROM pick_list_details AS pld1 LEFT JOIN rack_master AS rm1.rack_location=pld1.rackno
		   WHERE  pld1.pick_id='".$_POST['pickid']."' ORDER BY  pld1.rackno,pld1.pick_status ASC";
		 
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
	
	  $querycnt1 = "SELECT pick_list_details.* 
	  FROM pick_list_details  
	  WHERE pick_id='".$_POST['pickid']."' 
	  AND (pick_status='Not Picked' OR pick_status='Active')";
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