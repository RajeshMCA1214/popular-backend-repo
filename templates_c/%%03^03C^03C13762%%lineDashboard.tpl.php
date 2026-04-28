<?php /* Smarty version 2.6.25, created on 2022-10-12 15:34:11
         compiled from lineDashboard.tpl */ ?>
<?php require_once(SMARTY_CORE_DIR . 'core.load_plugins.php');
smarty_core_load_plugins(array('plugins' => array(array('modifier', 'date_format', 'lineDashboard.tpl', 211, false),)), $this); ?>
<!-- jQuery UI -->
	<link rel="stylesheet" href="css/plugins/jquery-ui/jquery-ui.min.css">
	<!-- PageGuide -->
	<link rel="stylesheet" href="css/plugins/pageguide/pageguide.css">
	<!-- Fullcalendar -->
	<link rel="stylesheet" href="css/plugins/fullcalendar/fullcalendar.css">
	<link rel="stylesheet" href="css/plugins/fullcalendar/fullcalendar.print.css" media="print">
	<!-- chosen -->
	<link rel="stylesheet" href="css/plugins/chosen/chosen.css">
	<!-- select2 -->
	<link rel="stylesheet" href="css/plugins/select2/select2.css">
	<!-- icheck -->
	<link rel="stylesheet" href="css/plugins/icheck/all.css">
	<script src="js/plugins/bootbox/jquery.bootbox.js"></script>
	<!-- Bootbox -->
	<script src="js/plugins/form/jquery.form.min.js"></script>
	<!-- Validation -->
	<script src="js/plugins/validation/jquery.validate.min.js"></script>
	<script src="js/plugins/validation/additional-methods.min.js"></script>
	
	<!-- vmap -->
	<script src="js/plugins/vmap/jquery.vmap.min.js"></script>
	<script src="js/plugins/vmap/jquery.vmap.world.js"></script>
	<script src="js/plugins/vmap/jquery.vmap.sampledata.js"></script>
	<!-- Bootbox -->
	<script src="js/plugins/bootbox/jquery.bootbox.js"></script>
	<!-- Flot -->
	<script src="js/plugins/flot/jquery.flot.min.js"></script>
	<script src="js/plugins/flot/jquery.flot.bar.order.min.js"></script>
	<script src="js/plugins/flot/jquery.flot.pie.min.js"></script>
	<script src="js/plugins/flot/jquery.flot.resize.min.js"></script>
	
	
	<!-- PageGuide -->
	<script src="js/plugins/pageguide/jquery.pageguide.js"></script>
	<!-- FullCalendar -->
	<script src="js/plugins/fullcalendar/moment.min.js"></script>
	<script src="js/plugins/fullcalendar/fullcalendar.min.js"></script>
	<!-- Chosen -->
	<script src="js/plugins/chosen/chosen.jquery.min.js"></script>
	<!-- select2 -->
	<script src="js/plugins/select2/select2.min.js"></script>
	<!-- icheck -->
	<script src="js/plugins/icheck/jquery.icheck.min.js"></script>
<?php echo '	
<!-- Styles -->
<style>
#chartdiv {
  width: 100%;
  height: 300px;
}

</style>
'; ?>


<!-- Resources -->
<script src="https://cdn.amcharts.com/lib/4/core.js"></script>
<script src="https://cdn.amcharts.com/lib/4/charts.js"></script>
<script src="https://cdn.amcharts.com/lib/4/themes/animated.js"></script>
<?php echo '


<!-- Chart code -->
<script>

am4core.ready(function() {

// Themes begin
am4core.useTheme(am4themes_animated);
// Themes end

var chart = am4core.create("chartdiv", am4charts.PieChart3D);
chart.hiddenState.properties.opacity = 0; // this creates initial fade-in

chart.data = [
  {
    country: "Lithuania",
    litres: 501.9
  },
  {
    country: "Czech Republic",
    litres: 301.9
  },
  {
    country: "Ireland",
    litres: 201.1
  },
  {
    country: "Germany",
    litres: 165.8
  },
  {
    country: "Australia",
    litres: 139.9
  },
  {
    country: "Austria",
    litres: 128.3
  }
];

chart.innerRadius = am4core.percent(40);
chart.depth = 120;

chart.legend = new am4charts.Legend();

var series = chart.series.push(new am4charts.PieSeries3D());
series.dataFields.value = "litres";
series.dataFields.depthValue = "litres";
series.dataFields.category = "country";
//series.slices.template.cornerRadius = 5;
series.colors.step = 3;

}); // end am4core.ready()
</script>

'; ?>


