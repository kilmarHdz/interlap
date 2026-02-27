<?php
session_start();
$usuario = $_SESSION['vsUser'];

date_default_timezone_set("America/El_Salvador");
$fecha = date("Y-m-d");
$hora = date("H:i");

if(array_key_exists('nombre', $_POST) && array_key_exists('direccion', $_POST)){

/* include("../functions/functionsmin.php"); */
require_once(__DIR__ . '/../../../models/conexion-latin1.php');
require_once(__DIR__ . '/../../../controllers/functions.php');
//$con = connectt();

$nombre = trim($_POST['nombre']);
$direccion = trim($_POST['direccion']);
$telefono1 = trim($_POST['telefono1']);
$cat = trim($_POST['cat']);
$email = trim($_POST['email']);
$jvpm = trim($_POST['jvpm']);

$nit = trim($_POST['nit']);

$hoja = trim($_POST['hoja']);

if($nombre == ""){
echo "alert('El nombre es obligatorio');";
exit();
}

if($telefono1 == ""){
echo "alert('El teléfono es obligatorio');";
exit();
}



if($email != ""){
if(!preg_match("/^[A-Za-z0-9_\-\.]+\@[A-Za-z0-9_\-\.]+\.[A-Za-z]{2,4}$/", $email)){
echo "alert('Email está mal escrito');";
exit();
}
}



$agregar = "insert into medicosexternos (nombre,direccion,telefono1,email,jvpm,cat,usuario,fecha,hora,nit) values ('$nombre','$direccion','$telefono1','$email','$jvpm','$cat','$usuario','$fecha','$hora','$nit')";
$agregar2 = mysqli_query($conx,$agregar) or die("No se pudo");

$ultimoid = unresultado($conx,"max(id)","from medicosexternos");


mysqli_query($conx,"insert into medicosyhonorarios (fecha,hojaid,login,medicoid,source,usuario,hora,telefono,email,jvpm,nombre,cat,direccion,nit) values ('$fecha','$hoja','','$ultimoid','EXTERNO','$usuario','$hora','$telefono1','$email','$jvpm','$nombre','$cat','$direccion','$nit')");


//disconnectt($conx);

//echo "parent.location.href = 'medicoHonorarios.php?id=$hoja';";

exit();

}
?>


