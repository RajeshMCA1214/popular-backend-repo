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
{literal}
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
{/literal}

{literal}
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).on('change', '.checkbox-tiles input', function () {
    var category = $(this).data('category');
    var status   = $(this).is(':checked') ? 1 : 0;

    $.post(
        'ajax_update_pick_status.php',
        {
            category_name: category,
            status: status
        },
        function (response) {
            // if response is JSON string, parse it
            if (typeof response === 'string') {
                response = JSON.parse(response);
            }

            $('#statusMsg')
                .removeClass('alert-danger')
                .addClass('alert-success')
                .text(response.message)
                .fadeIn();

            setTimeout(function () {
                $('#statusMsg').fadeOut();
            }, 2000);
        },
        'json'
    ).fail(function () {
        $('#statusMsg')
            .removeClass('alert-success')
            .addClass('alert-danger')
            .text('Something went wrong')
            .fadeIn();
    });
});

</script>
{/literal}




	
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
						<span class="left">{$TotalCountpicked.0.TOTALCOMPLETED}</span>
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
				{if $TotalCount.0.TOTALCNT neq '0'}
				    <div class="pagestats bar">
						<span>  Not Assigned: {math assign="$NA" equation="(x / y) * 100" y=$TotalCount.0.TOTALCNT x=$NACount.0.NOTASSIGNEDCNT format="%.2f"} %  </span>
						<div class="progress small">
								<div class="bar" style="width:{math assign="$NA" equation="(x / y) * 100" y=$TotalCount.0.TOTALCNT x=$NACount.0.NOTASSIGNEDCNT format="%.2f"}%"></div>
						</div>
						{else}
						 <div class="pagestats bar">
						 <span>  Not Assigned:</span>
						<div class="progress small">
							<div class="bar" style="width:0%"></div>
						</div>
					{/if}
							
					</div>
					
					{if $TotalCount.0.TOTALCNT neq '0'}
					<div class="pagestats bar">
						
						{else}
						 <div class="pagestats bar">
						 <span>Pending:</span>
						
					{/if}
					</div>
					{if $TotalCount.0.TOTALCNT neq '0'}
					<div class="pagestats bar">
						<span>Completed: {math assign="$completed" equation="(x / y) * 100" y=$TotalCount.0.TOTALCNT x=$CompletedCount.0.COMPLETEDCNT format="%.2f"} %</span>
						<div class="progress small">
							<div class="bar bar-green" style="width:{math assign="$completed" equation="(x / y) * 100" y=$TotalCount.0.TOTALCNT x=$CompletedCount.0.COMPLETEDCNT format="%.2f"}%"></div>
						</div>
						{else}
						 <div class="pagestats bar">
						 <span>Completed:</span>
						<div class="progress small">
							<div class="bar" style="width:0%">{math assign="$completed" equation="(x / y) * 100" y=$TotalCount.0.TOTALCNT x=$CompletedCount.0.COMPLETEDCNT format="%.2f"}</div>
						</div>
					{/if}
					</div>
					{if $TotalCount.0.TOTALCNT neq '0'}
					<div class="pagestats bar">
						<span>Cancelled: {math assign="$cancelled" equation="(x / y) * 100" y=$TotalCount.0.TOTALCNT x=$CancelledCount.0.CANCELLEDCNT format="%.2f"} %</span>
						<div class="progress small">
							<div class="bar bar-lightred" style="width:{math assign="$cancelled" equation="(x / y) * 100" y=$TotalCount.0.TOTALCNT x=$CancelledCount.0.CANCELLEDCNT format="%.2f"}%"></div>
						</div>
						{else}
						 <div class="pagestats bar">
						 <span>Completed:</span>
						<div class="progress small">
							<div class="bar" style="width:0%"></div>
						</div>
					{/if}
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
							<span class="value">{$LocalCount.0.LOCALCNT}</span>
							<span class="name">Local</span>
						</li>
						<li>
							<span class="value">{$BookingCount.0.OUTSTNCNT}</span>
							<span class="name">Booking</span>
						</li>
						<li>
							<span class="value">{$CourierCount.0.COURIERCNT}</span>
							<span class="name">Courier</span>
						</li>
						<li>
							<span class="value">{$TownCount.0.TOWNCNT}</span>
							<span class="name">Town</span>
						</li>
						<li>
							<span class="value">{$SplCount.0.SplCNT}</span>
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
						{if $smarty.session.USER_GROUP eq "Super Admin" || $smarty.session.USER_GROUP eq "Manager"}
						<span style="font-size:14px;">
						<a href="dashboard-analytics.php">Analytics</a>
						</span>
						{/if}
						</h1>
					</div>
					<div class="pull-right">
						<ul class="stats">
							
							<li class='satgreen long'>
								<i class="fa fa-thumb-tack"></i>
								<div class="details">
                                <span class='big'>{$TotalCount.0.TOTALCNT}</span>
                            <span class='name'>Today Total Count</span>
									
								</div>
							</li>
								<li class='pink long'>
								<i class="fa fa-thumb-tack"></i>
								<div class="details">
                                <span class='big'>&nbsp;&nbsp;{$TotalCountNotAssigned.0.TOTALNOTASSIGNED}</span>
                            <span class='name'>Today Total Pending</span>
									
								</div>
							</li>
								<li class='lightred'>
								<i class="fa fa-thumb-tack"></i>
								<div class="details">
                                <span class='big'>&nbsp;&nbsp;{$TotalCountNotAssignedd.0.TOTALNOTASSIGNED}</span>
                            <span class='name'>Total Pending</span>
									
								</div>
							</li>
							
						<!--	<li class='lightred'>
								<i class="fa fa-calendar"></i>
								<div class="details">
					<span class="big">{$smarty.now|date_format:'%B %e, %Y'}</span>
					<span>{$smarty.now|date_format:'%H:%M'}</span>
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

            {foreach from=$CatLists item=t}
           <div class="tile">
                <label>
                  <input type="checkbox" 
					data-category="{$t.category_name}"
					{if $t.status == 1}checked{/if} >
                    <img src="img/{$t.category_image}" alt="{$t.category_name}">
					 <span class="category-name">{$t.category_name}</span>
                </label>
           </div>
            {/foreach}

        </ul>

    </div>
