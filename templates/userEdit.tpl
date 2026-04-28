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

	
<div class="container-fluid" id="content">	
<div id="left" class='force-full no-resize'>
<img src="./img/sss-logo.jpg" width="200" height="70" />
			<div class="subnav">
				<div class="subnav-title">
					<a href="#" class='toggle-subnav'>
						<i class="fa fa-angle-down"></i>
						<span>Masters</span>
					</a>
				</div>
				<ul class="subnav-menu">
					<li>
						<a href="warehouseList.php"><i class="fa fa-building"></i>&nbsp;&nbsp;&nbsp;Warehouses</a>
					</li>
					
					<li>
						<a href="materialList.php"><i class="fa fa-tag"></i>&nbsp;&nbsp;&nbsp;Materials</a>
					</li>
					
					<li>
						<a href="customerList.php"><i class="fa fa-user"></i>&nbsp;&nbsp;&nbsp;Customer / Supplier</a>
					</li>
					
					<li>
						<a href="EmployeeList.php"><i class="fa fa-users"></i>&nbsp;&nbsp;Employees</a>
					</li>
					<li>
						<a href="TransportList.php"><i class="fa fa-truck"></i>&nbsp;&nbsp;Transports</a>
					</li>
					<li>
						<a href="ExpensesList.php"><i class="fa fa-money"></i>&nbsp;&nbsp;Expenses</a>
					</li>
					<li>
						<a href="userList.php"><i class="fa fa-user"></i>&nbsp;&nbsp;&nbsp;User Masters</a>
					</li>
					<li>
						<a href="userGroupList.php"><i class="fa fa-users"></i>&nbsp;&nbsp;User Group</a>
					</li>

				</ul>
			</div>
		</div>
<div id="main">
<div class="container-fluid">
<div class="page-header">
	<div class="pull-left">
		<h1>Edit User</h1>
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
			<a href="tiles.php">Home</a>
			<i class="fa fa-angle-right"></i>
		</li>
		<li>
			<a href="dashboard.php">Dashboard</a>
			<i class="fa fa-angle-right"></i>
		</li>
		<li>
			<a href="userEdit.php">Edit User</a>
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
									Edit User Profile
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
												<input type="text" name="warehouse_name" id="warehouse_name" class='form-control'  placeholder="Warehouse Name" >
											</div>
											</div>
												<div class="col-sm-6">
													<div class="form-group">
														<label for="name" class="control-label">User Name:</label>
															<input type="text" name="user_name" id="user_name" class='form-control'  placeholder="User Name">
													</div>
													</div>
												</div>
												
												<div class="row">	
													<div class="col-sm-6">
													<div class="form-group">
														<label for="country" class="control-label">User Group:</label>
															<input type="text" name="user_group" id="user_group" class='form-control'  placeholder="User Name">
													</div>
													</div>
													<div class="col-sm-6">
													<div class="form-group">
														<label for="name" class="control-label">Department:</label>
															<input type="text" name="department" id="department" class='form-control' placeholder="Department">
													</div>
													</div>
													</div>
													
													
													<div class="row">	
													<div class="col-sm-6">	
														<div class="form-group">
														<label for="mobile" class="control-label">Mobile No:</label>
															<input type="text" name="mobile" id="mobile" class='form-control' placeholder="Mobile No">
													</div>
													</div>
													<div class="col-sm-6">	
													<div class="form-group">
														<label for="mobile" class="control-label">Phone No:</label>
															<input type="text" name="phone" id="phone" class='form-control'  placeholder="Phone No">
													</div>
													</div>
													</div>
													
													<div class="row">	
													<div class="col-sm-6">	
													<div class="form-group">
														<label for="email" class="control-label">E-Mail Id:</label>
															<input type="text" name="email" id="email" class='form-control' placeholder="E-Mail">
													</div>
													</div>
													<div class="col-sm-6">	
													<div class="form-group">
														<label for="pw" class="control-label">Password:</label>
															<input type="password" name="password" class='form-control' id="password" placeholder="Password">
													</div>
													</div>
													</div>
											
											<div class="row">
										<div class="col-sm-12">
											<div class="pull-right">
												<button type="submit" id="add" class="btn btn-success">Submit</button>
												<button type="button" id="cancel" class="btn btn-danger">Cancel</button>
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

				