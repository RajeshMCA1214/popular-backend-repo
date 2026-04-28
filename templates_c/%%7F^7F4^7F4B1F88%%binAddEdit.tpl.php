<?php /* Smarty version 2.6.25, created on 2023-04-28 12:13:28
         compiled from binAddEdit.tpl */ ?>
<?php require_once(SMARTY_CORE_DIR . 'core.load_plugins.php');
smarty_core_load_plugins(array('plugins' => array(array('modifier', 'date_format', 'binAddEdit.tpl', 85, false),)), $this); ?>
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
<?php echo '
<script type="text/javascript">
$(document).ready(function() {	
$("#add").click(function(){
				//alert("hiiiiiiiiii");
				var isActive = document.getElementById("isActive").checked;
				if (isActive == false) 
				{
				document.getElementById(\'checkVal\').value=\'0\';
				}
				else
				{
				document.getElementById(\'checkVal\').value=\'1\';
				}
				var fields=["bin_type","bin_name","length", "breadth", "height"];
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
              FormName= document.AddBin;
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
'; ?>

<div class="container-fluid" id="content">	
<?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => 'mastersleft.tpl', 'smarty_include_vars' => array()));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?>
<div id="main">
<div class="container-fluid">
<div class="page-header">
	<div class="pull-left">
		<h1><?php if ($this->_supers['get']['bin_id'] == ''): ?> Create Bin <?php else: ?> Edit Bin<?php endif; ?> </h1>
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
			<a href="binAddEdit.php"><?php if ($this->_supers['get']['bin_id'] == ''): ?> Create Bin <?php else: ?> Edit Bin<?php endif; ?> </a>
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
		<a href="binList.php" class="btn btn-lightgrey dropdown-toggle btn--icon">
		<i class="glyphicon-list"></i> &nbsp;&nbsp;List Bin</a>
</div>
</div>

         <div class="row">
					<div class="col-sm-12">
						<div class="box box-color box-small box-bordered">

							<div class="box-title">
								<h3>
						<i class="glyphicon-pen"></i><?php if ($this->_supers['get']['bin_id'] == ''): ?>Create a New Bin <?php else: ?> Edit Bin<?php endif; ?> </h3>
							</div>
							<div class="box-content">
								<form action="#" name="AddBin"  id="AddBin" method="POST" class='form-vertical form-validate'>
								<input type="hidden" name="hdAction" id="hdAction" placeholder="" class="form-control">
								<input type="hidden" name="checkVal" id="checkVal" placeholder="" class="form-control">
                                   <div class="row">
								   
								   
								   <div class="col-sm-3">
											<div class="form-group">
												<label for="textfield" class="control-label">Bin Type:</label>
												<select name="bin_type" id="bin_type" class="form-control">
												<?php if ($this->_tpl_vars['PatEdit']['0']['bin_type'] != ''): ?>
													<?php if ($this->_tpl_vars['PatEdit']['0']['bin_type'] == 'Inward'): ?>
													<option value="Inward" selected="selected">Inward</option>
													<option value="Outward">Outward</option>
													<?php else: ?>
													<option value="Inward">Inward</option>
													<option value="Outward" selected="selected">Outward</option>
													<?php endif; ?>
												<?php else: ?>
													<option value="0" selected="selected">---- Select ----</option>
													<option value="Inward">Inward</option>
													<option value="Outward">Outward</option>
												<?php endif; ?>
												</select>
											</div>
										</div>
								
										
										<div class="col-sm-3">
											<div class="form-group">
												<label for="container_name" class="control-label">Bin Name:</label>
												<input type="text" autocomplete="off" name="bin_name" id="bin_name"  placeholder="Bin Name" value="<?php if ($this->_tpl_vars['PatEdit']['0']['bin_name'] != ''): ?><?php echo $this->_tpl_vars['PatEdit']['0']['bin_name']; ?>
<?php endif; ?>" class="form-control">
											</div>
										</div>
									
									
									
									<div class="col-sm-3">
											<div class="form-group">
												<label for="Length" class="control-label">Length:</label>
												<input type="text" autocomplete="off" name="length" id="length" placeholder="Length" onkeyup="numericFilter(this)" value="<?php if ($this->_tpl_vars['PatEdit']['0']['length'] != ''): ?><?php echo $this->_tpl_vars['PatEdit']['0']['length']; ?>
<?php endif; ?>" class="form-control">
											</div>
										</div>
										
										<div class="col-sm-3">
											<div class="form-group">
												<label for="breadth" class="control-label">Breadth:</label>
												<input type="text" name="breadth" autocomplete="off" id="breadth" onkeyup="numericFilter(this)" value="<?php if ($this->_tpl_vars['PatEdit']['0']['breadth'] != ''): ?><?php echo $this->_tpl_vars['PatEdit']['0']['breadth']; ?>
<?php endif; ?>" placeholder="Breadth" class="form-control">
											</div>
										</div>
										</div>
									
									<div class="row">
									<div class="col-sm-3">
											<div class="form-group">
												<label for="height" class="control-label">Height:</label>
												<input type="text" name="height"  autocomplete="off" id="height" placeholder="Height" onkeyup="numericFilter(this)" value="<?php if ($this->_tpl_vars['PatEdit']['0']['height'] != ''): ?><?php echo $this->_tpl_vars['PatEdit']['0']['height']; ?>
<?php endif; ?>" class="form-control">
											</div>
										</div>
										<div class="col-sm-3">
											<div class="form-group">
												<label for="sqft" class="control-label">Sqft:</label>
												<input type="text" name="sqft" autocomplete="off" id="sqft" placeholder="sqft" onkeyup="numericFilter(this)" value="<?php if ($this->_tpl_vars['PatEdit']['0']['sqft'] != ''): ?><?php echo $this->_tpl_vars['PatEdit']['0']['sqft']; ?>
<?php endif; ?>"  class="form-control">
											</div>
										</div>
								
								<div class="col-sm-3">
											<div class="check-line" style="margin-top:30px;">
													<?php if ($this->_tpl_vars['PageList2']['0']['isActive'] != ''): ?>
														<?php if ($this->_tpl_vars['PageList2']['0']['isActive'] != '1'): ?>
														<input type="checkbox" id="isActive" name="isActive" class='icheck-me' data-skin="square" data-color="blue">
														<?php else: ?>
														<input type="checkbox" id="isActive" name="isActive" class='icheck-me' data-skin="square" data-color="blue" checked="checked">
														<?php endif; ?>
													<?php else: ?>
													<input type="checkbox" id="isActive" name="isActive" class='icheck-me' data-skin="square" data-color="blue" checked="checked">
													<?php endif; ?>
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