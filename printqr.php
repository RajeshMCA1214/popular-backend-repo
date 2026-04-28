<html>
<head>
<title> Qr Code Print</title>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">


</head>
<body> 
<?php
include('qrcodefile/qrlib.php');	
$PNG_TEMP_DIR = dirname(__FILE__).DIRECTORY_SEPARATOR.'qrcodefile/temp'.DIRECTORY_SEPARATOR;
$PNG_WEB_DIR = 'qrcodefile/temp/';
$filename = $PNG_TEMP_DIR.'test.png';
?>
	<table style="padding:100px; margin-left:5px; margin-top:-270px;" border="0">
		<table width="55px" height="10px" style="margin-left:25px; margin-top:15px;" border="0" cellspacing=0>
		<tr >
		<?php 
		
		for($i=1;$i<=$_GET['no_of_comp'];$i++)
		{?>
		<td id="<?php $k++;?>" style="width:25px; height:25px;">
		<?php 
		$value = $_GET['level'].'/'.$_GET['row'].'/'.$_GET['compart'].$i;
		$filename = $PNG_TEMP_DIR.'test.png';
		$filename = $PNG_TEMP_DIR.'test'.md5($i).'.png';
		//QRcode::png($row['grn_no'].'-'.$row['material_code'].'-'.$row['material_name'].'-'.$row['hsncode'].'-'.$row['material_code'].'-'.$row['container_id'].'-'.$row['supplier_customer_name'].'-'.$row['received_qty'].'-'.$hash.'-'.$loop, $filename, 2); 
		QRcode::png($i, $filename, 2);
		
		 echo '<img src="'.$PNG_WEB_DIR.basename($filename).'"  /><br>'?>
		<span style="margin-left:10px;"><b><?php echo $value;?></b></span>	<span style=" padding-right:200px;">&nbsp;</span>
		</td>
		<td class="pad"></td>
		<?php if($k==2)
		{?>
		</tr>
		
		<tr class="margin">
		<?php $k=0;}
		?>	
		<?php } ?>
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