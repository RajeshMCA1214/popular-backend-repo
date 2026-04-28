<?php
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
 
if (isset($_POST['bill_type']) && isset($_POST['compCode']) && ($_POST['employeeCode']!="") && ($_POST['usergroup'])) {

	 $usergroup=$_POST['usergroup'];

	$totalPic1 = "SELECT COUNT(*) As PickedQty FROM pick_list_master WHERE pick_status='Not Assigned' AND record_status='1' AND pick_assigned_status='0' AND  (pick_category='PRO COURIER' OR  pick_category='DIRECT') AND compcode='".$_POST['compCode']."' AND billtype='".$_POST['bill_type']."' ";
    $totalPicRes1 = mysql_query($totalPic1)or die('Error:'.mysql_error());
	$totalpicget1=mysql_fetch_assoc($totalPicRes1);
	
	$totalPic2 = "SELECT COUNT(*) As PickedQty FROM pick_list_master WHERE  pick_status='Not Assigned' AND record_status='1' AND pick_assigned_status='0' AND pick_category='ROUTE'  AND compcode='".$_POST['compCode']."' AND billtype='".$_POST['bill_type']."'";
    $totalPicRes2 = mysql_query($totalPic2)or die('Error:'.mysql_error());
	$totalpicget2=mysql_fetch_assoc($totalPicRes2);
	
	
	$totalPic3 = "SELECT COUNT(*) As PickedQty FROM pick_list_master WHERE  pick_status='Not Assigned' AND record_status='1' AND pick_assigned_status='0' AND pick_category='BOOKING'  AND compcode='".$_POST['compCode']."' AND billtype='".$_POST['bill_type']."'";
    $totalPicRes3 = mysql_query($totalPic3)or die('Error:'.mysql_error());
	$totalpicget3=mysql_fetch_assoc($totalPicRes3);
	
	$totalPic4 = "SELECT COUNT(*) As PickedQty FROM pick_list_master WHERE  pick_status='Not Assigned' AND record_status='1' AND pick_assigned_status='0' AND  pick_category='TOWN BOOKING'  AND compcode='".$_POST['compCode']."' AND billtype='".$_POST['bill_type']."' ";
    $totalPicRes4 = mysql_query($totalPic4)or die('Error:'.mysql_error());
	$totalpicget4=mysql_fetch_assoc($totalPicRes4);
	
	$totalPic5 = "SELECT COUNT(*) As PickedQty FROM pick_list_master WHERE  pick_status='Not Assigned' AND record_status='1' AND pick_assigned_status='0' AND  pick_category='SPL ROUTE'  AND compcode='".$_POST['compCode']."' AND billtype='".$_POST['bill_type']."'";
    $totalPicRes5 = mysql_query($totalPic5)or die('Error:'.mysql_error());
	$totalpicget5=mysql_fetch_assoc($totalPicRes5);
	
	$totalPic9 = "SELECT COUNT(*) As PickedQty FROM pick_list_master WHERE  pick_status='Not Assigned' AND record_status='1' AND pick_assigned_status='0' AND  pick_category='DEALER'  AND compcode='".$_POST['compCode']."' AND billtype='".$_POST['bill_type']."'";
    $totalPicRes9 = mysql_query($totalPic9)or die('Error:'.mysql_error());
	$totalpicget9=mysql_fetch_assoc($totalPicRes9);
	
	if($usergroup =='MFPicker'){
	 $totalPic7 = "SELECT 
            COUNT(plm.pick_id) As SPLBookingQty
        FROM 
            pick_list_master AS plm
        LEFT JOIN 
            pick_list_details AS pld ON pld.pick_id = plm.pick_id
        LEFT JOIN 
            rack_master AS rm ON pld.rackno = rm.rack_location
        WHERE 
            rm.status = 2
            AND plm.pick_assigned_status = '1'
            AND plm.pick_status = 'Active'
            AND plm.compcode = '".$_POST['compCode']."'
        GROUP BY 
            plm.pick_id HAVING 
    COUNT(CASE WHEN pld.pick_status = 'Active' THEN 1 END) > 0
    ";
	$totalPicRes7 = mysql_query($totalPic7)or die('Error:'.mysql_error());
    $totalpicget7=mysql_num_rows($totalPicRes7);
	}else{
	$totalPic7 = "SELECT COUNT(*) As SPLBookingQty FROM pick_list_master WHERE  pick_status='Not Assigned' AND record_status='1' AND pick_assigned_status='0' AND  pick_category='SPL BOOKING'  AND compcode='".$_POST['compCode']."' AND billtype='".$_POST['bill_type']."' ";
	$totalPicRes7 = mysql_query($totalPic7)or die('Error:'.mysql_error());
	$totalpicget7=mysql_fetch_assoc($totalPicRes7);
	}
	 
    
	
	$totalPic8 = "SELECT COUNT(*) As ALLROUTE FROM pick_list_master WHERE  pick_status='Not Assigned' AND record_status='1' AND pick_assigned_status='0'  AND compcode='".$_POST['compCode']."' AND billtype='".$_POST['bill_type']."'";
    $totalPicRes8 = mysql_query($totalPic8)or die('Error:'.mysql_error());
	$totalpicget8=mysql_fetch_assoc($totalPicRes8);
	
	 $totalPic6 = "SELECT COUNT(*) As pickedcount FROM pick_list_master WHERE picker_emp_code='".$_POST['employeeCode']."' AND pick_completed_date=date(now())  AND compcode='".$_POST['compCode']."' AND billtype='".$_POST['bill_type']."'" ;
	 $totalPicRes6 = mysql_query($totalPic6)or die('Error:'.mysql_error());
	$totalpicget6=mysql_fetch_assoc($totalPicRes6);

	 $categoryStatus = "SELECT * FROM pick_list_priority WHERE status='1'" ;
	 $resultCategory= mysql_query($categoryStatus)or die('Error:'.mysql_error());
	$getResultCategory=mysql_fetch_assoc($resultCategory);
	
	
	$selectactive = "SELECT pick_id,pick_category,pick_status FROM pick_list_master WHERE picker_emp_code='".$_POST['employeeCode']."' AND pick_assigned_status='1' AND record_status='1' AND pick_status='Active'  AND compcode='".$_POST['compCode']."' AND billtype='".$_POST['bill_type']."' ";
    $selectactiveRes = mysql_query($selectactive)or die('Error:'.mysql_error());
	$selectactiveget=mysql_fetch_assoc($selectactiveRes);
	$selectactivecnt=mysql_num_rows($selectactiveRes);
	
	
	$set = array();
  		 //$results[]={};
        $response["is_success"] = true;
        $response["messages"] = "Record Found";
		$response["Courier"] = $totalpicget1["PickedQty"];
		$response["Local"] = $totalpicget2["PickedQty"];
		$response["Outstation"]= $totalpicget3["PickedQty"];
		$response["Town"] = $totalpicget4["PickedQty"];
		$response["Special"] = $totalpicget5["PickedQty"];
		$response["Dealer"] = $totalpicget9["PickedQty"];
		$response["CategoryStatus"]=$getResultCategory;
		if($usergroup =='MFPicker'){
			$response["SpecialBooking"] =(string)$totalpicget7;
		}else{
			$response["SpecialBooking"] = $totalpicget7["SPLBookingQty"];
		}
		
		$response["ALL"] = $totalpicget8["ALLROUTE"];
		$response["pickedcount"] = $totalpicget6["pickedcount"];
		if($selectactivecnt>=1){
		$response["Active"][] = $selectactiveget;
		}
		else{
		//$response["Active"]=array();
		$response["Active"][0]["pick_id"] = "";
		$response["Active"][0]["pick_category"]= "";
    	$response["Active"][0]["pick_status"]= "";
		}
		
		echo json_encode($response);
		}
		 
else {
    // required post params is missing
    $response["error"] = true;
    $response["error_msg"] = "Required Parameters Missing!";
    echo json_encode($response);
}

// echo $val= str_replace('\\/', '/', json_encode($set));
