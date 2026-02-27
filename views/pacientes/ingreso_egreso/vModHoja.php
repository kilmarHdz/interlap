<?php
    //include("../functions/functions.php");
    //session_start();
    if(!array_key_exists('vsUser', $_SESSION)){
        header("Location: ../login.php");
        exit();
    }

    function connectx() {
        $con = mysqli_connect("localhost","root","","bariatr5_interlap2023") or die("Fallo al conectarse con la base de datos");
        mysqli_query($con,"SET NAMES 'latin1'");
        return $con;
    }

    $conx = connectx();

if(!isset($_SESSION['administrador'])){

    $ahoritaconectado = $_SESSION['vsUser'];

    $checkroll = mysqli_query($conx,"select cat from medicos where login='$ahoritaconectado'");
    $checkrollcuantos = mysqli_num_rows($checkroll);

    if($checkrollcuantos > 0) {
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
<title><?php //echo titulo(); ?> - </title>


<?php

    //echo scripts_nivel2();

?>

<script type="text/javascript" src="../js/scw.js"></script>
<script type="text/javascript" src="modx.js"></script>

<script>
function doseguro(){
    var valor = document.getElementById("tipodeservicio").value;

    if(valor == "Seguro Medico"){
        document.getElementById("segurodiv").style.display = 'inline';
    }else{
        document.getElementById("segurodiv").style.display = 'none';
    }

}

function docirugia(){
    var valor = document.getElementById("cirugiaprogramada").value;

    if(valor == "SI"){
        document.getElementById("cirugiadiv").style.display = 'inline';

    }else{
        document.getElementById("cirugiadiv").style.display = 'none';
    }

}
</script>

<style>
    .enlace{
        text-decoration:none;
        font-size: 14px;
    }
    .enlace:hover{
        text-decoration:none;
        color:#990000;
    }
    .botonazul {
        cursor: pointer;
    }
</style>

</head>
<body>
	
<div class="right_content">     
    
<?php

if(array_key_exists('id',$_GET) && $_GET['id'] != ""){

    $id = trim($_GET['id']);
    $id = (int)($id);

    /* function fechaok($estafecha){

        $result_day = substr($estafecha,8,2);
        $result_month = substr($estafecha,5,2);
        $result_year = substr($estafecha,0,4);

        if ($result_month == "01"){
        $monthinletters = "Enero";
        }
        if ($result_month == "02"){
        $monthinletters = "Febrero";
        }
        if ($result_month == "03"){
        $monthinletters = "Marzo";
        }
        if ($result_month == "04"){
        $monthinletters = "Abril";
        }
        if ($result_month == "05"){
        $monthinletters = "Mayo";
        }
        if ($result_month == "06"){
        $monthinletters = "Junio";
        }
        if ($result_month == "07"){
        $monthinletters = "Julio";
        }
        if ($result_month == "08"){
        $monthinletters = "Agosto";
        }
        if ($result_month == "09"){
        $monthinletters = "Septiembre";
        }
        if ($result_month == "10"){
        $monthinletters = "Octubre";
        }
        if ($result_month == "11"){
        $monthinletters = "Noviembre";
        }
        if ($result_month == "12"){
        $monthinletters = "Diciembre";
        }

        return $result_day." de ".$monthinletters." de ".$result_year;

    } */

    /* $datos = "select * from ingresoegreso where id='$id'";
    $datos2 = mysqli_query($conx,$datos);
    $resdatos = mysqli_num_rows($datos2); */

if ($resdatos < 1){    
    echo "No existe esta hoja<br /><br />";
} else { // del if($resdatos

    while($data = mysqli_fetch_array($datos2)){
        $pid = $data['pid'];

        /* $infopaciente = mysqli_query($conx,"select nombre1,nombre2,apellido1,apellido2 from pacientes where pid='$pid'"); */
        $infopaciente = $ingresoEgreso->obtenerInfoPaciente($conx, $pid);

        while($patient = mysqli_fetch_array($infopaciente)){
            $nombre1 = mb_convert_encoding($patient['nombre1'], 'UTF-8', 'ISO-8859-1');
            $nombre2 = mb_convert_encoding($patient['nombre2'], 'UTF-8', 'ISO-8859-1');
            $apellido1 = mb_convert_encoding($patient['apellido1'], 'UTF-8', 'ISO-8859-1');
            $apellido2 = mb_convert_encoding($patient['apellido2'], 'UTF-8', 'ISO-8859-1');
        } // del while patient

        $fecha = $data['fecha'];
        $hora = $data['hora'];
        $showfecha = fechanice($fecha);
        $familiar = $data['familiar'];
        $medico = $data['medico'];
        $tipodeservicio = $data['tipodeservicio'];
        $seguro = $data['seguro'];
        $poliza = $data['poliza'];
        $diagnostico = $data['diagnostico'];
        $cirugiaprogramada  = $data['cirugiaprogramada'];
        $tipodecirugia = $data['tipodecirugia'];
        $anestesiologo = $data['anestesiologo'];
        $fechaegreso = $data['fechaegreso'];
        $showfechaegreso = fechanice($fechaegreso);
        $horaegreso = $data['horaegreso'];
        $diagnosticoegreso = $data['diagnosticoegreso'];
        $codigoegreso = $data['codigoegreso'];
        $tuvocirugia = $data['tuvocirugia'];
        $cirugiaegreso = $data['cirugiaegreso'];
        $condicionegreso = $data['condicionegreso'];
        $observacionesegreso = $data['observacionesegreso'];
        $medicoegreso = $data['medicoegreso'];
        $enfermeraegreso = $data['enfermeraegreso'];
        $habitacion = $data['habitacion'];

        echo <<<ESTOOO
            
            <div align="center" class="tituloverde">Modificar Hoja de <b>$nombre1 $nombre2 $apellido1 $apellido2</b></div>
            <div align='center'><a href='./index.php?acc=exp&pid=$pid' class='enlace'>VER EXPEDIENTE</a> - <a href='./index.php?acc=vIngresoEgreso&pid=$pid' class='enlace'>HOJAS DE INGRESO-EGRESO</a></div><br />

            <form action="index.php?acc=modHojaIngreso" method="post" name="addapunte" id="modHojaForm">
            Fecha de ingreso: <input id='fecha' name='fecha' type='text' size='9' onclick='scwShow(this,event);' value="$fecha" readonly/> Hora de ingreso: <input type="text" id="hora" name="hora" size="10" value="$hora"> Habitación: 
            <select id="habitacion" name="habitacion">
        ESTOOO;
                        
        for($i=301;$i<=309;$i++){

            if($i == $habitacion){
                echo "<option value='$i' selected>$i</option>";
            }else{
                echo "<option value='$i'>$i</option>";
            }
        }


        $formulario = <<<FORMU

            </select><br /><br />

            Familiar responsable: <input type="text" id="familiar" name="familiar" value="$familiar"> 

            Médico a cargo: 
        FORMU;
        echo $formulario;

        /* $getmedicos = "select login from medicos where login != 'Drortiz' and login != 'jumanzor' and login != 'jportillo' and cat !='Enfermera' order by login asc";
        $getmedicos2 = mysqli_query($conx,$getmedicos); */

        echo "<select name='medico' id='medico'>";

        while($data = mysqli_fetch_array($getmedicos2)){
            echo "<option value=''></option>";
            $loginmedico = $data['login'];
            if($loginmedico == $medico) {
                echo "<option value='".$loginmedico."' selected>".$loginmedico."</option>";
            } else {
                echo "<option value='".$loginmedico."'>".$loginmedico."</option>";
            }
        } // del while

        echo "</select> <br /><br />";

        $formulario = <<<FORMU
            <br />

            Tipo de servicio: 

            FORMU;
        echo $formulario;


        $opcintentobajar = array();
        $opcintentobajar[0] = "Particular Estandar";
        $opcintentobajar[1] = "Particular Economico";
        $opcintentobajar[2] = "Seguro Medico";

        $mostrarintentobajar = "<select name='tipodeservicio' id='tipodeservicio' onchange='doseguro();'>";
        for($i=0;$i<3;$i++){

            if($tipodeservicio == $opcintentobajar[$i]){
                $mostrarintentobajar = $mostrarintentobajar."<option value='".$opcintentobajar[$i]."' selected>".$opcintentobajar[$i]."</option>";
            } else {
                $mostrarintentobajar = $mostrarintentobajar."<option value='".$opcintentobajar[$i]."'>".$opcintentobajar[$i]."</option>";
            }
        } // del for

        $mostrarintentobajar = $mostrarintentobajar."</select><br>";

    // -----------------------------------------------------

        echo $mostrarintentobajar;


        $formulario = <<<FORMU
            <div id="segurodiv" style="display:none;">
            Compañía de seguro: 

        FORMU;
        echo $formulario;


        $opcintentobajar = array();
        $opcintentobajar[0] = "";
        $opcintentobajar[1] = "PALIG";
        $opcintentobajar[2] = "ACSA";
        $opcintentobajar[3] = "ASESUISA";
        $opcintentobajar[4] = "MI RED";
        $opcintentobajar[5] = "SEGUROS AZUL";
        $opcintentobajar[6] = "ASSA";
        $opcintentobajar[7] = "ASSISASA";

        $mostrarintentobajar = "<select name='seguro' id='seguro'>";
        for($i=0;$i<8;$i++){
            if($seguro == $opcintentobajar[$i]) {
                $mostrarintentobajar = $mostrarintentobajar."<option value='".$opcintentobajar[$i]."' selected>".$opcintentobajar[$i]."</option>";
            } else {
                $mostrarintentobajar = $mostrarintentobajar."<option value='".$opcintentobajar[$i]."'>".$opcintentobajar[$i]."</option>";
            }
        } // del for

        $mostrarintentobajar = $mostrarintentobajar."</select> Número de póliza: <input type='text' id='poliza' name='poliza' value='$poliza'>";

    // -----------------------------------------------------

        echo $mostrarintentobajar;



        $formulario = <<<FORMU

            </div>



            <br><br>
            Diagnóstico de ingreso:<br />
            <textarea name="diagnostico" id="diagnostico" rows="2" cols="70">$diagnostico</textarea><br /><br />


            Cirugía programada: 
            <select id="cirugiaprogramada" name="cirugiaprogramada" onchange='docirugia();'>
        FORMU;
        echo $formulario;

        if($cirugiaprogramada == "SI"){
            echo "<option value='SI' selected>SI</option>";
            echo "<option value='NO'>NO</option>";
        }else{
            echo "<option value='SI'>SI</option>";
            echo "<option value='NO' selected>NO</option>";
        }



        $formulario = <<<FORMU
            </select>
            <br>
            <div id="cirugiadiv" style="display:none;">
            Tipo de cirugía: <select name="tipodecirugia" id="tipodecirugia">
            <option value=''></option>
        FORMU;
        echo $formulario;





        /* $getmedicos = "select nombre from listadocirugias order by nombre asc";
        $getmedicos2 = mysqli_query($conx,$getmedicos); */

        while($data = mysqli_fetch_array($getCirugias)){
            $loginmedico = $data['nombre'];
            if($loginmedico == $tipodecirugia){
                echo "<option value='".$loginmedico."' selected>".$loginmedico."</option>";
            }else{
                echo "<option value='".$loginmedico."'>".$loginmedico."</option>";
            }
        } // del while

        echo "</select> Anestesiólogo: ";

        /* $getmedicos = "select login from medicos where login != 'Drortiz' and login != 'jumanzor' and login != 'jportillo' and cat = 'Anestesista' and cat !='Enfermera' order by login asc";
        $getmedicos2 = mysqli_query($conx,$getmedicos); */

        echo "<select name='anestesiologo' id='anestesiologo'>";

        while($data = mysqli_fetch_array($getMedicosAnestesista)){
            $loginmedico = $data['login'];
            if($loginmedico == $anestesiologo){
                echo "<option value='".$loginmedico."' selected>".$loginmedico."</option>";
            }else{
                echo "<option value='".$loginmedico."'>".$loginmedico."</option>";
            }
        } // del while

        echo "</select>"; 

        echo "</div>";



        echo "<br /><br />";


        $formulario = <<<FORMU

            <hr />

            Fecha de egreso: <input id='fechaegreso' name='fechaegreso' type='text' size='9' onclick='scwShow(this,event);' value="$fechaegreso" readonly/> Hora de egreso: <input type="text" id="horaegreso" name="horaegreso" value="$horaegreso" size="10"> 
            <br /><br />

            Diagnóstico de egreso:<br />
            <textarea name="diagnosticoegreso" id="diagnosticoegreso" rows="2" cols="70">$diagnosticoegreso</textarea><br />
            Código: <input type="text" id="codigoegreso" name="codigoegreso" value="$codigoegreso" size="10">
            <br /><br />

            Tuvo cirugía: 
            <select id="tuvocirugia" name="tuvocirugia">
            echo "<option value=''></option>";
        FORMU;
        echo $formulario;

        if($tuvocirugia == "SI"){
            echo "<option value='SI' selected>SI</option>";
            echo "<option value='NO'>NO</option>";
        } else {
            echo "<option value='SI'>SI</option>";
            echo "<option value='NO' selected>NO</option>";
        }



        $formulario = <<<FORMU
            </select> Tipo de cirugía: <input type="text" id="cirugiaegreso" name="cirugiaegreso" value="$cirugiaegreso" size="40">
            <br><br>

            Condición al momento del alta: 

        FORMU;
        echo $formulario;


        $opcintentobajar = array();
        $opcintentobajar[0] = "";
        $opcintentobajar[1] = "ESTABLE";
        $opcintentobajar[2] = "INESTABLE";
        $opcintentobajar[3] = "CURADO";
        $opcintentobajar[4] = "DEFUNCION";
        $opcintentobajar[5] = "OTRA";

        $mostrarintentobajar = "<select name='condicionegreso' id='condicionegreso'>";
        for($i=0;$i<6;$i++){

            if($condicionegreso == $opcintentobajar[$i]){
                $mostrarintentobajar = $mostrarintentobajar."<option value='".$opcintentobajar[$i]."' selected>".$opcintentobajar[$i]."</option>";
            }else{
                $mostrarintentobajar = $mostrarintentobajar."<option value='".$opcintentobajar[$i]."'>".$opcintentobajar[$i]."</option>";
            }
        } // del for

        $mostrarintentobajar = $mostrarintentobajar."</select><br><br>";

    // -----------------------------------------------------

        echo $mostrarintentobajar;



        $formulario = <<<FORMU

            <br>
            Observación:
            <br> <textarea name="observacionesegreso" id="observacionesegreso" rows="2" cols="70">$observacionesegreso</textarea>
            <br>

            Nombre del médico que autoriza el alta: 
        FORMU;
        echo $formulario;

        /* $getmedicos = "select login from medicos where login != 'Drortiz' and login != 'jumanzor' and login != 'jportillo' and cat != 'Anestesista' and cat !='Enfermera' order by login asc";
        $getmedicos2 = mysqli_query($conx,$getmedicos); */

        echo "<select name='medicoegreso' id='medicoegreso'>";
        echo "<option value=''></option>";
        while($data = mysqli_fetch_array($getMedicosEgreso)){

            $loginmedico = $data['login'];
            if($loginmedico == $medicoegreso){
                echo "<option value='".$loginmedico."' selected>".$loginmedico."</option>";
            } else {
                echo "<option value='".$loginmedico."'>".$loginmedico."</option>";
            }

        } // del while

        echo "</select> Enfermería responsable: ";

        /* $getmedicos = "select login from medicos where login != 'Drortiz' and login != 'jumanzor' and login != 'jportillo' and cat != 'Anestesista' and cat ='Enfermera' order by login asc";
        $getmedicos2 = mysqli_query($conx,$getmedicos); */

        echo "<select name='enfermeraegreso' id='enfermeraegreso'>";
        echo "<option value=''></option>";
        while($data = mysqli_fetch_array($getEnfermeras)){

            $loginmedico = $data['login'];
            if($loginmedico == $enfermeraegreso){
                echo "<option value='".$loginmedico."' selected>".$loginmedico."</option>";
            }else{
                echo "<option value='".$loginmedico."'>".$loginmedico."</option>";
            }

        } // del while

        echo "</select>";

        $formulario = <<<FORMU
            <br /><br/>
            <input type='hidden' name='id' id='id' value='$id'> 
            <input type="submit" value="Modificar" name="modboton" id="modboton" class="botonazul">

            </form>


            <div id="moddiv" style="color:#ffffff;"></div> <br />
            <div id="error_div"></div>
                
        FORMU;
        echo $formulario;


    }// del while


} // del if($resdatos

//disconnectx($conx);



// -------------------------------------------------------------------------------------
}

?>
            
      </div><!-- end of right content-->                  
   
    <div class="clear"></div>
    
    </div> <!--end of main content-->
	
    
    

</div> <!--end of main container-->

<script>
    doseguro();
    docirugia();
    $('input').attr('autocomplete','off');
</script>


</body>
</html>



