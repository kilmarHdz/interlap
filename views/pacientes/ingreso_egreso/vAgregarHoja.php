<?php
    function connectx(){
        $con = mysqli_connect("localhost","root","","bariatr5_interlap2023") or die("Fallo al conectarse con la base de datos");
        mysqli_query($con,"SET NAMES 'latin1'");
        return $con;
    }

    $conx = connectx();

    if(!isset($_SESSION['administrador'])){

        $ahoritaconectado = $_SESSION['vsUser'];

        $checkroll = mysqli_query($conx,"select cat from medicos where login='$ahoritaconectado'");
        $checkrollcuantos = mysqli_num_rows($checkroll);

        if($checkrollcuantos > 0){
            $checkrollres = unresmas($checkroll,0);

            if($checkrollres != "Enfermera"){
                header("Location: ../configuracion/error.php");
                exit();
            }
        } // if($checkrollcuantos
    } // if(!isset
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=<?php //echo charset(); ?>" />
<title>Agregar hoja de Ingreso-Egreso</title>


<script type="text/javascript" src="../js/scw.js"></script>

<script>
function doseguro(){
    var valor = document.getElementById("tipodeservicio").value;

    if(valor == "Seguro Medico"){
        document.getElementById("segurodiv").style.display = 'inline';
    } else {
        document.getElementById("segurodiv").style.display = 'none';
    }
}


function docirugia(){
    var valor = document.getElementById("cirugiaprogramada").value;

    if(valor == "SI"){
        document.getElementById("cirugiadiv").style.display = 'inline';
    } else {
        document.getElementById("cirugiadiv").style.display = 'none';
    }
}

</script>
<script type="text/javascript" src="addx.js"></script>
<style>
.enlace{
    text-decoration:none;
    font-size: 14px;
 }
.enlace:hover{
    text-decoration:none;
    color:#990000;
 }

.botonazul{
    height:34px; 
    font-weight:bold; 
    background:url(./assets/img/button.gif) repeat-x 0 0; 
    border:none;
    color:#ffffff; 
    text-shadow:1px 1px #45add8;
    vertical-align:middle;
    border-radius: 10px;

}
</style>

</head>
<body>

<div class="right_content">     
	
	
<?php

