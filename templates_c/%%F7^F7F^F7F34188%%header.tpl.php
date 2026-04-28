<?php /* Smarty version 2.6.25, created on 2023-06-21 10:46:07
         compiled from header.tpl */ ?>
<!doctype html>
<html>

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no" />
    <!-- Apple devices fullscreen -->
    <meta name="apple-mobile-web-app-capable" content="yes" />
    <!-- Apple devices fullscreen -->
    <meta names="apple-mobile-web-app-status-bar-style" content="black-translucent" />
    <title>TASCA- Cloud Warehouse Software </title>
    <!-- Bootstrap -->
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <!-- jQuery UI -->
    <link rel="stylesheet" href="css/plugins/jquery-ui/jquery-ui.min.css">
    <!-- Theme CSS -->
    <link rel="stylesheet" href="css/style.css">
    <!-- Color CSS -->
    <link rel="stylesheet" href="css/themes.css">


	<script src='js/a076d05399.js' ></script>
    <!-- jQuery -->
    <script src="js/jquery.min.js"></script>
    <!-- Nice Scroll -->
    <script src="js/plugins/nicescroll/jquery.nicescroll.min.js"></script>
    <!-- imagesLoaded -->
    <script src="js/plugins/imagesLoaded/jquery.imagesloaded.min.js"></script>
    <!-- jQuery UI -->
    <script src="js/plugins/jquery-ui/jquery-ui.js"></script>
    <!-- slimScroll -->
    <script src="js/plugins/slimscroll/jquery.slimscroll.min.js"></script>
    <!-- Bootstrap -->
    <script src="js/bootstrap.min.js"></script>
    <!-- Bootbox -->
    <!-- Theme framework -->
    <script src="js/eakroko.min.js"></script>
    <!-- Theme scripts -->
    <script src="js/application.min.js"></script>
    <!-- Just for demonstration -->
    <script src="js/demonstration.min.js"></script>
    <?php echo '
        <!--[if lte IE 9]>

            <script src="js/eakroko.min.js"></script>
		<script src="js/plugins/placeholder/jquery.placeholder.min.js"></script>
		<script>
			$(document).ready(function() {
				$(\'input, textarea\').placeholder();
			});
		</script>
	<![endif]-->
    '; ?>

    <!-- Favicon -->
    <link rel="shortcut icon" href="img/favicon.ico" />
    <!-- Apple devices Homescreen icon -->
    <link rel="apple-touch-icon-precomposed" href="img/apple-touch-icon-precomposed.png" />
</head>
<body class='theme-darkblue' data-layout-sidebar="fixed" data-layout-topbar="fixed">
    <div id="navigation">
        <div class="container-fluid">
            <a href="dashboard.php" ><img src="img/logo-light.png" alt="tasca WMS" class='retina-ready'  style="width:220px; height:45px; float:left;
  padding-right: 59px;
  padding-left: 5px;"></a>
            <a href="#" class="toggle-nav" rel="tooltip" data-placement="bottom" title="Toggle navigation">
                <i class="fa fa-bars"></i>
            </a>
            <ul class='main-nav'>
                <li>
                    <a href="dashboard.php">
                        <span>Dashboard</span>
                    </a>
                </li>
				<?php if ($this->_supers['session']['USER_GROUP'] == 'Super Admin'): ?>
        <!--    <?php elseif ($this->_supers['session']['USER_GROUP'] == 'Warehouse Admin'): ?>
                <li>
                    <a href="warehouseAdminDashboard.php">
                        <span>Dashboard</span>
                    </a>
                </li>
                <?php elseif ($this->_supers['session']['USER_GROUP'] == 'Company Admin' || $this->_supers['session']['USER_GROUP'] == 'Company User' || $this->_supers['session']['USER_GROUP'] == 'Accounts Admin' || $this->_supers['session']['USER_GROUP'] == 'Accounts User'): ?>
                    <li>
                        <a href="companyAdminDashboard.php">
                        <span>Dashboard</span>
                        </a>
                    </li>
            <?php endif; ?>-->
                <?php $_from = $this->_tpl_vars['RList']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }if (count($_from)):
    foreach ($_from as $this->_tpl_vars['roles']):
