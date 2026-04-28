<?php /* Smarty version 2.6.25, created on 2022-10-20 11:05:49
         compiled from lineList.tpl */ ?>
<?php require_once(SMARTY_CORE_DIR . 'core.load_plugins.php');
smarty_core_load_plugins(array('plugins' => array(array('modifier', 'date_format', 'lineList.tpl', 49, false),)), $this); ?>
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
$this->_smarty_include(array('smarty_include_tpl_file' => 'mastersleft.tpl', 'smarty_include_vars' => array()));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?>
<div id="main">
<div class="container-fluid">
<div class="page-header">
	<div class="pull-left">
		<h1>Line Master List</h1>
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
			<a href="lineList.php">Line Master List</a>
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
<div class="btn-group" >
		<a href="lineAddEdit.php" class="btn btn-green dropdown-toggle btn--icon">
		<i class="glyphicon-pen"></i> &nbsp;&nbsp;Create Line Master</a>
</div>
<?php endif; ?>
</div>

<div class="row">
<div class="col-sm-12">
<div class="box box-color box-bordered">
<div class="box-title">
	<h3>
		<i class="glyphicon-list"></i>List of Lines
	</h3>
</div>
<div class="box-content nopadding">
<table class="table table-hover table-nomargin table-bordered dataTable" data-nosort="0" data-checkall="all">
<thead>
<tr>
	<th>Sl. No.</th>
	<th>Line no</th>
	<th>Line Name</th>
	<th>Mac Id</th>
	<th>Ip Address</th>
	<th>Print Qr</th>
	<th>Scan Qr</th>
	<th>Scan Laser Qr</th>
	<th>remarks</th>
	<th>Status</th>

	<th class='hidden-680' width="150px" align="center">Action</th>
</tr>
</thead>
<tbody>
<?php $_from = $this->_tpl_vars['lineList']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }if (count($_from)):
    foreach ($_from as $this->_tpl_vars['Lists']):
?>
<tr id="<?php echo $this->_tpl_vars['i']++; ?>
">
	<td><?php echo $this->_tpl_vars['i']; ?>
</td>
	<td><?php echo $this->_tpl_vars['Lists']['line_no']; ?>
</td>
	<td><?php echo $this->_tpl_vars['Lists']['line_name']; ?>
</td>
	<td><?php echo $this->_tpl_vars['Lists']['mac_id']; ?>
</td>
	<td><?php echo $this->_tpl_vars['Lists']['ip_address']; ?>
</td>
	<td><?php echo $this->_tpl_vars['Lists']['print_qr']; ?>
</td>
	<td><?php echo $this->_tpl_vars['Lists']['scan_qr']; ?>
</td>
	<td><?php echo $this->_tpl_vars['Lists']['scan_laser_qr']; ?>
</td>
	<td><?php echo $this->_tpl_vars['Lists']['remarks']; ?>
</td>
	<td><?php if ($this->_tpl_vars['Lists']['record_status'] == '1'): ?><span style="color:#009900">Active</span><?php else: ?><span style="color:#FF0000;">InActive</span><?php endif; ?> </td>
	<td class='hidden-480'>
    
		<?php if ($this->_supers['session']['USER_GROUP'] == 'Super Admin'): ?>
		<a href="lineAddEdit.php?lineNo=<?php echo $this->_tpl_vars['Lists']['Slno']; ?>
" class="btn" rel="tooltip" title="Edit">
			<i class="fa fa-edit"></i>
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