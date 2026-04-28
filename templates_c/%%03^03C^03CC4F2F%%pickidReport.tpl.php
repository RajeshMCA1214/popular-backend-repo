<?php /* Smarty version 2.6.25, created on 2023-07-10 16:10:45
         compiled from pickidReport.tpl */ ?>
<?php require_once(SMARTY_CORE_DIR . 'core.load_plugins.php');
smarty_core_load_plugins(array('plugins' => array(array('modifier', 'date_format', 'pickidReport.tpl', 87, false),)), $this); ?>
	<!-- Datepicker -->
	<link rel="stylesheet" href="css/plugins/datepicker/datepicker.css">
		<!-- Datepicker -->
	<script src="js/plugins/datepicker/bootstrap-datepicker.js"></script>

<!-- Bootbox -->
	<script src="js/plugins/bootbox/jquery.bootbox.js"></script>
	<!-- New DataTables -->
	<script src="js/plugins/momentjs/jquery.moment.min.js"></script>
	<script src="js/plugins/momentjs/moment-range.min.js"></script>
	<script src="js/plugins/datatables/jquery.dataTables.min.js"></script>
	<script src="js/plugins/datatables/extensions/dataTables.tableTools.min.js"></script>
	<script src="js/plugins/datatables/extensions/dataTables.colReorder.min.js"></script>
	<script src="js/plugins/datatables/extensions/dataTables.colVis.min.js"></script>
	<script src="js/plugins/datatables/extensions/dataTables.scroller.min.js"></script>
	
	<!-- Bootbox -->
	<script src="js/plugins/form/jquery.form.min.js"></script>
	<!-- Validation -->
	<script src="js/plugins/validation/jquery.validate.min.js"></script>
	<script src="js/plugins/validation/additional-methods.min.js"></script>
	<!-- Sparkline -->
	<script src="js/plugins/sparklines/jquery.sparklines.min.js"></script>


	<!-- Chosen -->
	<script src="js/plugins/chosen/chosen.jquery.min.js"></script>
<!-- dataTables -->
	<link rel="stylesheet" href="css/plugins/datatable/TableTools.css">
	<!-- chosen -->
	<link rel="stylesheet" href="css/plugins/chosen/chosen.css">
<?php echo '
	<script type="text/javascript">


	$(document).ready(function() {
$("#getValues").click(function(){
				//alert("Hello");
				
				var fields=["pick_id"];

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
				
			// alert("hiiiiiiiiii");				
              FormName= document.pickIDReport;
  			  FormName.method= "POST";
              FormName.submit();	
			 });
/***********************************************Form Submit End******************************************************************/							 
 });
	
	</script>

'; ?>

<link rel="stylesheet" href="css/plugins/datatable/TableTools.css">
	<!-- chosen -->
	<link rel="stylesheet" href="css/plugins/chosen/chosen.css">
<?php $_smarty_tpl_vars = $this->_tpl_vars;
$this->_smarty_include(array('smarty_include_tpl_file' => 'reportsMasterLeft.tpl', 'smarty_include_vars' => array()));
$this->_tpl_vars = $_smarty_tpl_vars;
unset($_smarty_tpl_vars);
 ?>

<div id="main">
<div class="container-fluid">
<div class="page-header">
	<div class="pull-left">
		<h1>Pick ID Report</h1>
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
			<a href="#">Pick ID Report</a>
		</li>
	</ul>
	<div class="close-bread">
		<a href="#">
			<i class="fa fa-times"></i>
		</a>
	</div>
</div>

<div class="row">
<div class="col-sm-12" align="right">

</div>
</div>

<div class="row">
<div class="col-sm-12">
<div class="box box-color box-small box-bordered">
<div class="box-title">
<h3>
	<i class="glyphicon-list"></i>Pick ID Report  <?php echo $this->_supers['session']['WarehouseName']; ?>

</h3>
</div>
<div class="box-content">

