<?php
//controlador para modificar productos medicos
session_start();
if(isset($_POST['codigo'])){
    require('../../models/conexion-latin1.php');
    require('../../models/facturacion_medicos/mFacturacionMedicos.php');
    $obj  = new mFacturacionMedicos();
    $codigo = $_POST['codigo']??'';
    $nombre = $_POST['nombre']??'';
    $cantidad = $_POST['cantidad']??'';
    $stockminimo = $_POST['stockminimo']??'';
    $costo = $_POST['costo']??'';
    $ventaconiva = $_POST['ventaconiva']??'';
    $descripcion = $_POST['descripcion']??'';
    $id = $_POST['id']??'';
    $usuario = $_SESSION['vsUser'];
    $resultado = $obj->modificarProductoMedico($conx, $id, $codigo, $nombre, $descripcion, $cantidad, $stockminimo, $costo, $ventaconiva, $usuario);
    if ($resultado) {
        echo "<script>alert('Producto modificado correctamente'); window.location.href='../../index.php?acc=vProductosFacturacionMedicos';</script>";
        exit;
    } else {
        echo "<script>alert('Error al modificar el producto'); window.history.back();</script>";
        exit;
    }
}else{
    echo "<script>alert('Error'); window.location.href='../../index.php?acc=vProductosFacturacionMedicos';</script>";
    exit;
}