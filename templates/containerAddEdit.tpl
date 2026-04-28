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
				var isActive = document.getElementById("isActive").checked;
				if (isActive == false) 
				{
				document.getElementById('checkVal').value='0';
				}
				else
				{
				document.getElementById('checkVal').value='1';
				}
				var fields=["container_type","container_name","length", "breadth", "height", "sqft"];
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
              FormName= document.AddContainer;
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
<div class="container-fluid" id="content">	
{include file='mastersleft.tpl'}
<div id="main">
<div class="container-fluid">
<div class="page-header">
	<div class="pull-left">
		<h1>{if $smarty.get.container_id eq ''} Create Container {else if $smarty.get.container_id neq ''} Edit Container{/if} </h1>
	</div>
	<div class="pull-right">
		
		<ul class="stats">
			<li class='satgreen'>
				<i class="fa fa-money"></i>

				<div class="details">
					<span class="big">$324,12</span>
					<span>Balance</span>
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
			<a href="containerAddEdit.php">{if $smarty.get.container_id eq ''} Create Container {else if $smarty.get.container_id neq ''} Edit Container{/if} </a>
		</li>
	</ul>
	<div class="close-bread">
		<a href="#">
			<i class="fa fa-times"></i>
		</a>
	</div>
</div>
<br />
<div class="pull-right">
<div class="btn-group" >
		<a href="containerList.php" class="btn btn-lightgrey dropdown-toggle btn--icon">
		<i class="glyphicon-list"></i> &nbsp;&nbsp;List Container</a>
</div>
</div>

         <div class="row">
					<div class="col-sm-12">
						<div class="box box-color box-bordered">
							<div class="box-title">
								<h3>
						<i class="glyphicon-pen"></i>{if $smarty.get.container_id eq ''}Create a New Container {else if $smarty.get.container_id neq ''} Edit Container{/if} </h3>
							</div>
							<div class="box-content">
								<form action="#" name="AddContainer"  id="AddContainer" method="POST" class='form-vertical form-validate'>
								<input type="hidden" name="hdAction" id="hdAction" placeholder="" class="form-control">
								<input type="hidden" name="checkVal" id="checkVal" placeholder="" class="form-control">
                                   <div class="row">
								   
								   
								   <div class="col-sm-3">
											<div class="form-group">
												<label for="textfield" class="control-label">Container Type:</label>
												<select name="container_type" id="container_type" class="form-control">
												{if $PatEdit.0.container_type neq ''}
													{if $PatEdit.0.container_type eq 'Inward'}
													<option value="Inward" selected="selected">Inward</option>
													<option value="Outward">Outward</option>
													{else}
													<option value="Inward">Inward</option>
													<option value="Outward" selected="selected">Outward</option>
													{/if}
												{else}
													<option value="0" selected="selected">---- Select ----</option>
													<option value="Inward">Inward</option>
													<option value="Outward">Outward</option>
												{/if}
												</select>
											</div>
										</div>
								
										
										<div class="col-sm-3">
											<div class="form-group">
												<label for="container_name" class="control-label">Container Name:</label>
												<input type="text" autocomplete="off" name="container_name" id="container_name"  placeholder="Container Name" value="{if $PatEdit.0.container_name neq ''}{$PatEdit.0.container_name}{/if}" class="form-control">
											</div>
										</div>
									
									
									
									<div class="col-sm-3">
											<div class="form-group">
												<label for="Length" class="control-label">Length:</label>
												<input type="text" autocomplete="off" name="length" id="length" placeholder="Length" onkeyup="numericFilter(this)" value="{if $PatEdit.0.length neq ''}{$PatEdit.0.length}{/if}" class="form-control">
											</div>
										</div>
										
										<div class="col-sm-3">
											<div class="form-group">
												<label for="breadth" class="control-label">Breadth:</label>
												<input type="text" name="breadth" autocomplete="off" id="breadth" onkeyup="numericFilter(this)" value="{if $PatEdit.0.breadth neq ''}{$PatEdit.0.breadth}{/if}" placeholder="Breadth" class="form-control">
											</div>
										</div>
										</div>
									
									<div class="row">
									<div class="col-sm-3">
											<div class="form-group">
												<label for="height" class="control-label">Height:</label>
												<input type="text" name="height"  autocomplete="off" id="height" placeholder="Height" onkeyup="numericFilter(this)" value="{if $PatEdit.0.height neq ''}{$PatEdit.0.height}{/if}" class="form-control">
											</div>
										</div>
										<div class="col-sm-3">
											<div class="form-group">
												<label for="sqft" class="control-label">Sqft:</label>
												<input type="text" name="sqft" autocomplete="off" id="sqft" placeholder="sqft" onkeyup="numericFilter(this)" value="{if $PatEdit.0.sqft neq ''}{$PatEdit.0.sqft}{/if}"  class="form-control">
											</div>
										</div>
								
								<div class="col-sm-3">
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
