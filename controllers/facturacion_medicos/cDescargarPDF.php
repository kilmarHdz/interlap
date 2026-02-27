<?php
session_start();
require('../../models/conexion-latin1.php');
require('../../models/facturacion_medicos/mFacturacionMedicos.php');

use phpseclib3\Net\SFTP;

require("../../views/facturacion_medicos/vendor/autoload.php");

$obj = new mFacturacionMedicos();

$desde = $_GET['desde'];
$hasta = $_GET['hasta'];

$procesado_por = $_SESSION['vsUser'];
$usuarioseleccionado = $_GET['usuario'];
if (!empty($usuarioseleccionado)) {
    $procesado_por = $usuarioseleccionado;
} else {
    $usuarioseleccionado = $procesado_por;
}
$usuario_sii = $obj->usuarioCredencial($conx, $usuarioseleccionado);
$idrol        = $obj->obtenerIdRolPorUsuario($conx, $usuarioseleccionado);
$facturacion_permiso = $obj->validarAcceso2($conx, $usuarioseleccionado);

/* ============================================================
   1. OBTENER NÚMEROS DE CONTROL DESDE BD
   ============================================================ */
$num_controls = $obj->obtenerNumControlPorFecha($conx, $desde, $hasta, $usuarioseleccionado);
// Ej: [ "DTE-01-00000000-000000000003244", "DTE-01-...." ]

if (empty($num_controls)) {
    die("No se encontraron documentos en ese rango de fechas.");
}

/* ============================================================
   2. DETERMINAR RUTA SEGÚN ROL
   ============================================================ */
if ($idrol == 5 || $idrol == 6) {
    $remotePath = "/home/ec2-user/facturacion/medicos/$usuario_sii/pdfs/";
} else if (($idrol == 1 || $idrol == 2 || $idrol == 9) && $facturacion_permiso === true) {
    $remotePath = "/home/ec2-user/facturacion/administracion/$usuario_sii/pdfs/";
} else {
    die("No tiene permisos para acceder a la ruta.");
}

/* ============================================================
   3. CONEXIÓN A SFTP
   ============================================================ */
$sftp = new SFTP('ec2-3-137-223-39.us-east-2.compute.amazonaws.com');
if (!$sftp->login('ec2-user', 'Passkey23_2')) {
    die("Error SFTP login");
}

/* ============================================================
   4. LISTAR ARCHIVOS DEL DIRECTORIO REMOTO
   ============================================================ */
$files = $sftp->nlist($remotePath);
if ($files === false) {
    die("No se puede leer el directorio remoto.");
}

/* ============================================================
   5. CREAR CARPETA TEMPORAL LOCAL
   ============================================================ */
$tempDir = __DIR__ . "/temp_pdfs";
if (!is_dir($tempDir)) mkdir($tempDir, 0777, true);

/* ============================================================
   6. BUSCAR PDFs QUE CONTENGAN EL NÚMERO DE CONTROL
   ============================================================ */
foreach ($files as $file) {

    if ($file == "." || $file == "..") continue;

    foreach ($num_controls as $nc) {

        if (strpos($file, $nc) !== false) {

            $remoteFile = $remotePath . $file;
            $localFile  = $tempDir . "/" . $file;

            // Descargar PDF
            $sftp->get($remoteFile, $localFile);
        }
    }
}

/* ============================================================
   7. GENERAR ZIP
   ============================================================ */
$zipName = "facturacion_medico_pdfs_{$desde}_al_{$hasta}.zip";
$zipPath = __DIR__ . "/" . $zipName;

$zip = new ZipArchive();

if ($zip->open($zipPath, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== TRUE) {
    die("No se pudo crear el ZIP.");
}

$localFiles = scandir($tempDir);

foreach ($localFiles as $f) {
    if ($f !== "." && $f !== "..") {
        $zip->addFile($tempDir . "/" . $f, $f);
    }
}

$zip->close();

/* ============================================================
   8. ENVIAR ZIP AL NAVEGADOR
   ============================================================ */
header("Content-Type: application/zip");
header("Content-Disposition: attachment; filename={$zipName}");
header("Content-Length: " . filesize($zipPath));

readfile($zipPath);

/* ============================================================
   9. LIMPIEZA
   ============================================================ */
array_map('unlink', glob("$tempDir/*.*"));
rmdir($tempDir);
unlink($zipPath);

exit;
