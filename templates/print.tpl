<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">

<head>
	<meta http-equiv='Content-Type' content='text/html; charset=UTF-8' />
	<title>Swift Support Service - Tax Invoice</title>
	
	<link rel='stylesheet' type='text/css' href='./invoice/css/style.css' />
	<link rel='stylesheet' type='text/css' href='./invoice/css/print.css' media="print" />
	<script type='text/javascript' src='./invoice/js/jquery-1.3.2.min.js'></script>
	<script type='text/javascript' src='./invoice/js/example.js'></script>
	{literal}
<script type="text/javascript">
function numbertowords()
{
   
	var junkVal=document.getElementById('numb').value;
   // alert(junkVal);
    junkVal=Math.floor(junkVal);
    var obStr=new String(junkVal);
    numReversed=obStr.split("");
    actnumber=numReversed.reverse();

    if(Number(junkVal) >=0){
        //do nothing
    }
    else{
        alert('wrong Number cannot be converted');
        return false;
    }
    if(Number(junkVal)==0){
        document.getElementById('container').innerHTML=obStr+''+'Rupees Zero Only';
        return false;
    }
    if(actnumber.length>9){
        alert('Oops!!!! the Number is too big to covertes');
        return false;
    }

    var iWords=["Zero", " One", " Two", " Three", " Four", " Five", " Six", " Seven", " Eight", " Nine"];
    var ePlace=['Ten', ' Eleven', ' Twelve', ' Thirteen', ' Fourteen', ' Fifteen', ' Sixteen', ' Seventeen', ' Eighteen', ' Nineteen'];
    var tensPlace=['dummy', ' Ten', ' Twenty', ' Thirty', ' Forty', ' Fifty', ' Sixty', ' Seventy', ' Eighty', ' Ninety' ];

    var iWordsLength=numReversed.length;
    var totalWords="";
    var inWords=new Array();
    var finalWord="";
    j=0;
    for(i=0; i<iWordsLength; i++){
        switch(i)
        {
        case 0:
            if(actnumber[i]==0 || actnumber[i+1]==1 ) {
                inWords[j]='';
            }
            else {
                inWords[j]=iWords[actnumber[i]];
            }
            inWords[j]=inWords[j]+' Rupees Only';
            break;
        case 1:
            tens_complication();
            break;
        case 2:
            if(actnumber[i]==0) {
                inWords[j]='';
            }
            else if(actnumber[i-1]!=0 && actnumber[i-2]!=0) {
                inWords[j]=iWords[actnumber[i]]+' Hundred and';
            }
            else {
                inWords[j]=iWords[actnumber[i]]+' Hundred';
            }
            break;
        case 3:
            if(actnumber[i]==0 || actnumber[i+1]==1) {
                inWords[j]='';
            }
            else {
                inWords[j]=iWords[actnumber[i]];
            }
            if(actnumber[i+1] != 0 || actnumber[i] > 0){
                inWords[j]=inWords[j]+" Thousand";
            }
            break;
        case 4:
            tens_complication();
            break;
        case 5:
            if(actnumber[i]==0 || actnumber[i+1]==1) {
                inWords[j]='';
            }
            else {
                inWords[j]=iWords[actnumber[i]];
            }
            if(actnumber[i+1] != 0 || actnumber[i] > 0){
                inWords[j]=inWords[j]+" Lakh";
            }
            break;
        case 6:
            tens_complication();
            break;
        case 7:
            if(actnumber[i]==0 || actnumber[i+1]==1 ){
                inWords[j]='';
            }
            else {
                inWords[j]=iWords[actnumber[i]];
            }
            inWords[j]=inWords[j]+" Crore";
            break;
        case 8:
            tens_complication();
            break;
        default:
            break;
        }
        j++;
    }

    function tens_complication() {
        if(actnumber[i]==0) {
            inWords[j]='';
        }
        else if(actnumber[i]==1) {
            inWords[j]=ePlace[actnumber[i-1]];
        }
        else {
            inWords[j]=tensPlace[actnumber[i]];
        }
    }
    inWords.reverse();
    for(i=0; i<inWords.length; i++) {
        finalWord+=inWords[i];
    }
   document.getElementById('rupees_word').innerHTML =finalWord+' /-';
   /************************************************************Rupee Word End******************************************************************/			 

}
</script>
{/literal}
</head>

<body onload="numbertowords();">
<input type="hidden" name="numb" id="numb" value="{$printListMaster.0.invoice_value}">
	<div id="page-wrap">
		
<div id="whole">
<div id="title">
	<table width="100%" border="1px">
		    <tr><th  align="center"> <h1>TAX INVOICE</h1></th></tr>
			<tr><th  align="center"><h2>(U/s. 31 read with Rule - 1)</h2></th></tr>
			<tr><th  align="center"><h3><b>Original For Recipient</b> / Duplicate For Supplier</h3></th></tr>
	</table>
</div>

<div id="title">
	<table width="100%" border="0px" style="border-left:none; border-top:none; border-right:none;">
		    <tr><td> <h1>{$printListMaster.0.company_name|upper}</h1></td><td  align="center">PREAUTHANTICATED</td></tr>
			<tr><td>{$printListMaster.0.address}</td><td align="center">FOR SWIFT SUPPORT SERVICE</td></tr>
			<tr><td>{$printListMaster.0.area}, {$printListMaster.0.city} - {$printListMaster.0.pincode}</td><td></td></tr>
			<tr><td>&nbsp;</td><td></td></tr>
			<tr><td>GST TIN {$printListMaster.0.gst_no}</td><td align="center">Authorised signatory</td></tr>
	</table>
