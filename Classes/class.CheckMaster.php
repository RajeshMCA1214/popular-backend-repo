<?php
#####Class For Adding Content Management ######GetPalletMasterList
class CheckMaster extends MysqlFns{
 
 /* class constructor */
 function CheckMaster()
 {	
	$this->LDDisplayPath= $config['SiteGlobalPath']."class.CheckMaster.php";
	global $config , $objSmarty;
	$this->MysqlFns();
	//$this->Limit = 100000;
 }
 function GetPickDetails($objArray = '')
    {
        global $objSmarty;
       $SelQuery4 = 'SELECT * FROM pick_list_master WHERE Slno="' . $_GET['PickID'] . '"';
        $PickListdetails = $this->ExecuteQuery($SelQuery4, "select");
        $objSmarty->assign('PickListdetails', $PickListdetails);
    }


function GetPickList()
	{
	global $config , $objSmarty;
	$SelQuery2 ='SELECT * FROM pick_list_master ORDER BY pick_id ASC';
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

}
?>


