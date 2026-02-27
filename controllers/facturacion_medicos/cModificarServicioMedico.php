<?php
//controlador para modificar servicio del medicos
session_start();
if (isset($_POST['id'])) {
    //archivo de conexion
    require_once("../../models/conexion-latin1.php");
    //archivo de modelo
    require_once("../../models/facturacion_medicos/mFacturacionMedicos.php");
    //clase principal
    $obj = new mFacturacionMedicos();
    //obtener datos del formulario
    $id = $_POST['id'];
    $codigo = $_POST['codigo'];
    $nombre = $_POST['nombre'];
    $descripcion = '';
    $precio = $_POST['precio'];
    //validar datos
    if (empty($codigo) || empty($nombre) || empty($precio)) {
        echo "<script>alert('Todos los campos son obligatorios'); window.history.back();</script>";
        exit;
    }
    if (!is_numeric($precio)) {
        echo "<script>alert('El precio debe ser un número'); window.history.back();</script>";
        exit;
    }
    //actualizar servicio
    $resultado = $obj->modificarServicio($conx, $id, $codigo, $nombre, $descripcion, $precio);
    if ($resultado) {
        echo "<script>alert('Servicio modificado correctamente'); window.location.href='../../index.php?acc=vServiciosFacturacionMedicos';</script>";
        exit;
    } else {
        echo "<script>alert('Error al modificar el servicio'); window.history.back();</script>";
        exit;
    }
} else {
    echo "<script>alert('Error'); window.location.href='../../index.php?acc=vServiciosFacturacionMedicos';</script>";
    exit;
}
