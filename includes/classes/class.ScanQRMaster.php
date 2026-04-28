<?php
#####Class For Adding Content Management ######GetPalletMasterList
class ScanQRMaster extends MysqlFns{
 
 /* class constructor */
 function ScanQRMaster()
 {	
	$this->LDDisplayPath= $config['SiteGlobalPath']."class.ScanQRMaster.php";
	global $config , $objSmarty;
	$this->MysqlFns();
	//$this->Limit = 100000;

 }

/***Index For Methods***/
/************CategoryList() **** 				List Material Catetgory Master****/
/************InsertCategory() **** 			`Insert Material Catetgory Master****/

/********************************Get Material Count **************************************************************/
function GetPartLists()
{  
global $objSmarty,$config,$_POST;
//$tbl = $config['DBPrefix']; 
			$SelQuery	= 'SELECT * FROM `part_master`';
			$PartLists = $this->ExecuteQuery($SelQuery, 'select');
		  	$objSmarty->assign('PartLists', $PartLists);
			return $PartLists;
}
	
}
?>


