<?php /* Smarty version 2.6.25, created on 2023-11-21 16:10:41
         compiled from pickDetailsReport.tpl */ ?>
<?php require_once(SMARTY_CORE_DIR . 'core.load_plugins.php');
smarty_core_load_plugins(array('plugins' => array(array('modifier', 'date_format', 'pickDetailsReport.tpl', 144, false),)), $this); ?>
	<!-- chosen -->
	<link rel="stylesheet" href="css/plugins/chosen/chosen.css">

	<!-- Datepicker -->
	<link rel="stylesheet" href="css/plugins/datepicker/datepicker.css">
	<!-- icheck -->
	<link rel="stylesheet" href="css/plugins/icheck/all.css">
	<!-- Theme CSS -->
	<link rel="stylesheet" href="css/style.css">
	<!-- Color CSS -->
	<link rel="stylesheet" href="css/themes.css">

	<!-- jQuery -->
	<script src="js/jquery.min.js"></script>
	<!-- jQuery UI -->
	<script src="js/plugins/jquery-ui/jquery-ui.js"></script>
	<script src="js/plugins/bootbox/jquery.bootbox.js"></script>
	<!-- Datepicker -->
	<script src="js/plugins/datepicker/bootstrap-datepicker.js"></script>

	<!-- Chosen -->
	<script src="js/plugins/chosen/chosen.jquery.min.js"></script>

	<!-- icheck -->
	<script src="js/plugins/icheck/jquery.icheck.min.js"></script>
<?php echo '

<script type="text/javascript">

$(document).ready(function() {
//$("#NewPriority").hide();
$("#priorityChange").click(function(){
//$("#OldPriority").show();
//$("#NewPriority").show();
	var bill_date = document.getElementById("billdate").value;
	var oldpty = document.getElementById("priority").value;
	var pid = document.getElementById("pickid").value;
	var pickcat = document.getElementById("pick_category").value;
//$(\'#new_priority\').find(\'option:not(:first)\').remove();
//$(\'#new_priority\').trigger("chosen:updated");
$.ajax({
type: "POST",
url: "ajaxGetPriority.php",
data: {pick_id:pid,oldpriority:oldpty,billdate:bill_date,pickcategory:pickcat},
dataType: "JSON",
cache: false,
success: function(json){
	//alert(json);
		var option = json.toString()
		$(\'#new_priority\').append(option);
		$(\'#new_priority\').trigger("chosen:updated");
      
}
});
});


$("#priorityUpdate").click(function(){

	var bill_date = document.getElementById("billdate").value;
	var newpriority = document.getElementById("new_priority").value;
//	alert(newpriority);
	var oldpty = document.getElementById("priority").value;
	var pid = document.getElementById("pickid").value;
	$.ajax({
	type: "POST",
	url: "ajax_updatePriority.php",
	data: {pick_id:pid,priority:newpriority,oldpriority:oldpty,billdate:bill_date},
	//dataType: "JSON",
	cache: false,
	success: function(json){
		alert(json);
		location.reload();
		  
	}
	
	});	
	});


$("#PickDetailsImportJson").click(function(){
	//alert("hi");
	var pid = document.getElementById("pickid").value;
//	alert(pid);
	$.ajax({
	type: "POST",
	url: "ajax_reSync.php",
	data: {pick_id:pid},
	//dataType: "JSON",
	cache: false,
	success: function(json){
		alert(json);
		location.reload();
		  
	}
	
	});	
	});
});


function numericFilter(data) 
{
   data.value = data.value.replace(/[^.0-9]/ig,"");
}	
function textFilter(data)
{
   data.value = data.value.replace(/[^ .a-z]/ig,"");
}	

</script>
<script type="text/javascript">
$(document).ready(function() {
//alert("stat");
$("#change_status").click(function(){
//alert("swerttat");
    var stat = document.getElementById("status").value;
	//alert(stat);
	var pid = document.getElementById("pickid").value;
	//alert(pid);
	$.ajax({
	type: "POST",
	url: "ajax_UpdateStatus.php",
	data: {pick_id:pid,status:stat},
	dataType: "JSON",
	cache: false,
	success: function(json){
		alert(json);
		location.reload();
		  
	}
	
	});	
	});
});
</script>
'; ?>

<?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => 'mastersleft.tpl', 'smarty_include_vars' => array()));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?>
<div id="main">
<div class="container-fluid">
<div class="page-header">
	<div class="pull-left">
		<h3> <?php echo $this->_supers['get']['pickCat']; ?>
 Pick List Details Report: <span style="color:#3399FF">#<?php echo $this->_supers['get']['PickID']; ?>
