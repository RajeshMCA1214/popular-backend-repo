<?php /* Smarty version 2.6.25, created on 2026-01-27 17:52:16
         compiled from dashboard-analytics.tpl */ ?>
<?php require_once(SMARTY_CORE_DIR . 'core.load_plugins.php');
smarty_core_load_plugins(array('plugins' => array(array('function', 'math', 'dashboard-analytics.tpl', 489, false),array('modifier', 'date_format', 'dashboard-analytics.tpl', 600, false),array('modifier', 'number_format', 'dashboard-analytics.tpl', 625, false),)), $this); ?>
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
	
<script src="./Amcharts/amcharts/core.js"></script>
<script src="./Amcharts/amcharts/charts.js"></script>
<?php echo '	
<!-- Styles -->
<style>
#chartdiv4 {
  width: 100%;
  height: 300px;
}

#chartdiv3 {
  width: 100%;
  height: 300px;
}

#chartdiv2 {
  width: 100%;
  height: 300px;
}

#chartdiv1 {
  width: 100%;
  height: 300px;
}
#chartdiv5 {
  width: 100%;
  height: 300px;
}

.stat-tiles {
    display: flex;
    flex-wrap: wrap;
    gap: 15px;
    padding: 0;
    margin: 0;
    list-style: none;
}

.stat-tiles li {
    flex: 1 1 220px;
    border-radius: 6px;
}

.stat-tiles li a {
    color: #fff;
    text-decoration: none;
    display: block;
}

.stat-box {
    padding: 18px 15px;
    text-align: center;
}

.stat-count {
    font-size: 34px;
    font-weight: 800;
    line-height: 1;
}

.stat-amount {
    font-size: 14px;
    font-weight: 600;
    opacity: 0.9;
    margin-top: 4px;
}

.stat-title {
    font-size: 12px;
    letter-spacing: 1px;
    text-transform: uppercase;
    margin-top: 8px;
    opacity: 0.85;
}
.split-box {
    display:flex;
    justify-content:space-between;
    align-items:center;
    padding:18px;
}

.split-count { font-size:30px; font-weight:800; display:block; }
.split-title { font-size:12px; text-transform:uppercase; opacity:.85; }
.split-right { font-size:20px; font-weight:600; }

</style>
'; ?>


<?php echo '
<!-- Chart code -->

<script>

var chart = am4core.create("chartdiv3", am4charts.PieChart3D);

chart.dataSource.url = "./Amcharts/todayproduction.php";
//alert(chart.dataSource.url);
// Add data
var pieSeries2 = chart.series.push(new am4charts.PieSeries3D());
pieSeries2.dataFields.value = "total_amount";
pieSeries2.dataFields.category = "pick_category";

var colorSet = new am4core.ColorSet();
colorSet.list = ["#3CB371","#FFD700","#008B8B","#F08080"].map(function(color) {
  return new am4core.color(color);
});
pieSeries2.colors = colorSet;

pieSeries2.labels.template.disabled = true;
pieSeries2.ticks.template.disabled = true;

chart.legend = new am4charts.Legend();
chart.legend.labels.template.text = "[bold {color}]{name} : {value} [/]";
chart.legend.position = "right";
chart.legend.fontSize =12;
</script>
<script>
// Create chart instance
am4core.useTheme(am4themes_animated);
var chart1 = am4core.create("chartdiv4", am4charts.PieChart3D);
chart1.hiddenState.properties.opacity = 0;
chart1.dataSource.url = "./Amcharts/todaycountproduction.php";
// Add and configure Series
var pieSeries1 = chart1.series.push(new am4charts.PieSeries3D());

