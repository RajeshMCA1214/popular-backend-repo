<?php /* Smarty version 2.6.25, created on 2026-01-28 16:10:34
         compiled from rackList.tpl */ ?>
<?php require_once(SMARTY_CORE_DIR . 'core.load_plugins.php');
smarty_core_load_plugins(array('plugins' => array(array('modifier', 'date_format', 'rackList.tpl', 59, false),)), $this); ?>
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

	<?php echo '
	<script type="text/javascript">
	
function PrintQR(data1){
//alert(data1);
	var bin =  document.getElementById("bin_id").value; //alert(inid);
	
	var binName =  document.getElementById("bin_name"+"["+data1+"]").value;
	//var tot = parseInt(rcvd_qty)/parseInt(qty);
	//alert(stickerqty);
	var binName =Math.ceil(binName);
   window.open("binQRPrint.php?binNo="+data1+"&bin_name="+binName,\'_blank\');

}
</script>
'; ?>

	<!-- Chosen -->
	<script src="js/plugins/chosen/chosen.jquery.min.js"></script>
<!-- dataTables -->
	<link rel="stylesheet" href="css/plugins/datatable/TableTools.css">
	<!-- chosen -->
	<link rel="stylesheet" href="css/plugins/chosen/chosen.css">
	
<div class="container-fluid" id="content">	
<?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => 'mastersleft.tpl', 'smarty_include_vars' => array()));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?>
<div id="main">
<div class="container-fluid">
<div class="page-header">
	<div class="pull-left">
		<h1>Rack List</h1>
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
			<a href="binList.php">Rack List</a>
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
			<div class="alert alert-success alert-dismissible">
			<i class="icon fa fa-check"></i>
			<?php echo $this->_tpl_vars['SuccessMessage']; ?>

			</div>
		 <?php endif; ?>
		  <?php if ($this->_tpl_vars['ErrorMessage'] != ""): ?>
			<div class="isa_error">
			<i class="fa fa-check"></i>
			<?php echo $this->_tpl_vars['ErrorMessage']; ?>
		 
			</div>
		 <?php endif; ?>
<div class="pull-right">

</div>
<div class="row">
<div class="col-sm-12">
<div class="box box-color box-small box-bordered">
<div class="box-title">
	<h3>
		<i class="glyphicon-list"></i>List of Rack
	</h3>
</div>
<div class="box-content nopadding">
<table class="table table-hover table-nomargin table-bordered dataTable" data-nosort="0" data-checkall="all" id="materials">
<thead>
<tr>

	<th>Rack ID</th>
	<th>Rack Location</th>
	<th>Status</th>
	<th class="hidden-480">&nbsp;&nbsp;&nbsp;Action&nbsp;&nbsp; </th>
</tr>
</thead>
<tbody>
<?php $_from = $this->_tpl_vars['RackList']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }if (count($_from)):
    foreach ($_from as $this->_tpl_vars['Lists']):
?>
<tr>
	
	<td><?php echo $this->_tpl_vars['Lists']['rack_id']; ?>
</td>
	<td><?php echo $this->_tpl_vars['Lists']['rack_location']; ?>
</td>
<td>
    <?php if ($this->_tpl_vars['Lists']['status'] == 1): ?>
        Floor
    <?php elseif ($this->_tpl_vars['Lists']['status'] == 2): ?>
        Mechilen Floor
    <?php endif; ?>
</td>
	<td class='hidden-480'>
	   <a href="createAfterRack.php?rack_id=<?php echo $this->_tpl_vars['Lists']['rack_id']; ?>
"
   class="btn btn-warning"
   rel="tooltip"
   title="Create After Rack">
    Create After Rack
</a>
	</td>
</tr>
<?php endforeach; else: ?>
	<tr>
	<td colspan="5" align="center"><img src="img/warning.gif" border="0">&nbsp;No Records Found</td>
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