<?php /* Smarty version 2.6.25, created on 2022-10-27 15:07:26
         compiled from partCrateLineAddEdit.tpl */ ?>
<?php require_once(SMARTY_CORE_DIR . 'core.load_plugins.php');
smarty_core_load_plugins(array('plugins' => array(array('modifier', 'date_format', 'partCrateLineAddEdit.tpl', 128, false),)), $this); ?>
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
<?php echo '	
<script type="text/javascript">
$(document).ready(function() {
$("#partCrateadd").click(function(){
				//alert("Yes hiiiiiiiiii");
				var isActive = document.getElementById("isActive").checked;
					if (isActive == false) 
					{
					document.getElementById(\'checkVal\').value=\'0\';
					}
					else
					{
					document.getElementById(\'checkVal\').value=\'1\';
					}
				var fields=["part_code","crate_name","line_no"];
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
					alert("Please select the Part Code");
					document.getElementById(fields[i]).focus();
					document.getElementById(fields[i]).style.borderColor="red";	
					return false;
					}
					}
				if(i==1)
					{
					if(current_iteration==0)
					{
					alert("Please select the Crate Name");
					document.getElementById(fields[i]).focus();
					document.getElementById(fields[i]).style.borderColor="red";	
					return false;
					}
					}		
					if(i==2)
					{
					if(current_iteration==0)
					{
					alert("Please select the Line No");
					document.getElementById(fields[i]).focus();
					document.getElementById(fields[i]).style.borderColor="red";	
					return false;
					}
					}				
				}
			  //alert("hiiiiiiiiii");				
              FormName= document.PartCrateaddEdit;
  			  FormName.method= "POST";
              FormName.submit();	
			 });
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
'; ?>

<?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => 'mastersleft.tpl', 'smarty_include_vars' => array()));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?>
<div id="main">
<div class="container-fluid">
<div class="page-header">
	<div class="pull-left">
		<h1><?php if ($this->_supers['get']['partCode'] == ''): ?> Create Part &amp; Crate Mapping <?php else: ?> Edit Create Part &amp; Crate <?php endif; ?></h1>
	</div>
	<div class="pull-right">
		
		<ul class="stats">
			<!--<li class='satgreen'>
				<i class="fa fa-money"></i>

				<div class="details">
					<span class="big">12</span>
					<span>Users</span>
				</div>
			</li> -->
			<li class='lightred'>
				<i class="fa fa-calendar"></i>

				<div class="details">
					<span class="big"><?php echo ((is_array($_tmp=time())) ? $this->_run_mod_handler('date_format', true, $_tmp, '%B %e, %Y') : smarty_modifier_date_format($_tmp, '%B %e, %Y')); ?>
</span>
					<span><?php echo ((is_array($_tmp=time())) ? $this->_run_mod_handler('date_format', true, $_tmp, '%H:%M') : smarty_modifier_date_format($_tmp, '%H:%M')); ?>
</span>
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
			<a href="#"><?php if ($this->_supers['get']['partCode'] == ''): ?> Create Part &amp; Crate Line Mapping <?php else: ?> Edit Create Part &amp; Crate Line <?php endif; ?></a>
		</li>
	</ul>
	<div class="close-bread">
		<a href="#">
			<i class="fa fa-times"></i>
		</a>
	</div>
</div>
<br />
	<?php if ($this->_tpl_vars['SuccessMessage'] != ""): ?>
			<div class="alert alert-success alert-dismissible">
			<i class="icon fa fa-check"></i>
			<?php echo $this->_tpl_vars['SuccessMessage']; ?>

			</div>
		 <?php endif; ?>
		  <?php if ($this->_tpl_vars['ErrorMessage'] != ""): ?>
			<div class="isa_error">
			<i class="fa fa-check"></i>
			<?php echo $this->_tpl_vars['ErrorMessage']; ?>
		 
			</div>
		 <?php endif; ?>
<div class="pull-right">
<div class="btn-group" >
		<a href="partCrateLineMappingList.php" class="btn btn-lightgrey dropdown-toggle btn--icon">
		<i class="glyphicon-list"></i> &nbsp;&nbsp;Part &amp; Crate Line Mapping List</a>
