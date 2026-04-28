<?php
error_reporting(E_ALL);

require 'includes/common.php';
require_once './Connections/DB.php';
require_once dirname(__FILE__) . '/Classes/PHPExcel.php';

/* Get filters */
$from          = $_GET['fromDate'];
$to            = $_GET['toDate'];
$pick_category = $_GET['pick_category'];
$employee_code = $_GET['employee_code'];

mysql_select_db($database, $conn);

/* Create Excel */
$objPHPExcel = new PHPExcel();
$objPHPExcel->getProperties()
    ->setCreator("Suresh Ramakrishnan")
    ->setLastModifiedBy("Suresh Ramakrishnan")
    ->setTitle("Cut Tag Report");

/* Sheet setup */
$objPHPExcel->setActiveSheetIndex(0);
$sheet = $objPHPExcel->getActiveSheet();

$sheet->mergeCells('A1:P1');
$sheet->setCellValue(
    'A1',
    'Cut Tag Report (' . $from . ' - ' . $to . ' - ' . $pick_category . ' - ' . $employee_code . ')'
);

$sheet->getStyle('A1')->getFont()->setBold(true)->setSize(12);
$sheet->getStyle('A1')->getAlignment()
    ->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);

$sheet->getStyle('A1')->getFill()->setFillType(PHPExcel_Style_Fill::FILL_SOLID);
$sheet->getStyle('A1')->getFill()->getStartColor()->setARGB('FF1E90FF');

/* Headers */
$headers = array(
    'A2' => 'Sl No',
    'B2' => 'Pick ID',
    'C2' => 'Customer Code',
    'D2' => 'Customer Name',
    'E2' => 'Part No',
    'F2' => 'Part Name',
    'G2' => 'Quantity',
    'H2' => 'Rate',
    'I2' => 'Total Amount',
    'J2' => 'Rack No',
    'K2' => 'Picker Name',
    'L2' => 'Category',
    'M2' => 'Pick Date',
    'N2' => 'Pick Time',
    'O2' => 'Status',
    'P2' => 'Remarks'
);

foreach ($headers as $cell => $text) {
    $sheet->setCellValue($cell, $text);
}

$sheet->getStyle('A2:P2')->getFont()->setBold(true);
$sheet->getStyle('A2:P2')->getFill()->setFillType(PHPExcel_Style_Fill::FILL_SOLID);
$sheet->getStyle('A2:P2')->getFill()->getStartColor()->setARGB('FF808080');

/* Query */
$query = "
    SELECT pd.*, pm.*, um.username
    FROM pick_list_details pd
    INNER JOIN pick_list_master pm ON pd.pick_id = pm.pick_id
    INNER JOIN user_master um ON pm.picker_emp_code = um.employee_code
    WHERE pd.pick_status = 'Cancelled'
      AND pm.pick_date >= '{$from}'
      AND pm.pick_date <= '{$to}'
      AND pm.record_status = 1
";

if ($employee_code != 'ALL') {
    $query .= " AND pm.picker_emp_code = '{$employee_code}'";
}
if ($pick_category != 'ALL') {
    $query .= " AND pm.pick_category = '{$pick_category}'";
}

$result = mysql_query($query, $conn) or die(mysql_error());

/* Fill rows */
$rowNo = 3;
$sl = 1;

while ($row = mysql_fetch_array($result)) {

    $sheet->setCellValue('A'.$rowNo, $sl++);
    $sheet->setCellValue('B'.$rowNo, $row['pick_id']);
    $sheet->setCellValue('C'.$rowNo, $row['custcode']);
    $sheet->setCellValue('D'.$rowNo, $row['custname']);
    $sheet->setCellValue('E'.$rowNo, $row['partno']);
    $sheet->setCellValue('F'.$rowNo, $row['partname']);
    $sheet->setCellValue('G'.$rowNo, $row['quantity']);
    $sheet->setCellValue('H'.$rowNo, $row['rate']);
    $sheet->setCellValue('I'.$rowNo, $row['picked_total_amt']);
    $sheet->setCellValue('J'.$rowNo, $row['rack_no']);
    $sheet->setCellValue('K'.$rowNo, $row['username']);
    $sheet->setCellValue('L'.$rowNo, $row['pick_category']);
    $sheet->setCellValue('M'.$rowNo, $row['pick_date']);
    $sheet->setCellValue('N'.$rowNo, $row['picklisttime']);
    $sheet->setCellValue('O'.$rowNo, $row['pick_status']);
    $sheet->setCellValue('P'.$rowNo, $row['remarks']);

    $rowNo++;
}

/* Autosize columns */
foreach (range('A','P') as $col) {
    $sheet->getColumnDimension($col)->setAutoSize(true);
}

/* Borders */
$sheet->getStyle('A2:P'.($rowNo-1))->applyFromArray(array(
    'borders' => array(
        'allborders' => array(
            'style' => PHPExcel_Style_Border::BORDER_THIN
        )
    )
));

/* Page setup */
$sheet->setTitle('Picker List Report');
$sheet->getPageSetup()
    ->setOrientation(PHPExcel_Worksheet_PageSetup::ORIENTATION_LANDSCAPE)
    ->setPaperSize(PHPExcel_Worksheet_PageSetup::PAPERSIZE_A4);

/* Output */
header('Content-Type: application/vnd.ms-excel');
header('Content-Disposition: attachment;filename="Cut_Tag_Report.xls"');
header('Cache-Control: max-age=0');

$objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel5');
$objWriter->save('php://output');
exit;
