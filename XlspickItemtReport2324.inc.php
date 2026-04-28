<?php
/**
 * PHPExcel
 *
 * Copyright (C) 2006 - 2013 PHPExcel
 *
 * This library is free software; you can redistribute it and/or
 * modify it under the terms of the GNU Lesser General Public
 * License as published by the Free Software Foundation; either
 * version 2.1 of the License, or (at your option) any later version.
 *
 * This library is distributed in the hope that it will be useful,
 * but WITHOUT ANY WARRANTY; without even the implied warranty of
 * MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the GNU
 * Lesser General Public License for more details.
 *
 * You should have received a copy of the GNU Lesser General Public
 * License along with this library; if not, write to the Free Software
 * Foundation, Inc., 51 Franklin Street, Fifth Floor, Boston, MA  02110-1301  USA
 *
 * @category   PHPExcel
 * @package    PHPExcel
 * @copyright  Copyright (c) 2006 - 2013 PHPExcel (http://www.codeplex.com/PHPExcel)
 * @license    http://www.gnu.org/licenses/old-licenses/lgpl-2.1.txt    LGPL
 * @version    1.7.9, 2013-06-02
 */

/** Error reporting */
error_reporting(E_ALL);

/** Include PHPExcel */

require 'includes/common.php';
require_once './Connections/DB.php';
require_once dirname(__FILE__) . '/Classes/PHPExcel.php';
/*$fdate = new DateTime($_GET['fdate']);
$fdate= $fdate->format('Y-m-d');
$tdate = new DateTime($_POST['tdate']);
$tdate= $tdate->format('Y-m-d');*/

// Create new PHPExcel object
//echo date('H:i:s') , " Create new PHPExcel object" , EOL;
$objPHPExcel = new PHPExcel();

// Set document properties
//echo date('H:i:s') , " Set document properties" , EOL;
$objPHPExcel->getProperties()->setCreator("Suresh Ramakrishnan")
    ->setLastModifiedBy("Suresh Ramakrishnan")
    ->setTitle("Office 2007 XLSX Test Document")
    ->setSubject("Office 2007 XLSX Test Document")
    ->setDescription("Test document for Office 2007 XLSX, generated using PHP classes.")
    ->setKeywords("office 2007 openxml php")
    ->setCategory("Test result file");

// Create a first sheet, representing sales data
//echo date('H:i:s') , " Add some data" , EOL;

mysql_select_db($database, $conn);
$loop =3;
$from = $_GET['fromDate'];
$to = $_GET['toDate'];
$pick_category=$_GET['pick_category'];
$pick_status=$_GET['pick_status'];

$objPHPExcel->setActiveSheetIndex(0);
$objPHPExcel->getActiveSheet()->mergeCells('A1:N1');
$objPHPExcel->getActiveSheet()->setCellValue('A1', 'Picked List Report (' . $from . ' - ' . $to . ' - '.$pick_category.')');
$objPHPExcel->getActiveSheet()->getColumnDimension('A1')->setAutoSize(true);
$objPHPExcel->getActiveSheet()->getStyle('A1')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
$objPHPExcel->getActiveSheet()->getStyle('A1')->getFont()->setSize(12);
$objPHPExcel->getActiveSheet()->getStyle('A1')->getFont()->setBold(true);
$objPHPExcel->getActiveSheet()->getStyle('A1')->getFill()->setFillType(PHPExcel_Style_Fill::FILL_SOLID);
$objPHPExcel->getActiveSheet()->getStyle('A1')->getFill()->getStartColor()->setARGB('FF1E90FF');

$objPHPExcel->getActiveSheet()->setCellValue('A2', 'Sl No');
$objPHPExcel->getActiveSheet()->setCellValue('B2', 'Pick ID');
$objPHPExcel->getActiveSheet()->setCellValue('C2', 'Customer Name');
$objPHPExcel->getActiveSheet()->setCellValue('D2', 'Telecaller');
$objPHPExcel->getActiveSheet()->setCellValue('E2', 'Entry By');
$objPHPExcel->getActiveSheet()->setCellValue('F2', 'Line Item');
$objPHPExcel->getActiveSheet()->setCellValue('G2', 'Line Status');
$objPHPExcel->getActiveSheet()->setCellValue('H2', 'Stock Qty');
$objPHPExcel->getActiveSheet()->setCellValue('I2', 'Order Qty');
$objPHPExcel->getActiveSheet()->setCellValue('J2', 'Picked Qty');
$objPHPExcel->getActiveSheet()->setCellValue('K2', 'Picker Code');
$objPHPExcel->getActiveSheet()->setCellValue('L2', 'Picker Name');
$objPHPExcel->getActiveSheet()->setCellValue('M2', 'Assigned Date');
$objPHPExcel->getActiveSheet()->setCellValue('N2', 'Pick Status');

