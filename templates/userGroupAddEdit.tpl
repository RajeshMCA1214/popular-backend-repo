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
				//alert("Hi");
				var isActive = document.getElementById("isActive").checked;
				if (isActive == false) 
				{
				document.getElementById('checkVal').value='0';
				}
				else
				{
				document.getElementById('checkVal').value='1';
				}
				var fields=["group_name"];
				for(i=0;i<fields.length;i++)
				{
				current_iteration = document.getElementById(fields[i]).value;
				document.getElementById(fields[i]).style.borderColor="";
					//alert(current_iteration);
						if(current_iteration=="" || current_iteration=="0")
						{			
						document.getElementById(fields[i]).focus();
						document.getElementById(fields[i]).style.borderColor="red";									
						return false;
						}
				
					if(i==0)
					{
					if(current_iteration.length==0)
					{
					document.getElementById(fields[i]).focus();
					document.getElementById(fields[i]).style.borderColor="red";	
					alert("Please Enter the Group Name");
					return false;
					}
					}	
							
					
				}	
				
				listbox_selectall('dexam16', true);
		//	alert("YEs");
              FormName= document.userGroupReg;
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
{include file='userGroupleft.tpl'}
<div id="main">
<div class="container-fluid">
<div class="page-header">
	<div class="pull-left">
		<h1>{if $smarty.get.groupId eq ''}  Create User Group{else if $smarty.get.groupId neq ''} Edit User Group{/if}</h1>
	</div>
	<div class="pull-right">
		
		<ul class="stats">
			{* <li class='satgreen'>
				<i class="fa fa-money"></i>

				<div class="details">
					<span class="big">$324,12</span>
					<span>Balance</span>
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
			<a href="tiles.php">Home</a>
			<i class="fa fa-angle-right"></i>
		</li>
		<li>
			<a href="dashboard.php">Dashboard</a>
			<i class="fa fa-angle-right"></i>
		</li>
		<li>
			<a href="warehouseAddEdit.php">{if $smarty.get.groupId eq ''}  Create User Group{else if $smarty.get.groupId neq ''} Edit User Group{/if}</a>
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
		<a href="userGroupList.php" class="btn btn-lightgrey dropdown-toggle btn--icon">
		<i class="glyphicon-list"></i> &nbsp;&nbsp;List User Group</a>
</div>
</div>

<div class="row">
					<div class="col-sm-12">
                               <div class="box box-color box-small box-bordered">
 							<div class="box-title">
								<h3>
									<i class="glyphicon-pen"></i>{if $smarty.get.groupId eq ''}  Create User Group{else if $smarty.get.groupId neq ''} Edit User Group{/if}</h3>
							</div>
							<div class="box-content">
						
								<form  role="form" name="userGroupReg" id="userGroupReg" method="post">
									<input type="hidden" name="checkVal" id="checkVal" value="" />
									<input type="hidden" name="hdAction" id="hdAction">
               						<input type="hidden" id="group" name="group" value="{$ListEditView.0.slNo}" />
									
             								 <input id="created_by" name="created_by" class="form-control" type="hidden" value="{$smarty.session.UserName}" readonly="true" tabindex="5">
									<div class="row">
										<div class="col-sm-6">
											<div class="form-group">
												<label for="textfield" class="control-label">User Group Name:</label>
												<input type="text" name="group_name" id="group_name" placeholder="e.g. Warehouse Admin" value="{$UserGroupEdit.0.group_name}" class="form-control" style="width:350px;">
											</div>
										</div>
										
										
										</div>
										
									
									<div class="row">
									<div class="form-group" align="center">
										<label for="textfield" class="control-label col-sm-6"><h3>Roles & Menus List </h3></label>
										<label for="textfield" class="control-label col-sm-6"><h3>Assined Roles & Menus </h3></label>
										<br /><br /><br />
									  {if $UserGroupEdit.0.group_id neq ""}
                                  <div class="col-md-5">
								<select class="form-control input-lg" multiple="multiple" name="exam16[]" id="exam16" size="15" value="{$exam16}" autocomplete="Off" tabindex="4" onblur="ValidateFields1('exam16');">
													{foreach from=$uRoleList item=ListDet}
														<option value="{$ListDet.slNo}">{$ListDet.menuName}</option>	
													{/foreach}
                                            </select>
											</div>
                                            {else}
                                            <div class="col-md-5">
					<select class="form-control input-lg" multiple="multiple" name="exam16[]" id="exam16" size="15" value="{$exam16}" autocomplete="Off" tabindex="4" onblur="ValidateFields1('exam16');">
													{foreach from=$RoleList item=ListDet1}
														<option value="{$ListDet1.slNo}">{$ListDet1.menuName}</option>	
													{/foreach}
                                            </select>
											</div>
                                            {/if}
                                            <div class="col-sm-2 top-buffer" ><center>
											<br /><br /><br /><br /><br /><br />
											<input type="button" class="btn btn-sm btn-create m-t-n-xs" name="add" value=">>" onClick="moveOptionLeftToRight(this.form.exam16,this.form.dexam16)" id="roleadd" autocomplete="Off" ><br><br>
   				                                   <input type="button" class="btn btn-sm btn-create m-t-n-xs" name="remove" value="<<" onClick="moveOptionRightToLeft(this.form.dexam16, this.form.exam16)" id="roleremove" autocomplete="Off" >
											</center></div>
                                            
                                             {if $UserGroupEdit.0.group_id neq ""}
                                             <div class="col-sm-5">
		<select class="form-control input-lg" multiple="multiple" name="dexam16[]" id="dexam16" size="15" value="{$dexam16}" autocomplete="Off" tabindex="5" onblur="ValidateFields1('dexam16');">
                                                    {foreach from=$groupMapping item=ListDet2}
													<option value="{$ListDet2.slNo}">{$ListDet2.menuName}</option>	
													{/foreach}
                                              </select>
											 </div>
                                             {else}
                                             <div class="col-sm-5">
		<select class="form-control input-lg" multiple="multiple" name="dexam16[]" id="dexam16" size="15" value="{$dexam16}" autocomplete="Off" tabindex="5" onblur="ValidateFields1('dexam16');">
                                              </select>
											 </div>
                                             {/if}

									</div>
									</div>
									<div class="col-sm-6">
											<div class="form-group">
											<label class="control-label"></label>
											<div class="checkbox">
											{if $UserGroupEdit.0.group_name neq ''}
											{if $UserGroupEdit.0.record_status eq '1'}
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
									<br /><br />
									<div><br /><br /></div>
									<div class="row">
										<div class="col-sm-12" align="center">
											
												<button type="button" id="add" class="btn btn-success">{if $smarty.get.groupId eq ''}  Create User Group{else if $smarty.get.groupId neq ''} Edit User Group{/if}</button>
												<button type="button" id="cancel" onclick="goBack();" class="btn btn-danger">Cancel</button>	
											
										</div>
									</div>
									
								</form>
											
											<div class="form-group">&nbsp;</div>											
											<div class="form-group">&nbsp;</div>
											<div class="form-group">&nbsp;</div>

							</div>
							
							</div>
					</div>
				</div>
</div>
</div></div>