</div>
<div id="title">
				 <table width="100%" border="1px" style="border-left:none; border-top:none; border-right:none;">
						<tr>
							<td width="10%" rowspan="0">Name</td>
							<td width="40%" rowspan="0" >{$printListMaster.0.customer_name |upper}</td>
							<td width="30%">Tax Invoice No</td>
<td width="20%" align="center">{if $smarty.get.invoiceType eq 'Service'}SER/{$printListMaster.0.invoice_no}{else}{$printListMaster.0.invoice_no}{/if}</td>
							
						<tr>
						<tr>

							<td width="30%">Tax Invoice Date </td>
							<td width="20%" align="center">{$printListMaster.0.invoice_date}</td>
						<tr>
					</table>	
					 <table width="100%" border="1px" style="border-left:none; border-top:none; border-right:none;">
						<tr><td width="10%">Address</td>
							<td width="40%">{$printListMaster.0.customerAddress}</td>
						    <td width="30%">Address of Delivery(Compulsory if receipient Un-registered of other State & Inv.Value Rs.50000/- or more.)</td>
							<td width="20%" align="center"></td>
						</tr>

						<tr>
							<td width="10%">State</td>
							<td width="40%">{$printListMaster.0.customerState}</td>
						     <td width="30%">State Code (Compulsory if receipient Un-registered of other State & Inv.Value Rs.50000/- or more.)</td>
							<td width="20%" align="center">{$printListMaster.0.state_no}</td>
						</tr>
						<tr>
							<td width="10%">GST IN</td>
							<td width="40%">{$printListMaster.0.gst_no}</td>
							 <td width="30%" align="center">Tax is Payable on Reverse charge</td>
							<td width="20%" align="center">{$printListMaster.0.isReversed}</td>
						</tr>
					</table>
			</div>

			
		
		<table width="100%" border="1px" style="border-left:none; border-top:none; border-right:none;">
		
		  <tr>
		      <th width="10%">Sl.No.</th>
		      <th width="40%">Description of Service</th>
		      <th width="10%"> SAC Code</th>
		      <th width="20%"> Qty</th>
		      <th width="40%">Total Value</th>

		  </tr>
          
          {foreach from=$printListDetail item=Invoicelist}
            <tr id="{$i++}">
		      <td width="10%" align="center">{$i}</td>
		      <td width="40%">{$Invoicelist.description}<br />{$Invoicelist.detail_desc}</td>
		      <td width="10%" align="center">{$Invoicelist.hsncode}</td>
		      <td width="20%" align="center">{$Invoicelist.invoice_qty}</td>
		      <td width="40%" align="right">{$Invoicelist.sub_total}</td>

		  </tr>
        {/foreach}
		</table>
		
	
    <table width="100%" border="1px" style="border-right:none; border-left:none" >
	<tr><td align="right" width="80%">Taxable Value of Goods / Service</td><td align="right" width="20%">{$printListMaster.0.total}</td></tr>
<tr><td align="right" width="80%">Reverse Charge@GST</td><td width="20%" align="right">{if $printListMaster.0.isReversed eq 'Yes'} {$printListMaster.0.gst_val} {else} 0.00 {/if}</td></tr>
	<tr><td align="right" width="80%">Add:Other Charges</td><td width="20%" align="right"> 0.00</td></tr>
	<tr><td align="right" width="80%">TOTAL TAXABLE VALUE FOR GOODS & SERVICES</td><td align="right" width="20%">{$printListMaster.0.total}</td></tr>
	</table>
	<table width="100%" border="1px" style="border-right:none; border-left:none">
	<tr><td align="right" width="40%">Place</td><td align="right" width="20%">Chennai</td><td align="right" width="20%">SGST </td><td align="right" width="20%">{$printListMaster.0.sgst_val}</td></tr>
	<tr><td align="right">Date Of Preparation</td><td align="right">{$printListMaster.0.time_stamp|date_format:"%d-%m-%Y"}</td>
    <td align="right">CGST </td><td align="right">{$printListMaster.0.cgst_val}</td></tr>
	<tr><td align="right">Time Of Preparation</td><td align="right">{$printListMaster.0.time_stamp|date_format:"%I:%M %p"}</td>
    <td align="right">IGST </td><td align="right">{$printListMaster.0.igst_val} </td></tr>
	</table>
	<table width="100%" border="1px" style="border-right:none; border-left:none">
    {math equation="x - y" x=$printListMaster.0.InvoiceValue y=$printListMaster.0.invoice_value assign='roundOff'}
	<tr><td align="right" width="80%"> Round Off</td><td width="20%" align="right" > {$roundOff|string_format:"%.2f"}</td></tr>
	<tr><td align="right" width="80%">TOTAL</td><td width="20%" align="right">{$printListMaster.0.InvoiceValue|string_format:"%.2f"}</td></tr>
	</table>
		
		
    <table width="100%" border="1px" style="border-right:none; border-left:none" >
	<tr><td align="left"><b>Amount in Rupees:</b><div id="rupees_word"></div></td></tr>
	</table>
    <table width="100%" border="0px" style="border-right:none; border-left:none" >
	<tr><td align="right"><b>for SWIFT SUPPORT SERVICE</b>
	<br /><br /><br /><br /><br />
	<b>Authorised Signatory</b></td></tr>
	
	</table>
		
	</div>
	</div>
	
	
</body>

</html>