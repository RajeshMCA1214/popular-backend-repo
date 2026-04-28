<?php /* Smarty version 2.6.25, created on 2022-10-27 15:04:35
         compiled from lineAddEdit.tpl */ ?>
<?php require_once(SMARTY_CORE_DIR . 'core.load_plugins.php');
smarty_core_load_plugins(array('plugins' => array(array('modifier', 'date_format', 'lineAddEdit.tpl', 125, false),)), $this); ?>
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
$("#lineadd").click(function(){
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
		<h1><?php if ($this->_supers['get']['lineNo'] == ''): ?>Create Line Master <?php else: ?> Edit Line Master<?php endif; ?></h1>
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
			<a href="lineAddEdit.php"><?php if ($this->_supers['get']['lineNo'] == ''): ?>Create Line  <?php else: ?> Edit Create Line <?php endif; ?></a>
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
									<?php if ($this->_supers['get']['lineNo'] == ''): ?>Create Line  <?php else: ?> Edit Create Line <?php endif; ?>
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
															<input type="text" name="line_no" id="line_no" class='form-control' value="<?php if ($this->_tpl_vars['LineEdit']['0']['line_no'] != ''): ?><?php echo $this->_tpl_vars['LineEdit']['0']['line_no']; ?>
<?php endif; ?>" placeholder="Line No" >
													</div>
													</div>
													
													<div class="col-sm-6">
													<div class="form-group">
														<label for="name" class="control-label">Line Name:</label>
														&nbsp;<font class="error" color="#f56954"><b>*</b>&nbsp;</font>
															<input type="text" name="line_name" id="line_name" class='form-control' value="<?php if ($this->_tpl_vars['LineEdit']['0']['line_name'] != ''): ?><?php echo $this->_tpl_vars['LineEdit']['0']['line_name']; ?>
<?php endif; ?>" placeholder="Line Name">
													</div>
													</div>
													
													</div>
													<div class="row">
											<div class="col-sm-6">
													<div class="form-group">
														<label for="name" class="control-label">MAC ID:</label>
														&nbsp;<font class="error" color="#f56954"><b>*</b>&nbsp;</font>
															<input type="text" name="mac_id" id="mac_id" class='form-control' value="<?php if ($this->_tpl_vars['LineEdit']['0']['mac_id'] != ''): ?><?php echo $this->_tpl_vars['LineEdit']['0']['mac_id']; ?>
<?php endif; ?>" placeholder="MAC ID">
													</div>
													</div>
													
													<div class="col-sm-6">
													<div class="form-group">
														<label for="name" class="control-label">IP Address:</label>
														&nbsp;<font class="error" color="#f56954"><b>*</b>&nbsp;</font>
															<input type="text" name="ip_address" id="ip_address" class='form-control' value="<?php if ($this->_tpl_vars['LineEdit']['0']['ip_address'] != ''): ?><?php echo $this->_tpl_vars['LineEdit']['0']['ip_address']; ?>
<?php endif; ?>" placeholder="IP Address" onkeyup="numericFilter(this);">
													</div>
													</div>
													
													</div>
													<div class="row">
													
													<div class="col-sm-6">
													<div class="form-group">
														<label for="country" class="control-label">Print QR:</label>
														&nbsp;<font class="error" color="#f56954"><b>*</b>&nbsp;</font>
												<select name="print_qr" id="print_qr" class="form-control">
												<?php if ($this->_tpl_vars['LineEdit']['0']['print_qr'] == ''): ?>
													<option value="0" selected="selected">---- Select ----</option>
													<option value="YES">YES</option>
													<option value="NO">NO</option>
												<?php else: ?>
													<?php if ($this->_tpl_vars['LineEdit']['0']['print_qr'] == 'YES'): ?>
													<option value="YES" selected="selected">YES</option>
													<option value="NO">NO</option>
													<?php else: ?> 
													<option value="YES">YES</option>
													<option value="NO"  selected="selected">NO</option>
													<?php endif; ?> 
												<?php endif; ?>
											</select>
													</div>
													</div>
													<div class="col-sm-6">
													<div class="form-group">
														<label for="country" class="control-label">Scan QR:</label>
														&nbsp;<font class="error" color="#f56954"><b>*</b>&nbsp;</font>
															<select name="scan_qr" id="scan_qr" class="form-control">
												<?php if ($this->_tpl_vars['LineEdit']['0']['scan_qr'] == ''): ?>
													<option value="0" selected="selected">---- Select ----</option>
													<option value="YES">YES</option>
													<option value="NO">NO</option>
												<?php else: ?>
													<?php if ($this->_tpl_vars['LineEdit']['0']['scan_qr'] == 'YES'): ?>
													<option value="YES" selected="selected">YES</option>
													<option value="NO">NO</option>
													<?php else: ?> 
													<option value="YES">YES</option>
													<option value="NO"  selected="selected">NO</option>
													<?php endif; ?> 
												<?php endif; ?>
											</select>
													</div>
													</div>
													<div class="col-sm-6">
													<div class="form-group">
														<label for="country" class="control-label">Scan Laser QR:</label>
														&nbsp;<font class="error" color="#f56954"><b>*</b>&nbsp;</font>
															<select name="scan_laser_qr" id="scan_laser_qr" class="form-control">
												<?php if ($this->_tpl_vars['LineEdit']['0']['scan_laser_qr'] == ''): ?>
													<option value="0" selected="selected">---- Select ----</option>
													<option value="YES">YES</option>
													<option value="NO">NO</option>
												<?php else: ?>
													<?php if ($this->_tpl_vars['LineEdit']['0']['scan_laser_qr'] == 'YES'): ?>
													<option value="YES" selected="selected">YES</option>
													<option value="NO">NO</option>
													<?php else: ?> 
													<option value="YES">YES</option>
													<option value="NO"  selected="selected">NO</option>
													<?php endif; ?> 
												<?php endif; ?>
											</select>
													</div>
													</div>
													
												
											<div class="col-sm-6">
													<div class="form-group">
														<label for="name" class="control-label">Remarks:</label>
															<textarea  rows="4" cols="50" name="remarks" id="remarks" class='form-control' value="<?php if ($this->_tpl_vars['LineEdit']['0']['remarks'] != ''): ?><?php echo $this->_tpl_vars['LineEdit']['0']['remarks']; ?>
<?php endif; ?>" placeholder="Remarks"></textarea>
													</div>
													</div>
														</div>
													<div class="row">
											<div class="col-sm-2">
											<div class="form-group">
											<label class="control-label"></label>
											<div class="checkbox">
											<?php if ($this->_tpl_vars['LineEdit']['0']['user_name'] != ''): ?>
											<?php if ($this->_tpl_vars['LineEdit']['0']['record_status'] == '1'): ?>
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

		
				