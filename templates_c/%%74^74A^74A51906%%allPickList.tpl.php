<?php /* Smarty version 2.6.25, created on 2026-03-09 18:54:14
         compiled from allPickList.tpl */ ?>
<?php require_once(SMARTY_CORE_DIR . 'core.load_plugins.php');
smarty_core_load_plugins(array('plugins' => array(array('modifier', 'date_format', 'allPickList.tpl', 151, false),)), $this); ?>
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


$("#stock-sync").click(function(){
	//alert("hi");
	var pid ="sdfs";
	//alert(pid);
	$.ajax({
	type: "POST",
	url: "ajax_StockSync.php",
	data: {pick_id:pid},
	//dataType: "JSON",
	cache: false,
	success: function(json){
		alert(json);
		location.reload();
		  
	}
	
	});	
	});
//alert("ashokk");
$(\'#delete-record\').click(function() {
	var local = $(\'#delete_Enquiry\').val();
	alert(local);
	$.ajax({
		url: \'./ajaxlocalPickDelete.php\',
                type: \'POST\',
                data: {bid:local},
		//		dataType: "json",
                success: function(data){
						resjson = $.trim(data);
						var msg = resjson.replaceAll(\'"\', \'\');
						alert(msg);
						if(msg=="Deleted Successfully")
						{
						$(\'#deleteModal\').modal(\'hide\');
						const url = window.location.href;
								const urlObj = new URL(url);
								//alert(urlObj);
								urlObj.search = \'\';
								const result = urlObj.toString();
								//alert("Deleted Successfully");
								window.location = result+"?q_mode=delete&result=success&id="+local;
						}
						else
						{
							$(\'#deleteModal\').modal(\'hide\');
							const url = window.location.href;
							const urlObj = new URL(url);
								//alert(urlObj);
								urlObj.search = \'\';
								const result = urlObj.toString();
								alert("Failed");
								window.location = result+"?q_mode=delete&result=error";
								//window.location.href += "?msg="+msg;
						}
                }
				  });
            });
  });
   $(document).on("click", "#delete", function (e) {
 //alert("hi");
	  $(\'#deleteModal #delete_Enquiry\').attr("value", $(this).attr("data-eid"));
 });
 </script>
'; ?>

<div class="modal" role="dialog" id="deleteModal">
		<div class="modal-dialog">
			<div class="modal-content">
				<div class="modal-header">
					<button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
					<h3 class="modal-title" id="myModalLabel" align="center">Are you sure?</h3>
				  <form action="#" method="post" name="Delete" id="Delete">
                  <input type="hidden" name="delete_Enquiry" id="delete_Enquiry" value="" />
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
						<button class="btn btn-danger" rel="tooltip" id="delete-record">Yes ,Delete it!</button>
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
$this->_smarty_include(array('smarty_include_tpl_file' => 'picklistleft.tpl', 'smarty_include_vars' => array()));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?>
<div id="main">
<div class="container-fluid">
<div class="page-header">
	<div class="pull-left">
		<h1>All Pick List</h1>
	</div>
	<div class="pull-right">
		
		<ul class="stats">
			<!--<li class='satgreen'>
				<i class="fa fa-binoculars"></i>

				<div class="details">
					<span class="big"><?php echo $this->_tpl_vars['materialCount']['0']['MCNT']; ?>
</span>
					<span>Items</span>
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
			<a href="#">All Pick List</a>
		</li>
	</ul>
	<div class="close-bread">
		<a href="#">
			<i class="fa fa-times"></i>
		</a>
	</div>
</div>
<br />
<div class="btn-group" align="left" >
<button type="button" id="stock-sync" name="stock-sync" class='btn btn-green btn-refresh' value="stock-sync" >Stock-sync  &nbsp;&nbsp;	<i class="fa fa-refresh"></i></button>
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
<!--<div class="btn-group" >
		<a href="crateAddEdit.php" class="btn btn-green dropdown-toggle btn--icon">
		<i class="glyphicon-pen"></i> &nbsp;&nbsp;Create Pick</a>
</div>-->
<?php endif; ?>

</div>

<div class="row">
<div class="col-sm-12">
<div class="box box-color box-small box-bordered">
<div class="box-title">
	<h3>
		<i class="glyphicon-list"></i>List of All Pick
	</h3>
</div>
<div class="box-content nopadding">
<<table class="table table-hover table-nomargin table-bordered dataTable dataTable-scroll-x" data-nosort="0" data-checkall="all">
<thead>
<tr>
	<th>Sl. No.</th>
	<th>Pick ID</th>
	<th>Pick Category</th>
	<th>Company Code</th>
	<th>Bill Type</th>
	<th>Customer Code</th>
	<th>Customer Name</th>
	<th>Pick Status</th>
	<th>Picker Emp Code</th>
	<th>Pick Total Item</th>
	<th>Picked Item</th>
	<th>Priority</th>
	<th class='hidden-680' width="150px" align="center">Action</th>
</tr>
</thead>
<tbody>
<?php $_from = $this->_tpl_vars['AllPickList']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }if (count($_from)):
    foreach ($_from as $this->_tpl_vars['Lists']):
?>
<?php $this->assign('rowColor', ""); ?>

<?php if ($this->_tpl_vars['Lists']['ItemCnt'] != $this->_tpl_vars['Lists']['total_item_count']): ?>
    <?php $this->assign('rowColor', "#FF7171"); ?> <?php endif; ?>

<?php if ($this->_tpl_vars['Lists']['compulsory'] > 0): ?>
    <?php $this->assign('rowColor', "#FFFF99"); ?> <?php endif; ?>

<tr id="<?php echo $this->_tpl_vars['i']++; ?>
" <?php if ($this->_tpl_vars['rowColor'] != ""): ?>style="background-color:<?php echo $this->_tpl_vars['rowColor']; ?>
"<?php endif; ?>>
    <td><?php echo $this->_tpl_vars['i']; ?>
</td>
    <td><?php echo $this->_tpl_vars['Lists']['pick_id']; ?>
</td>
    <td><?php echo $this->_tpl_vars['Lists']['pick_category']; ?>
</td>
    <td><?php echo $this->_tpl_vars['Lists']['compcode']; ?>
</td>
    <td><?php echo $this->_tpl_vars['Lists']['billtype']; ?>
</td>
    <td><?php echo $this->_tpl_vars['Lists']['custcode']; ?>
</td>
    <td><?php echo $this->_tpl_vars['Lists']['custname']; ?>
</td>
    <td>
        <?php if ($this->_tpl_vars['Lists']['pick_status'] == 'Hold'): ?><span style="color:#009900">Hold</span><?php endif; ?>
        <?php if ($this->_tpl_vars['Lists']['pick_status'] == 'Active'): ?><span style="color:#009900">Active</span><?php endif; ?>
        <?php if ($this->_tpl_vars['Lists']['pick_status'] == 'Completed'): ?><span style="color:#0066FF;">Completed</span><?php endif; ?>
        <?php if ($this->_tpl_vars['Lists']['pick_status'] == 'Not Assigned'): ?><span style="color:#FF9900;">Not Assigned</span><?php endif; ?>
        <?php if ($this->_tpl_vars['Lists']['pick_status'] == 'Cancelled'): ?><span style="color:#CC3300;">Cancelled</span><?php endif; ?>
        <?php if ($this->_tpl_vars['Lists']['pick_status'] == 'Partially Completed'): ?><span style="color:#FF00FF;">Partially Completed</span><?php endif; ?>
    </td>
    <td><?php echo $this->_tpl_vars['Lists']['picker_emp_code']; ?>
</td>
    <td><?php echo $this->_tpl_vars['Lists']['total_item_count']; ?>
</td>
    <td><?php echo $this->_tpl_vars['Lists']['pickitem_completed_qty']; ?>
</td>
    <td><?php echo $this->_tpl_vars['Lists']['priority']; ?>
</td>
    <td class='hidden-480'>
        <a href="pickDetails.php?PickID=<?php echo $this->_tpl_vars['Lists']['pick_id']; ?>
&pickCat=<?php echo $this->_tpl_vars['Lists']['repcode']; ?>
" class="btn" rel="tooltip" title="View">
            <i class="fa fa-search"></i>
        </a>
        <a href="pickedDetails.php?PickID=<?php echo $this->_tpl_vars['Lists']['pick_id']; ?>
&pickCat=<?php echo $this->_tpl_vars['Lists']['repcode']; ?>
" class="btn" rel="tooltip" title="Picked">
            <i class="fa fa-shopping-cart"></i>
        </a>
        <?php if ($this->_supers['session']['USER_GROUP'] == 'Super Admin'): ?>
        <a href="#deleteModal" class="btn" data-eid='<?php echo $this->_tpl_vars['Lists']['pick_id']; ?>
' id="delete" data-toggle="modal">
            <i class="fa fa-trash"></i>
        </a>
        <?php endif; ?>
    </td>
</tr>
<?php endforeach; endif; unset($_from); ?>
</tbody>
<!--<tbody>
<?php $_from = $this->_tpl_vars['AllPickList']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }if (count($_from)):
    foreach ($_from as $this->_tpl_vars['Lists']):
