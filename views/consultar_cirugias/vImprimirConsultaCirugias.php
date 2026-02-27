<?php
    session_start();
    if (!isset($_SESSION['vsUser']) || empty($_SESSION['vsUser'])) {
        // header("Location: index.php?acc=vlogin");
        echo "<script>top.location.replace('../../index.php?acc=vlogin');</script>";
        exit;
    }
?>
<?php

    require_once(__DIR__."/../../models/conexion-latin1.php");

    require_once(__DIR__."/../../controllers/functions.php");



    if(array_key_exists('cirujano', $_POST)){

        $cirujano = trim($_POST['cirujano']);

        $desde = trim($_POST['desde']);

        $hasta = trim($_POST['hasta']);



        $desdexls = fechanice($desde);

        $hastaxls = fechanice($hasta);



        header("Content-type: application/vnd.ms-excel");

        header("Content-Disposition: attachment; filename=CIRUJANOS_".$desdexls."_".$hastaxls.".xls");



        echo <<<ARRIBA

            <!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">

            <html xmlns="http://www.w3.org/1999/xhtml">

            <head>

            <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />



            <style type="text/css">

                .tab {

                    background-color:#FFFFFF;

                    color:#000000;

                }

                .tab1 {

                    background-color:#c0c0c0;

                    color:#000000;

                }



                body{

                    font-size:14px;

                    font-family:arial;

                }

                .mensajeerror{width:350px;clear:both;background:url(../images/error.png) no-repeat left #fce9e9;

                border:1px #eac7c7 solid;padding:20px 20px 15px 60px;font-size:13px;}



                .botonazul{

                    height:34px; font-weight:bold; background:url(../img/button.gif) repeat-x 0 0; border:none;color:#FFFFFF; text-shadow:1px 1px #45add8;vertical-align:middle;border-radius: 10px;

                }



                .textoazul{

                    color:#0387d1;

                }



                .establa{

                    border: solid 1px #0387d1;

                    padding: 1px 1px 1px 1px;

                }

                .tablefixedd {

                    table-layout:fixed;

                    overflow:hidden;

                }



                .viewinfo {

                    overflow: hidden;

                    word-wrap: break-word;

                }



                .tituloverde{

                    color:#a4bf40; font-size:18px;

                }



                .titulorojo{

                    color:#990000;

                }

                .recuadrogris {

                    background-color:#f6f9ca;

                    border: solid 1px #95cc0e;

                    padding:5px 5px 5px 5px;



                }



                a{

                    color:#256c89;

                }



            </style>



            </head>

            <body>

        ARRIBA;



        // Campos obligatorios

        if($desde == ""){

            echo "<div class='mensajeerror'>Fecha de inicio es obligatoria</div>";

            exit();

        }



        if($hasta == ""){

            echo "<div class='mensajeerror'>Fecha de finalizacion es obligatoria</div>";

            exit();

        }



        if($desde > $hasta){

            echo "<div class='mensajeerror'>Fecha DESDE no puede ser mayor que fecha HASTA</div>";

            exit();

        }



        if($cirujano == ""){

            $quienes = "TODOS";

            $condicion = "";



            $consulta = mysqli_query($conx, "(SELECT pid, fechacirugia, tipodecirugia, cirujanoprincipal, tipopersona, paciente FROM cirugias WHERE (fechacirugia between '$desde' and '$hasta') $condicion) UNION (SELECT pid, fechacirugia, tipodecirugia, cirujanoprincipal, tipopersona, paciente FROM programacion WHERE (fechacirugia between '$desde' and '$hasta') $condicion) ORDER BY fechacirugia ASC");

        }else{

            $quienes = $cirujano;

            $condicion = "and cirujanoprincipal='$cirujano'";



            $consulta = mysqli_query($conx, "(SELECT pid, fechacirugia, tipodecirugia, cirujanoprincipal, tipopersona, paciente FROM cirugias WHERE (fechacirugia between '$desde' and '$hasta') $condicion) UNION (SELECT pid, fechacirugia, tipodecirugia, cirujanoprincipal, tipopersona, paciente FROM programacion WHERE (fechacirugia between '$desde' and '$hasta') $condicion) ORDER BY fechacirugia ASC");

        }



        $mostrarfechadesde = fechanice($desde);

        $mostrarfechahasta = fechanice($hasta);



        $resconsulta = mysqli_num_rows($consulta);



        if($resconsulta < 1){

            echo "<b>No hay resultados para este criterio</b>";

        }else{

            function is_odd($number) {

                return $number & 1;

            }



            if($quienes != "TODOS"){

                $cirujano_nom = unresmas(mysqli_query($conx,"select nombre from medicos where login = '$quienes'"),0);

            }else{

                $cirujano_nom = "TODOS";

            }



            echo <<<CRITERIO

                <div align="center">

                    <span style="color:#990000"><b>CRITERIO DE BÚSQUEDA</b></span><br />

                    <span class="textoazul"><b>Cirujano:</b></span> $cirujano_nom - <span class="textoazul"><b>Período:</b></span> $mostrarfechadesde <b>Hasta</b> $mostrarfechahasta<br /><br />

                </div>

                <div style="color:#990000" align="center"><b>MOSTRANDO $resconsulta RESULTADOS</b></div><br />

            CRITERIO;





            echo <<<ENCABEZADO

                <table cellpadding="0" cellspacing="0" class="tablefixedd viewinfo" width="1040">

                    <tr>

                        <td width="40"><div align="center" class="textoazul"><b>No.</b></div></td>

                        <td width="100"><div align="center" class="textoazul"><b>Fecha</b></div></td>

                        <td width="250"><div align="center" class="textoazul"><b>Cliente</b></div></td>

                        <td width="100"><div align="center" class="textoazul"><b></b></div></td>

                        <td width="250"><div align="center" class="textoazul"><b>Cirugía</b></div></td>

                        <td width="200"><div align="center" class="textoazul"><b>Cirujano</b></div></td>

                    </tr>

            ENCABEZADO;



            $contador = 1;

            while($data = mysqli_fetch_array($consulta)){

                $estepid = $data['pid'];

                $estafecha = fechanice($data['fechacirugia']);

                $estacirugia = $data['tipodecirugia'];

                $estecirujano = $data['cirujanoprincipal'];

                $estetipo = $data['tipopersona'];

                $estepaciente = $data['paciente'];



                if($estetipo == "p"){

                    $nombrepaciente = unresmas(mysqli_query($conx,"select concat_ws(' ',  NULLIF(nombre1, ''),  NULLIF(nombre2, ''),  NULLIF(apellido1, ''),  NULLIF(apellido2, '')) as nombreclientee from pacientes where pid='$estepid'"),0);

                    $mostrartipo = "Paciente";

                }else{

                    $nombrepaciente = $estepaciente;

                    $mostrartipo = "No Paciente";

                }



                $estasubcat = unresmas(mysqli_query($conx,"select subcat from subcat where id in (select subcat from listadocirugias where nombre='$estacirugia')"),0);



                $nombre_cirujano = unresmas(mysqli_query($conx,"select nombre from medicos where login = '$estecirujano'"),0);



                echo <<<ESTALINEA

                    <tr>

                        <td align="center">$contador</td>

                        <td class="establa" align="center">$estafecha</td>

                        <td class="establa" align="center">$nombrepaciente</td>

                        <td class="establa"><span style='color: #990000;'>$mostrartipo</span></td>

                        <td class="establa">$estacirugia</td>

                        <td class="establa" align="center">Dr. $nombre_cirujano</td>

                    </tr>

                ESTALINEA;



                $contador++;

            }



            echo "</table>";

        }

        exit();



        echo <<<ABAJO

                </body>

            </html>

        ABAJO;

    }else{
        echo "<script>top.location.replace('../../index.php?acc=vlogin');</script>";
    }

?>