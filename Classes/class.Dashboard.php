<?php
#####Class For Adding Content Management ######
class Dashboard extends MysqlFns{
 
	 /* class constructor */
	 function Dashboard(){
		global $config;
		global $objSmarty;
			$this->LDDisplayPath= $config['SiteGlobalPath']."class.Dashboard.php";
			$this->MysqlFns();
			$this->Limit = 20;
	 }
	/****************CustomerList**********************/
	function CustomerList()
	{
		global $objSmarty,$config,$_POST;
		$tbl = $config['DBPrefix'];
			$Selcus = 'SELECT * FROM '.$tbl.'customer_master WHERE status="1" AND DATE(timestamp)=DATE(NOW()) ORDER BY sl_no DESC LIMIT 0,5';
			$ListCUS  = $this->ExecuteQuery($Selcus, "select");
			$objSmarty->assign('ListCUS',$ListCUS);
						

	}
//-------------------------------------------Count------------------------------------------------------

 public function GetUserTotalCount($objArray = '')
    {
        global $objSmarty;
         $SelQuery = 'SELECT COUNT(*) as USERTOTALCOUNT FROM `user_master`';
        $usertotalCount = $this->ExecuteQuery($SelQuery, 'select');
        $objSmarty->assign('usertotalCount', $usertotalCount);
    }	
 public function GetUserActiveCount($objArray = '')
    {
        global $objSmarty;
     $SelQuery = 'SELECT COUNT(*) as USERACTIVECOUNT FROM `user_master` WHERE `record_status`="1"'; 
        $useractiveCount = $this->ExecuteQuery($SelQuery, 'select');
        $objSmarty->assign('useractiveCount', $useractiveCount);
    }	
	public function GetUserInActiveCount($objArray = '')
    {
        global $objSmarty;
     $SelQuery = 'SELECT COUNT(*) as USERINACTIVECOUNT FROM `user_master` WHERE `record_status`="0"'; 
        $userinactiveCount = $this->ExecuteQuery($SelQuery, 'select');
        $objSmarty->assign('userinactiveCount', $userinactiveCount);
    }	
 
