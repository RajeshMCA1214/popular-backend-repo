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

	{literal}
	<script type="text/javascript">
	
function PrintQR(data1){
//alert(data1);
	var bin =  document.getElementById("bin_id").value; //alert(inid);
	
	var binName =  document.getElementById("bin_name"+"["+data1+"]").value;
	//var tot = parseInt(rcvd_qty)/parseInt(qty);
	//alert(stickerqty);
	var binName =Math.ceil(binName);
   window.open("binQRPrint.php?binNo="+data1+"&bin_name="+binName,'_blank');

}
</script>
{/literal}
	<!-- Chosen -->
	<script src="js/plugins/chosen/chosen.jquery.min.js"></script>
<!-- dataTables -->
	<link rel="stylesheet" href="css/plugins/datatable/TableTools.css">
	<!-- chosen -->
	<link rel="stylesheet" href="css/plugins/chosen/chosen.css">
	
<div class="container-fluid" id="content">	
{include file='mastersleft.tpl'}
<div id="main">
<div class="container-fluid">
<div class="page-header">
	<div class="pull-left">
		<h1>Bin List</h1>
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
			<a href="binList.php">Bin List</a>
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
			<div class="alert alert-success alert-dismissible">
			<i class="icon fa fa-check"></i>
			{$SuccessMessage}
			</div>
		 {/if}
		  {if $ErrorMessage neq ""}
			<div class="isa_error">
			<i class="fa fa-check"></i>
			{$ErrorMessage}		 
			</div>
		 {/if}
<div class="pull-right">
<div class="btn-group" >
		<a href="binAddEdit.php" class="btn btn-green dropdown-toggle btn--icon">
		<i class="glyphicon-pen"></i> &nbsp;&nbsp;Create Bin</a>
</div>
</div>
<div class="row">
<div class="col-sm-12">
<div class="box box-color box-small box-bordered">
<div class="box-title">
	<h3>
		<i class="glyphicon-list"></i>List of Bin
	</h3>
</div>
<div class="box-content nopadding">
<table class="table table-hover table-nomargin table-bordered dataTable" data-nosort="0" data-checkall="all" id="materials">
<thead>
<tr>
	<th>#</th>
	<th>Bin Type.</th>
	<th>Bin Name</th>
	<th>Length</th>
	<th>Breadth</th>
	<th>Height</th>
	<th>Sqft</th>
	<th class="hidden-480">&nbsp;&nbsp;&nbsp;Action&nbsp;&nbsp; </th>
</tr>
</thead>
<tbody>
{foreach from=$PalletList  item=Lists}
<tr id="{$i++}">
	<td>{$i}</td>
	<td>{$Lists.bin_type}</td>
	<td>{$Lists.bin_name}</td>
	<td>{$Lists.length}</td>
	<td>{$Lists.breadth}</td>
	<td>{$Lists.height}</td>
	<td>{$Lists.sqft}</td>
	<td class='hidden-480'>
	     <a href="binQRPrint.php?bin_id={$Lists.bin_id}&bin_name={$Lists.bin_name}" target="_blank" class="btn" rel="tooltip" title="Print">
			<i class="glyphicon-qrcode"></i>
		</a>

    	<a href="binView.php?bin_id={$Lists.bin_id}" class="btn" rel="tooltip" title="View">
			<i class="fa fa-search"></i>
		</a>
		<a href="binAddEdit.php?bin_id={$Lists.bin_id}" class="btn" rel="tooltip" title="Edit">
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
</div>
</div>