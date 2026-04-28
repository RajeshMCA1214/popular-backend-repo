<?php

	//database configuration
/*
	$host       = "localhost";
	$user       = "root";
	$pass       = "";
	$database   = "android_news_app";
	
	$connect    = new mysqli($host, $user, $pass, $database) or die("Error : ".mysql_error());		
	*/
DEFINE('DB_HOST', "68.178.162.141");
DEFINE('DB_USER', "tasca_popular");
DEFINE('DB_PASSWORD', "Popular@2022");
DEFINE('DB_NAME', "tasca_popular");
/*
define('DB_HOST', '68.178.162.141');
    define('DB_USER', 'tasca_popular');
    define('DB_PASSWORD', 'Popular@2022');
    define('DB_DATABASE', 'tasca_popular');
*/



$mysqli = @mysql_connect(DB_HOST, DB_USER, DB_PASSWORD) or die('Could not connect to MySQL');
@mysql_select_db(DB_NAME) or die('Could not select the database');
	
?>