<!-- Bootbox -->
	<script src="js/plugins/bootbox/jquery.bootbox.js"></script>
	<!-- New DataTables -->
	<script src="js/plugins/momentjs/jquery.moment.min.js"></script>
	<script src="js/plugins/momentjs/moment-range.min.js"></script>
	<script src="js/plugins/datatables/jquery.dataTables.min.js"></script>
	<script src="js/plugins/datatables/extensions/dataTables.tableTools.min.js"></script>
	<script src="js/plugins/datatables/extensions/dataTables.colReorder.min.js"></script>
	<script src="js/plugins/datatables/extensions/dataTables.colVis.min.js"></script>
	<script src="js/plugins/datatables/extensions/dataTables.scroller.min.js"></script>
	
	<!-- Bootbox -->
	<script src="js/plugins/form/jquery.form.min.js"></script>
	<!-- Validation -->
	<script src="js/plugins/validation/jquery.validate.min.js"></script>
	<script src="js/plugins/validation/additional-methods.min.js"></script>
	<!-- Sparkline -->
	<script src="js/plugins/sparklines/jquery.sparklines.min.js"></script>


	<!-- Chosen -->
	<script src="js/plugins/chosen/chosen.jquery.min.js"></script>
	
	{literal}
	<script type="text/javascript">
	
function PrintQR(data1){
//alert(data1);
	var grn =  document.getElementById("grn_no").value; //alert(inid);
	
	var stickerqty =  document.getElementById("sticker_qty"+"["+data1+"]").value;
	//var tot = parseInt(rcvd_qty)/parseInt(qty);
	//alert(stickerqty);
	var stickerqty =Math.ceil(stickerqty);
	
// 	if(stickerqty=="") 
// 		{
// 			document.getElementById("sticker_qty"+"["+data1+"]").style.borderColor="";
// 			document.getElementById("sticker_qty"+"["+data1+"]").focus();
// 			document.getElementById("sticker_qty"+"["+data1+"]").style.borderColor="red";									
									
// 			alert("Please Enter Sticker Qty..!!");
// 			return false;
// 		}
	
		window.open("inwardQRPrint.php?inwardserialNo="+data1+"&stick_qty="+stickerqty,'_blank');

}
	function goBack() {
  window.history.back();
}

function numericFilter(data) 
{
   data.value = data.value.replace(/[^.0-9]/ig,"");
}	
function textFilter(data)
{
   data.value = data.value.replace(/[^ .a-z]/ig,"");
}	
</script>
{/literal}
<!-- dataTables -->
	<link rel="stylesheet" href="css/plugins/datatable/TableTools.css">
	<!-- chosen -->
	<link rel="stylesheet" href="css/plugins/chosen/chosen.css">
	

{include file='goodsreceiptleft.tpl'}
<div id="main">
<div class="container-fluid">
<div class="page-header">
	<div class="pull-left">
		<h1>Inward No:{$smarty.get.GRN} </h1>
	</div>
	<div class="pull-right">
		
		<ul class="stats">
			<!--<li class='satgreen'>
				<i class="fa fa-money"></i>

				<div class="details">
					<span class="big">$324,12</span>
					<span>Balance</span>
				</div>
			</li>-->
			<li class='lightred'>
				<i class="fa fa-calendar"></i>

				
				<div class="details">
					<span class="big">{$smarty.now|date_format:'%B %e, %Y'}</span>
					<span>{$smarty.now|date_format:'%H:%M'}</span>
				</div>
			</li>
		</ul>
	</div>
</div>
<div class="breadcrumbs">
	<ul>
	
		<li>
			<a href="dashboard.php">Dashboard</a>
			<i class="fa fa-angle-right"></i>
		</li>
		<li>
			<a href="G2QrStickerPrint.php">Print Inward Stricker</a>
		</li>
	</ul>
	<div class="close-bread">
		<a href="#">
			<i class="#"></i>
		</a>
	</div>
