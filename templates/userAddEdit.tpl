<!-- chosen -->
	<link rel="stylesheet" href="css/plugins/chosen/chosen.css">
<!-- Bootbox -->
	<script src="js/plugins/bootbox/jquery.bootbox.js"></script>
	<!-- Bootbox -->
	<script src="js/plugins/form/jquery.form.min.js"></script>
	<!-- Validation -->
	<script src="js/plugins/validation/jquery.validate.min.js"></script>
	<script src="js/plugins/validation/additional-methods.min.js"></script>
	<!-- Sparkline -->
	<script src="js/plugins/sparklines/jquery.sparklines.min.js"></script>

	<!-- Touch enable for jquery UI -->
	<script src="js/plugins/touch-punch/jquery.touch-punch.min.js"></script>

	<!-- icheck -->
	<script src="js/plugins/icheck/jquery.icheck.min.js"></script>
	<!-- Chosen -->
	<script src="js/plugins/chosen/chosen.jquery.min.js"></script>
{literal}	
<script type="text/javascript">
$(document).ready(function() {
$("#wuseradd").click(function(){
				//alert("Yes hiiiiiiiiii");
			
				var isActive = document.getElementById("isActive").checked;
				if (isActive == false) 
				{
				document.getElementById('checkVal').value='0';
				}
				else
				{
				document.getElementById('checkVal').value='1';
				}

				var fields=["employee_code","warehouse_employee_name","wuser_email","wuser_designation","wuser_mobile_no","wuser_password","warehouse_user_group"];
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
				
							
					if(i==6)
					{
					if(current_iteration==0)
					{
					alert("Please select the User Group");
					document.getElementById(fields[i]).focus();
					document.getElementById(fields[i]).style.borderColor="red";	
					return false;
					}
					}	
				}
			  //alert("hiiiiiiiiii");				
              FormName= document.useraddEdit;
  			  FormName.method= "POST";
              FormName.submit();	
			 });
/***********************************************Form Submit End******************************************************************/							 

$("#back").click(function(){

window.history.back();

});
 });
function goBack() {
  window.history.back();
}

function numericFilter(data) 
{
   data.value = data.value.replace(/[^.0-9]/ig,"");
}	
function textFilter(data)
{
   data.value = data.value.replace(/[^ .a-z]/ig,"");
}	

function getEmployeeDetails(value)
{
//alert(value);
var employeeId= document.getElementById("warehouse_employee_name").value;
//var company_name=btoa(company_name);
var cnt_dtl_ary="";
if (warehouse_employee_name=="")
  {
  document.getElementById("wuser_email").value="";
  document.getElementById("wuser_mobile_no").value="";
  document.getElementById("wuser_designation").value="";
  return;
  } 
  if (window.XMLHttpRequest)
  {
  xmlhttp=new XMLHttpRequest();
  }
else
  {
  xmlhttp=new ActiveXObject("Microsoft.XMLHTTP");
  }
xmlhttp.onreadystatechange=function()
  {
  if (xmlhttp.readyState==4 && xmlhttp.status==200)
    {	
	var x;
        if(xmlhttp.responseText)
	   {
  	x=xmlhttp.responseText;
	//alert(x);
	x=x.replace("|$|","");
	document.getElementById("hdn_add_dtls").value=x;
	var add_dtls_length=x.split("_").length;
	var add_dtls=x.split("_");
	//alert(add_dtls[3]);
         document.getElementById("wuser_email").value=add_dtls[0];
		 document.getElementById("wuser_mobile_no").value=add_dtls[1];
		 document.getElementById("wuser_designation").value=add_dtls[2];
		 
 
	   }
	 else 
	   {
	   document.getElementById("warehouse_employee_name").innerHTML="<option value='0'>Please select Employee Name</option>";	   
	   }  
    }
  }
xmlhttp.open("GET","ajax_getEmployeeDetails.php?employeeId="+employeeId,true);
xmlhttp.send();
}

