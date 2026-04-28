<div class="container-fluid" id="content">	
<div id="left" class='force-full no-resize'>
	<img src="./img/popular-logo.png" width="180" height="70" alt="Popular Logo" class='retina-ready' style="margin-left:10px;"  width="180px" height="50px">
			<div class="subnav">
				<div class="subnav-title">
					<a href="#" class='toggle-subnav'>
						<i class="fa fa-angle-down"></i>
						<span>Masters</span>
					</a>
				</div>
				<ul class="subnav-menu">
				 				{foreach from=$MasterRolesList item=MasterRoles}
                                    <li> <a href="{$MasterRoles.url}">&nbsp;&nbsp;&nbsp;{$MasterRoles.menuName}</a></li>
                                {/foreach}
					

				</ul>
			</div>
		</div>