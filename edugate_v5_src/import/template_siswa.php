<?php
require __DIR__ . '/../vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

$spreadsheet = new Spreadsheet();
$sheet = $spreadsheet->getActiveSheet();

$sheet->setCellValue('A1', 'nama');
$sheet->setCellValue('B1', 'nisn');
$sheet->setCellValue('C1', 'kelas');
$sheet->setCellValue('D1', 'password');

$sheet->setCellValue('A2', 'Contoh Siswa');
$sheet->setCellValue('B2', '1234567890');
$sheet->setCellValue('C2', 'X IPA 1');
$sheet->setCellValue('D2', ''); // kosong = default nisn

header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header('Content-Disposition: attachment;filename="Template_Import_Siswa.xlsx"');
header('Cache-Control: max-age=0');

$writer = new Xlsx($spreadsheet);
$writer->save('php://output');
exit;
