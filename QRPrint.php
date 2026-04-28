<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<script src="./dist/JsBarcode.all.js"></script>	
</head>
<body> 
<?php 
include('qrcodefile/qrlib.php');	
$hostname_arka = "localhost";
$database_arka = "arka_wms";
$username_arka = "root";
$password_arka = "";
$PNG_TEMP_DIR = dirname(__FILE__).DIRECTORY_SEPARATOR.'qrcodefile/temp'.DIRECTORY_SEPARATOR;
$PNG_WEB_DIR = 'qrcodefile/temp/';
$filename = $PNG_TEMP_DIR.'test.png';
      

$arka = mysql_connect($hostname_arka, $username_arka, $password_arka) or trigger_error(mysql_error(),E_USER_ERROR);
mysql_select_db($database_arka, $arka);

if($_GET['sticker_id']!="")
{ 
	//echo 'select * from arka_sticker where sticker_id= "'.$_GET['sticker_id'].'"';
	 $views='select * from arka_sticker where sticker_id="'.$_GET['sticker_id'].'"'; 
     $ran = mysql_query($views);//print_r ($ran);exit;
		  
	$i=0;
	?>

		<?php 
			
		while($step=mysql_fetch_array($ran))
	{
	for($j=0;$j<$step['str_qty'];$j++)	
	{		
   $filename = $PNG_TEMP_DIR.'test.png';
   
    if (isset($step['bar_code'])) { 
    
        //it's very important!
        if (trim($step['bar_code']) == '')
            die('data cannot be empty! <a href="?">back</a>');
            
        // user data
        $filename = $PNG_TEMP_DIR.'test'.md5($step['bar_code']).'.png';
//$urlLink = "http://arkaautomaations.com/simpsonWMS/scanQrPopupImage.php?inv_no=".$step["invoice_no"]."&mat_c=".$step["m_code"]."&@".$step["invoice_no"]."&@".$step["m_code"]."";
 QRcode::png($step['bar_code'], $filename, 2);  
     // QRcode::png($urlLink, $filename, 2);  
	 //  QRcode::png("http://windfarms.arkaautomaations.com/qrImageFile.php?material_code=10C20027&invoice_no=34212", $filename, 2);  
	  // QRcode::png("http://windfarms.arkaautomaations.com/qrImageFile.php?material_code=62C20012&invoice_no=456321", $filename, 2);  
        
    } else {    
    
        //default data
        /*echo 'You can provide data in GET parameter: <a href="?data=like_that">like that</a><hr/>';    
        QRcode::png('PHP QR Code :)', $filename, $errorCorrectionLevel, $matrixPointSize, 2);*/    
        
    } 	
  
?>
<?php $m_name_str=substr($step['m_name'],0,22 ); $m_nameLen = strlen($m_name_str);?>                
                           <?php  if($m_nameLen >12){?> 
<table><tr>&nbsp;</tr></table><table><tr>&nbsp;</tr><tr>&nbsp;</tr></table>
<tr><td><table style="margin-bottom:-100px; margin-top:85px; margin-left:50px;transform:rotate(-90deg);font-family: Calibri;">  
 <tr><td class="box" style="vertical-align:top"> <font size="7" >COMMODITY&ensp;&nbsp;:</font></td><td class="box" style="vertical-align:top"><font size="7"><?php echo chunk_split($m_name_str,12,"<br>" );?></font></td></tr>
						   <?php } else {?>
						   <table><tr>&nbsp;</tr></table><table><tr>&nbsp;</tr><tr>&nbsp;</tr></table>
<tr><td><table style="margin-bottom:-90px; margin-top:130px; margin-left:75px;transform:rotate(-90deg);font-family: Calibri;"> 
							
							<tr><td class="box" style="vertical-align:top"> <font size="7" >COMMODITY&ensp;&nbsp;:</font></td><td class="box" style="vertical-align:top"><font size="7"><?php echo substr($step['m_name'],0,12 );?></td></tr><?php }?>
							  <tr><td class="box"><font size="7" > PART NUMBER :</font></td> <td class="box"><font size="7" ><?php echo $step['m_code'];?></font></td></tr><tr><td>&nbsp;</td></tr>
							   <tr><td class="box"><font size="7" > NUMBER OF </font></td></tr>
							   <tr><td class="box"><font size="7" > COMMODITY&ensp;:&ensp;&ensp;&ensp; </font></td> <td class="box"><font size="7" ><?php echo $step['pdt_qty'];?>&nbsp;<?php echo $step['quan'];?></font></td></tr>
							   <tr><td></td></tr>
							   <tr><td class="box"><font size="7" > MRP&ensp;RS.<?php  echo $step['total_price'];?>&ensp;</font></td> <td class="box"><font size="7" >(Incl. of all taxes)&nbsp;</font></td></tr>
							   <tr><td class="box"><font size="7" ></font></td></tr>
						
								   <tr><td class="box"><font size="7" > PACKED ON&ensp;&ensp; :</font></td> <td class="box"><font size="7" ><?php echo date('m/Y',strtotime($step['date'])); ?></font></td></tr>
							      <!--<tr><td></td><td class="box" ><font size="6.8" ><?php echo $step['radio'];?></font></td></tr>-->
								 
								 
<!--								 <tr><td class="box" colspan="2"><font size="7" >LIST OF CONTENTS ATTACHED</font></td></tr>-->
							</table>
							</td><td><?php if($m_nameLen <=12){?><table style="transform:rotate(180deg);margin-top:-540px;margin-bottom:430px; margin-left:310px;"><?php }else{ ?> <table style="transform:rotate(180deg);margin-top:-540px;margin-bottom:430px; margin-left:320px;"><?php } ?><tr><td ><?php echo '<img src="'.$PNG_WEB_DIR.basename($filename).'"   style="width:130px;height:125px"/>'; ?></td></tr><tr><td><font size="7" ><?php  if($m_nameLen >=12){echo substr($step['invoice_no'],-6);?><?php }else{ ?><?php echo substr($step['invoice_no'],-6); } ?></font></td></tr></table></td></tr>
							<table><tr>&nbsp;</tr></table><table><tr>&nbsp;</tr></table><table><tr>&nbsp;</tr></table><table><tr>&nbsp;</tr></table><table><tr>&nbsp;</tr></table>
							<?php 
$i=$i+1;
}
} ?>	        	        
<?php 
}?>
	</body>
   
    <script type="text/javascript">
	 window.onload=function(){self.print();} 
    </script>
	<style>
	td{
/*font-size:34px;
*/font:bold;

}
td.inner {
    padding-top: .1em;
    padding-bottom: .1em;
}
td.box {
  /* font-size:35px;*/
   letter-spacing: -3px;
   padding-bottom: -1em;
 white-space: nowrap;
 /* width: 9em; */
 /* overflow: hidden;*/
 /* text-overflow: clip; */
 /* border: 1px solid #000000; */

}

@media print
{
@page{ margin:0;}
body{margin: 1.6cm;}
}
.number
{
font-size:25px;
font: bolder;
}

.text
{
font-size:25px;
font:bold;
}
.add
{
font-size:25px;
color:#000080;
}
tr.spaceUnder>td{
padding-bottom:1em;
}
</style>