function getWarehouseEmployees(value)
{
//alert(value);
$('#warehouse_employee_name').find('option:not(:first)').remove();
$('#warehouse_employee_name').trigger("chosen:updated");
$.ajax({
type: "GET",
url: "ajax_getWarehouseEmployees.php",
data: "warehouse_id="+value,
dataType: "JSON",
cache: false,
success: function(json){
		//alert(json.toString());	
		var option = json.toString()
		//var output = [];
 		//output.push(json);
//		$('#part_code').trigger("chosen:updated");
		//$('#part_code').html(output.join(''));
		$('#warehouse_employee_name').append(option);
		$('#warehouse_employee_name').trigger("chosen:updated");
      
}
/*,
error: function( json ) {
alert('error');
}*/
});
}
</script>
{/literal}
{include file='userleft.tpl'}
<div id="main">
<div class="container-fluid">
<div class="page-header">
	<div class="pull-left">
		<h1>{if $smarty.get.userId eq ''}Create User {else if $smarty.get.userId neq ''} Edit User {/if}</h1>
	</div>
	<div class="pull-right">
		
		<ul class="stats">
			{* <li class='satgreen'>
				<i class="fa fa-money"></i>

				<div class="details">
					<span class="big">12</span>
					<span>Users</span>
				</div>
			</li> *}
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
			<a href="warehouseAddEdit.php">{if $smarty.get.userId eq ''}Create User{else if $smarty.get.userId neq ''} Edit User {/if}</a>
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
				<div class="alert alert-danger alert-dismissible">
			<i class="fa fa-remove"></i>
			{$ErrorMessage}		 
			</div>
		 {/if}
<div class="pull-right">
<div class="btn-group" >
		<a href="userList.php" class="btn btn-lightgrey dropdown-toggle btn--icon">
		<i class="glyphicon-list"></i> &nbsp;&nbsp;List User</a>
</div>
</div>
<div class="row">
					<div class="col-sm-12">
