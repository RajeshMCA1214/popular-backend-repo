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
	<link rel="stylesheet" href="css/plugins/multiselect/multi-select.css">
	<script src="js/plugins/multiselect/jquery.multi-select.js"></script>
{include file='mastersleft.tpl'}
<div id="main">
<div class="container-fluid">
<div class="page-header">
	<div class="pull-left">
		<h1>Create User Group</h1>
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
			<a href="warehouseAddEdit.php">Create User Group</a>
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
		<a href="userGroupList.php" class="btn btn-lightred dropdown-toggle btn--icon">
		<i class="glyphicon-list"></i> &nbsp;&nbsp;List User Group</a>
</div>
</div>

<div class="row">
					<div class="col-sm-12">
						<div class="box box-color box-bordered">
							<div class="box-title">
								<h3>
									<i class="glyphicon-pen"></i>Create a New User Group</h3>
							</div>
							<div class="box-content">
							<div class="form-group">&nbsp;</div>
							<div class="form-group">&nbsp;</div>
								<form action="#" method="POST" class='form-vertical' enctype='multipart/form-data'>
									<div class="row">
										<div class="col-sm-6">
											<div class="form-group">
												<label for="textfield" class="control-label">User Group Name:</label>
												<input type="text" name="group_name" id="group_name" placeholder="user Group Name" class="form-control">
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
									<div class="form-group" align="center">
										<label for="textfield" class="control-label col-sm-12"><h3>Roles Creation</h3></label>
										<br /><br /><br />
										<div class="col-sm-10" align="center">
											<select multiple="multiple" id="my-select" name="my-select[]" class='multiselect'>
												<option value='elem_1'>elem 1</option>
												<option value='elem_2'>elem 2</option>
												<option value='elem_3'>elem 3</option>
												<option value='elem_4'>elem 4</option>
												<option value='elem_100'>elem 100</option>
												<option value='elem_1'>elem 1</option>
												<option value='elem_2'>elem 2</option>
												<option value='elem_3'>elem 3</option>
												<option value='elem_4'>elem 4</option>
												<option value='elem_100'>elem 100</option>
												<option value='elem_1'>elem 1</option>
												<option value='elem_2'>elem 2</option>
												<option value='elem_3'>elem 3</option>
												<option value='elem_4'>elem 4</option>
												<option value='elem_100'>elem 100</option>
											</select>
										</div>
									</div>
								
									</div>
									<div><br /><br /></div>
									<div class="row">
										<div class="col-sm-12" align="center">
											
												<button type="submit" class="btn btn-success">Create User Group</button>
												<button type="button" class="btn btn-danger">Cancel</button>
											
										</div>
									</div>
									
								</form>
											
											<div class="form-group">&nbsp;</div>											
											<div class="form-group">&nbsp;</div>
											<div class="form-group">&nbsp;</div>

							</div>
							
							</div>
					</div>
				</div>
</div>
</div></div>