</div>

				<div class="row">
					<div class="col-sm-12" style="margin-bottom: 30%;">
						<ul class="tiles checkbox-tiles">
                     
					

                        <li class="btn-primary long">
                        <a href="#">
                            <span class='count'>
                                <i class="glyphicon-shopping_cart"></i>&nbsp;&nbsp;{$TotalCountNotAssigned.0.TOTALNOTASSIGNED}</span>
                            <span class='name'>Not Assigned</span>
                        </a>
                        </li>

                        <li class="btn-success long">
                        <a href="#">
                            <span class='count'>
                                <i class="glyphicon-ok_2"></i>&nbsp;&nbsp;{$TotalCountpicked.0.TOTALCOMPLETED}</span>
                            <span class='name'>Completed</span>
                        </a>
                        </li>
                         <li class="btn-warning long">
                        <a href="#">
                            <span class='count'>
                                <i class="glyphicon-remove_2"></i>&nbsp;&nbsp;{$TotalCountActive.0.TOTALACTIVE}</span>
                            <span class='name'>Active</span>
                        </a>
                        </li>
                        <li class="btn-danger long">
                        <a href="#">
                            <span class='count'>
                                <i class="glyphicon-remove_2"></i>&nbsp;&nbsp;{$TotalCountCancelled.0.TOTALCANCELLED}</span>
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
									Local &nbsp; &#x20B9; {$SumLocal.0.LOCALNATOTAL}&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Total Pick List-{$SumLocal.0.TOTALCNT}
								</h3> 
							</div>
							</br>
							<div class="pull-left">
						<ul class="stats">
							<li class='btn-primary'>
								<i class='glyphicon-shopping_cart' style='font-size:18px'></i>
								<div class="details" align="left">
									<span style="margin-left:-25px; ">Not Assigned - {$LocalNACount.0.LOCALNACNT}</span><br />
								    <span style="font-size:12px;  font-weight:600;margin-left:-55px;"> Value: &#x20B9;&nbsp;{$LocalNACount.0.LOCALNATOTAL}</span>

								</div>
							</li>
							<li class='btn-success'>
								<i class='glyphicon-ok_2' style='font-size:18px'></i>
								<div class="details" align="left">
									<span style="margin-left:-25px;">Completed - {$LocalCompCount.0.LOCALCOMPCNT}</span><br />
									<span style="font-size:12px; font-weight:600;margin-left:-55px;">Value: &#x20B9;&nbsp;{$LocalCompCount.0.LOCALCOMTOTAL}</span>
								</div>
							</li>
							<li class='btn-warning'>
								<i class='glyphicon-remove_2' style='font-size:18px'></i>
								<div class="details" align="left">
									<span style="margin-left:-25px;">Active - {$LocalActive.0.LOCALACTIVE}</span><br />
									
									<span style="font-size:12px; font-weight:600;margin-left:-55px;">Value: &#x20B9;&nbsp;{$LocalActive.0.LOCALACTIVETOTAL}</span>
								</div>
							</li>
							<br/><br/><br/><br/><br/><br/>
							<li class='btn-danger'>
								<i class='glyphicon-remove_2' style='font-size:18px'></i>
								<div class="details" align="left">
									<span style="margin-left:-25px;">Cancelled - {$LocalCanCount.0.LOCALCANCNT}</span><br />
									
									<span style="font-size:12px; font-weight:600;margin-left:-55px;">Value: &#x20B9;&nbsp;{$LocalCanCount.0.LOCALCANTOTAL}</span>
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
									<i class='fa fa-truck'></i> Booking &nbsp; &#x20B9; {$SumBooking.0.LOCALNATOTAL}&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Total Pick List-{$SumBooking.0.TOTALCNT}</h3>
								
							</div>
							</br>
							<div class="pull-left">
						<ul class="stats">
						
						
			
							<li class='btn-primary'>
								<i class='glyphicon-shopping_cart' style='font-size:18px'></i>
								<div class="details" align="center">
									<span style="margin-left:-25px;">Not Assigned - {$BookingNACount.0.BOKKINGCNT} </span><br />
									<span style="font-size:12px; font-weight:600; margin-left:-55px;">Value: &#x20B9;&nbsp;{$BookingNACount.0.BOOKINGNATOTAL}</span>
								</div>
							</li>
							<li class='btn-success'>
								<i class='glyphicon-ok_2' style='font-size:18px'></i>
								<div class="details" align="center">
									<span style="margin-left:-25px;">Completed - {$Bookingcompcount.0.BOKKINGCNT}</span><br />
									<span style="font-size:12px; font-weight:600; margin-left:-55px;">Value: &#x20B9;&nbsp;{$Bookingcompcount.0.BOOKINGCOMPTOTAL}</span>
								</div>
							</li>
							<li class='btn-warning'>
								<i class='glyphicon-remove_2' style='font-size:18px'></i>
								<div class="details" align="left">
									<span style="margin-left:-25px;">Active - {$BookingActive.0.BOKKINGNACTIVE}</span><br />
									
									<span style="font-size:12px; font-weight:600;margin-left:-55px;">Value: &#x20B9;&nbsp;{$BookingActive.0.BOKKINGNACTIVETOTAL}</span>
								</div>
							</li>
							<br/><br/><br/><br/><br/><br/>
							<li class='btn-danger'>
								<i class='glyphicon-remove_2' style='font-size:18px'></i>
								<div class="details" align="center">
									<span style="margin-left:-25px;">Cancelled - {$OutStnCanCount.0.BOKKINGNCANCNT}</span><br />
									<span style="font-size:12px;font-weight:600; margin-left:-55px;">Value: &#x20B9;&nbsp;{$OutStnCanCount.0.BOKKINGCANTOTAL}</span>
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
									Courier/Direct &nbsp; &#x20B9;  {$SumProCourier.0.PROCOURIERTOTAL}&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Total Pick List-{$SumProCourier.0.TOTALCNT}
								</h3>
								
							</div>
							</br>
							<div class="pull-left">
						<ul class="stats">
							<li class='btn-primary'>
								<i class='glyphicon-shopping_cart' style='font-size:18px'></i>
								<div class="details" align="center">
									<span style="margin-left:-25px;">Not Assigned  - {$CourNACount.0.COURNACNT}</span><br />
									<span style="font-size:12px; font-weight:600; margin-left:-55px;">Value: &#x20B9;&nbsp;{$CourNACount.0.COURNATOTAL}</span>
								</div>
							</li>
							<li class='btn-success'>
								<i class='glyphicon-ok_2' style='font-size:18px'></i>
								<div class="details" align="center">
									<span style="margin-left:-25px;">Completed - {$CourCompCount.0.COURCOMPCNT1}</span><br />
									<span style="font-size:12px; font-weight:600; margin-left:-55px;">Value: &#x20B9;&nbsp;{$CourCompCount.0.COURCOMPTOTAL}</span>
								</div>
							</li>
								<li class='btn-warning'>
								<i class='glyphicon-remove_2' style='font-size:18px'></i>
								<div class="details" align="left">
									<span style="margin-left:-25px;">Active - {$CourActCount.0.COURACTIVE}</span><br />
									
									<span style="font-size:12px; font-weight:600;margin-left:-55px;">Value: &#x20B9;&nbsp;{$CourActCount.0.COURACTTOTAL}</span>
								</div>
							</li>
							<br/><br/><br/><br/><br/><br/>
						
							<li class='btn-danger'>
								<i class='glyphicon-remove_2' style='font-size:18px'></i>
								<div class="details" align="left">
									<span style="margin-left:-25px;">Cancelled - {$CourCanCount.0.COURCANCNT45}</span><br />
									<span style="font-size:12px; font-weight:600; margin-left:-55px;">Value: &#x20B9;&nbsp;{$CourCanCount.0.COURCANTOTAL1}</span>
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
									<i class="fa fa-home" aria-hidden="true"></i>Town &nbsp; &#x20B9; {$SumProTown.0.TOWNBOOKINGTOTAL}&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Total Pick List-{$SumProTown.0.TOTALCNT}</h3>
							</div>
							</br>
							<div class="pull-left">
						<ul class="stats">
							<li class='btn-primary'>
								<i class='glyphicon-shopping_cart' style='font-size:18px'></i>
								<div class="details" align="center">
									<span style="margin-left:-25px;">Not Assigned  - {$TownNACount.0.TOWNNACNT}</span><br />
									<span style="font-size:12px; font-weight:600; margin-left:-55px;">Value: &#x20B9;&nbsp;{$TownNACount.0.TOWNNATOTAL}</span>
								</div>
							</li>
							<li class='btn-success'>
								<i class='glyphicon-ok_2' style='font-size:18px'></i>
								<div class="details" align="center">
									<span style="margin-left:-25px;">Completed - {$TownCompCount.0.TOWNCOMPCNT}</span><br />
									<span style="font-size:12px; font-weight:600; margin-left:-55px;">Value: &#x20B9;&nbsp;{$TownCompCount.0.TOWNCOMPTOTAL}</span>
								</div>
							</li>
								<li class='btn-warning'>
								<i class='glyphicon-remove_2' style='font-size:18px'></i>
								<div class="details" align="left">
									<span style="margin-left:-25px;">Active - {$TownACTCount.0.TOWNACTIVE}</span><br />
									
									<span style="font-size:12px; font-weight:600;margin-left:-55px;">Value: &#x20B9;&nbsp;{$TownACTCount.0.TOWNACTTOTAL}</span>
								</div>
							</li>
							<br/><br/><br/><br/><br/><br/>
							<li class='btn-danger'>
								<i class='glyphicon-remove_2' style='font-size:18px'></i>
								<div class="details" align="center">
									<span style="margin-left:-25px;">Cancelled - {$TownCanCount.0.TOWNCANCNT}</span><br />
									<span style="font-size:12px; font-weight:600; margin-left:-55px;">Value: &#x20B9;&nbsp;{$TownCanCount.0.TOWNCANTOTAL}</span>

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
									SPL ROUTE &nbsp; &#x20B9;  {$SumProSpl.0.SPLTOTAL}&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Total Pick List-{$SumProSpl.0.TOTALCNT}
								</h3>
								
							</div>
							</br>
							<div class="pull-left">
						<ul class="stats">
							<li class='btn-primary'>
								<i class='glyphicon-shopping_cart' style='font-size:18px'></i>
								<div class="details" align="center">
									<span style="margin-left:-25px;">Not Assigned  - {$SplNACount.0.SPLNACNT}</span><br />
									<span style="font-size:12px; font-weight:600; margin-left:-55px;">Value: &#x20B9;&nbsp;{$SplNACount.0.SPLNATOTAL}</span>
								</div>
							</li>
							<li class='btn-success'>
								<i class='glyphicon-ok_2' style='font-size:18px'></i>
								<div class="details" align="center">
									<span style="margin-left:-25px;">Completed - {$SplCompCount.0.SPLCOMPCNT}</span><br />
									<span style="font-size:12px; font-weight:600; margin-left:-55px;">Value: &#x20B9;&nbsp;{$SplCompCount.0.SPLCOMPTOTAL}</span>
								</div>
							</li>
								<li class='btn-warning'>
								<i class='glyphicon-remove_2' style='font-size:18px'></i>
								<div class="details" align="left">
									<span style="margin-left:-25px;">Active - {$SplACTCount.0.SPLACTIVE}</span><br />
									
									<span style="font-size:12px; font-weight:600;margin-left:-55px;">Value: &#x20B9;&nbsp;{$SplACTCount.0.SPLACTTOTAL}</span>
								</div>
							</li>
							<br/><br/><br/><br/><br/><br/>
						
							<li class='btn-danger'>
								<i class='glyphicon-remove_2' style='font-size:18px'></i>
								<div class="details" align="left">
									<span style="margin-left:-25px;">Cancelled - {$SplCanCount.0.SPLCANCNT}</span><br />
									<span style="font-size:12px; font-weight:600; margin-left:-55px;">Value: &#x20B9;&nbsp;{$SplCanCount.0.SPLCANTOTAL}</span>
								</div>
							</li>
						</ul>
					</div>
							
						</div>
					</div>
					
					
					</div>
				
				
				
			</div>
		</div>
