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
{literal}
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
$('#delete-record').click(function() {
	var local = $('#delete_Enquiry').val();
	alert(local);
	$.ajax({
		url: './ajaxlocalPickDelete.php',
                type: 'POST',
                data: {bid:local},
		//		dataType: "json",
                success: function(data){
						resjson = $.trim(data);
						var msg = resjson.replaceAll('"', '');
						alert(msg);
						if(msg=="Deleted Successfully")
						{
						$('#deleteModal').modal('hide');
						const url = window.location.href;
								const urlObj = new URL(url);
								//alert(urlObj);
								urlObj.search = '';
								const result = urlObj.toString();
								//alert("Deleted Successfully");
								window.location = result+"?q_mode=delete&result=success&id="+local;
						}
						else
						{
							$('#deleteModal').modal('hide');
							const url = window.location.href;
							const urlObj = new URL(url);
								//alert(urlObj);
								urlObj.search = '';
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
	  $('#deleteModal #delete_Enquiry').attr("value", $(this).attr("data-eid"));
 });
 </script>
{/literal}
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
					<!--<a href="userList.php?userId={$Ulist.user_id}" class="btn  btn-danger" rel="tooltip" title="Delete" id="delete-record">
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
{include file='picklistleft.tpl'}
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
					<span class="big">{$materialCount.0.MCNT}</span>
					<span>Items</span>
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
<!--<div class="btn-group" >
		<a href="crateAddEdit.php" class="btn btn-green dropdown-toggle btn--icon">
		<i class="glyphicon-pen"></i> &nbsp;&nbsp;Create Pick</a>
</div>-->
{/if}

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
{foreach from=$AllPickList item=Lists}
{* Determine row color based on pick status and pick_details status *}
{assign var="rowColor" value=""}

{if $Lists.ItemCnt neq $Lists.total_item_count}
    {assign var="rowColor" value="#FF7171"} {* Partially completed row is red *}
{/if}

{* Check if pick_details status = 1, override row color to yellow *}
{if $Lists.compulsory gt 0 }
    {assign var="rowColor" value="#FFFF99"} {* Yellow for available *}
{/if}

<tr id="{$i++}" {if $rowColor neq ""}style="background-color:{$rowColor}"{/if}>
    <td>{$i}</td>
    <td>{$Lists.pick_id}</td>
    <td>{$Lists.pick_category}</td>
    <td>{$Lists.compcode}</td>
    <td>{$Lists.billtype}</td>
    <td>{$Lists.custcode}</td>
    <td>{$Lists.custname}</td>
    <td>
        {if $Lists.pick_status eq 'Hold'}<span style="color:#009900">Hold</span>{/if}
        {if $Lists.pick_status eq 'Active'}<span style="color:#009900">Active</span>{/if}
        {if $Lists.pick_status eq 'Completed'}<span style="color:#0066FF;">Completed</span>{/if}
        {if $Lists.pick_status eq 'Not Assigned'}<span style="color:#FF9900;">Not Assigned</span>{/if}
        {if $Lists.pick_status eq 'Cancelled'}<span style="color:#CC3300;">Cancelled</span>{/if}
        {if $Lists.pick_status eq 'Partially Completed'}<span style="color:#FF00FF;">Partially Completed</span>{/if}
    </td>
    <td>{$Lists.picker_emp_code}</td>
    <td>{$Lists.total_item_count}</td>
    <td>{$Lists.pickitem_completed_qty}</td>
    <td>{$Lists.priority}</td>
    <td class='hidden-480'>
        <a href="pickDetails.php?PickID={$Lists.pick_id}&pickCat={$Lists.repcode}" class="btn" rel="tooltip" title="View">
            <i class="fa fa-search"></i>
        </a>
        <a href="pickedDetails.php?PickID={$Lists.pick_id}&pickCat={$Lists.repcode}" class="btn" rel="tooltip" title="Picked">
            <i class="fa fa-shopping-cart"></i>
        </a>
        {if $smarty.session.USER_GROUP eq "Super Admin"}
        <a href="#deleteModal" class="btn" data-eid='{$Lists.pick_id}' id="delete" data-toggle="modal">
            <i class="fa fa-trash"></i>
        </a>
        {/if}
    </td>
</tr>
{/foreach}
</tbody>
<!--<tbody>
{foreach from=$AllPickList item=Lists}
{if $Lists.ItemCnt eq $Lists.total_item_count}
<tr id="{$i++}">
	<td>{$i}</td>
	<td>{$Lists.pick_id}</td>
	<td>{$Lists.pick_category}</td>
	<td>{$Lists.compcode}</td>
	<td>{$Lists.billtype}</td>
	<td>{$Lists.custcode}</td>
	<td>{$Lists.custname}</td>
	<td>{if $Lists.pick_status eq 'Hold'}<span style="color:#009900">Hold</span>{/if}{if $Lists.pick_status eq 'Active'}<span style="color:#009900">Active</span>{/if}{if $Lists.pick_status eq 'Completed'}<span style="color:#0066FF;">Completed</span>{/if} {if $Lists.pick_status eq 'Not Assigned'}<span style="color:#FF9900;">Not Assigned</span>{/if}{if $Lists.pick_status eq 'Cancelled'}<span style="color:#CC3300;">Cancelled</span>{/if}{if $Lists.pick_status eq 'Partially Completed'}<span style="color:#FF00FF;">Partially Completed</span>{/if}  </td>
	<td>{$Lists.picker_emp_code}</td>
	<td>{$Lists.total_item_count}</td>
	<td>{$Lists.pickitem_completed_qty}</td>
	<td>{$Lists.priority}</td>
	<td class='hidden-480'>
		<a href="pickDetails.php?PickID={$Lists.pick_id}&pickCat={$Lists.repcode}" class="btn" rel="tooltip" title="View">
			<i class="fa fa-search"></i>
		</a>
				
		<a href="pickedDetails.php?PickID={$Lists.pick_id}&pickCat={$Lists.repcode}" class="btn" rel="tooltip" title="Picked">
			<i class="fa fa-shopping-cart"></i>
		</a>

		{if $smarty.session.USER_GROUP eq "Super Admin" }
		<a href="#deleteModal" class="btn" data-eid='{$Lists.pick_id}' id="delete" data-toggle="modal">
		<i class="fa fa-trash"></i>
		</a>	
		{/if}
		
	</td>
</tr>
{else}
<tr id="{$i++}" style="background-color:#FF7171">
	<td>{$i}</td>
	<td>{$Lists.pick_id}</td>
	<td>{$Lists.pick_category}</td>
	<td>{$Lists.compcode}</td>
	<td>{$Lists.billtype}</td>
	<td>{$Lists.custcode}</td>
	<td>{$Lists.custname}</td>
	<td>{if $Lists.pick_status eq 'Hold'}<span style="color:#009900">Hold</span>{/if} {if $Lists.pick_status eq 'Active'}<span style="color:#009900">Active</span>{/if}{if $Lists.pick_status eq 'Completed'}<span style="color:#0066FF;">Completed</span>{/if} {if $Lists.pick_status eq 'Not Assigned'}<span style="color:#FF9900;">Not Assigned</span>{/if}{if $Lists.pick_status eq 'Cancelled'}<span style="color:#CC3300;">Cancelled</span>{/if}{if $Lists.pick_status eq 'Partially Completed'}<span style="color:#FF00FF;">Partially Completed</span>{/if}  </td>
	<td>{$Lists.picker_emp_code}</td>
	<td>{$Lists.total_item_count}</td>
	<td>{$Lists.pickitem_completed_qty}</td>
	<td>{$Lists.priority}</td>
	<td class='hidden-480'>
    	
		
		<a href="pickDetails.php?PickID={$Lists.pick_id}&pickCat={$Lists.repcode}" class="btn" rel="tooltip" title="View">
			<i class="fa fa-search"></i>
		</a>
		
	
		<a href="pickedDetails.php?PickID={$Lists.pick_id}&pickCat={$Lists.repcode}" class="btn" rel="tooltip" title="Picked">
			<i class="fa fa-shopping-cart"></i>
		</a>
	
		{if $smarty.session.USER_GROUP eq "Super Admin" }
		<a href="#deleteModal" class="btn" data-eid='{$Lists.pick_id}' id="delete" data-toggle="modal">
			<i class="fa fa-trash"></i>
		</a>	
		{/if}	
</tr>
{/if}


{/foreach}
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
