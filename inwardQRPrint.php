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
$slNo=$_GET['inwardserialNo'];
if(isset($_GET['stick_qty']))
{
	$select = 'SELECT * FROM gate_entry_details WHERE sl_no ="'.$slNo.'"';	
	$rs1 = mysql_query($select, $conn) or die(mysql_error());
	$row = mysql_fetch_assoc($rs1);
}
	else if (isset($_GET['grn_no']))
	{
	$select1 = 'SELECT * FROM put_list_details WHERE sl_no ="'.$_GET['put_detail_id'].'"';

		$rs2 = mysql_query($select1, $conn) or die(mysql_error());
	
	$row1 = mysql_fetch_assoc($rs2);
	    $selGRN='SELECT * FROM gate_entry_details WHERE grn_no ="'.$_GET['grn_no'].'" AND material_id="'.$row1['material_id'].'"';
		$grn_qry=mysql_query($selGRN, $conn) or die(mysql_error());
		$grn_detail = mysql_fetch_assoc($grn_qry);
		$selGRNCount='SELECT COUNT(*) AS CNT FROM put_list_details WHERE grn_no ="'.$_GET['grn_no'].'" AND material_id="'.$row1['material_id'].'"';
		$grnCount_qry=mysql_query($selGRNCount, $conn) or die(mysql_error());
		$grnCount_detail = mysql_fetch_assoc($grnCount_qry);
	}
	//echo 'http://'. $_SERVER['SERVER_NAME'] . $_SERVER['REQUEST_URI'];
	if(isset($_GET['stick_qty'])){
?>
             <table style="padding:100px; margin-left:5px; margin-top:-260px;" border="0">  	
			<input type="hidden" id="slno" name="slno" value="<?php echo $_GET['inwardserialNo'];?>">
					<table width="480px" style="margin-left:-70px; margin-top:5px;" border="0" cellpadding="0" >
					<tr >
					
							<?php $loop = $_GET["stick_qty"];
									$box_qty=0;
						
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
										$box_qty = $row['container_qty']-$_GET['stick_qty'];
									}
									else
									{
										$box_qty = $box_qty-$_GET['stick_qty'];
									}
									if($hash==$row['container_qty'])
										$QtyPerContainer = $row['qty_per_container'] + $row['remaining_qty'];
									else
										$QtyPerContainer = $row['qty_per_container'];
										
									$filename = $PNG_TEMP_DIR.'test.png';
									$filename = $PNG_TEMP_DIR.'test'.md5($row['grn_no'].'-'.$row['material_code'].'-'.$row['received_qty'].'-'.$hash.'-'.$loop).'.png';
									QRcode::png($row['grn_no'].'_'.$row['material_code'].'_'.$row['material_name'].'_'.$row['hsncode'].'_'.$row['container_qty'].'_'.$row['supplier_customer_name'].'_'.$row['received_qty'].'_'.$QtyPerContainer.'_'.$hash.'$', $filename, 3); 									
									?>"
									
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
											  <strong>GRN :</strong> <?php echo $row['grn_no'].'<br /><strong>Part:</strong>'.$row['material_code'].'<br /><strong> Container # :</strong>'.$hash.'['.$row['container_qty'].']'.'<br /><strong> Qty :</strong>'.$QtyPerContainer.'<br /><strong> Date :</strong>'.date("d-m-Y", strtotime($row['r_timestamp']));?></div>										  											  </td>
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
		   	    <?php }  else if(isset($_GET['put_detail_id'])){ ?>
<table style="padding:100px; margin-left:5px; margin-top:-260px;" border="0">  	
		
					<table width="480px" style="margin-left:-70px; margin-top:5px;" border="0" cellpadding="0" >
					<tr >
					
							<?php $container_no = $row1['container_no'];
							
										
									$filename = $PNG_TEMP_DIR.'test.png';
									$filename = $PNG_TEMP_DIR.'test'.md5($row1['grn_no'].'-'.$row1['material_code'].'-'.$grn_detail['received_qty'].'-'.$hash.'-'.$loop).'.png';
									QRcode::png($row1['grn_no'].'_'.$row1['material_code'].'_'.$grn_detail['material_name'].'_'.$grn_detail['hsncode'].'_'.$grn_detail['container_qty'].'_'.$grn_detail['supplier_customer_name'].'_'.$grn_detail['received_qty'].'_'.$row1['qty_per_container'].'_'. $container_no.'$', $filename, 3); 									
									?>"
									
									<td class="<?php $k++;?>">
													<!--<div style="font-size:15px;margin-top:10px; margin-left:50px">&ensp;&ensp;<strong>QTY :<span style="font-size:15px;"><?php echo $sku=$_GET['sku'];?></span></strong> &nbsp;&nbsp;<strong>RCVD.QTY :<span style="font-size:15px;"><?php //echo $sku=$_GET['rcvd_qty'];?></span></strong></div>-->

												<table style="transform:rotate(360deg);margin-top:2px;margin-bottom:-5px; margin-left:40px; margin-right:-40px;">
												 <tr>
												 <td ><?php echo '<img src="'.$PNG_WEB_DIR.basename($filename).'" style="width:200px;height:200px"/>'; ?> <br></td>
												 </tr>
												 </table>	
												
												<div style="font-size:15px;margin-top:30px; margin-left:70px"></div>
													
													
											</td>			
						
											  <td  ><div style="font-size:23px;margin-top:0px; margin-left:0px">
											  <strong>GRN :</strong> <?php echo $row1['grn_no'].'<br /><strong>Part:</strong>'.$row1['material_code'].'<br /><strong> Container # :</strong>'. $container_no.'['.$grnCount_detail['CNT'].']'.'<br /><strong> Qty :</strong>'.$row1['qty_per_container'].'<br /><strong> Date :</strong>'.date("d-m-Y", strtotime($grn_detail['r_timestamp']));?></div></td>
											 
												</tr>
												
												<tr class="margin">
						
							</tr>
											
											
							</table>
								
		   	    </table> 
		   	      <?php }   ?>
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