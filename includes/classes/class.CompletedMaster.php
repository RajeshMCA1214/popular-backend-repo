<?php
#####Class For Adding Content Management ######GetPalletMasterList
class CompletedMaster extends MysqlFns{
 
 /* class constructor */
 function CompletedMaster()
 {	
	$this->LDDisplayPath= $config['SiteGlobalPath']."class.CompletedMaster.php";
	global $config , $objSmarty;
	$this->MysqlFns();
	//$this->Limit = 100000;
 }

function GetTodayCompletedPickList()
	{
	global $config , $objSmarty;
 $SelQuery2 ='SELECT pick_list_master.*, COUNT(pld.pick_id) AS ItemCnt FROM pick_list_master LEFT JOIN pick_list_details AS pld USING(pick_id) WHERE  (pick_list_master.pick_status="Completed") And  pick_assign_date=DATE(NOW()) GROUP BY pick_list_master.pick_id ORDER BY pick_list_master.priority,pick_list_master.pick_id ASC';
	$TodayCompletedPickList	= $this->ExecuteQuery($SelQuery2, 'select');
	$objSmarty->assign('TodayCompletedPickList', $TodayCompletedPickList);

	}
	
}
?>

