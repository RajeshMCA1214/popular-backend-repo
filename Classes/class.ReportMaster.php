<?php
#####Class For Adding Content Management ######
class ReportMaster extends MysqlFns{
 /* class constructor */
 function Reports(){
	global $config;
 $this->LDDisplayPath= $config['SiteGlobalPath']."class.ReportMaster.php";
   global $config,$objSmarty;
     $tbl = $config['DBPrefix'];
  $this->MysqlFns();
  $this->Limit = 50;
  }
  
  function todayProduction()
  {
  	global $config,$objSmarty;
	$TodayQuery="SELECT assembly_batch_master.*, SUM(assembly_batch_master.completed_qty) AS Total FROM assembly_batch_master WHERE record_status='1' AND DATE(r_timestamp)=DATE(NOW()) GROUP BY part_code ORDER BY slno DESC";
	$TodayRes= $this->ExecuteQuery($TodayQuery,"select");
	$objSmarty->assign('TodayRes',$TodayRes);
  }
  
  
  function weeklyProduction()
  {
  	global $config,$objSmarty;
	 $WeeklyQuery="SELECT assembly_batch_master.*, SUM(assembly_batch_master.completed_qty) AS Total FROM assembly_batch_master WHERE completed_status='1' AND record_status='1' AND DATE(complete_datetime)> DATE_SUB(CURDATE(), INTERVAL 1 WEEK) GROUP BY part_code ORDER BY slno DESC ";
	$WeeklyRes= $this->ExecuteQuery($WeeklyQuery,"select");
	$objSmarty->assign('WeeklyRes',$WeeklyRes);
  }
   function monthlyProduction()
  {
  	global $config,$objSmarty;
	$MonthlyQuery="SELECT assembly_batch_master.*, SUM(assembly_batch_master.completed_qty) AS Total FROM assembly_batch_master WHERE completed_status='1' AND record_status='1' AND DATE(complete_datetime)> DATE_SUB(CURDATE(), INTERVAL 4 WEEK) GROUP BY part_code ORDER BY slno DESC ";
	$MonthlyRes= $this->ExecuteQuery($MonthlyQuery,"select");
	$objSmarty->assign('MonthlyRes',$MonthlyRes);
  }
  function ReportsLeft()
  {
   global $config,$objSmarty;
   $ReportmenuLeft = 'SELECT * FROM user_role_master WHERE menuType="Reports" AND record_status="1"';
   $ReportMenu = $this->ExecuteQuery($ReportmenuLeft,"select");
   $objSmarty->assign('ReportMenu',$ReportMenu);
  
  }
  
  
   function PickList()
  {
   global $config,$objSmarty;
   $ShiftListquery = 'SELECT * FROM pick_list_master WHERE  record_status="1"';
   $PickList1 = $this->ExecuteQuery($ShiftListquery,"select");
   $objSmarty->assign('PickList1',$PickList1);
  }
  
  
  
   function CompletedcrateList()
  {
   global $config,$objSmarty;
   $crateListquery = 'SELECT * FROM assembly_batch_master WHERE completed_status="1" AND record_status="1"';
   $crateList1 = $this->ExecuteQuery($crateListquery,"select");
   $objSmarty->assign('crateList1',$crateList1);
  
  }
  
  
  function PartList()
  {
   global $config,$objSmarty;
   $PartListquery = 'SELECT * FROM part_master WHERE  record_status="1"';
   $PartList1 = $this->ExecuteQuery($PartListquery,"select");
   $objSmarty->assign('PartList1',$PartList1);
  
  }
  function OperatorList()
  {
   global $config,$objSmarty;
   $OperatorListquery = 'SELECT * FROM user_master WHERE designation="Operator" AND record_status="1"';
   $OperatorList1 = $this->ExecuteQuery($OperatorListquery,"select");
   $objSmarty->assign('OperatorList1',$OperatorList1);
  
  }
  