/* Modify chart\'s colors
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

pieSeries1.dataFields.value = "countvalue";
pieSeries1.dataFields.category = "pick_category";
pieSeries1.labels.template.disabled = true;
pieSeries1.ticks.template.disabled = true;


chart1.legend = new am4charts.Legend();
chart1.legend.labels.template.text = "[bold {color}]{name} : {value} [/]";



chart1.legend.position = "right";
chart1.legend.fontSize =12;

chart1.innerRadius = am4core.percent(50);

var label1 = pieSeries1.createChild(am4core.Label);
label1.text = "Total: {values.value.sum}";
label1.horizontalCenter = "middle";
label1.verticalCenter = "middle";
label1.fontSize =20;
 </script>
<script>
var chart = am4core.create("chartdiv1", am4charts.XYChart3D);
chart.dataSource.url = "./Amcharts/activeCompletedvalue_api.php";
// Create axes
var categoryAxis = chart.xAxes.push(new am4charts.CategoryAxis());
categoryAxis.dataFields.category = "pick_category";
categoryAxis.renderer.labels.template.rotation = 270;
categoryAxis.renderer.labels.template.hideOversized = false;
categoryAxis.renderer.minGridDistance = 20;
categoryAxis.renderer.labels.template.horizontalCenter = "right";
categoryAxis.renderer.labels.template.verticalCenter = "middle";
categoryAxis.tooltip.label.rotation = 270;
categoryAxis.tooltip.label.horizontalCenter = "right";
categoryAxis.tooltip.label.verticalCenter = "middle";

var valueAxis = chart.yAxes.push(new am4charts.ValueAxis());
valueAxis.title.text = "Count";
valueAxis.title.fontWeight = "bold";

var colorSet = new am4core.ColorSet();
colorSet.list = ["#D65DB1", "#FBC02D","#845EC2", "#FF9671", "#FFC75F"].map(function(color) {
  return new am4core.color(color);
});
pieSeries1.colors = colorSet;
// Create series
var series = chart.series.push(new am4charts.ColumnSeries3D());
series.dataFields.valueY = "completed_total_amt";
series.dataFields.categoryX = "pick_category";
series.name = "pick_status";
series.tooltipText ="{categoryX}: [bold]{valueY}[/]";

series.columns.template.fillOpacity = .8;

var columnTemplate = series.columns.template;
columnTemplate.strokeWidth = 2;
columnTemplate.strokeOpacity = 1;
columnTemplate.stroke = am4core.color("#FFFFFF");

columnTemplate.adapter.add("fill", function(fill, target) {
  return chart.colors.getIndex(target.dataItem.index);
})

columnTemplate.adapter.add("stroke", function(stroke, target) {
  return chart.colors.getIndex(target.dataItem.index);
})

chart.cursor = new am4charts.XYCursor();
 // end am4core.ready()
</script>

<script>
am4core.ready(function() {

var chart = am4core.create("chartdiv2", am4charts.PieChart);
chart.dataSource.url = "./Amcharts/completedproduction_api.php";

chart.radius = am4core.percent(70);
chart.innerRadius = am4core.percent(40);
chart.startAngle = 180;
chart.endAngle = 360;  

var series = chart.series.push(new am4charts.PieSeries());
series.dataFields.value = "Complted";
series.dataFields.category = "pick_category";

var colorSet = new am4core.ColorSet();
colorSet.list = ["#0A8AD8","#FF9671","#55CC88","#FBC02D"].map(function(color) {
  return new am4core.color(color);
});
series.colors = colorSet;


series.slices.template.cornerRadius = 10;
series.slices.template.innerCornerRadius = 7;
series.slices.template.draggable = true;
series.slices.template.inert = true;
series.alignLabels = false;

series.hiddenState.properties.startAngle = 90;
series.hiddenState.properties.endAngle = 90;

chart.legend = new am4charts.Legend();
chart.legend.labels.template.text = "[bold {color}]{name} : {value} [/]";

}); 
</script>
<script>

var chart = am4core.create("chartdiv5", am4charts.XYChart);
chart.dataSource.url = "./Amcharts/monthwisepickerwisecount_api.php";


chart.padding(40, 40, 40, 40);

var categoryAxis = chart.xAxes.push(new am4charts.CategoryAxis());
categoryAxis.renderer.grid.template.location = 0;
categoryAxis.dataFields.category = "username";
categoryAxis.renderer.minGridDistance = 60;
categoryAxis.renderer.inversed = true;
categoryAxis.renderer.grid.template.disabled = true;

var valueAxis = chart.yAxes.push(new am4charts.ValueAxis());
valueAxis.min = 0;
valueAxis.extraMax = 0.1;
//valueAxis.rangeChangeEasing = am4core.ease.linear;
//valueAxis.rangeChangeDuration = 1500;

var series = chart.series.push(new am4charts.ColumnSeries());
series.dataFields.categoryX = "username";
series.dataFields.valueY = "countvalue";

var colorSet = new am4core.ColorSet();
colorSet.list = ["#0A8AD8","#FF9671","#55CC88","#FBC02D"].map(function(color) {
  return new am4core.color(color);
});
series.colors = colorSet;

series.tooltipText = "{valueY.value}"
series.columns.template.strokeOpacity = 0;
series.columns.template.column.cornerRadiusTopRight = 10;
series.columns.template.column.cornerRadiusTopLeft = 10;
//series.interpolationDuration = 1500;
//series.interpolationEasing = am4core.ease.linear;
var labelBullet = series.bullets.push(new am4charts.LabelBullet());
labelBullet.label.verticalCenter = "bottom";
labelBullet.label.dy = -10;
labelBullet.label.text = "{values.valueY.workingValue.formatNumber(\'#.\')}";

chart.zoomOutButton.disabled = true;

// as by default columns of the same series are of the same color, we add adapter which takes colors from chart.colors color set
series.columns.template.adapter.add("fill", function (fill, target) {
 return chart.colors.getIndex(target.dataItem.index);
});

setInterval(function () {
 am4core.array.each(chart.data, function (item) {
   item.visits += Math.round(Math.random() * 200 - 100);
   item.visits = Math.abs(item.visits);
 })
 chart.invalidateRawData();
}, 2000)

categoryAxis.sortBySeries = series;
 // end am4core.ready()
</script>
 <script>

var chart = am4core.create("chartdiv6", am4charts.XYChart);
chart.dataSource.url = "./Amcharts/monthuserpickerwisecount_api.php";


chart.padding(40, 40, 40, 40);

var categoryAxis = chart.xAxes.push(new am4charts.CategoryAxis());
categoryAxis.renderer.grid.template.location = 0;
categoryAxis.dataFields.category = "username";
categoryAxis.renderer.minGridDistance = 60;
categoryAxis.renderer.inversed = true;
categoryAxis.renderer.grid.template.disabled = true;

var valueAxis = chart.yAxes.push(new am4charts.ValueAxis());
valueAxis.min = 0;
valueAxis.extraMax = 0.1;
//valueAxis.rangeChangeEasing = am4core.ease.linear;
//valueAxis.rangeChangeDuration = 1500;

var series = chart.series.push(new am4charts.ColumnSeries());
series.dataFields.categoryX = "username";
series.dataFields.valueY = "countvalue";
series.tooltipText = "{valueY.value}"
series.columns.template.strokeOpacity = 0;
series.columns.template.column.cornerRadiusTopRight = 10;
series.columns.template.column.cornerRadiusTopLeft = 10;
//series.interpolationDuration = 1500;
//series.interpolationEasing = am4core.ease.linear;
var labelBullet = series.bullets.push(new am4charts.LabelBullet());
labelBullet.label.verticalCenter = "bottom";
labelBullet.label.dy = -10;
labelBullet.label.text = "{values.valueY.workingValue.formatNumber(\'#.\')}";

chart.zoomOutButton.disabled = true;

// as by default columns of the same series are of the same color, we add adapter which takes colors from chart.colors color set
series.columns.template.adapter.add("fill", function (fill, target) {
 return chart.colors.getIndex(target.dataItem.index);
});

setInterval(function () {
 am4core.array.each(chart.data, function (item) {
   item.visits += Math.round(Math.random() * 200 - 100);
   item.visits = Math.abs(item.visits);
 })
 chart.invalidateRawData();
}, 2000)

categoryAxis.sortBySeries = series;
 // end am4core.ready()
</script>   	 
'; ?>

	
	
<div id="new-task" class="modal fade" tabindex="-1" role="dialog">
		<div class="modal-dialog">
			<div class="modal-content">
				<div class="modal-header">
					<button type="button" class="close" data-dismiss="modal" aria-hidden="true">?</button>
					<h4 class="modal-title" id="myModalLabel">Add new task</h4>
				</div>
				<form action="#" class='new-task-form form-horizontal form-bordered'>
					<div class="modal-body nopadding">
						<div class="form-group">
							<label for="tasktitel" class="col-sm-3 control-label">Icon</label>
							<div class="col-sm-9">
								
							</div>
						</div>
						<div class="form-group">
							<label for="task-name" class="col-sm-3 control-label">Task</label>
							<div class="col-sm-9">
								<input type="text" name="task-name">
							</div>
						</div>
						<div class="form-group">
							<label for="tasktitel" class="col-sm-3 control-label"></label>
							<div class="col-sm-9">
								<label class="checkbox">
									<input type="checkbox" name="task-bookmarked" value="yep">Mark as important</label>
							</div>
						</div>
					</div>
					<div class="modal-footer">
						<input type="submit" class="btn btn-primary" value="Add task">
					</div>
				</form>
			</div>
		</div>
	</div>
	
	
<div class="container-fluid" id="content">	
<div id="left" class='force-full no-resize'>
				<img src="./img/popular-logo.png" width="200" height="70" />
			<div class="subnav">
				<div class="subnav-title">
					<a href="#" class='toggle-subnav'>
						<i class="fa fa-angle-down"></i>
						<span>Today Total</span>
						</br>
						<span>Picked Count</span>
						
						
					</a>
				</div>
				<div class="subnav-content">
					<div class="pagestats">
						<span class="left"><?php echo $this->_tpl_vars['TotalCountpicked']['0']['TOTALCOMPLETED']; ?>
</span>
						<span class="spark" id="balance" sparkType="bar" sparkBarColor="#ff7f66"></span>
					</div>
				</div>
			</div>
			
			<div class="subnav">
				<div class="subnav-title">
					<a href="#" class='toggle-subnav'>
						<i class="fa fa-angle-down"></i>
						<span>Today Picked Status</span>
					</a>
				</div>
				<div class="subnav-content">
				<?php if ($this->_tpl_vars['TotalCount']['0']['TOTALCNT'] != '0'): ?>
				    <div class="pagestats bar">
						<span>  Not Assigned: <?php echo smarty_function_math(array('assign' => ($this->_tpl_vars['NA']),'equation' => "(x / y) * 100",'y' => $this->_tpl_vars['TotalCount']['0']['TOTALCNT'],'x' => $this->_tpl_vars['NACount']['0']['NOTASSIGNEDCNT'],'format' => "%.2f"), $this);?>
 %  </span>
						<div class="progress small">
								<div class="bar" style="width:<?php echo smarty_function_math(array('assign' => ($this->_tpl_vars['NA']),'equation' => "(x / y) * 100",'y' => $this->_tpl_vars['TotalCount']['0']['TOTALCNT'],'x' => $this->_tpl_vars['NACount']['0']['NOTASSIGNEDCNT'],'format' => "%.2f"), $this);?>
%"></div>
						</div>
						<?php else: ?>
						 <div class="pagestats bar">
						 <span>  Not Assigned:</span>
						<div class="progress small">
							<div class="bar" style="width:0%"></div>
						</div>
					<?php endif; ?>
							
					</div>
					
					<?php if ($this->_tpl_vars['TotalCount']['0']['TOTALCNT'] != '0'): ?>
					<div class="pagestats bar">
						
						<?php else: ?>
						 <div class="pagestats bar">
						 <span>Pending:</span>
						
					<?php endif; ?>
					</div>
					<?php if ($this->_tpl_vars['TotalCount']['0']['TOTALCNT'] != '0'): ?>
					<div class="pagestats bar">
						<span>Completed: <?php echo smarty_function_math(array('assign' => ($this->_tpl_vars['completed']),'equation' => "(x / y) * 100",'y' => $this->_tpl_vars['TotalCount']['0']['TOTALCNT'],'x' => $this->_tpl_vars['CompletedCount']['0']['COMPLETEDCNT'],'format' => "%.2f"), $this);?>
 %</span>
						<div class="progress small">
							<div class="bar bar-green" style="width:<?php echo smarty_function_math(array('assign' => ($this->_tpl_vars['completed']),'equation' => "(x / y) * 100",'y' => $this->_tpl_vars['TotalCount']['0']['TOTALCNT'],'x' => $this->_tpl_vars['CompletedCount']['0']['COMPLETEDCNT'],'format' => "%.2f"), $this);?>
%"></div>
						</div>
						<?php else: ?>
						 <div class="pagestats bar">
						 <span>Completed:</span>
						<div class="progress small">
							<div class="bar" style="width:0%"><?php echo smarty_function_math(array('assign' => ($this->_tpl_vars['completed']),'equation' => "(x / y) * 100",'y' => $this->_tpl_vars['TotalCount']['0']['TOTALCNT'],'x' => $this->_tpl_vars['CompletedCount']['0']['COMPLETEDCNT'],'format' => "%.2f"), $this);?>
</div>
						</div>
					<?php endif; ?>
					</div>
					<?php if ($this->_tpl_vars['TotalCount']['0']['TOTALCNT'] != '0'): ?>
					<div class="pagestats bar">
						<span>Cancelled: <?php echo smarty_function_math(array('assign' => ($this->_tpl_vars['cancelled']),'equation' => "(x / y) * 100",'y' => $this->_tpl_vars['TotalCount']['0']['TOTALCNT'],'x' => $this->_tpl_vars['CancelledCount']['0']['CANCELLEDCNT'],'format' => "%.2f"), $this);?>
 %</span>
						<div class="progress small">
							<div class="bar bar-lightred" style="width:<?php echo smarty_function_math(array('assign' => ($this->_tpl_vars['cancelled']),'equation' => "(x / y) * 100",'y' => $this->_tpl_vars['TotalCount']['0']['TOTALCNT'],'x' => $this->_tpl_vars['CancelledCount']['0']['CANCELLEDCNT'],'format' => "%.2f"), $this);?>
%"></div>
						</div>
						<?php else: ?>
						 <div class="pagestats bar">
						 <span>Completed:</span>
						<div class="progress small">
							<div class="bar" style="width:0%"></div>
						</div>
					<?php endif; ?>
					</div>
					
				</div>
			</div>
			<div class="subnav">
				<div class="subnav-title">
					<a href="#" class='toggle-subnav'>
						<i class="fa fa-angle-down"></i>
						<span>Today Picked Count</span>
					</a>
				</div>
				<div class="subnav-content">
					<ul class="quickstats">
						<li>
							<span class="value"><?php echo $this->_tpl_vars['LocalCount']['0']['LOCALCNT']; ?>
</span>
							<span class="name">Local</span>
						</li>
						<li>
							<span class="value"><?php echo $this->_tpl_vars['BookingCount']['0']['OUTSTNCNT']; ?>
</span>
							<span class="name">Booking</span>
						</li>
						<li>
							<span class="value"><?php echo $this->_tpl_vars['CourierCount']['0']['COURIERCNT']; ?>
</span>
							<span class="name">Courier</span>
						</li>
						<li>
							<span class="value"><?php echo $this->_tpl_vars['TownCount']['0']['TOWNCNT']; ?>
</span>
							<span class="name">Town</span>
						</li>
						
					</ul>
				</div>
			</div>
		</div>



		<div id="main">
			<div class="container-fluid">
				<div class="page-header">
					<div class="pull-left">
						<h1>Dashboard Analytics &nbsp; <span style="font-size:14px;">
						<?php if ($this->_supers['session']['USER_GROUP'] == 'Super Admin' || $this->_supers['session']['USER_GROUP'] == 'Manager'): ?>
						<a href="dashboard.php">Today</a></span></h1>
						<?php endif; ?>
					</div>
					<div class="pull-right">
						<ul class="stats">
							
							<li class='satgreen long'>
								<i class="fa fa-thumb-tack"></i>
								<div class="details">
                                <span class='big'><?php echo $this->_tpl_vars['TotalCount']['0']['TOTALCNT']; ?>
</span>
                            <span class='name'>Today Totall Count</span>
									
								</div>
							</li>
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
				</div><hr />
				<div class="row">
					<div class="col-sm-12" style="margin-bottom: 30%;">
					
					
				<ul class="checkbox-tiles stat-tiles">

    <!-- TODAY -->

<li class="btn-primary long split">
    <a href="#">
        <div class="split-box">
            <div class="split-left">
                <span class="split-count"><?php echo $this->_tpl_vars['CancelledPickCount']['0']['CancelledCount']; ?>
</span>
                <span class="split-title">Today Cancelled</span>
            </div>
            <div class="split-right">
                &#8377; <?php echo ((is_array($_tmp=$this->_tpl_vars['CancelledPickCount']['0']['CancelledTotal'])) ? $this->_run_mod_handler('number_format', true, $_tmp, 2) : number_format($_tmp, 2)); ?>

            </div>
        </div>
    </a>
</li>
    <!-- YESTERDAY -->
	
	<li class="btn-success long split">
    <a href="#">
        <div class="split-box">
            <div class="split-left">
                <span class="split-count"><?php echo $this->_tpl_vars['yesCancelledPickCount']['0']['CancelledCount']; ?>
</span>
                <span class="split-title">Yesterday Cancelled</span>
            </div>
            <div class="split-right">
                &#8377; <?php echo ((is_array($_tmp=$this->_tpl_vars['yesCancelledPickCount']['0']['CancelledTotal'])) ? $this->_run_mod_handler('number_format', true, $_tmp, 2) : number_format($_tmp, 2)); ?>

            </div>
        </div>
    </a>
</li>


    <!-- THIS MONTH -->
	
		<li class="btn-warning long split">
    <a href="#">
        <div class="split-box">
            <div class="split-left">
                <span class="split-count"><?php echo $this->_tpl_vars['ThismonthCancelledPickCount']['0']['CancelledCount']; ?>
</span>
                <span class="split-title">This Month Cancelled</span>
            </div>
            <div class="split-right">
                &#8377; <?php echo ((is_array($_tmp=$this->_tpl_vars['ThismonthCancelledPickCount']['0']['CancelledTotal'])) ? $this->_run_mod_handler('number_format', true, $_tmp, 2) : number_format($_tmp, 2)); ?>

            </div>
        </div>
    </a>
</li>
  

    <!-- LAST MONTH -->
	
	
			<li class="btn-danger long split">
    <a href="#">
        <div class="split-box">
            <div class="split-left">
                <span class="split-count"><?php echo $this->_tpl_vars['LastmonthCancelledPickCount']['0']['CancelledCount']; ?>
</span>
                <span class="split-title">Last Month Cancelled</span>
            </div>
            <div class="split-right">
                &#8377; <?php echo ((is_array($_tmp=$this->_tpl_vars['LastmonthCancelledPickCount']['0']['CancelledTotal'])) ? $this->_run_mod_handler('number_format', true, $_tmp, 2) : number_format($_tmp, 2)); ?>

            </div>
        </div>
    </a>
</li>


</ul>

				
	        <div class="row">
					<div class="col-sm-6">
						<div class="box box-small box-bordered" style="background-color:#C0C0C0;">
							<div class="box-title">
								<h3 style="color:#000000;">
									<i class="fa fa-bar-chart-o" style="color:#000000;"></i>
									Category Wise Value
								</h3>
							</div>
							</div>
								<div id="chartdiv3"></div>
							
						</div>
					<div class="row">
					<div class="col-sm-6">
						<div class="box box-small box-bordered" style="background-color:#C0C0C0;">
							<div class="box-title">
								<h3 style="color:#000000;">
									<i class="fa fa-bar-chart-o" style="color:#000000;"></i>
									Category Wise Count
								</h3>
							</div>
							</div>
								<div id="chartdiv4"></div>
							
						</div>
					</div></div>
							<div class="row">
					<div class="col-sm-6">
						<div class="box box-small box-bordered" style="background-color:#C0C0C0;">
							<div class="box-title">
								<h3 style="color:#000000;">
									<i class="fa fa-bar-chart-o" style="color:#000000;"></i>
									Category Wise Completed Pick Value 
								</h3>
							</div>
							</div>
								<div id="chartdiv1"></div>
						     </div>
								<div class="row">
					<div class="col-sm-6">
						<div class="box box-small box-bordered" style="background-color:#C0C0C0;">
							<div class="box-title">
								<h3 style="color:#000000;">
									<i class="fa fa-bar-chart-o" style="color:#000000;"></i>
									Category Wise Completed Picked List Count
								</h3>
							   </div>
							   </div>
								<div id="chartdiv2"></div>
							
						       </div>
					       </div></div>	
						   <div class="row">
					<div class="col-sm-6">
						<div class="box box-small box-bordered" style="background-color:#C0C0C0;">
							<div class="box-title">
								<h3 style="color:#000000;">
									<i class="fa fa-bar-chart-o" style="color:#000000;"></i>
									Category Wise Month Completed Picker  Value 
								</h3>
							</div>
							</div>
								<div id="chartdiv5"></div>
						     </div>
								<div class="row">
					<div class="col-sm-6">
						<div class="box box-small box-bordered" style="background-color:#C0C0C0;">
							<div class="box-title">
								<h3 style="color:#000000;">
									<i class="fa fa-bar-chart-o" style="color:#000000;"></i>
									Category Wise Month Completed Picker  Count
								</h3>
							   </div>
							   </div>
								<div id="chartdiv6"></div>
							
						       </div>
					       </div></div>
			</div>
		</div>
</div>