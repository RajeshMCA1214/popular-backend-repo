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
  
 
  function ReportsLeft()
  {
   global $config,$objSmarty;
   $ReportmenuLeft = 'SELECT * FROM user_role_master WHERE menuType="Reports" AND record_status="1"';
   $ReportMenu = $this->ExecuteQuery($ReportmenuLeft,"select");
   $objSmarty->assign('ReportMenu',$ReportMenu);
  
  }
  
   function ReportsLeft2324()
  {
   global $config,$objSmarty;
   $ReportmenuLeft2324 = 'SELECT * FROM user_role_master WHERE menuType="Reports2324" AND record_status="1"';
   $ReportMenu2324 = $this->ExecuteQuery($ReportmenuLeft2324,"select");
   $objSmarty->assign('ReportMenu2324',$ReportMenu2324);
  
  }
  
  
   function PickList()
  {
   global $config,$objSmarty;
   $ShiftListquery = 'SELECT * FROM pick_list_master WHERE  record_status="1"';
   $PickList1 = $this->ExecuteQuery($ShiftListquery,"select");
   $objSmarty->assign('PickList1',$PickList1);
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
  function PickIDReports()
  {
   global $config,$objSmarty;
   $pickeridlist = 'SELECT pick_list_master.*,pick_list_details.* FROM pick_list_master,pick_list_details WHERE pick_list_master.pick_id = pick_list_details.pick_id AND pick_list_master.record_status="1" AND pick_list_master.pick_id="'.trim($_POST['pick_id']).'"';
   $pickidresult = $this->ExecuteQuery($pickeridlist,"select");
   $objSmarty->assign('pickidresult',$pickidresult);
  
  }
   function PickedReports($objArray = '')
    {
        global $config,$objSmarty,$_POST;
		if($_POST['pick_category']!='ALL')
       {
  $PickedReportsList = 'SELECT * FROM pick_list_master WHERE 
   pick_list_master.pick_category ="'.trim($_POST['pick_category']).'" AND
   pick_list_master.picker_emp_code ="'.trim($_POST['employee_code']).'" AND
   pick_list_master.pick_date>="'.$_POST["From_Date"].'" AND 
   pick_list_master.pick_date<="'.$_POST["To_Date"].'" AND 
   pick_list_master.record_status="1"';
  
   $PickedReportsList = $this->ExecuteQuery($PickedReportsList, "select");
        $objSmarty->assign('PickedReportsList', $PickedReportsList);  
		}
  else{
$PickedReportsList = 'SELECT * FROM pick_list_master WHERE 
   pick_list_master.picker_emp_code ="'.trim($_POST['employee_code']).'" AND
   pick_list_master.pick_date>="'.$_POST["From_Date"].'" AND 
   pick_list_master.pick_date<="'.$_POST["To_Date"].'" AND 
   pick_list_master.record_status="1"';
        $PickedReportsList = $this->ExecuteQuery($PickedReportsList, "select");
        $objSmarty->assign('PickedReportsList', $PickedReportsList);
    }
}


function CutTagReports($objArray = '')
{
    global $config, $objSmarty, $_POST;

    // Sanitize input
    $employee_code = trim($_POST['employee_code']);
    $pick_category = trim($_POST['pick_category']);
    $from_date     = $_POST['From_Date'];
    $to_date       = $_POST['To_Date'];

    // Base query: join details + master
    $query = "
        SELECT pd.*, 
               pm.picker_emp_code, 
			    um.username,
               pm.pick_category, 
               pm.pick_date, 
               pm.picklisttime, 
               pm.telecaller,
			   pm.custcode, 
			   pm.custname
        FROM pick_list_details pd
        INNER JOIN pick_list_master pm
            ON pd.pick_id = pm.pick_id
		INNER JOIN user_master um
            ON pm.picker_emp_code = um.employee_code
        WHERE pd.pick_status = 'Cancelled'  -- or remove this to get all
          AND pm.pick_date >= '{$from_date}'
          AND pm.pick_date <= '{$to_date}'
    ";

    // Employee filter
    if ($employee_code != 'ALL') {
        $query .= " AND pm.picker_emp_code = '{$employee_code}'";
    }

    // Category filter
    if ($pick_category != 'ALL') {
        $query .= " AND pm.pick_category = '{$pick_category}'";
    }

    // Active records
    $query .= " AND pm.record_status = 1";

    // Execute
    $CutTagReportsList = $this->ExecuteQuery($query, "select");

    // Assign to Smarty
    $objSmarty->assign('CutTagReportsList', $CutTagReportsList);
}


function StockAuditReports($objArray = '')
{
    global $config, $objSmarty, $_POST;

      $from_date     = $_POST['From_Date'];
    $to_date       = $_POST['To_Date'];

    if($from_date != '' && $to_date != '') {
        // Convert to full datetime range (start of day to end of day)
        $from_datetime = $from_date . " 00:00:00";
        $to_datetime   = $to_date   . " 23:59:59";

        // Query stock_count table (escape 'date' column with backticks)
        $query = "
            SELECT *
            FROM stock_count
            WHERE confirm_status = 1
              AND `date` >= '{$from_datetime}'
              AND `date` <= '{$to_datetime}'
            ORDER BY `date` ASC
        ";

        // Execute query
        $StockReportsList = $this->ExecuteQuery($query, "select");

        // Assign to Smarty
        $objSmarty->assign('StockReportsList', $StockReportsList);
    } 
}

     function PickItemReports($objArray='')
  {
   global $config,$objSmarty,$_POST;
   
   if($_POST['pick_category']=='ALL')
   {
 
      if($_POST['pick_status']=='EqualItems'){
	    $PickReportsitemList2 = 'SELECT * FROM pick_list_details,pick_list_master WHERE 
	    pick_list_details.pick_id = pick_list_master.pick_id AND
	    pick_list_details.shortage_qty="0" AND 
		pick_list_master.pick_date>="'.$_POST["From_Date"].'" AND
		pick_list_master.pick_date<="'.$_POST["To_Date"].'" AND 
		pick_list_master.record_status="1"';
	  }
	   if($_POST['pick_status']=='LesserItems')
	   {
	   $PickReportsitemList2 = 'SELECT * FROM pick_list_details,pick_list_master WHERE
	     pick_list_details.pick_id = pick_list_master.pick_id AND
		 pick_list_details.shortage_qty<>"0" AND
		 pick_list_master.pick_date>="'.$_POST["From_Date"].'" AND
		 pick_list_master.pick_date<="'.$_POST["To_Date"].'" AND
		 pick_list_master.record_status="1"'; 
	  }
	   if($_POST['pick_status']=='CancelledItems')
	   {
	    $PickReportsitemList1 = 'SELECT  *,pick_list_details.pick_status AS detailstatus,pick_list_details.slno AS detilslno FROM pick_list_details,pick_list_master,user_master WHERE 
	   user_master.employee_code=pick_list_master.picker_emp_code AND
	   pick_list_details.stockqty>=1 AND
	   pick_list_master.pick_id=pick_list_details.pick_id AND 
	   pick_list_details.pick_status="Cancelled" AND
	    pick_list_master.pick_date>="'.$_POST["From_Date"].'" AND 
		 pick_list_master.pick_date<="'.$_POST["To_Date"].'" AND
		  pick_list_master.record_status="1"';
	}
     $PickReportsitemList = $this->ExecuteQuery($PickReportsitemList2,"select");
    $objSmarty->assign('PickReportsitemList',$PickReportsitemList);
	


  }
  else{
  
       if($_POST['pick_status']='EqualItems'){
	 $PickReportsitemList1 = 'SELECT * FROM pick_list_details,pick_list_master WHERE  
	 pick_list_master.pick_category ="'.trim($_POST['pick_category']).'" AND
	   pick_list_master.pick_id=pick_list_details.pick_id AND
	    pick_list_details.shortage_qty="0" AND 
		pick_list_master.pick_date>="'.$_POST["From_Date"].'" AND 
		 pick_list_master.pick_date<="'.$_POST["To_Date"].'" AND 
		  pick_list_details.pick_status<>"Cancelled" AND 
		 pick_list_master.record_status="1"';
	  }
	   if($_POST['pick_status']='LesserItems'){
	   $PickReportsitemList1 = 'SELECT * FROM pick_list_details,pick_list_master WHERE
	     pick_list_master.pick_category ="'.trim($_POST['pick_category']).'" AND
	    pick_list_master.pick_id=pick_list_details.pick_id AND
		 pick_list_details.shortage_qty<>"0" AND 
		 pick_list_master.pick_date>="'.$_POST["From_Date"].'" AND
		   pick_list_master.pick_date<="'.$_POST["To_Date"].'" AND
		    pick_list_details.pick_status<>"Cancelled" AND 
		    pick_list_master.record_status="1"';
	  }
	   if($_POST['pick_status']='CancelledItems'){
	 /*  $PickReportsitemList1 = 'SELECT  *,pick_list_details.pick_status AS detailstatus,pick_list_details.slno AS detilslno FROM pick_list_details,pick_list_master WHERE 
	    pick_list_master.pick_category ="'.trim($_POST['pick_category']).'" AND
	   pick_list_master.pick_id=pick_list_details.pick_id AND 
	   pick_list_details.pick_status="Cancelled" AND
	    pick_list_master.pick_date>="'.$_POST["From_Date"].'" AND 
		 pick_list_master.pick_date<="'.$_POST["To_Date"].'" AND
		  pick_list_master.record_status="1"';*/
		  
		   $PickReportsitemList1 = 'SELECT  *,pick_list_details.pick_status AS detailstatus,pick_list_details.slno AS detilslno FROM pick_list_details,pick_list_master,user_master WHERE 
		    pick_list_master.pick_category ="'.trim($_POST['pick_category']).'" AND
	   user_master.employee_code=pick_list_master.picker_emp_code AND
	   pick_list_details.stockqty>=1 AND
	   pick_list_master.pick_id=pick_list_details.pick_id AND 
	   pick_list_details.pick_status="Cancelled" AND
	    pick_list_master.pick_date>="'.$_POST["From_Date"].'" AND 
		 pick_list_master.pick_date<="'.$_POST["To_Date"].'" AND
		  pick_list_master.record_status="1"';
	  }
  }
     $PickReportsitemList = $this->ExecuteQuery($PickReportsitemList1,"select");
    $objSmarty->assign('PickReportsitemList',$PickReportsitemList);
  
  }

  
  
  
  
 
  
/****************************************************Current Inventory Report*******************************************************************************/
}




 ?>