<div class="container-fluid" id="content">	
<div id="left" class='force-full no-resize'>
			<img src="./img/sss-logo.jpg" width="200" height="70" />
			<div class="subnav">
				<div class="subnav-title">
					<a href="#" class='toggle-subnav'>
						<i class="fa fa-angle-down"></i>
						<span>Today Total</span>
						</br>
						<span>Part Production</span>
						
						
					</a>
				</div>
				<div class="subnav-content">
					<div class="pagestats">
						<span class="left">584</span>
						<span class="spark" id="balance" sparkType="bar" sparkBarColor="#ff7f66"></span>
					</div>
				</div>
			</div>
			
			<div class="subnav">
				<div class="subnav-title">
					<a href="#" class='toggle-subnav'>
						<i class="fa fa-angle-down"></i>
						<span>Crate Fill</span>
					</a>
				</div>
				<div class="subnav-content">
				    <div class="pagestats bar">
						<span>Line 1:</span>
						<div class="progress small">
							<div class="bar bar-lightred" style="width:80%"></div>
						</div>
					</div>
					<div class="pagestats bar">
						<span>Line 2:</span>
						<div class="progress small">
							<div class="bar" style="width:40%"></div>
						</div>
					</div>
					<div class="pagestats bar">
						<span>Line 3:</span>
						<div class="progress small">
							<div class="bar bar-lightred" style="width:60%"></div>
						</div>
					</div>
					
				</div>
			</div>
			<div class="subnav">
				<div class="subnav-title">
					<a href="#" class='toggle-subnav'>
						<i class="fa fa-angle-down"></i>
						<span>Crate Count</span>
					</a>
				</div>
				<div class="subnav-content">
					<ul class="quickstats">
						<li>
							<span class="value">412</span>
							<span class="name">Line 1</span>
						</li>
						<li>
							<span class="value">52</span>
							<span class="name">Line 2</span>
						</li>
						<li>
							<span class="value">951</span>
							<span class="name">Line 3</span>
						</li>
						
					</ul>
				</div>
			</div>
		</div>



		<div id="main">
			<div class="container-fluid">
				<div class="page-header">
					<div class="pull-left">
						<h1>Dashboard</h1>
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
				
				<div class="row">
					<div class="col-sm-6">
						<div class="box box-color box-bordered green">
							<div class="box-title">
								<h3>
									<i class="fa fa-bar-chart-o"></i>
									Today Production
								</h3>
								<!--<div class="actions">
									<a href="#" class="btn btn-mini content-refresh">
										<i class="fa fa-refresh"></i>
									</a>
									<a href="#" class="btn btn-mini content-remove">
										<i class="fa fa-times"></i>
									</a>
									<a href="#" class="btn btn-mini content-slideUp">
										<i class="fa fa-angle-down"></i>
									</a>
								</div>-->
							</div>
							</br>
							<div class="pull-left">
						<ul class="stats">
						
							<li class='brown'>
								<i class='fas fa-female' style='font-size:36px'></i>
								<div class="details">
									<span class="big">Line 1</span>
									
								</div>
							</li>
							
			
							<li class='satgreen'>
								<i class='fas fa-female' style='font-size:36px'></i>
								<div class="details">
									<span class="big">Part Name</span>
									<span>Line 2</span>
								</div>
							</li>
							<li class='blue'>
								<i class='fas fa-female' style='font-size:36px'></i>
								<div class="details">
									<span class="big">Part Name</span>
									<span>Line 3</span>
								</div>
							</li>
						</ul>
					</div>
							
						</div>
					</div>
					
					<div class="col-sm-6">
					
						<div class="box box-color box-bordered red">
							<div class="box-title">
								<h3>
									<i class='fas fa-ban'></i>Pending Crates</h3>
								<!--<div class="actions">
									<a href="#new-task" data-toggle="modal" class='btn btn--icon'>
										<i class="fa fa-plus-circle"></i>Add Task</a>
								</div>-->
							</div>
							</br>
							<div class="pull-left">
						<ul class="stats">
						
							<li class='brown'>
								<i class='fas fa-female' style='font-size:36px'></i>
								<div class="details">
									<span class="big">Part Name</span>
									<span>Line 1</span>
								</div>
							</li>
							
			
							<li class='satgreen'>
								<i class='fas fa-female' style='font-size:36px'></i>
								<div class="details">
									<span class="big">Part Name</span>
									<span>Line 2</span>
								</div>
							</li>
							<li class='blue'>
								<i class='fas fa-female' style='font-size:36px'></i>
								<div class="details">
									<span class="big">Part Name</span>
									<span>Line 3</span>
								</div>
							</li>
						</ul>
					</div>
								
						</div>
					</div>
					
				</div>
			</div>
		</div>