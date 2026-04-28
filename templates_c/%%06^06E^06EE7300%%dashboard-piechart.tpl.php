<?php /* Smarty version 2.6.25, created on 2023-04-28 14:53:41
         compiled from dashboard-piechart.tpl */ ?>
<?php require_once(SMARTY_CORE_DIR . 'core.load_plugins.php');
smarty_core_load_plugins(array('plugins' => array(array('function', 'math', 'dashboard-piechart.tpl', 504, false),array('modifier', 'date_format', 'dashboard-piechart.tpl', 585, false),)), $this); ?>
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


<?php echo '
<!-- Styles -->
<style>
#chartdiv2 {
  width: 100%;
  height: 300px;
}
</style>
'; ?>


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

// Create chart instance
var chart = am4core.create("chartdiv2", am4charts.XYChart);
chart.scrollbarX = new am4core.Scrollbar();

// Add data
chart.data = [{
  "country": "USA",
  "visits": 3025
}, {
  "country": "China",
  "visits": 1882
}, {
  "country": "Japan",
  "visits": 1809
}, {
  "country": "German",
  "visits": 1322
}, {
  "country": "UK",
  "visits": 1122
}, {
  "country": "France",
  "visits": 1114
}, {
  "country": "India",
  "visits": 984
}, {
  "country": "Spain",
  "visits": 711
}, {
  "country": "Nether",
  "visits": 665
}, {
  "country": "Russia",
  "visits": 580
}, {
  "country": "Korea",
  "visits": 443
}, {
  "country": "Canada",
  "visits": 441
}];

// Create axes
var categoryAxis = chart.xAxes.push(new am4charts.CategoryAxis());
categoryAxis.dataFields.category = "country";
categoryAxis.renderer.grid.template.location = 0;
categoryAxis.renderer.minGridDistance = 30;
categoryAxis.renderer.labels.template.horizontalCenter = "right";
categoryAxis.renderer.labels.template.verticalCenter = "middle";
categoryAxis.renderer.labels.template.rotation = 270;
categoryAxis.tooltip.disabled = true;
categoryAxis.renderer.minHeight = 110;

var valueAxis = chart.yAxes.push(new am4charts.ValueAxis());
valueAxis.renderer.minWidth = 50;

// Create series
var series = chart.series.push(new am4charts.ColumnSeries());
series.sequencedInterpolation = true;
series.dataFields.valueY = "visits";
series.dataFields.categoryX = "country";
series.tooltipText = "[{categoryX}: bold]{valueY}[/]";
series.columns.template.strokeWidth = 0;

series.tooltip.pointerOrientation = "vertical";

series.columns.template.column.cornerRadiusTopLeft = 10;
series.columns.template.column.cornerRadiusTopRight = 10;
series.columns.template.column.fillOpacity = 0.8;

// on hover, make corner radiuses bigger
var hoverState = series.columns.template.column.states.create("hover");
hoverState.properties.cornerRadiusTopLeft = 0;
hoverState.properties.cornerRadiusTopRight = 0;
hoverState.properties.fillOpacity = 1;

series.columns.template.adapter.add("fill", function(fill, target) {
  return chart.colors.getIndex(target.dataItem.index);
});

// Cursor
chart.cursor = new am4charts.XYCursor();

}); // end am4core.ready()
</script>

<!-- HTML -->
'; ?>


<?php echo '
<!-- Chart code -->
<style>
#chartdiv1 {
  width: 100%;
  height: 300px;
}
</style>	
'; ?>
						
