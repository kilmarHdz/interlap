<?php

session_start();
$ahoritaconectado = $_SESSION['vsUser'];

if(array_key_exists('id', $_POST)){
  
/* include("../functions/functionsmin.php");
$con = connectt(); */
require_once(__DIR__ . '/../../../models/conexion-latin1.php');
require_once(__DIR__ . '/../../../controllers/functions.php');

$esteid = (int)($_POST['id']);

$getprods = "SELECT * FROM hono_medicos_ingresoegreso WHERE hojaid = '$esteid' ORDER BY id ASC";
$getprods2 = mysqli_query($conx,$getprods);
$resgetprods = mysqli_num_rows($getprods2);

if($resgetprods > 0){


echo "<table border='0' cellpadding='0' cellspacing='0' id='estatabla' class='table table-bordered table-hover'>";
echo "<thead><tr>";
echo "<td></td><td align='center'><b>Médico</b></td><td align='center'><b>Nombre</b></td><td align='center'><b>Especialidad</b></td><td align='center'><b>Rol</b></td><td align='center'><b>Teléfono</b></td><td align='center'><b>Usuario</b></td><td align='center'><b>Fecha</b></td><td align='center'><b>Hora</b></td><td align='center'><b>Acción</b></td></tr></thead><tbody>";

$contador = 1;
while($res = mysqli_fetch_array($getprods2)){

$esteid = $res['id'];
$login = $res['login'];
$nombre = $res['nombre'];
$usuario = $res['usuario'];
$hora = $res['hora'];
$telefono = $res['telefono'];
$cat = $res['cat'];
$rol = $res['rol'];
$fecha = fechanice($res['fecha']);



$opcintentobajar = array();
$opcintentobajar[0] = "";
$opcintentobajar[1] = "Médico Principal";
$opcintentobajar[2] = "Ayudante";
$opcintentobajar[3] = "Anestesia";
$opcintentobajar[4] = "Interconsulta";
$opcintentobajar[5] = "Ultrasonografía";
$opcintentobajar[6] = "Patología o biopsia";
$opcintentobajar[7] = "Terapia respiratoria";
$opcintentobajar[8] = "Enfermería especial";
$opcintentobajar[9] = "Fisioterapia";
$opcintentobajar[10] = "Nutrición";
$opcintentobajar[11] = "Otro";

$mostrarintentobajar = "<select name='rol$contador' id='rol$contador' onchange=dorol('$contador');>";
for($i=0;$i<12;$i++){

if($rol == $opcintentobajar[$i]){
$mostrarintentobajar = $mostrarintentobajar."<option value='".$opcintentobajar[$i]."' selected>".$opcintentobajar[$i]."</option>";
}else{
$mostrarintentobajar = $mostrarintentobajar."<option value='".$opcintentobajar[$i]."'>".$opcintentobajar[$i]."</option>";
}
} // del for

$mostrarintentobajar = $mostrarintentobajar."</select><span id='roldiv$contador'></span>";

// -----------------------------------------------------



echo "<tr><td align='center'>$contador</td><td align='center'>$login</td><td align='center'>$nombre</td><td align='center'>$cat</td>";
echo "<td align='center'>$mostrarintentobajar</td>";
echo "<td align='center'>$telefono</td><td align='center'>$usuario</td><td align='center'>$fecha</td><td align='center'>$hora</td><td align='center'>";

echo "<input type='button' name='delbutton".$contador."' id='delbutton".$contador."' value='Borrar' onclick=delprodticket('".$contador."');>";
echo "<input type='hidden' name='itemid$contador' id='itemid$contador' value='$esteid'>";

echo "</td></tr>";

$contador++;
} // del while


echo "</tbody></table>";
echo "<br />";


} // del if $resgetprods >
  
//disconnectt($con);


}
  
?>

