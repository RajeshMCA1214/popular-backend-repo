<?php /* Smarty version 2.6.25, created on 2024-03-30 20:30:49
         compiled from pickListReports2324.tpl */ ?>
<?php require_once(SMARTY_CORE_DIR . 'core.load_plugins.php');
smarty_core_load_plugins(array('plugins' => array(array('modifier', 'date_format', 'pickListReports2324.tpl', 133, false),)), $this); ?>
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
				
				var fields=["pick_category","pick_status","From_Date","To_Date"];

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
					if(current_iteration==0)
					{
					alert("Please select the Pick Category");
					document.getElementById(fields[i]).focus();
					document.getElementById(fields[i]).style.borderColor="red";	
					return false;
					}
					}
					if(i==1)
					{
					if(current_iteration==0)
					{
					alert("Please select the Pick Status");
					document.getElementById(fields[i]).focus();
					document.getElementById(fields[i]).style.borderColor="red";	
					return false;
					}
					}					
					if(i==2)
					{
					if(current_iteration=="")
					{
					alert("Please select the FromDate");
					document.getElementById(fields[i]).focus();
					document.getElementById(fields[i]).style.borderColor="red";	
					return false;
					}
					}
					if(i==2)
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
              FormName= document.pickListReport;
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
		<h1>Pick List Report</h1>
	</div>
	<div class="pull-right">

		
		<ul class="stats">
			<!--<li class='satgreen'>
				<i class="fa fa-money"></i>

				<div class="details">
					<span class="big">$324,12</span>
					<span>Balance</span>
				</div>
			</li>-->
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
			<a href="#">Pick List Report</a>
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
<!--div class="btn-group" >
		<a href="#" class="btn btn-orange dropdown-toggle btn--icon">
		<i class="glyphicon-download"></i> &nbsp;&nbsp;Download Excel </a>
</div-->
<!--div class="btn-group">
		<a href="#" data-toggle="dropdown" class="btn btn-pink dropdown-toggle btn--icon">
		<i class="glyphicon-print"></i>&nbsp;&nbsp;Print Stock Transaction</a>
</div-->
</div>
</div>

<div class="row">
<div class="col-sm-12">
<div class="box box-color box-small box-bordered">
<div class="box-title">
<h3>
	<i class="glyphicon-list"></i>Pick List Report  <?php echo $this->_supers['session']['WarehouseName']; ?>

</h3>
</div>
<div class="box-content">
<form action="#" method="POST" name="pickListReport" id="pickListReport" class='form-vertical' >
									<input  type="hidden" name="hdAction" id="hdAction" />
									<div class="row">
									<div class="col-sm-2">
									<div class="form-group">
											<label for="company_name" class="control-label">Pick Category</label>
											<select name="pick_category" id="pick_category" class='chosen-select form-control' >
												<option value="0" selected="selected">--  Pick Category--</option>
												<option value="ALL">All</option>
												<option value="ROUTE">Local</option>
												<option value="BOOKING">Booking</option>
												<option value="TOWN BOOKING<">Town</option>
												<option value="PRO COURIER">Courier</option>
												<option value="DIRECT">Direct</option>
												<option value="SPL ROUTE">Spl Route</option>

											 </select>
										</div>
									</div>
									<div class="col-sm-2">
									<div class="form-group">
											<label for="company_name" class="control-label">Pick  Status</label>
											<select name="pick_status" id="pick_status" class='chosen-select form-control' >
												<option value="0" selected="selected">--  Pick Status--</option>
												<option value="Active">Active</option>
												<option value="Completed">Completed</option>
												<option value="Not Assigned">Not Assigned</option>
												<option value="Cancelled">Cancelled</option>
												<option value="Partially Completed">Partially Completed</option>
											</select>
										</div>
									</div>
										<div class="col-sm-2">
											<div class="form-group">
											<label for="From_Date" class="control-label ">From Date:</label>
												<input type="text" name="From_Date" autocomplete="off" id="From_Date" placeholder="From Date" readonly="true"  class="form-control datepick">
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
												<input type="button" id="getValues" class="btn btn-success" value="View" /> &nbsp;&nbsp; &nbsp;&nbsp;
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
	<th>Sl. No.</th>
	<th>Pick ID</th>
	<th>Company Code</th>
	<th>Bill Type</th>
	<th>Pick Category</th>
	<th>Customer Code</th>
	<th>Customer Name</th>
	<th>Pick Status</th>
	<th>Picker Emp Code</th>
	<th>Line Items</th>
	<th>Assigned Datetime</th>
	<th>Priority</th>
	<th class='hidden-680' width="150px" align="center">Action</th>