</span> </h3>
		&nbsp;&nbsp;<span><?php echo ((is_array($_tmp=$this->_tpl_vars['PageList2']['0']['gate_entry_datetime'])) ? $this->_run_mod_handler('date_format', true, $_tmp, ' %e %B %Y %H:%M:%S') : smarty_modifier_date_format($_tmp, ' %e %B %Y %H:%M:%S')); ?>
</span>
	</div>
	<div class="pull-right">
		
		<ul class="stats">
		
			<li class='satgreen'>
				<i class="fa fa-binoculars"></i>

				<div class="details">
					<span class="big" style="font-size:20px;" id="completeddata"><?php echo $this->_tpl_vars['CompletedPick']['0']['COMPLETED']; ?>
 Nos</span>
					<span style="font-size:20px;">Completed</span>
				</div>
			</li>
			<li class='lightred'>
			<i class="fa fa-binoculars"></i>
				<div class="details">
					<span class="big" style="font-size:20px;" id="pendingdata"><?php echo $this->_tpl_vars['LocalPick']['0']['PENDING']; ?>
 Nos</span>
					<span style="font-size:20px;">Pending &nbsp;&nbsp;&nbsp;&nbsp;</span>
				</div>
			</li>
			<li class='lightgrey'>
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
			<a href="#">Dashboard</a>
			<i class="fa fa-angle-right"></i>
		</li>
		<li>
			<a href="#">Pick List Details Report</a>
		</li>
	</ul>
	<div class="close-bread">
		<a href="#">
			<i class="fa fa-times"></i>
		</a>
	</div>
</div>
<br />
<?php if ($this->_tpl_vars['SuccessMessage'] != ""): ?>
 
 										<div class="alert alert-success alert-dismissable">
											<button type="button" class="close" data-dismiss="alert">&times;</button>
											<strong>Success !&nbsp; &nbsp;&nbsp;</strong><?php echo $this->_tpl_vars['SuccessMessage']; ?>

										</div>
            <?php endif; ?>
            <?php if ($this->_tpl_vars['ErrorMessage'] != ""): ?>
										<div class="alert alert-danger alert-dismissable">
											<button type="button" class="close" data-dismiss="alert">&times;</button>
											<strong>Error !&nbsp; &nbsp;&nbsp;</strong><?php echo $this->_tpl_vars['ErrorMessage']; ?>

										</div>
            <?php endif; ?>
			<div class="pull-left">

<div class="btn-group" >
<button type="button" id="PickDetailsImportJson" name="PickDetailsImportJson" class='btn btn-blue btn-refresh' value="PickDetailsImportJson" >Pick Details Import Json  &nbsp;&nbsp;	<i class="fa fa-refresh"></i></button>
	
</div>

<div class="pull-right">

<!--<div class="btn-group" >
		<a href="localPickList.php" class="btn btn-success dropdown-toggle btn--icon">
		<i class="glyphicon-list"></i> &nbsp;&nbsp;List Pick</a>
</div>-->
<!--<div class="btn-group" >
		<a href="gateEntryList.php" class="btn btn-lightgrey dropdown-toggle btn--icon">
		<i class="glyphicon-list"></i> &nbsp;&nbsp;List Gate Entry</a>
</div>-->

</div>

         <div class="row">
					<div class="col-sm-12">
						<div class="box box-color box-small box-bordered">
							<div class="box-title">
								<h3>
									<i class="glyphicon-pen"></i>Pick List Details<?php if ($this->_supers['session']['USER_GROUP'] == 'Warehouse Admin'): ?>&nbsp;-&nbsp;<?php echo $this->_supers['session']['WarehouseName']; ?>
 <?php elseif ($this->_supers['session']['USER_GROUP'] == 'Company Admin'): ?>&nbsp;-&nbsp;<?php echo $this->_supers['session']['CompanyCode']; ?>
<?php elseif ($this->_supers['session']['USER_GROUP'] == 'Company User'): ?>&nbsp;-&nbsp;<?php echo $this->_supers['session']['CompanyCode']; ?>
	<?php endif; ?></h3>
							</div>
							<div class="box-content"> 
								<form action="#" method="POST" class='form-vertical' name="gateEntry" id="gateEntry">
								<input type="hidden" name="hdAction" id="hdAction" placeholder="" class="form-control">
								<input type="hidden" name="checkVal" id="checkVal" placeholder="" class="form-control">
								<input type="hidden" name="pickid" id="pickid" value="<?php echo $this->_supers['get']['PickID']; ?>
" class="form-control">
								<input type="hidden" name="pick_category" id="pick_category" value="<?php if ($this->_tpl_vars['PickListmaster']['0']['pick_category'] != ''): ?><?php echo $this->_tpl_vars['PickListmaster']['0']['pick_category']; ?>