</div>
<br />
<div class="pull-right">
<div class="btn-group" >
		<a href="gateEntryList.php" class="btn btn-green dropdown-toggle btn--icon">
		<i class="glyphicon-list"></i> &nbsp;&nbsp;Gate Entry List</a>
</div>
</div>

<div class="row"> 
<div class="col-sm-12">
<div class="box box-color box-bordered"> 
<div class="box-title">
	<h3>
		<i class="glyphicon-list"></i>Print Inward Stricker - {$smarty.session.WarehouseName}
	</h3>
</div>
				<div class="box-content">
								<form action="#" method="POST" class='form-vertical'>
									
									<input type="hidden" name="hdAction" id="hdAction" placeholder="" class="form-control">
								<input type="hidden" name="hdn_add_dtls" id="hdn_add_dtls" placeholder="" class="form-control">
								<input type="hidden" name="checkVal" id="checkVal" placeholder="" class="form-control">
								<input type="hidden" name="grn_no" id="grn_no" value="{$smarty.get.GRN}" class="form-control">
								
								<input type="hidden" name="grn_datetime" id="grn_datetime" value="{$smarty.now|date_format:'%Y-%m-%e %H:%M:%S'}" class="form-control">
								<input type="hidden" name="warehouseId" id="warehouseId" value="{$smarty.session.WarehouseId}" class="form-control">
								<input type="hidden" name="companyId" id="companyId" value="{$smarty.session.CompanyId}" class="form-control">
                                   <div class="row">
										
										<div class="col-sm-3">
											<div class="form-group">
												<label for="textfield" class="control-label">Supplier  Name:</label>
												<input type="text" name="supplier_name" id="supplier_name" value="{if $PageList2.0.supplier_name neq ''}{$PageList2.0.supplier_name}{/if}" class="form-control" readonly="true">
											</div>
											</div>
										<div class="col-sm-3">
											<div class="form-group">
												<label for="textfield" class="control-label">Purchase Order No:</label>
												<input type="text" name="purchase_order_no" id="purchase_order_no" value="{if $PageList2.0.po_no neq ''}{$PageList2.0.po_no}{/if}" readonly="true" class="form-control">
											</div>
										</div>
										
										<div class="col-sm-3">
											<div class="form-group">
												<label for="textfield" class="control-label"> Invoice No:</label>
												<input type="text" name="invoice_no" id="invoice_no" readonly="true" value="{if $PageList2.0.invoice_no neq ''}{$PageList2.0.invoice_no}{/if}" class="form-control">
											</div>
										</div>
										<div class="col-sm-3">
											<div class="form-group">
												<label for="textfield" class="control-label">Invoice Date:</label>
												<input type="text" name="invoice_date" id="invoice_date" readonly="true" value="{if $PageList2.0.invoice_date neq '0000-00-00'}{$PageList2.0.invoice_date}{/if}" class="form-control datepick">
											</div>
										</div>
										
									</div>

									<br />
									
									
<div class="row">
<table class="table  table-bordered ">
<thead>
<tr>
<th>#</th>
	<th>Part Name</th>
	<th>Part Code</th>
	<th>Received.Qty</th>
	<th>Container Qty</th>
	<!--<th>QR Sticker Qty</th>-->
	<th class='hidden-480'>Action</th>
	
</tr>
</thead>
<tbody>
{foreach from=$PageList3 item=listDet}
<tr id="{$i++}">
	<td>{$i}</td>
	<td>{$listDet.part_name}</td>
	<td>{$listDet.part_code}</td>
	<td>{$listDet.received_qty}</td>
	<td>{$listDet.container_qty}<input type="hidden" name="sticker_qty[{$listDet.sl_no}]" id="sticker_qty[{$listDet.sl_no}]" size="10"  onkeyup="numericFilter(this);"class="form-control" value="{$listDet.container_qty}"></td>

	<td><a href="#" onClick="PrintQR('{$listDet.sl_no}');" class="btn" rel="tooltip" title="Print">
			<i class="glyphicon-print"></i>
		</a></td>
</tr>
{/foreach}
</tbody>
</table>
<div>


									
									</div>

</div>

</div>
</div>
</div></div>