</div>
</div>
<div class="row">
					<div class="col-sm-12">
						<div class="box box-color box-bordered">
							<div class="box-title">
								<h3>
									<i class="glyphicon-pen"></i>
									<?php if ($this->_supers['get']['partCode'] == ''): ?> Create Part &amp; Crate Mapping <?php else: ?> Edit Create Part &amp; Crate <?php endif; ?>
							</div>
							<div class="box-content nopadding">
								<div class="tab-content padding tab-content-inline tab-content-bottom">
										<form action="#" class="form-vertical"  name="PartCrateaddEdit" id="PartCrateaddEdit" method="post" autocomplete='off'>
								<input type="hidden" name="checkVal" id="checkVal" value="" />
								<input type="hidden" name="hdAction" id="hdAction" value="" />
								<div class="row">
								<div class="col-sm-6">
												<div class="form-group">
												<label for="textfield" class="control-label">Part Code:</label>&nbsp;<font class="error" color="#f56954"><b>*</b>&nbsp;</font>
												<select name="part_code" id="part_code" class="chosen-select form-control ">
												<?php if ($this->_tpl_vars['PartCrateLineEdit']['0']['part_code'] == ''): ?>
												<option value="0" selected="selected">---- Part Code----</option>
												<?php $_from = $this->_tpl_vars['PartCodeList']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }if (count($_from)):
    foreach ($_from as $this->_tpl_vars['PCList']):
?> 
												<option value="<?php echo $this->_tpl_vars['PCList']['part_code']; ?>
"><?php echo $this->_tpl_vars['PCList']['part_code']; ?>
</option>
												<?php endforeach; endif; unset($_from); ?> 
												<?php else: ?>
												<?php $_from = $this->_tpl_vars['PartCodeList']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }if (count($_from)):
    foreach ($_from as $this->_tpl_vars['PCList']):
?> 
													<?php if ($this->_tpl_vars['PartCrateLineEdit']['0']['part_code'] == $this->_tpl_vars['PCList']['part_code']): ?>
													<option value="<?php echo $this->_tpl_vars['PCList']['part_code']; ?>
" selected="selected"><?php echo $this->_tpl_vars['PCList']['part_code']; ?>
</option>
													<?php else: ?>
													<option value="<?php echo $this->_tpl_vars['PCList']['part_code']; ?>
"><?php echo $this->_tpl_vars['PCList']['part_code']; ?>
</option>
													<?php endif; ?>
												<?php endforeach; endif; unset($_from); ?>	
												<?php endif; ?>
											</select>
											</div>
											</div>
											<div class="col-sm-6">
												<div class="form-group">
												<label for="textfield" class="control-label">Crate Name:</label>&nbsp;<font class="error" color="#f56954"><b>*</b>&nbsp;</font>
												<select name="crate_name" id="crate_name" class="chosen-select form-control " onchange="getEmployeeDetails(this.value);">
												<?php if ($this->_tpl_vars['PartCrateLineEdit']['0']['crate_name'] == ''): ?>
												<option value="0" selected="selected">---- Crate Name----</option>
												<?php $_from = $this->_tpl_vars['crateNameList']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }if (count($_from)):
    foreach ($_from as $this->_tpl_vars['CNList']):
?> 
												<option value="<?php echo $this->_tpl_vars['CNList']['crate_name']; ?>
"><?php echo $this->_tpl_vars['CNList']['crate_name']; ?>
</option>
												<?php endforeach; endif; unset($_from); ?> 
												<?php else: ?>
												<?php $_from = $this->_tpl_vars['crateNameList']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }if (count($_from)):
    foreach ($_from as $this->_tpl_vars['CNList']):
?> 
													<?php if ($this->_tpl_vars['PartCrateLineEdit']['0']['crate_name'] == $this->_tpl_vars['CNList']['crate_name']): ?>
													<option value="<?php echo $this->_tpl_vars['CNList']['crate_name']; ?>
