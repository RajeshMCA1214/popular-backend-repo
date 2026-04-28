<?php /* Smarty version 2.6.25, created on 2022-10-27 15:05:48
         compiled from partAddEdit.tpl */ ?>
<?php require_once(SMARTY_CORE_DIR . 'core.load_plugins.php');
smarty_core_load_plugins(array('plugins' => array(array('modifier', 'date_format', 'partAddEdit.tpl', 108, false),)), $this); ?>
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
$("#add").click(function(){
			var isActive = document.getElementById("isActive").checked;
					if (isActive == false) 
					{
					document.getElementById(\'checkVal\').value=\'0\';
					}
					else
					{
					document.getElementById(\'checkVal\').value=\'1\';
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
		<h1><?php if ($this->_supers['get']['PartCode'] == ''): ?>Create Crate Master <?php else: ?> Edit Crate Master <?php endif; ?></h1>
	</div>
	<div class="pull-right">
		
		<ul class="stats">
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
			<a href="partcreateAddEdit.php"><?php if ($this->_supers['get']['PartCode'] == ''): ?>Create Crate Master <?php else: ?> Edit Crate Master <?php endif; ?></a>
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
									<?php if ($this->_supers['get']['PartCode'] == ''): ?>Create Crate Master <?php else: ?> Edit Crate Master <?php endif; ?>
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
															<input type="text" name="part_code" id="part_code" class='form-control' value="<?php if ($this->_tpl_vars['PartEdit']['0']['part_code'] != ''): ?><?php echo $this->_tpl_vars['PartEdit']['0']['part_code']; ?>
<?php endif; ?>" placeholder="Part Code">
													</div>
													</div>
													
													<div class="col-sm-6">
													<div class="form-group">
														<label for="name" class="control-label">Part Name:</label>
														&nbsp;<font class="error" color="#f56954"><b>*</b>&nbsp;</font>
															<input type="text" name="part_name" id="part_name" class='form-control' value="<?php if ($this->_tpl_vars['PartEdit']['0']['part_name'] != ''): ?><?php echo $this->_tpl_vars['PartEdit']['0']['part_name']; ?>
<?php endif; ?>" placeholder="Part Name">
													</div>
													</div>
													
													</div>
													<div class="row">
											<div class="col-sm-6">
													<div class="form-group">
														<label for="name" class="control-label">Description:</label>
															<input type="text" name="description" id="description" class='form-control' value="<?php if ($this->_tpl_vars['PartEdit']['0']['description'] != ''): ?><?php echo $this->_tpl_vars['PartEdit']['0']['description']; ?>
<?php endif; ?>" placeholder="Description">
													</div>
													</div>
													
													<div class="col-sm-6">
													<div class="form-group">
														<label for="name" class="control-label">Weight:</label>
															<input type="text" name="weight" id="weight" class='form-control' value="<?php if ($this->_tpl_vars['PartEdit']['0']['weight'] != ''): ?><?php echo $this->_tpl_vars['PartEdit']['0']['weight']; ?>
<?php endif; ?>" placeholder="Weight" onkeyup="numericFilter(this);">
													</div>
													</div>
													
													</div>
													<div class="row">
													<div class="col-sm-6">
													<div class="form-group">
														<label for="name" class="control-label">Length:</label>
															<input type="text" name="length" id="length" class='form-control' value="<?php if ($this->_tpl_vars['PartEdit']['0']['length'] != ''): ?><?php echo $this->_tpl_vars['PartEdit']['0']['length']; ?>
<?php endif; ?>" placeholder="Length" onkeyup="numericFilter(this);">
													</div>
													</div>
													
												
											<div class="col-sm-6">
													<div class="form-group">
														<label for="name" class="control-label">Breadth:</label>
															<input type="text" name="breadth" id="breadth" class='form-control' value="<?php if ($this->_tpl_vars['PartEdit']['0']['breadth'] != ''): ?><?php echo $this->_tpl_vars['PartEdit']['0']['breadth']; ?>
<?php endif; ?>" placeholder="Breadth" onkeyup="numericFilter(this);">
													</div>
													</div>
														</div>
													
													<div class="row">
											<div class="col-sm-6">
													<div class="form-group">
														<label for="name" class="control-label">Height:</label>
															<input type="text" name="height" id="height" class='form-control' value="<?php if ($this->_tpl_vars['PartEdit']['0']['height'] != ''): ?><?php echo $this->_tpl_vars['PartEdit']['0']['height']; ?>
<?php endif; ?>" placeholder="Height" onkeyup="numericFilter(this);">
													</div>
													</div>
													
													<div class="col-sm-6">
													<div class="form-group">
														<label for="name" class="control-label">HSN Code:</label>
															<input type="text" name="hsncode" id="hsncode" class='form-control' value="<?php if ($this->_tpl_vars['PartEdit']['0']['hsncode'] != ''): ?><?php echo $this->_tpl_vars['PartEdit']['0']['hsncode']; ?>
<?php endif; ?>" placeholder="HSN Code">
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
												<?php if ($this->_tpl_vars['PartEdit']['0']['uom'] == ''): ?>
												<option value="0" selected="selected">---- UOM----</option>
												<?php $_from = $this->_tpl_vars['UoMList']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }if (count($_from)):
    foreach ($_from as $this->_tpl_vars['PCList']):
?> 
												<option value="<?php echo $this->_tpl_vars['PCList']['uom']; ?>
"><?php echo $this->_tpl_vars['PCList']['uom']; ?>
</option>
												<?php endforeach; endif; unset($_from); ?> 
												<?php else: ?>
												<?php $_from = $this->_tpl_vars['UoMList']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }if (count($_from)):
    foreach ($_from as $this->_tpl_vars['PCList']):
?> 
													<?php if ($this->_tpl_vars['PartEdit']['0']['part_code'] == $this->_tpl_vars['PCList']['uom']): ?>
													<option value="<?php echo $this->_tpl_vars['PCList']['uom']; ?>
" selected="selected"><?php echo $this->_tpl_vars['PCList']['uom']; ?>
</option>
													<?php else: ?>
													<option value="<?php echo $this->_tpl_vars['PCList']['uom']; ?>
"><?php echo $this->_tpl_vars['PCList']['uom']; ?>
</option>
													<?php endif; ?>
												<?php endforeach; endif; unset($_from); ?>	
												<?php endif; ?>
											</select>
													</div>
													</div>
													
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
		
		
				