</tr>
</thead>
<tbody>
<?php $_from = $this->_tpl_vars['PickReportsList']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }if (count($_from)):
    foreach ($_from as $this->_tpl_vars['Lists']):
?>
<tr id="<?php echo $this->_tpl_vars['i']++; ?>
">
	<td><?php echo $this->_tpl_vars['i']; ?>
</td>
	<td><?php echo $this->_tpl_vars['Lists']['pick_id']; ?>
</td>
	<td><?php echo $this->_tpl_vars['Lists']['compcode']; ?>
</td>
	<td><?php echo $this->_tpl_vars['Lists']['billtype']; ?>
</td>
	<td><?php echo $this->_tpl_vars['Lists']['pick_category']; ?>
</td>
	<td><?php echo $this->_tpl_vars['Lists']['custcode']; ?>
</td>
	<td><?php echo $this->_tpl_vars['Lists']['custname']; ?>
</td>
	<td><?php if ($this->_tpl_vars['Lists']['pick_status'] == 'Active'): ?><span style="color:#009900">Active</span><?php endif; ?><?php if ($this->_tpl_vars['Lists']['pick_status'] == 'Completed'): ?><span style="color:#0066FF;">Completed</span><?php endif; ?> <?php if ($this->_tpl_vars['Lists']['pick_status'] == 'Not Assigned'): ?><span style="color:#FF9900;">Not Assigned</span><?php endif; ?><?php if ($this->_tpl_vars['Lists']['pick_status'] == 'Cancelled'): ?><span style="color:#CC3300;">Cancelled</span><?php endif; ?><?php if ($this->_tpl_vars['Lists']['pick_status'] == 'Partially Completed'): ?><span style="color:#FF00FF;">Partially Completed</span><?php endif; ?>  </td>
	<td><?php echo $this->_tpl_vars['Lists']['picker_emp_code']; ?>
</td>
	<td><?php echo $this->_tpl_vars['Lists']['pickitem_completed_qty']; ?>
</td>
	<td><?php echo $this->_tpl_vars['Lists']['pick_assign_datetime']; ?>
</td>
	<td><?php echo $this->_tpl_vars['Lists']['priority']; ?>
</td>
	<td class='hidden-480'>
    	
		<?php if ($this->_supers['session']['USER_GROUP'] == 'Super Admin'): ?>
		<a href="pickDetailsReport.php?PickID=<?php echo $this->_tpl_vars['Lists']['pick_id']; ?>
" class="btn" rel="tooltip" title="View">
			<i class="fa fa-search"></i>
		</a>
		<?php endif; ?>
		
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


 <?php echo '  
<!--<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>-->
<script type="text/javascript">


 function DownloadExcel()
 {
 
 
	//		   var userid =btoa(document.getElementById(\'melist\').value); 
		   var from =document.getElementById(\'From_Date\').value; 
		   var to =document.getElementById(\'To_Date\').value; 
		   var pick_category=document.getElementById(\'pick_category\').value; 
		   var pick_status=document.getElementById(\'pick_status\').value; 
		  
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
		
		 var url = "./XlsPickListReport2324.php?&fromDate="+from+"&toDate="+to+"&pick_category="+pick_category+"&pick_status="+pick_status;
		
		//alert(url);
	$(location).attr(\'href\',url);
			                 }
</script>


'; ?>