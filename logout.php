<?php
session_start();
session_unset();
session_destroy();
$url = "index.php";
if(isset($_GET["session_expired"])) {
	$url .= "?session_expired=" . $_GET["session_expired"];
}
else
{
$url .= "?logout=true";
}
header("Location:".$url);
?> 