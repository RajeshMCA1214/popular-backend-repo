<?php /* Smarty version 2.6.25, created on 2022-10-12 11:12:08
         compiled from companyAdminDashboard.tpl */ ?>
<?php require_once(SMARTY_CORE_DIR . 'core.load_plugins.php');
smarty_core_load_plugins(array('plugins' => array(array('modifier', 'date_format', 'companyAdminDashboard.tpl', 190, false),)), $this); ?>
<div class="container-fluid" id="content">
<div id="left" class='force-full no-resize'>
<?php echo '
	<style>
	#myCards ul li
	{
margin-bottom: 10px;
	}
	.navy
	{
		background-color: rgb(0, 46, 119);
	}
	.indigo
	{
		background-color: rgb(69, 23, 83);

	}
	.mbig
	{
font-size: medium;
	}
	</style>
'; ?>

		
<img src="./img/sss-logo.jpg" width="200" height="70" />

<!--
<div class="subnav">
    <div class="subnav-title">
        <a href="#" class='toggle-subnav'>
            <i class="fa fa-angle-down"></i>
            <span>Today Inward</span>
        </a>
    </div>
    <div class="subnav-content">
	<span>Warehouse A</span>

          <ul class="quickstats">
          <?php $_from = $this->_tpl_vars['todayGRNMat1']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }if (count($_from)):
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
	<div class="subnav-content">
	<span>Warehouse B</span>

          <ul class="quickstats">
          <?php $_from = $this->_tpl_vars['todayGRNMat2']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }if (count($_from)):
    foreach ($_from as $this->_tpl_vars['list']):
?>
           
			<span class="small"><?php echo $this->_tpl_vars['list']['material_code']; ?>
</span>&nbsp;&nbsp;
            <span class="mbig">-&nbsp;<?php echo $this->_tpl_vars['list']['received_qty']; ?>
</span><br />
        
        <?php endforeach; endif; unset($_from); ?> 
            
                        </ul>
    </div>
	<div class="subnav-content">
	<span>Warehouse C</span>

          <ul class="quickstats">
          <?php $_from = $this->_tpl_vars['todayGRNMat3']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }if (count($_from)):
    foreach ($_from as $this->_tpl_vars['list']):
?>
           
			<span class="small"><?php echo $this->_tpl_vars['list']['material_code']; ?>
</span>&nbsp;&nbsp;
            <span class="mbig">-&nbsp;<?php echo $this->_tpl_vars['list']['received_qty']; ?>
</span><br />
        
        <?php endforeach; endif; unset($_from); ?> 
	</div>	
</div>
<div class="subnav">
    <div class="subnav-title">
        <a href="#" class='toggle-subnav'>
            <i class="fa fa-angle-down"></i>
            <span>Today Outward</span>
        </a>
    </div>
    <div class="subnav-content">
	<span>Warehouse A</span>
        <ul class="quickstats">
        <?php $_from = $this->_tpl_vars['TodayOutwardMat1']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }if (count($_from)):
    foreach ($_from as $this->_tpl_vars['list']):
?>
           
			<span class="small"><?php echo $this->_tpl_vars['list']['material_code']; ?>
</span>&nbsp;&nbsp;
            <span class="mbig">-&nbsp;<?php echo $this->_tpl_vars['list']['outward_qty']; ?>
</span><br />
        
        <?php endforeach; endif; unset($_from); ?> 
           
        </ul>
    </div>
	<div class="subnav-content">
	<span>Warehouse B</span>
        <ul class="quickstats">
        <?php $_from = $this->_tpl_vars['TodayOutwardMat2']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }if (count($_from)):
    foreach ($_from as $this->_tpl_vars['list']):
?>
           
            <span class="small"><?php echo $this->_tpl_vars['list']['material_code']; ?>
</span>&nbsp;&nbsp;
            <span class="mbig">-&nbsp;<?php echo $this->_tpl_vars['list']['outward_qty']; ?>
</span><br />
        
        <?php endforeach; endif; unset($_from); ?> 
           
        </ul>
    </div>
	<div class="subnav-content">
	<span>Warehouse C</span>
        <ul class="quickstats">
        <?php $_from = $this->_tpl_vars['TodayOutwardMat3']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }if (count($_from)):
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
			<div class="container-fluid" id="myCards">
				<div class="page-header">
					<div class="pull-left">
						<h1>Company Admin Dashboard</h1>
					</div>
					<div class="pull-right">
						
						<ul class="stats">
							<li class='satgreen'>
								<i class="fa fa-money"></i>
								<div class="details">
								<span class="big"><?php echo $this->_tpl_vars['PettyAvailableCnt']['0']['PCA']; ?>
