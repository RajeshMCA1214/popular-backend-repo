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

	<!-- Bootbox -->
	<script src="js/plugins/bootbox/jquery.bootbox.js"></script>
	
	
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
{literal}	
<!-- Styles -->
<style>
  body {
  font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif, "Apple Color Emoji", "Segoe UI Emoji", "Segoe UI Symbol";
}

#chartdiv {
  width: 100%;
  height: 400px;
}
#chartdiv2 {
  width: 100%;
  height: 300px;
}
#chartdiv1 {
  width: 100%;
  height: 300px;
}
</style>
{/literal}
<!-- Resources -->

<!-- Resources -->
<script src="amcharts/core.js"></script>
<script src="amcharts/charts.js"></script>
<script src="amcharts/animated.js"></script>

{literal}
<script>

// Create chart instance
var chart = am4core.create("chartdiv", am4charts.XYChart);

// Set up data source
chart.dataSource.url = "./dashboard-api/monthproduction_api.php";

// Create axes
var categoryAxis = chart.xAxes.push(new am4charts.CategoryAxis());
categoryAxis.dataFields.category = "date";
categoryAxis.fontSize =12;

// Create value axis
var valueAxis = chart.yAxes.push(new am4charts.ValueAxis());
// Create series
var series1 = chart.series.push(new am4charts.LineSeries());
series1.dataFields.valueY = "NPMWLC 3B413 AE";
series1.dataFields.categoryX = "date";
series1.name = "NPMWLC 3B413 AE";
series1.strokeWidth = 3;
series1.tensionX = 0.7;
series1.stroke = am4core.color('#FF9671');
series1.fill = am4core.color('#FF9671');
series1.bullets.push(new am4charts.CircleBullet());

var series2 = chart.series.push(new am4charts.LineSeries());
series2.dataFields.valueY = "NPMWLC 3B413 PA";
series2.dataFields.categoryX = "date";
series2.name = "NPMWLC 3B413 PA";
series2.strokeWidth = 3;
series2.tensionX = 0.7;
series2.stroke = am4core.color('#FBC02D');
series2.fill = am4core.color('#FBC02D');
series2.bullets.push(new am4charts.CircleBullet());

var series3 = chart.series.push(new am4charts.LineSeries());
series3.dataFields.valueY = "NPMWLC 3B413 HE";
series3.dataFields.categoryX = "date";
series3.name = "NPMWLC 3B413 HE";
series3.strokeWidth = 3;
series3.tensionX = 0.7;
series3.bullets.push(new am4charts.CircleBullet());


var series4 = chart.series.push(new am4charts.LineSeries());
series4.dataFields.valueY = "NPMWLC 3B413 FD";
series4.dataFields.categoryX = "date";
series4.name = "NPMWLC 3B413 FD";
series4.strokeWidth = 3;
series4.tensionX = 0.7;
series4.stroke = am4core.color('#55CC88');
series4.fill = am4core.color('#55CC88');
series4.bullets.push(new am4charts.CircleBullet());
chart.legend.fontSize =14;
// Add legend
chart.legend = new am4charts.Legend();
// Add cursor
chart.cursor = new am4charts.XYCursor();
</script>

<script>
// Create chart instance
var chart2 = am4core.create("chartdiv2", am4charts.PieChart);

chart2.dataSource.url = "./dashboard-api/todayproduction_api.php";
alert(chart2.dataSource.url);
// Add and configure Series
var pieSeries2 = chart2.series.push(new am4charts.PieSeries());
pieSeries2.dataFields.value = "part_count";
pieSeries2.dataFields.category = "part_code";
/*
var colorSet = new am4core.ColorSet();
colorSet.list = ["#0A8AD8","#FF9671","#55CC88","#FBC02D"].map(function(color) {
  return new am4core.color(color);
});
pieSeries.colors = colorSet;
*/
pieSeries2.labels.template.disabled = true;
pieSeries2.ticks.template.disabled = true;

chart2.legend = new am4charts.Legend();
chart2.legend.position = "right";
chart2.legend.fontSize =12;
	 </script>
<script>
	
// Create chart instance
am4core.useTheme(am4themes_animated);
var chart1 = am4core.create("chartdiv1", am4charts.PieChart3D);
chart1.hiddenState.properties.opacity = 0;
chart1.dataSource.url = "./dashboard-api/weeklyproduction_api.php";


// Add and configure Series
var pieSeries1 = chart1.series.push(new am4charts.PieSeries3D());

/* Modify chart's colors
chart.colors.list = [
  am4core.color("#845EC2"),
  am4core.color("#D65DB1"),
  am4core.color("#FF6F91"),
  am4core.color("#FF9671"),
  am4core.color("#FFC75F"),
  am4core.color("#F9F871"),
];
*/

var colorSet = new am4core.ColorSet();
colorSet.list = ["#D65DB1", "#FBC02D","#845EC2", "#FF9671", "#FFC75F"].map(function(color) {
  return new am4core.color(color);
});
pieSeries1.colors = colorSet;

pieSeries1.dataFields.value = "part_count";
pieSeries1.dataFields.category = "part_code";
pieSeries1.labels.template.disabled = true;
pieSeries1.ticks.template.disabled = true;


chart1.legend = new am4charts.Legend();
chart1.legend.position = "right";
chart1.legend.fontSize =12;

chart1.innerRadius = am4core.percent(50);

