<?php
session_start();
require('../../models/conexion-latin1.php');
require('../../models/facturacion_medicos/mFacturacionMedicos.php');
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
$idrol = $obj->obtenerIdRolPorUsuario($conx, $usuarioseleccionado);
$facturacion_permiso = $obj->validarAcceso2($conx, $usuarioseleccionado);
require("../../views/facturacion_medicos/vendor/autoload.php");

use phpseclib3\Net\SSH2;

// SSH
$ssh = new SSH2('ec2-3-137-223-39.us-east-2.compute.amazonaws.com', 22);
if (!$ssh->login('ec2-user', 'Passkey23_2')) {
    die("Error de login");
}

$remotePath = "";
if ($idrol == 5 || $idrol == 6) {
    $remotePath = "/home/ec2-user/facturacion/medicos/$usuario_sii/json/";
} else if ($idrol == 1 || $idrol == 2 || $idrol == 9) {
    if ($facturacion_permiso === true) {
        $remotePath = "/home/ec2-user/facturacion/administracion/$usuario_sii/json/";
    }
}
// Listar archivos
$cmd = "ls -1 {$remotePath}*.json";
$res = $ssh->exec($cmd);

if (!$res) {
    die("NO SE LEYÓ LA RUTA o NO HAY ARCHIVOS");
}

$listaArchivos = explode("\n", trim($res));

// Inicializar arreglo
$archivosFiltrados = [];

// FILTRAR POR FECHA
foreach ($listaArchivos as $archivo) {
    if (empty($archivo)) continue;

    $contenido = $ssh->exec("cat " . escapeshellarg($archivo));
    if (!$contenido) continue;

    $json = json_decode($contenido, true);
    if (!$json) continue;

    $fecha = $json["identificacion"]["fecEmi"] ?? null;
    if (!$fecha) continue;

    // Normalizar fecha a YYYY-MM-DD
    $fecha = substr($fecha, 0, 10);

    if ($fecha >= $desde && $fecha <= $hasta) {
        $archivosFiltrados[] = $archivo;
    }
}

if (empty($archivosFiltrados)) {
    die("No se encontraron archivos en el rango de fechas.");
}

// CREAR CARPETA TEMPORAL
$tempDir = sys_get_temp_dir() . '/facturacion_' . uniqid();
mkdir($tempDir);

// Descargar cada archivo a la carpeta temporal
foreach ($archivosFiltrados as $archivo) {
    $nombreArchivo = basename($archivo);
    $rutaLocal = $tempDir . '/' . $nombreArchivo;

    $contenido = $ssh->exec("cat " . escapeshellarg($archivo));

    if ($contenido !== false) {
        file_put_contents($rutaLocal, $contenido);
    }
}

// Crear ZIP
$zipName = "facturacion_medico_{$desde}_al_{$hasta}.zip";
$zipPath = $tempDir . '/' . $zipName;

$zip = new ZipArchive();
if ($zip->open($zipPath, ZipArchive::CREATE) === TRUE) {
    foreach (glob($tempDir . '/*.json') as $file) {
        $zip->addFile($file, basename($file));
    }
    $zip->close();
} else {
    die("No se pudo crear el archivo ZIP");
}

// Forzar descarga
header('Content-Type: application/zip');
header('Content-Disposition: attachment; filename="' . $zipName . '"');
header('Content-Length: ' . filesize($zipPath));

readfile($zipPath);

// ELIMINAR TEMPORALES
foreach (glob($tempDir . '/*') as $file) {
    unlink($file);
}
rmdir($tempDir);

exit;
