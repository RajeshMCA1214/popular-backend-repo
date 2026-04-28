<?php /* Smarty version 2.6.25, created on 2026-01-27 16:49:42
         compiled from dashboard.tpl */ ?>
<?php require_once(SMARTY_CORE_DIR . 'core.load_plugins.php');
smarty_core_load_plugins(array('plugins' => array(array('function', 'math', 'dashboard.tpl', 163, false),array('modifier', 'date_format', 'dashboard.tpl', 298, false),)), $this); ?>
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
<style>
.checkbox-tiles{
    display:flex;
    flex-wrap:wrap;
    gap:16px;
    list-style:none;
    padding:0;
}
.checkbox-tiles .tile{
    width:180px;
    border:1px solid #000;
    border-radius:8px;
    text-align:center;
}
.checkbox-tiles label{
    display:flex;
    flex-direction:column;
    align-items:center;
    padding:12px;
    cursor:pointer;
    color:#000;
    font-weight:600;
}
.checkbox-tiles input{
    width:18px;
    height:18px;
    margin-bottom:8px;
}
.checkbox-tiles img{
    width:50px;
    height:50px;
    margin-bottom:6px;
}
.checkbox-tiles .tile:hover{
    background:#f5f5f5;
}
</style>
'; ?>


<?php echo '
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).on(\'change\', \'.checkbox-tiles input\', function () {
    var category = $(this).data(\'category\');
    var status   = $(this).is(\':checked\') ? 1 : 0;

    $.post(
        \'ajax_update_pick_status.php\',
        {
            category_name: category,
            status: status
        },
        function (response) {
            // if response is JSON string, parse it
            if (typeof response === \'string\') {
                response = JSON.parse(response);
            }

            $(\'#statusMsg\')
                .removeClass(\'alert-danger\')
                .addClass(\'alert-success\')
                .text(response.message)
                .fadeIn();

            setTimeout(function () {
                $(\'#statusMsg\').fadeOut();
            }, 2000);
        },
        \'json\'
    ).fail(function () {
        $(\'#statusMsg\')
            .removeClass(\'alert-success\')
            .addClass(\'alert-danger\')
            .text(\'Something went wrong\')
            .fadeIn();
    });
});

</script>
'; ?>





	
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
						<li>
							<span class="value"><?php echo $this->_tpl_vars['SplCount']['0']['SplCNT']; ?>
</span>
							<span class="name">SPL Route</span>
						</li>
						
						
					</ul>
				</div>
			</div>
		</div>



		<div id="main">
			<div class="container-fluid">
				<div class="page-header">
					<div class="pull-left">
						<h1>Dashboard 
						<?php if ($this->_supers['session']['USER_GROUP'] == 'Super Admin' || $this->_supers['session']['USER_GROUP'] == 'Manager'): ?>
						<span style="font-size:14px;">
						<a href="dashboard-analytics.php">Analytics</a>
						</span>
						<?php endif; ?>
						</h1>
					</div>
					<div class="pull-right">
						<ul class="stats">
							
							<li class='satgreen long'>
								<i class="fa fa-thumb-tack"></i>
								<div class="details">
                                <span class='big'><?php echo $this->_tpl_vars['TotalCount']['0']['TOTALCNT']; ?>
</span>
                            <span class='name'>Today Total Count</span>
									
								</div>
							</li>
								<li class='pink long'>
								<i class="fa fa-thumb-tack"></i>
								<div class="details">
                                <span class='big'>&nbsp;&nbsp;<?php echo $this->_tpl_vars['TotalCountNotAssigned']['0']['TOTALNOTASSIGNED']; ?>
</span>
                            <span class='name'>Today Total Pending</span>
									
								</div>
							</li>
								<li class='lightred'>
								<i class="fa fa-thumb-tack"></i>
								<div class="details">
                                <span class='big'>&nbsp;&nbsp;<?php echo $this->_tpl_vars['TotalCountNotAssignedd']['0']['TOTALNOTASSIGNED']; ?>
</span>
                            <span class='name'>Total Pending</span>
									
								</div>
							</li>
							
						<!--	<li class='lightred'>
								<i class="fa fa-calendar"></i>
								<div class="details">
					<span class="big"><?php echo ((is_array($_tmp=time())) ? $this->_run_mod_handler('date_format', true, $_tmp, '%B %e, %Y') : smarty_modifier_date_format($_tmp, '%B %e, %Y')); ?>
</span>
					<span><?php echo ((is_array($_tmp=time())) ? $this->_run_mod_handler('date_format', true, $_tmp, '%H:%M') : smarty_modifier_date_format($_tmp, '%H:%M')); ?>
</span>
				</div>
							</li>-->
						</ul>
								

					</div>	
				</div>
				<div id="statusMsg" style="display:none;" class="alert alert-success"></div>
				<hr />
		
<div class="row">
    <div class="col-sm-12">

        <ul class="checkbox-tiles">

            <?php $_from = $this->_tpl_vars['CatLists']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }if (count($_from)):
    foreach ($_from as $this->_tpl_vars['t']):
?>
           <div class="tile">
                <label>
                  <input type="checkbox" 
					data-category="<?php echo $this->_tpl_vars['t']['category_name']; ?>
"
					<?php if ($this->_tpl_vars['t']['status'] == 1): ?>checked<?php endif; ?> >
                    <img src="img/<?php echo $this->_tpl_vars['t']['category_image']; ?>
" alt="<?php echo $this->_tpl_vars['t']['category_name']; ?>
">
					 <span class="category-name"><?php echo $this->_tpl_vars['t']['category_name']; ?>
</span>
                </label>
           </div>
            <?php endforeach; endif; unset($_from); ?>

        </ul>

    </div>
</div>

				<div class="row">
					<div class="col-sm-12" style="margin-bottom: 30%;">
						<ul class="tiles checkbox-tiles">
                     
					

                        <li class="btn-primary long">
                        <a href="#">
                            <span class='count'>
                                <i class="glyphicon-shopping_cart"></i>&nbsp;&nbsp;<?php echo $this->_tpl_vars['TotalCountNotAssigned']['0']['TOTALNOTASSIGNED']; ?>
</span>
                            <span class='name'>Not Assigned</span>
                        </a>
                        </li>

                        <li class="btn-success long">
                        <a href="#">
                            <span class='count'>
                                <i class="glyphicon-ok_2"></i>&nbsp;&nbsp;<?php echo $this->_tpl_vars['TotalCountpicked']['0']['TOTALCOMPLETED']; ?>
</span>
                            <span class='name'>Completed</span>
                        </a>
                        </li>
                         <li class="btn-warning long">
                        <a href="#">
                            <span class='count'>
                                <i class="glyphicon-remove_2"></i>&nbsp;&nbsp;<?php echo $this->_tpl_vars['TotalCountActive']['0']['TOTALACTIVE']; ?>
</span>
                            <span class='name'>Active</span>
                        </a>
                        </li>
                        <li class="btn-danger long">
                        <a href="#">
                            <span class='count'>
                                <i class="glyphicon-remove_2"></i>&nbsp;&nbsp;<?php echo $this->_tpl_vars['TotalCountCancelled']['0']['TOTALCANCELLED']; ?>
</span>
                            <span class='name'>Cancelled</span>
                        </a>
                        </li>
						

						

				
                     

                        

						

				</ul>
		
				<div class="row" >
					<div class="col-sm-6" >
						<div class="box box-color box-bordered magneta">
							<div class="box-title">
								<h3 style="font-size:16px;">
									<i class="fa fa-building"></i>
									Local &nbsp; &#x20B9; <?php echo $this->_tpl_vars['SumLocal']['0']['LOCALNATOTAL']; ?>
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Total Pick List-<?php echo $this->_tpl_vars['SumLocal']['0']['TOTALCNT']; ?>

								</h3> 
							</div>
							</br>
							<div class="pull-left">
						<ul class="stats">
							<li class='btn-primary'>
								<i class='glyphicon-shopping_cart' style='font-size:18px'></i>
								<div class="details" align="left">
									<span style="margin-left:-25px; ">Not Assigned - <?php echo $this->_tpl_vars['LocalNACount']['0']['LOCALNACNT']; ?>
</span><br />
								    <span style="font-size:12px;  font-weight:600;margin-left:-55px;"> Value: &#x20B9;&nbsp;<?php echo $this->_tpl_vars['LocalNACount']['0']['LOCALNATOTAL']; ?>
</span>

								</div>
							</li>
							<li class='btn-success'>
								<i class='glyphicon-ok_2' style='font-size:18px'></i>
								<div class="details" align="left">
									<span style="margin-left:-25px;">Completed - <?php echo $this->_tpl_vars['LocalCompCount']['0']['LOCALCOMPCNT']; ?>
</span><br />
									<span style="font-size:12px; font-weight:600;margin-left:-55px;">Value: &#x20B9;&nbsp;<?php echo $this->_tpl_vars['LocalCompCount']['0']['LOCALCOMTOTAL']; ?>
</span>
								</div>
							</li>
							<li class='btn-warning'>
								<i class='glyphicon-remove_2' style='font-size:18px'></i>
								<div class="details" align="left">
									<span style="margin-left:-25px;">Active - <?php echo $this->_tpl_vars['LocalActive']['0']['LOCALACTIVE']; ?>
</span><br />
									
									<span style="font-size:12px; font-weight:600;margin-left:-55px;">Value: &#x20B9;&nbsp;<?php echo $this->_tpl_vars['LocalActive']['0']['LOCALACTIVETOTAL']; ?>
</span>
								</div>
							</li>
							<br/><br/><br/><br/><br/><br/>
							<li class='btn-danger'>
								<i class='glyphicon-remove_2' style='font-size:18px'></i>
								<div class="details" align="left">
									<span style="margin-left:-25px;">Cancelled - <?php echo $this->_tpl_vars['LocalCanCount']['0']['LOCALCANCNT']; ?>
</span><br />
									
									<span style="font-size:12px; font-weight:600;margin-left:-55px;">Value: &#x20B9;&nbsp;<?php echo $this->_tpl_vars['LocalCanCount']['0']['LOCALCANTOTAL']; ?>
</span>
								</div>
							</li>
						</ul>
					</div>
							
						</div>
					</div>
					
					<div class="col-sm-6">
					
						<div class="box box-color box-bordered magneta">
							<div class="box-title">
								<h3 style="font-size:16px;">
									<i class='fa fa-truck'></i> Booking &nbsp; &#x20B9; <?php echo $this->_tpl_vars['SumBooking']['0']['LOCALNATOTAL']; ?>
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Total Pick List-<?php echo $this->_tpl_vars['SumBooking']['0']['TOTALCNT']; ?>
</h3>
								
							</div>
							</br>
							<div class="pull-left">
						<ul class="stats">
						
						
			
							<li class='btn-primary'>
								<i class='glyphicon-shopping_cart' style='font-size:18px'></i>
								<div class="details" align="center">
									<span style="margin-left:-25px;">Not Assigned - <?php echo $this->_tpl_vars['BookingNACount']['0']['BOKKINGCNT']; ?>
 </span><br />
									<span style="font-size:12px; font-weight:600; margin-left:-55px;">Value: &#x20B9;&nbsp;<?php echo $this->_tpl_vars['BookingNACount']['0']['BOOKINGNATOTAL']; ?>
</span>
								</div>
							</li>
							<li class='btn-success'>
								<i class='glyphicon-ok_2' style='font-size:18px'></i>
								<div class="details" align="center">
									<span style="margin-left:-25px;">Completed - <?php echo $this->_tpl_vars['Bookingcompcount']['0']['BOKKINGCNT']; ?>
</span><br />
									<span style="font-size:12px; font-weight:600; margin-left:-55px;">Value: &#x20B9;&nbsp;<?php echo $this->_tpl_vars['Bookingcompcount']['0']['BOOKINGCOMPTOTAL']; ?>
</span>
								</div>
							</li>
							<li class='btn-warning'>
								<i class='glyphicon-remove_2' style='font-size:18px'></i>
								<div class="details" align="left">
									<span style="margin-left:-25px;">Active - <?php echo $this->_tpl_vars['BookingActive']['0']['BOKKINGNACTIVE']; ?>
</span><br />
									
									<span style="font-size:12px; font-weight:600;margin-left:-55px;">Value: &#x20B9;&nbsp;<?php echo $this->_tpl_vars['BookingActive']['0']['BOKKINGNACTIVETOTAL']; ?>
</span>
								</div>
							</li>
							<br/><br/><br/><br/><br/><br/>
							<li class='btn-danger'>
								<i class='glyphicon-remove_2' style='font-size:18px'></i>
								<div class="details" align="center">
									<span style="margin-left:-25px;">Cancelled - <?php echo $this->_tpl_vars['OutStnCanCount']['0']['BOKKINGNCANCNT']; ?>
</span><br />
									<span style="font-size:12px;font-weight:600; margin-left:-55px;">Value: &#x20B9;&nbsp;<?php echo $this->_tpl_vars['OutStnCanCount']['0']['BOKKINGCANTOTAL']; ?>
</span>
								</div>
							</li>
						</ul>
					</div>
								
						</div>
					</div>
					
				</div>				<div class="row"><br />
<br />

					<div class="col-sm-6">
						<div class="box box-color box-bordered magneta">
							<div class="box-title">
								<h3 style="font-size:16px;">
									<i class="fa fa-envelope-open"></i>
									Courier/Direct &nbsp; &#x20B9;  <?php echo $this->_tpl_vars['SumProCourier']['0']['PROCOURIERTOTAL']; ?>
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Total Pick List-<?php echo $this->_tpl_vars['SumProCourier']['0']['TOTALCNT']; ?>

								</h3>
								
							</div>
							</br>
							<div class="pull-left">
						<ul class="stats">
							<li class='btn-primary'>
								<i class='glyphicon-shopping_cart' style='font-size:18px'></i>
								<div class="details" align="center">
									<span style="margin-left:-25px;">Not Assigned  - <?php echo $this->_tpl_vars['CourNACount']['0']['COURNACNT']; ?>
</span><br />
									<span style="font-size:12px; font-weight:600; margin-left:-55px;">Value: &#x20B9;&nbsp;<?php echo $this->_tpl_vars['CourNACount']['0']['COURNATOTAL']; ?>
</span>
								</div>
							</li>
							<li class='btn-success'>
								<i class='glyphicon-ok_2' style='font-size:18px'></i>
								<div class="details" align="center">
									<span style="margin-left:-25px;">Completed - <?php echo $this->_tpl_vars['CourCompCount']['0']['COURCOMPCNT1']; ?>
</span><br />
									<span style="font-size:12px; font-weight:600; margin-left:-55px;">Value: &#x20B9;&nbsp;<?php echo $this->_tpl_vars['CourCompCount']['0']['COURCOMPTOTAL']; ?>
</span>
								</div>
							</li>
								<li class='btn-warning'>
								<i class='glyphicon-remove_2' style='font-size:18px'></i>
								<div class="details" align="left">
									<span style="margin-left:-25px;">Active - <?php echo $this->_tpl_vars['CourActCount']['0']['COURACTIVE']; ?>
</span><br />
									
									<span style="font-size:12px; font-weight:600;margin-left:-55px;">Value: &#x20B9;&nbsp;<?php echo $this->_tpl_vars['CourActCount']['0']['COURACTTOTAL']; ?>
</span>
								</div>
							</li>
							<br/><br/><br/><br/><br/><br/>
						
							<li class='btn-danger'>
								<i class='glyphicon-remove_2' style='font-size:18px'></i>
								<div class="details" align="left">
									<span style="margin-left:-25px;">Cancelled - <?php echo $this->_tpl_vars['CourCanCount']['0']['COURCANCNT45']; ?>
</span><br />
									<span style="font-size:12px; font-weight:600; margin-left:-55px;">Value: &#x20B9;&nbsp;<?php echo $this->_tpl_vars['CourCanCount']['0']['COURCANTOTAL1']; ?>
</span>
								</div>
							</li>
						</ul>
					</div>
							
						</div>
					</div>
					
					<div class="col-sm-6">
					
						<div class="box box-color box-bordered magneta">
							<div class="box-title">
								<h3 style="font-size:16px;">
									<i class="fa fa-home" aria-hidden="true"></i>Town &nbsp; &#x20B9; <?php echo $this->_tpl_vars['SumProTown']['0']['TOWNBOOKINGTOTAL']; ?>
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Total Pick List-<?php echo $this->_tpl_vars['SumProTown']['0']['TOTALCNT']; ?>
</h3>
							</div>
							</br>
							<div class="pull-left">
						<ul class="stats">
							<li class='btn-primary'>
								<i class='glyphicon-shopping_cart' style='font-size:18px'></i>
								<div class="details" align="center">
									<span style="margin-left:-25px;">Not Assigned  - <?php echo $this->_tpl_vars['TownNACount']['0']['TOWNNACNT']; ?>
</span><br />
									<span style="font-size:12px; font-weight:600; margin-left:-55px;">Value: &#x20B9;&nbsp;<?php echo $this->_tpl_vars['TownNACount']['0']['TOWNNATOTAL']; ?>
</span>
								</div>
							</li>
							<li class='btn-success'>
								<i class='glyphicon-ok_2' style='font-size:18px'></i>
								<div class="details" align="center">
									<span style="margin-left:-25px;">Completed - <?php echo $this->_tpl_vars['TownCompCount']['0']['TOWNCOMPCNT']; ?>
</span><br />
									<span style="font-size:12px; font-weight:600; margin-left:-55px;">Value: &#x20B9;&nbsp;<?php echo $this->_tpl_vars['TownCompCount']['0']['TOWNCOMPTOTAL']; ?>
</span>
								</div>
							</li>
								<li class='btn-warning'>
								<i class='glyphicon-remove_2' style='font-size:18px'></i>
								<div class="details" align="left">
									<span style="margin-left:-25px;">Active - <?php echo $this->_tpl_vars['TownACTCount']['0']['TOWNACTIVE']; ?>
</span><br />
									
									<span style="font-size:12px; font-weight:600;margin-left:-55px;">Value: &#x20B9;&nbsp;<?php echo $this->_tpl_vars['TownACTCount']['0']['TOWNACTTOTAL']; ?>
</span>
								</div>
							</li>
							<br/><br/><br/><br/><br/><br/>
							<li class='btn-danger'>
								<i class='glyphicon-remove_2' style='font-size:18px'></i>
								<div class="details" align="center">
									<span style="margin-left:-25px;">Cancelled - <?php echo $this->_tpl_vars['TownCanCount']['0']['TOWNCANCNT']; ?>
</span><br />
									<span style="font-size:12px; font-weight:600; margin-left:-55px;">Value: &#x20B9;&nbsp;<?php echo $this->_tpl_vars['TownCanCount']['0']['TOWNCANTOTAL']; ?>
</span>

								</div>
							</li>
						</ul>
					</div>
								
						</div>
					</div>
					
				</div>
							<div class="row"><br />
<br />

					<div class="col-sm-6">
						<div class="box box-color box-bordered magneta">
							<div class="box-title">
								<h3 style="font-size:16px;">
									<i class="fa fa-envelope-open"></i>
									SPL ROUTE &nbsp; &#x20B9;  <?php echo $this->_tpl_vars['SumProSpl']['0']['SPLTOTAL']; ?>
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Total Pick List-<?php echo $this->_tpl_vars['SumProSpl']['0']['TOTALCNT']; ?>

								</h3>
								
							</div>
							</br>
							<div class="pull-left">
						<ul class="stats">
							<li class='btn-primary'>
								<i class='glyphicon-shopping_cart' style='font-size:18px'></i>
								<div class="details" align="center">
									<span style="margin-left:-25px;">Not Assigned  - <?php echo $this->_tpl_vars['SplNACount']['0']['SPLNACNT']; ?>
</span><br />
									<span style="font-size:12px; font-weight:600; margin-left:-55px;">Value: &#x20B9;&nbsp;<?php echo $this->_tpl_vars['SplNACount']['0']['SPLNATOTAL']; ?>
</span>
								</div>
							</li>
							<li class='btn-success'>
								<i class='glyphicon-ok_2' style='font-size:18px'></i>
								<div class="details" align="center">
									<span style="margin-left:-25px;">Completed - <?php echo $this->_tpl_vars['SplCompCount']['0']['SPLCOMPCNT']; ?>
</span><br />
									<span style="font-size:12px; font-weight:600; margin-left:-55px;">Value: &#x20B9;&nbsp;<?php echo $this->_tpl_vars['SplCompCount']['0']['SPLCOMPTOTAL']; ?>
</span>
								</div>
							</li>
								<li class='btn-warning'>
								<i class='glyphicon-remove_2' style='font-size:18px'></i>
								<div class="details" align="left">
									<span style="margin-left:-25px;">Active - <?php echo $this->_tpl_vars['SplACTCount']['0']['SPLACTIVE']; ?>
</span><br />
									
									<span style="font-size:12px; font-weight:600;margin-left:-55px;">Value: &#x20B9;&nbsp;<?php echo $this->_tpl_vars['SplACTCount']['0']['SPLACTTOTAL']; ?>
</span>
								</div>
							</li>
							<br/><br/><br/><br/><br/><br/>
						
							<li class='btn-danger'>
								<i class='glyphicon-remove_2' style='font-size:18px'></i>
								<div class="details" align="left">
									<span style="margin-left:-25px;">Cancelled - <?php echo $this->_tpl_vars['SplCanCount']['0']['SPLCANCNT']; ?>
</span><br />
									<span style="font-size:12px; font-weight:600; margin-left:-55px;">Value: &#x20B9;&nbsp;<?php echo $this->_tpl_vars['SplCanCount']['0']['SPLCANTOTAL']; ?>
</span>
								</div>
							</li>
						</ul>
					</div>
							
						</div>
					</div>
					
					
					</div>
				
				
				
			</div>
		</div>