?>
<?php if ($this->_tpl_vars['Lists']['ItemCnt'] == $this->_tpl_vars['Lists']['total_item_count']): ?>
<tr id="<?php echo $this->_tpl_vars['i']++; ?>
">
	<td><?php echo $this->_tpl_vars['i']; ?>
</td>
	<td><?php echo $this->_tpl_vars['Lists']['pick_id']; ?>
</td>
	<td><?php echo $this->_tpl_vars['Lists']['pick_category']; ?>
</td>
	<td><?php echo $this->_tpl_vars['Lists']['compcode']; ?>
</td>
	<td><?php echo $this->_tpl_vars['Lists']['billtype']; ?>
</td>
	<td><?php echo $this->_tpl_vars['Lists']['custcode']; ?>
</td>
	<td><?php echo $this->_tpl_vars['Lists']['custname']; ?>
</td>
	<td><?php if ($this->_tpl_vars['Lists']['pick_status'] == 'Hold'): ?><span style="color:#009900">Hold</span><?php endif; ?><?php if ($this->_tpl_vars['Lists']['pick_status'] == 'Active'): ?><span style="color:#009900">Active</span><?php endif; ?><?php if ($this->_tpl_vars['Lists']['pick_status'] == 'Completed'): ?><span style="color:#0066FF;">Completed</span><?php endif; ?> <?php if ($this->_tpl_vars['Lists']['pick_status'] == 'Not Assigned'): ?><span style="color:#FF9900;">Not Assigned</span><?php endif; ?><?php if ($this->_tpl_vars['Lists']['pick_status'] == 'Cancelled'): ?><span style="color:#CC3300;">Cancelled</span><?php endif; ?><?php if ($this->_tpl_vars['Lists']['pick_status'] == 'Partially Completed'): ?><span style="color:#FF00FF;">Partially Completed</span><?php endif; ?>  </td>
	<td><?php echo $this->_tpl_vars['Lists']['picker_emp_code']; ?>
