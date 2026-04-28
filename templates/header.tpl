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
    {literal}
        <!--[if lte IE 9]>

            <script src="js/eakroko.min.js"></script>
		<script src="js/plugins/placeholder/jquery.placeholder.min.js"></script>
		<script>
			$(document).ready(function() {
				$('input, textarea').placeholder();
			});
		</script>
	<![endif]-->
    {/literal}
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
				{if $smarty.session.USER_GROUP eq 'Super Admin'}
        <!--    {elseif $smarty.session.USER_GROUP eq 'Warehouse Admin'}
                <li>
                    <a href="warehouseAdminDashboard.php">
                        <span>Dashboard</span>
                    </a>
                </li>
                {elseif $smarty.session.USER_GROUP eq 'Company Admin' ||  $smarty.session.USER_GROUP eq 'Company User' || $smarty.session.USER_GROUP eq 'Accounts Admin' ||  $smarty.session.USER_GROUP eq 'Accounts User'}
                    <li>
                        <a href="companyAdminDashboard.php">
                        <span>Dashboard</span>
                        </a>
                    </li>
            {/if}-->
                {foreach from=$RList item=roles}
                    {if $roles.role_name eq 'Masters'}
                        <li>
                            <a href="#" data-toggle="dropdown" class='dropdown-toggle'>
                                <span>Masters</span>
                                <span class="caret"></span>
                            </a>
                            <ul class="dropdown-menu">
                                {foreach from=$MasterRolesList item=MasterRoles}
                                    <li> <a href="{$MasterRoles.url}">{$MasterRoles.menuName}</a></li>
                                {/foreach}
                            </ul>
                        </li>
                    {/if}
                {/foreach}
				<li>
                    <a href="#" data-toggle="dropdown" class='dropdown-toggle'>
                        <span>Pick List</span>
                        <span class="caret"></span>
                    </a>
                    <ul class="dropdown-menu">
                        {foreach from=$PickRoleList item=Picklist}
                            <li> <a href="{$Picklist.url}">{$Picklist.menuName}</a></li>
                        {/foreach}

                    </ul>
                </li>
				<li>
                    <a href="#" data-toggle="dropdown" class='dropdown-toggle'>
                        <span>Check List</span>
                        <span class="caret"></span>
                    </a>
                    <ul class="dropdown-menu">
                        {foreach from=$CheckRoleList item=CheckList}
                            <li> <a href="{$CheckList.url}">{$CheckList.menuName}</a></li>
                        {/foreach}

                    </ul>
                </li>
              
				
				
                
            {if $smarty.session.USER_GROUP eq 'Super Admin' ||  $smarty.session.USER_GROUP eq 'Company Admin' ||  $smarty.session.USER_GROUP eq 'Company User' || $smarty.session.USER_GROUP eq 'Accounts Admin' ||  $smarty.session.USER_GROUP eq 'Accounts User'}
		
             
           
                {/if}
                <!--<li>
                    <a href="pickListReports.php" >
                        <span>Reports</span>
                        {* <span class="caret"></span> *}
                    </a>
                    {* <ul class="dropdown-menu">
                      {foreach from=$ReportList item=ReportRoles}
                            <li> <a href="{$ReportRoles.url}">{$ReportRoles.menuName}</a></li>
                        {/foreach}
                    </ul> *}
                </li>-->
				<li>
                    <a href="#" data-toggle="dropdown" class='dropdown-toggle'>
                        <span>Reports</span>
                        <span class="caret"></span>
                    </a>
                    <ul class="dropdown-menu">
                        {foreach from=$ReportList item=ReportRoles}
                            <li> <a href="{$ReportRoles.url}">{$ReportRoles.menuName}</a></li>
                        {/foreach}

                    </ul>
                </li>
               
            </ul>
            <div class="user">
                
                <div class="dropdown">
                    <a href="#" class='dropdown-toggle' data-toggle="dropdown">{$smarty.session.UserName}
                    {if $ViewUser.0.user_image neq ''}
                        <img src="file/UserProfile/{$ViewUser.0.user_image}" alt="" style="width: 30px; height: 30px;">
                        {elseif $ViewUser.0.user_image eq ''}
                
                            <img src="img/demo/user-1.jpg" alt="" style="width: 30px; height: 30px;">

                
                {/if}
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