  function PendingCrateList()
  {
   global $config,$objSmarty;
   $PendingCratequery = 'SELECT * FROM assembly_batch_master WHERE completed_status="0" AND record_status="1"';
   $PendingCrateList1 = $this->ExecuteQuery($PendingCratequery,"select");
   $objSmarty->assign('PendingCrateList1',$PendingCrateList1);
  
  }
  
  
    function PickerusernameList()
  {
   global $config,$objSmarty;
   $pickerlist = 'SELECT * FROM user_master WHERE record_status="1"';
   $pickerlistuserresult = $this->ExecuteQuery($pickerlist,"select");
   $objSmarty->assign('pickerlistuserresult',$pickerlistuserresult);
  
  }
  
      function PickerusernameListpicker()
  {
   global $config,$objSmarty;
    $pickerlist = 'SELECT * FROM user_master WHERE record_status="1" AND user_group="Picker"'; 
   $pickerlistuserpickerresult = $this->ExecuteQuery($pickerlist,"select");
   $objSmarty->assign('pickerlistuserpickerresult',$pickerlistuserpickerresult);
  
  }
  
   function PickReports($objArray='')
  {
   global $config,$objSmarty,$_POST;
   
   if($_POST['pick_category']!='ALL')
   {
    $PickReportsList = 'SELECT * FROM pick_list_master WHERE 
   pick_list_master.pick_category ="'.trim($_POST['pick_category']).'" AND
   pick_list_master.pick_status ="'.trim($_POST['pick_status']).'" AND
   pick_list_master.pick_date>="'.$_POST["From_Date"].'" AND 
   pick_list_master.pick_date<="'.$_POST["To_Date"].'" AND 
   pick_list_master.record_status="1"'; 
  
   $PickReportsList = $this->ExecuteQuery($PickReportsList,"select");
    $objSmarty->assign('PickReportsList',$PickReportsList);
  }
  else{
  
    $PickReportsList = 'SELECT * FROM pick_list_master WHERE 
	pick_list_master.pick_status ="'.trim($_POST['pick_status']).'" AND 
	pick_list_master.pick_date>="'.$_POST["From_Date"].'" AND 
	pick_list_master.pick_date<="'.$_POST["To_Date"].'" AND 
	pick_list_master.record_status="1"';
  
   $PickReportsList = $this->ExecuteQuery($PickReportsList,"select");
    $objSmarty->assign('PickReportsList',$PickReportsList);
  
  }
  }
  
   function PickedReports($objArray = '')
    {
        global $config,$objSmarty,$_POST;
		if($_POST['pick_category']!='ALL')
       {
  $PickedReportsList = 'SELECT * FROM pick_list_master WHERE 
   pick_list_master.pick_category ="'.trim($_POST['pick_category']).'" AND
   pick_list_master.picker_emp_code ="'.trim($_POST['picker_emp']).'" AND
   pick_list_master.pick_date>="'.$_POST["From_Date"].'" AND 
   pick_list_master.pick_date<="'.$_POST["To_Date"].'" AND 
   pick_list_master.record_status="1"';
  
   $PickedReportsList = $this->ExecuteQuery($PickedReportsList, "select");
        $objSmarty->assign('PickedReportsList', $PickedReportsList);  
		}
  else{
	$PickedReportsList = 'SELECT * FROM pick_list_master WHERE 
   pick_list_master.picker_emp_code ="'.trim($_POST['picker_emp']).'" AND
   pick_list_master.pick_date>="'.$_POST["From_Date"].'" AND 
   pick_list_master.pick_date<="'.$_POST["To_Date"].'" AND 
   pick_list_master.record_status="1"';;
        $PickedReportsList = $this->ExecuteQuery($PickedReportsList, "select");
        $objSmarty->assign('PickedReportsList', $PickedReportsList);
    }
}