</td>
	<td><?php echo $this->_tpl_vars['Lists']['total_item_count']; ?>
</td>
	<td><?php echo $this->_tpl_vars['Lists']['pickitem_completed_qty']; ?>
</td>
	<td><?php echo $this->_tpl_vars['Lists']['priority']; ?>
</td>
	<td class='hidden-480'>
		<a href="pickDetails.php?PickID=<?php echo $this->_tpl_vars['Lists']['pick_id']; ?>
&pickCat=<?php echo $this->_tpl_vars['Lists']['repcode']; ?>
" class="btn" rel="tooltip" title="View">
			<i class="fa fa-search"></i>
		</a>
				
		<a href="pickedDetails.php?PickID=<?php echo $this->_tpl_vars['Lists']['pick_id']; ?>
&pickCat=<?php echo $this->_tpl_vars['Lists']['repcode']; ?>
" class="btn" rel="tooltip" title="Picked">
			<i class="fa fa-shopping-cart"></i>
		</a>

		<?php if ($this->_supers['session']['USER_GROUP'] == 'Super Admin'): ?>
		<a href="#deleteModal" class="btn" data-eid='<?php echo $this->_tpl_vars['Lists']['pick_id']; ?>
' id="delete" data-toggle="modal">
		<i class="fa fa-trash"></i>
		</a>	
		<?php endif; ?>
		
	</td>