<?php endif; ?>" class="form-control">
	
								
								
								<div class="row">

									<div class="col-sm-3">
									<div class="form-group"  >
											<label for="transferFor_company_name" class="control-label">Company Code:</label>
											<input type="text" name="compcode" id="compcode" value="<?php if ($this->_tpl_vars['PickListmaster']['0']['compcode'] != ''): ?><?php echo $this->_tpl_vars['PickListmaster']['0']['compcode']; ?>
<?php endif; ?>" placeholder="Company Code" class="form-control" readonly="">
										</div>
									</div>
									<div class="col-sm-3">
									<div class="form-group " >
											<label for="transferFor_warehouse_id" class="control-label">Bill Type:</label>
											<input type="text" name="billtype" id="billtype" value="<?php if ($this->_tpl_vars['PickListmaster']['0']['billtype'] != ''): ?><?php echo $this->_tpl_vars['PickListmaster']['0']['billtype']; ?>
<?php endif; ?>" placeholder="Bill Type" class="form-control" readonly="">
											</div>
									</div>
									<div class="col-sm-3">
											<div class="form-group">
												<label for="supplier_name" class="control-label">Bill No:</label>
												<input type="text" name="billno" id="billno" value="<?php if ($this->_tpl_vars['PickListmaster']['0']['billno'] != ''): ?><?php echo $this->_tpl_vars['PickListdetails']['0']['billno']; ?>
<?php endif; ?>" placeholder="Bill No" class="form-control" readonly="">
											</div>
											</div>
									<div class="col-sm-3">
											<div class="form-group">
												<label for="transferInStatus" class="control-label">Bill Date:</label>
												<input type="text" name="billdate" id="billdate"  value="<?php if ($this->_tpl_vars['PickListmaster']['0']['billdate'] != ''): ?><?php echo $this->_tpl_vars['PickListmaster']['0']['billdate']; ?>
<?php endif; ?>" placeholder="Bill Date" class="form-control" readonly="">
											</div>
										</div>
										
									

								</div>
								
								<div class="row">
					                      <div class="col-sm-3">
											<div class="form-group">
												<label for="transferInStatus" class="control-label"> Customer Code:</label>
												<input type="text" name="custcode" id="custcode" value="<?php if ($this->_tpl_vars['PickListmaster']['0']['custcode'] != ''): ?><?php echo $this->_tpl_vars['PickListmaster']['0']['custcode']; ?>
<?php endif; ?>" placeholder="Customer Code" class="form-control" readonly="">
											</div>
										</div>
										<div class="col-sm-3">
											<div class="form-group">
												<label for="supplier_name" class="control-label">Customer Name:</label>
												<input type="text" name="custname" id="custname" value="<?php if ($this->_tpl_vars['PickListmaster']['0']['custname'] != ''): ?><?php echo $this->_tpl_vars['PickListmaster']['0']['custname']; ?>
<?php endif; ?>" placeholder="Customer Name" class="form-control" readonly="">
											</div>
											</div>
											<div class="col-sm-3">
											<div class="form-group">
												<label for="vehicle_type" class="control-label">Picker Emp Code:</label>
												<input type="text" name="picker_emp_code	" id="picker_emp_code	" value="<?php if ($this->_tpl_vars['PickListmaster']['0']['picker_emp_code'] != ''): ?><?php echo $this->_tpl_vars['PickListmaster']['0']['picker_emp_code']; ?>
<?php endif; ?>" placeholder="Emp Code" class="form-control" readonly="">
											</div>
										</div>
											
										
										
										
										<div class="col-sm-3">
											<div class="form-group">
												<label for="purchase_order_no" class="control-label">Telecaller:</label>
												<input type="text" name="telecaller" id="telecaller" value="<?php if ($this->_tpl_vars['PickListmaster']['0']['telecaller'] != ''): ?><?php echo $this->_tpl_vars['PickListmaster']['0']['telecaller']; ?>
<?php endif; ?>" placeholder="Telecaller" class="form-control" readonly="">
											</div>
										</div>
										
										
									</div>
									
									<div class="row">
									<div class="col-sm-2">
											<div class="form-group">
												<label for="invoice_date" class="control-label">Pick Status:</label>
												<input type="text" name="pick_status" id="pick_status" placeholder="Pick Status" value="<?php if ($this->_tpl_vars['PickListmaster']['0']['pick_status'] != ''): ?><?php echo $this->_tpl_vars['PickListmaster']['0']['pick_status']; ?>
<?php endif; ?>" class="form-control" readonly="">
											</div>
										</div>
										
									<div class="col-sm-2">
											<div class="form-group">
												<label for="vehicle_type" class="control-label">R timestamp:</label>
												<input type="text" name="r_timestamp" id="r_timestamp" value="<?php if ($this->_tpl_vars['PickListmaster']['0']['r_timestamp'] != ''): ?><?php echo $this->_tpl_vars['PickListmaster']['0']['r_timestamp']; ?>