     function PickItemReports($objArray='')
  {
   global $config,$objSmarty,$_POST;
   
   if($_POST['pick_category']=='ALL')
   {
 
      if($_POST['pick_status']=='EqualItems'){
	  $PickReportsitemList = 'SELECT * FROM pick_list_details,pick_list_master WHERE 
	    pick_list_details.pick_id = pick_list_master.pick_id AND
	    pick_list_details.shortage_qty="0" AND 
		pick_list_master.pick_date>="'.$_POST["From_Date"].'" AND
		pick_list_master.pick_date<="'.$_POST["To_Date"].'" AND 
		pick_list_master.record_status="1"';  
	  }
	   if($_POST['pick_status']=='LesserItems')
	   {
	   $PickReportsitemList = 'SELECT * FROM pick_list_details,pick_list_master WHERE
	     pick_list_details.pick_id = pick_list_master.pick_id AND
		 pick_list_details.shortage_qty<>"0" AND
		 pick_list_master.pick_date>="'.$_POST["From_Date"].'" AND
		 pick_list_master.pick_date<="'.$_POST["To_Date"].'" AND
		 pick_list_master.record_status="1"'; 
	  }
	   if($_POST['pick_status']=='CancelledItems')
	   {
	   $PickReportsitemList = 'SELECT * FROM pick_list_details,pick_list_master WHERE
	     pick_list_details.pick_id = pick_list_master.pick_id AND
		 pick_list_details.shortage_qty<>"0" AND
		 pick_list_master.pick_date>="'.$_POST["From_Date"].'" AND
		 pick_list_master.pick_date<="'.$_POST["To_Date"].'" AND
		 pick_list_master.record_status="1"';
	}
     $PickReportsitemList1 = $this->ExecuteQuery($PickReportsitemList,"select");
    $objSmarty->assign('PickReportsitemList1',$PickReportsitemList1);
	


  }
  else{
  
       if($_POST['pick_status']='EqualItems'){
	 $PickReportsitemList = 'SELECT * FROM pick_list_details,pick_list_master WHERE  
	 pick_list_master.pick_category ="'.trim($_POST['pick_category']).'" AND
	   pick_list_master.pick_id=pick_list_details.pick_id AND
	    pick_list_details.shortage_qty="0" AND 
		pick_list_master.pick_date>="'.$_POST["From_Date"].'" AND 
		 pick_list_master.pick_date<="'.$_POST["To_Date"].'" AND 
		  pick_list_details.pick_status<>"Cancelled" AND 
		 pick_list_master.record_status="1"';
	  }
	   if($_POST['pick_status']='LesserItems'){
	   $PickReportsitemList = 'SELECT * FROM pick_list_details,pick_list_master WHERE
	     pick_list_master.pick_category ="'.trim($_POST['pick_category']).'" AND
	    pick_list_master.pick_id=pick_list_details.pick_id AND
		 pick_list_details.shortage_qty<>"0" AND 
		 pick_list_master.pick_date>="'.$_POST["From_Date"].'" AND
		   pick_list_master.pick_date<="'.$_POST["To_Date"].'" AND
		    pick_list_details.pick_status<>"Cancelled" AND 
		    pick_list_master.record_status="1"';
	  }
	   if($_POST['pick_status']='CancelledItems'){
	   $PickReportsitemList = 'SELECT * FROM pick_list_details,pick_list_master WHERE 
	    pick_list_master.pick_category ="'.trim($_POST['pick_category']).'" AND
	   pick_list_master.pick_id=pick_list_details.pick_id AND 
	   pick_list_details.pick_status="Cancelled" AND
	    pick_list_master.pick_date>="'.$_POST["From_Date"].'" AND 
		 pick_list_master.pick_date<="'.$_POST["To_Date"].'" AND
		  pick_list_master.record_status="1"';
	  }
  }
     $PickReportsitemList = $this->ExecuteQuery($PickReportsitemList,"select");
    $objSmarty->assign('PickReportsitemList',$PickReportsitemList);
  
  }

  
  
  
  
