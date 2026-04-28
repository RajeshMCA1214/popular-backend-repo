<?php /* Smarty version 2.6.25, created on 2022-10-12 17:18:22
         compiled from userView.tpl */ ?>
<?php require_once(SMARTY_CORE_DIR . 'core.load_plugins.php');
smarty_core_load_plugins(array('plugins' => array(array('modifier', 'date_format', 'userView.tpl', 35, false),)), $this); ?>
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
<?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => 'mastersleft.tpl', 'smarty_include_vars' => array()));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?>
<div id="main">
<div class="container-fluid">
<div class="page-header">
	<div class="pull-left">
		<h1>View User</h1>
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
			<a href="tiles.php">Home</a>
			<i class="fa fa-angle-right"></i>
		</li>
		<li>
			<a href="dashboard.php">Dashboard</a>
			<i class="fa fa-angle-right"></i>
		</li>
		<li>
			<a href="userView.php">View User</a>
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
		<a href="userList.php" class="btn btn-lightgrey dropdown-toggle btn--icon">
		<i class="glyphicon-list"></i> &nbsp;&nbsp;List User</a>
</div>
</div>

<div class="row">
					<div class="col-sm-12">
						<div class="box box-color box-bordered">
							<div class="box-title">
								<h3>
									<i class="glyphicon-pen"></i>
									View User Profile
								</h3>
							</div>
							<div class="box-content nopadding">
								
								<div class="tab-content padding tab-content-inline tab-content-bottom">
									<div class="tab-pane active" id="profile">
										<form action="#" class="form-vertical">
											<div class="row">
												
												<div class="col-sm-6">
												
												<div class="form-group">
												<label for="textfield" class="control-label">Warehouse:</label>
												<input type="text" name="warehouse_name" id="warehouse_name" class='form-control' value="<?php if ($this->_tpl_vars['PageList2']['0']['warehouse_name'] != ''): ?><?php echo $this->_tpl_vars['PageList2']['0']['warehouse_name']; ?>
<?php endif; ?>" readonly="readonly">
											</div>
											</div>
												<div class="col-sm-6">
													<div class="form-group">
														<label for="name" class="control-label">User Name:</label>
															<input type="text" name="user_name" id="user_name" class='form-control' value="<?php if ($this->_tpl_vars['PageList2']['0']['username'] != ''): ?><?php echo $this->_tpl_vars['PageList2']['0']['username']; ?>
<?php endif; ?>" readonly="readonly">
													</div>
													</div>
												</div>
												
												<div class="row">	
													<div class="col-sm-6">
													<div class="form-group">
														<label for="country" class="control-label">User Group:</label>
															<input type="text" name="user_group" id="user_group" class='form-control' value="<?php if ($this->_tpl_vars['PageList2']['0']['user_group'] != ''): ?><?php echo $this->_tpl_vars['PageList2']['0']['user_group']; ?>
<?php endif; ?>" readonly="readonly">
													</div>
													</div>
													<div class="col-sm-6">
													<div class="form-group">
														<label for="name" class="control-label">Designation:</label>
															<input type="text" name="designation" id="designation" class='form-control' value="<?php if ($this->_tpl_vars['PageList2']['0']['designation'] != ''): ?><?php echo $this->_tpl_vars['PageList2']['0']['designation']; ?>
<?php endif; ?>" readonly="readonly">
													</div>
													</div>
													</div>
													
													
													<div class="row">	
													<div class="col-sm-6">	
														<div class="form-group">
														<label for="mobile" class="control-label">Mobile No:</label>
															<input type="text" name="mobile_no" id="mobile_no" class='form-control' value="<?php if ($this->_tpl_vars['PageList2']['0']['mobile_no'] != ''): ?><?php echo $this->_tpl_vars['PageList2']['0']['mobile_no']; ?>
<?php endif; ?>" readonly="readonly">
													</div>
													</div>
													<div class="col-sm-6">	
													<div class="form-group">
														<label for="email" class="control-label">E-Mail Id:</label>
															<input type="text" name="email" id="email" class='form-control' value="<?php if ($this->_tpl_vars['PageList2']['0']['email_id'] != ''): ?><?php echo $this->_tpl_vars['PageList2']['0']['email_id']; ?>
<?php endif; ?>" readonly="readonly">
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
				</div>
				</div>
				
		</div>
				