{include file='mastersleft.tpl'}
	<!-- icheck -->
	<link rel="stylesheet" href="css/plugins/icheck/all.css">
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
	<!--[if lte IE 9]>
		<script src="js/plugins/placeholder/jquery.placeholder.min.js"></script>
		<script>
			$(document).ready(function() {
				$('input, textarea').placeholder();
			});
		</script>
	<![endif]-->
<script type="text/javascript">
 $(document).ready(function() {	
 
 $("#pincode").keyup(function(){
		 this.value = this.value.replace(/[^0-9\.]/g,'');
		 var pinlen = $("#pincode").val().length;
	//	 alert(pinlen);
 	if(pinlen > 6)
	{
		$("#pincode").val(
		function(index, value){
        return value.substr(0, value.length - 1);
		})
		$("#pinmodal").modal('show');
	}

});
/******************************************Pincode Validate Ends Here****************************************************/
/***************************************Form Submit Starts Here********************************************************/


$("#add").click(function(){
			//	alert("hiiiiiiiiii");
				var isActive = document.getElementById("isActive").checked;
				if (isActive == false) 
				{
				document.getElementById('checkVal').value='0';
				}
				else
				{
				document.getElementById('checkVal').value='1';
				}

    
				var fields=["warehouse_name","phone","mail_id","area","city","pincode","state"];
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
						
					if(i==1)
					{
					
					if(current_iteration.length<10)
					{
					document.getElementById(fields[i]).focus();
					document.getElementById(fields[i]).style.borderColor="red";	
					alert("Please Check Phone Number");
					return false;
					}
					}
					if(i==5)
					{
						if(current_iteration.length<=5)
						{
						document.getElementById(fields[i]).focus();
						document.getElementById(fields[i]).style.borderColor="red";	
						alert("Please check the pincode");
						return false;
						}
						if(current_iteration.length>6)
						{
						document.getElementById(fields[i]).focus();
						document.getElementById(fields[i]).style.borderColor="red";	
						alert("Please check the pincode");
						return false;
						}
					}
					if(i==6)
					{
					if(current_iteration.length==0)
					{
					document.getElementById(fields[i]).focus();
					document.getElementById(fields[i]).style.borderColor="red";	
					alert("Please select the state");
					return false;
					}
					}
				}				
              FormName= document.warehouseForm;
  			  FormName.method= "POST";
              FormName.submit(); 
			                 });
/***********************************************Form Submit End******************************************************************/							 

 });
function ValidateEmail(inputText)  
{  
var mailformat = /^\w+([\.-]?\w+)*@\w+([\.-]?\w+)*(\.\w{2,3})+$/;  
var inputText=document.getElementById('email');  
		if(inputText.value.match(mailformat))  
				{  
						document.form1.text1.focus();  
						return true;  
				}  
		else  
				{  
				alert("You have entered an invalid email address!");  
				document.form1.text1.focus();  
				return false;  
				}  
} 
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
	
function getPANGST(value)
{
var company_name= document.getElementById("company_name").value;
//var company_name=btoa(company_name);
var cnt_dtl_ary="";
if (company_name=="")
  {
  document.getElementById("pan_no").value="";
  document.getElementById("gst_no").value="";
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
	x=x.replace("|$|","");
	document.getElementById("hdn_add_dtls").value=x;
	var add_dtls_length=x.split("_").length;
	var add_dtls=x.split("_");
         document.getElementById("gst_no").value=add_dtls[0];
		 document.getElementById("pan_no").value=add_dtls[1];
 
	   }
	 else 
	   {
	   document.getElementById("company_name").innerHTML="<option value='0'>Please select Company Name</option>";	   
	   }  
    }
  }
xmlhttp.open("GET","ajax_pangst.php?company_name="+company_name,true);
xmlhttp.send();
}

</script>
{/literal}
<div id="pinmodal" class="modal fade" role="dialog">
		<div class="modal-dialog">
			<div class="modal-content">
				<div class="modal-header">
					<!--<button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>-->
					<h4 class="modal-title" id="myModalLabel">Pincode Error</h4>
				</div>
				<!-- /.modal-header -->
				<div class="modal-body">
					<p>
						Pincode length should be 6 digits !!!
					</p>
				</div>
				<!-- /.modal-body -->
				<div class="modal-footer">
					<button type="button" class="btn btn-primary" data-dismiss="modal">Okay</button>
				</div>
				<!-- /.modal-footer -->
			</div>
			<!-- /.modal-content -->
		</div>
		<!-- /.modal-dialog -->
	</div>
