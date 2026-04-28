<?php /* Smarty version 2.6.25, created on 2026-04-03 12:11:44
         compiled from stockAuditReport.tpl */ ?>
<?php require_once(SMARTY_CORE_DIR . 'core.load_plugins.php');
smarty_core_load_plugins(array('plugins' => array(array('modifier', 'date_format', 'stockAuditReport.tpl', 108, false),)), $this); ?>
	<!-- Datepicker -->
	<link rel="stylesheet" href="css/plugins/datepicker/datepicker.css">
		<!-- Datepicker -->
	<script src="js/plugins/datepicker/bootstrap-datepicker.js"></script>

<!-- Bootbox -->
	<script src="js/plugins/bootbox/jquery.bootbox.js"></script>
	<!-- New DataTables -->
	<script src="js/plugins/momentjs/jquery.moment.min.js"></script>
	<script src="js/plugins/momentjs/moment-range.min.js"></script>
	<script src="js/plugins/datatables/jquery.dataTables.min.js"></script>
	<script src="js/plugins/datatables/extensions/dataTables.tableTools.min.js"></script>
	<script src="js/plugins/datatables/extensions/dataTables.colReorder.min.js"></script>
	<script src="js/plugins/datatables/extensions/dataTables.colVis.min.js"></script>
	<script src="js/plugins/datatables/extensions/dataTables.scroller.min.js"></script>
	
	<!-- Bootbox -->
	<script src="js/plugins/form/jquery.form.min.js"></script>
	<!-- Validation -->
	<script src="js/plugins/validation/jquery.validate.min.js"></script>
	<script src="js/plugins/validation/additional-methods.min.js"></script>
	<!-- Sparkline -->
	<script src="js/plugins/sparklines/jquery.sparklines.min.js"></script>


	<!-- Chosen -->
	<script src="js/plugins/chosen/chosen.jquery.min.js"></script>
<!-- dataTables -->
	<link rel="stylesheet" href="css/plugins/datatable/TableTools.css">
	<!-- chosen -->
	<link rel="stylesheet" href="css/plugins/chosen/chosen.css">
<?php echo '
	<script type="text/javascript">


	$(document).ready(function() {
$("#getValues").click(function(){
				//alert("Hello");
				
				var fields=["From_Date","To_Date"];

				for(i=0;i<fields.length;i++)
				{
				current_iteration = document.getElementById(fields[i]).value;
				document.getElementById(fields[i]).style.borderColor="";
						if(current_iteration=="")
						{			
						document.getElementById(fields[i]).focus();
						document.getElementById(fields[i]).style.borderColor="red";									
						return false;
						}
				
					if(i==0)
					{
					if(current_iteration=="")
					{
					alert("Please select the FromDate");
					document.getElementById(fields[i]).focus();
					document.getElementById(fields[i]).style.borderColor="red";	
					return false;
					}
					}
					if(i==1)
					{
					if(current_iteration=="")
					{
					alert("Please select the ToDate");
					document.getElementById(fields[i]).focus();
					document.getElementById(fields[i]).style.borderColor="red";	
					return false;
					}
					}	
				
				}
				
			// alert("hiiiiiiiiii");				
              FormName= document.StockAuditReport;
  			  FormName.method= "POST";
              FormName.submit();	
			 });
/***********************************************Form Submit End******************************************************************/							 
 });
	
	</script>

'; ?>

<link rel="stylesheet" href="css/plugins/datatable/TableTools.css">
	<!-- chosen -->
	<link rel="stylesheet" href="css/plugins/chosen/chosen.css">
<?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => 'reportsMasterLeft.tpl', 'smarty_include_vars' => array()));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?>


<div id="main">
<div class="container-fluid">
<div class="page-header">
	<div class="pull-left">
		<h1>Stock Audit Report</h1>
	</div>
	<div class="pull-right">

		
		<ul class="stats">
			
			<li class='lightred'>
				<i class="fa fa-calendar"></i>

				<div class="details">
					<span class="big"><?php echo ((is_array($_tmp=time())) ? $this->_run_mod_handler('date_format', true, $_tmp, '%B %e, %Y') : smarty_modifier_date_format($_tmp, '%B %e, %Y')); ?>
</span>
					<span><?php echo ((is_array($_tmp=time())) ? $this->_run_mod_handler('date_format', true, $_tmp, '%H:%M') : smarty_modifier_date_format($_tmp, '%H:%M')); ?>
</span>
				</div>
			</li>
		</ul>
	</div>
</div>

<div class="breadcrumbs">
	<ul>
	
		<li>
			<a href="dashboard.php">Dashboard</a>
			<i class="fa fa-angle-right"></i>
		</li>
		<li>
			<a href="#">Stock Audit Report</a>
		</li>
	</ul>
	<div class="close-bread">
		<a href="#">
			<i class="fa fa-times"></i>
		</a>
	</div>
