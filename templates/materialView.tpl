	<!-- jQuery -->
	<script src="js/jquery.min.js"></script>
	<!-- jQuery UI -->
	<script src="js/plugins/jquery-ui/jquery-ui.js"></script>
<!-- Bootbox -->
	<script src="js/plugins/bootbox/jquery.bootbox.js"></script>
	<!-- Bootbox -->
	<script src="js/plugins/form/jquery.form.min.js"></script>
	<!-- Validation -->
	<script src="js/plugins/validation/jquery.validate.min.js"></script>
	<script src="js/plugins/validation/additional-methods.min.js"></script>
	<!-- Sparkline -->
	<script src="js/plugins/sparklines/jquery.sparklines.min.js"></script>
    <link rel="stylesheet" href="css/plugins/select2/select2.css">
	<!-- Touch enable for jquery UI -->
	<script src="js/plugins/touch-punch/jquery.touch-punch.min.js"></script>
    <script src="js/plugins/select2/select2.min.js"></script>
	{literal}
<script type="text/javascript">
$(document).ready(function() {	
$("#add").click(function(){
		//		alert("Hi");
			  listbox_selectall('dexam16', true);
              FormName= document.AddMaterial;
  			  FormName.method= "POST";
              FormName.submit(); 
			                 });


 });
 function goBack() {
  window.history.back();
}
//*************************************swapping start*********************************************//
function moveOptionLeftToRight(objSourceElement,objTargetElement)
{ 
	var aryTempSourceOptions = new Array();
	var x = 0;
	
	for (var i = 0; i < objSourceElement.length; i++){
		if (objSourceElement.options[i].selected){
			if(objTargetElement.options.length > 0 && objTargetElement.options[0].text == 'None'){
				objTargetElement.options.length = 0;		
			}
			var intTargetLen = objTargetElement.length++;
			if((objSourceElement.options[i].text=="Other")&&(objSourceElement.name=="exam16[]"))
			{
				statuschng1('specdosh',objSourceElement.name,objSourceElement.options[i].value)
			}
			
			objTargetElement.options[intTargetLen].text = objSourceElement.options[i].text;
			objTargetElement.options[intTargetLen].value = objSourceElement.options[i].value;
		
			
		}else{			
			var objTempValues = new Object();
			objTempValues.text = objSourceElement.options[i].text;
			objTempValues.value = objSourceElement.options[i].value;
			aryTempSourceOptions[x] = objTempValues;
			x++;
		}
	}
	objSourceElement.length = aryTempSourceOptions.length;	
	for (var i = 0; i < aryTempSourceOptions.length; i++) {
		objSourceElement.options[i].text = aryTempSourceOptions[i].text;
		objSourceElement.options[i].value = aryTempSourceOptions[i].value;
		objSourceElement.options[i].selected = false;
	}
	
}
function moveOptionRightToLeft(objSourceElement, objTargetElement){
	var aryTempSourceOptions = new Array();
	var x = 0;
	if(objSourceElement.options.length > 0 && objSourceElement.options[0].text == 'None'){
		return false;
	}
	for (var i = 0; i < objSourceElement.length; i++){
		if (objSourceElement.options[i].selected){
			var intTargetLen = objTargetElement.length++;
			objTargetElement.options[intTargetLen].text = objSourceElement.options[i].text;
			objTargetElement.options[intTargetLen].value = objSourceElement.options[i].value;
			
		}else{			
			var objTempValues = new Object();
			objTempValues.text = objSourceElement.options[i].text;
			objTempValues.value = objSourceElement.options[i].value;
			aryTempSourceOptions[x] = objTempValues;
			x++;
		}
	}
	objSourceElement.length = aryTempSourceOptions.length;	
	for (var i = 0; i < aryTempSourceOptions.length; i++){
		objSourceElement.options[i].text = aryTempSourceOptions[i].text;
		objSourceElement.options[i].value = aryTempSourceOptions[i].value;
		objSourceElement.options[i].selected = false;
	}
	if(objSourceElement.options.length == 0){
		objSourceElement.options.length = 1;
		objSourceElement.options[0].text = 'None';
		objSourceElement.options[0].selected = false;
	}
}