/*$select = "SELECT u.empname, SUM(o.order_total ) AS OrderValue
FROM user_master u
INNER JOIN order_master o ON o.sales_person_id = u.slno
WHERE (o.order_date >= '".$from."' AND o.order_date <= '".$to."')
GROUP BY u.empname";  */
//echo "hai";exit;
 if($pick_category=="ALL")
             {
	   if($_GET['pick_status']=='LesserItems')
	   {
	   $StackReportsquery = 'SELECT * FROM pick_list_details2324,pick_list_master2324 WHERE
	     pick_list_details2324.pick_id = pick_list_master2324.pick_id AND
		 pick_list_details2324.shortage_qty<>"0" AND
		 pick_list_master2324.pick_date>="'.$from.'"  AND
		 pick_list_master2324.pick_date<="'.$to.'" AND
		 pick_list_master2324.record_status="1"'; 
	  }
	   if($_GET['pick_status']=='CancelledItems')
	   {
	    $StackReportsquery = 'SELECT  *,pick_list_details2324.pick_status AS detailstatus,pick_list_details2324.slno AS detilslno FROM pick_list_details2324,pick_list_master2324,user_master WHERE 
	   user_master.employee_code=pick_list_master2324.picker_emp_code AND
	   pick_list_details2324.stockqty>=1 AND
	   pick_list_master2324.pick_id=pick_list_details2324.pick_id AND 
	   pick_list_details2324.pick_status="Cancelled" AND
	    pick_list_master2324.pick_date>="'.$from.'" AND 
		 pick_list_master2324.pick_date<="'.$to.'" AND
		  pick_list_master2324.record_status="1"';
	}
    /* $StackReportsquery = 'SELECT pick_list_master . pick_id ,
								pick_list_master.compcode ,
								pick_list_master.billtype ,
								pick_list_master.billno ,
								pick_list_master.billdate ,
								pick_list_master.custcode ,
								pick_list_master.custname ,
								pick_list_master.picker_emp_code ,
								pick_list_master.telecaller ,
								pick_list_master.remarks ,
								pick_list_details.partno,
								pick_list_details.partname,
								pick_list_details.quantity,
								pick_list_details.rate AS pickrate,
								pick_list_details.stockqty ,
								pick_list_details.picked_qty , 
								pick_list_details.rackno , 
								pick_list_details.picklisttime ,
								pick_list_details.picked_date ,
								pick_list_details.picked_time ,
								picked_list_details.rack_qrcode ,
								picked_list_details.part_qrcode ,
								picked_list_details.bin_qrcode
FROM pick_list_details, picked_list_details, pick_list_master
WHERE pick_list_details.pick_id = picked_list_details.pick_id
AND pick_list_master.pick_date >= "'.$from.'" 
AND pick_list_master.pick_date <= "'.$to.'" 
AND pick_list_master.pick_status="'.$pick_status.'"
AND pick_list_master.record_status = "1"'; */
             }
			 else{
			
	     if($_GET['pick_status']='LesserItems'){
	   $StackReportsquery = 'SELECT * FROM pick_list_details2324,pick_list_master2324 WHERE
	     pick_list_master2324.pick_category ="'.trim($pick_category).'" AND
	    pick_list_master2324.pick_id=pick_list_details2324.pick_id AND
		 pick_list_details2324.shortage_qty<>"0" AND 
		 pick_list_master2324.pick_date>="'.$from.'" AND
		   pick_list_master2324.pick_date<= "'.$to.'"  AND
		    pick_list_details2324.pick_status<>"Cancelled" AND 
		    pick_list_master2324.record_status="1"';
	  }
	   if($_GET['pick_status']='CancelledItems'){
	   $StackReportsquery = 'SELECT  *,pick_list_details2324.pick_status AS detailstatus,pick_list_details2324.slno AS detilslno FROM pick_list_details2324,pick_list_master2324,user_master WHERE 
		    pick_list_master2324.pick_category ="'.trim($_POST['pick_category']).'" AND
	   user_master.employee_code=pick_list_master2324.picker_emp_code AND
	   pick_list_details2324.stockqty>=1 AND
	   pick_list_master2324.pick_id=pick_list_details.pick_id AND 
	   pick_list_details2324.pick_status="Cancelled" AND
	    pick_list_master2324.pick_date>="'.$from.'" AND 
		 pick_list_master2324.pick_date<="'.$to.'" AND
		  pick_list_master2324.record_status="1"';
	  }
/*$StackReportsquery = 'SELECT pick_list_master . pick_id ,
								pick_list_master.compcode ,
								pick_list_master.billtype ,
								pick_list_master.billno ,
								pick_list_master.billdate ,
								pick_list_master.custcode ,
								pick_list_master.custname ,
								pick_list_master.picker_emp_code ,
								pick_list_master.telecaller ,
								pick_list_master.remarks ,
								pick_list_details.partno,
								pick_list_details.partname,
								pick_list_details.quantity,
								pick_list_details.rate AS pickrate,
								pick_list_details.stockqty ,
								pick_list_details.picked_qty , 
								pick_list_details.rackno , 
								pick_list_details.picklisttime ,
								pick_list_details.picked_date ,
								pick_list_details.picked_time ,
								picked_list_details . rack_qrcode ,
								picked_list_details . part_qrcode ,
								picked_list_details . bin_qrcode
FROM pick_list_details, picked_list_details, pick_list_master
WHERE pick_list_details.pick_id = picked_list_details.pick_id
AND pick_list_master.pick_category = "'.$pick_category.'"
AND pick_list_master.pick_date >= "'.$from.'"  
AND pick_list_master.pick_date <= "'.$to.'" 
AND pick_list_master.pick_status="'.$pick_status.'" 
AND pick_list_master.record_status = "1"'; */

			 }		
			$finalResult = mysql_query($StackReportsquery, $conn) or die(mysql_error());
			while ($row3 = mysql_fetch_array($finalResult)) {

				$objPHPExcel->getActiveSheet()->setCellValue('A' . $loop, $loop - 2);
				$objPHPExcel->getActiveSheet()->setCellValue('B' . $loop, $row3['pick_id']);
				$objPHPExcel->getActiveSheet()->setCellValue('C' . $loop, $row3['custname']);
				$objPHPExcel->getActiveSheet()->setCellValue('D' . $loop, $row3['repcode']);
				$objPHPExcel->getActiveSheet()->setCellValue('E' . $loop, $row3['telecaller']);
                $objPHPExcel->getActiveSheet()->setCellValue('F' . $loop, $row3['partno']);
                $objPHPExcel->getActiveSheet()->setCellValue('G' . $loop, $row3['detailstatus']);
                $objPHPExcel->getActiveSheet()->setCellValue('H' . $loop, $row3['stockqty']);
                $objPHPExcel->getActiveSheet()->setCellValue('I' . $loop, $row3['quantity']);
                $objPHPExcel->getActiveSheet()->setCellValue('J' . $loop, $row3['picked_qty']);
				 $objPHPExcel->getActiveSheet()->setCellValue('K' . $loop, $row3['picker_emp_code']);
				 $objPHPExcel->getActiveSheet()->setCellValue('L' . $loop, $row3['username']);
				 $objPHPExcel->getActiveSheet()->setCellValue('M' . $loop, $row3['pick_assign_date']);
				 $objPHPExcel->getActiveSheet()->setCellValue('N' . $loop, $row3['pick_status']);
				$loop = $loop + 1;
			}

