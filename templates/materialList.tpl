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
{literal}	
	<script type="text/javascript">
    $(document).ready(function(){
        $("#partmaster").click(function(){
			 $("#partmaster").attr("disabled", true);
            $.ajax({
                type: 'POST',
                url: './sap-api/put_details_api.php',
				data: {company_id:'1', warehouse_id: '1' },
                success: function(data) {
                    alert(data);
                    $("p").text(data);
					//	 $("#main").delay(1000).fadeOut(800);

           			 $("#partmaster").attr("disabled", false);
                }
            });
   });
});
</script>
{/literal}
<!-- dataTables -->
	<link rel="stylesheet" href="css/plugins/datatable/TableTools.css">
	<!-- chosen -->
	<link rel="stylesheet" href="css/plugins/chosen/chosen.css">
{include file='mastersleft.tpl'}
<div id="main">
<div class="container-fluid">
<div class="page-header">
	<div class="pull-left">
		<h1>Material List</h1>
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
			<a href="materialList.php">Material List</a>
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
		<button class="btn btn-blue dropdown-toggle btn--icon" id="partmaster">
		<i class="fa fa-refresh"></i>&nbsp;&nbsp;Sync with SAP</button>
</div>
{if $smarty.session.USER_GROUP neq "Warehouse User" && $smarty.session.USER_GROUP neq "Warehouse Admin"}
<!--<div class="btn-group" >
		<a href="materialAddEdit.php" class="btn btn-green dropdown-toggle btn--icon">
		<i class="glyphicon-pen"></i> &nbsp;&nbsp;Create Material</a>

{/if}
</div>

<div class="row">
<div class="col-sm-12">
<div class="box box-color box-bordered">
<div class="box-title">
	<h3>
		<i class="glyphicon-list"></i>List of Materials
	</h3>
</div>
<div class="box-content nopadding">
<table class="table table-hover table-nomargin table-bordered dataTable" data-nosort="0" data-checkall="all">
<thead>
<tr>
	<th>Sl. No.</th>
	<th>Part #</th>
	<th>Part Code</th>
	<th>Part Name</th>
	<th>Supplier Name</th>
	<th>HSN /SAC Code</th>

	<th class='hidden-680' width="150px" align="center">Action</th>
</tr>
</thead>
<tbody>
{foreach from=$MatList item=Lists}
<tr id="{$i++}">
	<td>{$i}</td>
	<td>{$Lists.material_id}</td>
	<td>{$Lists.customer_part_code}</td>
	<td>{$Lists.m_name}</td>
	<td>{$Lists.customer_name}</td>
	
	<td>{$Lists.hsncode}</td>
	<td class='hidden-480'>
    	<a href="materialView.php?MaterialId={$Lists.material_id}" class="btn" rel="tooltip" title="View">
			<i class="fa fa-search"></i>
		</a>
		{if $smarty.session.USER_GROUP neq "Warehouse User" && $smarty.session.USER_GROUP neq "Warehouse Admin"}
		<a href="materialAddEdit.php?MaterialId={$Lists.material_id}" class="btn" rel="tooltip" title="Edit">
			<i class="fa fa-edit"></i>
		</a>
		{/if}
		<a href="CurrentStockQrStickerPrint.php?MaterialId={$Lists.material_id}" class="btn" rel="tooltip" title="Inward QR Print">
			<i class="glyphicon-qrcode"></i>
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
