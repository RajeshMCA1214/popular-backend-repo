<?php /* Smarty version 2.6.25, created on 2024-03-30 19:30:56
         compiled from reportsMasterLeft.tpl */ ?>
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
				 				<?php $_from = $this->_tpl_vars['ReportMenu']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }if (count($_from)):
    foreach ($_from as $this->_tpl_vars['ReportMenu']):
?>
                                    <li> <a href="<?php echo $this->_tpl_vars['ReportMenu']['url']; ?>
">&nbsp;&nbsp;&nbsp;<?php echo $this->_tpl_vars['ReportMenu']['menuName']; ?>
</a></li>
                                <?php endforeach; endif; unset($_from); ?>
					</ul>
					
					<div class="subnav-title">
					<a href="#" class='toggle-subnav'>
						<i class="fa fa-angle-down"></i>
						<span>Reports 23-24</span>
					</a>
				</div>
				
				<ul class="subnav-menu">
				 				<?php $_from = $this->_tpl_vars['ReportMenu2324']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }if (count($_from)):
    foreach ($_from as $this->_tpl_vars['ReportMenu2324']):
?>
                                    <li> <a href="<?php echo $this->_tpl_vars['ReportMenu2324']['url']; ?>
">&nbsp;&nbsp;&nbsp;<?php echo $this->_tpl_vars['ReportMenu2324']['menuName']; ?>
</a></li>
                                <?php endforeach; endif; unset($_from); ?>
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