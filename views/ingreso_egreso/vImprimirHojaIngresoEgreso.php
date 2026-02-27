<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Imprimir Control Subsecuente</title>

<style type="text/css">
    body {
        font-family:Arial, Helvetica, sans-serif;
        font-size:14px;
        color: #000000;
    }

    .recuadrogris {
        width:700px;
    }
</style>

<script>
    function imprime() {
        //desaparece el boton
        document.getElementById("btnImprimir").style.display='none';
        //se imprime la pagina
        window.print();
        //reaparece el boton
        document.getElementById("btnImprimir").style.display='inline';
    }
</script>

</head>
<body>

<?php
    require_once('../../controllers/functions.php');
    require_once('../../models/conexion-latin1.php');
    require_once('../../models/ingreso_egreso/mIngresoEgreso.php');
    $obj = new Ingreso_Egreso();
    
    if(array_key_exists('id',$_GET) && $_GET['id']!="") {
        $id = $_GET['id'];
        $id = (int)($id);

        $pid_pte = $_GET['pid'];
        $pid_pte = (int)($pid_pte);

        $resultado4 = $obj->ObtenerHojaIngresoEgreso($conx, $id);
        $resinfo = $obj->ObtenerCantHojaIngresoEgreso($conx, $id);

        $resultado5 = $obj->ObtenerPesoAltura($conx, $pid_pte);
        $infocant = $obj->ObtenerCantPesoAltura($conx, $pid_pte);

        if($infocant == 0){
            echo "Para imprimir la Hoja Ingreso-Egreso, primero debe agregar los datos relacionados al Peso y Altura del Paciente.";
        }else{
            if($resinfo == 0) {
                echo "No existe esta hoja";
            } else {
                while($datos = $resultado4->fetch_array()){
                    $pid = $datos['pid'];
    
                    $infopaciente = $obj->ObtenerDatosPacienteID($conx, $pid);
    
                    while($patient = mysqli_fetch_array($infopaciente)){
                        $nombre1 = $patient['nombre1'];
                        $nombre2 = $patient['nombre2'];
                        $apellido1 = $patient['apellido1'];
                        $apellido2 = mb_convert_encoding($patient['apellido2'], 'UTF-8', 'ISO-8859-1');
                        $fechanac = $patient['fechanac'];
                        $numdoc = $patient['numdoc'];
                        $direccion = $patient['direccion'];
                        $departamento = $patient['departamento'];
                        $country = $patient['pais'];
                    } // del while patient

                    while ($weight = $resultado5->fetch_array()) {
                        $estatura = $weight['altura_cm3'];
                        $peso = $weight['peso_kg3'];
                        $imc = $weight['imc'];
                    }
    
                    $nombre_completo = $nombre1." ".$nombre2." ".$apellido1." ".$apellido2;
    
                    $edad = calcage($fechanac) . " años";
    
                    $fecha_nacimiento = fechanice($fechanac);
    
                    echo "<div align='center'><img src='../../assets/images/logo1b.png' width='250px' height='65px' border='0'></div>";
                    echo "<div align='center' style='font-size:15px;'><b>HOJA DE INGRESO-EGRESO</b></div><br /><br />";
    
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
                    $usuario = $datos['usuario'];
    
                    if($fechaegreso == "0000-00-00") {
                        $showfechaegreso = "";
                    } else {
                        $showfechaegreso = fechanice($fechaegreso);
                    }
    
                    if($medico != "") {
                        $showmedico = unresmas(mysqli_query($conx,"select concat(nombre,' ',apellido) from usuarios where login='$medico'"),0);
                    } else {
                        $showmedico = "";
                    }
    
                    if($medicoegreso != "") {
                        $showmedicoegreso = unresmas(mysqli_query($conx,"select concat(nombre,' ',apellido) from usuarios where login='$medicoegreso'"),0);
                    } else {
                        $showmedicoegreso = "";
                    }
    
                    if($anestesiologo != "") {
                        $showanestesiologo = unresmas(mysqli_query($conx,"select concat(nombre,' ',apellido) from usuarios where login='$anestesiologo'"),0);
                    }else{
                        $showanestesiologo = "";
                    }
    
                    if($enfermeraegreso != "") {
                        $showenfermeraegreso = unresmas(mysqli_query($conx,"select concat(nombre,' ',apellido) from usuarios where login='$enfermeraegreso'"),0);
                    }else{
                        $showenfermeraegreso = "";
                    }
    
                    if($seguro != ""){
                        $resultado1 = $obj->ObtenerNombreAseguradora($conx, $seguro);
                        while ($data = $resultado1->fetch_array()) {
                            $nom_aseguradora = $data['nombre_aseguradora'];
                        }
                    }else{
                        $nom_aseguradora = "";
                    }
    
                    $resultado2 = $obj->ObtenerNombreHabitacion($conx, $habitacion);
                    while ($data2 = $resultado2->fetch_array()) {
                        $nom_habitacion = $data2['numero'];
                    }
    
                    echo <<<IMP1
                        <div class='recuadrogris'>
                            <table style='width:650px;'>
                                <tr>
                                    <td><label style="font-size: 18px; font-weight: bold;">$nombre_completo</label></td>
                                    <td><label style="font-size: 18px; font-weight: bold;">$edad</label></td>
                                    <td><label style="font-size: 18px; font-weight: bold;">Exp. $pid</label></td>
                                </tr>
                            </table><br />
    
                            <table style='width:650px;'>
                                <tr>
                                    <td colspan="2"><b>Num de Documento: </b> $numdoc</td>
                                    <td><b>Fecha de Nacimiento: </b> $fecha_nacimiento</td>
                                </tr>
                                <tr>
                                    <td><b>Dirección: </b> $direccion</td>
                                    <td><b>Departamento: </b> $departamento</td>
                                    <td>
                                        <b>País: </b>
                    IMP1;
                                        profilecountry($country);
                    echo <<<IMP1
                                    </td>
                                </tr>
                                <tr>
                                    <td><b>Estatura: </b> $estatura cm</td>
                                    <td><b>Peso: </b> $peso kg</td>
                                    <td><b>IMC: </b> $imc</td>
                                </tr>
                            </table><br />
    
                            <b>Fecha de ingreso:</b> $showfecha  <b>Hora de ingreso:</b> $hora  <b>Habitación:</b> $nom_habitacion<br /><br />
                            <b>Familiar responsable:</b> $familiar
                            <b>Médico a cargo:</b> $showmedico <br /><br />
    
                            <b>Tipo de servicio:</b> $tipodeservicio<br>
    
                            <b>Compañía de seguro:</b> $nom_aseguradora &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; <b>Número de póliza:</b> $poliza<br><br>
    
                            <b>Diagnóstico de ingreso:</b><br />$diagnostico<br /><br />
    
                            <b>Cirugía programada:</b> $cirugiaprogramada<br>
    
                            <b>Tipo de cirugía:</b> $tipodecirugia &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
    
                            <b>Anestesiólogo:</b> $showanestesiologo<br /><br />
    
                            DATOS TOMADOS POR $usuario
    
                            <hr />
    
                            <b>Fecha de egreso: </b> $showfechaegreso  &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<b>Hora de egreso: </b> $horaegreso <br /><br />
    
                            <b>Diagnóstico de egreso: </b>
                            <div style='width:650px;border: solid 1px;height:auto;'>$diagnosticoegreso</div>
                            <b>Código: </b> $codigoegreso<br /><br />
    
                            <b>Tuvo cirugía: </b> $tuvocirugia &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; <b>Tipo de cirugía: </b> $cirugiaegreso<br><br>
    
                            <b>Condición al momento del alta: </b>
                            $condicionegreso<br>
                            <b>Observación:</b>
                            <div style='width:650px;border: solid 1px;height:auto;'>$observacionesegreso</div>
                            <br><br><br>
    
                            <table>
                                <tr>
                                    <td align="center">________________________________</td>
                                    <td align="center">___________________</td>
                                    <td align="center">________________________</td>
                                </tr>
    
                                <tr>
                                    <td width="275" align="center">
                                        <b>Nombre de médico que autoriza el alta</b> 
                                    </td>
                                    <td width="175" align="center">
                                        FIRMA Y SELLO
                                    </td>
                                    <td width="250" align="center">
                                        <b>Enfermería responsable</b> 
                                    </td>
                                </tr>
                            </table>
                        </div>
                    IMP1;
    
                    $IMPRESION = <<<IMPRESION
                    <br>
                    <br>
                    <div align="center">
                    <input type="button" name="btnImprimir" id="btnImprimir" value="Imprimir" onclick="imprime()">
                    </div>
                    IMPRESION;
                    echo $IMPRESION;
                } // del while
            }
        }
    }
?>

</body>
</html>