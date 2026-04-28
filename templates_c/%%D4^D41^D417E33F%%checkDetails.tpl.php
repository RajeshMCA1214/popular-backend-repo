<?php /* Smarty version 2.6.25, created on 2022-10-31 18:07:08
         compiled from checkDetails.tpl */ ?>
<?php require_once(SMARTY_CORE_DIR . 'core.load_plugins.php');
smarty_core_load_plugins(array('plugins' => array(array('modifier', 'date_format', 'checkDetails.tpl', 67, false),)), $this); ?>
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

	var vehicle_type=	document.getElementById(\'vehicle_type\').value;
	//alert(vehicle_type);
		if(vehicle_type=="Own Vehicle")
		{
			$(\'#vehicleCombo\').show();
		$(\'#vehicleText\').hide();
			$("#vehicle_num").prop(\'readonly\',true);
	
		}
		else
		{
			$(\'#vehicleCombo\').hide();
		$(\'#vehicleText\').show();
		}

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
		<h2>Check List Details <?php echo $this->_supers['get']['GRN']; ?>
 </h2>
		&nbsp;&nbsp;<span><?php echo ((is_array($_tmp=$this->_tpl_vars['PageList2']['0']['gate_entry_datetime'])) ? $this->_run_mod_handler('date_format', true, $_tmp, ' %e %B %Y %H:%M:%S') : smarty_modifier_date_format($_tmp, ' %e %B %Y %H:%M:%S')); ?>
</span>
	</div>
	<div class="pull-right">
		
		<ul class="stats">
			<!--li class='satgreen'>
				<i class="fa fa-reply"></i>

				<div class="details">
					<span class="big"><?php echo $this->_tpl_vars['grnCount']['0']['GRN_CNT']; ?>
 Nos</span>
					<span>GRN</span>
				</div>
			</li-->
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
			<a href="#">Check List Details</a>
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
<div class="pull-right">

<div class="btn-group" >
		<a href="checkList.php" class="btn btn-success dropdown-toggle btn--icon">
		<i class="glyphicon-list"></i> &nbsp;&nbsp;List Check</a>
</div>
<!--<div class="btn-group" >
		<a href="gateEntryList.php" class="btn btn-lightgrey dropdown-toggle btn--icon">
		<i class="glyphicon-list"></i> &nbsp;&nbsp;List Gate Entry</a>
</div>-->

</div>

         <div class="row">
					<div class="col-sm-12">
						<div class="box box-color box-bordered">
							<div class="box-title">
								<h3>
									<i class="glyphicon-pen"></i>Check List Details<?php if ($this->_supers['session']['USER_GROUP'] == 'Warehouse Admin'): ?>&nbsp;-&nbsp;<?php echo $this->_supers['session']['WarehouseName']; ?>
 <?php elseif ($this->_supers['session']['USER_GROUP'] == 'Company Admin'): ?>&nbsp;-&nbsp;<?php echo $this->_supers['session']['CompanyCode']; ?>
<?php elseif ($this->_supers['session']['USER_GROUP'] == 'Company User'): ?>&nbsp;-&nbsp;<?php echo $this->_supers['session']['CompanyCode']; ?>
	<?php endif; ?></h3>
							</div>
							<div class="box-content"> 
								<form action="#" method="POST" class='form-vertical' name="gateEntry" id="gateEntry">
								<input type="hidden" name="hdAction" id="hdAction" placeholder="" class="form-control">
								<input type="hidden" name="hdn_add_dtls" id="hdn_add_dtls" placeholder="" class="form-control">
								<input type="hidden" name="checkVal" id="checkVal" placeholder="" class="form-control">
								<input type="hidden" name="grn_no" id="grn_no" value="<?php echo $this->_supers['get']['GRN']; ?>
" class="form-control">
								
								<input type="hidden" name="grn_datetime" id="grn_datetime" value="<?php echo ((is_array($_tmp=time())) ? $this->_run_mod_handler('date_format', true, $_tmp, '%Y-%m-%e %H:%M:%S') : smarty_modifier_date_format($_tmp, '%Y-%m-%e %H:%M:%S')); ?>
" class="form-control">
								<input type="hidden" name="warehouseId" id="warehouseId" value="<?php echo $this->_supers['session']['WarehouseId']; ?>
" class="form-control">
								<input type="hidden" name="companyId" id="companyId" value="<?php echo $this->_supers['session']['CompanyId']; ?>
" class="form-control">
								
								
								<div class="row">

								<?php if ($this->_tpl_vars['PageList2']['0']['isTransferIn'] != '0'): ?>
									<div class="col-sm-3">
									<div class="form-group"  >
											<label for="transferFor_company_name" class="control-label">Company Code:</label>
											<input type="text" name="compcode" id="compcode" value="<?php if ($this->_tpl_vars['PickListdetails']['0']['compcode'] != ''): ?><?php echo $this->_tpl_vars['PickListdetails']['0']['compcode']; ?>
<?php endif; ?>" placeholder="Company Code" class="form-control" readonly="">
										</div>
									</div>
									<div class="col-sm-3">
									<div class="form-group " >
											<label for="transferFor_warehouse_id" class="control-label">Bill Type:</label>
											<input type="text" name="billtype" id="billtype" value="<?php if ($this->_tpl_vars['PickListdetails']['0']['billtype'] != ''): ?><?php echo $this->_tpl_vars['PickListdetails']['0']['billtype']; ?>
<?php endif; ?>" placeholder="Bill Type" class="form-control" readonly="">
											</div>
									</div>
									<div class="col-sm-3">
											<div class="form-group">
												<label for="supplier_name" class="control-label">Bill No:</label>
												<input type="text" name="billno" id="billno" value="<?php if ($this->_tpl_vars['PickListdetails']['0']['billno'] != ''): ?><?php echo $this->_tpl_vars['PickListdetails']['0']['billno']; ?>
<?php endif; ?>" placeholder="Bill No" class="form-control" readonly="">
											</div>
											</div>
									<div class="col-sm-3">
											<div class="form-group">
												<label for="transferInStatus" class="control-label">Bill Date:</label>
												<input type="text" name="billdate" id="billdate"  value="<?php if ($this->_tpl_vars['PickListdetails']['0']['billdate'] != ''): ?><?php echo $this->_tpl_vars['PickListdetails']['0']['billdate']; ?>
<?php endif; ?>" placeholder="Bill Date" class="form-control" readonly="">
											</div>
										</div>
										
									<?php endif; ?>

								</div>
								
								<div class="row">
					                      <div class="col-sm-3">
											<div class="form-group">
												<label for="transferInStatus" class="control-label"> Customer Code:</label>
												<input type="text" name="custcode" id="custcode" value="<?php if ($this->_tpl_vars['PickListdetails']['0']['custcode'] != ''): ?><?php echo $this->_tpl_vars['PickListdetails']['0']['custcode']; ?>
<?php endif; ?>" placeholder="Customer Code" class="form-control" readonly="">
											</div>
										</div>
										<div class="col-sm-3">
											<div class="form-group">
												<label for="supplier_name" class="control-label">Customer Name:</label>
												<input type="text" name="custname" id="custname" value="<?php if ($this->_tpl_vars['PickListdetails']['0']['custname'] != ''): ?><?php echo $this->_tpl_vars['PickListdetails']['0']['custname']; ?>
<?php endif; ?>" placeholder="Customer Name" class="form-control" readonly="">
											</div>
											</div>
										<div class="col-sm-3">
											<div class="form-group">
												<label for="purchase_order_no" class="control-label">Priority:</label>
												<input type="text" name="priority" id="priority" value="<?php if ($this->_tpl_vars['PickListdetails']['0']['priority'] != ''): ?><?php echo $this->_tpl_vars['PickListdetails']['0']['priority']; ?>
<?php endif; ?>" placeholder="Priority" class="form-control" readonly="">
											</div>
										</div>
										
										<div class="col-sm-3">
											<div class="form-group">
												<label for="purchase_order_no" class="control-label">Telecaller:</label>
												<input type="text" name="telecaller" id="telecaller" value="<?php if ($this->_tpl_vars['PickListdetails']['0']['telecaller'] != ''): ?><?php echo $this->_tpl_vars['PickListdetails']['0']['telecaller']; ?>
<?php endif; ?>" placeholder="Telecaller" class="form-control" readonly="">
											</div>
										</div>
										
										
									</div>
									
									<div class="row">
									<div class="col-sm-3">
											<div class="form-group">
												<label for="invoice_date" class="control-label">Pick Status:</label>
												<input type="text" name="pick_status" id="pick_status" placeholder="Pick Status" value="<?php if ($this->_tpl_vars['PickListdetails']['0']['pick_status'] != ''): ?><?php echo $this->_tpl_vars['PickListdetails']['0']['pick_status']; ?>
<?php endif; ?>" class="form-control datepick" readonly="">
											</div>
										</div>
									<div class="col-sm-3">
											<div class="form-group">
												<label for="vehicle_type" class="control-label">R timestamp:</label>
												<input type="text" name="r_timestamp" id="r_timestamp" value="<?php if ($this->_tpl_vars['PickListdetails']['0']['r_timestamp'] != ''): ?><?php echo $this->_tpl_vars['PickListdetails']['0']['r_timestamp']; ?>
<?php endif; ?>" placeholder="R timestamp" class="form-control" readonly="">
											</div>
										</div>
											<div class="col-sm-4">
											<div class="form-group">
												<label for="remarks" class="control-label">Remarks:</label>
												<textarea type="text" name="remarks" id="remarks" placeholder="Remarks" rows="1" class="form-control" readonly="true"><?php if ($this->_tpl_vars['PickListdetails']['0']['remarks'] != ''): ?><?php echo $this->_tpl_vars['PickListdetails']['0']['remarks']; ?>
<?php endif; ?></textarea>
											</div>
										</div>
												
									
											<div class="col-sm-2">
											<div class="form-group">
												<label for="textfield" class="control-label">Record Status:</label>
												<input type="text" name="record_status" id="record_status" value="<?php if ($this->_tpl_vars['PickListdetails']['0']['record_status'] != ''): ?><?php echo $this->_tpl_vars['PickListdetails']['0']['record_status']; ?>
<?php endif; ?>" placeholder="Record Status" class="form-control" readonly="">
											</div>
										</div>

									</div>
	
								
									
																		<br/>
									<div id="addmaterial">	
										<!--<div class="row">
										<table class="table  table-bordered ">
										<thead>
										<tr>
											<th><p align="center"><h5 align="center"><b>Material Details</b></h5></p></th>
										</tr>
										</thead>
										</table>
										</div>
									<div class="row"><br /></div>-->
							
									<div class="row">

<table class="table table-hover table-nomargin table-bordered dataTable dataTable-scroll-x" data-nosort="0" data-checkall="all">
<thead>
<tr>
	<th>#</th>
	<th>Part No</th>
	<th>Part Name</th>
	<th>Quantity </th>
	<th>Rate</th>
	<th>Stock Qty</th>
	<th>Rack No</th>
	<th>Pick List Time</th>
	<th>Picker Emp Code</th>
	<th>Pick Date</th>
	<th>Pick Time</th>
	<th>Status</th>
	<th class='hidden-680' width="150px" align="center">Action</th>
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
	<td><?php echo $this->_tpl_vars['listDet']['rackno']; ?>
</td>
	<td><?php echo $this->_tpl_vars['listDet']['picklisttime']; ?>
</td>
	<td><?php echo $this->_tpl_vars['listDet']['picker_emp_code']; ?>
</td>
	<td><?php echo $this->_tpl_vars['listDet']['pick_date']; ?>
</td>
	<td><?php echo $this->_tpl_vars['listDet']['pick_time']; ?>
</td>
	<td><?php if ($this->_tpl_vars['Lists']['record_status'] == '1'): ?><span style="color:#009900">Active</span><?php else: ?><span style="color:#FF0000;">InActive</span><?php endif; ?> </td>
	<td class='hidden-480'>
    	
		<?php if ($this->_supers['session']['USER_GROUP'] == 'Super Admin'): ?>
		<a href="pickDetails.php?PickID=<?php echo $this->_tpl_vars['Lists']['Slno']; ?>
" class="btn" rel="tooltip" title="Search">
			<i class="fa fa-search"></i>
		</a>
		<?php endif; ?>
		
	</td>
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