<script src="https://cdn.amcharts.com/lib/4/core.js"></script>
<script src="https://cdn.amcharts.com/lib/4/charts.js"></script>
<script src="https://cdn.amcharts.com/lib/4/themes/animated.js"></script>
<?php echo '
<script>
am4core.ready(function() {

// Themes begin
am4core.useTheme(am4themes_animated);
// Themes end



var chart = am4core.create(\'chartdiv1\', am4charts.XYChart)
chart.colors.step = 2;

chart.legend = new am4charts.Legend()
chart.legend.position = \'top\'
chart.legend.paddingBottom = 20
chart.legend.labels.template.maxWidth = 95

var xAxis = chart.xAxes.push(new am4charts.CategoryAxis())
xAxis.dataFields.category = \'category\'
xAxis.renderer.cellStartLocation = 0.1
xAxis.renderer.cellEndLocation = 0.9
xAxis.renderer.grid.template.location = 0;

var yAxis = chart.yAxes.push(new am4charts.ValueAxis());
yAxis.min = 0;

function createSeries(value, name) {
    var series = chart.series.push(new am4charts.ColumnSeries())
    series.dataFields.valueY = value
    series.dataFields.categoryX = \'category\'
    series.name = name

    series.events.on("hidden", arrangeColumns);
    series.events.on("shown", arrangeColumns);

    var bullet = series.bullets.push(new am4charts.LabelBullet())
    bullet.interactionsEnabled = false
    bullet.dy = 30;
    bullet.label.text = \'{valueY}\'
    bullet.label.fill = am4core.color(\'#ffffff\')

    return series;
}

chart.data = [
    {
        category: \'Place #1\',
        first: 40,
        second: 55,
        third: 60
    },
    {
        category: \'Place #2\',
        first: 30,
        second: 78,
        third: 69
    },
    {
        category: \'Place #3\',
        first: 27,
        second: 40,
        third: 45
    },
    {
        category: \'Place #4\',
        first: 50,
        second: 33,
        third: 22
    }
]


createSeries(\'first\', \'The First\');
createSeries(\'second\', \'The Second\');
createSeries(\'third\', \'The Third\');

function arrangeColumns() {

    var series = chart.series.getIndex(0);

    var w = 1 - xAxis.renderer.cellStartLocation - (1 - xAxis.renderer.cellEndLocation);
    if (series.dataItems.length > 1) {
        var x0 = xAxis.getX(series.dataItems.getIndex(0), "categoryX");
        var x1 = xAxis.getX(series.dataItems.getIndex(1), "categoryX");
        var delta = ((x1 - x0) / chart.series.length) * w;
        if (am4core.isNumber(delta)) {
            var middle = chart.series.length / 2;

            var newIndex = 0;
            chart.series.each(function(series) {
                if (!series.isHidden && !series.isHiding) {
                    series.dummyData = newIndex;
                    newIndex++;
                }
                else {
                    series.dummyData = chart.series.indexOf(series);
                }
            })
            var visibleCount = newIndex;
            var newMiddle = visibleCount / 2;

            chart.series.each(function(series) {
                var trueIndex = chart.series.indexOf(series);
                var newIndex = series.dummyData;

                var dx = (newIndex - trueIndex + middle - newMiddle) * delta

                series.animate({ property: "dx", to: dx }, series.interpolationDuration, series.interpolationEasing);
                series.bulletsContainer.animate({ property: "dx", to: dx }, series.interpolationDuration, series.interpolationEasing);
            })
        }
    }
}

}); // end am4core.ready()
</script>
'; ?>

<!-- HTML -->

<?php echo '

<!-- Styles -->
<style>
#chartdiv3 {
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

// Create chart instance
var chart = am4core.create("chartdiv3", am4charts.PieChart);

// Add data
chart.data = [ {
  "country": "Lithuania",
  "litres": 501.9
}, {
  "country": "Czechia",
  "litres": 301.9
}, {
  "country": "Ireland",
  "litres": 201.1
}, {
  "country": "Germany",
  "litres": 165.8
}, {
  "country": "Australia",
  "litres": 139.9
}, {
  "country": "Austria",
  "litres": 128.3
}, {
  "country": "UK",
  "litres": 99
}
];

// Add and configure Series
var pieSeries = chart.series.push(new am4charts.PieSeries());
pieSeries.dataFields.value = "litres";
pieSeries.dataFields.category = "country";
pieSeries.slices.template.stroke = am4core.color("#fff");
pieSeries.slices.template.strokeOpacity = 1;

// This creates initial animation
pieSeries.hiddenState.properties.opacity = 1;
pieSeries.hiddenState.properties.endAngle = -90;
pieSeries.hiddenState.properties.startAngle = -90;

chart.hiddenState.properties.radius = am4core.percent(0);


}); // end am4core.ready()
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
						<span>Pick Count</span>
						
						
					</a>
				</div>
				<div class="subnav-content">
					<div class="pagestats">
						<span class="left"><?php echo $this->_tpl_vars['TotalCount']['0']['TOTALCNT']; ?>
</span>
						<span class="spark" id="balance" sparkType="bar" sparkBarColor="#ff7f66"></span>
					</div>
				</div>
			</div>
			
			<div class="subnav">
				<div class="subnav-title">
					<a href="#" class='toggle-subnav'>
						<i class="fa fa-angle-down"></i>
						<span>Today Pick Status</span>
					</a>
				</div>
				<div class="subnav-content">
				    <div class="pagestats bar">
						<span>Not Assigned: <?php echo smarty_function_math(array('assign' => ($this->_tpl_vars['NA']),'equation' => "(x / y) * 100",'y' => $this->_tpl_vars['TotalCount']['0']['TOTALCNT'],'x' => $this->_tpl_vars['NACount']['0']['NOTASSIGNEDCNT'],'format' => "%.2f"), $this);?>
 %</span>
						<div class="progress small">
								<div class="bar" style="width:<?php echo smarty_function_math(array('assign' => ($this->_tpl_vars['NA']),'equation' => "(x / y) * 100",'y' => $this->_tpl_vars['TotalCount']['0']['TOTALCNT'],'x' => $this->_tpl_vars['NACount']['0']['NOTASSIGNEDCNT'],'format' => "%.2f"), $this);?>
%"></div>
								
						</div>
					</div>
					<div class="pagestats bar">
						<span>Pending: <?php echo smarty_function_math(array('assign' => ($this->_tpl_vars['pending']),'equation' => "(x / y) * 100",'y' => $this->_tpl_vars['TotalCount']['0']['TOTALCNT'],'x' => $this->_tpl_vars['PendingCount']['0']['PENDINGCNT'],'format' => "%.2f"), $this);?>
 %</span>
						<div class="progress small">
							<div class="bar bar-lightgrey" style="width:<?php echo smarty_function_math(array('assign' => ($this->_tpl_vars['pending']),'equation' => "(x / y) * 100",'y' => $this->_tpl_vars['TotalCount']['0']['TOTALCNT'],'x' => $this->_tpl_vars['PendingCount']['0']['PENDINGCNT'],'format' => "%.2f"), $this);?>
%"></div>
						</div>
					</div>
					<div class="pagestats bar">
						<span>Completed: <?php echo smarty_function_math(array('assign' => ($this->_tpl_vars['completed']),'equation' => "(x / y) * 100",'y' => $this->_tpl_vars['TotalCount']['0']['TOTALCNT'],'x' => $this->_tpl_vars['CompletedCount']['0']['COMPLETEDCNT'],'format' => "%.2f"), $this);?>
 %</span>
						<div class="progress small">
							<div class="bar bar-green" style="width:<?php echo smarty_function_math(array('assign' => ($this->_tpl_vars['completed']),'equation' => "(x / y) * 100",'y' => $this->_tpl_vars['TotalCount']['0']['TOTALCNT'],'x' => $this->_tpl_vars['CompletedCount']['0']['COMPLETEDCNT'],'format' => "%.2f"), $this);?>
%"></div>
						</div>
					</div>
					<div class="pagestats bar">
						<span>Cancelled: <?php echo smarty_function_math(array('assign' => ($this->_tpl_vars['cancelled']),'equation' => "(x / y) * 100",'y' => $this->_tpl_vars['TotalCount']['0']['TOTALCNT'],'x' => $this->_tpl_vars['CancelledCount']['0']['CANCELLEDCNT'],'format' => "%.2f"), $this);?>
 %</span>
						<div class="progress small">
							<div class="bar bar-lightred" style="width:<?php echo smarty_function_math(array('assign' => ($this->_tpl_vars['cancelled']),'equation' => "(x / y) * 100",'y' => $this->_tpl_vars['TotalCount']['0']['TOTALCNT'],'x' => $this->_tpl_vars['CancelledCount']['0']['CANCELLEDCNT'],'format' => "%.2f"), $this);?>
%"></div>
						</div>
					</div>
					
				</div>
			</div>
			<div class="subnav">
				<div class="subnav-title">
					<a href="#" class='toggle-subnav'>
						<i class="fa fa-angle-down"></i>
						<span>Today Pick Count</span>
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
						<h1>Dashboard Analytics</h1>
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
					<div class="col-sm-6">
						<div class="box box-color orange box-bordered">
							<div class="box-title">
								<h3>
									<i class="fa fa-bar-chart-o"></i>
									Storage Location Used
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
							</div>
								<div id="chartdiv3"></div>
							
						</div>
					
					
							
								<div class="row">
					<div class="col-sm-6">
						<div class="box box-color orange box-bordered">
							<div class="box-title">
								<h3>
									<i class="fa fa-bar-chart-o"></i>
									Storage Location Used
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
							</div>
								<div id="chartdiv1"></div>
							
						</div>
					</div></div>
					
					
							
							

					
				
				
			</div>
		</div>
