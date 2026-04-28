<!-- Bootbox -->
<script src="js/plugins/bootbox/jquery.bootbox.js"></script>
<!-- Bootbox -->
<script src="js/plugins/form/jquery.form.min.js"></script>
<!-- Validation -->
<script src="js/plugins/validation/jquery.validate.min.js"></script>
<script src="js/plugins/validation/additional-methods.min.js"></script>
<!-- Sparkline -->
<script src="js/plugins/sparklines/jquery.sparklines.min.js"></script>


<script src="js/plugins/select2/select2.min.js"></script>
<!-- Bootbox -->
<script src="js/plugins/bootbox/jquery.bootbox.js"></script>
<!-- Bootbox -->
<script src="js/plugins/form/jquery.form.min.js"></script>
<!-- Validation -->
<script src="js/plugins/validation/jquery.validate.min.js"></script>
<script src="js/plugins/validation/additional-methods.min.js"></script>
<!-- TagsInput -->
<script src="js/plugins/tagsinput/jquery.tagsinput.min.js"></script>
<!-- Custom file upload -->
<script src="js/plugins/fileupload/bootstrap-fileupload.min.js"></script>
<!-- jQuery UI -->
<link rel="stylesheet" href="css/plugins/jquery-ui/jquery-ui.min.css">
<!-- Tagsinput -->
<link rel="stylesheet" href="css/plugins/tagsinput/jquery.tagsinput.css">
<!-- select2 -->
<link rel="stylesheet" href="css/plugins/select2/select2.css">



{literal}
    <script type="text/javascript">
            $(document).ready(function() {
                $("#formadd").click(function(){
                  FormName= document.ProfileUpdate;
                FormName.method= "POST";
                  FormName.submit();	
    });
        $("#emailchange").click(function(event) {
            event.preventDefault()
            var email_id = document.getElementById("email_id").value
            $.post("ajax_updateemail.php",{email_id:email_id},function(data){
            console.log(data)
            alert("Your email has been updated");
        })
        });

        $("#mobilechange").click(function(event) {
            
        event.preventDefault()

            var mobile_no = document.getElementById("mobile_no").value

            $.post("ajax_updatemobile.php",{mobile_no:mobile_no},function(data){
            console.log(data)
            alert("Your Mobile no has been updated");

        })

        });

        $("#passwordchange").click(function(event) {
            event.preventDefault()
            var password = document.getElementById("password").value

            $.post("ajax_updatepassword.php",{password:password},function(data){
            console.log(data)
            alert("Your Password has been updated");
        })
        });
        });

        
    </script>
{/literal}

