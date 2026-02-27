<?php
/* if(!array_key_exists('username', $_SESSION)){
	header("Location: ../login.php");
	exit();
} */
$conx = connectx();

$ahoritaconectadox = strtolower($_SESSION['vsUser']);

if(!isset($_SESSION['administrador'])){

    $ahoritaconectado = $_SESSION['vsUser'];

    if($ahoritaconectadox != "fellow1" && $ahoritaconectadox != "fellow2" && $ahoritaconectadox != "fellow3"){

        $checkroll = mysqli_query($conx,"select cat from medicos where login='$ahoritaconectado'");
        $checkrollcuantos = mysqli_num_rows($checkroll);

        if($checkrollcuantos > 0){
            $checkrollres = unresmas($checkroll,0);

            if($checkrollres != "Enfermera"){
                header("Location: ../configuracion/error.php");
                exit();
            }
        } // if($checkrollcuantos

    }// if($ahoritaconectadox
} // if(!isset

?>


<?php


?>
<script language="javascript" type="text/javascript">
<!--
/* function cambio(divid,buttshow){

var valor = document.getElementById(buttshow).value;

if(valor == "Ver"){
document.getElementById(divid).style.display = 'inline';
document.getElementById(buttshow).value = "Ocultar";
document.getElementById(buttshow).className = document.getElementById(buttshow).className.replace(/\bver\b/,'ocultar');


}else{
document.getElementById(divid).style.display = 'none';
document.getElementById(buttshow).value = "Ver";
document.getElementById(buttshow).className = document.getElementById(buttshow).className.replace(/\bocultar\b/,'ver');


}

} */

/* function borrar(numero,id) {
    var agree = confirm("Seguro desea borrar la hoja número " + numero +"?");
    if(agree) {
        window.location="del.php?id="+id;
    } else {
        return false ;
    }
} */

-->
</script>
<style type="text/css">

.ver {

  background:url('./assets/images/ver.png') no-repeat top;
      width: 94px;
      height: 23px;
      color:white;
	  font-weight:bold;
	  border:none;
	  font:13px/1.3 'Segoe UI',Arial, sans-serif;
	
}

.ocultar {

  background:url('./assets/images/ocultar.png') no-repeat top;
      width: 94px;
      height: 23px;
      color:white;
	  font-weight:bold;
	  border:none;
	  font:13px/1.3 'Segoe UI',Arial, sans-serif;
	
}

.recetasrapidas {
	border:none;}
	
.enlace{
text-decoration:none;
font-size: 14px;
 }
.enlace:hover{
text-decoration:none;
color:#990000;
 }
 .recuadrogris {
	background-color:#f6f9ca;
	border: solid 1px #95cc0e;
	padding:5px 5px 5px 5px;
	width:680px;
}
.no-move .highslide-header .highslide-move {
   display: none;
}
</style>

<script type="text/javascript" src="./assets/highslide/highslide-with-html.js"></script>
<link rel="stylesheet" type="text/css" href="./assets/highslide/highslide.css" />
<script type='text/javascript' src='./assets/js/ingreso_egreso/highslide.js'></script>
</head>
<body>
<div class="right_content">            

<?php
    function connectx(){
        $con = mysqli_connect("localhost","bariatr5_interlap2023","Interlap!&Y2r6P&evU1","bariatr5_interlap2023") or die("Fallo al conectarse con la base de datos");
        mysqli_query($con,"SET NAMES 'latin1'");
        return $con;
    }

