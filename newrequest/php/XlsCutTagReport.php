<?php

error_reporting(E_ALL);
ini_set('display_errors', TRUE);
ini_set('display_startup_errors', TRUE);

define('EOL',(PHP_SAPI == 'cli') ? PHP_EOL : '<br />');

date_default_timezone_set('Asia/Kolkata');

$from = $_GET['fromDate'];
$to = $_GET['toDate'];
$pick_category=$_GET['pick_category'];
$employee_code=$_GET['employee_code'];


include "XlsCutTagReport.inc.php";


require_once './Classes/PHPExcel/IOFactory.php';


$callStartTime = microtime(true);

$objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel5');
$objWriter->save(str_replace('.php', '.xls', __FILE__));
$callEndTime = microtime(true);
$callTime = $callEndTime - $callStartTime;


header('Content-Type: application/vnd.ms-excel');
header('Content-Disposition: attachment;filename="Cut Tag Report-'.date("Y-M-d")."-".time().'.xls"');
header('Cache-Control: max-age=0');

header('Cache-Control: max-age=1');


header ('Expires: Mon, 26 Jul 1997 05:00:00 GMT'); // Date in the past
header ('Last-Modified: '.gmdate('D, d M Y H:i:s').' GMT'); // always modified
header ('Cache-Control: cache, must-revalidate'); // HTTP/1.1
header ('Pragma: public'); // HTTP/1.0

$objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel5');
$objWriter->save('php://output');