<br />
<br />
        {include file='userleft.tpl'}

    <div id="main">
        <div class="container-fluid">
            <div class="page-header">
                <div class="pull-left">
                    <h1>Edit Profile</h1>
                </div>
               
            </div>
            <div class="breadcrumbs">
                <ul>                    
                    <li>
                        <a href="dashboard.php">Dashboard</a>
                        <i class="fa fa-angle-right"></i>
                    </li>
                    <li>
                        <a href="#">Edit Profile</a>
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
                                <i class="fa fa-user"></i>
                                Edit user profile
                            </h3>
                        </div>
                        <div class="box-content nopadding">
                            <ul class="tabs tabs-inline tabs-top">
                                <li class='active'>
                                    <a href="#profile" data-toggle='tab'>
                                        <i class="fa fa-user"></i>Profile</a>
                                </li>
                                <!--<li>
										<a href="#notifications" data-toggle='tab'>
											<i class="fa fa-bullhorn"></i>Notifications</a>
									</li>
									<li>
										<a href="#security" data-toggle='tab'>
											<i class="fa fa-lock"></i>Security</a>
									</li>-->
                            </ul>
                            <div class="tab-content padding tab-content-inline tab-content-bottom">
                                <div class="tab-pane active" id="profile">
                                    <form action="#" class="form-horizontal" method="POST" enctype="multipart/form-data" name="ProfileUpdate" id="ProfileUpdate">
                                        <input type="hidden" id="hdAction" name="hdAction" value="">
                                        <div class="row">
                                            <div class="col-sm-2">
                                                <div class="fileinput fileinput-new" data-provides="fileinput">
                                                    <div class="fileinput-preview thumbnail" data-trigger="fileinput"
                                                        >
                                                        
                                                    {if $ViewUser.0.user_image neq ''}
                                                        <img src="file/UserProfile/{$ViewUser.0.user_image}" alt="" style="width: 84px; height: 84px;">
                                                        {elseif $ViewUser.0.user_image eq ''}
                                                
                                                            <img src="img/demo/user-1.jpg" alt="" style="width: 84px; height: 84px;">

                                                
                                                {/if}

                                                    </div>
                                                    <div>
                                                        <span class="btn btn-default btn-file">
                                                        <label for="userLogo" class="control-label">Select image:</label>
                                                        <input type="file" multiple name="userLogo" id="userLogo" accept=".jpg,.jpeg,.png,.gif"  class="form-control">
                                                        </span>
                                                        <a href="#" class="btn btn-default fileinput-exists"
                                                            data-dismiss="fileinput">Remove</a>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-sm-10">
                                                <div class="form-group">
                                                    <label for="username" class="control-label col-sm-2 right">Name:</label>
                                                    <div class="col-sm-10">
                                                        <input type="text" name="username" id="username" class='form-control'
                                                            value="{if $ViewUser.0.username neq ''}{$ViewUser.0.username}{/if}">
                                                    </div>
                                                </div>

                                                <div class="form-group">
                                                    <label for="user_group" class="control-label col-sm-2 right">User
                                                        Group:</label>
                                                    <div class="col-sm-10">
                                                        <input type="text" name="user_group" id="user_group"
                                                            class='form-control'
                                                            value="{if $ViewUser.0.user_group neq ''}{$ViewUser.0.user_group}{/if}"
                                                            readonly="readonly">
                                                    </div>
                                                </div>
                                                <div class="form-group">
                                                    <label for="designation"
                                                        class="control-label col-sm-2 right">Designation:</label>
                                                    <div class="col-sm-10">
                                                        <input type="text" name="designation" id="designation"
                                                            class='form-control'
                                                            value="{if $ViewUser.0.designation neq ''}{$ViewUser.0.designation}{/if}"
                                                            readonly="readonly">
                                                    </div>
                                                </div>
                                                <div class="form-group form">
                                                    <label for="email_id"
                                                        class="control-label col-sm-2 right">Email:</label>
                                                    <div class="col-sm-10">
                                                        <input type="email" name="email_id" id="email_id" class='form-control '
                                                            value="{if $ViewUser.0.email_id neq ''}{$ViewUser.0.email_id}{/if}">
                                                        <div>
                                                            <button type="button" class="btn btn-grey-4 "
                                                                id="emailchange">Update</button>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="form-group">
                                                    <label for="mobile_no" class="control-label col-sm-2 right">Contact
                                                        Number:</label>
                                                    <div class="col-sm-10">
                                                        <input type="text" name="mobile_no" id="mobile_no"
                                                            class='form-control'
                                                            value="{if $ViewUser.0.mobile_no neq ''}{$ViewUser.0.mobile_no}{/if}">
                                                                <button type="button" class="btn btn-grey-4 "
                                                                id="mobilechange">Update</button>
                                                    </div>
                                                </div>
                                                <div class="form-group">
                                                    <label for="pw"
                                                        class="control-label col-sm-2 right">Password:</label>
                                                    <div class="col-sm-10">
                                                        <input type="password" name="password" id="password" class='form-control'
                                                            value="{if $ViewUser.0.password neq ''}{$ViewUser.0.password}{/if}">
                                                        <div class="form-button">
                                                        <button type="button" class="btn btn-grey-4 "
                                                        id="passwordchange">Update</button>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="form-actions">
                                                <input type="button" id="formadd" class='btn btn-success' value="Submit">
                                                    <input type="reset" class='btn btn-danger' value="Discard Changes">
                                                </div>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>