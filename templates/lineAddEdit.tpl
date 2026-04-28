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
$("#lineadd").click(function(){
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
				var fields=["line_no","line_name","mac_id","ip_address","print_qr","scan_qr","scan_laser_qr"];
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
				if(i==4)
					{
					if(current_iteration==0)
					{
					alert("Please select the Print QR");
					document.getElementById(fields[i]).focus();
					document.getElementById(fields[i]).style.borderColor="red";	
					return false;
					}
					}
				if(i==5)
					{
					if(current_iteration==0)
					{
					alert("Please select the Scan QR");
					document.getElementById(fields[i]).focus();
					document.getElementById(fields[i]).style.borderColor="red";	
					return false;
					}
					}					
					if(i==6)
					{
					if(current_iteration==0)
					{
					alert("Please select the Scan Laser QR");
					document.getElementById(fields[i]).focus();
					document.getElementById(fields[i]).style.borderColor="red";	
					return false;
					}
					}	
				}
			  //alert("hiiiiiiiiii");				
              FormName= document.lineaddEdit;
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
		<h1>{if $smarty.get.lineNo eq ''}Create Line Master {else if $smarty.get.lineNo neq ''} Edit Line Master{/if}</h1>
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
			<a href="lineAddEdit.php">{if $smarty.get.lineNo eq ''}Create Line  {else if $smarty.get.lineNo neq ''} Edit Create Line {/if}</a>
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
		<a href="lineList.php" class="btn btn-lightgrey dropdown-toggle btn--icon">
		<i class="glyphicon-list"></i> &nbsp;&nbsp;Line Master List</a>
</div>
</div>
<div class="row">
					<div class="col-sm-12">
						<div class="box box-color box-bordered">
							<div class="box-title">
								<h3>
									<i class="glyphicon-pen"></i>
									{if $smarty.get.lineNo eq ''}Create Line  {else if $smarty.get.lineNo neq ''} Edit Create Line {/if}
								</h3>
							</div>
							<div class="box-content nopadding">
								<div class="tab-content padding tab-content-inline tab-content-bottom">
										<form action="#" class="form-vertical"  name="lineaddEdit" id="lineaddEdit" method="post" autocomplete='off'>
								<input type="hidden" name="hdAction" id="hdAction" value="" />
								<input type="hidden" name="checkVal" id="checkVal" value="" />
								<div class="row">
											<div class="col-sm-6">
													<div class="form-group">
														<label for="name" class="control-label">Line No:</label>
														&nbsp;<font class="error" color="#f56954"><b>*</b>&nbsp;</font>
															<input type="text" name="line_no" id="line_no" class='form-control' value="{if $LineEdit.0.line_no neq ''}{$LineEdit.0.line_no}{/if}" placeholder="Line No" >
													</div>
													</div>
													
													<div class="col-sm-6">
													<div class="form-group">
														<label for="name" class="control-label">Line Name:</label>
														&nbsp;<font class="error" color="#f56954"><b>*</b>&nbsp;</font>
															<input type="text" name="line_name" id="line_name" class='form-control' value="{if $LineEdit.0.line_name neq ''}{$LineEdit.0.line_name}{/if}" placeholder="Line Name">
													</div>
													</div>
													
													</div>
													<div class="row">
											<div class="col-sm-6">
													<div class="form-group">
														<label for="name" class="control-label">MAC ID:</label>
														&nbsp;<font class="error" color="#f56954"><b>*</b>&nbsp;</font>
															<input type="text" name="mac_id" id="mac_id" class='form-control' value="{if $LineEdit.0.mac_id neq ''}{$LineEdit.0.mac_id}{/if}" placeholder="MAC ID">
													</div>
													</div>
													
													<div class="col-sm-6">
													<div class="form-group">
														<label for="name" class="control-label">IP Address:</label>
														&nbsp;<font class="error" color="#f56954"><b>*</b>&nbsp;</font>
															<input type="text" name="ip_address" id="ip_address" class='form-control' value="{if $LineEdit.0.ip_address neq ''}{$LineEdit.0.ip_address}{/if}" placeholder="IP Address" onkeyup="numericFilter(this);">
													</div>
													</div>
													
													</div>
													<div class="row">
													
													<div class="col-sm-6">
													<div class="form-group">
														<label for="country" class="control-label">Print QR:</label>
														&nbsp;<font class="error" color="#f56954"><b>*</b>&nbsp;</font>
												<select name="print_qr" id="print_qr" class="form-control">
												{if $LineEdit.0.print_qr eq ''}
													<option value="0" selected="selected">---- Select ----</option>
													<option value="YES">YES</option>
													<option value="NO">NO</option>
												{else if $LineEdit.0.print_qr neq ''}
													{if $LineEdit.0.print_qr eq 'YES'}
													<option value="YES" selected="selected">YES</option>
													<option value="NO">NO</option>
													{else if $LineEdit.0.print_qr eq 'NO' } 
													<option value="YES">YES</option>
													<option value="NO"  selected="selected">NO</option>
													{/if} 
												{/if}
											</select>
													</div>
													</div>
													<div class="col-sm-6">
													<div class="form-group">
														<label for="country" class="control-label">Scan QR:</label>
														&nbsp;<font class="error" color="#f56954"><b>*</b>&nbsp;</font>
															<select name="scan_qr" id="scan_qr" class="form-control">
												{if $LineEdit.0.scan_qr eq ''}
													<option value="0" selected="selected">---- Select ----</option>
													<option value="YES">YES</option>
													<option value="NO">NO</option>
												{else if $LineEdit.0.scan_qr neq ''}
													{if $LineEdit.0.scan_qr eq 'YES'}
													<option value="YES" selected="selected">YES</option>
													<option value="NO">NO</option>
													{else if $LineEdit.0.scan_qr eq 'NO' } 
													<option value="YES">YES</option>
													<option value="NO"  selected="selected">NO</option>
													{/if} 
												{/if}
											</select>
													</div>
													</div>
													<div class="col-sm-6">
													<div class="form-group">
														<label for="country" class="control-label">Scan Laser QR:</label>
														&nbsp;<font class="error" color="#f56954"><b>*</b>&nbsp;</font>
															<select name="scan_laser_qr" id="scan_laser_qr" class="form-control">
												{if $LineEdit.0.scan_laser_qr eq ''}
													<option value="0" selected="selected">---- Select ----</option>
													<option value="YES">YES</option>
													<option value="NO">NO</option>
												{else if $LineEdit.0.scan_laser_qr neq ''}
													{if $LineEdit.0.scan_laser_qr eq 'YES'}
													<option value="YES" selected="selected">YES</option>
													<option value="NO">NO</option>
													{else if $LineEdit.0.scan_laser_qr eq 'NO' } 
													<option value="YES">YES</option>
													<option value="NO"  selected="selected">NO</option>
													{/if} 
												{/if}
											</select>
													</div>
													</div>
													
												
											<div class="col-sm-6">
													<div class="form-group">
														<label for="name" class="control-label">Remarks:</label>
															<textarea  rows="4" cols="50" name="remarks" id="remarks" class='form-control' value="{if $LineEdit.0.remarks neq ''}{$LineEdit.0.remarks}{/if}" placeholder="Remarks"></textarea>
													</div>
													</div>
														</div>
													<div class="row">
											<div class="col-sm-2">
											<div class="form-group">
											<label class="control-label"></label>
											<div class="checkbox">
											{if $LineEdit.0.user_name neq ''}
											{if $LineEdit.0.record_status eq '1'}
												<label>
													&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<input type="checkbox" name="isActive" id="isActive" checked="checked">Is Active
												</label>
											{else if $CrateEdit.0.record_status eq '0'}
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
													
													
													
													
													<div class="col-sm-12">
													<div class="form-actions" align="right">
														<input type="button" id="lineadd" class='btn btn-success' value="Submit">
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

		
				