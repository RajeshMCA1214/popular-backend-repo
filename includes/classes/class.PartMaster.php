<?php
#####Class For Adding Content Management ######GetPalletMasterList
class PartMaster extends MysqlFns{
 
 /* class constructor */
 function PartMaster()
 {	
	$this->LDDisplayPath= $config['SiteGlobalPath']."class.PartMaster.php";
	global $config , $objSmarty;
	$this->MysqlFns();
	//$this->Limit = 100000;

 }
  function GetPartDetails($objArray = '')
    {
        global $objSmarty;
       $SelQuery4 = 'SELECT * FROM part_master WHERE material_id="' . $_GET['PartCode'] . '"';
        $PartEdit = $this->ExecuteQuery($SelQuery4, "select");
        $objSmarty->assign('PartEdit', $PartEdit);
    }
	function GetUoMList()  
	{
		global $objSmarty, $_SESSION;
		$SelQuery5 = 'SELECT * FROM `uom_master` WHERE record_status="1" ORDER BY uom ASC' ;
		$UoMList		= $this->ExecuteQuery($SelQuery5, "select");
        $objSmarty->assign('UoMList', $UoMList);
	}	

function GetpartList()
	{
  global $config , $objSmarty;
        $SelQuery5 = 'SELECT * FROM part_master ORDER BY Part_code ASC';
        $partList = $this->ExecuteQuery($SelQuery5, "select");
        $objSmarty->assign('partList', $partList);
	}
	function CheckPart($PartCode)	
	{
	
	global $config , $objSmarty;
	$MatCheck ="SELECT * FROM part_master WHERE record_status='1' AND part_code='".$PartCode."'";
	$MatCheckExe = $this->ExecuteQuery($MatCheck,"select");
	if(!empty($MatCheckExe) && is_array($MatCheckExe))
		return false;
	else
		return true;
	}	
function InsertpartContent($objArray)
	{
	global $config , $objSmarty,$_POST,$_FILES;
	if($this->CheckPart(trim(addslashes($objArray['part_code']))))
			{
			$InsCatMas="INSERT INTO part_master(created_by,
														part_code,
														part_name,
														description,
														weight,
														breadth,
														length,
														height,
														hsncode,
														image,
														uom,
														record_status) 
											VALUES('".$_SESSION['UserName']."',
													'".$objArray['part_code']."',
													'".$objArray['part_name']."',
													'".$objArray['description']."',
													'".$objArray['weight']."',
													'".$objArray['breadth']."',
													'".$objArray['length']."',													
													'".$objArray['height']."',
													'".$objArray['hsncode']."',
													'".$objArray['image']."',
													'".$objArray['uom']."',
													'".$objArray['checkVal']."')";
			$this->ExecuteQuery($InsCatMas,"insert");
			$success = 'Created Successfully..!';
			header("Location:./partList.php?q_mode=insert&message=success");
			}
			else
			{
			$error = 'Already Exists..!';			
			header("Location:./partList.php?&error=".str_rot13($error));
			}
		}
function EditPart($CatIns)
		{
		/*echo "sdfsfsf";  exit;*/
		 global $objSmarty, $config, $_POST,$_GET;
        $tbl = $config['DBPrefix'];
		$UpCatMas="UPDATE part_master SET
												created_by='".$_SESSION['UserName']."',
												part_code='".$CatIns['part_code']."',
												part_name='".$CatIns['part_name']."',
												description='".$CatIns['description']."',
												weight='".$CatIns['weight']."',
												breadth='".$CatIns['breadth']."',
												length='".$CatIns['length']."',
												height='".$CatIns['height']."',
												hsncode='".$CatIns['hsncode']."',
												image='".$CatIns['image']."',
												uom='".$CatIns['uom']."',
												record_status='".$CatIns['checkVal']."'
												WHERE material_id='".$_GET['PartCode']."'";  
		$this->ExecuteQuery($UpCatMas,"update");
		
		$success = 'Updated Successfully..!';
		header("Location:./partlist.php?q_mode=update&message=success");
		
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