 //******************************************************************************************* 
   function OperatorWiseReports($objArray='')
  {
   global $config,$objSmarty,$_POST;
   
   if($_POST['username']=="ALL")
   {
   $OperatorReportsquery = 'SELECT * FROM assembly_batch_master WHERE batch_date>="'.$_POST["From_Date"].'" AND  batch_date<="'.$_POST["To_Date"].'" AND record_status="1"'; 
   $OperatorReportsList = $this->ExecuteQuery($OperatorReportsquery,"select");
  
   
  }
  
  else{
  
   $OperatorReportsquery = 'SELECT * FROM assembly_batch_master WHERE operator="'.$_POST["username"].'" AND batch_date>="'.$_POST["From_Date"].'" AND  batch_date<="'.$_POST["To_Date"].'" AND record_status="1"';
   $OperatorReportsList = $this->ExecuteQuery($OperatorReportsquery,"select");
  
  }
    $objSmarty->assign('OperatorReportsList',$OperatorReportsList);
  
  }
  
    function PartWiseReports($objArray='')
  {
   global $config,$objSmarty,$_POST;
   
   if($_POST['part_name']=="ALL")
   {
  $PartReportsquery = 'SELECT * FROM assembly_batch_master WHERE batch_date>="'.$_POST["From_Date"].'" AND  batch_date<="'.$_POST["To_Date"].'" AND record_status="1"'; 
   $PartReportsList = $this->ExecuteQuery($PartReportsquery,"select");
  
   
  }
  
  else{
  
   $PartReportsquery = 'SELECT * FROM assembly_batch_master WHERE part_name="'.$_POST["part_name"].'" AND batch_date>="'.$_POST["From_Date"].'" AND  batch_date<="'.$_POST["To_Date"].'" AND record_status="1"'; 
   $PartReportsList = $this->ExecuteQuery($PartReportsquery,"select");
  
  }
    $objSmarty->assign('PartReportsList',$PartReportsList);
  
  }
  
  
  
   function CrateReports($objArray='')
  {
   global $config,$objSmarty,$_POST;
   
   if($_POST['crate_name']=="ALL")
   {
   $Cratequery = 'SELECT * FROM assembly_batch_master WHERE batch_date>="'.$_POST["From_Date"].'" AND  batch_date<="'.$_POST["To_Date"].'" AND record_status="1"'; 
   $CrateList = $this->ExecuteQuery($Cratequery,"select");
  
   
  }
  
  else{
  
   $Cratequery = 'SELECT * FROM assembly_batch_master WHERE crate_name="'.$_POST["crate_name"].'" AND batch_date>="'.$_POST["From_Date"].'" AND  batch_date<="'.$_POST["To_Date"].'" AND record_status="1"'; 
   $CrateList = $this->ExecuteQuery($Cratequery,"select");
  
  }
    $objSmarty->assign('CrateList',$CrateList);
  
  }
  
function CompletedCrateDetailsReports($objArray='')
  {
   global $config,$objSmarty,$_POST;
  
   $CrateDetailsquery = 'SELECT assembly_batch_details.*, part_master.part_name, part_master.sap_code, assembly_batch_master.batch_date, assembly_batch_master.complete_datetime,assembly_batch_master.total_qty, line_master.scan_laser_qr FROM assembly_batch_details,part_master, assembly_batch_master,line_master WHERE assembly_batch_master.crate_serial_no="'.$_POST["crate_name"].'" AND assembly_batch_master.crate_serial_no=assembly_batch_details.crate_serial_no AND assembly_batch_master.completed_status="1" AND assembly_batch_master.part_code=part_master.part_code AND assembly_batch_master.record_status="1" AND line_master.line_no=assembly_batch_master.line_no';
   $CrateDetailsList = $this->ExecuteQuery($CrateDetailsquery,"select");
      $objSmarty->assign('CrateDetailsList',$CrateDetailsList);
  
  }
  
/****************************************************Current Inventory Report*******************************************************************************/
}




 ?>
