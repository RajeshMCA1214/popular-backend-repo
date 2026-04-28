<?php
#####Class For Adding Content Management ######GetPalletMasterList
class PickMaster extends MysqlFns{
 
 /* class constructor */
 function PickMaster()
 {	
	$this->LDDisplayPath= $config['SiteGlobalPath']."class.PickMaster.php";
	global $config , $objSmarty;
	$this->MysqlFns();
	//$this->Limit = 100000;
 }
 function GetPickDetails($objArray = '')
    {
        global $objSmarty;
       $SelQuery4 = 'SELECT * FROM pick_list_master WHERE pick_id="' . $_GET['PickID'] . '"';
        $PickListmaster = $this->ExecuteQuery($SelQuery4, "select");
        $objSmarty->assign('PickListmaster', $PickListmaster);
		
		 $SelQuery4 = 'SELECT * FROM pick_list_details WHERE pick_id="' . $_GET['PickID'] . '"'; 
        $PickListdetails = $this->ExecuteQuery($SelQuery4, "select");
        $objSmarty->assign('PickListdetails', $PickListdetails);
    }

 function GetPickedDetails($objArray = '')
    {
        global $objSmarty;
       $SelQuery4 = 'SELECT * FROM pick_list_master WHERE pick_id="' . $_GET['PickID'] . '"';
        $PickListmaster = $this->ExecuteQuery($SelQuery4, "select");
        $objSmarty->assign('PickListmaster', $PickListmaster);
		
		$SelQuery4 = 'SELECT pick_list_details.partname, pick_list_details.quantity,  pick_list_details.rate as pickrate, pick_list_details.pick_status,   pick_list_details.stockqty, picked_list_details.* FROM pick_list_details,picked_list_details WHERE pick_list_details.pick_id="' . $_GET['PickID'] . '" AND picked_list_details.pick_id= pick_list_details.pick_id AND pick_list_details.partno=picked_list_details.partno';
        $PickedListdetails = $this->ExecuteQuery($SelQuery4, "select");
        $objSmarty->assign('PickedListdetails', $PickedListdetails);
    }

public function GetPendingPickCount($objArray = '')
    {
        global $objSmarty;
 $SelQuery = 'SELECT COUNT(*) as PENDING FROM `pick_list_details` WHERE `pick_id`="'.$_GET["PickID"].'" AND pick_status="Active"'; 
        $LocalPick = $this->ExecuteQuery($SelQuery, 'select');
        $objSmarty->assign('LocalPick', $LocalPick);
    }
	public function GetCompletedPickCount($objArray = '')
    {
        global $objSmarty;
   $SelQuery = 'SELECT COUNT(*) as COMPLETED FROM `pick_list_details` WHERE `pick_id`="'.$_GET["PickID"].'" AND pick_status="Completed"';
        $CompletedPick = $this->ExecuteQuery($SelQuery, 'select');
        $objSmarty->assign('CompletedPick', $CompletedPick);
    }
	
function GetLocalPickList()
	{
	global $config , $objSmarty;
	 $SelQuery2 ='SELECT pick_list_master.*, COUNT(pld.pick_id) AS ItemCnt FROM pick_list_master LEFT JOIN pick_list_details AS pld USING(pick_id) WHERE (pick_list_master.pick_category="ROUTE" OR pick_list_master.pick_category="DIRECT") AND (pick_list_master.pick_status="Not Assigned"  OR pick_list_master.pick_status="Active")GROUP BY pick_list_master.pick_id ORDER BY pick_list_master.priority,pick_list_master.pick_id ASC';
	$LocalPickList	= $this->ExecuteQuery($SelQuery2, 'select');
	$objSmarty->assign('LocalPickList', $LocalPickList);

	}
	