<?php endif; ?>" placeholder="R timestamp" class="form-control" readonly="">
											</div>
										</div>
										<div class="col-sm-2">
											<div class="form-group">
												<label for="remarks" class="control-label">Remarks:</label>
												<textarea type="text" name="remarks" id="remarks" placeholder="Remarks" rows="1" class="form-control" readonly="true"><?php if ($this->_tpl_vars['PickListmaster']['0']['remarks'] != ''): ?><?php echo $this->_tpl_vars['PickListmaster']['0']['remarks']; ?>
<?php endif; ?></textarea>
											</div>
										</div>
										<div class="col-sm-2" id="OldPriority">
											<div class="form-group">
												<label for="purchase_order_no" class="control-label">Priority:</label>
												<input type="text" name="priority" id="priority" value="<?php if ($this->_tpl_vars['PickListmaster']['0']['priority'] != ''): ?><?php echo $this->_tpl_vars['PickListmaster']['0']['priority']; ?>
<?php endif; ?>" placeholder="Priority" class="form-control" readonly="">	&nbsp;			</div>
												
										</div>
											
										
									</div>
										<br/>
<div  style="overflow:scroll;">
<table class="table table-hover table-nomargin table-bordered dataTable dataTable-scroll-x" data-nosort="0" data-checkall="all">
<thead>
<tr>
	<th>#</th>
	<th>Part No</th>
	<th>Part Name</th>
	<th>Quantity </th>
	<th>Rate</th>
	<th>Stock Qty</th>
	<th>Picked Qty</th>
	<th>Rack No</th>
	<th>Pick Date</th>
	<th>Pick Time</th>
	<th>Pick Status</th>
	<!--<th class='hidden-680' width="150px" align="center">Action</th> -->
</tr>
</thead>
<tbody>
<?php $_from = $this->_tpl_vars['PickListdetails']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }if (count($_from)):
    foreach ($_from as $this->_tpl_vars['listDet']):
?>
<tr id="<?php echo $this->_tpl_vars['i']++; ?>
">
	<td><?php echo $this->_tpl_vars['i']; ?>
</td>
	<td><?php echo $this->_tpl_vars['listDet']['partno']; ?>
</td>
	<td ><?php echo $this->_tpl_vars['listDet']['partname']; ?>
</td>
	<td><?php echo $this->_tpl_vars['listDet']['quantity']; ?>
</td>
	<td><?php echo $this->_tpl_vars['listDet']['rate']; ?>
</td>
	<td><?php echo $this->_tpl_vars['listDet']['stockqty']; ?>
</td>
	<td><?php echo $this->_tpl_vars['listDet']['picked_qty']; ?>
</td>
	<td><?php echo $this->_tpl_vars['listDet']['rackno']; ?>
</td>
	<td><?php if ($this->_tpl_vars['listDet']['pick_date'] == ''): ?> NA <?php else: ?> <?php echo $this->_tpl_vars['listDet']['pick_date']; ?>
 <?php endif; ?></td>
	<td><?php if ($this->_tpl_vars['listDet']['pick_time'] == ''): ?> NA <?php else: ?> <?php echo $this->_tpl_vars['listDet']['pick_time']; ?>
 <?php endif; ?></td>
	<td><?php if ($this->_tpl_vars['listDet']['pick_status'] == 'Active'): ?><span style="color:#009900">Active</span><?php endif; ?><?php if ($this->_tpl_vars['listDet']['pick_status'] == 'Completed'): ?><span style="color:#0066FF;">Completed</span><?php endif; ?> <?php if ($this->_tpl_vars['listDet']['pick_status'] == 'Not Assigned'): ?><span style="color:#FFCC00;">Not Assigned</span><?php endif; ?><?php if ($this->_tpl_vars['listDet']['pick_status'] == 'Cancelled'): ?><span style="color:#CC3300;">Cancelled</span><?php endif; ?><?php if ($this->_tpl_vars['listDet']['pick_status'] == 'Partially Completed'): ?><span style="color:#FF00FF;">Partially Completed</span><?php endif; ?>  </td>
<!--	<td class='hidden-480'>
    	
		<?php if ($this->_supers['session']['USER_GROUP'] == 'Super Admin'): ?>
		<a href="pickDetails.php?PickID=<?php echo $this->_tpl_vars['Lists']['Slno']; ?>
" class="btn" rel="tooltip" title="View">
			<i class="fa fa-search"></i>
		</a>
		<?php endif; ?>
		
	</td> -->
</tr>
<?php endforeach; else: ?>
	<tr>
	<td colspan="9" align="center"><img src="img/warning.gif" border="0">&nbsp;No Records Found</td>
	</tr> 
<?php endif; unset($_from); ?>
</tbody>
</table>
</div>
</div>
</div>
</div>
</div>
</div>
</div>
</div>