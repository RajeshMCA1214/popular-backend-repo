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

{include file='mastersleft.tpl'}	
<div id="main">
<div class="container-fluid">
<div class="page-header">
	<div class="pull-left">
		<h1>View Warehouse Details</h1>
	</div>
	<div class="pull-right">
		
		<ul class="stats">
				<li class='satgreen'>
				<i class="fa fa-home"></i>

				<div class="details">
					<span class="big">{$warehouseCount.0.WCNT} Nos</span>
					<span>Warehouse</span>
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
			<a href="warehouseView.php">View Warehouse</a>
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
		<a href="warehouseList.php" class="btn btn-lightgrey dropdown-toggle btn--icon">
		<i class="glyphicon-list"></i> &nbsp;&nbsp;List Warehouse</a>
</div>
</div>

<div class="row">
					<div class="col-sm-12">
						<div class="box box-color box-bordered">
							<div class="box-title">
								<h3>
									<i class="fa fa-search"></i> Warehouse Details</h3>
							</div>
							<div class="box-content">
								<form action="#" method="POST" class='form-vertical'>
									
									
									<div class="row">
									
									<div class="col-sm-3">
											<div class="form-group">
												<label for="textfield" class="control-label">Company Name:</label>
													<input type="text" name="company_name" id="company_name" placeholder="Company Name" value="{if $PageList2.0.company_code neq ''}{$PageList2.0.company_code}{/if}"  class="form-control" readonly="readonly">
											</div>
										</div>
										<div class="col-sm-3">
											<div class="form-group">
												<label for="textfield" class="control-label">Warehouse Name:</label>
												<input type="text" name="warehouse_name" id="warehouse_name" placeholder="Warehouse Name" value="{if $PageList2.0.warehouse_name neq ''}{$PageList2.0.warehouse_name}{/if}"  class="form-control" readonly="readonly">
											</div>
										</div>
									
										
									
								
									
									
									    <div class="col-sm-3">
											<div class="form-group">
												<label for="textfield" class="control-label">PAN NO:</label>
												<input type="text" name="pan_no" id="pan_no" placeholder="e.g. CTKPS3308E" value="{if $PageList2.0.pan_no neq ''}{$PageList2.0.pan_no}{/if}" maxlength="15"  data-rule-required="true" class="form-control" readonly="readonly">
											</div>
										</div>
										<div class="col-sm-3">
											<div class="form-group">
												<label for="textfield" class="control-label">GST NO:</label>
												<input type="text" name="gst_no" id="gst_no" placeholder="e.g. 33CTKPS3308E1ZS" value="{if $PageList2.0.gst_no neq ''}{$PageList2.0.gst_no}{/if}" maxlength="25"  data-rule-required="true" class="form-control" readonly="readonly">
											</div>
										</div>
										
									</div>
									
									<div class="row">
										
										
										<div class="col-sm-3">
											<div class="form-group">
												<label for="textfield" class="control-label">Email:</label>
												<input type="email" name="mail_id" id="mail_id" placeholder="e.g. warehouseadmin@gmail.com" value="{if $PageList2.0.mail_id neq ''}{$PageList2.0.mail_id}{/if}" maxlength="55"  onblur="ValidateEmail(this)" data-rule-required="true" class="form-control" readonly="readonly">
											</div>
										</div>
										<div class="col-sm-3">
											<div class="form-group">
												<label for="textarea" class="control-label">Address:</label>
												<textarea name="address"  id="address" placeholder="Address" data-rule-required="true" class="form-control" readonly="readonly">{if $PageList2.0.address neq ''}{$PageList2.0.address}{/if}</textarea>
											</div>
										</div>
									
										<div class="col-sm-3">
											<div class="form-group">
												<label for="textfield" class="control-label">Phone No:</label>
												<input type="text" name="phone" id="phone" placeholder="e.g. 044 24861019" maxlength="15" value="{if $PageList2.0.phone neq ''}{$PageList2.0.phone}{/if}"  onKeyUp="numericFilter(this);" data-rule-required="true" class="form-control" readonly="readonly">
											</div>
										</div>
										<div class="col-sm-3">
											<div class="form-group">
												<label for="textfield" class="control-label">Alternate Phone No:</label>
												<input type="text" name="phone2" id="phone2" placeholder="e.g. 044 24861019" value="{if $PageList2.0.phone2 neq ''}{$PageList2.0.phone2}{/if}" maxlength="15"  onKeyUp="numericFilter(this);" class="form-control" readonly="readonly">
											</div>
										</div>
									</div>
																	
									
											<div class="row">
										<div class="col-sm-3">
											<div class="form-group">
												<label for="textfield" class="control-label">Area:</label>
												<input type="text" name="area" id="area" placeholder="e.g. Anna Nagar" maxlength="25" value="{if $PageList2.0.area neq ''}{$PageList2.0.area}{/if}"  onKeyUp="textFilter(this);" data-rule-required="true" class="form-control" readonly="readonly">
											</div>
										</div>
										<div class="col-sm-3">
											<div class="form-group">
												<label for="textfield" class="control-label">City:</label>
												<input type="text" name="city" id="city" placeholder="e.g. Chennai" maxlength="25" value="{if $PageList2.0.city neq ''}{$PageList2.0.city}{/if}"  onKeyUp="textFilter(this);" data-rule-required="true" class="form-control" readonly="readonly">
											</div>
										</div>
									
										<div class="col-sm-3">
											<div class="form-group">
												<label for="textfield" class="control-label">Pincode:</label>
												<input type="text" name="pincode" id="pincode" placeholder="e.g. 600001" value="{if $PageList2.0.pincode neq ''}{$PageList2.0.pincode}{/if}" maxlength="6"  data-rule-required="true" class="form-control" readonly="readonly">
											</div>
										</div>
								
										<div class="col-sm-3">
											<div class="form-group">
												<label for="textfield" class="control-label">State:</label>
											 	
											<input type="text" name="state" id="state" placeholder="state" maxlength="25" value="{if $PageList2.0.state neq ''}{$PageList2.0.state}{/if}"  onKeyUp="textFilter(this);" data-rule-required="true" class="form-control" readonly="readonly">
						     				</div>
										</div>
									</div>	
						
						
						             <div class="row">
										<div class="col-sm-3">
											<div class="form-group">
												<label for="textfield" class="control-label">Zone:</label>
													<input type="text" name="zone" id="zone" placeholder="zone" maxlength="25" value="{if $PageList2.0.zone neq ''}{$PageList2.0.zone}{/if}"  onKeyUp="textFilter(this);" data-rule-required="true" class="form-control" readonly="readonly">
											</div>
										</div>
										<div class="col-sm-3">
											<div class="form-group">
										<div class="check-line" style="margin-top:30px;">
													{if $PageList2.0.isActive neq ''}
														{if $PageList2.0.isActive neq '1'}
														<input type="checkbox" id="isActive" name="isActive" class='icheck-me' data-skin="square" data-color="blue">
														{else}
														<input type="checkbox" id="isActive" name="isActive" class='icheck-me' data-skin="square" data-color="blue" checked="checked">
														{/if}
															{else}
													<input type="checkbox" id="isActive" name="isActive" class='icheck-me' data-skin="square" data-color="blue" checked="checked">
													{/if}
													<label class='inline' for="c5">Is Active</label>
													
												</div>
											</div>
										</div>
									</div>	
									
								
								</form>
							</div></div>
						</div>
					</div>
				</div>
