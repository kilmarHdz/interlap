<?php
require('../../models/conexion-latin1.php');
require('../../models/facturacion_medicos/mFacturacionMedicos.php');
$obj = new mFacturacionMedicos();

$idfactura = $_GET['idfactura'] ?? '';
$estadoFactura = $obj->verEstadoFactura($conx, $idfactura);

if ($estadoFactura['pagada'] !== 's') {
    echo '<a href="#" class="btn-primary" onclick="validarPagoFactura();">Enviar factura</a>';
} else {
    echo '<a href="#" class="btn-warning" onclick="procesarDTE();">Procesar DTE</a>';
}
