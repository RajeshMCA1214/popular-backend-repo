<?php
error_reporting(E_ALL);

require 'includes/common.php';
require_once './Connections/DB.php';
require_once dirname(__FILE__) . '/Classes/PHPExcel.php';

/* Get filters */
$from          = $_GET['fromDate'];
$to            = $_GET['toDate'];
$from_datetime = $from . " 00:00:00";
$to_datetime   = $to   . " 23:59:59";


mysql_select_db($database, $conn);

/* Create Excel */
$objPHPExcel = new PHPExcel();
$objPHPExcel->getProperties()
    ->setCreator("Suresh Ramakrishnan")
    ->setLastModifiedBy("Suresh Ramakrishnan")
    ->setTitle("Stock Audit Report");

/* Sheet setup */
$objPHPExcel->setActiveSheetIndex(0);
$sheet = $objPHPExcel->getActiveSheet();

$sheet->mergeCells('A1:J1');
$sheet->setCellValue(
    'A1',
    'Stock Audit Report (' . $from . ' - ' . $to . ')'
);

$sheet->getStyle('A1')->getFont()->setBold(true)->setSize(12);
$sheet->getStyle('A1')->getAlignment()
    ->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);

$sheet->getStyle('A1')->getFill()->setFillType(PHPExcel_Style_Fill::FILL_SOLID);
$sheet->getStyle('A1')->getFill()->getStartColor()->setARGB('FF1E90FF');

/* Headers */
$headers = array(
    'A2' => 'Sheet No',
    'B2' => 'Part No',
    'C2' => 'Part Name',
    'D2' => 'Rack No',
    'E2' => 'Stock Qty',
    'F2' => 'MRP',
    'G2' => 'Employee Code',
    'H2' => 'Helper',
    'I2' => 'Confirm Status',
    'J2' => 'Date'
);

foreach ($headers as $cell => $text) {
    $sheet->setCellValue($cell, $text);
}

$sheet->getStyle('A2:J2')->getFont()->setBold(true);
$sheet->getStyle('A2:J2')->getFill()->setFillType(PHPExcel_Style_Fill::FILL_SOLID);
$sheet->getStyle('A2:J2')->getFill()->getStartColor()->setARGB('FFFFFFFF');

/* Query */
$query =  "
            SELECT *
            FROM stock_count
            WHERE confirm_status = 1
              AND `date` >= '{$from_datetime}'
              AND `date` <= '{$to_datetime}'
            ORDER BY `date` ASC
        ";



$result = mysql_query($query, $conn) or die(mysql_error());

/* Fill rows */
$rowNo = 3;
$sl = 1;

while ($row = mysql_fetch_array($result)) {

   
    $sheet->setCellValue('A'.$rowNo, $row['sheet_no']);
    $sheet->setCellValue('B'.$rowNo, $row['part_no']);
    $sheet->setCellValue('C'.$rowNo, $row['part_name']);
    $sheet->setCellValue('D'.$rowNo, $row['rack_no']);
    $sheet->setCellValue('E'.$rowNo, $row['stock_qty']);
    $sheet->setCellValue('F'.$rowNo, $row['mrp']);
    $sheet->setCellValue('G'.$rowNo, $row['employee_code']);
    $sheet->setCellValue('H'.$rowNo, $row['helper']);
    $status = ($row['confirm_status'] == 1) ? 'Completed' : 'Pending';
    $sheet->setCellValue('I'.$rowNo, $status);
    $sheet->setCellValue('J'.$rowNo, $row['date']);
    $rowNo++;
}

/* Autosize columns */
foreach (range('A','J') as $col) {
    $sheet->getColumnDimension($col)->setAutoSize(true);
}

/* Borders */
$sheet->getStyle('A2:J'.($rowNo-1))->applyFromArray(array(
    'borders' => array(
        'allborders' => array(
            'style' => PHPExcel_Style_Border::BORDER_THIN
        )
    )
));

/* Page setup */
$sheet->setTitle('Stock Audit Report');
$sheet->getPageSetup()
    ->setOrientation(PHPExcel_Worksheet_PageSetup::ORIENTATION_LANDSCAPE)
    ->setPaperSize(PHPExcel_Worksheet_PageSetup::PAPERSIZE_A4);

/* Output */
header('Content-Type: application/vnd.ms-excel');
header('Content-Disposition: attachment;filename="Stock_audit_Report.xls"');
header('Cache-Control: max-age=0');

$objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel5');
$objWriter->save('php://output');
exit;
