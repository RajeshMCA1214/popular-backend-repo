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
$("#add").click(function(){
			var isActive = document.getElementById("isActive").checked;
					if (isActive == false) 
					{
					document.getElementById('checkVal').value='0';
					}
					else
					{
					document.getElementById('checkVal').value='1';
					}
				var fields=["part_code","part_name","image","uom"];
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
				if(i==3)
					{
					if(current_iteration==0)
					{
					alert("Please select the UOM");
					document.getElementById(fields[i]).focus();
					document.getElementById(fields[i]).style.borderColor="red";	
					return false;
					}
					}
				
				}
			 		
              FormName= document.partadd;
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
		<h1>{if $smarty.get.PartCode eq ''}Create Crate Master {else if $smarty.get.PartCode neq ''} Edit Crate Master {/if}</h1>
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
			<a href="partcreateAddEdit.php">{if $smarty.get.PartCode eq ''}Create Crate Master {else if $smarty.get.PartCode neq ''} Edit Crate Master {/if}</a>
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
		<a href="partList.php" class="btn btn-lightgrey dropdown-toggle btn--icon">
		<i class="glyphicon-list"></i> &nbsp;&nbsp;List Part</a>
</div>
</div>
<div class="row">
					<div class="col-sm-12">
						<div class="box box-color box-bordered">
							<div class="box-title">
								<h3>
									<i class="glyphicon-pen"></i>
									{if $smarty.get.PartCode eq ''}Create Crate Master {else if $smarty.get.PartCode neq ''} Edit Crate Master {/if}
								</h3>
							</div>
							<div class="box-content nopadding">
								<div class="tab-content padding tab-content-inline tab-content-bottom">
										<form action="#" class="form-vertical"  name="partadd" id="partadd" method="post" autocomplete='off' enctype="multipart/form-data">
								<input type="hidden" name="checkVal" id="checkVal" value="" />
								<input type="hidden" name="hdAction" id="hdAction" value="" />
								<div class="row">
											<div class="col-sm-6">
													<div class="form-group">
														<label for="name" class="control-label">Part Code:</label>
														&nbsp;<font class="error" color="#f56954"><b>*</b>&nbsp;</font>
															<input type="text" name="part_code" id="part_code" class='form-control' value="{if $PartEdit.0.part_code neq ''}{$PartEdit.0.part_code}{/if}" placeholder="Part Code">
													</div>
													</div>
													
													<div class="col-sm-6">
													<div class="form-group">
														<label for="name" class="control-label">Part Name:</label>
														&nbsp;<font class="error" color="#f56954"><b>*</b>&nbsp;</font>
															<input type="text" name="part_name" id="part_name" class='form-control' value="{if $PartEdit.0.part_name neq ''}{$PartEdit.0.part_name}{/if}" placeholder="Part Name">
													</div>
													</div>
													
													</div>
													<div class="row">
											<div class="col-sm-6">
													<div class="form-group">
														<label for="name" class="control-label">Description:</label>
															<input type="text" name="description" id="description" class='form-control' value="{if $PartEdit.0.description neq ''}{$PartEdit.0.description}{/if}" placeholder="Description">
													</div>
													</div>
													
													<div class="col-sm-6">
													<div class="form-group">
														<label for="name" class="control-label">Weight:</label>
															<input type="text" name="weight" id="weight" class='form-control' value="{if $PartEdit.0.weight neq ''}{$PartEdit.0.weight}{/if}" placeholder="Weight" onkeyup="numericFilter(this);">
													</div>
													</div>
													
													</div>
													<div class="row">
													<div class="col-sm-6">
													<div class="form-group">
														<label for="name" class="control-label">Length:</label>
															<input type="text" name="length" id="length" class='form-control' value="{if $PartEdit.0.length neq ''}{$PartEdit.0.length}{/if}" placeholder="Length" onkeyup="numericFilter(this);">
													</div>
													</div>
													
												
											<div class="col-sm-6">
													<div class="form-group">
														<label for="name" class="control-label">Breadth:</label>
															<input type="text" name="breadth" id="breadth" class='form-control' value="{if $PartEdit.0.breadth neq ''}{$PartEdit.0.breadth}{/if}" placeholder="Breadth" onkeyup="numericFilter(this);">
													</div>
													</div>
														</div>
													
													<div class="row">
											<div class="col-sm-6">
													<div class="form-group">
														<label for="name" class="control-label">Height:</label>
															<input type="text" name="height" id="height" class='form-control' value="{if $PartEdit.0.height neq ''}{$PartEdit.0.height}{/if}" placeholder="Height" onkeyup="numericFilter(this);">
													</div>
													</div>
													
													<div class="col-sm-6">
													<div class="form-group">
														<label for="name" class="control-label">HSN Code:</label>
															<input type="text" name="hsncode" id="hsncode" class='form-control' value="{if $PartEdit.0.hsncode neq ''}{$PartEdit.0.hsncode}{/if}" placeholder="HSN Code">
													</div>
													</div>
													
													</div>
													
												
												
											
											<div class="row">			
											<div class="col-sm-6">
											<div class="form-group">
												<label for="aadhar_number" class="control-label">Part Image:</label>
												&nbsp;<font class="error" color="#f56954"><b>*</b>&nbsp;</font>
											<input type="file" multiple name="image" id="image" placeholder="Upload Partimage" class="form-control" >
											</div> 
										</div>
												
												
													<div class="col-sm-6">
													<div class="form-group">
														<label for="country" class="control-label">UOM:</label>
														&nbsp;<font class="error" color="#f56954"><b>*</b>&nbsp;</font>
															<select name="uom" id="uom" class="form-control">
												{if $PartEdit.0.uom eq ''}
												<option value="0" selected="selected">---- UOM----</option>
												{foreach from=$UoMList item=PCList} 
												<option value="{$PCList.uom}">{$PCList.uom}</option>
												{/foreach} 
												{else if $PartEdit.0.part_code neq ''}
												{foreach from=$UoMList item=PCList} 
													{if $PartEdit.0.part_code eq $PCList.uom}
													<option value="{$PCList.uom}" selected="selected">{$PCList.uom}</option>
													{else}
													<option value="{$PCList.uom}">{$PCList.uom}</option>
													{/if}
												{/foreach}	
												{/if}
											</select>
													</div>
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
														<input type="button" id="add" class='btn btn-success' value="Submit">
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
</div></div>
		
		
				