function listbox_selectall(listID, isSelect) {
        var listbox = document.getElementById(listID);
        for(var count=0; count < listbox.options.length; count++) {
            listbox.options[count].selected = isSelect;
    }
}
</script>
{/literal}
{include file='mastersleft.tpl'}	
<div id="main">
<div class="container-fluid">
<div class="page-header">
	<div class="pull-left">
		<h1>View Material</h1>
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
			<a href="MaterialView.php">View Material</a>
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
									<i class="glyphicon-pen"></i>View Material</h3>
							</div>
							<div class="box-content">
                               <form action="#" name="AddMaterial"  id="AddMaterial" method="POST" class='form-vertical form-validate'>
								<input type="hidden" name="hdAction" id="hdAction" placeholder="" class="form-control">
								<input type="hidden" name="checkVal" id="checkVal" placeholder="" class="form-control">                     
								
								<div class="row">
								   
								   <div class="col-sm-3">
											<div class="form-group">
												<label for="textfield" class="control-label">Supplier / Customer Name:</label>
												<input type="text" name="supplier_customer_name" id="supplier_customer_name" placeholder="Supplier / Customer Name" value="{if $MatEdit.0.customer_name neq ''}{$MatEdit.0.customer_name}{/if}" class="form-control" readonly="readonly">
											</div>
										</div>
										
										<div class="col-sm-3">
											<div class="form-group">
												<label for="textfield" class="control-label">Part Name:</label>
												<input type="text" name="part_name" id="part_name" placeholder="Part Name" value="{if $MatEdit.0.m_name neq ''}{$MatEdit.0.m_name}{/if}" class="form-control" readonly="readonly">
											</div>
										</div>
									
									
									
										<div class="col-sm-3">
											<div class="form-group">
												<label for="textfield" class="control-label">Customer Part No:</label>
												<input type="text" name="customer_part_no" id="customer_part_no" value="{if $MatEdit.0.customer_part_code neq ''}{$MatEdit.0.customer_part_code}{/if}" placeholder="Customer Part No" class="form-control" readonly="readonly">
											</div>
										</div>										
									<div class="col-sm-3">
											<div class="form-group">
												<label for="textfield" class="control-label">End Customer Part Code:</label>
												<input type="text" name="endcustomer_part_no" id="endcustomer_part_no" value="{if $MatEdit.0.end_customer_part_code neq ''}{$MatEdit.0.end_customer_part_code}{/if}" placeholder="End Customer Part Code" class="form-control" readonly="readonly">
											</div>
										</div>
										
									</div>
									
									<div class="row">
									<div class="col-sm-3">
											<div class="form-group">
												<label for="textfield" class="control-label">Material Description:</label>
												<input type="text" name="mat_desc" id="mat_desc" placeholder="Material Description" value="{if $MatEdit.0.description neq ''}{$MatEdit.0.description}{/if}" class="form-control" readonly="readonly">
											</div>
										</div>
										
										<div class="col-sm-3">
											<div class="form-group">
												<label for="textfield" class="control-label">Material Weight (Kg):</label>
												<input type="text" name="m_weight" id="m_weight" value="{if $MatEdit.0.m_weight neq ''}{$MatEdit.0.m_weight}{/if}" placeholder="Material Weight (Kg)" class="form-control" readonly="readonly">
											</div>
										</div>
										
									
									
									<div class="col-sm-3">
											<div class="form-group">
												<label for="textfield" class="control-label">Material Depth:</label>
												<input type="text" name="m_depth" id="m_depth" placeholder="Material Depth" value="{if $MatEdit.0.m_depth neq ''}{$MatEdit.0.m_depth}{/if}" class="form-control" readonly="readonly">
											</div>
										</div>
										<div class="col-sm-3">
											<div class="form-group">
												<label for="textfield" class="control-label">Material Height:</label>
												<input type="text" name="m_height" id="m_height" placeholder="Material Height" value="{if $MatEdit.0.m_height neq ''}{$MatEdit.0.m_height}{/if}"  class="form-control" readonly="readonly">
											</div>
										</div>
									</div>
									
									
									<div class="row">
									<div class="col-sm-3">
											<div class="form-group">
												<label for="textfield" class="control-label">Material Width:</label>
												<input type="text" name="m_width" id="m_width" placeholder="Material Width" value="{if $MatEdit.0.m_width neq ''}{$MatEdit.0.m_width}{/if}" class="form-control" readonly="readonly">
											</div>
										</div>
										<div class="col-sm-3">
											<div class="form-group">
												<label for="textfield" class="control-label">Material Price:</label>
												<input type="text" name="mat_price" id="mat_price" placeholder="Material Price" value="{if $MatEdit.0.purchased_price neq ''}{$MatEdit.0.purchased_price}{/if}" class="form-control" readonly="readonly">
											</div>
										</div>
										
											<div class="col-sm-3">
											<div class="form-group">
												<label for="textfield" class="control-label">Material Selling Price:</label>
												<input type="text" name="mat_sell_price" id="mat_sell_price" value="{if $MatEdit.0.mrp_price neq ''}{$MatEdit.0.mrp_price}{/if}" placeholder="Material Selling Price" class="form-control" readonly="readonly">
											</div>
										</div>
									<div class="col-sm-3">
											<div class="form-group">
												<label for="textfield" class="control-label">Material Batch Quantity:</label>
												<input type="text" name="moq" id="moq" placeholder="Material MoQ" value="{if $MatEdit.0.moq neq ''}{$MatEdit.0.moq}{/if}" class="form-control" readonly="readonly">
											</div>
										</div>
										</div>
										
										<div class="row">
										<div class="col-sm-3">
											<div class="form-group">
												<label for="textfield" class="control-label">HSN /SAC Code:</label>
												<input type="text" name="hsncode" id="hsncode" placeholder="HSN Code" value="{if $MatEdit.0.hsncode neq ''}{$MatEdit.0.hsncode}{/if}" class="form-control" readonly="readonly">
											</div>
										</div>
										<div class="col-sm-3">
											<div class="form-group">
												<label for="textfield" class="control-label">UOM:</label>
											<input type="text" name="uom" id="uom" placeholder="UOM" value="{if $MatEdit.0.uom neq ''}{$MatEdit.0.uom}{/if}" class="form-control" readonly="readonly">
										</div>
										</div>
										<div class="col-sm-3">
											<div class="form-group">
												<label for="inward_container_type" class="control-label">Inward Container Type:</label>
												<select name="inward_container_name" id="inward_container_name" class="form-control" disabled="true">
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
										</div>
										<div class="col-sm-3">
											<div class="form-group">
												<label for="outward_container_type" class="control-label">Outward Container Type:</label>
												<select name="outward_container_name" id="outward_container_name" class="form-control" disabled="true">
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
										</div>
										<div class="col-sm-3">
											<div class="form-group">
												<label for="gst_per" class="control-label">GST %:</label>
												<input type="text" readonly name="gst_per" id="gst_per" placeholder="eg. 18" value="{if $MatEdit.0.gst_per neq ''}{$MatEdit.0.gst_per}{/if}" class="form-control">
											</div>
										</div>
										
										<div class="col-sm-3">
											<div class="form-group">
												<label for="gst_per" class="control-label">Created / Modified By :</label>
												<input type="text" readonly name="created_by" id="created_by" placeholder="eg. 18" value="{if $MatEdit.0.created_by neq ''}{$MatEdit.0.created_by}{/if}" class="form-control">
											</div>
										</div>
										
										<div class="col-sm-3">
											<div class="form-group">
												<label for="gst_per" class="control-label">Date Time :</label>
												<input type="text" readonly name="datetime" id="datetime" placeholder="eg. 18" value="{if $MatEdit.0.r_timestamp neq ''}{$MatEdit.0.r_timestamp}{/if}" class="form-control">
											</div>
										</div>
									<!--	<div class="col-sm-3">
											<div class="check-line" style="margin-top:30px;">
													{if $MatEdit.0.isActive neq ''}
														{if $MatEdit.0.isActive neq '1'}
														<input type="checkbox" id="isActive" name="isActive" class='icheck-me' data-skin="square" data-color="blue">
														{else}
														<input type="checkbox" id="isActive" name="isActive" class='icheck-me' data-skin="square" data-color="blue" checked="checked">
														{/if}
													{else}
													<input type="checkbox" id="isActive" name="isActive" class='icheck-me' data-skin="square" data-color="blue" checked="checked">
													{/if}
													<label class='inline' for="c5">Is Active</label>
													
												</div>
											</div>
											</div>-->
										
									</div>
									{if $smarty.session.USER_GROUP neq "Warehouse User" && $smarty.session.USER_GROUP neq "Warehouse Admin"}
									<div class="row">
									<div class="form-group" align="center">
										<label for="textfield" class="control-label col-sm-6"><h3>Customers List </h3></label>
										<label for="textfield" class="control-label col-sm-6"><h3>Linked Customers </h3></label>
										<br /><br /><br />
									  {if $MatEdit.0.customer_part_code neq ""}
                                  <div class="col-md-5">
								<select class="form-control input-lg" multiple="multiple" name="exam16[]" id="exam16" size="15" value="{$exam16}" autocomplete="Off" tabindex="4" onblur="ValidateFields1('exam16');" style="font-size: 12px;">
													{foreach from=$customerList item=ListDet}
														<option value="{$ListDet.customer_id}">{$ListDet.customer_name}</option>	
													{/foreach}
                                            </select>
											</div>
                                            {else}
                                            <div class="col-md-5">
					<select class="form-control input-lg" multiple="multiple" name="exam16[]" id="exam16" size="15" value="{$exam16}" autocomplete="Off" tabindex="4" onblur="ValidateFields1('exam16');" style="font-size: 12px;">
													{foreach from=$customerList item=ListDet1}
														<option value="{$ListDet1.customer_id}">{$ListDet1.customer_name}</option>	
													{/foreach}
                                            </select>
											</div>
                                            {/if}
                                            <div class="col-sm-2 top-buffer" ><center>
											<br /><br /><br /><br /><br /><br />
											<input type="button" class="btn btn-sm btn-create m-t-n-xs" name="add" value=">>" onClick="moveOptionLeftToRight(this.form.exam16,this.form.dexam16)" id="roleadd" autocomplete="Off" ><br><br>
   				                                   <input type="button" class="btn btn-sm btn-create m-t-n-xs" name="remove" value="<<" onClick="moveOptionRightToLeft(this.form.dexam16, this.form.exam16)" id="roleremove" autocomplete="Off" >
											</center></div>
                                            
                                             {if $$MatEdit.0.customer_part_code neq ""}
                                             <div class="col-sm-5">
		<select class="form-control input-lg" multiple="multiple" name="dexam16[]" id="dexam16" size="15" value="{$dexam16}" autocomplete="Off" tabindex="5" style="font-size: 12px;">
                                                    {foreach from=$Mapping item=ListDet2}
													<option value="{$ListDet2.customer_id}">{$ListDet2.customer_name}</option>	
													{/foreach}
                                              </select>
											 </div>
                                             {else}
                                             <div class="col-sm-5">
		<select class="form-control input-lg" multiple="multiple" name="dexam16[]" id="dexam16" size="15" value="{$dexam16}" autocomplete="Off" tabindex="5" style="font-size: 12px;">
                                              </select>
											 </div>
                                             {/if}

									</div>
									</div>
									<br /><br />
											{/if}
								</form>
							</div>
							</div>
							{if $smarty.session.USER_GROUP neq "Warehouse User" && $smarty.session.USER_GROUP neq "Warehouse Admin"}
							<div class="row">
										<div class="col-sm-12" align="center">
											
												<button type="button" id="add" class="btn btn-success">Map Customers</button>
												<button type="button" id="cancel" onclick="goBack();" class="btn btn-danger">Cancel</button>	
											
										</div>
									</div>
							{/if}
						</div>
					</div>
				</div>
</div>
</div></div>