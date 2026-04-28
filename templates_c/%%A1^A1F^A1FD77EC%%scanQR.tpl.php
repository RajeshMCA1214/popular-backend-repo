<?php /* Smarty version 2.6.25, created on 2022-10-13 23:59:30
         compiled from scanQR.tpl */ ?>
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
<?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => 'batchleft.tpl', 'smarty_include_vars' => array()));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?>
<div id="main">
<div class="container-fluid">
<div class="page-header">
	<div class="pull-left">
		<h1>QR Print And Scan</h1>
	</div>
	<div class="pull-right">
		
		<ul class="stats">
			<li class='satgreen'>
				<i class="fa fa-binoculars"></i>

				<div class="details">
					<span class="big" style="font-size:36px;"><?php echo $this->_tpl_vars['AssemblyLists']['0']['completed_qty']; ?>
</span>
					<span style="font-size:24px;">Completed</span>
				</div>
			</li>
			<li class='lightred'>
			<i class="fa fa-binoculars"></i>
				<div class="details">
					<span class="big" style="font-size:36px;"><?php echo $this->_tpl_vars['AssemblyLists']['0']['pending_qty']; ?>
</span>
					<span style="font-size:24px;">Pending &nbsp;&nbsp;&nbsp;&nbsp;</span>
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
			<a href="scanQR.php">QR Print And Scan</a>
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

<?php if ($this->_supers['session']['USER_GROUP'] == 'Super Admin' || $this->_supers['session']['USER_GROUP'] == 'Company Admin'): ?>

<?php endif; ?>
</div>
<div class="row">
<div class="col-sm-6">
<div class="pull-left">
		<h3>Crate Serial No&nbsp;&nbsp;: <span style="background-color:#FFCCCC"><?php echo $this->_tpl_vars['AssemblyLists']['0']['crate_serial_no']; ?>
</span> </h3>
	</div>
</div>
<div class="col-sm-6">
<div class="pull-left">
		<h3>Crate Name&nbsp;&nbsp;: <span style="background-color:#FFCCCC"><?php echo $this->_tpl_vars['AssemblyLists']['0']['crate_name']; ?>
</span></h3>
	</div>
</div>
</div>
<div class="row">
<div class="col-sm-6">
<div class="pull-left">
		<h3>Part Name&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;:  <span style="background-color:#FFCCCC"><?php echo $this->_tpl_vars['AssemblyLists']['0']['part_code']; ?>
</span></h3>
	</div>
</div>
<div class="col-sm-6">
<div class="pull-left">
		<h3>Part Code&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;: <span style="background-color:#FFCCCC"><?php echo $this->_tpl_vars['AssemblyLists']['0']['part_code']; ?>
</span></h3>
	</div>
</div>
</div>

<div class="row">
<div class="col-sm-12">
<div class="box box-color box-bordered">
<div class="box-title" >
	<h3 ><div align="left	">
		QR Print And Scan
		</div>
	</h3>
	
</div>


<div class="col-sm-12">
</br>
													<div class="row">
										<div class="col-sm-4">
												<div class="form-actions" align="left" id="continue"  >
														<input type="button" id="wuseradd" class='btn btn-success' value="Start QR Print" style="width:320px; height:100px; font-size:36px;">
													</div>
													
											</div>
											<div class="col-sm-8">
												<div class="form-group">
														<label for="name" class="control-label">Scan QR Code:</label>
														&nbsp;<font class="error" color="#f56954"><b>*</b>&nbsp;</font>
															<input type="text" name="scan_qr_code" id="scan_qr_code" class='form-control' value="<?php if ($this->_tpl_vars['PageList2']['0']['scan_qr_code'] != ''): ?><?php echo $this->_tpl_vars['PageList2']['0']['scan_qr_code']; ?>
<?php endif; ?>"  style="height:100px; font-size:56px;">
													</div>
											</div>
											

													</div>
													
													
										</div>
<div class="box-content nopadding">



</div>
</div>
</div>
</div>
</div>