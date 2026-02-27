<?php
// 
session_start();
require('../../models/conexion-latin1.php');
require('../../models/facturacion_medicos/mLibros.php');
require('../../controllers/functions.php');
require('../../assets/vendor/autoload.php');

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;

$obj = new mLibros();
$usuario_conectado = $_SESSION['vsUser'];
$usuario_seleccionado = $_GET['usuariooculto'];
if ($usuario_seleccionado == '') {
    $usuario_seleccionado = $usuario_conectado;
}

if (!empty($_POST['mes']) && !empty($_POST['anho'])) {
    $mes = trim($_POST['mes']);
    $anho = trim($_POST['anho']);

    $nombre_comercial = $obj->seleccionarNombreComercial($conx, $usuario_seleccionado);

    $desde = "$anho-$mes-01";
    $hasta = $obj->obtenerUltimoDia($conx, $desde);

    // Crear Excel
    $spreadsheet = new Spreadsheet();
    $sheet = $spreadsheet->getActiveSheet();

    // Título
    $sheet->mergeCells('A1:J1');
    $sheet->mergeCells('A2:J2');
    $sheet->mergeCells('A3:J3');
    $sheet->mergeCells('A4:J4');
    $sheet->setCellValue('A1', 'LIBRO DE VENTAS A CONTRIBUYENTES INVALIDADAS');
    $sheet->setCellValue('A2', $nombre_comercial);
    $sheet->setCellValue('A3', 'SERVICIOS HOSPITALARIOS');
    $sheet->setCellValue('A4', "MES: $mes - AÑO: $anho");

    $sheet->getStyle('A1:A4')->getFont()->setBold(true)->setSize(12);
    $sheet->getStyle('A1:A4')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

    // Encabezados
    $encabezados = [
        'NUMERO DE RESOLUCIÓN',
        'CLASE DE DOCUMENTO',
        'DESDE(PREIMPRESO)',
        'HASTA(PREIMPRESO)',
        'TIPO DE DOCUMENTO',
        'TIPO DE DETALLE',
        'SERIE',
        'DESDE',
        'HASTA',
        'CODIGO DE GENERACIÓN'
    ];
    $col = 'A';
    foreach ($encabezados as $titulo) {
        $sheet->setCellValue($col . '6', $titulo);
        $col++;
    }

    // Estilo de encabezado
    $sheet->getStyle('A6:J6')->applyFromArray([
        'font' => ['bold' => true],
        'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
        'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN]],
        'fill' => [
            'fillType' => Fill::FILL_SOLID,
            'startColor' => ['argb' => 'FFC0C0C0']
        ]
    ]);

    // Consultas de sql
    $ambiente = $obj->ObtenerAmbiente($conx, $usuario_seleccionado);
    $ambiente = ($ambiente == "0") ? "00" : "01";
    $consulta = $obj->ObtenerCreditosDteMes2($conx, $desde, $hasta, $usuario_seleccionado, $ambiente);

    $fila = 7;

    if (empty($consulta)) {
        $sheet->setCellValue('A7', 'Sin resultados para este criterio');
        $sheet->mergeCells("A7:J7");
        $sheet->getStyle('A7')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
    } else {
        foreach ($consulta as $datos) {
            $sheet->setCellValue("A$fila", $datos['numero_control']);
            $sheet->setCellValue("B$fila", "4");
            $sheet->setCellValue("C$fila", "0");
            $sheet->setCellValue("D$fila", "0");
            $sheet->setCellValue("E$fila", "03");
            $sheet->setCellValue("F$fila", "D");
            $sheet->setCellValue("G$fila", $datos['sello_recibido']);
            $sheet->setCellValue("H$fila", "0");
            $sheet->setCellValue("I$fila", "0");
            $sheet->setCellValue("J$fila", $datos['codigo_generacion']);
            $fila++;
        }
    }

    // Ajustar automaticamente el ancho de las col.
    foreach (range('A', 'J') as $col) {
        $sheet->getColumnDimension($col)->setAutoSize(true);
    }

    // Enviar archivo Excel al navegador
    header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
    header("Content-Disposition: attachment; filename=VENTAS_CONTRIBUYENTES_INVALIDADAS_MEDICOS_{$mes}_{$anho}.xlsx");
    header('Cache-Control: max-age=0');

    $writer = new Xlsx($spreadsheet);
    $writer->save('php://output');
    exit;
}
