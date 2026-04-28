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
{include file='userGroupleft.tpl'}
<div id="main">
<div class="container-fluid">
<div class="page-header">
	<div class="pull-left">
		<h1>User Group List</h1>
	</div>
	<div class="pull-right">
		
		<ul class="stats">
			
			<li class='lightred'>
				<i class="fa fa-calendar"></i>

				<div class="details">
					<span class="big">{$smarty.now|date_format:'%B %e, %Y'}</span>
					<span>{$smarty.now|date_format:'%H:%M'}</span>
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
			<a href="userGroupList.php">User Group List</a>
		</li>
	</ul>
	<div class="close-bread">
		<a href="#">
			<i class="fa fa-times"></i>
		</a>
	</div>
</div>
<br />
 			{if $SuccessMessage neq ""}
 
 										<div class="alert alert-success alert-dismissable">
											<button type="button" class="close" data-dismiss="alert">&times;</button>
											<strong>Success !&nbsp; &nbsp;&nbsp;</strong>{$SuccessMessage}
										</div>
            {/if}
            {if $ErrorMessage neq ""}
										<div class="alert alert-danger alert-dismissable">
											<button type="button" class="close" data-dismiss="alert">&times;</button>
											<strong>Error !&nbsp; &nbsp;&nbsp;</strong>{$ErrorMessage}
										</div>
            {/if}
<div class="pull-right">
{if $smarty.session.USER_GROUP eq "Super Admin" || $smarty.session.USER_GROUP eq 'Manager'}
<div class="btn-group" >
		<a href="userGroupAddEdit.php" class="btn btn-green dropdown-toggle btn--icon">
		<i class="glyphicon-pen"></i> &nbsp;&nbsp;Create User Group</a>
</div>
{/if}
</div>

<div class="row">
<div class="col-sm-12">
<div class="box box-color box-small box-bordered">
<div class="box-title">
	<h3>
		<i class="glyphicon-list"></i>List of User Groups
	</h3>
</div>
<div class="box-content nopadding"  style="overflow: scroll;">
<table class="table table-hover table-nomargin table-bordered dataTable"   data-nosort="0" data-checkall="all">
<thead>
<tr>
	<th>#</th>
	<th>Group Name</th>
	<th>Status</th>
	<th class='hidden-480'>Action</th>
</tr>
</thead>
<tbody>
{foreach from=$GroupList item=lists}
<tr id="{$i++}">
	<td>{$i}</td>
	<td>{$lists.group_name}</td>
	<td>{if $lists.record_status eq '1'}<span style="color:#009900">Active</span>{else}<span style="color:#FF0000;">InActive</span>{/if} </td>
	<td class='hidden-480' >
      {if $smarty.session.USER_GROUP eq "Super Admin" || "Manager"}
		<a href="./userGroupAddEdit.php?groupId={$lists.group_id}" class="btn" rel="tooltip" title="Edit">
			<i class="fa fa-edit"></i>
		</a>
		<a href="userGroupList.php?groupId={$lists.group_id}&q_mode=delete" class="btn" rel="tooltip" title="Delete">
			<i class="fa fa-trash"></i>
		</a>
			{/if} 
	</td>
</tr>
{foreachelse}
<tr>
	<td colspan="9" align="center"><img src="img/warning.gif" border="0">&nbsp;No Records Found</td>
	</tr> 
{/foreach}
</tbody>
</table>
</div>
</div>
</div>
</div>
</div>