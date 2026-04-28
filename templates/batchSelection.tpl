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
 function getCrate(value)
{
//alert(value);
$('#crate_name').find('option:not(:first)').remove();
$('#crate_name').trigger("chosen:updated");
$.ajax({
type: "POST",
url: "ajax_getcrates.php",
data: "part_code="+value,
dataType: "JSON",
cache: false,
success: function(json){
	//alert(json);
		var option = json.toString()

		$('#crate_name').append(option);
		$('#crate_name').trigger("chosen:updated");
      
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
		var trHTML = '';
        $.each(json, function (i, item) {
            trHTML += '<tr><td>' + item.part_code + '</td><td>' + item.crate_name + '</td><td>' + item.crate_serial_no + '</td><td>' + item.shift_no + '</td><td>' + item.operator + '</td><td>' + item.pending_qty + '</td><td>' + item.completed_qty + '</td><td>' + item.total_qty + '</td><td><a href="ScanQR.php?slno='+ item.slno+'" class="btn btn-success" value="Continue">Continue</a></td></tr>';
        });
        $('#pendingAssembly').append(trHTML);
      	$("#pending").css("display", "block");
}


});
}
</script>
{/literal}
<!-- dataTables -->
	<link rel="stylesheet" href="css/plugins/datatable/TableTools.css">
	<!-- chosen -->
	<link rel="stylesheet" href="css/plugins/chosen/chosen.css">
{include file='batchleft.tpl'}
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

{/if}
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
												{foreach from=$PartLists item=PList} 
												<option value="{$PList.part_code}">{$PList.part_code}</option>
												{/foreach} 
												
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
