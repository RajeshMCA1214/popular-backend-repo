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
{include file='mastersleft.tpl'}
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
					<span class="big">{$materialCount.0.MCNT}</span>
					<span>Items</span>
				</div>
			</li>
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

{if $smarty.session.USER_GROUP eq "Super Admin" || $smarty.session.USER_GROUP eq "Company Admin"}
<div class="btn-group" >
		<a href="lineAddEdit.php" class="btn btn-green dropdown-toggle btn--icon">
		<i class="glyphicon-pen"></i> &nbsp;&nbsp;Create Line Master</a>
</div>
{/if}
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
{foreach from=$lineList item=Lists}
<tr id="{$i++}">
	<td>{$i}</td>
	<td>{$Lists.line_no}</td>
	<td>{$Lists.line_name}</td>
	<td>{$Lists.mac_id}</td>
	<td>{$Lists.ip_address}</td>
	<td>{$Lists.print_qr}</td>
	<td>{$Lists.scan_qr}</td>
	<td>{$Lists.scan_laser_qr}</td>
	<td>{$Lists.remarks}</td>
	<td>{if $Lists.record_status eq '1'}<span style="color:#009900">Active</span>{else}<span style="color:#FF0000;">InActive</span>{/if} </td>
	<td class='hidden-480'>
    
		{if $smarty.session.USER_GROUP eq "Super Admin"}
		<a href="lineAddEdit.php?lineNo={$Lists.Slno}" class="btn" rel="tooltip" title="Edit">
			<i class="fa fa-edit"></i>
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
