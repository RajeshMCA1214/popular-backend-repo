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
$shift_name=$_GET['shiftName'];

$objPHPExcel->setActiveSheetIndex(0);
$objPHPExcel->getActiveSheet()->mergeCells('A1:J1');
$objPHPExcel->getActiveSheet()->setCellValue('A1', 'Shift Wise Report (' . $from . ' - ' . $to . ' - '.$shift_name.' )');
$objPHPExcel->getActiveSheet()->getColumnDimension('A1')->setAutoSize(true);
$objPHPExcel->getActiveSheet()->getStyle('A1')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
$objPHPExcel->getActiveSheet()->getStyle('A1')->getFont()->setSize(12);
$objPHPExcel->getActiveSheet()->getStyle('A1')->getFont()->setBold(true);
$objPHPExcel->getActiveSheet()->getStyle('A1')->getFill()->setFillType(PHPExcel_Style_Fill::FILL_SOLID);
$objPHPExcel->getActiveSheet()->getStyle('A1')->getFill()->getStartColor()->setARGB('FF1E90FF');

$objPHPExcel->getActiveSheet()->setCellValue('A2', 'Sl No');
$objPHPExcel->getActiveSheet()->setCellValue('B2', 'Shift Name');
$objPHPExcel->getActiveSheet()->setCellValue('C2', 'Crate Serial No');
$objPHPExcel->getActiveSheet()->setCellValue('D2', 'Part Code');
$objPHPExcel->getActiveSheet()->setCellValue('E2', 'Part Name');
$objPHPExcel->getActiveSheet()->setCellValue('F2', 'Line No');
$objPHPExcel->getActiveSheet()->setCellValue('G2', 'Total Quantity');
$objPHPExcel->getActiveSheet()->setCellValue('H2', 'Production Quantity');
$objPHPExcel->getActiveSheet()->setCellValue('I2', 'Pending Quantity');
$objPHPExcel->getActiveSheet()->setCellValue('J2', 'Batch Date');
/*$select = "SELECT u.empname, SUM(o.order_total ) AS OrderValue
FROM user_master u
INNER JOIN order_master o ON o.sales_person_id = u.slno
WHERE (o.order_date >= '".$from."' AND o.order_date <= '".$to."')
GROUP BY u.empname";  */
//echo "hai";exit;
 if($shift_name=="ALL")
             {
                 
               $StackReportsquery = 'SELECT * FROM assembly_batch_master WHERE batch_date>="'.$_GET['fromDate'].'" AND  batch_date<="'.$_GET['toDate'].'" AND record_status="1"';
             
             }
			 else{
			 
			 $StackReportsquery = 'SELECT * FROM assembly_batch_master WHERE shift_name="'.$_GET['shiftName'].'" AND batch_date>="'.$_GET['fromDate'].'" AND  batch_date<="'.$_GET['toDate'].'" AND record_status="1"';
			 }
  
			$finalResult = mysql_query($StackReportsquery, $conn) or die(mysql_error());
			while ($row3 = mysql_fetch_array($finalResult)) {

				$objPHPExcel->getActiveSheet()->setCellValue('A' . $loop, $loop - 2);
				$objPHPExcel->getActiveSheet()->setCellValue('B' . $loop, $row3['shift_name']);
				$objPHPExcel->getActiveSheet()->setCellValue('C' . $loop, $row3['crate_serial_no']);
				$objPHPExcel->getActiveSheet()->setCellValue('D' . $loop, $row3['part_code']);
                $objPHPExcel->getActiveSheet()->setCellValue('E' . $loop, $row3['part_name']);
                $objPHPExcel->getActiveSheet()->setCellValue('F' . $loop, $row3['line_no']);
                $objPHPExcel->getActiveSheet()->setCellValue('G' . $loop, $row3['total_qty']);
                $objPHPExcel->getActiveSheet()->setCellValue('H' . $loop, $row3['completed_qty']);
                $objPHPExcel->getActiveSheet()->setCellValue('I' . $loop, $row3['pending_qty']);
				 $objPHPExcel->getActiveSheet()->setCellValue('J' . $loop, $row3['batch_date']);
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
$objPHPExcel->getActiveSheet()->getStyle('A2:J' . $loop)->applyFromArray($styleThinBlackBorderOutline);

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
$objPHPExcel->getActiveSheet()->getStyle('A2:J2')->getFill()->setFillType(PHPExcel_Style_Fill::FILL_SOLID);
$objPHPExcel->getActiveSheet()->getStyle('A2:J2')->getFill()->getStartColor()->setARGB('FF808080');

// Set style for header row using alternative method
//echo date('H:i:s') , " Set style for header row using alternative method" , EOL;
$objPHPExcel->getActiveSheet()->getStyle('A2:J2')->applyFromArray(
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
$objPHPExcel->getActiveSheet()->setTitle('Shift Wise Report');
