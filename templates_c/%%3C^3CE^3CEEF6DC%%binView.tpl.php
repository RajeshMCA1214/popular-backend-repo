<?php /* Smarty version 2.6.25, created on 2023-04-28 12:04:49
         compiled from binView.tpl */ ?>
<?php require_once(SMARTY_CORE_DIR . 'core.load_plugins.php');
smarty_core_load_plugins(array('plugins' => array(array('modifier', 'date_format', 'binView.tpl', 31, false),)), $this); ?>
o<!-- Bootbox -->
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
		<h1>View Bin</h1>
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
			<a href="binView.php">View Bin</a>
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
									<i class="glyphicon-pen"></i>View Bin</h3>
							</div>
							<div class="box-content">
                               <form action="#" name="AddBin"  id="AddBin" method="POST" class='form-vertical form-validate'>
								<input type="hidden" name="hdAction" id="hdAction" placeholder="" class="form-control">
								<input type="hidden" name="checkVal" id="checkVal" placeholder="" class="form-control">                     
								
								<div class="row">
								   
								   <div class="col-sm-3">
											<div class="form-group">
												<label for="textfield" class="control-label">Bin Type:</label>
												<input type="text" name="bin_type" id="bin_type" placeholder="Bin Type" value="<?php if ($this->_tpl_vars['PatEdit']['0']['bin_type'] != ''): ?><?php echo $this->_tpl_vars['PatEdit']['0']['bin_type']; ?>
<?php endif; ?>" class="form-control" readonly="readonly">
											</div>
										</div>
										
										<div class="col-sm-3">
											<div class="form-group">
												<label for="textfield" class="control-label">Bin Name:</label>
												<input type="text" name="bin_name" id="bin_name" placeholder="Bin Name" value="<?php if ($this->_tpl_vars['PatEdit']['0']['bin_name'] != ''): ?><?php echo $this->_tpl_vars['PatEdit']['0']['bin_name']; ?>
<?php endif; ?>" class="form-control" readonly="readonly">
											</div>
										</div>
									
									
									
										<div class="col-sm-3">
											<div class="form-group">
												<label for="textfield" class="control-label">Length:</label>
												<input type="text" name="length" id="length" value="<?php if ($this->_tpl_vars['PatEdit']['0']['length'] != ''): ?><?php echo $this->_tpl_vars['PatEdit']['0']['length']; ?>
<?php endif; ?>" placeholder="Length" class="form-control" readonly="readonly">
											</div>
										</div>										
									<div class="col-sm-3">
											<div class="form-group">
												<label for="textfield" class="control-label">Breadth:</label>
												<input type="text" name="breadth" id="breadth" value="<?php if ($this->_tpl_vars['PatEdit']['0']['breadth'] != ''): ?><?php echo $this->_tpl_vars['PatEdit']['0']['breadth']; ?>
<?php endif; ?>" placeholder="Breadth" class="form-control" readonly="readonly">
											</div>
										</div>
										
									</div>
									
									<div class="row">
									<div class="col-sm-3">
											<div class="form-group">
												<label for="textfield" class="control-label">Height:</label>
												<input type="text" name="height" id="height" placeholder="Height" value="<?php if ($this->_tpl_vars['PatEdit']['0']['height'] != ''): ?><?php echo $this->_tpl_vars['PatEdit']['0']['height']; ?>
<?php endif; ?>" class="form-control" readonly="readonly">
											</div>
										</div>
										
										<div class="col-sm-3">
											<div class="form-group">
												<label for="textfield" class="control-label">Sqft:</label>
												<input type="text" name="sqft" id="sqft" value="<?php if ($this->_tpl_vars['PatEdit']['0']['sqft'] != ''): ?><?php echo $this->_tpl_vars['PatEdit']['0']['sqft']; ?>
<?php endif; ?>" placeholder="sqft" class="form-control" readonly="readonly">
											</div>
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