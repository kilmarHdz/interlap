<?php
require('../../models/conexion-latin1.php');
require('../../models/facturacion_medicos/mFacturacionMedicos.php');
$obj = new mFacturacionMedicos();
$id = $_GET['id'];
$resultado1 = $obj->ObtenerFacturacionDteID($conx, $id);

while ($data = mysqli_fetch_array($resultado1)) {
    $numero_control = $data['numero_control'];
    $codigo_generacion = $data['codigo_generacion'];
    $procesado_por = $data['procesado_por'];
}
$credencialesMedicos = $obj->obtenerCredencialesPorUsuario($conx, $procesado_por);
$usuario_sii = $credencialesMedicos['usuario'];
// Traer idrol del usuario que proceso la factura
$idrol = $obj->obtenerIdRolPorUsuario($conx, $procesado_por);
$nombre_pdf = $numero_control . " - " . $codigo_generacion . ".pdf";

require __DIR__ . '/vendor/autoload.php';

use phpseclib3\Net\SSH2;

$ssh = new SSH2('ec2-3-137-223-39.us-east-2.compute.amazonaws.com', 22);
if (!$ssh->login('ec2-user', 'Passkey23_2')) {
    die("Error de login");
}

$facturacion_permiso = $obj->validarAcceso2($conx, $usuario_conectado);
// Rutas de archivo
$remoteFile = '';
if ($idrol == 5 || $idrol == 6) {
    $remoteFile = "/home/ec2-user/facturacion/medicos/$usuario_sii/pdfs/" . $nombre_pdf . "";
} else if ($idrol == 1 || $idrol == 2 || $idrol == 9) {
    if ($facturacion_permiso === true) {
        $remoteFile = "/home/ec2-user/facturacion/administracion/$usuario_sii/pdfs/" . $nombre_pdf . "";
    } else {
        $remoteFile = "/home/ec2-user/facturacion/administracion/$usuario_sii/pdfs/" . $nombre_pdf . "";
    }
}
$localFile = 'temp_downloaded.pdf';
// Descargar archivo
$fileContent = $ssh->exec('cat ' . escapeshellarg($remoteFile));
file_put_contents($localFile, $fileContent);
// Enviar archivo al navegador
header('Content-Type: application/pdf');
header('Content-Disposition: inline; filename="' . $nombre_pdf . '"');
readfile($localFile);
unlink($localFile);