</tr>
<?php else: ?>
<tr id="<?php echo $this->_tpl_vars['i']++; ?>
" style="background-color:#FF7171">
	<td><?php echo $this->_tpl_vars['i']; ?>
</td>
	<td><?php echo $this->_tpl_vars['Lists']['pick_id']; ?>
</td>
	<td><?php echo $this->_tpl_vars['Lists']['pick_category']; ?>
</td>
	<td><?php echo $this->_tpl_vars['Lists']['compcode']; ?>
</td>
	<td><?php echo $this->_tpl_vars['Lists']['billtype']; ?>
</td>
	<td><?php echo $this->_tpl_vars['Lists']['custcode']; ?>
</td>
	<td><?php echo $this->_tpl_vars['Lists']['custname']; ?>
</td>
	<td><?php if ($this->_tpl_vars['Lists']['pick_status'] == 'Hold'): ?><span style="color:#009900">Hold</span><?php endif; ?> <?php if ($this->_tpl_vars['Lists']['pick_status'] == 'Active'): ?><span style="color:#009900">Active</span><?php endif; ?><?php if ($this->_tpl_vars['Lists']['pick_status'] == 'Completed'): ?><span style="color:#0066FF;">Completed</span><?php endif; ?> <?php if ($this->_tpl_vars['Lists']['pick_status'] == 'Not Assigned'): ?><span style="color:#FF9900;">Not Assigned</span><?php endif; ?><?php if ($this->_tpl_vars['Lists']['pick_status'] == 'Cancelled'): ?><span style="color:#CC3300;">Cancelled</span><?php endif; ?><?php if ($this->_tpl_vars['Lists']['pick_status'] == 'Partially Completed'): ?><span style="color:#FF00FF;">Partially Completed</span><?php endif; ?>  </td>
	<td><?php echo $this->_tpl_vars['Lists']['picker_emp_code']; ?>
</td>
	<td><?php echo $this->_tpl_vars['Lists']['total_item_count']; ?>
</td>
	<td><?php echo $this->_tpl_vars['Lists']['pickitem_completed_qty']; ?>
</td>
	<td><?php echo $this->_tpl_vars['Lists']['priority']; ?>
</td>
	<td class='hidden-480'>
    	
		
		<a href="pickDetails.php?PickID=<?php echo $this->_tpl_vars['Lists']['pick_id']; ?>
&pickCat=<?php echo $this->_tpl_vars['Lists']['repcode']; ?>
" class="btn" rel="tooltip" title="View">
			<i class="fa fa-search"></i>
		</a>
		
	
		<a href="pickedDetails.php?PickID=<?php echo $this->_tpl_vars['Lists']['pick_id']; ?>
&pickCat=<?php echo $this->_tpl_vars['Lists']['repcode']; ?>
" class="btn" rel="tooltip" title="Picked">
			<i class="fa fa-shopping-cart"></i>
		</a>
	
		<?php if ($this->_supers['session']['USER_GROUP'] == 'Super Admin'): ?>
		<a href="#deleteModal" class="btn" data-eid='<?php echo $this->_tpl_vars['Lists']['pick_id']; ?>
' id="delete" data-toggle="modal">
			<i class="fa fa-trash"></i>
		</a>	
		<?php endif; ?>	
</tr>
<?php endif; ?>


<?php endforeach; endif; unset($_from); ?>
</tbody>
</table>-->

</div>
</div>
</div>
</div>
</div>
</div>
</div><br />
<br />
<br />
<br />
<br />
<br />
<br />
<br />
<br />
<br />