$loop = $loop + 1;
// Set column widths
//echo date('H:i:s') , " Set column widths" , EOL;
$objPHPExcel->getActiveSheet()->getColumnDimension('B')->setAutoSize(true);
$objPHPExcel->getActiveSheet()->getColumnDimension('C')->setAutoSize(true);
$objPHPExcel->getActiveSheet()->getColumnDimension('D')->setAutoSize(true);
$objPHPExcel->getActiveSheet()->getColumnDimension('E')->setAutoSize(true);
$objPHPExcel->getActiveSheet()->getColumnDimension('F')->setAutoSize(true);
$objPHPExcel->getActiveSheet()->getColumnDimension('G')->setAutoSize(true);
$objPHPExcel->getActiveSheet()->getColumnDimension('H')->setAutoSize(true);
$objPHPExcel->getActiveSheet()->getColumnDimension('I')->setAutoSize(true);
$objPHPExcel->getActiveSheet()->getColumnDimension('J')->setAutoSize(true);
$objPHPExcel->getActiveSheet()->getColumnDimension('K')->setAutoSize(true);
$objPHPExcel->getActiveSheet()->getColumnDimension('L')->setAutoSize(true);
$objPHPExcel->getActiveSheet()->getColumnDimension('M')->setAutoSize(true);
$objPHPExcel->getActiveSheet()->getColumnDimension('N')->setAutoSize(true);


$objPHPExcel->getActiveSheet()->getStyle('B5')->getAlignment()->setShrinkToFit(true);

