<?php
require __DIR__.'/vendor/autoload.php';

$filePath = __DIR__.'/storage/app/listado_mercado.xlsx';
if (!file_exists($filePath)) {
    die("El archivo no existe en $filePath");
}

$spreadsheet = \PhpOffice\PhpSpreadsheet\IOFactory::load($filePath);
$worksheet = $spreadsheet->getActiveSheet();
$rows = $worksheet->toArray();

print_r(array_slice($rows, 0, 5));
