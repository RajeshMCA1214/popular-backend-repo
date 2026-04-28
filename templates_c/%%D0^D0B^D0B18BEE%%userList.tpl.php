<?php /* Smarty version 2.6.25, created on 2023-07-13 18:26:59
         compiled from userList.tpl */ ?>
<?php require_once(SMARTY_CORE_DIR . 'core.load_plugins.php');
smarty_core_load_plugins(array('plugins' => array(array('modifier', 'date_format', 'userList.tpl', 122, false),)), $this); ?>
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
	<!------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------->	
<?php echo '
<script>
$(document).ready(function(){
//alert("ashokk");
$(\'#delete-refresh\').click(function() {
	var empcode = $(\'#employee_code\').val();
//	alert(local);
	$.ajax({
		url: \'./ajaxinactive.php\',
                type: \'POST\',
                data: {employee_code:empcode},
				dataType: "json",
                success: function(data){
						resjson = $.trim(data);
						var msg = resjson.replaceAll(\'"\', \'\');
						alert(msg);
						if(msg=="Reset Success")
						{
						$(\'#deleteModal\').modal(\'hide\');
						const url = window.location.href;
								const urlObj = new URL(url);
								//alert(urlObj);
								urlObj.search = \'\';
								const result = urlObj.toString();
								window.location = result+"?q_mode=update&result=success";
						}
						else
						{
						
							$(\'#deleteModal\').modal(\'hide\');
							const url = window.location.href;
							const urlObj = new URL(url);
								//alert(urlObj);
								urlObj.search = \'\';
								const result = urlObj.toString();
							//	alert("Failed");
								window.location = result+"?q_mode=update&result=error";
								//window.location.href += "?msg="+msg;
						}
                }
				  });
            });
  });
   $(document).on("click", "#loginReset", function (e) {
 
	  $(\'#deleteModal #employee_code\').attr("value", $(this).attr("data-eid"));
 });
 </script>
'; ?>

<div class="modal" role="dialog" id="deleteModal">
		<div class="modal-dialog">
			<div class="modal-content">
				<div class="modal-header">
					<button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
					<h3 class="modal-title" id="myModalLabel" align="center">Are you sure?</h3>
				  <form action="#" method="post" name="inactive" id="inactive">
                  <input type="hidden" name="employee_code" id="employee_code" value="" />
				  </form>
				</div>
				<!-- /.modal-header -->
				<div class="modal-body">
					<h4 align="center">
						You won't be able to revert this!
					</h4>
				</div>
				<!-- /.modal-body -->
				<div class="modal-footer">
					<button type="button" class="btn btn-blue" data-dismiss="modal">Close</button>
						<button class="btn btn-danger" rel="tooltip" id="delete-refresh">Yes ,Reset it!</button>
					<!--<a href="userList.php?userId=<?php echo $this->_tpl_vars['Ulist']['user_id']; ?>
" class="btn  btn-danger" rel="tooltip" title="Delete" id="delete-record">
			Yes ,Delete it!
		</a>-->
				</div>
				<!-- /.modal-footer -->
			</div>
			<!-- /.modal-content -->
		</div>
		<!-- /.modal-dialog -->
	</div>
<!------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------->	
<?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => 'userleft.tpl', 'smarty_include_vars' => array()));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?>
<div id="main">
<div class="container-fluid">
<div class="page-header">
	<div class="pull-left">
		<h1>User List</h1>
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
			<a href="userList.php">User List</a>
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
<div class="btn-group" >
		<?php if ($this->_supers['session']['USER_GROUP'] == 'Super Admin' || $this->_supers['session']['USER_GROUP'] == 'Manager'): ?>
		<a href="userAddEdit.php" class="btn btn-green dropdown-toggle btn--icon">
		<i class="glyphicon-pen"></i> &nbsp;&nbsp;Create User</a><?php endif; ?>

</div>
</div>

<div class="row">
<div class="col-sm-12">
<div class="box box-color box-small box-bordered">
<div class="box-title">
	<h3>
		<i class="glyphicon-list"></i>List of Users
	</h3>
</div>
<div class="box-content nopadding"  style="overflow: scroll;">
<table class="table table-hover table-nomargin table-bordered dataTable " data-nosort="0" data-checkall="all">
<thead>
<tr>
	<th>#</th>
	<th>User Code</th>
	<th>User Name</th>
	<th>User Group</th>
	<th>Mobile</th>
	<th>Email</th>
	<th class='hidden-480'>Login Status</th>
	<th class='hidden-480'>Action</th>
	
</tr>
</thead>
<tbody>
<?php $_from = $this->_tpl_vars['UserList']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }if (count($_from)):
    foreach ($_from as $this->_tpl_vars['Ulist']):
?>
<tr id="<?php echo $this->_tpl_vars['i']++; ?>
">
	<td><?php echo $this->_tpl_vars['i']; ?>
</td>
	<td><?php echo $this->_tpl_vars['Ulist']['employee_code']; ?>
</td>
	<td><?php echo $this->_tpl_vars['Ulist']['username']; ?>
</td>
	<td><?php echo $this->_tpl_vars['Ulist']['user_group']; ?>
</td>
	<td><?php echo $this->_tpl_vars['Ulist']['mobile_no']; ?>
</td>
	<td><?php echo $this->_tpl_vars['Ulist']['email_id']; ?>
</td>
	<td><?php echo $this->_tpl_vars['Ulist']['login_status']; ?>
</td>
	<!--<td><?php if ($this->_tpl_vars['Ulist']['record_status'] == '1'): ?><span style="color:#009900">Active</span><?php else: ?><span style="color:#FF0000;">InActive</span><?php endif; ?> </td>-->
	<td class='hidden-480' align="center">
		<a href="#deleteModal" class="btn" data-eid='<?php echo $this->_tpl_vars['Ulist']['employee_code']; ?>
' id="loginReset" rel="tooltip" title="Reset Login" data-toggle="modal">
			<i class="fa fa-refresh"></i>
		</a>	
		<a href="userAddEdit.php?userId=<?php echo $this->_tpl_vars['Ulist']['user_id']; ?>
" class="btn" rel="tooltip" title="Edit">
			<i class="fa fa-edit"></i>
		</a>
		<a href="userList.php?userId=<?php echo $this->_tpl_vars['Ulist']['user_id']; ?>
" class="btn" rel="tooltip" title="Delete">
			<i class="fa fa-trash"></i>
		</a>
	</td>
</tr>

<?php endforeach; endif; unset($_from); ?>

</tbody>
</table>
</div>
</div></div></div></div>