<div class="box box-color box-small box-bordered">
							<div class="box-title">
								<h3>
									<i class="glyphicon-pen"></i>
									{if $smarty.get.userId eq ''}Create User Profile {else if $smarty.get.userId neq ''} Edit User Profile {/if}
								</h3>
							</div>
							<div class="box-content nopadding">
								<div class="tab-content padding tab-content-inline tab-content-bottom">
										<form action="#" class="form-vertical"  name="useraddEdit" id="useraddEdit" method="post" autocomplete='off'>
								<input type="hidden" name="checkVal" id="checkVal" value="" />
								<input type="hidden" name="hdAction" id="hdAction" value="" />
								<input type="hidden" name="warehouse_id" id="warehouse_id" value="{$PageList2.0.warehouse_id}" />
								<input type="hidden" name="hdn_add_dtls" id="hdn_add_dtls" placeholder="" class="form-control">
											<div class="row">
												
												<!--<div class="col-sm-6">
												<div class="form-group">
												<label for="textfield" class="control-label">Warehouse:</label>
												<select name="warehouse_name" id="warehouse_name" class="form-control" onchange="getWarehouseEmployees(this.value);">
												{if $smarty.get.userId eq ''} 
												<option value="#" selected="selected">---- Select ----</option>
											    <option value="0" selected="selected">All Warehouses</option>
												{foreach from=$WarehouseList item=WList} 
												<option value="{$WList.warehouse_id}">{$WList.warehouse_name}</option>
												{/foreach} 
												{else if $PageList2.0.warehouse_id neq ''}
												{foreach from=$WarehouseList item=WList}
													{if $PageList2.0.warehouse_id eq  $WList.warehouse_id}
														
													<option value="{$WList.warehouse_id}" selected="selected">{$WList.warehouse_name}</option>
													{else} 
														
													<option value="{$WList.warehouse_id}">{$WList.warehouse_name}</option>
													{/if}
												{/foreach}
												{/if}
											</select>
											</div>
											</div>-->
											<div class="col-sm-6">
													<div class="form-group">
														<label for="country" class="control-label">User Group:</label>
															<select name="warehouse_user_group" id="warehouse_user_group" class="form-control">
												{if $smarty.get.userId eq ''} 
												<option value="0" selected="selected">---- Select ----</option>
												{foreach from=$GroupList item=GList}
												<option value="{$GList.group_name}">{$GList.group_name}</option>
												{/foreach} 
												{else if $PageList2.0.user_group neq ''}
												{foreach from=$GroupList item=GList}
													{if $PageList2.0.user_group eq  $GList.group_name}
													<option value="{$GList.group_name}" selected="selected">{$GList.group_name}</option>
													{else} 
													<option value="{$GList.group_name}">{$GList.group_name}</option>
													{/if} 
												{/foreach}
												{/if}
											</select>
													</div>
													</div>
													<div class="col-sm-6">
													<div class="form-group">
														<label for="country" class="control-label">Employee code:</label>
															<input type="text" name="employee_code" id="employee_code" class='form-control' value="{if $PageList2.0.employee_code neq ''}{$PageList2.0.employee_code}{/if}"  placeholder="Employee code">
													</div>
													</div>
													</div>
													
											<div class="row">			
											<div class="col-sm-6">
												<div class="form-group">
												<label for="name" class="control-label">User Name:</label>
												<input type="text" name="warehouse_employee_name" id="warehouse_employee_name" class="form-control " value="{if $PageList2.0.username neq ''}{$PageList2.0.username}{/if}"  placeholder="User Name">
											</div>
											</div>
												<div class="col-sm-6">
													<div class="form-group">
														<label for="name" class="control-label">Email:</label>
															<input type="text" name="wuser_email" id="wuser_email" class='form-control' value="{if $PageList2.0.email_id neq ''}{$PageList2.0.email_id}{/if}"  placeholder="Email Address">
													</div>
													</div>
												</div>
												
												<div class="row">	
													
													<div class="col-sm-6">
													<div class="form-group">
														<label for="name" class="control-label">Designation:</label>
															<input type="text" name="wuser_designation" id="wuser_designation" class='form-control' value="{if $PageList2.0.designation neq ''}{$PageList2.0.designation}{/if}" placeholder="Designation">
													</div>
													</div>
													<div class="col-sm-6">	
														<div class="form-group">
														<label for="mobile" class="control-label">Mobile No:</label>
															<input type="text" name="wuser_mobile_no" id="wuser_mobile_no" class='form-control' value="{if $PageList2.0.mobile_no neq ''}{$PageList2.0.mobile_no}{/if}" placeholder="Mobile No" onkeyup="numericFilter(this);" maxlength="10">
													</div>
													</div>
													</div>
													
													
													
													<div class="row">	
													<div class="col-sm-6">	
													<div class="form-group">
														<label for="pw" class="control-label">Password:</label>
															<input type="password" name="wuser_password" class='form-control' id="wuser_password" value="{if $PageList2.0.password neq ''}{$PageList2.0.password}{/if}" placeholder="Password" autoComplete="Off" required="required">
													</div>
													</div>
													
													<div class="col-sm-6">
											<div class="form-group">
											<label class="control-label"></label>
											<div class="checkbox">
											{if $PageList2.0.username neq ''}
											{if $PageList2.0.record_status eq '1'}
												<label>
													&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<input type="checkbox" name="isActive" id="isActive" checked="checked">Is Active
												</label>
											{else}
											<label>
													&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<input type="checkbox" name="isActive" id="isActive" >Is Active
												</label>
											{/if}
											{else}
												<label>
													&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<input type="checkbox" name="isActive" id="isActive" checked="checked">Is Active
												</label>
											{/if}
											</div>
											</div>
										</div>
													</div>
													
													<div class="row">
													<div class="col-sm-6">
													&nbsp;
													</div>	
													<div class="col-sm-6">
													<div class="form-actions" align="center">
														<input type="button" id="wuseradd" class='btn btn-success' value="Submit">
														<button type="button" id="back" class='btn btn-danger'>Cancel</button>
													</div>
												</div>
												
											</div>
										</form>
									</div>
									
									<br/>
									
									
								</div>
							</div>
						</div>
					</div>
				</div>
			
		
		
				