	<!-- Datepicker -->
	<link rel="stylesheet" href="css/plugins/datepicker/datepicker.css">
		<!-- Datepicker -->
	<script src="js/plugins/datepicker/bootstrap-datepicker.js"></script>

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
{literal}
	<script type="text/javascript">


	$(document).ready(function() {
$("#getValues").click(function(){
				//alert("Hello");
				
				var fields=["repcode","From_Date","To_Date"];

				for(i=0;i<fields.length;i++)
				{
				current_iteration = document.getElementById(fields[i]).value;
				document.getElementById(fields[i]).style.borderColor="";
						if(current_iteration=="")
						{			
						document.getElementById(fields[i]).focus();
						document.getElementById(fields[i]).style.borderColor="red";									
						return false;
						}
				if(i==0)
					{
					if(current_iteration=="NULL")
					{
					alert("Please select the Repcode");
					document.getElementById(fields[i]).focus();
					document.getElementById(fields[i]).style.borderColor="red";	
					return false;
					}
					}
					if(i==1)
					{
					if(current_iteration=="NULL")
					{
					alert("Please select the FromDate");
					document.getElementById(fields[i]).focus();
					document.getElementById(fields[i]).style.borderColor="red";	
					return false;
					}
					}					
					if(i==2)
					{
					if(current_iteration=="NULL")
					{
					alert("Please select the ToDate");
					document.getElementById(fields[i]).focus();
					document.getElementById(fields[i]).style.borderColor="red";	
					return false;
					}
					}	
				
				}
				
			// alert("hiiiiiiiiii");				
              FormName= document.summaryStock;
  			  FormName.method= "POST";
              FormName.submit();	
			 });
/***********************************************Form Submit End******************************************************************/							 
 });
	
	

	function getWarehouse(value)
{
//alert(value);
$('#warehouse_id').find('option:not(:first)').remove();
$('#warehouse_id').trigger("chosen:updated");
$.ajax({
type: "POST",
url: "ajax_getWarehousedetails.php",
data: "company_id="+value,
dataType: "JSON",
cache: false,
success: function(json){
		//alert(json.toString());	
		var option = json.toString()
		//var output = [];
 		//output.push(json);
//		$('#part_code').trigger("chosen:updated");
		//$('#part_code').html(output.join(''));
		$('#warehouse_id').append(option);
		$('#warehouse_id').trigger("chosen:updated");
      
}
/*,
error: function( json ) {
alert('error');
}*/
});
}
	</script>

{/literal}
<link rel="stylesheet" href="css/plugins/datatable/TableTools.css">
	<!-- chosen -->
	<link rel="stylesheet" href="css/plugins/chosen/chosen.css">
{include file='reportsMasterLeft.tpl'}


<div id="main">
<div class="container-fluid">
<div class="page-header">
	<div class="pull-left">
		<h1>Shift Wise Report</h1>
	</div>
	<div class="pull-right">

		
		<ul class="stats">
			<!--<li class='satgreen'>
				<i class="fa fa-money"></i>

				<div class="details">
					<span class="big">$324,12</span>
					<span>Balance</span>
				</div>
			</li>-->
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
			<a href="#">Shift Wise Report</a>
		</li>
	</ul>
	<div class="close-bread">
		<a href="#">
			<i class="fa fa-times"></i>
		</a>
	</div>
</div>
<br />
<div class="row">
<div class="col-sm-12" align="right">
<!--div class="btn-group" >
		<a href="#" class="btn btn-orange dropdown-toggle btn--icon">
		<i class="glyphicon-download"></i> &nbsp;&nbsp;Download Excel </a>
</div-->
<!--div class="btn-group">
		<a href="#" data-toggle="dropdown" class="btn btn-pink dropdown-toggle btn--icon">
		<i class="glyphicon-print"></i>&nbsp;&nbsp;Print Stock Transaction</a>
</div-->
</div>
</div>
<div class="row">
<div class="col-sm-12">
<div class="box box-color box-bordered">
<div class="box-title">
	<h3>
		<i class="glyphicon-list"></i>Shift Wise Report  {$smarty.session.WarehouseName}
	</h3>
