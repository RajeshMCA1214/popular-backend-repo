<?php
    require('includes/common.php');
	require('Connections/TASCA.php');
?>
<html>
<head>
<title> Qr Print</title>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<?php /*?><script src="./dist/barcodes/JsBarcode.code128.min.js"></script>
<script src="./dist/JsBarcode.all.min.js"></script><?php */?>

</head>
<body> 
<?php
//ini_set('display_errors', 1);
//ini_set('display_startup_errors', 1);
//error_reporting(E_ALL);
include('qrcodefile/qrlib.php');	
	
$PNG_TEMP_DIR = dirname(__FILE__).DIRECTORY_SEPARATOR.'qrcodefile/temp'.DIRECTORY_SEPARATOR;
$PNG_WEB_DIR = 'qrcodefile/temp/';
$filename = $PNG_TEMP_DIR.'test.png';

?>
             <table style="padding:100px; margin-left:5px; margin-top:-260px;" border="0">  	
					<table width="480px" style="margin-left:-70px; margin-top:5px;" border="0" cellpadding="0" >
					<tr >
					
							<?php 	
									$filename = $PNG_TEMP_DIR.'test.png';
									$filename = $PNG_TEMP_DIR.'test'.md5($_GET["bin_name"]).'.png';
									QRcode::png($_GET['bin_name'], $filename, 3); 									
									?>"
									
									<td class="">
													<!--<div style="font-size:15px;margin-top:10px; margin-left:50px">&ensp;&ensp;<strong>QTY :<span style="font-size:15px;"></span></strong> &nbsp;&nbsp;<strong>RCVD.QTY :<span style="font-size:15px;"></span></strong></div>-->

												<table style="transform:rotate(360deg);margin-top:2px;margin-bottom:-10px; margin-left:40px; margin-right:-40px;">
												 <tr>
												 <td ><?php echo '<img src="'.$PNG_WEB_DIR.basename($filename).'" style="width:100px;height:100px"/>'; ?><p align="right" style="margin-left:120px; margin-top:-70px; font-size:50px"> <strong><?php echo $_GET['bin_name']; ?></strong></p</td>
												 </tr>
												 <!--<tr>
												 <td align="center"  > <br></td>
												 </tr>-->
												 </table>	
												
												<div style="font-size:15px;margin-top:30px; margin-left:70px"></div>
													
													
											</td>			
						
											
							</tr>
											
											
							</table>
								
		   	    </table> 
		   	   
    <script type="text/javascript">
		 //window.onload=function(){self.print();} 
    </script>
	<style>
table 
{
	font-family: Calibri;
		
}

@media print
{
@page{ margin:0;}
body{margin: 1.4cm;}
.exclude {
        display: none !important;
    }

    .printOnly {
        display:block !important;
    }

    div#data,
    div#data div {
        width: 98% !important;
        border: none !important;
    }

    table.plain { page-break-inside:avoid; }
}
.print:last-child {
     page-break-after: auto;
}
.pad
{
padding-left:.5em;
padding-top:.5em;
}
.margin
{
margin-top:-260px;
}
.spa
{
margin-right:5px;
}

</style>
	</body>
</html>