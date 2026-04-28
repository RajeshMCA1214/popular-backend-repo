<?php /* Smarty version 2.6.25, created on 2022-10-12 11:20:31
         compiled from warehouseAdminDashboard.tpl */ ?>
<?php require_once(SMARTY_CORE_DIR . 'core.load_plugins.php');
smarty_core_load_plugins(array('plugins' => array(array('function', 'math', 'warehouseAdminDashboard.tpl', 63, false),array('modifier', 'date_format', 'warehouseAdminDashboard.tpl', 133, false),)), $this); ?>
<div class="container-fluid" id="content">
<div id="left" class='force-full no-resize'>
<?php echo '
<style>
.mbig
{
    font-size: medium;
}
</style>
'; ?>
		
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
          <?php $_from = $this->_tpl_vars['todayGRNMat']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }if (count($_from)):
    foreach ($_from as $this->_tpl_vars['list']):
?>
           
           <span class="small"><?php echo $this->_tpl_vars['list']['material_code']; ?>
</span>&nbsp;&nbsp;
           <span class="mbig">-&nbsp;<?php echo $this->_tpl_vars['list']['received_qty']; ?>
</span><br />
        
        <?php endforeach; endif; unset($_from); ?> 
            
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
            <?php echo smarty_function_math(array('equation' => "x/y",'x' => $this->_tpl_vars['todayGRNCNT']['0']['TODAYGRN'],'y' => $this->_tpl_vars['todayPenGRNCNT']['0']['TODAYGRN'],'assign' => 'z'), $this);?>

            <?php echo smarty_function_math(array('equation' => "(GrnAvg*100)/todayGRN",'GrnAvg' => $this->_tpl_vars['z'],'todayGRN' => $this->_tpl_vars['todayGRNCNT']['0']['TODAYGRN'],'assign' => 'total'), $this);?>

            <?php echo smarty_function_math(array('equation' => "x/y",'a' => 80,'b' => 60,'assign' => 'c'), $this);?>

            <?php echo smarty_function_math(array('equation' => "(GrnAvga*100)/todayGRNa",'GrnAvga' => $this->_tpl_vars['c'],'todayGRNa' => 80,'assign' => 'tototal'), $this);?>

           <input type="text" value="<?php echo $this->_tpl_vars['tototal']; ?>
">
                <div class="bar" style="width:<?php echo $this->_tpl_vars['total']; ?>
%"></div>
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
        <?php $_from = $this->_tpl_vars['TodayOutwardMat']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }if (count($_from)):
    foreach ($_from as $this->_tpl_vars['list']):
?>
           
            <span class="small"><?php echo $this->_tpl_vars['list']['material_code']; ?>
</span>&nbsp;&nbsp;
            <span class="mbig">-&nbsp;<?php echo $this->_tpl_vars['list']['outward_qty']; ?>
</span><br />
        
        <?php endforeach; endif; unset($_from); ?> 
           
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
                                <span class='big'><?php echo $this->_tpl_vars['todayTRIPCNT']['0']['TodayTrip']; ?>
</span>
                            <span class='name'>Today Trip</span>
                            </div>
                      
                        </li>
                        <li class='lightgrey'>
                          
                        <i class="fa fa-truck"></i>
								<div class="details">
                                <span class='big'><?php echo $this->_tpl_vars['TodayOutwardCNT']['0']['TODAYOCNT']; ?>
</span>

                            <span >Today Outward</span>
                            </div>
               
							</li>
							<li class='satgreen'>
								<i class="fa fa-reply"></i>
								<div class="details">
                                <span class='big'><?php echo $this->_tpl_vars['todayGRNCNT']['0']['TODAYGRN']; ?>
</span>
                            <span class='name'>Today GRN</span>
									
								</div>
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
                                <i class="fa fa-reply"></i>&nbsp;&nbsp;<?php echo $this->_tpl_vars['GRNPendingCNT']['0']['GRNPCNT']; ?>
</span>
                            <span class='name'>GRN Pending Count</span>
                        </a>
                        </li>

                        <li class="blue long">
                        <a href="#">
                            <span class='count'>
                                <i class="fa fa-check"></i>&nbsp;&nbsp;<?php echo $this->_tpl_vars['PutListPCNT']['0']['PUTLPCNT']; ?>
</span>
                            <span class='name'>Inward Stock Pending Count</span>
                        </a>
                        </li>

                        <li class="btn-success long">
                        <a href="#">
                            <span class='count'>
                                <i class="fa fa-file"></i>&nbsp;&nbsp;<?php echo $this->_tpl_vars['PutstatusPCNT']['0']['PUTSPCNT']; ?>
</span>
                            <span class='name'>Put Status Pending Count</span>
                        </a>
                        </li>

                        <li class="orange long">
                        <a href="#">
                            <span class='count'>
                                <i class="fa fa-cubes"></i>&nbsp;&nbsp;<?php echo $this->_tpl_vars['StockTransferInPCNT']['0']['STOCKTIPCNT']; ?>
</span>
                            <span class='name'>Stock TransferIn Pending Count</span>
                        </a>
                        </li>

                        

                        <li class="lightgrey long">
                        <a href="#">
                            <span class='count'>
                                    <i class="fa fa-shopping-cart"></i>&nbsp;&nbsp;<?php echo $this->_tpl_vars['PickPendingCNT']['0']['PICKPCNT']; ?>
</span>
                            <span class='name'>Pick Pending</span>
                        </a>
                        </li>

                        <li class="btn-danger long">
                        <a href="#">
                            <span class='count'>
                                <i class="fa fa-truck"></i>&nbsp;&nbsp;<?php echo $this->_tpl_vars['OutwardPCNT']['0']['OUTWARDPECNT']; ?>
</span>
                            <span class='name'>Outward Pending Count</span>
                        </a>
                        </li>

                        <li class="lime long">
                        <a href="#">
                            <span class='count'>
                                <i class="fa fa-users"></i>&nbsp;&nbsp;<?php echo $this->_tpl_vars['GoodsReturnFECUS']['0']['GRFECNT']; ?>
</span>
                            <span class='name'>Goods Return From End Customer</span>
                        </a>
                        </li>

                        <li class="grey long">
                        <a href="#">
                            <span class='count'>
                                <i class="fa fa-pencil"></i>&nbsp;&nbsp;<?php echo $this->_tpl_vars['PendingEndKFGO']['0']['PEKFGO']; ?>
</span>
                            <span class='name'>Pending End Km</span>
                        </a>
                        </li>


                        
						</ul>
					</div>
				</div>
                
				
			</div>
		