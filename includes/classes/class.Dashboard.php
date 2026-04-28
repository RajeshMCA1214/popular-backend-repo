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
	

  public function getPickListPriorityStatus() {
    global $objSmarty,$config,$_POST;
        $sql = "SELECT category_name, `status`, category_image FROM pick_list_priority";
        $CatLists= $this->ExecuteQuery($sql, 'select');
		$objSmarty->assign('CatLists',$CatLists);
    }

    // Update Pick List Status
    public function updatePickListStatus($category, $status) {
        $category = addslashes($category);
        $status   = (int)$status;

       $sql = "UPDATE pick_list_priority
                SET status = '$status', r_timestamp = NOW()
                WHERE category_name = '$category'";

        return $this->ExecuteQuery($sql, 'update'); 
		
		    }
			
			
function PickCancelledCount()
{
    global $objSmarty;

    $SelQuery = "
        SELECT 
            COUNT(DISTINCT pm.pick_id) AS CancelledCount,
            COALESCE(SUM(pd.quantity * pd.rate), 0) AS CancelledTotal
        FROM pick_list_master pm
        INNER JOIN pick_list_details pd 
            ON pm.pick_id = pd.pick_id
        WHERE 
            DATE(pm.pick_date) = CURDATE()
            AND pd.pick_status = 'Cancelled'
    "; 

    $CancelledPickCount = $this->ExecuteQuery($SelQuery, "select");

    $objSmarty->assign('CancelledPickCount', $CancelledPickCount);
	
	
	
	
	
}


function YesterdayPickCancelledCount()
{
    global $objSmarty;

    $selectedDate = date('Y-m-d', strtotime('-1 day'));

// if user selected a date
if (!empty($_REQUEST['pick_date'])) {
    $selectedDate = $_REQUEST['pick_date'];
}

$SelQuery = "
    SELECT 
        COUNT(DISTINCT pm.pick_id) AS CancelledCount,
        COALESCE(SUM(pd.quantity * pd.rate), 0) AS CancelledTotal
    FROM pick_list_master pm
    INNER JOIN pick_list_details pd 
        ON pm.pick_id = pd.pick_id
    WHERE 
        DATE(pm.pick_date) = '{$selectedDate}'
        AND pd.pick_status = 'Cancelled'
";

$yesCancelledPickCount = $this->ExecuteQuery($SelQuery, "select");
$objSmarty->assign('yesCancelledPickCount', $yesCancelledPickCount);
		
}


function ThismonthPickCancelledCount()
{
    global $objSmarty;

   // default = current month
$selectedMonth = date('Y-m'); // e.g. 2026-01

// if user selected a month
if (!empty($_REQUEST['pick_month'])) {
    $selectedMonth = $_REQUEST['pick_month']; // format: YYYY-MM
}

$startDate = $selectedMonth . '-01';
$endDate   = date('Y-m-t', strtotime($startDate)); // last day of month

$SelQuery = "
    SELECT 
        COUNT(DISTINCT pm.pick_id) AS CancelledCount,
        COALESCE(SUM(pd.quantity * pd.rate), 0) AS CancelledTotal
    FROM pick_list_master pm
    INNER JOIN pick_list_details pd 
        ON pm.pick_id = pd.pick_id
    WHERE 
        pm.pick_date >= '{$startDate} 00:00:00'
        AND pm.pick_date <= '{$endDate} 23:59:59'
        AND pd.pick_status = 'Cancelled'
";

$ThismonthCancelledPickCount = $this->ExecuteQuery($SelQuery, "select");
$objSmarty->assign('ThismonthCancelledPickCount', $ThismonthCancelledPickCount);

		
}


