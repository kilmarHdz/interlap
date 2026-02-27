<?php
//controlador para agregar producto
session_start();
if (isset($_POST['nombre'])) {
    require_once("../../models/conexion-latin1.php");
    require_once("../../models/facturacion_medicos/mFacturacionMedicos.php");
    $obj = new mFacturacionMedicos();
    $nombre = $_POST['nombre'];
    $proveedor = $_POST['proveedor'];
    $cantidad = $_POST['cantidad'];
    $stockminimo = $_POST['stockminimo'];
    $costo = $_POST['costo'];
    $ventaconiva = $_POST['ventaconiva'];
    $descripcion = $_POST['descripcion'];
    $usuario = $_SESSION['vsUser'];
    $codigo = $_POST['codigo'];
    //agregar producto
    $resultado = $obj->AgregarProductoMedico($conx, $nombre, $proveedor, $cantidad, $stockminimo, $costo, $ventaconiva, $descripcion, $codigo, $usuario);
    if ($resultado) {
        echo "<script>alert('Producto agregado correctamente'); window.location.href='../../index.php?acc=vProductosFacturacionMedicos';</script>";
    } else {
        echo "<script>alert('Error al agregar producto'); window.location.href='../../index.php?acc=AgregarProductoMedico';</script>";
    }
}
