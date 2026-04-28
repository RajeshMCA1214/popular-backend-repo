<?php
# FileName="Connection_php_mysql.htm"
# Type="MYSQL"
# HTTP="true"

/*
$hostname = "184.168.126.246";
$database = "swiftsup_warehousedb";
$username = "swiftsup_dbadmin";
$password = "Swift@2021";
$conn = mysql_connect($hostname, $username, $password) or trigger_error(mysql_error(),E_USER_ERROR);
*/
$hostname= "localhost";
$database = "tasca_popular";
$username = "root";
$password = "";
$conn = mysql_connect($hostname, $username, $password) or trigger_error(mysql_error(),E_USER_ERROR);


?>