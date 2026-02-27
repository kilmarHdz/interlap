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
    require_once(__DIR__ . '/../../../controllers/functions.php');
    require_once(__DIR__ . '/../../../models/conexion-latin1.php');
    

    if(array_key_exists('id',$_GET) && $_GET['id']!="") {

        $id = $_GET['id'];
        $id = (int)($id);

        $info = mysqli_query($conx,"select * from ingresoegreso where id='$id'");
        $resinfo = mysqli_num_rows($info);


        if($resinfo == 0) {

            echo "No existe esta hoja";

        } else {
            while($datos = mysqli_fetch_array($info)){

                $pid = $datos['pid'];

                $infopaciente = mysqli_query($conx,"select nombre1,nombre2,apellido1,apellido2 from pacientes where pid='$pid'");

                while($patient = mysqli_fetch_array($infopaciente)){
                    $nombre1 = mb_convert_encoding($patient['nombre1'], 'UTF-8', 'ISO-8859-1');
                    $nombre2 = mb_convert_encoding($patient['nombre2'], 'UTF-8', 'ISO-8859-1');
                    $apellido1 = mb_convert_encoding($patient['apellido1'], 'UTF-8', 'ISO-8859-1');
                    $apellido2 = mb_convert_encoding($patient['apellido2'], 'UTF-8', 'ISO-8859-1');
                } // del while patient

                $url = "http://localhost:8080/MVC-INTERLAP/";
                echo "<div align='center'><img src='".$url."assets/images/logomini.jpg' border='0'></div>";
                echo "<div align='center' style='font-size:15px;'>HOJA DE INGRESO-EGRESO DE <b>".$nombre1." ".$nombre2." ".$apellido1." ".$apellido2."</b></div><br /><br />";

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

                echo "<div class='recuadrogris'>";

                echo <<<IMP1

                <b>Fecha de ingreso:</b> $showfecha  <b>Hora de ingreso:</b> $hora  <b>Habitación:</b> $habitacion<br /><br />

                <b>Familiar responsable:</b> $familiar

                <b>Médico a cargo:</b> $showmedico <br /><br />


                <b>Tipo de servicio:</b> $tipodeservicio<br>

                <b>Compañía de seguro:</b> $seguro &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; <b>Número de póliza:</b> $poliza
                <br><br>


                <b>Diagnóstico de ingreso:</b><br />
                $diagnostico<br /><br />


                <b>Cirugía programada:</b> $cirugiaprogramada
                <br>

                <b>Tipo de cirugía:</b> $tipodecirugia &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;

                <b>Anestesiólogo:</b> $showanestesiologo<br /><br />

                DATOS TOMADOS POR $usuario

                <hr />

                <b>Fecha de egreso:</b>  &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<b>Hora de egreso:</b> <br /><br />

                <b>Diagnóstico de egreso:</b>
                <div style='width:650px;border: solid 1px;height:30px;'></div>
                <b>Código:</b> 
                <br /><br />

                <b>Tuvo cirugía:</b> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; <b>Tipo de cirugía:</b>  
                <br><br>

                <b>Condición al momento del alta: </b>
                $condicionegreso
                <br>
                <b>Observación:</b>
                <div style='width:650px;border: solid 1px;height:70px;'></div>
                <br>
                <br><br>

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



                

                IMP1;

                echo "</div>";


                $IMPRESION = <<<IMPRESION
                <br>
                <br>
                <div align="center">
                <input type="button" name="btnImprimir" id="btnImprimir" value="Imprimir" onclick="imprime()">
                </div>
                IMPRESION;
                echo $IMPRESION;
            } // del while
        } // del if($resinfo
    } // del if(array_key_exists
?>

</body>
</html>