var label1 = pieSeries1.createChild(am4core.Label);
label1.text = "Total: {values.value.sum}";
label1.horizontalCenter = "middle";
label1.verticalCenter = "middle";
label1.fontSize =20;
	 </script>
{/literal}
	
	

	
	
<div class="container-fluid" id="content">	

<div id="left" class='force-full no-resize'>
<br />
				<img src="img/superautoforgelogo.png" alt="Galaxy Software- Star Labels" class='retina-ready' style="margin-left:10px;"  width="180px" height="50px">
		<!--	<div class="subnav">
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
			</div>-->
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
					<span class="big">{$smarty.now|date_format:'%B %e, %Y'}</span>
					<span>{$smarty.now|date_format:'%H:%M'}</span>
				</div>
							</li>
						</ul>
					</div>
				</div>
				
				<div class="row">
					<div class="col-sm-12">
						<div class="box box-color box-small box-bordered teal">
							<div class="box-title">
								<h3>
									<i class="fa fa-bar-chart-o"></i>
									Month Production
								</h3>
								
							</div>
							<div id="chartdiv"></div>
						</div>
					</div>
					
					
					
				</div>
			<div class="row">
					<div class="col-sm-6">
						<div class="box box-color   box-small box-bordered red">
							<div class="box-title">
								<h3>
									<i class="fa fa-bar-chart-o"></i>
									Week Production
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
							<div id="chartdiv1"></div>
						</div>
					</div>
					
					<div class="col-sm-6">
					
						<div class="box box-color box-small box-bordered green">
							<div class="box-title">
								<h3>
									<i class="fa fa-check"></i>Today Production</h3>
								<!--<div class="actions">
									<a href="#new-task" data-toggle="modal" class='btn btn--icon'>
										<i class="fa fa-plus-circle"></i>Add Task</a>
								</div>-->
							</div>
								<div id="chartdiv2"></div>
						</div>
					</div>
					
				</div>
					
					<div class="row">
					<div class="col-sm-12">
						<div class="box">
							<div class="box-title">
								<h3>
									<i class="fa fa-table"></i>
									Today Production
								</h3>
							</div>
							<div class="box-content nopadding">
								<table class="table table-hover table-nomargin table-bordered">
									<thead>
										<tr>
											<th >Sl.No</th>
											<th>Line No</th>
											<th>Shift</th>
											<th>Part Code</th>
											<th>Part Name</th>
											<th class='hidden-350'>Production Plan</th>
											<th class='hidden-1024'>Total Quantity</th>
											</tr>
									</thead>
									<tbody>
									
								{foreach from=$TodayRes item=lists}
									<tr id="{$h++}">
										<td>{$h}</td>
										<td >{$lists.line_no}</td>
										<td>{$lists.shift_name}</td>
										<td >{$lists.part_code}</td>
										<td>{$lists.part_name}</td>
										<td>{$lists.production_plan}</td>
										<td align="right">{$lists.Total}</td>
										
									</tr>
								{foreachelse}
										<tr>
										<td colspan="7" align="center"> No Records Found</td>
										</tr>
									{/foreach}
									</tbody>
									</table>
							</div>
						</div>
					</div>
				</div>
					
					
				<div class="row">
					<div class="col-sm-12">
						<div class="box">
							<div class="box-title">
								<h3>
									<i class="fa fa-table"></i>
									Weekly Production
								</h3>
							</div>
							<div class="box-content nopadding">
								<table class="table table-hover table-nomargin table-bordered">
									<thead>
										<tr>
											<th >Sl NO</th>
											<th>Part Name</th>
											<th>Part Code</th>
											<th class='hidden-350'>Production Plan</th>
											<th class='hidden-1024'>Total Quantity</th>
											</tr>
									</thead>
									<tbody>
									
								{foreach from=$WeeklyRes item=lists}
									<tr id="{$i++}">
										<td>{$i}</td>
									<td >{$lists.part_name}</td>
										<td>{$lists.part_code}</td>
										<td>{$lists.production_plan}</td>
										<td align="right">{$lists.Total}</td>
										
									</tr>
									{foreachelse}
										<tr>
										<td colspan="5" align="center"> No Records Found</td>
										</tr>
								
									{/foreach}
									</tbody>
									</table>
							</div>
						</div>
					</div>
				</div>
				
					<div class="row">
					<div class="col-sm-12">
						<div class="box">
							<div class="box-title">
								<h3>
									<i class="fa fa-table"></i>
									Monthly Production
								</h3>
							</div>
							<div class="box-content nopadding">
								<table class="table table-hover table-nomargin table-bordered">
									<thead>
										<tr>
											<th >Sl NO</th>
											<th>Part Name</th>
											<th>Part Code</th>
											<th class='hidden-350'>Production Plan</th>
											<th class='hidden-1024'>Total Quantity</th>
											</tr>
									</thead>
									<tbody>
									
								{foreach from=$MonthlyRes item=lists}
									<tr id="{$j++}">
										<td>{$j}</td>
										<td >{$lists.part_name}</td>
										<td>{$lists.part_code}</td>
										<td>{$lists.production_plan}</td>
										<td align="right">{$lists.Total}</td>
										
									</tr>
									{foreachelse}
										<tr>
										<td colspan="5" align="center"> No Records Found</td>
										</tr>
									{/foreach}
									</tbody>
									</table>
							</div>
						</div>
					</div>
				</div>
				</div>
		
