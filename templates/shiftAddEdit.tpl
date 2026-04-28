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
$("#shiftadd").click(function(){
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
				var fields=["shift_name","start_time","end_time"];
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
				}
			  //alert("hiiiiiiiiii");				
              FormName= document.shiftaddEdit;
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

</script>
{/literal}
{include file='mastersleft.tpl'}
<div id="main">
<div class="container-fluid">
<div class="page-header">
	<div class="pull-left">
		<h1>{if $smarty.get.ShiftNo eq ''}Create Shift Master {else if $smarty.get.ShiftNo neq ''} Edit Shift Master {/if}</h1>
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
			<a href="shiftAddEdit.php">{if $smarty.get.ShiftNo eq ''}Create Shift Master {else if $smarty.get.ShiftNo neq ''} Edit Shift Master {/if}</a>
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
		<a href="shiftList.php" class="btn btn-lightgrey dropdown-toggle btn--icon">
		<i class="glyphicon-list"></i> &nbsp;&nbsp;List Shift Master</a>
</div>
</div>
<div class="row">
					<div class="col-sm-12">
						<div class="box box-color box-bordered">
							<div class="box-title">
								<h3>
									<i class="glyphicon-pen"></i>
									{if $smarty.get.ShiftNo eq ''}Create Shift Master {else if $smarty.get.ShiftNo neq ''} Edit Shift Master {/if}
								</h3>
							</div>
							<div class="box-content nopadding">
								<div class="tab-content padding tab-content-inline tab-content-bottom">
										<form action="#" class="form-vertical"  name="shiftaddEdit" id="shiftaddEdit" method="post" autocomplete='off'>
								<input type="hidden" name="checkVal" id="checkVal" value="" />
								<input type="hidden" name="hdAction" id="hdAction" value="" />
								<input type="hidden" name="warehouse_id" id="warehouse_id" value="{$PageList2.0.warehouse_id}" />
								<input type="hidden" name="hdn_add_dtls" id="hdn_add_dtls" placeholder="" class="form-control">
								<div class="row">
											<div class="col-sm-6">
													<div class="form-group">
														<label for="name" class="control-label">Shift Name:</label>
														&nbsp;<font class="error" color="#f56954"><b>*</b>&nbsp;</font>
															<input type="text" name="shift_name" id="shift_name" class='form-control' value="{if $ShiftEdit.0.shift_name neq ''}{$ShiftEdit.0.shift_name}{/if}" placeholder="Shift Name">
													</div>
													</div>
													
													<div class="col-sm-6">
													<div class="form-group">
														<label for="name" class="control-label">Start Time:</label>
														&nbsp;<font class="error" color="#f56954"><b>*</b>&nbsp;</font>
															<input type="time" name="start_time" id="start_time" class='form-control' value="{if $ShiftEdit.0.start_time neq ''}{$ShiftEdit.0.start_time}{/if}" placeholder="Start Time">
													</div>
													</div>
													
													</div>
													<div class="row">
											<div class="col-sm-6">
													<div class="form-group">
														<label for="name" class="control-label">End Time:</label>
														&nbsp;<font class="error" color="#f56954"><b>*</b>&nbsp;</font>
															<input type="time" name="end_time" id="end_time" class='form-control' value="{if $ShiftEdit.0.end_time neq ''}{$ShiftEdit.0.end_time}{/if}" placeholder="End Time">
													</div>
													</div>
												
													
											<div class="col-sm-6">
											<div class="form-group">
											<label class="control-label"></label>
											<div class="checkbox">
											{if $UserEdit.0.user_name neq ''}
											{if $UserEdit.0.record_status eq '1'}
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
													
													
													<div class="row">
													<div class="col-sm-6">
													&nbsp;
													</div>	
													<div class="col-sm-6">
													<div class="form-actions" align="center">
														<input type="button" id="shiftadd" class='btn btn-success' value="Submit">
														<input type="button" id="back" class='btn btn-danger' value="Cancel">
													</div><br /><br />
										</div>
									</div>
									</div>
										</form>
									
							</div>
						</div>
					</div>
				</div>
</div>
</div>
		
		
		
				