" selected="selected"><?php echo $this->_tpl_vars['CNList']['crate_name']; ?>
</option>
													<?php else: ?>
													<option value="<?php echo $this->_tpl_vars['CNList']['crate_name']; ?>
"><?php echo $this->_tpl_vars['CNList']['crate_name']; ?>
</option>
													<?php endif; ?>
												<?php endforeach; endif; unset($_from); ?>	
												<?php endif; ?>
											</select>
											</div>
											</div>
											<div class="col-sm-6">
												<div class="form-group">
												<label for="textfield" class="control-label">Line no:</label>&nbsp;<font class="error" color="#f56954"><b>*</b>&nbsp;</font>
												<select name="line_no" id="line_no" class="chosen-select form-control " onchange="getEmployeeDetails(this.value);">
												<?php if ($this->_tpl_vars['PartCrateLineEdit']['0']['line_no'] == ''): ?>
												<option value="0" selected="selected">---- Line No----</option>
												<?php $_from = $this->_tpl_vars['LineNameList']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }if (count($_from)):
    foreach ($_from as $this->_tpl_vars['LNList']):
?> 
												<option value="<?php echo $this->_tpl_vars['LNList']['line_no']; ?>
"><?php echo $this->_tpl_vars['LNList']['line_no']; ?>
</option>
												<?php endforeach; endif; unset($_from); ?> 
												<?php else: ?>
												<?php $_from = $this->_tpl_vars['LineNameList']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }if (count($_from)):
    foreach ($_from as $this->_tpl_vars['LNList']):
?> 
													<?php if ($this->_tpl_vars['PartCrateLineEdit']['0']['line_no'] == $this->_tpl_vars['LNList']['line_no']): ?>
													<option value="<?php echo $this->_tpl_vars['LNList']['line_no']; ?>
" selected="selected"><?php echo $this->_tpl_vars['LNList']['line_no']; ?>
</option>
													<?php else: ?>
													<option value="<?php echo $this->_tpl_vars['LNList']['line_no']; ?>
"><?php echo $this->_tpl_vars['LNList']['line_no']; ?>
</option>
													<?php endif; ?>
												<?php endforeach; endif; unset($_from); ?>	
												<?php endif; ?>
											</select>
											</div>
											</div>
											<!--<div class="col-sm-6">
													<div class="form-group">
														<label for="name" class="control-label">Volume Qty:</label>
														&nbsp;<font class="error" color="#f56954"><b>*</b>&nbsp;</font>
															<input type="text" name="volume_qty" id="volume_qty" class='form-control' value="<?php if ($this->_tpl_vars['PartCrateEdit']['0']['volume_qty'] != ''): ?><?php echo $this->_tpl_vars['PartCrateEdit']['0']['volume_qty']; ?>
<?php endif; ?>" placeholder="Volume Qty" onkeyup="numericFilter(this);">
													</div>
													</div>-->
													</div>
													
													
											<div class="col-sm-6">
											<div class="form-group">
											<label class="control-label"></label>
											<div class="checkbox">
											<?php if ($this->_tpl_vars['UserEdit']['0']['user_name'] != ''): ?>
											<?php if ($this->_tpl_vars['UserEdit']['0']['record_status'] == '1'): ?>
												<label>
													&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<input type="checkbox" name="isActive" id="isActive" checked="checked">Is Active
												</label>
											<?php else: ?>
											<label>
													&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<input type="checkbox" name="isActive" id="isActive" >Is Active
												</label>
											<?php endif; ?>
											<?php else: ?>
												<label>
													&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<input type="checkbox" name="isActive" id="isActive" checked="checked">Is Active
												</label>
											<?php endif; ?>
											</div>
											</div>
										</div>
													
													
													<div class="row">
													<div class="col-sm-6">
													&nbsp;
													</div>	
													<div class="col-sm-6">
													<div class="form-actions" align="center">
														<input type="button" id="partCrateadd" class='btn btn-success' value="Submit">
														<input type="button" id="back" class='btn btn-danger' value="Cancel">
													</div><br /><br />
										</div>
									</div>
									
										</form>
									</div>
							</div>
						</div>
					</div>
				
</div>
</div>
		
		
				