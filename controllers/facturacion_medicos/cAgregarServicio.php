<?php
//controlador para agregar servicio del medico
session_start();
$idrol = $_SESSION['vsRol'];
// $usuario = $_SESSION['vsUser'];
if (isset($_POST['codigo'])) {
    //archivo de conexion
    require_once("../../models/conexion-latin1.php");
    //archivo de modelo
    require_once("../../models/facturacion_medicos/mFacturacionMedicos.php");
    //archivo de funciones
    // require_once("../../controllers/functions.php");
    //clase principal
    $obj = new mFacturacionMedicos();
    //datos del formulario
    // $id = $_POST['id'];
    $codigo = $_POST['codigo'];
    $nombre = $_POST['nombre'];
    $descripcion = '';
    $precio = $_POST['precio'];
    $usuario = $_POST['usuario'];
    //insertar servicio
    $resultado = $obj->AgregarServicioMedico($conx, $codigo, $nombre, $descripcion, $precio, $usuario);
    if ($resultado) {
        echo "<script>alert('Servicio agregado correctamente'); window.location.href='../../index.php?acc=vServiciosFacturacionMedicos';</script>";
    } else {
        echo "<script>alert('Error al agregar el servicio'); window.location.href='../../index.php?acc=vAgregarServicioMedicos';</script>";
    }
}
