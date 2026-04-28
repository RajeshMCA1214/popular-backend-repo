<div class="container-fluid" id="content">	
<div id="left" class='force-full no-resize'>
<img src="./img/popular-logo.png" width="180" height="70" alt="Popular Logo" class='retina-ready' style="margin-left:10px;"  width="180px" height="50px">
			<div class="subnav">
				<div class="subnav-title">
					<a href="#" class='toggle-subnav'>
						<i class="fa fa-angle-down"></i>
						<span>Today Status</span>
					</a>
				</div>
				<div class="subnav-content">
					<ul class="quickstats">
						<li>
							<span class="value">{$usertotalCount.0.USERTOTALCOUNT}</span>
							<span class="name">Total Users Group</span>
						</li>
						<li>
							<span class="value">{$useractiveCount.0.USERACTIVECOUNT}</span>
							<span class="name">Active Users Group</span>
						</li>
						<li>
							<span class="value">{$userinactiveCount.0.USERINACTIVECOUNT}</span>
							<span class="name">InActive Users Group</span>
						</li>
						<!--<li>
							<span class="value">62</span>
							<span class="name">Clicks</span>
						</li>
-->					</ul>
				</div>
			</div>
			<div class="subnav">
				<div class="subnav-title">
					<a href="#" class='toggle-subnav'>
						<i class="fa fa-angle-down"></i>
						<span>Total Users Group %</span>
					</a>
				</div>
				
				<div class="subnav-content">
				    <div class="pagestats bar">
						<span>Active Users: {math assign="$activepercentage" equation="(x / y) * 100" y=$usertotalCount.0.USERTOTALCOUNT x=$useractiveCount.0.USERACTIVECOUNT format="%.0f"} %</span>
						
						<div class="progress small">
								<div class="bar bar-lightred" style="width:{math assign="$activepercentage" equation="(x / y) * 100" y=$usertotalCount.0.USERTOTALCOUNT x=$useractiveCount.0.USERACTIVECOUNT format="%.0f"}%"></div>
						</div>
					</div>
					
					<div class="pagestats bar">
						<span>InActive Users: {math assign="$inactivepercentage" equation="(x / y) * 100" y=$usertotalCount.0.USERTOTALCOUNT x=$userinactiveCount.0.USERINACTIVECOUNT format="%.0f" } %</span>
						<div class="progress small">
							<div class="bar" style="width:{math assign="$inactivepercentage" equation="(x / y) * 100" y=$usertotalCount.0.USERTOTALCOUNT x=$userinactiveCount.0.USERINACTIVECOUNT format="%.0f"}%"> </div>
						</div>
					</div>
					
				</div>
			</div>
			
		</div>