?>
                    <?php if ($this->_tpl_vars['roles']['role_name'] == 'Masters'): ?>
                        <li>
                            <a href="#" data-toggle="dropdown" class='dropdown-toggle'>
                                <span>Masters</span>
                                <span class="caret"></span>
                            </a>
                            <ul class="dropdown-menu">
                                <?php $_from = $this->_tpl_vars['MasterRolesList']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }if (count($_from)):
    foreach ($_from as $this->_tpl_vars['MasterRoles']):
?>
                                    <li> <a href="<?php echo $this->_tpl_vars['MasterRoles']['url']; ?>
"><?php echo $this->_tpl_vars['MasterRoles']['menuName']; ?>
</a></li>
                                <?php endforeach; endif; unset($_from); ?>
                            </ul>
                        </li>
                    <?php endif; ?>
                <?php endforeach; endif; unset($_from); ?>
				<li>
                    <a href="#" data-toggle="dropdown" class='dropdown-toggle'>
                        <span>Pick List</span>
                        <span class="caret"></span>
                    </a>
                    <ul class="dropdown-menu">
                        <?php $_from = $this->_tpl_vars['PickRoleList']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }if (count($_from)):
    foreach ($_from as $this->_tpl_vars['Picklist']):
?>
                            <li> <a href="<?php echo $this->_tpl_vars['Picklist']['url']; ?>
"><?php echo $this->_tpl_vars['Picklist']['menuName']; ?>
</a></li>
                        <?php endforeach; endif; unset($_from); ?>

                    </ul>
                </li>
				<li>
                    <a href="#" data-toggle="dropdown" class='dropdown-toggle'>
                        <span>Check List</span>
                        <span class="caret"></span>
                    </a>
                    <ul class="dropdown-menu">
                        <?php $_from = $this->_tpl_vars['CheckRoleList']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }if (count($_from)):
    foreach ($_from as $this->_tpl_vars['CheckList']):
?>
                            <li> <a href="<?php echo $this->_tpl_vars['CheckList']['url']; ?>
"><?php echo $this->_tpl_vars['CheckList']['menuName']; ?>
</a></li>
                        <?php endforeach; endif; unset($_from); ?>

                    </ul>
                </li>
              
				
				
                
            <?php if ($this->_supers['session']['USER_GROUP'] == 'Super Admin' || $this->_supers['session']['USER_GROUP'] == 'Company Admin' || $this->_supers['session']['USER_GROUP'] == 'Company User' || $this->_supers['session']['USER_GROUP'] == 'Accounts Admin' || $this->_supers['session']['USER_GROUP'] == 'Accounts User'): ?>
		
             
           
                <?php endif; ?>
                <!--<li>
                    <a href="pickListReports.php" >
                        <span>Reports</span>
                                            </a>
                                    </li>-->
				<li>
                    <a href="#" data-toggle="dropdown" class='dropdown-toggle'>
                        <span>Reports</span>
                        <span class="caret"></span>
                    </a>
                    <ul class="dropdown-menu">
                        <?php $_from = $this->_tpl_vars['ReportList']; if (!is_array($_from) && !is_object($_from)) { settype($_from, 'array'); }if (count($_from)):
    foreach ($_from as $this->_tpl_vars['ReportRoles']):
?>
                            <li> <a href="<?php echo $this->_tpl_vars['ReportRoles']['url']; ?>
"><?php echo $this->_tpl_vars['ReportRoles']['menuName']; ?>
</a></li>
                        <?php endforeach; endif; unset($_from); ?>

                    </ul>
                </li>
               
            </ul>
            <div class="user">
                
                <div class="dropdown">
                    <a href="#" class='dropdown-toggle' data-toggle="dropdown"><?php echo $this->_supers['session']['UserName']; ?>

                    <?php if ($this->_tpl_vars['ViewUser']['0']['user_image'] != ''): ?>
                        <img src="file/UserProfile/<?php echo $this->_tpl_vars['ViewUser']['0']['user_image']; ?>
" alt="" style="width: 30px; height: 30px;">
                        <?php elseif ($this->_tpl_vars['ViewUser']['0']['user_image'] == ''): ?>
                
                            <img src="img/demo/user-1.jpg" alt="" style="width: 30px; height: 30px;">

                
                <?php endif; ?>
                    </a>
                    <ul class="dropdown-menu pull-right">
                        <li>
                            <a href="profile.php">Edit profile</a>
                        </li>
                        <li>
                            <a href="logout.php">Sign Out</a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>