if (array_key_exists('pid',$_GET) && $_GET['pid']!=""){
date_default_timezone_set("America/El_Salvador");
$conx = connectx();
$hoy = date("Y-m-d");

/* $pid = $_GET['pid'];
$pid = (int)($pid); */
/* $pexistencia = mysqli_query($conx,"select nombre1,nombre2,apellido1,apellido2 from pacientes where pid='$pid'");
$respexistencia = mysqli_num_rows($pexistencia); */
//----------------------------------------------
if($respexistencia == 0) {
    echo "Lo sentimos, no existe este paciente. Intente una <a href='../pacientes/buscarexp.php'>Nueva Búsqueda</a><br /><br />";
} else { // del if ($respexistencia == "0")

    while($info = mysqli_fetch_array($pexistencia)){
        $nombre1 = mb_convert_encoding($info['nombre1'], 'UTF-8', 'ISO-8859-1');
        $nombre2 = mb_convert_encoding($info['nombre2'], 'UTF-8', 'ISO-8859-1');
        $apellido1 = mb_convert_encoding($info['apellido1'], 'UTF-8', 'ISO-8859-1');
        $apellido2 = mb_convert_encoding($info['apellido2'], 'UTF-8', 'ISO-8859-1');
    }

echo "<div align='center' class='tituloverde'>Agregar Hoja de Ingreso-Egreso de <b>".$nombre1." ".$nombre2." ".$apellido1." ".$apellido2."</b></div>";

echo "<div align='center'><a href='./index.php?acc=exp&pid=".$pid."' class='enlace'>VER EXPEDIENTE</a> - <a href='./index.php?acc=vIngresoEgreso&pid=".$pid."' class='enlace'>HOJAS DE INGRESO-EGRESO</a></div><br />";

//-----formulario-----

$formulario = <<<FORMU

<form method="post" name="addapunte">
Fecha de ingreso: <input id='fecha' name='fecha' type='text' size='9' onclick='scwShow(this,event);' value="$hoy" readonly/> Hora de ingreso: <input type="text" id="hora" name="hora" size="10"> Habitación: 
<select id="habitacion" name="habitacion">
FORMU;
echo $formulario;



for($i=301;$i<=309;$i++){

    /* $check = mysqli_query($conx,"select id from ingresoegreso where habitacion='$i' and alta='n'"); */
    $check = $ingresoEgreso->ObtenerHabitacionDispo($conx, $i);
    $rescheck = mysqli_num_rows($check);

    if($rescheck == 0){
        echo "<option value='$i'>$i</option>";
    }
}


$formulario = <<<FORMU

</select><br /><br />

Familiar responsable: <input type="text" id="familiar" name="familiar"> 

Médico a cargo: 
FORMU;
echo $formulario;

/* $getmedicos = "select login from medicos where login != 'Drortiz' and login != 'jumanzor' and login != 'jportillo' and cat != 'Anestesista' and cat !='Enfermera' order by login asc";
$getmedicos2 = mysqli_query($conx,$getmedicos); */

echo "<select name='medico' id='medico'>";
echo "<option value=''></option>";
while($data = mysqli_fetch_array($getmedicos2)){

    $loginmedico = $data['login'];
    echo "<option value='".$loginmedico."'>".$loginmedico."</option>";

} // del while

echo "</select> <br /><br />";

$formulario = <<<FORMU
<br />

Tipo de servicio: 
<select id="tipodeservicio" name="tipodeservicio" onchange="doseguro();">
    <option value="Particular Estandar">Particular Estándar</option>
    <option value="Particular Economico">Particular Económico</option>
    <option value="Seguro Medico">Seguro Médico</option>
</select>
<br>

<div id="segurodiv" style="display:none;">
Compañía de seguro: 
<select id="seguro" name="seguro">
    <option value=""></option>
    <option value="PALIG">PALIG</option>
    <option value="ACSA">ACSA</option>
    <option value="ASESUISA">ASESUISA</option>
    <option value="MI RED">MI RED</option>
    <option value="SEGUROS AZUL">SEGUROS AZUL</option>
    <option value="ASSA">ASSA</option>
    <option value="SISA">SISA</option>
</select> Número de póliza: <input type="text" id="poliza" name="poliza">
</div>




<br><br>


Diagnóstico de ingreso:<br />
<textarea name="diagnostico" id="diagnostico" rows="2" cols="70"></textarea><br /><br />


Cirugía programada: 
<select id="cirugiaprogramada" name="cirugiaprogramada" onchange="docirugia();">
    <option value="NO">NO</option>
    <option value="SI">SI</option>
</select>
<br>


<div id="cirugiadiv" style="display:none;">
Tipo de cirugía: <select name="tipodecirugia" id="tipodecirugia">
<option value=''></option>
FORMU;
echo $formulario;


/* $getmedicos = "select nombre from listadocirugias order by nombre asc";
$getmedicos2 = mysqli_query($conx,$getmedicos); */

/* $ultimacirugia = unresmas(mysqli_query($conx,"select tipodecirugia from cirugias where pid='$pid' order by fechacirugia desc limit 1"),0); */

while($data = mysqli_fetch_array($getCirugias)){

    $loginmedico = $data['nombre'];

    if($ultimacirugia == $loginmedico){
        echo "<option value='".$loginmedico."' selected>".$loginmedico."</option>";
    }else{
        echo "<option value='".$loginmedico."'>".$loginmedico."</option>";
    }
} // del while

echo "</select> Anestesiólogo: ";

/* $getmedicos = "select login from medicos where login != 'Drortiz' and login != 'jumanzor' and login != 'jportillo' and cat = 'Anestesista' and cat !='Enfermera' order by login asc";
$getmedicos2 = mysqli_query($conx,$getmedicos); */
/* $ultimoanestesiologo = unresmas(mysqli_query($conx,"select anestesiologo from cirugias where pid='$pid' order by fechacirugia desc limit 1"),0); */

echo "<select name='anestesiologo' id='anestesiologo'>";
echo "<option value=''></option>";

while($data = mysqli_fetch_array($getMedicosAnestesista)){

    $loginmedico = $data['login'];
    if($ultimoanestesiologo == $loginmedico){
        echo "<option value='".$loginmedico."' selected>".$loginmedico."</option>";
    }else{
        echo "<option value='".$loginmedico."'>".$loginmedico."</option>";
    }

} // del while

echo "</select> "; 

echo "</div>";




echo "<br /><br />";


$formulario = <<<FORMU

<hr />

Fecha de egreso: <input id='fechaegreso' name='fechaegreso' type='text' size='9' onclick='scwShow(this,event);' readonly/> Hora de egreso: <input type="text" id="horaegreso" name="horaegreso" size="10"> 
<br /><br />

Diagnóstico de egreso:<br />
<textarea name="diagnosticoegreso" id="diagnosticoegreso" rows="2" cols="70"></textarea><br />
Código: <input type="text" id="codigoegreso" name="codigoegreso" size="10">
<br /><br />

Tuvo cirugía: 
<select id="tuvocirugia" name="tuvocirugia">
    echo "<option value=''></option>";
    <option value="SI">SI</option>
    <option value="NO">NO</option>
</select> Tipo de cirugía: <input type="text" id="cirugiaegreso" name="cirugiaegreso" size="40">
<br><br>

Condición al momento del alta: 
<select id="condicionegreso" name="condicionegreso">
    echo "<option value=''></option>";
    <option value="ESTABLE">ESTABLE</option>
    <option value="INESTABLE">INESTABLE</option>
    <option value="CURADO">CURADO</option>
    <option value="DEFUNCION">DEFUNCION</option>
    <option value="OTRA">OTRA</option>
</select> 
<br>
Observación:
<br> <textarea name="observacionesegreso" id="observacionesegreso" rows="2" cols="70"></textarea>
<br>

Nombre del médico que autoriza el alta: 
FORMU;
echo $formulario;

/* $getmedicos = "select login from medicos where login != 'Drortiz' and login != 'jumanzor' and login != 'jportillo' and cat != 'Anestesista' and cat !='Enfermera' order by login asc";
$getmedicos2 = mysqli_query($conx,$getmedicos); */

echo "<select name='medicoegreso' id='medicoegreso'>";
echo "<option value=''></option>";
while($data = mysqli_fetch_array($getMedicosAnestesista2)){

    $loginmedico = $data['login'];
    echo "<option value='".$loginmedico."'>".$loginmedico."</option>";

} // del while

echo "</select> Enfermería responsable: ";

/* $getmedicos = "select login from medicos where login != 'Drortiz' and login != 'jumanzor' and login != 'jportillo' and cat != 'Anestesista' and cat ='Enfermera' order by login asc";
$getmedicos2 = mysqli_query($conx,$getmedicos); */

echo "<select name='enfermeraegreso' id='enfermeraegreso'>";
echo "<option value=''></option>";
while($data = mysqli_fetch_array($getEnfermeras)){
    $loginmedico = $data['login'];
    echo "<option value='".$loginmedico."'>".$loginmedico."</option>";

} // del while

echo "</select>";

$formulario = <<<FORMU
<br /><br/>
<input type='hidden' name='pid' id='pid' value='$pid'>
<input type="button" value="Agregar" name="addboton" id="addboton" class="botonazul" onclick="addhoja();">

</form>
   
<div id="apuntediv" style="color:#ffffff;"></div>
<br />
FORMU;
echo $formulario;





} // del if ($respexistencia == "0")

function disconnectx($con){
    mysqli_close($con);
}

disconnectx($conx);

}

?>




	

       

	
		 
    </div><!-- end of right content-->
            
                    
   
    <div class="clear"></div>
    
    </div> <!--end of main content-->
	
    
    

</div> <!--end of main container-->




    
	<?php //echo pie_nivel2();  ?>
	
	

<script>

$('input').attr('autocomplete','off');
</script>


</body>
</html>
