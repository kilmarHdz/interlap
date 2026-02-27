<?php
//controlador para pagar factura
require('../../models/conexion-latin1.php');
require('../../models/facturacion_medicos/mFacturacionMedicos.php');
$obj = new mFacturacionMedicos();
$idfactura = $_GET['idfactura'] ?? '';
$tipopago = $_GET['tipopago'] ?? '';
// echo "tipo pago es: $tipopago";
if ($tipopago == "Tarjeta" || $tipopago == "Transferencia") {
    $depositada = 's';
} else {
    $depositada = 'n';
}
$pagar = $obj->pagarFacturaMedicos($conx, $idfactura, $depositada);
if ($pagar) {
    // echo "<script>alert('Factura pagada correctamente'); window.location.href='index.php?acc=EditarFacturaMedicos&factura=" . $idfactura . "';</script>";
    // echo "<script>reloadPage();</script>";
    echo "1";
} else {
    echo "<script>alert('Error al pagar factura'); window.location.href='index.php?acc=vFacturacionMedicos';</script>";
}
