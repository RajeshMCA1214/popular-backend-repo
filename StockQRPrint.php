<?php
    require('includes/common.php');
	require('Connections/TASCA.php');
?>
<html>
<head>
<title> QR Print</title>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<?php /*?><script src="./dist/barcodes/JsBarcode.code128.min.js"></script>
<script src="./dist/JsBarcode.all.min.js"></script><?php */?>

</head>
<body> 
<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
include('qrcodefile/qrlib.php');	
	
$PNG_TEMP_DIR = dirname(__FILE__).DIRECTORY_SEPARATOR.'qrcodefile/temp'.DIRECTORY_SEPARATOR;
$PNG_WEB_DIR = 'qrcodefile/temp/';
$filename = $PNG_TEMP_DIR.'test.png';
//$slNo=$_GET['inwardserialNo'];

	$select = 'SELECT material_reg_master.*, customer_reg_master.customer_name FROM material_reg_master,customer_reg_master WHERE customer_reg_master.customer_id=material_reg_master.customer_id AND material_id ="'.$_GET['MaterialId'].'"';			
	$rs1 = mysql_query($select, $conn) or die(mysql_error());
	$row = mysql_fetch_assoc($rs1);
	//echo 'http://'. $_SERVER['SERVER_NAME'] . $_SERVER['REQUEST_URI'];
?>
             <table style="padding:100px; margin-left:5px; margin-top:-260px;" border="0">  	
			<input type="hidden" id="material_code" name="material_code" value="<?php echo $row['material_code'];?>">
					<table width="480px" style="margin-left:-70px; margin-top:5px;" border="0" cellpadding="0" >
					<tr >
					
							<?php $loop = $_GET["stick_qty"];
						
								for($i=0;$i<$loop;$i++)
									{
									//echo $i;
									$hash = $i+1;
									$last = $loop-1;
									if($i==$last)
									{
										if($box_qty!=0)
										{
											$_GET['sku']=abs($box_qty);
										}									
									}
									if($i==0)
									{
										$box_qty = $_GET['ContainerQty']-$_GET['stick_qty'];
									}
									else
									{
										$box_qty = $box_qty-$_GET['stick_qty'];
									}
									if($hash==$_GET['ContainerQty'])
										$QtyPerContainer = $_GET['qty_per_container'];
									else
										$QtyPerContainer = $_GET['qty_per_container'];
										
									$filename = $PNG_TEMP_DIR.'test.png';
									$filename = $PNG_TEMP_DIR.'test'.md5($row['customer_part_code'].'-'.$hash.'-'.$loop).'.png';
									QRcode::png($row['customer_part_code'].'_'.$row['m_name'].'_'.$row['hsncode'].'_'.$_GET['ContainerQty'].'_'.$row['customer_name'].'_'.$QtyPerContainer.'_'.$hash, $filename, 3); 									
									?>
									
									<td class="<?php $k++;?>">
													<!--<div style="font-size:15px;margin-top:10px; margin-left:50px">&ensp;&ensp;<strong>QTY :<span style="font-size:15px;"><?php echo $sku=$_GET['sku'];?></span></strong> &nbsp;&nbsp;<strong>RCVD.QTY :<span style="font-size:15px;"><?php //echo $sku=$_GET['rcvd_qty'];?></span></strong></div>-->

												<table style="transform:rotate(360deg);margin-top:2px;margin-bottom:-10px; margin-left:40px; margin-right:-40px;">
												 <tr>
												 <td ><?php echo '<img src="'.$PNG_WEB_DIR.basename($filename).'" style="width:200px;height:200px"/>'; ?> <br></td>
												 </tr>
												 </table>	
												
												<div style="font-size:15px;margin-top:30px; margin-left:70px"></div>
													
													
											</td>			
						
											  <td  ><div style="font-size:23px;margin-top:0px; margin-left:0px">
											  <?php echo '&nbsp;&nbsp;<strong>Part:</strong>'.$row['customer_part_code'].'<br />&nbsp;<strong> Container # :</strong>'.$hash.'['.$_GET['ContainerQty'].']'.'<br />&nbsp;<strong> Qty :</strong>'.$QtyPerContainer.'<br />&nbsp;<strong> Date :</strong>'.date("d-m-Y", strtotime($_GET['stock_date']));?></div>										  											  </td>
											  <?php if($k==1)
											  {?>
												</tr>
												
												<tr class="margin">
											 <?php $k=0;}
											  ?>	
							<?php } ?>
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