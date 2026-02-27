<?php
//controlador para buscar prefijos por pais
if(isset($_GET['pais']) && !empty($_GET['pais'])) {
    $pais = $_GET['pais'];
    require('../../models/conexion-latin1.php');
    require('../../models/facturacion_medicos/mFacturacionMedicos.php');
    $obj = new mFacturacionMedicos();
}else{
    echo "Error parametros obligatorios son vacios";
}
?>