</div>
<div class="box-content">
<form action="#" method="POST" name="summaryStock" id="summaryStock" class='form-vertical' >
									<input  type="hidden" name="hdAction" id="hdAction" />
									<div class="row">
									
									<div class="col-sm-3">
									<div class="form-group">
											<label for="company_name" class="control-label">Rep Code</label>
											<select name="shift_name" id="shift_name" class='chosen-select form-control' onChange="getWarehouse(this.value)" >
												<option value="NULL" selected="selected">--  Rep Code--</option>
												<option value="ALL" >ALL Rep</option>
												
												{foreach from=$PickList1 item=List}
													<option value="{$List.repcode}">{$List.repcode}</option>
												{/foreach}
												
												
											</select>
										</div>
									</div>
									
									</div>
									<div class="row">
										
										<div class="col-sm-3">
											<div class="form-group">
											<div class="form-group">
												<label for="From_Date" class="control-label">From Date:</label>
												<input type="text" name="From_Date" autocomplete="off" id="From_Date" placeholder="From Date" readonly="true"  class="form-control datepick">
											</div>	
											
											</div>
										</div>
										<div class="col-sm-3">
											<div class="form-group">
												<label for="To_Date" class="control-label">To Date:</label>
												<input type="type" name="To_Date" autocomplete="off" id="To_Date" placeholder="To Date" readonly="true" class="form-control datepick">
											</div>
										</div>
								
									</div>
									<div class="row" >
										
										<div class="col-sm-4" align="left">
											<div class="form-group">
											<label class="control-label"></label><br />
											
												<input type="button" id="getValues" class="btn btn-success" value="Submit" />
										
									
																<div class="btn-group" >
		<button type="button" class="btn btn-orange dropdown-toggle btn--icon" onclick="DownloadExcel();">
		<i class="fa fa-file-excel-o" aria-hidden="true"></i>  &nbsp;&nbsp;Download Excel </a></button>
</div>
	</div>
											
										</div>
												
										</div>

								</form>
<table class="table table-hover table-nomargin table-bordered "    >
<thead>
<tr>
	<th>#</th>
	<th style="text-align:center;">Shift Name</th>
	<th style="text-align:center;">Crate SLNo</th>
	<th style="text-align:center;">Part Code</th>
	<th style="text-align:center;">Part Name</th>
	<th style="text-align:center;">Operator Name</th>
	<th>Line No</th>
    <th style="text-align:center;">Total Qty</th>
	<th style="text-align:center;">Production Qty</th>
	<th style="text-align:center;">Pending Qty</th>
	<th>Batch Date</th>
    
  
<!--	<th>Location</th>-->
	
</tr>
</thead>
<tbody> 
	

{foreach from=$StackReportsList item=Lists}
	
	<tr id="{$i++}" style="text-align:center;">
		<td >{$i}</td>
		<td >{$Lists.shift_name}</td>
		<td >{$Lists.crate_serial_no}</td>
		<td >{$Lists.part_code}</td>
		<td >{$Lists.part_name}</td>
		<td >{$Lists.operator}</td>
		<td >{$Lists.line_no}</td>
		<td >{$Lists.total_qty}</td>
		<td >{$Lists.completed_qty}</td>
		<td >{$Lists.pending_qty}</td>
		<td >{$Lists.batch_date}</td>
		</tr>
	{/foreach}
</tbody>
</table>
</div>

<br />
</div>
</div>
</div>
</div>
</div></div>

 {literal}  
<!--<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>-->
<script type="text/javascript">


 function DownloadExcel()
 {
 
 
	//		   var userid =btoa(document.getElementById('melist').value); 
		   var from =document.getElementById('From_Date').value; 
		   var to =document.getElementById('To_Date').value; 
		   var shift_name=document.getElementById('shift_name').value; 
		  
		    if(from == "")
			{
			alert("Please Enter From Date");
			return false;
			}
			if(to == "")
			{
			alert("Please Enter To Date");
			return false;
			}
			
		if (from == null) {
			var d = new Date();
			var day = d.getDate();
			var lastday = d.getDate()-6;
			var month = d.getMonth() + 1;
			var year = d.getFullYear();
			to = year + "-" + month + "-" + day;
			from = year + "-" + month + "-" + lastday;
			//alert(to);
			//document.write("<b>" + day + "/" + month + "/" + year + "</b>")
		} 
		
		 var url = "./XlsShiftWiseReport.php?&fromDate="+from+"&toDate="+to+"&shiftName="+shift_name;
		
		//alert(url);
	$(location).attr('href',url);
			                 }
</script>


{/literal}