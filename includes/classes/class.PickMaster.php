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
 
 function ReSync($objArray = '')
    {
		$user = 'administrator';
        $password = 'admin@123';
	global $config , $objSmarty;
	
	$date=$_POST['pick_date'];
//	$date=date_create(date("Y-m-d"));
	$folder = date_format($date,"dmY");
//	$path = 'C:/wamp/www/popular_main/csv\\';
//	$files1 = glob("F:\wamp\www\popular_main\csv\\*.CSV");
    exec('net use \\\192.168.1.25\d\abspopular-honda /user:"'.$user.'" "'.$password.'" /persistent:no');
	$filepath = '\\\192.168.1.25\\d\\abspopular-honda\\absdata\\mobileapp_pick\\head\\'.$folder.'\\';
	$file= $filepath.$_POST['pick_id'].".CSV";
//	echo $file;exit;
	
	//exec('net use \\\192.168.1.103\h\abspopular-royl /user:"'.$user.'" "'.$password.'" /persistent:no');
	//$files1 = '\\\192.168.1.103\\h\\abspopular-royl\\absdata\\mobileapp_pick\\head\\10072023\\';

	if ($handle = fopen($file, "r")) {
	  $j=0;
	  	$namearray = explode ("\\", $file);
		$num_tags = count($namearray);
	 	$csvname = $namearray[$num_tags-1]; 
		$csvpickname = explode (".", $csvname);
		$csvpickno = $csvpickname[0];
		//echo $csvpickno;exit;
		
	  		   $SelectPickID0='SELECT pick_list_master.*, COUNT(pld.pick_id) AS ItemCnt FROM pick_list_master LEFT JOIN pick_list_details AS pld USING(pick_id) WHERE  (pick_list_master.pick_status="Not Assigned"  OR pick_list_master.pick_status="Active" OR pick_list_master.pick_status="Hold") AND pick_id= "'.$csvpickno.'" GROUP BY pick_list_master.pick_id ORDER BY pick_list_master.priority,pick_list_master.pick_id ASC';
			  $result0 = $this->ExecuteQuery($SelectPickID0, "selectassoc");
			  $resultcnt0 = $this->ExecuteQuery($SelectPickID0, "numrows");
			//   echo $result0[0]['ItemCnt'];exit;
			 
			  if($result0[0]['ItemCnt']!= $result0[0]['total_item_count'])
			  {
			  	$deleteMaster='DELETE FROM pick_list_master WHERE pick_id="'.$csvpickno.'"';
				$delresult0 = $this->ExecuteQuery($deleteMaster, "delete");
				
				$deleteDetails='DELETE FROM pick_list_details WHERE pick_id="'.$csvpickno.'"';
				$delresult1 = $this->ExecuteQuery($deleteDetails, "delete");
				
				
        while (($filesop = fgetcsv($handle, ",")) !== false) {
            $j++;
            if($j==1)
            {
                continue;
            }
            {
                $pick_id= $filesop[0];
				$pick_date = $filesop[1];
                $compcode = $filesop[2];
                $billtype = $filesop[3];
                $custcode = $filesop[4];
                $custname = $filesop[5];
                $repcode = $filesop[6];
                $picklisttime = $filesop[7];
                $telecaller = $filesop[8];
                $total_amt = $filesop[9];
                $total_item_count = $filesop[10];
                $pick_category = $filesop[11];
                $partno = $filesop[12];
                $partname = $filesop[13];
                $quantity = $filesop[14];
                $rate = $filesop[15];
                $stockqty = $filesop[16];
                $rackno = $filesop[17];
                $curdate = date('Y-m-d');
                $curtime = date('H:i:s');
                

            }
               
			 $SelectPickID='SELECT * FROM pick_list_master WHERE pick_id="'.$pick_id.'"';
			  $result1 = $this->ExecuteQuery($SelectPickID, "select");
			  $resultcnt = $this->ExecuteQuery($SelectPickID, "numrows");
			if($resultcnt==0)
				{
                   $InsMaster='INSERT INTO pick_list_master(pick_id,
                                                             pick_date,
                                                             compcode,
                                                             billtype,
                                                             custcode,
                                                             custname,
															 repcode,
															 pick_category,
															 telecaller,
															 picklisttime,
															 total_item_count,
															 total_amt
															 )
                                                             VALUES("'.$pick_id.'",
                                                                        "'.$pick_date.'",
                                                                        "'.$compcode.'",
                                                                        "'.$billtype.'",
                                                                        "'.$custcode.'",
                                                                        "'.$custname.'",
                                                                        "'.$repcode.'",
																		"'.$pick_category.'",
																		"'.$telecaller.'",
																		"'.$picklisttime.'",
																		"'.$total_item_count.'",
																		"'.$total_amt.'")';
							$MasterPickInsert = $this->ExecuteQuery($InsMaster, "insert");
                       //    $MasterPickInsert = mysql_query($InsMaster,$conn) or die(mysql_error());
						   

                
            }
			
			$SelectPickID3='SELECT COUNT(pick_id) AS RECCNT FROM pick_list_details WHERE pick_id="'.$pick_id.'"';
			// $result3 = mysql_query($SelectPickID3,$conn) or die(mysql_error());
			 $result3 = $this->ExecuteQuery($SelectPickID3, "select");
			$resultdata3 = $this->ExecuteQuery($SelectPickID3, "selectassoc");
            //  $resultdata3 = mysql_fetch_assoc($result3);
			 	if($resultdata3["RECCNT"]!= $total_item_count)
				{
			 			$InsDetails='INSERT INTO pick_list_details(pick_id,
                                                             partno,
                                                             partname,
                                                             quantity,
                                                             rate,
                                                             stockqty,
															 rackno,
															 repcode,
															 pick_category,
															 telecaller,
															 picklisttime															 
															 )
                                                             VALUES("'.$pick_id.'",
                                                                        "'.$partno.'",
                                                                        "'.$partname.'",
                                                                        "'.$quantity.'",
                                                                        "'.$rate.'",
                                                                        "'.$stockqty.'",
                                                                        "'.$rackno.'",
																		"'.$repcode.'",
																		"'.$pick_category.'",
																		"'.$telecaller.'",
																		"'.$picklisttime.'")';
							$DetailPickInsert = $this->ExecuteQuery($InsDetails, "insert");
                         //  $DetailPickInsert = mysql_query($InsDetails,$conn) or die(mysql_error());
           		}
				
				
            
       
		}
		
		 fclose($handle);
		echo "File Upload Successfully";

 }
	else
	{
		echo " Pick ID Already Exists";
	
	}
		//File read $file if condition end;
	}

	}
	public function DownloadRackMasterCSV()
{
    // VERY IMPORTANT: clear output buffer
    if (ob_get_length()) {
        ob_clean();
    }

    header("Pragma: public");
    header("Expires: 0");
    header("Cache-Control: must-revalidate, post-check=0, pre-check=0");
    header("Cache-Control: private", false);
    header("Content-Type: text/csv");
    header("Content-Disposition: attachment; filename=rack_master.csv");
    header("Content-Transfer-Encoding: binary");

    $output = fopen("php://output", "w");

    // CSV header
    fputcsv($output, array(
        'rack_location',
        'part_name',
        'status'
    ));

    $query = "
        SELECT rack_location, part_name, status
        FROM rack_master
        ORDER BY rack_id ASC
    ";

    $rows = $this->ExecuteQuery($query, 'select');

    if (!empty($rows)) {
        foreach ($rows as $row) {
            fputcsv($output, $row);
        }
    }

    fclose($output);
    exit; // ⬅️ THIS IS MANDATORY
}



	
function StockSync($objArray = '') {

    // Credentials for network access
    $user = 'DSSPL-4';
    $password = '2018';

    global $config, $objSmarty;

    // Generate the filename based on the current date
    $date     = date_create(date("Y-m-d"));
    $folder   = date_format($date, "dmY");
    $filename = 'stock_HEAD_' . $folder . '.CSV';

    // Map network drive
    exec('net use \\\\192.168.1.101\\d\\honda /user:"' . $user . '" "' . $password . '" /persistent:no');

    // File path
    $filepath = '\\\\192.168.1.101\\e\\abspopular-honda\\absdata\\import\\' . $filename;

    // Flag to check if any update happened
    $updated = false;

    // Open CSV
    if ($handle = fopen($filepath, "r")) {

        $j = 0;

        while (($filesop = fgetcsv($handle, ",")) !== false) {

            $j++;
            if ($j == 1) {
                continue; // Skip header
            }

            // Get pending pick IDs
            $pendingPickQuery = "SELECT pick_id FROM pick_list_master WHERE pick_status='Pending'";
            $pendingResult    = $this->ExecuteQuery($pendingPickQuery, 'select');
            $pendingRows      = $this->ExecuteQuery($pendingPickQuery, 'numrows');

            // Loop pending picks
            for ($i = 0; $i < $pendingRows; $i++) {

                $pickId = $pendingResult[$i]['pick_id'];

                // Get products for pick
                $productDetailsQuery = "
                    SELECT pick_id, partno, stockqty
                    FROM pick_list_details
                    WHERE pick_id = '" . $pickId . "'
                ";
                $productResult = $this->ExecuteQuery($productDetailsQuery, 'select');

                foreach ($productResult as $product) {

                    $productNo   = $product['partno'];
                    $updatePart  = $filesop[0]; // CSV part number
                    $updateStock = $filesop[1]; // CSV stock qty

                    if ($productNo == $updatePart) {

                        $updateQuery = "
                            UPDATE pick_list_details
                            SET stockqty = '" . $updateStock . "'
                            WHERE pick_id = '" . $pickId . "'
                              AND partno = '" . $productNo . "'
                        ";
                        $this->ExecuteQuery($updateQuery, 'update');

                        $updated = true;

                        echo "Success: Updated stock for product $productNo in pick ID $pickId.<br>";
                    }
                }
            }
        }

        // Close CSV
        fclose($handle);

        // Delete file AFTER successful processing
        if ($updated && file_exists($filepath)) {

            if (unlink($filepath)) {
                echo "<br>CSV file deleted successfully: $filename";
            } else {
                echo "<br>Warning: Unable to delete CSV file: $filename";
            }
        }

    } else {
        echo "Error: Unable to open the file at $filepath.";
    }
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
	
		function GetAllPickList()
	{
	global $config , $objSmarty;
	 $SelQuery89 ='SELECT pick_list_master.*, COUNT(pld.pick_id) AS ItemCnt ,sum(pld.compulsory) as compulsory
	 FROM pick_list_master
	 LEFT JOIN pick_list_details AS pld USING(pick_id)
	  WHERE  (pick_list_master.pick_status="Not Assigned"  OR pick_list_master.pick_status="Active" OR pick_list_master.pick_status="Hold")GROUP BY pick_list_master.pick_id ORDER BY pick_list_master.priority,pick_list_master.pick_id ASC';
	$AllPickList	= $this->ExecuteQuery($SelQuery89, 'select');
	$objSmarty->assign('AllPickList', $AllPickList);

	}
	
function GetLocalPickList()
	{
	global $config , $objSmarty;
	// $SelQuery2 ='SELECT pick_list_master.*, COUNT(pld.pick_id) AS ItemCnt FROM pick_list_master LEFT JOIN pick_list_details AS pld USING(pick_id) WHERE (pick_list_master.pick_category="ROUTE") AND (pick_list_master.pick_status="Not Assigned"  OR pick_list_master.pick_status="Active" OR pick_list_master.pick_status="Hold")GROUP BY pick_list_master.pick_id ORDER BY pick_list_master.priority,pick_list_master.pick_id ASC';
	 
	  $SelQuery2 ='SELECT pick_list_master.*, COUNT(pld.pick_id) AS ItemCnt FROM pick_list_master,pick_list_details pld WHERE (pick_list_master.pick_category="ROUTE") AND (pick_list_master.pick_status="Not Assigned"  OR pick_list_master.pick_status="Active" OR pick_list_master.pick_status="Hold") AND pick_list_master.pick_id=pld.pick_id  GROUP BY pick_list_master.pick_id ORDER BY pick_list_master.priority,pick_list_master.pick_id ASC';
	$LocalPickList	= $this->ExecuteQuery($SelQuery2, 'select');
	$objSmarty->assign('LocalPickList', $LocalPickList);

	}
	function GetSplPickList()
	{
	global $config , $objSmarty;
	 $SelQuery2 ='SELECT pick_list_master.*, COUNT(pld.pick_id) AS ItemCnt FROM pick_list_master LEFT JOIN pick_list_details AS pld USING(pick_id) WHERE (pick_list_master.pick_category="SPL ROUTE") AND (pick_list_master.pick_status="Not Assigned"  OR pick_list_master.pick_status="Active" OR pick_list_master.pick_status="Hold")GROUP BY pick_list_master.pick_id ORDER BY pick_list_master.priority,pick_list_master.pick_id ASC';
	$SplPickList	= $this->ExecuteQuery($SelQuery2, 'select');
	$objSmarty->assign('SplPickList', $SplPickList);

	}
	
	function GetSplBookingPickList()
	{
	global $config , $objSmarty;
	 $SelQuery88 ='SELECT pick_list_master.*, COUNT(pld.pick_id) AS ItemCnt FROM pick_list_master LEFT JOIN pick_list_details AS pld USING(pick_id) WHERE (pick_list_master.pick_category="SPL BOOKING") AND (pick_list_master.pick_status="Not Assigned"  OR pick_list_master.pick_status="Active" OR pick_list_master.pick_status="Hold")GROUP BY pick_list_master.pick_id ORDER BY pick_list_master.priority,pick_list_master.pick_id ASC';
	$SplBookingPickList	= $this->ExecuteQuery($SelQuery88, 'select');
	$objSmarty->assign('SplBookingPickList', $SplBookingPickList);

	}
	
	function GetOutStationPickList()
	{
	global $config , $objSmarty;
	$SelQuery2 ='SELECT pick_list_master.*, COUNT(pld.pick_id) AS ItemCnt FROM pick_list_master LEFT JOIN pick_list_details AS pld USING(pick_id)  WHERE pick_list_master.pick_category="BOOKING" AND (pick_list_master.pick_status="Not Assigned"  OR pick_list_master.pick_status="Active" OR pick_list_master.pick_status="Hold") GROUP BY pick_list_master.pick_id ORDER BY pick_list_master.priority,pick_list_master.pick_id ASC';
	$BookingPickList	= $this->ExecuteQuery($SelQuery2, 'select');
	$objSmarty->assign('BookingPickList', $BookingPickList);
	
	}
	function GetTownPickList()
	{
	global $config , $objSmarty;
	 $SelQuery2 ='SELECT pick_list_master.*, COUNT(pld.pick_id) AS ItemCnt FROM pick_list_master LEFT JOIN pick_list_details AS pld USING(pick_id) WHERE pick_list_master.pick_category="TOWN BOOKING" AND (pick_list_master.pick_status="Not Assigned"  OR pick_list_master.pick_status="Active" OR pick_list_master.pick_status="Hold")GROUP BY pick_list_master.pick_id ORDER BY pick_list_master.priority,pick_list_master.pick_id ASC';
	$TownPickList	= $this->ExecuteQuery($SelQuery2, 'select');
	$objSmarty->assign('TownPickList', $TownPickList);

	}
	function GetCourierPickList()
	{
	global $config , $objSmarty;
	$SelQuery2 ='SELECT pick_list_master.*, COUNT(pld.pick_id) AS ItemCnt FROM pick_list_master LEFT JOIN pick_list_details AS pld USING(pick_id) WHERE pick_list_master.pick_category="PRO COURIER" AND (pick_list_master.pick_status="Not Assigned"  OR pick_list_master.pick_status="Active" OR pick_list_master.pick_status="Hold")GROUP BY pick_list_master.pick_id ORDER BY pick_list_master.priority,pick_list_master.pick_id ASC';
	$CourierPickList	= $this->ExecuteQuery($SelQuery2, 'select');
	$objSmarty->assign('CourierPickList', $CourierPickList);

	}
	function GetDirectPickList()
	{
	global $config , $objSmarty;
	$SelQuery2 ='SELECT pick_list_master.*, COUNT(pld.pick_id) AS ItemCnt FROM pick_list_master LEFT JOIN pick_list_details AS pld USING(pick_id) WHERE pick_list_master.pick_category="DIRECT"  AND (pick_list_master.pick_status="Not Assigned"  OR pick_list_master.pick_status="Active" OR pick_list_master.pick_status="Hold")GROUP BY pick_list_master.pick_id ORDER BY pick_list_master.priority,pick_list_master.pick_id ASC';
	$DirectPickList	= $this->ExecuteQuery($SelQuery2, 'select');
	$objSmarty->assign('DirectPickList', $DirectPickList);

	}
	
	
		function GetDealerPickList()
	{
	global $config , $objSmarty;
	$SelQuery2 ='SELECT pick_list_master.*, COUNT(pld.pick_id) AS ItemCnt FROM pick_list_master LEFT JOIN pick_list_details AS pld USING(pick_id) WHERE pick_list_master.pick_category="DEALER"  AND (pick_list_master.pick_status="Not Assigned"  OR pick_list_master.pick_status="Active" OR pick_list_master.pick_status="Hold")GROUP BY pick_list_master.pick_id ORDER BY pick_list_master.priority,pick_list_master.pick_id ASC';
	$DealerPickList	= $this->ExecuteQuery($SelQuery2, 'select');
	$objSmarty->assign('DealerPickList', $DealerPickList);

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
				echo  $Updatestatus = 'UPDATE `pick_list_master` SET 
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
				WHERE pick_id ="'.trim($_POST["pick_id"]).'" ' ;  exit;
		$UpdatestatusRes= $this->ExecuteQuery($Updatestatus, "update");
        echo json_encode("Success");}
		
        }           else if($_POST["status"]=="Hold"){
	                        $Updatestatu1 = 'UPDATE `pick_list_master` SET pick_status="'.$_POST["status"].'" WHERE pick_id ="'.trim($_POST["pick_id"]).'" ' ;  
		                    $UpdatestatusRe1= $this->ExecuteQuery($Updatestatu1, "update");
							  echo json_encode("Success");
							  }
					else if($_POST["status"]=="Active"){
	                        $Updatestatu2 = 'UPDATE `pick_list_master` SET pick_status="'.$_POST["status"].'" WHERE pick_id ="'.trim($_POST["pick_id"]).'" ' ;  
		                    $UpdatestatusRe2= $this->ExecuteQuery($Updatestatu2, "update");
							  echo json_encode("Success");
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

