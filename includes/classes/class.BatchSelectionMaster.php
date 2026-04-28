<?php
#####Class For Adding Content Management ######GetPalletMasterList
class BatchSelectionMaster extends MysqlFns{
 
 /* class constructor */
 function BatchSelectionMaster()
 {	
	$this->LDDisplayPath= $config['SiteGlobalPath']."class.BatchSelectionMaster.php";
	global $config , $objSmarty;
	$this->MysqlFns();
	//$this->Limit = 100000;

 }

/***Index For Methods***/
/************CategoryList() **** 				List Material Catetgory Master****/
/************InsertCategory() **** 			`Insert Material Catetgory Master****/

/********************************Get Material Count **************************************************************/
function GetPartLists($objArray)
{  
global $objSmarty,$config,$_POST;
//$tbl = $config['DBPrefix']; 
			$SelQuery	= 'SELECT * FROM `part_master`';
			$PartLists = $this->ExecuteQuery($SelQuery, 'select');
		  	$objSmarty->assign('PartLists', $PartLists);
			return $PartLists;
}

function GetAssemblyDetailView($objArray)
{  
global $objSmarty,$config,$_GET;
//$tbl = $config['DBPrefix']; 
			$SelQuery	= 'SELECT * FROM `assembly_batch_master` WHERE slno="'.$_GET["slno"].'"';
			$AssemblyLists = $this->ExecuteQuery($SelQuery, 'select');
		  	$objSmarty->assign('AssemblyLists', $AssemblyLists);
			return $AssemblyLists;
}
function AjaxGetPendingAssembly($objArray)
	{
		global $objSmarty,$config,$_POST;
		$SelPending = 'SELECT * FROM `assembly_batch_master` WHERE crate_name ="'.trim($_POST['crate_name']).'" AND part_code ="'.trim($_POST['part_code']).'" AND completed_status="0" ' ;
		$AssPendList		= $this->ExecuteQuery($SelPending, "select");
        echo json_encode($AssPendList);
	}

	
}
?>