</span>
								<span>Petty Cash Available</span>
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
							<a href="companyAdminDashboard.php">Company Admin Dashboard</a>
						</li>
					</ul>
					<div class="close-bread">
						<a href="#">
							<i class="fa fa-times"></i>
						</a>
					</div>
				</div>
				

                <div class="row">
					<div class="col-sm-12">
						<div class="box box-color box-bordered">
							<div class="box-title">
								<h3>
									<i class="fa fa-th-large"></i>
									 Warehouse A
								</h3>
							</div>
							<div class="box-content">
                           
								<ul class="stats">
									<li class='blue'>
										<i class="fa fa-reply"></i>
										<div class="details">
											<span class="big"><?php echo $this->_tpl_vars['Warehouse1GRNPE']['0']['WH1GRNPEN']; ?>
</span>
											<span>GRN Pending</span>
										</div>
									</li>
                                    <li class='lightred'>
										<i class="fa fa-check"></i>
										<div class="details">
											<span class="big"><?php echo $this->_tpl_vars['W1PutlistPC']['0']['W1PLP']; ?>
</span>
											<span>Inward Stock Pending</span>
										</div>
									</li>
									<li class='green'>
										<i class="fa fa-shopping-cart"></i>
										<div class="details">
											<span class="big"><?php echo $this->_tpl_vars['WPutStatusPCNT1']['0']['W1PSP']; ?>
</span>
											<span>Put Status Pending</span>
										</div>
									</li>
									<li class='teal'>
										<i class="fa fa-cubes"></i>
										<div class="details">
											<span class="big"><?php echo $this->_tpl_vars['W1StockTransferInPEN']['0']['W1STIP']; ?>
</span>
											<span>Stock TransferIn Pending</span>
										</div>
									</li>
                                    <li class='indigo'>
										<i class="fa fa-truck"></i>
										<div class="details">
											<span class="big"><?php echo $this->_tpl_vars['WPickPendingCNT1']['0']['W1PICKPCNT']; ?>
</span>
											<span>Trip Pending</span>
										</div>
									</li>
									<li class='navy'>
										<i class="fa fa-truck"></i>
										<div class="details">
											<span class="big"><?php echo $this->_tpl_vars['W1OutwardPCNT']['0']['W1OUTWARDPECNT']; ?>
</span>
											<span>Outward Pending</span>
										</div>
									</li>
									<li class='grey'>
										<i class="fa fa-users"></i>
										<div class="details">
											<span class="big"><?php echo $this->_tpl_vars['W1GoodsReturnFECUS']['0']['W1GRFECNT']; ?>
</span>
											<span>Goods Return from End Customer</span>
										</div>
									</li>
									<li class='brown'>
										<i class="fa fa-pencil"></i>
										<div class="details">
											<span class="big"><?php echo $this->_tpl_vars['W1PendingEndKFGO']['0']['W1PEKFGO']; ?>
</span>
											<span>Pending End Km</span>
										</div>
									</li>
									
								</ul>	
							</div>
						</div>
					</div>
				</div>

                <div class="row">
					<div class="col-sm-12">
						<div class="box box-color box-bordered">
							<div class="box-title">
								<h3>
									<i class="fa fa-th-large"></i>
                                    Warehouse B
								</h3>
							</div>
							<div class="box-content">
							<ul class="stats">
							<li class='blue'>
								<i class="fa fa-reply"></i>
								<div class="details">
									<span class="big"><?php echo $this->_tpl_vars['Warehouse2GRNPE']['0']['WH2GRNPEN']; ?>
</span>
									<span>GRN Pending</span>
								</div>
							</li>
							<li class='lightred'>
							<i class="fa fa-check"></i>
							<div class="details">
								<span class="big"><?php echo $this->_tpl_vars['W2PutlistPC']['0']['W2PLP']; ?>
</span>
								<span>Inward Stock Pending</span>
							</div>
						</li>
						<li class='green'>
						<i class="fa fa-shopping-cart"></i>
						<div class="details">
							<span class="big"><?php echo $this->_tpl_vars['WPutStatusPCNT2']['0']['W2PSP']; ?>