	function GetOutStationPickList()
	{
	global $config , $objSmarty;
	$SelQuery2 ='SELECT pick_list_master.*, COUNT(pld.pick_id) AS ItemCnt FROM pick_list_master LEFT JOIN pick_list_details AS pld USING(pick_id)  WHERE pick_list_master.pick_category="BOOKING" AND (pick_list_master.pick_status="Not Assigned"  OR pick_list_master.pick_status="Active") GROUP BY pick_list_master.pick_id ORDER BY pick_list_master.priority,pick_list_master.pick_id ASC';
	$BookingPickList	= $this->ExecuteQuery($SelQuery2, 'select');
	$objSmarty->assign('BookingPickList', $BookingPickList);
	
	}
	function GetTownPickList()
	{
	global $config , $objSmarty;
	 $SelQuery2 ='SELECT pick_list_master.*, COUNT(pld.pick_id) AS ItemCnt FROM pick_list_master LEFT JOIN pick_list_details AS pld USING(pick_id) WHERE pick_list_master.pick_category="TOWN BOOKING" AND (pick_list_master.pick_status="Not Assigned"  OR pick_list_master.pick_status="Active")GROUP BY pick_list_master.pick_id ORDER BY pick_list_master.priority,pick_list_master.pick_id ASC';
	$TownPickList	= $this->ExecuteQuery($SelQuery2, 'select');
	$objSmarty->assign('TownPickList', $TownPickList);

	}
	function GetCourierPickList()
	{
	global $config , $objSmarty;
	$SelQuery2 ='SELECT pick_list_master.*, COUNT(pld.pick_id) AS ItemCnt FROM pick_list_master LEFT JOIN pick_list_details AS pld USING(pick_id) WHERE pick_list_master.pick_category="PRO COURIER" AND (pick_list_master.pick_status="Not Assigned"  OR pick_list_master.pick_status="Active")GROUP BY pick_list_master.pick_id ORDER BY pick_list_master.priority,pick_list_master.pick_id ASC';
	$CourierPickList	= $this->ExecuteQuery($SelQuery2, 'select');
	$objSmarty->assign('CourierPickList', $CourierPickList);

	}
	function GetPickList()
	{
	global $config , $objSmarty;
	$SelQuery2 ='SELECT * FROM pick_list_master WHERE pick_status="Not Assigned"  OR pick_status="Active" GROUP BY pick_id ORDER BY pick_id ASC';
	$PickList	= $this->ExecuteQuery($SelQuery2, 'select');
	$objSmarty->assign('PickList', $PickList);

	}
function CheckCrate($CrateName)	
	{
	
	global $config , $objSmarty;
	$MatCheck ="SELECT * FROM crate_master WHERE record_status='1' AND crate_name='".$CrateName."'";
	$MatCheckExe = $this->ExecuteQuery($MatCheck,"select");
	if(!empty($MatCheckExe) && is_array($MatCheckExe))
		return false;
	else
		return true;
	}	

function InsertCrate($objArray)
	{
//	echo $objArray['crate_name'];exit;
	global $config, $objSmarty,$_POST;
	if($this->CheckCrate(trim(addslashes($objArray['crate_name']))))
			{
				$InsCatMas="INSERT INTO crate_master(crate_name,
														dimension,
														length,
														height,
														breadth,
														record_status) 
											VALUES('".$objArray['crate_name']."',
													'".$objArray['dimension']."',
													'".$objArray['length']."',
													'".$objArray['height']."',
													'".$objArray['breadth']."',
													'".$objArray['checkVal']."')";
			$this->ExecuteQuery($InsCatMas,"insert");
			$success = 'Created Successfully..!';
			header("Location:./cratelist.php?q_mode=insert&message=success");
			}
			else
			{
			$error = 'Already Exists..!';			
			header("Location:./cratelist.php?&error=".$error);
			}
		}
		
function AjaxUpdatePriority()
	{
		global $objSmarty;
		
		$UpdatePriority = 'UPDATE `pick_list_master` SET priority="'.$_POST["priority"].'" WHERE pick_id ="'.trim($_POST["pick_id"]).'" ' ;
		$UpdatePriorityRes		= $this->ExecuteQuery($UpdatePriority, "update");
        echo json_encode("Success");
	}
function AjaxGetPriority($objArray)
	{
	global $config, $objSmarty,$_POST;
	//echo json_encode("Hids");exit;
	$Priority ='SELECT priority FROM `pick_list_master` WHERE pick_id <>"'.$_POST["pick_id"].'" AND billdate="'.$_POST["billdate"].'" AND pick_status="Not Assigned" AND pick_category="'.$_POST["pickcategory"].'" AND priority<"'.$_POST["oldpriority"].'"';
	$PriorityList = $this->ExecuteQuery($Priority,"select");
	//$Material = array();
	foreach($PriorityList as $keys=>$value)
		{
			//$Material[] = $Materials[$keys]["customer_part_code"];
			$plist .='<option value="'.$PriorityList[$keys]["priority"].'">'.$PriorityList[$keys]["priority"].'</option>';
		}
		echo json_encode($plist);
	}	