<form action="#" method="POST" name="pickIDReport" id="pickIDReport" class='form-vertical' >
									<input  type="hidden" name="hdAction" id="hdAction" />
									<div class="row">
									<div class="col-sm-4">
									<div class="form-group">
											<label for="company_name" class="control-label">Pick ID</label>
											<input type="text" name="pick_id" id="pick_id" class='form-control'  placeholder="Pick ID">
										</div>
									</div>
									<div class="col-sm-1">
									</div>
										
										<div class="col-sm-4">
											<div class="form-group">
											<label class="control-label"></label><br />
												<input type="button" id="getValues" class="btn btn-success" value="View" /> &nbsp;&nbsp; &nbsp;&nbsp;
													<div class="btn-group" >
		                                                 <button type="button" class="btn btn-orange dropdown-toggle btn--icon" onclick="DownloadExcel();">
		                                                        <i class="fa fa-file-excel-o" aria-hidden="true"></i>  &nbsp;&nbsp;Download Excel </a></button>
                                          </div>
                                           	</div>
									        	</div>
									            	</div>
 								</form>
<table class="table table-hover table-nomargin table-bordered dataTable dataTable-scroll-x" data-nosort="0" data-checkall="all">
<thead>
<tr>
	<th>Sl. No.</th>
	<th>Pick ID</th>
	<th>Company Code</th>
	<th>Bill Type</th>
	<th>Pick Category</th>
	<th>Customer Code</th>
	<th>Customer Name</th>
	<th>Pick Status</th>
	<th>Picker Emp Code</th>
	<th>Picked Qty</th>
	<th>Assigned Datetime</th>
	<th>Priority</th>
<!--	<th class='hidden-680' width="150px" align="center">Action</th>
--></tr>
</thead>
<tbody>
<?php $_from = $this->_tpl_vars['pickidresult']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }if (count($_from)):
    foreach ($_from as $this->_tpl_vars['Lists']):
?>
<tr id="<?php echo $this->_tpl_vars['i']++; ?>
">
	<td><?php echo $this->_tpl_vars['i']; ?>
</td>
	<td><?php echo $this->_tpl_vars['Lists']['pick_id']; ?>
</td>
	<td><?php echo $this->_tpl_vars['Lists']['compcode']; ?>
</td>
	<td><?php echo $this->_tpl_vars['Lists']['billtype']; ?>
</td>
	<td><?php echo $this->_tpl_vars['Lists']['pick_category']; ?>
</td>
	<td><?php echo $this->_tpl_vars['Lists']['custcode']; ?>
</td>
	<td><?php echo $this->_tpl_vars['Lists']['custname']; ?>
</td>
	<td><?php echo $this->_tpl_vars['Lists']['pick_status']; ?>
  </td>
	<td><?php echo $this->_tpl_vars['Lists']['picker_emp_code']; ?>
</td>
	<td><?php echo $this->_tpl_vars['Lists']['pickitem_completed_qty']; ?>
</td>
	<td><?php echo $this->_tpl_vars['Lists']['pick_assign_date']; ?>
</td>
	<td><?php echo $this->_tpl_vars['Lists']['priority']; ?>
</td>
	<!--<td class='hidden-480'>-->
    	
		
		<!--<a href="pickDetails.php?PickID=<?php echo $this->_tpl_vars['Lists']['pick_id']; ?>
&pickCat=<?php echo $this->_tpl_vars['Lists']['repcode']; ?>
" class="btn" rel="tooltip" title="View">
			<i class="fa fa-search"></i>
		</a>-->
	
		
	<!--</td>-->
</tr>

<?php endforeach; endif; unset($_from); ?>
</tbody>
</table>
</div>

<br />
</div>
</div>
</div>
</div>


 <?php echo '  
<!--<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>-->
<script type="text/javascript">


 function DownloadExcel()
 {
 
 
	//		   var userid =btoa(document.getElementById(\'melist\').value); 
		   var pick_id=document.getElementById(\'pick_id\').value; 
		   var url = "./XlsPickIDReport.php?&pick_id="+pick_id;
		
		//alert(url);
	$(location).attr(\'href\',url);
			                 }
</script>


'; ?>