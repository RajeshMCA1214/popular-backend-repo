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
				
				var fields=["pick_category","From_Date","To_Date"];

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
					if(current_iteration==0)
					{
					alert("Please select the Pick Category");
					document.getElementById(fields[i]).focus();
					document.getElementById(fields[i]).style.borderColor="red";	
					return false;
					}
					}
					if(i==1)
					{
					if(current_iteration=="")
					{
					alert("Please select the FromDate");
					document.getElementById(fields[i]).focus();
					document.getElementById(fields[i]).style.borderColor="red";	
					return false;
					}
					}
					if(i==2)
					{
					if(current_iteration=="")
					{
					alert("Please select the ToDate");
					document.getElementById(fields[i]).focus();
					document.getElementById(fields[i]).style.borderColor="red";	
					return false;
					}
					}	
				
				}
				
			// alert("hiiiiiiiiii");				
              FormName= document.CutReport;
  			  FormName.method= "POST";
              FormName.submit();	
			 });
/***********************************************Form Submit End******************************************************************/							 
 });
	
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
		<h1>Cut Tag Report</h1>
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
			<a href="#">Cut Tag Report</a>
		</li>
	</ul>
	<div class="close-bread">
		<a href="#">
			<i class="fa fa-times"></i>
		</a>
	</div>
</div>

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
<div class="box box-color box-small box-bordered">
<div class="box-title">
	<h3>
		<i class="glyphicon-list"></i>Cut Tag Report  {$smarty.session.WarehouseName}
	</h3>
</div>
<div class="box-content">
<form action="#" method="POST" name="CutReport" id="CutReport" class='form-vertical' >
									<input  type="hidden" name="hdAction" id="hdAction" />
									<div class="row">
									
									<div class="col-sm-2">
									<div class="form-group">
											<label for="company_name" class="control-label">Pick Category</label>
											<select name="pick_category" id="pick_category" class='chosen-select form-control' onChange="getWarehouse(this.value)" >
												<option value="0" selected="selected">--  Pick Category--</option>
												<option value="ALL">All</option>
												<option value="ROUTE">Local</option>
												<option value="BOOKING">Booking</option>
												<option value="TOWN BOOKING<">Town</option>
												<option value="PRO COURIER">Courier</option>
												<option value="DIRECT">Direct</option>
												<option value="SPL ROUTE">Spl Route</option>
													

												
											</select>
										</div>
									</div>
									<div class="col-sm-2">
									<div class="form-group">
											<label for="company_name" class="control-label">Picker Code</label>
											<select name="employee_code" id="employee_code" class='chosen-select form-control' onChange="getWarehouse(this.value)" >
												<option value="0" selected="selected">--Picker Code--</option>
												<option value="ALL">All</option>
											{foreach from=$pickerlistuserpickerresult item=list}
                                                     <option value="{$list.employee_code}">{$list.username} &nbsp;({$list.employee_code})</option>
                                            {/foreach}
											</select>
										</div>
									</div>
									
									
								
										
										<div class="col-sm-2">
											<div class="form-group">
											<div class="form-group">
												<label for="From_Date" class="control-label ">From Date:</label>
												<input type="text" name="From_Date" autocomplete="off" id="From_Date" placeholder="From Date" readonly="true"  class="form-control datepick">
											</div>	
											
											</div>
										</div>
										<div class="col-sm-2">
											<div class="form-group">
												<label for="To_Date" class="control-label">To Date:</label>
												<input type="type" name="To_Date" autocomplete="off" id="To_Date" placeholder="To Date" readonly="true" class="form-control datepick">
											</div>
										</div>
										<div class="col-sm-4" align="left">
											<div class="form-group">
											<label class="control-label"></label><br />
												<input type="button" id="getValues" class="btn btn-success" value="Submit" /> &nbsp;&nbsp; &nbsp;&nbsp;
													<div class="btn-group" >
		                                                 <button type="button" class="btn btn-orange dropdown-toggle btn--icon" onclick="DownloadExcel();">
		                                                        <i class="fa fa-file-excel-o" aria-hidden="true"></i>  &nbsp;&nbsp;Download Excel </a></button>
                                          </div>
                                           	</div>
									        	</div>
									            	</div>
 								</form>
<table class="table table-hover table-nomargin table-bordered dataTable dataTable-scroll-x" data-nosort="0" data-checkall="all">
<thead>
<tr>
<th>Slno</th>
<th>Customer Code</th>
<th>Customer Name</th>
            <th>Pick ID</th>
            <th>Part No</th>
            <th>Part Name</th>
            <th>Quantity</th>
            <th>Rate</th>
            <th>Total Amount</th>
            <th>Rack No</th>
            <th>Picker Name</th>
            <th>Category</th>
            <th>Pick Date</th>
            <th>Pick Time</th>
            <th>Status</th>
            <th>Remarks</th>
</tr>
</thead>
<tbody>
{foreach from=$CutTagReportsList item=row}
        <tr>
            <td>{$row.Slno}</td>
			<td>{$row.custcode}</td>
			<td>{$row.custname}</td>
            <td>{$row.pick_id}</td>
            <td>{$row.partno}</td>
            <td>{$row.partname}</td>
            <td>{$row.quantity}</td>
            <td>{$row.rate}</td>
            <td>{$row.picked_total_amt}</td>
            <td>{$row.rackno}</td>
            <td>{$row.username}</td>
            <td>{$row.pick_category}</td>
            <td>{$row.pick_date}</td>
            <td>{$row.picklisttime}</td>
            <td>{$row.pick_status}</td>
            <td>{$row.remarks}</td>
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


 {literal}  
<!--<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>-->
<script type="text/javascript">


 function DownloadExcel()
 {
 
 
	//var userid =btoa(document.getElementById('melist').value); 
		   var from =document.getElementById('From_Date').value; 
		   var to =document.getElementById('To_Date').value; 
		   var pick_category=document.getElementById('pick_category').value; 
		   var employee_code=document.getElementById('employee_code').value; 
		  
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
		
		 var url = "./XlsCutTagReport.php?&fromDate="+from+"&toDate="+to+"&pick_category="+pick_category+"&employee_code="+employee_code;
		
		//alert(url);
	$(location).attr('href',url);
			                 }
</script>


{/literal}