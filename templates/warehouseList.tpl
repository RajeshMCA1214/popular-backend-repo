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
		<h1>Warehouse List</h1>
	</div>
	<div class="pull-right">
		
		<ul class="stats">
			<li class='satgreen'>
				<i class="fa fa-home"></i>

				<div class="details">
					<span class="big">{$warehouseCount.0.WCNT} Nos</span>
					<span>Warehouse</span>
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
			<a href="tiles.php">Home</a>
			<i class="fa fa-angle-right"></i>
		</li>
		<!--<li>
			<a href="companyList.php">{$smarty.session.CompanyId}</a>
			<i class="fa fa-angle-right"></i>
		</li>-->
		<li>
			<a href="warehouseList.php">Warehouse List</a>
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
<div class="btn-group" >
		<a href="warehouseAddEdit.php" class="btn btn-green dropdown-toggle btn--icon">
		<i class="glyphicon-pen"></i> &nbsp;&nbsp;Create Warehouse</a>
</div>
</div>

<div class="row">
<div class="col-sm-12">
<div class="box box-color box-bordered">
<div class="box-title">
	<h3>
		<i class="glyphicon-list"></i>List of Warehouses
	</h3>
</div>
<div class="box-content nopadding">
<table class="table table-hover table-nomargin table-bordered dataTable dataTable-scroll-x "data-nosort="0" data-checkall="all">
<thead>
<tr>
	<th>#</th>
	<th>Company</th>
	<th>Warehouse Name</th>
	<th>Phone No</th>
	<th>E-Mail</th>
	<th>Area</th>
	<th>City</th>
	<th>IsActive</th>
	<th>Action</th>
</tr>
</thead>
<tbody>
{foreach from=$WarehouseList item=Lists}
<tr id="{$i++}">
	<td>{$i}</td>
	<td>{$Lists.company_code}</td>
	<td>{$Lists.warehouse_name}</td>
	<td>{$Lists.phone}</td>
	<td>{$Lists.mail_id}</td>
	<td>{$Lists.area}</td>
	<td>{$Lists.city}</td>
	<td >{if $Lists.isActive eq '1'} Active {else} InActive {/if}</td>
		<td >
    	<a href="warehouseView.php?warehouse_id={$Lists.warehouse_id}" class="btn" rel="tooltip" title="View">
			<i class="fa fa-search"></i>
		</a>
		<a href="warehouseAddEdit.php?warehouse_id={$Lists.warehouse_id}" class="btn" rel="tooltip" title="Edit">
			<i class="fa fa-edit"></i>
		</a>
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