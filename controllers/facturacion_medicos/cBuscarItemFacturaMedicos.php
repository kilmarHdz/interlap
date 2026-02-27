<?php
session_start();
$usuarioconectado = $_SESSION['vsUser'] ?? '';
$idrol = $_SESSION['vsRol'] ?? '';
//controlador para buscar productos o servicios
if (isset($_GET['item']) && isset($_GET['idfactura'])) {
    $item = $_GET['item'] ?? '';
    $idfactura = $_GET['idfactura'] ?? '';
    require("../../models/conexion-latin1.php");
    require("../../models/facturacion_medicos/mFacturacionMedicos.php");
    $obj = new mFacturacionMedicos();
    $facturacion_permiso = $obj->validarAcceso2($conx, $usuarioconectado);
    if ($idrol == 1 || $idrol == 2 || $idrol == 9) {
        if ($facturacion_permiso === true) {
            $resultado = $obj->buscarItemFacturaMedicos($conx, $item, $usuarioconectado);
        } else {
            $resultado = $obj->buscarItemFacturaMedicosAdmin($conx, $item);
        }
    } else {
        $resultado = $obj->buscarItemFacturaMedicos($conx, $item, $usuarioconectado);
    }
    //imprimir los resultados en lista
    if (!empty($resultado)) {
        echo '<ul style="list-style-type: none; padding: 0; margin: 0; max-height: 200px; overflow-y: auto; border: 1px solid #ccc;">';
        foreach ($resultado as $fila) {
            // 's' para servicio, 'p' para producto
            $tipo = $fila['tipoitem'];
            echo '<li style="padding: 10px; border-bottom: 1px solid #ccc; cursor: pointer;" onclick="agregarItemFacturaMedicos(\''
                . $fila['codigo'] . '\', \''
                . $idfactura . '\', \''
                . $fila['id'] . '\', \''
                . $tipo . '\')">'
                . htmlspecialchars($fila['nombre']) . ' (Código: ' . htmlspecialchars($fila['codigo']) . ')</li>';
        }
        echo '</ul>';
    } else {
        echo 'No se encontraron resultados.';
    }
}
