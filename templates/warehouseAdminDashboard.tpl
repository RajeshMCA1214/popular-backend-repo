<div class="container-fluid" id="content">
<div id="left" class='force-full no-resize'>
{literal}
<style>
.mbig
{
    font-size: medium;
}
</style>
{/literal}		
<img src="./img/sss-logo.jpg" width="200" height="70" />
<!--<div class="subnav">
    <div class="subnav-title">
        <a href="#" class='toggle-subnav'>
            <i class="fa fa-angle-down"></i>
            <span>Today Inward</span>
        </a>
    </div>
    <div class="subnav-content">
          <ul class="quickstats">
          {foreach from=$todayGRNMat item=list}
           
           <span class="small">{$list.material_code}</span>&nbsp;&nbsp;
           <span class="mbig">-&nbsp;{$list.received_qty}</span><br />
        
        {/foreach} 
            
               <span class="value">412</span>
                <span class="name">User</span>
            
            <li>
                <span class="value">52</span>
                <span class="name">Products</span>
            </li>
            <li>
                <span class="value">951</span>
                <span class="name">Purchases</span>
            </li>
            <li>
                <span class="value">62</span>
                <span class="name">Clicks</span>
            </li> 
        </ul>
    </div>
</div>-->
<!-- <div class="subnav">
    <div class="subnav-title">
        <a href="#" class='toggle-subnav'>
            <i class="fa fa-angle-down"></i>
            <span>Progressbars</span>
        </a>
    </div>
    <div class="subnav-content">
        <div class="pagestats bar">
            <span>Inward Process:</span>
            <div class="progress small">
                <div class="bar bar-lightred" style="width:80%"></div>
            </div>
        </div>
        <div class="pagestats bar">
            <span>Outward Process:</span>
            <div class="progress small">
            {math equation="x/y" x=$todayGRNCNT.0.TODAYGRN y=$todayPenGRNCNT.0.TODAYGRN assign="z"}
            {math equation="(GrnAvg*100)/todayGRN" GrnAvg=$z todayGRN=$todayGRNCNT.0.TODAYGRN assign="total"}
            {math equation="x/y" a=80 b=60 assign="c"}
            {math equation="(GrnAvga*100)/todayGRNa" GrnAvga=$c todayGRNa=80 assign="tototal"}
           <input type="text" value="{$tototal}">
                <div class="bar" style="width:{$total}%"></div>
            </div>
        </div>
    </div>
</div> -->
<!--<div class="subnav">
    <div class="subnav-title">
        <a href="#" class='toggle-subnav'>
            <i class="fa fa-angle-down"></i>
            <span>Today Outward</span>
        </a>
    </div>
    <div class="subnav-content">
        <ul class="quickstats">
        {foreach from=$TodayOutwardMat item=list}
           
            <span class="small">{$list.material_code}</span>&nbsp;&nbsp;
            <span class="mbig">-&nbsp;{$list.outward_qty}</span><br />
        
        {/foreach} 
           
        </ul>
    </div>
</div>-->
</div>

		<div id="main">
			<div class="container-fluid">
				<div class="page-header">
					<div class="pull-left">
						<h1>Warehouse Admin Dashboard</h1>
					</div>
					<div class="pull-right">
						
						<ul class="stats">
                        <li class="teal">
                       
                            <i class="fa fa-truck"></i>
								<div class="details">
                                <span class='big'>{$todayTRIPCNT.0.TodayTrip}</span>
                            <span class='name'>Today Trip</span>
                            </div>
                      
                        </li>
                        <li class='lightgrey'>
                          
                        <i class="fa fa-truck"></i>
								<div class="details">
                                <span class='big'>{$TodayOutwardCNT.0.TODAYOCNT}</span>

                            <span >Today Outward</span>
                            </div>
               
							</li>
							<li class='satgreen'>
								<i class="fa fa-reply"></i>
								<div class="details">
                                <span class='big'>{$todayGRNCNT.0.TODAYGRN}</span>
                            <span class='name'>Today GRN</span>
									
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
							<a href="warehouseAdminDashboard.php">Warehouse Admin Dashboard</a>
						</li>
					</ul>
					<div class="close-bread">
						<a href="#">
							<i class="fa fa-times"></i>
						</a>
					</div>
				</div>
				<div class="row">
					<div class="col-sm-12" style="margin-bottom: 30%;">
						<ul class="tiles">
                        <li class="teal long">
                        <a href="#">
                            <span class='count'>
                                <i class="fa fa-reply"></i>&nbsp;&nbsp;{$GRNPendingCNT.0.GRNPCNT}</span>
                            <span class='name'>GRN Pending Count</span>
                        </a>
                        </li>

                        <li class="blue long">
                        <a href="#">
                            <span class='count'>
                                <i class="fa fa-check"></i>&nbsp;&nbsp;{$PutListPCNT.0.PUTLPCNT}</span>
                            <span class='name'>Inward Stock Pending Count</span>
                        </a>
                        </li>

                        <li class="btn-success long">
                        <a href="#">
                            <span class='count'>
                                <i class="fa fa-file"></i>&nbsp;&nbsp;{$PutstatusPCNT.0.PUTSPCNT}</span>
                            <span class='name'>Put Status Pending Count</span>
                        </a>
                        </li>

                        <li class="orange long">
                        <a href="#">
                            <span class='count'>
                                <i class="fa fa-cubes"></i>&nbsp;&nbsp;{$StockTransferInPCNT.0.STOCKTIPCNT}</span>
                            <span class='name'>Stock TransferIn Pending Count</span>
                        </a>
                        </li>

                        

                        <li class="lightgrey long">
                        <a href="#">
                            <span class='count'>
                                    <i class="fa fa-shopping-cart"></i>&nbsp;&nbsp;{$PickPendingCNT.0.PICKPCNT}</span>
                            <span class='name'>Pick Pending</span>
                        </a>
                        </li>

                        <li class="btn-danger long">
                        <a href="#">
                            <span class='count'>
                                <i class="fa fa-truck"></i>&nbsp;&nbsp;{$OutwardPCNT.0.OUTWARDPECNT}</span>
                            <span class='name'>Outward Pending Count</span>
                        </a>
                        </li>

                        <li class="lime long">
                        <a href="#">
                            <span class='count'>
                                <i class="fa fa-users"></i>&nbsp;&nbsp;{$GoodsReturnFECUS.0.GRFECNT}</span>
                            <span class='name'>Goods Return From End Customer</span>
                        </a>
                        </li>

                        <li class="grey long">
                        <a href="#">
                            <span class='count'>
                                <i class="fa fa-pencil"></i>&nbsp;&nbsp;{$PendingEndKFGO.0.PEKFGO}</span>
                            <span class='name'>Pending End Km</span>
                        </a>
                        </li>


                        
						</ul>
					</div>
				</div>
                
				
			</div>
		