// Set thin black border outline around column
//echo date('H:i:s') , " Set thin black border outline around column" , EOL;
$styleThinBlackBorderOutline = array(
    'borders' => array(
        'outline' => array(
            'style' => PHPExcel_Style_Border::BORDER_THIN,
            'color' => array('argb' => 'FF000000'),
        ),
    ),
);
$objPHPExcel->getActiveSheet()->getStyle('A2:N' . $loop)->applyFromArray($styleThinBlackBorderOutline);

// Set thick brown border outline around "Total"
//echo date('H:i:s') , " Set thick brown border outline around Total" , EOL;
$styleThickBrownBorderOutline = array(
    'borders' => array(
        'outline' => array(
            'style' => PHPExcel_Style_Border::BORDER_THICK,
            'color' => array('argb' => 'FF993300'),
        ),
    ),
);
//$objPHPExcel->getActiveSheet()->getStyle('D13:E13')->applyFromArray($styleThickBrownBorderOutline);

// Set fills

//echo date('H:i:s') , " Set fills" , EOL;
$objPHPExcel->getActiveSheet()->getStyle('A2:N2')->getFill()->setFillType(PHPExcel_Style_Fill::FILL_SOLID);
$objPHPExcel->getActiveSheet()->getStyle('A2:N2')->getFill()->getStartColor()->setARGB('FF808080');

// Set style for header row using alternative method
//echo date('H:i:s') , " Set style for header row using alternative method" , EOL;
$objPHPExcel->getActiveSheet()->getStyle('A2:N2')->applyFromArray(
    array(
        'font' => array(
            'bold' => true,
        ),
        'alignment' => array(
            'horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_JUSTIFY,
        ),
        'borders' => array(
            'top' => array(
                'style' => PHPExcel_Style_Border::BORDER_THIN,
            ),
            'bottom' => array(
                'style' => PHPExcel_Style_Border::BORDER_THIN,
            ),
        ),
        'fill' => array(
            'type' => PHPExcel_Style_Fill::FILL_SOLID,
            'rotation' => 90,
            'startcolor' => array(
                'argb' => 'FFFFB000',
            ),
            'endcolor' => array(
                'argb' => 'FFFFB000',
            ),
        ),
    )
);

$objPHPExcel->getActiveSheet()->getStyle('A2')->applyFromArray(
    array(
        'alignment' => array(
            'horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_LEFT,
        ),
        'borders' => array(
            'left' => array(
                'style' => PHPExcel_Style_Border::BORDER_THIN,
            ),
        ),
    )
);

$objPHPExcel->getActiveSheet()->getStyle('B2')->applyFromArray(
    array(
        'alignment' => array(
            'horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_LEFT,
        ),
    )
);

$objPHPExcel->getActiveSheet()->getStyle('B2')->applyFromArray(
    array(
        'borders' => array(
            'right' => array(
                'style' => PHPExcel_Style_Border::BORDER_THIN,
            ),
        ),
    )
);

// Unprotect a cell
//echo date('H:i:s') , " Unprotect a cell" , EOL;
$objPHPExcel->getActiveSheet()->getStyle('B1')->getProtection()->setLocked(PHPExcel_Style_Protection::PROTECTION_UNPROTECTED);

$objPHPExcel->getActiveSheet()->insertNewRowBefore(6, 10);
$objPHPExcel->getActiveSheet()->removeRow(6, 10);
$objPHPExcel->getActiveSheet()->insertNewColumnBefore('C', 5);
$objPHPExcel->getActiveSheet()->removeColumn('C', 5);

// Set header and footer. When no different headers for odd/even are used, odd header is assumed.
//echo date('H:i:s') , " Set header/footer" , EOL;
$objPHPExcel->getActiveSheet()->getHeaderFooter()->setOddHeader('&L&BReport&RPrinted on &D');
$objPHPExcel->getActiveSheet()->getHeaderFooter()->setOddFooter('&L&B' . $objPHPExcel->getProperties()->getTitle() . '&RPage &P of &N');

// Set page orientation and size
//echo date('H:i:s') , " Set page orientation and size" , EOL;
$objPHPExcel->getActiveSheet()->getPageSetup()->setOrientation(PHPExcel_Worksheet_PageSetup::ORIENTATION_LANDSCAPE);
$objPHPExcel->getActiveSheet()->getPageSetup()->setPaperSize(PHPExcel_Worksheet_PageSetup::PAPERSIZE_A4);

// Rename first worksheet
//echo date('H:i:s') , " Rename first worksheet" , EOL;
$objPHPExcel->getActiveSheet()->setTitle('Picked List Report');