	function PickStatusCount()
	{
		global $objSmarty;
	
	$SelQuery = 'SELECT COUNT(*) AS LOCALNACNT,SUM(total_amt) AS LOCALNATOTAL FROM pick_list_master WHERE pick_date=DATE(NOW()) AND (pick_category="ROUTE" OR pick_category="DIRECT") AND pick_status="Not Assigned"';
	$LocalNACount = $this->ExecuteQuery($SelQuery, "select");
	$objSmarty->assign('LocalNACount', $LocalNACount);
	
	
	$SelQuery2 = 'SELECT COUNT(*) AS LOCALCOMPCNT,SUM(picked_rate) AS LOCALCOMTOTAL FROM pick_list_master WHERE pick_date=DATE(NOW()) AND (pick_category="ROUTE" OR pick_category="DIRECT") AND pick_status="Completed"';
	$LocalCompCount = $this->ExecuteQuery($SelQuery2, "select");
	$objSmarty->assign('LocalCompCount', $LocalCompCount);
	
	$SelQuery21 = 'SELECT COUNT(*) AS LOCALCANCNT,SUM(picked_rate) AS LOCALCANTOTAL FROM pick_list_master WHERE pick_date=DATE(NOW()) AND (pick_category="ROUTE" OR pick_category="DIRECT") AND pick_status="Cancelled"';
	$LocalCanCount = $this->ExecuteQuery($SelQuery21, "select");
	$objSmarty->assign('LocalCanCount', $LocalCanCount);

$SelQuery30 = 'SELECT COUNT(*) AS TOTALCNT,SUM(total_amt) AS LOCALNATOTAL FROM pick_list_master WHERE pick_date=DATE(NOW()) AND (pick_category="ROUTE" OR pick_category="DIRECT")';
	$SumLocal = $this->ExecuteQuery($SelQuery30, "select");
	$objSmarty->assign('SumLocal', $SumLocal);

//---------------------------------------------------------------------------------------------------------------------------------------------------	
	$SelQuery3 = 'SELECT COUNT(*) AS BOKKINGCNT,SUM(total_amt) AS BOOKINGNATOTAL FROM pick_list_master WHERE pick_date=DATE(NOW()) AND pick_category="BOOKING" AND pick_status="Not Assigned"';
	$BookingNACount = $this->ExecuteQuery($SelQuery3, "select");
	$objSmarty->assign('BookingNACount', $BookingNACount);
	
	$SelQuery5 = 'SELECT COUNT(*) AS BOKKINGCNT,SUM(total_amt) AS BOOKINGCOMPTOTAL FROM pick_list_master WHERE pick_date=DATE(NOW()) AND pick_category="BOOKING" AND pick_status="Completed"';
	$Bookingcompcount = $this->ExecuteQuery($SelQuery5, "select");
	$objSmarty->assign('Bookingcompcount', $Bookingcompcount);
	
	$SelQuery51 = 'SELECT COUNT(*) AS BOKKINGNCANCNT,SUM(total_amt) AS BOKKINGCANTOTAL FROM pick_list_master WHERE pick_date=DATE(NOW()) AND pick_category="BOOKING" AND pick_status="Cancelled"';
	$BookingCanCount = $this->ExecuteQuery($SelQuery51, "select");
	$objSmarty->assign('OutStnCanCount', $BookingCanCount);
	
	$SelQuery30 = 'SELECT COUNT(*) AS TOTALCNT,SUM(total_amt) AS LOCALNATOTAL FROM pick_list_master WHERE pick_date=DATE(NOW()) AND pick_category="BOOKING"';
	$SumBooking = $this->ExecuteQuery($SelQuery30, "select");
	$objSmarty->assign('SumBooking', $SumBooking);


//----------------------------------------------------------------------------------------------------------------------------------------------------------	
	$SelQuery6 = 'SELECT COUNT(*) AS COURNACNT,SUM(total_amt) AS COURNATOTAL FROM pick_list_master WHERE pick_date=DATE(NOW()) AND pick_category="PRO COURIER" AND pick_status="Not Assigned"';
	$CourNACount = $this->ExecuteQuery($SelQuery6, "select");
	$objSmarty->assign('CourNACount', $CourNACount);
		
	$SelQuery8 = 'SELECT COUNT(*) AS COURCOMPCNT,SUM(total_amt) AS COURCOMPTOTAL FROM pick_list_master WHERE pick_date=DATE(NOW()) AND pick_category="PRO COURIER" AND pick_status="Completed"';
	$CourCompCount = $this->ExecuteQuery($SelQuery8, "select");
	$objSmarty->assign('CourCompCount', $CourCompCount);
	
	$SelQuery81 = 'SELECT COUNT(*) AS COURCANCNT,SUM(total_amt) AS COURCANTOTAL FROM pick_list_master WHERE pick_date=DATE(NOW()) AND pick_category="PRO COURIER" AND pick_status="Cancelled"';
	$CourCanCount = $this->ExecuteQuery($SelQuery81, "select");
	$objSmarty->assign('CourCanCount', $CourCanCount);
	
	$SelQuery31 = 'SELECT COUNT(*) AS TOTALCNT,SUM(total_amt) AS PROCOURIERTOTAL FROM pick_list_master WHERE pick_date=DATE(NOW()) AND pick_category="PRO COURIER"';
	$SumProCourier = $this->ExecuteQuery($SelQuery31, "select");
	$objSmarty->assign('SumProCourier', $SumProCourier);

//-----------------------------------------------------------------------------------------------------------------------------------------------------------	
	$SelQuery9 = 'SELECT COUNT(*) AS TOWNNACNT,SUM(total_amt) AS TOWNNATOTAL FROM pick_list_master WHERE pick_date=DATE(NOW()) AND pick_category="TOWN BOOKING" AND pick_status="Not Assigned"';
	$TownNACount = $this->ExecuteQuery($SelQuery9, "select");
	$objSmarty->assign('TownNACount', $TownNACount);
	
	
	$SelQuery11 = 'SELECT COUNT(*) AS TOWNCOMPCNT,SUM(total_amt) AS TOWNCOMPTOTAL FROM pick_list_master WHERE pick_date=DATE(NOW()) AND pick_category="TOWN BOOKING" AND pick_status="Completed"';
	$TownCompCount = $this->ExecuteQuery($SelQuery11, "select");
	$objSmarty->assign('TownCompCount', $TownCompCount);
	
	$SelQuery111 = 'SELECT COUNT(*) AS TOWNCANCNT,SUM(total_amt) AS TOWNCANTOTAL FROM pick_list_master WHERE pick_date=DATE(NOW()) AND pick_category="TOWN BOOKING" AND pick_status="Cancelled"';
	$TownCanCount = $this->ExecuteQuery($SelQuery111, "select");
	$objSmarty->assign('TownCanCount', $TownCanCount);

$SelQuery32 = 'SELECT COUNT(*) AS TOTALCNT,SUM(total_amt) AS TOWNBOOKINGTOTAL FROM pick_list_master WHERE pick_date=DATE(NOW()) AND pick_category="TOWN BOOKING"';
	$SumProTown = $this->ExecuteQuery($SelQuery32, "select");
	$objSmarty->assign('SumProTown', $SumProTown);
//-----------------------------------------------------------------------------------------------------------------------------------------------------------	
	$SelQuery12 = 'SELECT COUNT(*) AS LOCALCNT FROM pick_list_master WHERE pick_date=DATE(NOW()) AND (pick_category="ROUTE" OR pick_category="DIRECT")';
	$LocalCount = $this->ExecuteQuery($SelQuery12, "select");
	$objSmarty->assign('LocalCount', $LocalCount);
	
	$SelQuery13 = 'SELECT COUNT(*) AS OUTSTNCNT FROM pick_list_master WHERE pick_date=DATE(NOW()) AND pick_category="BOOKING"';
	$BookingCount = $this->ExecuteQuery($SelQuery13, "select");
	$objSmarty->assign('BookingCount', $BookingCount);
	
	$SelQuery14 = 'SELECT COUNT(*) AS TOWNCNT FROM pick_list_master WHERE pick_date=DATE(NOW()) AND pick_category="TOWN BOOKING"';
	$TownCount = $this->ExecuteQuery($SelQuery14, "select");
	$objSmarty->assign('TownCount', $TownCount);
	
	$SelQuery15 = 'SELECT COUNT(*) AS COURIERCNT FROM pick_list_master WHERE pick_date=DATE(NOW()) AND pick_category="PRO COURIER"';
	$CourierCount = $this->ExecuteQuery($SelQuery15, "select");
	$objSmarty->assign('CourierCount', $CourierCount);
//--------------------------------------------------------------------------------------------------------------------------------------------------------	
	$SelQuery16 = 'SELECT COUNT(*) AS NOTASSIGNEDCNT FROM pick_list_master WHERE pick_date=DATE(NOW()) AND pick_status="Not Assigned"';
	$NACount = $this->ExecuteQuery($SelQuery16, "select");
	$objSmarty->assign('NACount', $NACount);
	

	$SelQuery18 = 'SELECT COUNT(*) AS COMPLETEDCNT FROM pick_list_master WHERE pick_date=DATE(NOW()) AND pick_status="Completed"';
	$CompletedCount = $this->ExecuteQuery($SelQuery18, "select");
	$objSmarty->assign('CompletedCount', $CompletedCount);
	
	$SelQuery19 = 'SELECT COUNT(*) AS CANCELLEDCNT FROM pick_list_master WHERE pick_date=DATE(NOW()) AND pick_status="Cancelled"';
	$CancelledCount = $this->ExecuteQuery($SelQuery19, "select");
	$objSmarty->assign('CancelledCount', $CancelledCount);
//--------------------------------------------------------------------------------------------------------------------------------------------------------	
	$SelQuery20 = 'SELECT COUNT(*) AS TOTALCNT FROM pick_list_master WHERE pick_date=DATE(NOW())';
	$TotalCount = $this->ExecuteQuery($SelQuery20, "select");
	$objSmarty->assign('TotalCount', $TotalCount);
	
	$SelQuery21 = 'SELECT COUNT(*) AS TOTALCOMPLETED FROM pick_list_master WHERE pick_date=DATE(NOW()) AND pick_status="Completed"';
	$TotalCountpicked = $this->ExecuteQuery($SelQuery21, "select");
	$objSmarty->assign('TotalCountpicked', $TotalCountpicked);
	
	$SelQuery22 = 'SELECT COUNT(*) AS TOTALNOTASSIGNED FROM pick_list_master WHERE pick_date=DATE(NOW()) AND pick_status="Not Assigned"';
	$TotalCountNotAssigned = $this->ExecuteQuery($SelQuery22, "select");
	$objSmarty->assign('TotalCountNotAssigned', $TotalCountNotAssigned);
	
	$SelQuery23 = 'SELECT COUNT(*) AS TOTALCANCELLED FROM pick_list_master WHERE pick_date=DATE(NOW()) AND pick_status="Cancelled"';
	$TotalCountCancelled = $this->ExecuteQuery($SelQuery23, "select");
	$objSmarty->assign('TotalCountCancelled', $TotalCountCancelled);
		
	}

}

?>


