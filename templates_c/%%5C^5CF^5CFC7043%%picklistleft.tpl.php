<?php /* Smarty version 2.6.25, created on 2022-12-15 14:28:42
         compiled from picklistleft.tpl */ ?>
<div class="container-fluid" id="content">	
<div id="left" class='force-full no-resize'>
	<img src="./img/popular-logo.png" width="180" height="70" alt="Galaxy Software- Star Labels" class='retina-ready' style="margin-left:10px;"  width="180px" height="50px">
			<div class="subnav">
				<div class="subnav-title">
					<a href="#" class='toggle-subnav'>
						<i class="fa fa-angle-down"></i>
						<span>Pick List Menu</span>
					</a>
				</div>
				<ul class="subnav-menu">
				 				<?php $_from = $this->_tpl_vars['PickRoleList']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }if (count($_from)):
    foreach ($_from as $this->_tpl_vars['PickRoles']):
?>
                                    <li> <a href="<?php echo $this->_tpl_vars['PickRoles']['url']; ?>
">&nbsp;&nbsp;&nbsp;<?php echo $this->_tpl_vars['PickRoles']['menuName']; ?>
</a></li>
                                <?php endforeach; endif; unset($_from); ?>
					

				</ul>
			</div>
		</div>