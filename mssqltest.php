<?php
// Server in the this format: <computer>\<instance name> or 
// <server>,<port> when using a non default port number
$server = '192.168.1.7';

// Connect to MSSQL
$link = mssql_connect($server, 'DSSPL', 'Adroit@2021');

if (!$link) {
    die('Something went wrong while connecting to MSSQL');
}
?> 