</div>

<div class="row">
<div class="col-sm-12" align="right">

</div>
</div>
<div class="row">
<div class="col-sm-12">
<div class="box box-color box-small box-bordered">
<div class="box-title">
	<h3>
		<i class="glyphicon-list"></i>Stock Audit Report <?php echo $this->_supers['session']['WarehouseName']; ?>

	</h3>
</div>
<div class="box-content">
<form action="#" method="POST" name="StockAuditReport" id="StockAuditReport" class='form-vertical' >
									<input  type="hidden" name="hdAction" id="hdAction" />
									<div class="row">
									
								
										<div class="col-sm-2">
											<div class="form-group">
											<div class="form-group">
												<label for="From_Date" class="control-label ">From Date:</label>
												<input type="text" name="From_Date" autocomplete="off" id="From_Date" placeholder="From Date" readonly="true"  class="form-control datepick">
											</div>	
											
											</div>
										</div>
										<div class="col-sm-2">
											<div class="form-group">
												<label for="To_Date" class="control-label">To Date:</label>
												<input type="type" name="To_Date" autocomplete="off" id="To_Date" placeholder="To Date" readonly="true" class="form-control datepick">
											</div>
										</div>
										<div class="col-sm-4" align="left">
											<div class="form-group">
											<label class="control-label"></label><br />
												<input type="button" id="getValues" class="btn btn-success" value="Submit" /> &nbsp;&nbsp; &nbsp;&nbsp;
													<div class="btn-group" >
		                                                 <button type="button" class="btn btn-orange dropdown-toggle btn--icon" onclick="DownloadExcel();">
		                                                        <i class="fa fa-file-excel-o" aria-hidden="true"></i>  &nbsp;&nbsp;Download Excel </a></button>
                                          </div>
                                           	</div>
									        	</div>
									            	</div>
 								</form>
<table class="table table-hover table-nomargin table-bordered dataTable dataTable-scroll-x" data-nosort="0" data-checkall="all">
<thead>
<tr>

            <th>Sheet No</th>
            <th>Part No</th>
            <th>Part Name</th>
            <th>Rack No</th>
            <th>Stock Qty</th>
            <th>MRP</th>
            <th>Employee Code</th>
            <th>Helper</th>
            <th>Confirm Status</th>
            <th>Date</th>
            
</tr>
</thead>
<tbody>
 <?php $_from = $this->_tpl_vars['StockReportsList']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }if (count($_from)):
    foreach ($_from as $this->_tpl_vars['row']):
?>
        <tr>
            
            <td><?php echo $this->_tpl_vars['row']['sheet_no']; ?>
</td>
            <td><?php echo $this->_tpl_vars['row']['part_no']; ?>
</td>
            <td><?php echo $this->_tpl_vars['row']['part_name']; ?>
</td>
            <td><?php echo $this->_tpl_vars['row']['rack_no']; ?>
</td>
            <td><?php echo $this->_tpl_vars['row']['stock_qty']; ?>
</td>
            <td><?php echo $this->_tpl_vars['row']['mrp']; ?>
</td>
            <td><?php echo $this->_tpl_vars['row']['employee_code']; ?>
</td>
            <td><?php echo $this->_tpl_vars['row']['helper']; ?>
</td>
            <td><?php if ($this->_tpl_vars['row']['confirm_status'] == 1): ?>Completed<?php else: ?>Pending<?php endif; ?></td>
            <td><?php echo $this->_tpl_vars['row']['date']; ?>
</td>
        </tr>
        <?php endforeach; endif; unset($_from); ?>
</tbody>
</table>
</div>

<br />
</div>
</div>
</div>
</div>
</div>
</div>

 <?php echo '  
<!--<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>-->
<script type="text/javascript">


 function DownloadExcel()
 {
 
 
	//var userid =btoa(document.getElementById(\'melist\').value); 
		   var from =document.getElementById(\'From_Date\').value; 
		   var to =document.getElementById(\'To_Date\').value; 
		 
		  
		    if(from == "")
			{
			alert("Please Enter From Date");
			return false;
			}
			if(to == "")
			{
			alert("Please Enter To Date");
			return false;
			}
			
		if (from == null) {
			var d = new Date();
			var day = d.getDate();
			var lastday = d.getDate()-6;
			var month = d.getMonth() + 1;
			var year = d.getFullYear();
			to = year + "-" + month + "-" + day;
			from = year + "-" + month + "-" + lastday;
			//alert(to);
			//document.write("<b>" + day + "/" + month + "/" + year + "</b>")
		} 
		
		 var url = "./XlsStockAuditReport.php?&fromDate="+from+"&toDate="+to;
		
		//alert(url);
	$(location).attr(\'href\',url);
			                 }
</script>


'; ?>