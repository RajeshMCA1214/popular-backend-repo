<?php /* Smarty version 2.6.25, created on 2023-02-21 19:03:17
         compiled from userGroupleft.tpl */ ?>
<?php require_once(SMARTY_CORE_DIR . 'core.load_plugins.php');
smarty_core_load_plugins(array('plugins' => array(array('function', 'math', 'userGroupleft.tpl', 42, false),)), $this); ?>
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
							<span class="value"><?php echo $this->_tpl_vars['usertotalCount']['0']['USERTOTALCOUNT']; ?>
</span>
							<span class="name">Total Users Group</span>
						</li>
						<li>
							<span class="value"><?php echo $this->_tpl_vars['useractiveCount']['0']['USERACTIVECOUNT']; ?>
</span>
							<span class="name">Active Users Group</span>
						</li>
						<li>
							<span class="value"><?php echo $this->_tpl_vars['userinactiveCount']['0']['USERINACTIVECOUNT']; ?>
</span>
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
						<span>Active Users: <?php echo smarty_function_math(array('assign' => ($this->_tpl_vars['activepercentage']),'equation' => "(x / y) * 100",'y' => $this->_tpl_vars['usertotalCount']['0']['USERTOTALCOUNT'],'x' => $this->_tpl_vars['useractiveCount']['0']['USERACTIVECOUNT'],'format' => "%.0f"), $this);?>
 %</span>
						
						<div class="progress small">
								<div class="bar bar-lightred" style="width:<?php echo smarty_function_math(array('assign' => ($this->_tpl_vars['activepercentage']),'equation' => "(x / y) * 100",'y' => $this->_tpl_vars['usertotalCount']['0']['USERTOTALCOUNT'],'x' => $this->_tpl_vars['useractiveCount']['0']['USERACTIVECOUNT'],'format' => "%.0f"), $this);?>
%"></div>
						</div>
					</div>
					
					<div class="pagestats bar">
						<span>InActive Users: <?php echo smarty_function_math(array('assign' => ($this->_tpl_vars['inactivepercentage']),'equation' => "(x / y) * 100",'y' => $this->_tpl_vars['usertotalCount']['0']['USERTOTALCOUNT'],'x' => $this->_tpl_vars['userinactiveCount']['0']['USERINACTIVECOUNT'],'format' => "%.0f"), $this);?>
 %</span>
						<div class="progress small">
							<div class="bar" style="width:<?php echo smarty_function_math(array('assign' => ($this->_tpl_vars['inactivepercentage']),'equation' => "(x / y) * 100",'y' => $this->_tpl_vars['usertotalCount']['0']['USERTOTALCOUNT'],'x' => $this->_tpl_vars['userinactiveCount']['0']['USERINACTIVECOUNT'],'format' => "%.0f"), $this);?>
%"> </div>
						</div>
					</div>
					
				</div>
			</div>
			
		</div>