</span>
							<span>Put Status Pending</span>
						</div>
					</li>
								
					<li class='teal'>
					<i class="fa fa-cubes"></i>
					<div class="details">
						<span class="big"><?php echo $this->_tpl_vars['W2StockTransferInPEN']['0']['W2STIP']; ?>
</span>
						<span>Stock TransferIn Pending</span>
					</div>
				    </li>
				    <li class='indigo'>
				    <i class="fa fa-truck"></i>
				    <div class="details">
					    <span class="big"><?php echo $this->_tpl_vars['WPickPendingCNT2']['0']['W2PICKPCNT']; ?>
</span>
					    <span>Trip Pending</span>
				    </div>
			        </li>

			        <li class='navy'>
			        <i class="fa fa-truck"></i>
			        <div class="details">
				        <span class="big"><?php echo $this->_tpl_vars['W2OutwardPCNT']['0']['W2OUTWARDPECNT']; ?>
</span>
				        <span>Outward Pending</span>
			        </div>
		            </li>

					<li class='grey'>
			        <i class="fa fa-users"></i>
			        <div class="details">
				        <span class="big"><?php echo $this->_tpl_vars['W2GoodsReturnFECUS']['0']['W2GRFECNT']; ?>
</span>
				        <span>Goods Return from End Customer</span>
			        </div>
		            </li>
					                 <li class='brown'>
										<i class="fa fa-pencil"></i>
										<div class="details">
											<span class="big"><?php echo $this->_tpl_vars['W2PendingEndKFGO']['0']['W2PEKFGO']; ?>
</span>
											<span>Pending End Km</span>
										</div>
									</li>
					
								</ul>
							</div>
						</div>
					</div>
				</div>

                <div class="row">
					<div class="col-sm-12">
						<div class="box box-color box-bordered">
							<div class="box-title">
								<h3>
									<i class="fa fa-th-large"></i>
                                    Warehouse C
								</h3>
							</div>
							<div class="box-content">
							<ul class="stats">
							<li class='blue'>
								<i class="fa fa-reply"></i>
								<div class="details">
									<span class="big"><?php echo $this->_tpl_vars['Warehouse3GRNPE']['0']['WH3GRNPEN']; ?>
</span>
									<span>GRN Pending</span>
								</div>
							</li>
							<li class='lightred'>
							<i class="fa fa-check"></i>
							<div class="details">
								<span class="big"><?php echo $this->_tpl_vars['W3PutlistPC']['0']['W3PLP']; ?>
</span>
								<span>Inward Stock Pending</span>
							</div>
						</li>
						<li class='green'>
						<i class="fa fa-shopping-cart"></i>
						<div class="details">
							<span class="big"><?php echo $this->_tpl_vars['WPutStatusPCNT3']['0']['W3PSP']; ?>
</span>
							<span>Put Status Pending</span>
						</div>
					</li>
								
					<li class='teal'>
					<i class="fa fa-cubes"></i>
					<div class="details">
						<span class="big"><?php echo $this->_tpl_vars['W3StockTransferInPEN']['0']['W3STIP']; ?>
</span>
						<span>Stock TransferIn Pending</span>
					</div>
				</li>
				<li class='indigo'>
				<i class="fa fa-truck"></i>
				<div class="details">
					<span class="big"><?php echo $this->_tpl_vars['WPickPendingCNT3']['0']['W3PICKPCNT']; ?>
</span>
					<span>Trip Pending</span>
				</div>
			</li>
			<li class='navy'>
			<i class="fa fa-truck"></i>
			<div class="details">
				<span class="big"><?php echo $this->_tpl_vars['W3OutwardPCNT']['0']['W3OUTWARDPECNT']; ?>
</span>
				<span>Outward Pending</span>
			</div>
		    </li>
			<li class='grey'>
			<i class="fa fa-users"></i>
			<div class="details">
				<span class="big"><?php echo $this->_tpl_vars['W3GoodsReturnFECUS']['0']['W3GRFECNT']; ?>
</span>
				<span>Goods Return from End Customer</span>
			</div>
		    </li>
			                        <li class='brown'>
										<i class="fa fa-pencil"></i>
										<div class="details">
											<span class="big"><?php echo $this->_tpl_vars['W3PendingEndKFGO']['0']['W3PEKFGO']; ?>
</span>
											<span>Pending End Km</span>
										</div>
									</li>
								</ul>
							</div>
						</div>
					</div>
				</div>
                
				
			</div>
		