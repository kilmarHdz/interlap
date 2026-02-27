<?php
//controlador para modificar emisor
if (isset($_POST['id'])) {
    $id = $_POST['id'];
    $nombre = $_POST['nombre'];
    $nit = $_POST['nit'];
    $nrc = $_POST['nrc'];
    $codigoactividad = $_POST['codigo_actividad'];
    $descripcionactividad = $_POST['descripcion_actividad'];
    $telefono = $_POST['telefono'];
    $correo = $_POST['correo'];
    $nombrecomercial = $_POST['nombre_comercial'];
    $tipoestablecimiento = $_POST['tipo_establecimiento'];
    $complemento = $_POST['complemento'];
    $departamento = $_POST['departamento'];
    $municipio = $_POST['municipio'];
    $codigoestablecimientomh = $_POST['codigoestablecimientomh'];
    $codigoestablecimiento = $_POST['codigoestablecimiento'];
    $codigopuntodeventamh = $_POST['codigopuntodeventamh'];
    $codigoputnodeventa = $_POST['codigopuntodeventa'];
    $ambiente  = $_POST['ambiente'] ?? 0;
    require('../../models/conexion-latin1.php');
    require('../../models/facturacion_medicos/mFacturacionMedicos.php');
    $obj = new mFacturacionMedicos();

    $resultado = $obj->modificarEmisor($conx, $nombre, $nit, $nrc, $codigoactividad, $descripcionactividad, $telefono, $correo, $nombrecomercial, $tipoestablecimiento, $complemento, $departamento, $municipio, $codigoestablecimientomh, $codigoestablecimiento, $codigopuntodeventamh, $codigoputnodeventa, $ambiente, $id);
    if ($resultado) {
        echo "<script>alert('Emisor modificado correctamente'); window.location.href='../../index.php?acc=vEmisorFacturacionMedicos';</script>";
        exit;
    } else {
        echo "<script>alert('Error al modificar el emisor'); window.history.back();</script>";
        exit;
    }
}
