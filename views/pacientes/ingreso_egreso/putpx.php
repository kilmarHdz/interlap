<?php
session_start();
$usuario = $_SESSION['vsUser'];

date_default_timezone_set("America/El_Salvador");

$fecha = date("Y-m-d");
$hora = date("H:i:s");

if(array_key_exists('medico', $_POST) && array_key_exists('hoja', $_POST)){

$medicoid = trim($_POST['medico']);
$hoja = trim($_POST['hoja']);

/* include("../functions/functionsmin.php");
$con = connectt(); */
require_once(__DIR__ . '/../../../models/conexion-latin1.php');
require_once(__DIR__ . '/../../../controllers/functions.php');

$infomedico = mysqli_query($conx,"select nombre,direccion,telefono1,jvpm,email,cat,nit from medicosexternos where id='$medicoid'");

while($data = mysqli_fetch_array($infomedico)){

$nombre = $data['nombre'];
$direccion = $data['direccion'];
$telefono1 = $data['telefono1'];
$jvpm = $data['jvpm'];
$email = $data['email'];
$cat = $data['cat'];
$nit = $data['nit'];


} // del while

mysqli_query($conx,"insert into medicosyhonorarios (fecha,hojaid,medicoid,source,usuario,hora,telefono,email,jvpm,nombre,direccion,cat,nit) values ('$fecha','$hoja','$medicoid','EXTERNO','$usuario','$hora','$telefono1','$email','$jvpm','$nombre','$direccion','$cat','$nit')");

echo "document.getElementById('infodivx').innerHTML = '';";
echo "showticketactual('$hoja');";


disconnectt($conx);
exit();

}
?>