<div id="main">
<div class="container-fluid">
<div class="page-header">
	<div class="pull-left">
		<h1>{if $smarty.get.warehouse_id eq ''}Create Warehouse {else if $smarty.get.warehouse_id neq ''} Edit Warehouse {/if}</h1>
	</div>
	<div class="pull-right">
		
		<ul class="stats">
				<li class='satgreen'>
				<i class="fa fa-home"></i>

				<div class="details">
					<span class="big">{$warehouseCount.0.WCNT} Nos</span>
					<span>Warehouse</span>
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
			<a href="tiles.php">Home</a>
			<i class="fa fa-angle-right"></i>
		</li>
		<li>
			<a href="dashboard.php">Dashboard</a>
			<i class="fa fa-angle-right"></i>
		</li>
		<li>
			<a href="warehouseAddEdit.php">{if $smarty.get.warehouse_id eq ''}Create Warehouse {else if $smarty.get.warehouse_id neq ''} Edit Warehouse {/if}</a>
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
		<a href="warehouseList.php" class="btn btn-lightgrey dropdown-toggle btn--icon">
		<i class="glyphicon-list"></i> &nbsp;&nbsp;List Warehouse</a>
</div>
</div>

<div class="row">
					<div class="col-sm-12">
						<div class="box box-color box-bordered"> 
							<div class="box-title">
								<h3>
									<i class="glyphicon-pen"></i>{if $smarty.get.warehouse_id eq ''}Create a New Warehouse {else if $smarty.get.warehouse_id neq ''} Edit Warehouse {/if}</h3>
							</div>
							<div class="box-content"> 
								<form action="#" method="POST" name="warehouseForm" id="warehouseForm" class='form-vertical form-validate'>
								<input type="hidden" name="hdn_add_dtls" id="hdn_add_dtls" placeholder="hdn_add_dtls" class="form-control">
								<input type="hidden" name="hdAction" id="hdAction" placeholder="" class="form-control">
								<input type="hidden" name="checkVal" id="checkVal" placeholder="" class="form-control">
									<div class="row">
									
									<div class="col-sm-3">
											<div class="form-group">
												<label for="textfield" class="control-label">Company Name:</label>
												<select name="company_name" id="company_name" class="form-control" onchange="getPANGST(this);">
												{if $PageList2.0.company_code eq ''}
												<option value="#" selected="selected">---- Select ----</option>
												{foreach from=$CompList item=CList}
												<option value="{$CList.company_id}">{$CList.company_code}</option>
												{/foreach}
												{else if $PageList2.0.company_code neq ''}
												{foreach from=$CompList item=CList} 
													{if $PageList2.0.company_code eq  $CList.company_code}
													<option value="{$CList.company_id}" selected="selected">{$CList.company_code}</option>
													{else}
													<option value="{$CList.company_id}">{$CList.company_code}</option>
													{/if}
												{/foreach}
												{/if}
											</select>
											</div>
										</div>
										<div class="col-sm-3">
											<div class="form-group">
												<label for="textfield" class="control-label">Warehouse Name:</label>
												<input type="text" name="warehouse_name" id="warehouse_name" placeholder="Warehouse Name" value="{if $PageList2.0.warehouse_name neq ''}{$PageList2.0.warehouse_name}{/if}"  class="form-control">
											</div>
										</div>
									
										
									
								
									
									
									    <div class="col-sm-3">
											<div class="form-group">
												<label for="textfield" class="control-label">PAN NO:</label>
												<input type="text" name="pan_no" id="pan_no" placeholder="e.g. CTKPS3308E" value="{if $PageList2.0.pan_no neq ''}{$PageList2.0.pan_no}{/if}" maxlength="15"  data-rule-required="true" class="form-control">
											</div>
										</div>
										<div class="col-sm-3">
											<div class="form-group">
												<label for="textfield" class="control-label">GST NO:</label>
												<input type="text" name="gst_no" id="gst_no" placeholder="e.g. 33CTKPS3308E1ZS" value="{if $PageList2.0.gst_no neq ''}{$PageList2.0.gst_no}{/if}" maxlength="25"  data-rule-required="true" class="form-control">
											</div>
										</div>
										
									</div>
									
									<div class="row">
										
										
										<div class="col-sm-3">
											<div class="form-group">
												<label for="textfield" class="control-label">Email:</label>
												<input type="email" name="mail_id" id="mail_id" placeholder="e.g. warehouseadmin@gmail.com" value="{if $PageList2.0.mail_id neq ''}{$PageList2.0.mail_id}{/if}" maxlength="55"  onblur="ValidateEmail(this)" data-rule-required="true" class="form-control">
											</div>
										</div>
										<div class="col-sm-3">
											<div class="form-group">
												<label for="textarea" class="control-label">Address:</label>
												<textarea name="address"  id="address" placeholder="Address" data-rule-required="true" class="form-control">{if $PageList2.0.address neq ''}{$PageList2.0.address}{/if}</textarea>
											</div>
										</div>
									
										<div class="col-sm-3">
											<div class="form-group">
												<label for="textfield" class="control-label">Phone No:</label>
												<input type="text" name="phone" id="phone" placeholder="e.g. 044 24861019" maxlength="15" value="{if $PageList2.0.phone neq ''}{$PageList2.0.phone}{/if}"  onKeyUp="numericFilter(this);" data-rule-required="true" class="form-control">
											</div>
										</div>
										<div class="col-sm-3">
											<div class="form-group">
												<label for="textfield" class="control-label">Alternate Phone No:</label>
												<input type="text" name="phone2" id="phone2" placeholder="e.g. 044 24861019" value="{if $PageList2.0.phone2 neq ''}{$PageList2.0.phone2}{/if}" maxlength="15"  onKeyUp="numericFilter(this);" class="form-control">
											</div>
										</div>
									</div>
																	
									
											<div class="row">
										<div class="col-sm-3">
											<div class="form-group">
												<label for="textfield" class="control-label">Area:</label>
												<input type="text" name="area" id="area" placeholder="e.g. Anna Nagar" maxlength="25" value="{if $PageList2.0.area neq ''}{$PageList2.0.area}{/if}"  onKeyUp="textFilter(this);" data-rule-required="true" class="form-control">
											</div>
										</div>
										<div class="col-sm-3">
											<div class="form-group">
												<label for="textfield" class="control-label">City:</label>
												<input type="text" name="city" id="city" placeholder="e.g. Chennai" maxlength="25" value="{if $PageList2.0.city neq ''}{$PageList2.0.city}{/if}"  onKeyUp="textFilter(this);" data-rule-required="true" class="form-control">
											</div>
										</div>
									
										<div class="col-sm-3">
											<div class="form-group">
												<label for="textfield" class="control-label">Pincode:</label>
												<input type="text" name="pincode" id="pincode" placeholder="e.g. 600001" value="{if $PageList2.0.pincode neq ''}{$PageList2.0.pincode}{/if}" maxlength="6"  data-rule-required="true" class="form-control">
											</div>
										</div>
								
										<div class="col-sm-3">
											<div class="form-group">
												<label for="textfield" class="control-label">State:</label>
											 	
											<select name="state" id="state" class="form-control" data-rule-required="true"  class='chosen-select form-control'>
												<option value="#">---- Select State----</option>
												{if $PageList2.0.state eq ''}
												<option value="#" selected="selected">---- Select ----</option>
												{foreach from=$stateDet item=statelist}
												<option value="{$statelist.state_name}">{$statelist.state_name}</option>
												{/foreach}
												{else if $PageList2.0.state neq ''}
												{foreach from=$stateDet item=statelist}
													{if $PageList2.0.state eq $statelist.state_name}
													<option value="{$statelist.state_name}" selected="selected">{$statelist.state_name}</option>
													{else}
													<option value="{$statelist.state_name}">{$statelist.state_name}</option>
													{/if}
												{/foreach}
												{/if}
											</select>
						     				</div>
										</div>
									</div>	
						
						
						             <div class="row">
										<div class="col-sm-3">
											<div class="form-group">
												<label for="textfield" class="control-label">Zone:</label>
													<select name="zone" id="zone" class="form-control" data-rule-required="true">
													{if $PageList2.0.zone neq ''}
												<option value="0" selected="selected">---- Select Zone----</option>
												<option value="South">South</option>
												<option value="North">North</option>
												{else}
													{if $PageList2.0.zone eq 'South'}
													<option value="South" selected="selected">South</option>
													<option value="North" >North</option>
													{else if $PageList2.0.zone eq 'North'}
													<option value="south">South</option>
													<option value="North" selected="selected">North</option>
													{/if}
												{/if}
											</select>
											</div>
										</div>
										<div class="col-sm-3">
											<div class="form-group">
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
											</div>
										</div>
									</div>	
									
									
									<div class="row">
										<div class="col-sm-12">
											<div class="pull-right">
												<button type="button" id="add" class="btn btn-success">Submit</button>
												<button type="button" id="cancel" onclick="goBack();" class="btn btn-danger">Cancel</button>
											</div><br /><br />
										</div>
									</div>
									
								</form>
							</div></div>
						</div>
					</div>
				</div>