function LastmonthPickCancelledCount()
{
    global $objSmarty;

   // default = current month
// default = last month
$selectedMonth = date('Y-m', strtotime('-1 month')); // e.g. 2025-12

// if user selected a month
if (!empty($_REQUEST['pick_month'])) {
    $selectedMonth = $_REQUEST['pick_month']; // format: YYYY-MM
}

$startDate = $selectedMonth . '-01';
$endDate   = date('Y-m-t', strtotime($startDate)); // last day of month

$SelQuery = "
    SELECT 
        COUNT(DISTINCT pm.pick_id) AS CancelledCount,
        COALESCE(SUM(pd.quantity * pd.rate), 0) AS CancelledTotal
    FROM pick_list_master pm
    INNER JOIN pick_list_details pd 
        ON pm.pick_id = pd.pick_id
    WHERE 
        pm.pick_date >= '{$startDate} 00:00:00'
        AND pm.pick_date <= '{$endDate} 23:59:59'
        AND pd.pick_status = 'Cancelled'
";

$LastmonthCancelledPickCount = $this->ExecuteQuery($SelQuery, "select");
$objSmarty->assign('LastmonthCancelledPickCount', $LastmonthCancelledPickCount);


		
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
	$SelQuery = 'SELECT COUNT(*) AS LOCALNACNT,SUM(total_amt) AS LOCALNATOTAL FROM pick_list_master WHERE  DATE(r_timestamp)=DATE(NOW()) AND pick_category="ROUTE" AND pick_status="Not Assigned"';
	$LocalNACount = $this->ExecuteQuery($SelQuery, "select");
	$objSmarty->assign('LocalNACount', $LocalNACount);
	
	$SelQuery2 = 'SELECT COUNT(*) AS LOCALCOMPCNT,SUM(picked_rate) AS LOCALCOMTOTAL FROM pick_list_master WHERE pick_completed_date=DATE(NOW()) AND pick_category="ROUTE" AND pick_status="Completed"';
	$LocalCompCount = $this->ExecuteQuery($SelQuery2, "select");
	$objSmarty->assign('LocalCompCount', $LocalCompCount);
	
	$SelQuery21 = 'SELECT COUNT(*) AS LOCALCANCNT,SUM(picked_rate) AS LOCALCANTOTAL FROM pick_list_master WHERE pick_assign_date=DATE(NOW()) AND pick_category="ROUTE" AND pick_status="Cancelled"';
	$LocalCanCount = $this->ExecuteQuery($SelQuery21, "select");
	$objSmarty->assign('LocalCanCount', $LocalCanCount);
	
	$SelQuery56 = 'SELECT COUNT(*) AS LOCALACTIVE,SUM(picked_rate) AS LOCALACTIVETOTAL FROM pick_list_master WHERE pick_assign_date=DATE(NOW()) AND pick_category="ROUTE" AND pick_status="Active"';
	$LocalActive = $this->ExecuteQuery($SelQuery56, "select");
	$objSmarty->assign('LocalActive', $LocalActive);

    $SelQuery30 = 'SELECT COUNT(*) AS TOTALCNT,SUM(total_amt) AS LOCALNATOTAL FROM pick_list_master WHERE DATE(r_timestamp)=DATE(NOW()) AND pick_category="ROUTE"';
	$SumLocal = $this->ExecuteQuery($SelQuery30, "select");
	$objSmarty->assign('SumLocal', $SumLocal);

//---------------------------------------------------------------------------------------------------------------------------------------------------	
	$SelQuery3 = 'SELECT COUNT(*) AS BOKKINGCNT,SUM(total_amt) AS BOOKINGNATOTAL FROM pick_list_master WHERE DATE(r_timestamp)=DATE(NOW()) AND pick_category="BOOKING" AND pick_status="Not Assigned"';
	$BookingNACount = $this->ExecuteQuery($SelQuery3, "select");
	$objSmarty->assign('BookingNACount', $BookingNACount);
	
	$SelQuery5 = 'SELECT COUNT(*) AS BOKKINGCNT,SUM(total_amt) AS BOOKINGCOMPTOTAL FROM pick_list_master WHERE pick_completed_date=DATE(NOW()) AND pick_category="BOOKING" AND pick_status="Completed"';
	$Bookingcompcount = $this->ExecuteQuery($SelQuery5, "select");
	$objSmarty->assign('Bookingcompcount', $Bookingcompcount);
	
	$SelQuery51 = 'SELECT COUNT(*) AS BOKKINGNCANCNT,SUM(total_amt) AS BOKKINGCANTOTAL FROM pick_list_master WHERE pick_assign_date=DATE(NOW()) AND pick_category="BOOKING" AND pick_status="Cancelled"';
	$BookingCanCount = $this->ExecuteQuery($SelQuery51, "select");
	$objSmarty->assign('OutStnCanCount', $BookingCanCount);
	
	$SelQuery57 = 'SELECT COUNT(*) AS BOKKINGNACTIVE,SUM(picked_rate) AS BOKKINGNACTIVETOTAL FROM pick_list_master WHERE pick_assign_date=DATE(NOW()) AND pick_category="BOOKING" AND pick_status="Active"';
	$BookingActive = $this->ExecuteQuery($SelQuery57, "select");
	$objSmarty->assign('BookingActive', $BookingActive);
	
	$SelQuery30 = 'SELECT COUNT(*) AS TOTALCNT,SUM(total_amt) AS LOCALNATOTAL FROM pick_list_master WHERE DATE(r_timestamp)=DATE(NOW()) AND pick_category="BOOKING"';
	$SumBooking = $this->ExecuteQuery($SelQuery30, "select");
	$objSmarty->assign('SumBooking', $SumBooking);


//----------------------------------------------------------------------------------------------------------------------------------------------------------	
	$SelQuery6 = 'SELECT COUNT(*) AS COURNACNT,SUM(total_amt) AS COURNATOTAL FROM pick_list_master WHERE DATE(r_timestamp)=DATE(NOW()) AND (pick_category="PRO COURIER" OR pick_category="DIRECT")  AND pick_status="Not Assigned"';
	$CourNACount = $this->ExecuteQuery($SelQuery6, "select");
	$objSmarty->assign('CourNACount', $CourNACount);
		
	$SelQuery8 = 'SELECT COUNT(*) AS COURCOMPCNT1,SUM(total_amt) AS COURCOMPTOTAL FROM pick_list_master WHERE pick_completed_date=DATE(NOW()) AND (pick_category="PRO COURIER" OR pick_category="DIRECT") AND pick_status="Completed"';
	$CourCompCount = $this->ExecuteQuery($SelQuery8, "select");
	$objSmarty->assign('CourCompCount', $CourCompCount);
	
	 $SelQuery81 = 'SELECT COUNT(*) AS COURCANCNT45,SUM(total_amt) AS COURCANTOTAL1 FROM pick_list_master WHERE pick_assign_date=DATE(NOW()) AND (pick_category="PRO COURIER" OR pick_category="DIRECT") AND pick_status="Cancelled"';
	$CourCanCount = $this->ExecuteQuery($SelQuery81, "select");
	$objSmarty->assign('CourCanCount', $CourCanCount);
	
	$SelQuery58 = 'SELECT COUNT(*) AS COURACTIVE,SUM(total_amt) AS COURACTTOTAL FROM pick_list_master WHERE pick_assign_date=DATE(NOW()) AND (pick_category="PRO COURIER" OR pick_category="DIRECT") AND pick_status="Active"';
	$CourActCount = $this->ExecuteQuery($SelQuery58, "select");
	$objSmarty->assign('CourActCount', $CourActCount);
	
	$SelQuery31 = 'SELECT COUNT(*) AS TOTALCNT,SUM(total_amt) AS PROCOURIERTOTAL FROM pick_list_master WHERE DATE(r_timestamp)=DATE(NOW()) AND (pick_category="PRO COURIER" OR pick_category="DIRECT")';
	$SumProCourier = $this->ExecuteQuery($SelQuery31, "select");
	$objSmarty->assign('SumProCourier', $SumProCourier);

//-----------------------------------------------------------------------------------------------------------------------------------------------------------	
	$SelQuery9 = 'SELECT COUNT(*) AS TOWNNACNT,SUM(total_amt) AS TOWNNATOTAL FROM pick_list_master WHERE DATE(r_timestamp)=DATE(NOW()) AND pick_category="TOWN BOOKING" AND pick_status="Not Assigned"';
	$TownNACount = $this->ExecuteQuery($SelQuery9, "select");
	$objSmarty->assign('TownNACount', $TownNACount);
	
	
	$SelQuery11 = 'SELECT COUNT(*) AS TOWNCOMPCNT,SUM(total_amt) AS TOWNCOMPTOTAL FROM pick_list_master WHERE pick_completed_date=DATE(NOW()) AND pick_category="TOWN BOOKING" AND pick_status="Completed"';
	$TownCompCount = $this->ExecuteQuery($SelQuery11, "select");
	$objSmarty->assign('TownCompCount', $TownCompCount);
	
	$SelQuery111 = 'SELECT COUNT(*) AS TOWNCANCNT,SUM(total_amt) AS TOWNCANTOTAL FROM pick_list_master WHERE pick_assign_date=DATE(NOW()) AND pick_category="TOWN BOOKING" AND pick_status="Cancelled"';
	$TownCanCount = $this->ExecuteQuery($SelQuery111, "select");
	$objSmarty->assign('TownCanCount', $TownCanCount);
	
	$SelQuery59 = 'SELECT COUNT(*) AS TOWNACTIVE,SUM(total_amt) AS TOWNACTTOTAL FROM pick_list_master WHERE pick_assign_date=DATE(NOW()) AND pick_category="TOWN BOOKING" AND pick_status="Active"';
	$TownACTCount = $this->ExecuteQuery($SelQuery59, "select");
	$objSmarty->assign('TownACTCount', $TownACTCount);

$SelQuery32 = 'SELECT COUNT(*) AS TOTALCNT,SUM(total_amt) AS TOWNBOOKINGTOTAL FROM pick_list_master WHERE DATE(r_timestamp)=DATE(NOW()) AND pick_category="TOWN BOOKING"';
	$SumProTown = $this->ExecuteQuery($SelQuery32, "select");
	$objSmarty->assign('SumProTown', $SumProTown);
	
	//-----------------------------------------------------------------------------------------------------------------------------------------------------------	
	$SelQuery101 = 'SELECT COUNT(*) AS SPLNACNT,SUM(total_amt) AS SPLNATOTAL FROM pick_list_master WHERE DATE(r_timestamp)=DATE(NOW()) AND pick_category="SPL ROUTE" AND pick_status="Not Assigned"';
	$SplNACount = $this->ExecuteQuery($SelQuery101, "select");
	$objSmarty->assign('SplNACount', $SplNACount);
	
	
	$SelQuery102 = 'SELECT COUNT(*) AS SPLCOMPCNT,SUM(total_amt) AS SPLCOMPTOTAL FROM pick_list_master WHERE pick_completed_date=DATE(NOW()) AND pick_category="SPL ROUTE" AND pick_status="Completed"';
	$SplCompCount = $this->ExecuteQuery($SelQuery102, "select");
	$objSmarty->assign('SplCompCount', $SplCompCount);
	
	$SelQuery103 = 'SELECT COUNT(*) AS SPLCANCNT,SUM(total_amt) AS SPLCANTOTAL FROM pick_list_master WHERE pick_assign_date=DATE(NOW()) AND pick_category="SPL ROUTE" AND pick_status="Cancelled"';
	$SplCanCount = $this->ExecuteQuery($SelQuery103, "select");
	$objSmarty->assign('SplCanCount', $SplCanCount);
	
	$SelQuery104 = 'SELECT COUNT(*) AS SPLACTIVE,SUM(total_amt) AS SPLACTTOTAL FROM pick_list_master WHERE pick_assign_date=DATE(NOW()) AND pick_category="SPL ROUTE" AND pick_status="Active"';
	$SplACTCount = $this->ExecuteQuery($SelQuery104, "select");
	$objSmarty->assign('SplACTCount', $SplACTCount);

$SelQuery105 = 'SELECT COUNT(*) AS TOTALCNT,SUM(total_amt) AS SPLTOTAL FROM pick_list_master WHERE DATE(r_timestamp)=DATE(NOW()) AND pick_category="SPL ROUTE"';
	$SumProSpl = $this->ExecuteQuery($SelQuery105, "select");
	$objSmarty->assign('SumProSpl', $SumProSpl);
//-----------------------------------------------------------------------------------------------------------------------------------------------------------	
	$SelQuery12 = 'SELECT COUNT(*) AS LOCALCNT FROM pick_list_master WHERE pick_completed_date=DATE(NOW()) AND pick_category="ROUTE"';
	$LocalCount = $this->ExecuteQuery($SelQuery12, "select");
	$objSmarty->assign('LocalCount', $LocalCount);
	
	$SelQuery13 = 'SELECT COUNT(*) AS OUTSTNCNT FROM pick_list_master WHERE pick_completed_date=DATE(NOW()) AND pick_category="BOOKING"';
	$BookingCount = $this->ExecuteQuery($SelQuery13, "select");
	$objSmarty->assign('BookingCount', $BookingCount);
	
	$SelQuery14 = 'SELECT COUNT(*) AS TOWNCNT FROM pick_list_master WHERE pick_completed_date=DATE(NOW()) AND pick_category="TOWN BOOKING"';
	$TownCount = $this->ExecuteQuery($SelQuery14, "select");
	$objSmarty->assign('TownCount', $TownCount);
	
	$SelQuery114 = 'SELECT COUNT(*) AS SplCNT FROM pick_list_master WHERE pick_completed_date=DATE(NOW()) AND pick_category="SPL ROUTE"';
	$SplCount = $this->ExecuteQuery($SelQuery114, "select");
	$objSmarty->assign('SplCount', $SplCount);
	
	$SelQuery15 = 'SELECT COUNT(*) AS COURIERCNT FROM pick_list_master WHERE pick_completed_date=DATE(NOW()) AND (pick_category="PRO COURIER" OR pick_category="DIRECT")';
	$CourierCount = $this->ExecuteQuery($SelQuery15, "select");
	$objSmarty->assign('CourierCount', $CourierCount);
//--------------------------------------------------------------------------------------------------------------------------------------------------------	
	$SelQuery16 = 'SELECT COUNT(*) AS NOTASSIGNEDCNT FROM pick_list_master WHERE DATE(r_timestamp)=DATE(NOW()) AND pick_status="Not Assigned"';
	$NACount = $this->ExecuteQuery($SelQuery16, "select");
	$objSmarty->assign('NACount', $NACount);
	

	$SelQuery18 = 'SELECT COUNT(*) AS COMPLETEDCNT FROM pick_list_master WHERE pick_completed_date=DATE(NOW()) AND pick_status="Completed"';
	$CompletedCount = $this->ExecuteQuery($SelQuery18, "select");
	$objSmarty->assign('CompletedCount', $CompletedCount);
	
	$SelQuery19 = 'SELECT COUNT(*) AS CANCELLEDCNT FROM pick_list_master WHERE pick_assign_date=DATE(NOW()) AND pick_status="Cancelled"';
	$CancelledCount = $this->ExecuteQuery($SelQuery19, "select");
	$objSmarty->assign('CancelledCount', $CancelledCount);
//--------------------------------------------------------------------------------------------------------------------------------------------------------	
	$SelQuery20 = 'SELECT COUNT(*) AS TOTALCNT FROM pick_list_master WHERE DATE(r_timestamp)=DATE(NOW())';
	$TotalCount = $this->ExecuteQuery($SelQuery20, "select");
	$objSmarty->assign('TotalCount', $TotalCount);
	
	$SelQuery21 = 'SELECT COUNT(*) AS TOTALCOMPLETED FROM pick_list_master WHERE pick_completed_date=DATE(NOW()) AND pick_status="Completed"';
	$TotalCountpicked = $this->ExecuteQuery($SelQuery21, "select");
	$objSmarty->assign('TotalCountpicked', $TotalCountpicked);
	
	$SelQuery22 = 'SELECT COUNT(*) AS TOTALNOTASSIGNED FROM pick_list_master WHERE  DATE(r_timestamp)=DATE(NOW())AND pick_status="Not Assigned"';
	$TotalCountNotAssigned = $this->ExecuteQuery($SelQuery22, "select");
	$objSmarty->assign('TotalCountNotAssigned', $TotalCountNotAssigned);
	
	$SelQuery221 = 'SELECT COUNT(*) AS TOTALNOTASSIGNED FROM pick_list_master WHERE pick_assign_date=DATE(NOW()) AND pick_status="Not Assigned"';
	$TotalCountNotAssignedd = $this->ExecuteQuery($SelQuery221, "select");
	$objSmarty->assign('TotalCountNotAssignedd', $TotalCountNotAssignedd);
	
	$SelQuery55 = 'SELECT COUNT(*) AS TOTALACTIVE FROM pick_list_master WHERE pick_assign_date=DATE(NOW()) AND pick_status="Active"';
	$TotalCountActive = $this->ExecuteQuery($SelQuery55, "select");
	$objSmarty->assign('TotalCountActive', $TotalCountActive);
	
	$SelQuery23 = 'SELECT COUNT(*) AS TOTALCANCELLED FROM pick_list_master WHERE pick_assign_date=DATE(NOW()) AND pick_status="Cancelled"';
	$TotalCountCancelled = $this->ExecuteQuery($SelQuery23, "select");
	$objSmarty->assign('TotalCountCancelled', $TotalCountCancelled);
		}

}

?>


