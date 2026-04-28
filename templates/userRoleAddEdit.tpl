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
			<div class="subnav">
				<div class="subnav-title">
					<a href="#" class='toggle-subnav'>
						<i class="fa fa-angle-down"></i>
						<span>Masters</span>
					</a>
				</div>
				<ul class="subnav-menu">
					<li>
						<a href="warehouseList.php">Warehouses</a>
					</li>
					<li>
						<a href="rackList.php">Storage Location</a>
					</li>
					<li>
						<a href="materialList.php">Material</a>
					</li>
					<li>
						<a href="supplierList.php">Supplier</a>
					</li>
					<li>
						<a href="customerList.php">Customer</a>
					</li>
					<li>
						<a href="EndcustomerList.php">End Customer</a>
					</li>
					<li>
						<a href="EmployeeList.php">Employee</a>
					</li>
					<li>
						<a href="TransportList.php">Transport</a>
					</li>
					<li>
						<a href="ExpensesList.php">Expenses</a>
					</li>
					<li>
						<a href="userList.php">User Master</a>
					</li>
					<li>
						<a href="userGroupList.php">User Group</a>
					</li>
					<li>
						<a href="userRoleList.php">User Role</a>
					</li>
					
				</ul>
			</div>
			
			
			
			
			
			
		</div>
<div id="main">
<div class="container-fluid">
<div class="page-header">
	<div class="pull-left">
		<h1>Create User Role</h1>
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
					<span class="big">February 22, 2013</span>
					<span>Wednesday, 13:56</span>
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
			<a href="warehouseAddEdit.php">Create User Role</a>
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
		<a href="userRoleList.php" class="btn btn-lightgrey dropdown-toggle btn--icon">
		<i class="glyphicon-list"></i> &nbsp;&nbsp;List User Role</a>
</div>
</div>

<div class="row">
					<div class="col-sm-12">
						<div class="box box-color box-bordered">
							<div class="box-title">
								<h3>
									<i class="glyphicon-pen"></i>Create a New User Role</h3>
							</div>
							<div class="box-content">
								<form action="#" method="POST" class='form-vertical'>
									<div class="row">
									
										<div class="form-group">
												<label for="textfield" class="control-label col-sm-2 right">Warehouse:</label>
												<div class="col-sm-10">
												<select name="warehouse_name" id="warehouse_name" class="select2-me" style="width:350px;">
												<option value="#">------------------------ Select Warehouse ------------------------</option>
												<option value="01">Warehouse 1</option>
												<option value="02">Warehouse 2</option>
											</select>
											</div>
											</div>
											</div>
											<div class="row"><br /></div>
											<div class="row">
											<div class="form-group">
												<label for="textfield" class="control-label col-sm-2 right">Role Name:</label>
												<div class="col-sm-10">
												<input type="text" name="role_name" id="role_name" placeholder="Role Name" class="select2-me" style="width:350px;">
											</div>
											</div>
										</div>
									
										<div class="row">
										<div class="col-sm-6">
											<div class="form-group">
											<label class="control-label"></label>
											<div class="checkbox">
												<label>
													&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<input type="checkbox" name="checkbox">Is Active
												</label>
											</div>
											</div>
										</div>
										
									</div>
									
									
									
									<div class="row">
										<div class="col-sm-12">
											<div class="pull-right">
												<button type="submit" class="btn btn-success">Submit</button>
												<button type="button" class="btn btn-danger">Cancel</button>
											</div><br /><br />
										</div>
									</div>
									</div>
									</div>
								</form>
							</div></div>
						</div>
					</div>
				</div>
</div>
</div></div>