<!doctype html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no" />
	<!-- Apple devices fullscreen -->
	<meta name="apple-mobile-web-app-capable" content="yes" />
	<!-- Apple devices fullscreen -->
	<meta names="apple-mobile-web-app-status-bar-style" content="black-translucent" />

	<title>Galaxy Software - Login</title>

	<!-- Bootstrap -->
	<link rel="stylesheet" href="css/bootstrap.min.css">
	<!-- icheck -->
	<link rel="stylesheet" href="css/plugins/icheck/all.css">
	<!-- Theme CSS -->
	<link rel="stylesheet" href="css/style.css">
	<!-- Color CSS -->
	<link rel="stylesheet" href="css/themes.css">
	<!-- jQuery -->
	<script src="js/jquery.min.js"></script>

	<!-- Nice Scroll -->
	<script src="js/plugins/nicescroll/jquery.nicescroll.min.js"></script>
	<!-- Validation -->
	<script src="js/plugins/validation/jquery.validate.min.js"></script>
	<script src="js/plugins/validation/additional-methods.min.js"></script>
	<!-- icheck -->
	<script src="js/plugins/icheck/jquery.icheck.min.js"></script>
	<!-- Bootstrap -->
	<script src="js/bootstrap.min.js"></script>
	<script src="js/eakroko.js"></script>
{literal}
<style type="text/css">
.isa_success
{
color:#4F8A10;
background-color:#DFF2BF;
}
.error
{
color:#D8000C;
/*background-color:#FFBABA;*/
}
.isa_error
{
color:#D8000C;
text-align:center;
background-color:#FFBABA;
}
.isa_success i,.isa_error i
{
margin:10px 22px;
font-size:2em;
/*vertical-align:middle;*/
}
</style>


	<!--[if lte IE 9]>
		<script src="js/plugins/placeholder/jquery.placeholder.min.js"></script>
		<script>
			$(document).ready(function() {
				$('input, textarea').placeholder();
			});
		</script>
	<![endif]-->
<script type="text/javascript">	
	$(document).ready(function(){
		// Prettify code blocks
		prettyPrint();

		// Select all code on focus
		function SelectText(element) {
		    var doc = document
		        , text = doc.getElementById(element)
		        , range, selection
		    ;    
		    if (doc.body.createTextRange) {
		        range = document.body.createTextRange();
		        range.moveToElementText(text);
		        range.select();
		    } else if (window.getSelection) {
		        selection = window.getSelection();        
		        range = document.createRange();
		        range.selectNodeContents(text);
		        selection.removeAllRanges();
		        selection.addRange(range);
		    }
		}

		$(function() {
		    $('pre').click(function() {
		        var preID = $(this).attr('id');
		        SelectText(preID);
		    });
		});
	});
</script>
<link rel="stylesheet" href= "./codebase/skins/dhtmlxmessage_dhx_skyblue.css" type="text/css" media="all"/>

<style>
@media screen and (max-width: 600px) {
  #title_message {
    visibility: hidden;
    clear: both;
    float: left;
    margin: 10px auto 5px 20px;
    width: 28%;
    display: none;
  }
}
</style>
<script type="text/javascript">
$(document).ready(function(){
//alert("Hai");
$("#LineForm").click(function(){

				var fields=["line_no","shift_no"];
				for(i=0;i<fields.length;i++)
				{
				
				current_iteration = document.getElementById(fields[i]).value;
				
				document.getElementById(fields[i]).style.borderColor="";
						if(current_iteration=="0")
						{			
						document.getElementById(fields[i]).focus();
						document.getElementById(fields[i]).style.borderColor="red";	
						alert("Select Appropriate Option!");
									return false;
						}	
					
					


				}				
              FormName= document.LineForm;
  			  FormName.method= "POST";
              FormName.submit(); 
			                 });
							 
							 
		
  
							 });

</script>

<script type="text/javascript">
function SubmitForm(){

var fields=["line_no","shift_no"];
				for(i=0;i<fields.length;i++)
				{
				
				current_iteration = document.getElementById(fields[i]).value;
				
				document.getElementById(fields[i]).style.borderColor="";
						if(current_iteration=="0")
						{			
						document.getElementById(fields[i]).focus();
						document.getElementById(fields[i]).style.borderColor="red";	
						alert("Select Appropriate Option!");
						return false;
						}	
					
					


				}				
              FormName= document.LineForm;
  			  FormName.method= "POST";
              FormName.submit(); 
			    
}
</script>
<script>
$('body').keypress(function(e){
if (e.keyCode == 13)
{
    $('#LineForm').submit();
}
});

</script>
{/literal}
	<!-- Favicon -->
	<link rel="shortcut icon" href="img/favicon.ico" />
	<!-- Apple devices Homescreen icon -->
	<link rel="apple-touch-icon-precomposed" href="img/apple-touch-icon-precomposed.png" />

</head>

<body class='login'>
	<div class="wrapper">
		<h1>
			<a href="index.php">
				<img src="img/superautoforgelogo.png" alt="Galaxy Software- Star Labels" class='retina-ready'  width="340px" height="80px"></a>
		</h1>
		<div class="login-body">
		  {if $ErrorMessage neq ""}
			<div class="isa_error" align="center">
			<br />
			<center><strong>{$ErrorMessage}</strong></center>		
			<br /> 
			</div>
		 {/if}
			<h2 align="center">Select Line &amp; Shift</h2>
			<form action="selectLine.php" method='post' class='form-validate' id="LineForm">
				<div class="form-group">
												<label for="textfield" class="control-label">Select Line:</label>
												<select name="line_no" id="line_no" class="chosen-select form-control " >
												
												<option value="0" selected="selected">---- Select Line----</option>
												{foreach from=$ListLines item=Lines} 
												<option value="{$Lines.Slno}">{$Lines.line_name}</option>
												{/foreach} 
												
											</select>
											</div>
				
					<div class="form-group">
												<label for="textfield" class="control-label">Select Shift:</label>
												<select name="shift_no" id="shift_no" class="chosen-select form-control ">
											
												<option value="0" selected="selected">---- Select Shift----</option>
												{foreach from=$ListShift item=Shift} 
												<option value="{$Shift.shift_no}">{$Shift.shift_name}</option>
												{/foreach} 
												
											</select>
											</div>
				
				<div class="submit">
					<!--<div class="remember">
						<input type="checkbox" name="remember" class='icheck-me' data-skin="square" data-color="blue" id="remember">
						<label for="remember">Remember me</label>
					</div>-->
					<input type="submit" value="Next Page" class='btn btn-primary'>
				</div>
			</form>
			<div class="forget">
				
					<span>&nbsp;</span>
				
			</div>
		</div>
	</div>

</body>

</html>