if (array_key_exists('pid',$_GET) && $_GET['pid']!=""){

$conx = connectx();

//$pid = $_GET['pid'];
//$pid = (int)($pid);
/* $pexistencia = mysqli_query($conx,"select nombre1,nombre2,apellido1,apellido2 from pacientes where pid='$pid'");
$respexistencia = mysqli_num_rows($pexistencia); */

if ($respexistencia == 0){
    echo "Lo sentimos, no existe este paciente. <br /><br />";

}else{ // del if ($respexistencia == "0")

while($info = mysqli_fetch_array($pexistencia)){
    $nombre1 = mb_convert_encoding($info['nombre1'], 'UTF-8', 'ISO-8859-1');
    $nombre2 = mb_convert_encoding($info['nombre2'], 'UTF-8', 'ISO-8859-1');
    $apellido1 = mb_convert_encoding($info['apellido1'], 'UTF-8', 'ISO-8859-1');
    $apellido2 = mb_convert_encoding($info['apellido2'], 'UTF-8', 'ISO-8859-1');
}


// -------- MOSTRAR RECETAS --------------------------------


/* $ver = mysqli_query($conx,"select * from ingresoegreso where pid='$pid' order by fecha desc");
$resver = mysqli_num_rows($ver); */

if ($resver == 0){
    echo "<div align='center'><b>Sin resultados para ".$nombre1." ".$nombre2." ".$apellido1." ".$apellido2."</b></div>";
    echo "<div align='center'><a href='./index.php?acc=exp&pid=".$pid."' class='enlace'>VER EXPEDIENTE</a> - <a href='index.php?acc=vAgregarHojaIngreso&pid=".$pid."' class='enlace'>AGREGAR NUEVA HOJA</a></div><br />";

}else{
    echo "<div align='center' class='tituloverde'>Mostrando ".$resver." Hojas de Ingreso-Egreso de <b>".$nombre1." ".$nombre2." ".$apellido1." ".$apellido2."</b></div>";
    echo "<div align='center'><a href='./index.php?acc=exp&pid=".$pid."' class='enlace'>VER EXPEDIENTE</a> - <a href='index.php?acc=vAgregarHojaIngreso&pid=".$pid."' class='enlace'>AGREGAR NUEVA HOJA</a></div><br />";

$contador = $resver;

while ($datos = mysqli_fetch_array($ver)){
    $id = $datos['id'];
    $fecha = $datos['fecha'];
    $hora = $datos['hora'];
    $showfecha = fechanice($fecha);
    $familiar = $datos['familiar'];
    $medico = $datos['medico'];
    $tipodeservicio = $datos['tipodeservicio'];
    $seguro = $datos['seguro'];
    $poliza = $datos['poliza'];
    $diagnostico = nl2br($datos['diagnostico']);
    $cirugiaprogramada  = $datos['cirugiaprogramada'];
    $tipodecirugia = $datos['tipodecirugia'];
    $anestesiologo = $datos['anestesiologo'];
    $fechaegreso = $datos['fechaegreso'];
    $showfechaegreso = fechanice($fechaegreso);
    $horaegreso = $datos['horaegreso'];
    $diagnosticoegreso = nl2br($datos['diagnosticoegreso']);
    $codigoegreso = $datos['codigoegreso'];
    $tuvocirugia = $datos['tuvocirugia'];
    $cirugiaegreso = $datos['cirugiaegreso'];
    $condicionegreso = $datos['condicionegreso'];
    $observacionesegreso = nl2br($datos['observacionesegreso']);
    $medicoegreso = $datos['medicoegreso'];
    $enfermeraegreso = $datos['enfermeraegreso'];
    $habitacion = $datos['habitacion'];
    $alta = $datos['alta'];
    $usuario = $datos['usuario'];

    $datosHabitacion = $ingresoEgreso->obtenerHabitacionXId($conx, $habitacion);

    while($resultadoNumHabitacion = $datosHabitacion->fetch_array()) {
        $numHabitacion = $resultadoNumHabitacion['numero'];
    }

    
    if($medico != ""){
        $nomMedico = $ingresoEgreso->ObtenerNomMedico($conx, $medico);
        $showmedico = unresmas($nomMedico,0);
        /* $showmedico = unresmas(mysqli_query($conx,"select concat(nombre,' ',apellido) from usuarios where login='$medico'"),0); */
    }else{
        $showmedico = "";
    }

    if($medicoegreso != ""){
        $nomMedicoEgreso = $ingresoEgreso->ObtenerMedicoEgreso($conx, $medicoegreso);
        $showmedicoegreso = unresmas($nomMedicoEgreso,0);
        /* $showmedicoegreso = unresmas(mysqli_query($conx,"select concat(nombre,' ',apellido) from usuarios where login='$medicoegreso'"),0); */
    }else{
        $showmedicoegreso = "";
    }

    if($anestesiologo != ""){
        $nomAnestesiologo = $ingresoEgreso->ObtenerAnestesiologo($conx, $anestesiologo);
        $showanestesiologo = unresmas($nomAnestesiologo,0);
        /* $showanestesiologo = unresmas(mysqli_query($conx,"select concat(nombre,' ',apellido) from usuarios where login='$anestesiologo'"),0); */
    }else{
        $showanestesiologo = "";
    }

    if($enfermeraegreso != ""){
        $nomEnfermera = $ingresoEgreso->ObtenerEnfermera($conx, $enfermeraegreso);
        $showenfermeraegreso = unresmas($nomEnfermera,0);
        /* $showenfermeraegreso = unresmas(mysqli_query($conx,"select concat(nombre,' ',apellido) from usuarios where login='$enfermeraegreso'"),0); */
    }else{
        $showenfermeraegreso = "";
    } 

echo "<table class='recetasrapidas'>";
echo "<tr>";
echo "<td valign='top'>";
echo "<b>".$contador."- Hoja del ".fechaok($fecha)."</b><br />";
echo "</td>";
echo "<td valign='top'>";
echo "<input type='button' id='buttshow".$contador."' onclick=cambio('estadiv".$contador."','buttshow".$contador."') value='Ver' class='ver'> ";
echo "</td>";
echo "<td valign='top'>";
echo "<table><tr><td valign='top'>";
/* echo "<a href='index.php?acc=vModHoja&id=".$datos['id']."'><img src='./assets/images/recetas_modif.png'/></a> <a href='javascript:void(0);' onclick=borrarHoja('".$datos['id'].", ".$datos['habitacion']."')><img src='./assets/images/recetas_borrar.png'/></a> "; */
echo "<a href='index.php?acc=vModHoja&id=".$datos['id']."'><img src='./assets/images/recetas_modif.png'/></a> <a href='javascript:void(0);' onclick=\"borrarHoja('".$datos['id']."', '".$datos['habitacion']."')\"><img src='./assets/images/recetas_borrar.png'/></a>";

$elid = $datos['id'];

$IMP = <<<IMP1

<a href="javascript:void(0)" onclick="window.open('views/pacientes/ingreso_egreso/imprimirHoja.php?id=$elid', 'imphoja',  'width=715,height=650,toolbar=0,scrollbars=1,screenX=200,screenY=200,left=100,top=10')" /><img src='./assets/images/print.png' border='0'/></a>
IMP1;

echo $IMP;


echo "</td><td>";

echo <<<ESTEBOTON
<span class='textoazul'><a href="views/pacientes/ingreso_egreso/medicoHonorarios.php?id=$elid" onclick="return hs.htmlExpand(this, { objectType: 'iframe',minWidth: 925, objectHeight: 450 } )" />MEDICOS Y HONORARIOS</a> </span>
</td><td valign="top">
ESTEBOTON;


if($alta == "n"){
    $checkmedsyhono = $ingresoEgreso->CantidadHonorarios($conx, $elid);
    //$checkmedsyhono = mysqli_num_rows(mysqli_query($conx,"select id from medicosyhonorarios where hojaid='$elid'"));

    if($checkmedsyhono > 0){
        echo "<form name='form$contador' method='post' action='./index.php?acc=darAltaIngreso'><input type='hidden' name='id' id='id' value='$elid'><input type='hidden' name='idHabitacion' id='idHabitacion' value='$habitacion'><input type='submit' value='DAR DE ALTA' class='botonazul'></form>";
    }
    } else {

        if($ahoritaconectadox == "admin" || $ahoritaconectadox == "drarias" || $ahoritaconectadox == "gerencia"){
    echo "<form name='form$contador' method='post' action='#'><input type='hidden' name='id' id='id' value='$id'><input type='submit' value='CANCELAR ALTA' class='botonazul'></form>";
    }
}

echo "</td></tr></table>";





echo "</td>";
echo "</tr>";
echo "</table>";

echo "<div id='estadiv".$contador."' style='display:none;'>";
echo "<div class='recuadrogris'>";

echo <<<IMP1

<b>Fecha de ingreso:</b> $showfecha  <b>Hora de ingreso:</b> $hora  <b>Habitación:</b> $numHabitacion<br /><br />

<b>Familiar responsable:</b> $familiar

<b>Médico a cargo:</b> $showmedico <br /><br />


<b>Tipo de servicio:</b> $tipodeservicio<br>

<b>Compañía de seguro:</b> $seguro <b>Número de póliza:</b> $poliza
<br><br>


<b>Diagnóstico de ingreso:</b><br />
$diagnostico<br /><br />


<b>Cirugía programada:</b> $cirugiaprogramada
<br>

<b>Tipo de cirugía:</b> $tipodecirugia 

<b>Anestesiólogo:</b> $showanestesiologo<br />

<b>Usuario que hizo el ingreso:</b> $usuario

<br /><br />

<hr />

<b>Fecha de egreso:</b> $showfechaegreso <b>Hora de egreso:</b> $horaegreso<br /><br />

<b>Diagnóstico de egreso:</b><br />
$diagnosticoegreso<br />
<b>Código:</b> $codigoegreso
<br /><br />

<b>Tuvo cirugía:</b> $tuvocirugia <b>Tipo de cirugía:</b> $cirugiaegreso
<br><br>

<b>Condición al momento del alta: </b>
$condicionegreso
<br>
<b>Observación:</b> $observacionesegreso
<br>
<br>

<b>Médico que autoriza el alta:</b> 
$showmedicoegreso

 <b>Enfermería responsable:</b> $showenfermeraegreso

IMP1;

echo "</div>";
echo "</div>";

echo "<br /><br />";
$contador = $contador - 1;


}// del while





} 




// -----------------------------------------------------------------

} // del if ($respexistencia == "0")

//disconnectx($conx);

}else{ // del if(array_key_exists('pid',$_GET) && $_GET['pid']!="")
$CUATRO = <<<CUATRO
<script language="javascript" type="text/javascript">
<!--
window.location="../pacientes/buscarexp.php";
-->
</script>
CUATRO;
echo $CUATRO;

} // del if(array_key_exists('pid',$_GET) && $_GET['pid']!="")


?>
	
	
	
		 
    </div><!-- end of right content-->
            
                    
   
    <div class="clear"></div>
    
    </div> <!--end of main content-->
	
    
    

</div> <!--end of main container-->




    
	<?php //echo pie_nivel2();  ?>
	
	




</body>
</html>
