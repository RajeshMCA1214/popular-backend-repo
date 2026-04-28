	<!-- chosen -->
	<link rel="stylesheet" href="css/plugins/chosen/chosen.css">
	<!-- icheck -->
	<link rel="stylesheet" href="css/plugins/icheck/all.css">
	
		<!-- Chosen -->
	<script src="js/plugins/chosen/chosen.jquery.min.js"></script>
	<!-- icheck -->
	<script src="js/plugins/icheck/jquery.icheck.min.js"></script>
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
{literal}
<script type="text/javascript">
$(document).ready(function() {	
$("#add").click(function(){
				//alert("hiiiiiiiiii");
			
				var fields=["customer_name","part_name","customer_part_no", "hsncode", "uom","gst_per"];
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
						alert("Please select the Customer Name");
						document.getElementById(fields[i]).focus();
						document.getElementById(fields[i]).style.borderColor="red";	
						return false;
						}
					}

				}				
              FormName= document.AddMaterial;
  			  FormName.method= "POST";
              FormName.submit();	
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
		<h1>{if $smarty.get.MaterialId eq ''} Create Material {else if $smarty.get.MaterialId neq ''} Edit Material{/if} </h1>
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
			<a href="MaterialAddEdit.php">{if $smarty.get.MaterialId eq ''} Create Material {else if $smarty.get.MaterialId neq ''} Edit Material{/if} </a>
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
		<a href="MaterialList.php" class="btn btn-lightgrey dropdown-toggle btn--icon">
		<i class="glyphicon-list"></i> &nbsp;&nbsp;List Material</a>
</div>
</div>

         <div class="row">
					<div class="col-sm-12">
						<div class="box box-color box-bordered">
							<div class="box-title">
								<h3>
								<i class="glyphicon-pen"></i>{if $smarty.get.MaterialId eq ''}Create a New Material {else if $smarty.get.MaterialId neq ''} Edit Material{/if} </h3>
							</div>
							<div class="box-content">
								<form action="#" name="AddMaterial"  id="AddMaterial" method="POST" class='form-vertical form-validate'>
								<input type="hidden" name="hdAction" id="hdAction" placeholder="" class="form-control">
								<input type="hidden" name="checkVal" id="checkVal" placeholder="" class="form-control">
                                   <div class="row">
								   
								   <div class="col-sm-6">
											<div class="form-group">
												<label for="customer_name" class="control-label">Supplier Name: <span style="color:#FF0000">*</span></label>
												<select name="customer_name" id="customer_name" class="chosen-select form-control">
												{if $MatEdit.0.m_name eq ''}
													<option value="0" selected="selected">---- Select ----</option>
												{foreach from=$CustList item=CList}
												<option value="{$CList.customer_id}">{$CList.customer_name}</option>
												{/foreach}
												{else if $MatEdit.0.m_name neq ''}
													<option value="0" selected="selected">---- Select ----</option>
												{foreach from=$CustList item=CList}
													{if $MatEdit.0.customer_id eq  $CList.customer_id}
													<option value="{$CList.customer_id}" selected="selected">{$CList.customer_name}</option>
													{else}
													<option value="{$CList.customer_id}">{$CList.customer_name}</option>
													{/if}
												{/foreach}
												{/if}
											</select>
											</div>
										</div>
										
										<div class="col-sm-3">
											<div class="form-group">
												<label for="part_name" class="control-label">Part Name: <span style="color:#FF0000">*</span></label>
												<input type="text" autocomplete="off" name="part_name" id="part_name"  placeholder="Part Name" value="{if $MatEdit.0.m_name neq ''}{$MatEdit.0.m_name}{/if}" class="form-control">
											</div>
										</div>
									
									
									
										<div class="col-sm-3">
											<div class="form-group">
												<label for="customer_part_no" class="control-label">Part Code: <span style="color:#FF0000">*</span></label>
												<input type="text" name="customer_part_no" id="customer_part_no" autocomplete="off" value="{if $MatEdit.0.customer_part_code neq ''}{$MatEdit.0.customer_part_code}{/if}" placeholder="Part Code" class="form-control">
											</div>
										</div>										
									<!--<div class="col-sm-3">
											<div class="form-group">
												<label for="textfield" class="control-label">End Customer Part Code: <span style="color:#FF0000">*</span></label>
												<input type="text" name="endcustomer_part_no" id="endcustomer_part_no" autocomplete="off"value="{if $MatEdit.0.end_customer_part_code neq ''}{$MatEdit.0.end_customer_part_code}{/if}" placeholder="End Customer Part Code" class="form-control">
											</div>
										</div>-->
										
									</div>
									
									<div class="row">
									<div class="col-sm-3">
											<div class="form-group">
												<label for="mat_desc" class="control-label">Part Description:</label>
												<input type="text" name="mat_desc" id="mat_desc" placeholder="Part Description" autocomplete="off" value="{if $MatEdit.0.description neq ''}{$MatEdit.0.description}{/if}" class="form-control">
											</div>
										</div>
										
										<div class="col-sm-3">
											<div class="form-group">
												<label for="m_weight" class="control-label">Part Weight (Kg):</label>
												<input type="text" name="m_weight" id="m_weight" onkeyup="numericFilter(this)" autocomplete="off" value="{if $MatEdit.0.m_weight neq ''}{$MatEdit.0.m_weight}{/if}" placeholder="Part Weight (Kg)" class="form-control">
											</div>
										</div>
										
									
									
									<div class="col-sm-3">
											<div class="form-group">
												<label for="m_depth" class="control-label">Part Depth (MM):</label>
												<input type="text" autocomplete="off" name="m_depth" id="m_depth" placeholder="Part Depth" onkeyup="numericFilter(this)" value="{if $MatEdit.0.m_depth neq ''}{$MatEdit.0.m_depth}{/if}" class="form-control">
											</div>
										</div>
										<div class="col-sm-3">
											<div class="form-group">
												<label for="m_height" class="control-label">Part Height (MM):</label>
												<input type="text" autocomplete="off" name="m_height" id="m_height" placeholder="Part Height" onkeyup="numericFilter(this)" value="{if $MatEdit.0.m_height neq ''}{$MatEdit.0.m_height}{/if}"  class="form-control">
											</div>
										</div>
									</div>
									
									
									<div class="row">
									<div class="col-sm-3">
											<div class="form-group">
												<label for="m_width" class="control-label">Part Width (MM):</label>
												<input type="text" autocomplete="off" name="m_width" id="m_width" placeholder="Part Width" onkeyup="numericFilter(this)" value="{if $MatEdit.0.m_width neq ''}{$MatEdit.0.m_width}{/if}" class="form-control">
											</div>
										</div>
										<div class="col-sm-3">
											<div class="form-group">
												<label for="mat_price" class="control-label">Part Price: <span style="color:#FF0000">*</span></label>
												<input type="text" autocomplete="off" name="mat_price" id="mat_price" placeholder="Part Price" onkeyup="numericFilter(this)" value="{if $MatEdit.0.purchased_price neq ''}{$MatEdit.0.purchased_price}{/if}" class="form-control">
											</div>
										</div>
										
											
									<div class="col-sm-3">
											<div class="form-group">
												<label for="moq" class="control-label">Re- Order Level Quantity:</label>
												<input type="text"autocomplete="off" name="moq" id="moq" placeholder="Part ROQ" onkeyup="numericFilter(this)" value="{if $MatEdit.0.moq neq ''}{$MatEdit.0.moq}{/if}" class="form-control">
											</div>
										</div>
										</div>
										
										<div class="row">
										<div class="col-sm-3">
											<div class="form-group">
												<label for="hsncode" class="control-label">HSN /SAC Code: <span style="color:#FF0000">*</span></label>
												<input type="text" name="hsncode" autocomplete="off" id="hsncode" placeholder="HSN Code" onkeyup="numericFilter(this)" value="{if $MatEdit.0.hsncode neq ''}{$MatEdit.0.hsncode}{/if}" class="form-control">
											</div>
										</div>
										<div class="col-sm-3">
											<div class="form-group">
												<label for="uom" class="control-label">UOM: <span style="color:#FF0000">*</span></label>
											<select name="uom" id="uom" class="form-control">
											<option value="#">---- Select ----</option>
													{if $MatEdit.0.m_name eq ''}
													<option value="0" selected="selected">---- Select ----</option>
												{foreach from=$UoMList item=UList}
												<option value="{$UList.uom}">{$UList.uom}</option>
												{/foreach}
												{else if $MatEdit.0.m_name neq ''}
												{foreach from=$UoMList item=UList}
													{if $MatEdit.0.uom eq $UList.uom}
													<option value="{$UList.uom}" selected="selected">{$MatEdit.0.uom}</option>
													{else}
													<option value="{$UList.uom}">{$UList.uom}</option>
													{/if}
												{/foreach}
												{/if}
											</select>
										</div>
										</div>
										
										<!--<div class="col-sm-3">
											<div class="form-group">
												<label for="inward_container_name" class="control-label">Inward Container:</label>
											<select name="inward_container_name" id="inward_container_name" class="form-control chosen-select">
												{if $MatEdit.0.m_name eq ''}
													<option value="0" selected="selected">---- Select ----</option>
												{foreach from=$InwardPalletList item=IList}
												<option value="{$IList.container_id}">{$IList.container_name} [{$IList.length} X {$IList.breadth} X {$IList.height}]</option>
												{/foreach}
												{else if $MatEdit.0.m_name neq ''}
													<option value="" selected="selected">---- Select ----</option>
												{foreach from=$InwardPalletList item=IList}
													{if $MatEdit.0.inward_container_id eq  $IList.container_id}
													<option value="{$IList.container_id}" selected="selected">{$IList.container_name} [{$IList.length} X {$IList.breadth} X {$IList.height}]</option>
													{else}
													<option value="{$IList.container_id}">{$IList.container_name} [{$IList.length} X {$IList.breadth} X {$IList.height}]</option>
													{/if}
												{/foreach}
												{/if}
											</select>
										</div>
										</div>-->
										<!--<div class="col-sm-3">
											<div class="form-group">
												<label for="outward_container_name" class="control-label">Outward Container Type:</label>
											<select name="outward_container_name" id="outward_container_name" class="form-control chosen-select">
												{if $MatEdit.0.m_name eq ''}
													<option value="0" selected="selected">---- Select ----</option>
												{foreach from=$OutwardPalletList item=OList}
												<option value="{$OList.container_id}">{$OList.container_name} [{$OList.length} X {$OList.breadth} X {$OList.height}]</option>
												{/foreach}
												{else if $MatEdit.0.m_name neq ''}
													<option value="" selected="selected">---- Select ----</option>
												{foreach from=$OutwardPalletList item=OList}
													{if $MatEdit.0.outward_container_id eq  $OList.container_id}
													<option value="{$OList.container_id}" selected="selected">{$OList.container_name} [{$OList.length} X {$OList.breadth} X {$OList.height}]</option>
													{else}
													<option value="{$OList.container_id}">{$OList.container_name} [{$OList.length} X {$OList.breadth} X {$OList.height}]</option>
													{/if}
												{/foreach}
												{/if}
											</select>
										</div>
										</div>-->
									
									<!--	<div class="col-sm-3">
											<div class="check-line" style="margin-top:30px;">
													{if $PageList2.0.isActive neq ''}
														{if $PageList2.0.isActive neq '1'}
														<input type="checkbox" id="isActive" name="isActive" class='icheck-me' data-skin="square" data-color="blue">
														{else}
														<input type="checkbox" id="isActive" name="isActive" class='icheck-me' data-skin="square" data-color="blue" checked="checked">
														{/if}
													{else}
													<input type="checkbox" id="isActive" name="isActive" class='icheck-me' data-skin="square" data-color="blue" checked="checked">
													{/if}
													<label class='inline' for="c5">Is Active</label>
													
												</div>
											</div>-->
											
											</div>
											<!--<div class="row">
											<div class="col-sm-3">
											<div class="form-group">
												<label for="gst_per" class="control-label">GST %: <span style="color:#FF0000">*</span></label>
												<input type="text" autocomplete="off" name="gst_per" id="gst_per" placeholder="eg. 18" value="{if $MatEdit.0.gst_per neq ''}{$MatEdit.0.gst_per}{/if}" class="form-control">
											</div>
										</div>
											</div>-->
										<div class="row">
										<div class="col-sm-12">
											<div class="pull-right">
												<button type="button" id="add" class="btn btn-success">Submit</button>
												<button type="button" id="cancel" onclick="goBack();" class="btn btn-danger">Cancel</button>
											</div>
										</div>
									</div>
								</form>
									
									</div>
						
						</div>
					</div>
				</div>
</div>