function EditCrate($CatIns)
		{
		/*echo "sdfsfsf";  exit;*/
		 global $objSmarty, $config, $_POST,$_GET;
        $tbl = $config['DBPrefix'];
		$UpCatMas="UPDATE crate_master SET
												crate_name='".$CatIns['crate_name']."',
												dimension='".$CatIns['dimension']."',
												length='".$CatIns['length']."',
												height='".$CatIns['height']."',
												breadth='".$CatIns['breadth']."',
												record_status='".$CatIns['checkVal']."'
												WHERE Slno='".$_GET['crateNo']."'";  
		$this->ExecuteQuery($UpCatMas,"update");
		
		$success = 'Updated Successfully..!';
		header("Location:./cratelist.php?q_mode=update&message=success");
		
		/*$cdate = date('Y-m-d');
		$ctime = date('h:i:sa');
			
		/* For record delete log maintenance(written in text file) by shanmugakani
		$data = PHP_EOL."Action Done By:".$_SESSION['UserName'].','."Action:Update".','."Table Name:part_master".','."Record ID:".$_GET['MaterialId'].','."Date:".$cdate.','."Time:".$ctime;
			
		$fp = fopen('RecordsLog.txt', 'a');
		fwrite($fp, $data);
		fclose($fp);*/
			}		

function localPickDelete(){
  global $objSmarty;
		 
		  $DelQuery2 = "DELETE FROM `pick_list_master` WHERE  pick_id='".$_POST['bid']."' ";
         $this->ExecuteQuery($DelQuery2, 'delete');
		 
		 if($DelQuery2){
		  $DelQuery1 = "DELETE FROM `pick_list_details` WHERE  pick_id='".$_POST['bid']."' ";
         $this->ExecuteQuery($DelQuery1, 'delete');
		 
		 }
		 else
		 {
		 		echo json_encode("Details Table Can't Delete");
		 }
		echo json_encode("Deleted Successfully");
	 }


function AjaxUpdateStatus()
{
		global $objSmarty;
              if($_POST["status"]=="Not Assigned"){
			   $UpdatestatusDetails = 'UPDATE `pick_list_details` SET 
									pick_status="Not Picked",
									picked_qty="",
									picked_date="",
									picked_time="",
									bin_qrcode="",
									r_timestamp="",
									picked_rate="00.00"
				WHERE pick_id ="'.trim($_POST["pick_id"]).'" ' ;  
		        $UpdatestatusDetailsRes= $this->ExecuteQuery($UpdatestatusDetails, "update");
				
			  if($UpdatestatusDetails){
				 $Updatestatus = 'UPDATE `pick_list_master` SET 
									pick_status="'.$_POST["status"].'",
									picker_emp_code="",
									pick_assign_date="",
									pick_assign_time="",
									pick_completed_date="",
									pick_completed_time="",
									pick_assigned_status="0",
									picked_rate="00.00",
									pickitem_pending_qty="0",
									r_timestamp="",
									pickitem_completed_qty="0" 
				WHERE pick_id ="'.trim($_POST["pick_id"]).'" ' ;  
		$UpdatestatusRes= $this->ExecuteQuery($Updatestatus, "update");
        echo json_encode("Success");}
		
        }
	                else if($_POST["status"]=="Completed"){
	                        $Updatestatu = 'UPDATE `pick_list_master` SET pick_status="'.$_POST["status"].'" WHERE pick_id ="'.trim($_POST["pick_id"]).'" ' ;  
		                    $UpdatestatusRe= $this->ExecuteQuery($Updatestatu, "update");
                    echo json_encode("Success");
		}
	}
	function GetMissingPickLsit()
	{
	global $config , $objSmarty;
	$SelQuerys2 ='SELECT pick_id,pick_category,pick_status FROM pick_list_details WHERE pick_id NOT IN (SELECT pick_id from pick_list_master) GROUP BY pick_id';
	$missinglist	= $this->ExecuteQuery($SelQuerys2, 'select');
	$objSmarty->assign('missinglist', $missinglist);

	}
}
?>

