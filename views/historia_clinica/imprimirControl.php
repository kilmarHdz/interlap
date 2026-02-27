<?php
    session_start();
    if (!isset($_SESSION['vsUser']) || empty($_SESSION['vsUser'])) {
        // header("Location: index.php?acc=vlogin");
        echo "<script>top.location.replace('../../index.php?acc=vlogin');</script>";
        exit;
    }
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Imprimir consulta consecuente e interconsulta</title>

    <link rel="stylesheet" type="text/css" href="../../assets/css/historia_clinica/imprimirHxClinica.css"/>
    <link rel="stylesheet" href="../../assets/css/historia_clinica/impHxClinica.css">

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
        date_default_timezone_set("America/El_Salvador");
        $idControl = $_GET['id'];
        $idControl = (int)($idControl);
        $hoy = date("Y-m-d");

        require_once(__DIR__ . '/../../controllers/functions.php');
        require_once(__DIR__ . '/../../models/conexion-latin1.php');
        require_once(__DIR__ . '/../../models/historia_clinica/mHistoriaClinica.php');

        $historiaClinica = new historiaClinica();
        $evolucionInterconsulta = new evolucionInterconsulta();

        $infoControl = $evolucionInterconsulta->obtenerControlesXIId($conx, $idControl);
        $resinfodelcontrol = $evolucionInterconsulta->obtenerFilaControlesXIId($conx, $idControl);

        while($datosControl = $infoControl->fetch_array()) {
            $id = $datosControl['id'];
            $pid = $datosControl['pid'];
            $fecha = $datosControl['fecha'];
            $esteuser = $datosControl['usuario'];
            $evolucion = $datosControl['evolucion'];
            $fuga = $datosControl['fuga'];
            $trombosis = $datosControl['trombosis'];
            $seroma = $datosControl['seroma'];
            $otro = $datosControl['otro'];
            $otrocual = $datosControl['otrocual'];
            $descripcion = $datosControl['descripcion'];
            $pa = $datosControl['pa'];
            $pulso = $datosControl['pulso'];
            $fr = $datosControl['fr'];
            $t = $datosControl['t'];
            $estatura = $datosControl['estatura'];
            $pesoahorita = $datosControl['pesoahorita'];
            $plan = $datosControl['plan'];
            $requiereCirugia = $datosControl['cirugia_programada'];
            $tipoCirugia = $datosControl['tipo_cirugia'];
            $proximacita = $datosControl['proximacita'];
            $observaciones = $datosControl['observaciones'];
            $complementoexamenfisico = $datosControl['complementoexamenfisico'];
            $diagnostico_control = $datosControl['diagnostico'];
            $otros_diagnosticos = $datosControl['otros_diagnosticos'];
            $tipoControl  = $datosControl['tipo_control'];
            $idHx = $datosControl['id_primeraciru'];
            $fechaa = $datosControl['fecha'];
            $horaa = $datosControl['hora'];
        }

        //Asignar el titulo por tipo de control
        if($tipoControl = "subsecuente") {
            $titulo = "Hoja de Consulta Subsecuente";
        }

        //obtener datos de consulta por primera vez
        $listadoHxClinica = $historiaClinica->obtenerDatosHistoriaClinica($conx, $idHx);

        while($datosHx = $listadoHxClinica->fetch_array()) {
            $idHxClinica = $datosHx['id'];
            $estafecha = $datosHx['fecha'];
            $consultaPor = $datosHx['consulta_por'];
            $diagnosticoHx = $datosHx['complementodiagnostico1a'];
            $diagnostico_principalHx = $datosHx['diagnostico_principal'];
            $cirugia_programada = $datosHx['cirugia_programada'];
            $tipo_cirugia = $datosHx['tipo_cirugia'];
            $proximacita = $datosHx['proximacita'];
        }

        $resNombreUsuario = $evolucionInterconsulta->obtenerNombreUsuario($conx, $esteuser);

        while($datosNombreUsuario = $resNombreUsuario->fetch_array()) {
            $nombre = $datosNombreUsuario['nombre'];
            $apellido = $datosNombreUsuario['apellido'];
            $mostrarusuario = $nombre." ".$apellido;
        }

        $pacienteExistencia = $evolucionInterconsulta->obtenerDatosPaciente($conx, $pid);

        while($datosPaciente = $pacienteExistencia->fetch_array()) {
            $nombre1 = $datosPaciente['nombre1'];
            $nombre2 = $datosPaciente['nombre2'];
            $apellido1 = $datosPaciente['apellido1'];
            $apellido2 = $datosPaciente['apellido2'];
            $fechanac = $datosPaciente['fechanac'];
            $sistemanum = $datosPaciente['sistemanum'];
            $estaturacm0 = $datosPaciente['estaturacm0'];
            $pesoactuallbs0 = $datosPaciente['pesoactuallbs0'];
            $estaturapies = $datosPaciente['estaturapies'];
            $estaturapulgadas = $datosPaciente['estaturapulgadas'];
            $pesoactuallbs = $datosPaciente['pesoactuallbs'];
            $estaturacm = $datosPaciente['estaturacm'];
            $pesoactualkg = $datosPaciente['pesoactualkg'];
            $pesoideal = $datosPaciente['pesoideal'];
            $porcentajedegrasa = $datosPaciente['porcentajedegrasa'];
            $nuevocuestionarioid = $datosPaciente['nuevocuestionarioid'];
        }

        $edad = calcage($fechanac);

        if($edad == 0) {
            $mostraredad = "Menos de 1 año";
        } else {
            if($edad < 0) {
                $mostraredad = "No def.";
            }else {
                $mostraredad = $edad." Años";
            }
        }

        if($estatura == "") {
            $estatura = 1;
        }

        if($pesoahorita == "") {
            $peso = 1;
        }

        if($sistemanum == "sistnum0") {
            $estatm = $estaturacm0/100;
            $estatcuad = $estatm * $estatm;
            $pesoact = $pesoactuallbs0/(2.2);
            $imcc = $pesoact/$estatcuad;
            $imcc = number_format($imcc, 1, '.', '');
            $pesoinicial = $pesoactuallbs0;
        } // del if sistemanum


        if($sistemanum == "sistnum1") {
            $cuantaspulgadas = $estaturapies*12;
            $alturatotal = $cuantaspulgadas + $estaturapulgadas;
            $estaturacuad = $alturatotal * $alturatotal;
            $imcc = $pesoactuallbs/$estaturacuad*703;
            $imcc = number_format($imcc, 1, '.', '');
            $pesoinicial = $pesoactuallbs;
        } // del if sistemanum

        if($sistemanum == "sistnum2") {
            $estatm = $estaturacm/100;
            $estatcuad = $estatm * $estatm;
            $imcc = $pesoactualkg/$estatcuad;
            $imcc = number_format($imcc, 1, '.', '');
            $pesoinicial = $pesoactualkg/(2.2);
            $pesoinicial = number_format($pesoinicial, 1, '.', '');
        } // del if sistemanum

        echo "<div align='center'><img src='../../assets/images/logo_cargos.png' width='290px' height='80px' border='0'></div><br />";
        echo "<div align='center' style='font-size:15px;'>".$titulo."<b></b></div>";
        echo "<div align='center'><b>".$nombre1." ".$nombre2." ".$apellido1." ".$apellido2."</b></div>";

        echo "<div class='contenedor'>";
            echo "<div align='center' style='color:#000;'>Creada el ".fechaok($estafecha)." por <b>".$mostrarusuario." (".$esteuser.")</b></div><br />";
            echo "<div class='recuadrogris'>";

                echo "<div class='textoazul'><b>Fecha de creación</b></div>";

                echo fechanice($fechaa)." $horaa";

            echo "</div><br />";
            echo "<div class='recuadrogris'>";

                echo "<div class='textoazul'><b>Consulta por 1a vez</b></div>";

                echo "Cx: ".$consultaPor.", ".fechaok($estafecha);

            echo "</div><br />";



            echo "<div class='recuadrogris'>";

                echo "<div class='textoazul'><b>Cirugías</b></div>";

                $infoCirugias = $evolucionInterconsulta->obtenerCirugiasPaciente($conx, $pid, $hoy);

                while($datosInfoCirugias = $infoCirugias->fetch_array()) {

                    $fechacirugia = $datosInfoCirugias['fechacirugia'];

                    $fechabuena = fechaok($fechacirugia);



                    $desde = $datosInfoCirugias['desde'];

                    $hasta = $datosInfoCirugias['hasta'];



                    $tipodecirugia = $datosInfoCirugias['tipodecirugia'];

                    $cirujanoprincipal = $datosInfoCirugias['cirujanoprincipal'];

                    $primerayudante = $datosInfoCirugias['primerayudante'];

                    $segundoayudante = $datosInfoCirugias['segundoayudante'];

                    $anestesiologo = $datosInfoCirugias['anestesiologo'];

                    $enfermera = $datosInfoCirugias['enfermera'];

                    $hospital = $datosInfoCirugias['hospital'];



                    $nombreCirujano = unresmas($evolucionInterconsulta->obtenerNombreCirujano($conx, $cirujanoprincipal), 0);



                    if($primerayudante != "") {

                        $nombrePrimer = unresmas($evolucionInterconsulta->obtenerNombreMedico($conx, $primerayudante), 0);

                    } else {

                        $nombrePrimer = "";

                    }



                    if($segundoayudante != "") {

                        $nombreSegundo = unresmas($evolucionInterconsulta->obtenerNombreMedico($conx, $segundoayudante), 0);

                    } else {

                        $nombreSegundo = "";

                    }



                    if($anestesiologo != "") {

                        $nombreAnestesiologo = unresmas($evolucionInterconsulta->obtenerNombreMedico($conx, $anestesiologo), 0);

                    } else {

                        $nombreAnestesiologo = "";

                    }



                    if($enfermera != "") {

                        $nombreEnfermera = unresmas($evolucionInterconsulta->obtenerNombreMedico($conx, $enfermera), 0);

                    } else {

                        $nombreEnfermera = "";

                    }



                    echo <<<INFODELACIRUGIA

                    <div class="recuadro">

                        <b>Fecha de la Cirugía:</b> $fechabuena <b>Tipo de Cirugía:</b> $tipodecirugia<br />

                        <b>Cirujano principal:</b> $nombreCirujano</b>

                    </div><br />

                    INFODELACIRUGIA;

                }

            echo "</div><br />";



            echo "<div class='recuadrogris'>";

                echo "<span class='textoazul'><b>Evolución Clínica</b></span> <br />";

                echo $evolucion;

            echo "</div><br />";



            echo "<div class='recuadrogris'>";

                echo "<div class='textoazul'><b>Exámen Físico Actual</b></div>";



                echo <<<ESTO

                <b>PA </b> <span style='color:#990000;'>$pa</span> mmHg -  <b>Pulso </b> <span style='color:#990000;'>$pulso</span> min - <b>FR </b> <span style='color:#990000;'>$fr</span> min - <b>T </b> <span style='color:#990000;'>$t</span> ºC<br /><br />

                ESTO;



                if($pesoahorita == 0 || $pesoahorita == "") {

                    $perdidadepeso = "";

                }else{

                    $perdidadepeso = $pesoinicial - $pesoahorita;

                }

                $estatm = $estatura/100;

                $estatcuad = $estatm * $estatm;

                $imc = (float)$pesoahorita/(2.2)/$estatcuad;

                $imc = number_format($imc, 1, '.', '');

                

                if($estatura == 1) {

                    $estatura = "";

                }



                echo "<b>Estatura: </b>".$estatura." Cms. - ";

                echo "<b>Peso: </b>".$pesoahorita." Lbs. - ";

                echo "<b>IMC:</b> ".$imc." kg/m2 <br />";

                //echo categoria($imc);

                /* echo "<b>Peso inicial:</b> $pesoinicial Lbs. - <b>Pérdida de peso:</b> $perdidadepeso Lbs."; */



                echo "<br />";

                echo $complementoexamenfisico;

            echo "</div><br />";



            //Diagnostico de la consulta por 1a vez

            echo "<div class='recuadrogris'>";

                echo "<div class='textoazul'><b>Diagnósticos previos</b></div>";

                echo $diagnostico_principalHx;

                $diagnosticosArray = explode(",", $diagnosticoHx);



                    echo "<ul>";

                        // Generar los elementos de la lista en HTML

                        foreach ($diagnosticosArray as $diagnosticosHx) {

                            

                            echo "<li>" . $diagnosticosHx . "</li>";

                        }

                    echo "</ul>";

            echo "</div><br />";



            //Diagnostico de control actual

            echo "<div class='recuadrogris'>";

                echo "<div class='textoazul'><b>Agregar diagnóstico</b></div>";

                echo $diagnostico_control;

            echo "</div><br />";



            echo "<div class='recuadrogris'>";

                echo "<div class='textoazul'><b>Otros diagnósticos agregados</b> <span style='color:#000;'>";

                    $diagnosticosArray2 = explode(",", $otros_diagnosticos);



                    echo "<ul>";

                        // Generar los elementos de la lista en HTML

                        foreach ($diagnosticosArray2 as $diagnosticosControl) {

                            

                            echo "<li>" . $diagnosticosControl . "</li>";

                        }

                    echo "</ul>";

                echo "</span></div>";

            echo "</div><br />";



            if($imc >= 18.5 && $imc <= 24.9 || $imc == 0) {



            } else {

                echo "<div class='recuadrogris'>";

                    echo "<div class='textoazul'><b>Otros diagnósticos</b></div>";

                    echo categoria($imc);

                echo "</div><br />";

            }



            echo "<div class='recuadrogris'>";

                echo "<span class='textoazul'><b>Plan Terapéutico</b></span> <br />";

                echo $plan;

            echo "</div><br />";



            echo "<div class='recuadrogris'>";

                echo '<div class="textoazul"><b>Requiere cirugía:</b></div>';

                echo ''.$requiereCirugia;

                echo '<br />';

                if($requiereCirugia == "SI") {

                    echo '<label><b>Tipo de cirugía:</b></label>';

                    echo '<br>';

                    echo '<span style="color:#000;">'.$tipoCirugia.'</span>';

                }

            echo "</div><br />";



            echo "<div class='recuadrogris'>";

                echo "<div class='textoazul'><b>Próxima Cita</b> <br /><span style='color:#000;'>".$proximacita."</span></div>";

            echo "</div><br />";

            echo "<div class='recuadrogris'>";
                echo "<span class='textoazul'><b>Observaciones (Adm)</b></span> <br />";
                echo $observaciones;
            echo "</div>";
        echo "</div><br /><br /><br />";

        echo "<div align='center'>";
            echo "_____________________________";
            echo "<br>";
            echo "Dr(a). ".$mostrarusuario;
        echo "</div><br />";

        $IMPRESION = <<<IMPRESION
            <div align="center">
                <input type="button" name="btnImprimir" id="btnImprimir" value="Imprimir" onclick="imprime()">
            </div>
        IMPRESION;

        echo $IMPRESION;
    ?>
</body>
</html>