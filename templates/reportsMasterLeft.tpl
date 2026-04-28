<div class="container-fluid" id="content">	
<div id="left" class='force-full no-resize'>
<br />
	<img src="img/popular-logo.png" alt="Galaxy Software- Star Labels" class='retina-ready' style="margin-left:10px;"  width="180px" height="50px">
	
			<div class="subnav">
			
				<div class="subnav-title">
					<a href="#" class='toggle-subnav'>
						<i class="fa fa-angle-down"></i>
						<span>Reports 24-25</span>
					</a>
				</div>
				<ul class="subnav-menu">
				 				{foreach from=$ReportMenu item=ReportMenu}
                                    <li> <a href="{$ReportMenu.url}">&nbsp;&nbsp;&nbsp;{$ReportMenu.menuName}</a></li>
                                {/foreach}
					</ul>
					
					<div class="subnav-title">
					<a href="#" class='toggle-subnav'>
						<i class="fa fa-angle-down"></i>
						<span>Reports 23-24</span>
					</a>
				</div>
				
				<ul class="subnav-menu">
				 				{foreach from=$ReportMenu2324 item=ReportMenu2324}
                                    <li> <a href="{$ReportMenu2324.url}">&nbsp;&nbsp;&nbsp;{$ReportMenu2324.menuName}</a></li>
                                {/foreach}
					</ul>
					
					</div>
					<div class="subnav">
                    <div class="subnav-title">
					<a href="#" class='toggle-subnav'>
						<i class="fa fa-angle-down"></i>
						<span>Analytics</span>
					</a></div>
				</ul class="subnav-menu">
					<ul class="subnav-menu">
					<li><a href="dashboard-analytics.php">Category Wise Value</a></li>
					<li><a href="dashboard-analytics.php">Category Wise Count</a></li></ul>
					
		           </div> </div>