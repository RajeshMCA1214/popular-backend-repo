<?php /* Smarty version 2.6.25, created on 2022-10-28 11:22:07
         compiled from batchSelection.tpl */ ?>
<?php require_once(SMARTY_CORE_DIR . 'core.load_plugins.php');
smarty_core_load_plugins(array('plugins' => array(array('modifier', 'date_format', 'batchSelection.tpl', 101, false),)), $this); ?>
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
<?php echo '	
<script type="text/javascript">
 function getCrate(value)
{
//alert(value);
$(\'#crate_name\').find(\'option:not(:first)\').remove();
$(\'#crate_name\').trigger("chosen:updated");
$.ajax({
type: "POST",
url: "ajax_getcrates.php",
data: "part_code="+value,
dataType: "JSON",
cache: false,
success: function(json){
	//alert(json);
		var option = json.toString()

		$(\'#crate_name\').append(option);
		$(\'#crate_name\').trigger("chosen:updated");
      
}


});
}
function getPendingAssembly(value)
{
var partcode = document.getElementById("part_code").value;
$.ajax({
type: "POST",
url: "ajax_getPendingAssembly.php",
data: {"crate_name": value, 
            "part_code":partcode
		},
dataType: "JSON",
cache: false,
success: function(json){
		//var option = json.toString()
		//alert(JSON.stringify(json));
		var trHTML = \'\';
        $.each(json, function (i, item) {
            trHTML += \'<tr><td>\' + item.part_code + \'</td><td>\' + item.crate_name + \'</td><td>\' + item.crate_serial_no + \'</td><td>\' + item.shift_no + \'</td><td>\' + item.operator + \'</td><td>\' + item.pending_qty + \'</td><td>\' + item.completed_qty + \'</td><td>\' + item.total_qty + \'</td><td><a href="ScanQR.php?slno=\'+ item.slno+\'" class="btn btn-success" value="Continue">Continue</a></td></tr>\';
        });
        $(\'#pendingAssembly\').append(trHTML);
      	$("#pending").css("display", "block");
}


});
}
</script>
'; ?>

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
		<h1>Batch Selection</h1>
	</div>
	<div class="pull-right">
		
		<ul class="stats">
			<li class='satgreen'>
				<i class="fa fa-binoculars"></i>

				<div class="details">
					<span class="big"><?php echo $this->_tpl_vars['materialCount']['0']['MCNT']; ?>
</span>
					<span>Items</span>
				</div>
			</li>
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
			<a href="scanQR.php">Batch Selection</a>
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
<div class="col-sm-12">
<div class="box box-color box-bordered">
<div class="box-title" >
	<h3>
		Batch Selection
	</h3>
	
</div>


<div class="col-sm-12">
</br>
													<div class="row">
								<div class="col-sm-6">
												<div class="form-group">
												<label for="textfield" class="control-label">Part Code:</label>
												<select name="part_code" id="part_code" class="chosen-select form-control " onchange="getCrate(this.value);" >
												<option value="#" selected="selected">---- Part Code----</option>
												<?php $_from = $this->_tpl_vars['PartLists']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }if (count($_from)):
    foreach ($_from as $this->_tpl_vars['PList']):
?> 
												<option value="<?php echo $this->_tpl_vars['PList']['part_code']; ?>
"><?php echo $this->_tpl_vars['PList']['part_code']; ?>
</option>
												<?php endforeach; endif; unset($_from); ?> 
												
											</select>
											</div>
											</div>
											<div class="col-sm-6">
												<div class="form-group">
												<label for="textfield" class="control-label">Crate Select:</label>
												<select name="crate_name" id="crate_name" class="chosen-select form-control " onchange="getPendingAssembly(this.value);">
												<option value="0" selected="selected">---- Crate Select----</option>
											</select>
											</div>
											</div>
											

													</div>
													<div id="pending" style="display:none">
<table class="table table-hover table-nomargin" id="pendingAssembly">
<thead>
<tr>

	<th>Part Code</th>
	<th>Crate Name</th>
	<th>Crate Sl No</th>
	<th>Shift</th>
	<th>Operator</th>
	<th>Pending Qty</th>
	<th>Completed Qty</th>
	<th>Total Qty</th>
	<th class='hidden-480'>Action</th>
</tr>
</thead>
</table>
</div>
													<div class="form-actions" align="right" id="continue" style="display:none;">
														<input type="button" id="wuseradd" class='btn btn-success' value="Continue">
													</div><br /><br />
										</div>
<div class="box-content nopadding">



</div>
</div>
</div>
</div>
</div>