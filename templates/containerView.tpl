<!-- Bootbox -->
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
{include file='mastersleft.tpl'}
<div id="main">
<div class="container-fluid">
<div class="page-header">
	<div class="pull-left">
		<h1>View Container</h1>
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
			<a href="containerView.php">View Container</a>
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
									<i class="glyphicon-pen"></i>View Conainer</h3>
							</div>
							<div class="box-content">
                               <form action="#" name="AddContainer"  id="AddContainer" method="POST" class='form-vertical form-validate'>
								<input type="hidden" name="hdAction" id="hdAction" placeholder="" class="form-control">
								<input type="hidden" name="checkVal" id="checkVal" placeholder="" class="form-control">                     
								
								<div class="row">
								   
								   <div class="col-sm-3">
											<div class="form-group">
												<label for="textfield" class="control-label">Container Type:</label>
												<input type="text" name="container_type" id="container_type" placeholder="Container Type" value="{if $PatEdit.0.container_type neq ''}{$PatEdit.0.container_type}{/if}" class="form-control" readonly="readonly">
											</div>
										</div>
										
										<div class="col-sm-3">
											<div class="form-group">
												<label for="textfield" class="control-label">Container Name:</label>
												<input type="text" name="container_name" id="container_name" placeholder="Container Name" value="{if $PatEdit.0.container_name neq ''}{$PatEdit.0.container_name}{/if}" class="form-control" readonly="readonly">
											</div>
										</div>
									
									
									
										<div class="col-sm-3">
											<div class="form-group">
												<label for="textfield" class="control-label">Length:</label>
												<input type="text" name="length" id="length" value="{if $PatEdit.0.length neq ''}{$PatEdit.0.length}{/if}" placeholder="Length" class="form-control" readonly="readonly">
											</div>
										</div>										
									<div class="col-sm-3">
											<div class="form-group">
												<label for="textfield" class="control-label">Breadth:</label>
												<input type="text" name="breadth" id="breadth" value="{if $PatEdit.0.breadth neq ''}{$PatEdit.0.breadth}{/if}" placeholder="Breadth" class="form-control" readonly="readonly">
											</div>
										</div>
										
									</div>
									
									<div class="row">
									<div class="col-sm-3">
											<div class="form-group">
												<label for="textfield" class="control-label">Height:</label>
												<input type="text" name="height" id="height" placeholder="Height" value="{if $PatEdit.0.height neq ''}{$PatEdit.0.height}{/if}" class="form-control" readonly="readonly">
											</div>
										</div>
										
										<div class="col-sm-3">
											<div class="form-group">
												<label for="textfield" class="control-label">Sqft:</label>
												<input type="text" name="sqft" id="sqft" value="{if $PatEdit.0.sqft neq ''}{$PatEdit.0.sqft}{/if}" placeholder="sqft" class="form-control" readonly="readonly">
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