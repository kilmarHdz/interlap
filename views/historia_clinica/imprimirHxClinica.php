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

    <title>Imprimir Historia Cx primera vez</title>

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

    <link rel="stylesheet" type="text/css" href="../../assets/css/historia_clinica/imprimirHxClinica.css"/>
    <link rel="stylesheet" href="../../assets/css/historia_clinica/impHxClinica.css">
</head>
<body>
    <?php
        $idHxClinica = $_GET['id'];
        $idHxClinica = (int)($idHxClinica);

        require_once(__DIR__ . '/../../controllers/functions.php');
        require_once(__DIR__ . '/../../models/conexion-latin1.php');
        require_once(__DIR__ . '/../../models/historia_clinica/mHistoriaClinica.php');

        $historiaClinica = new historiaClinica(); 

        $existePrimeraCiru = $historiaClinica->obtenerDatosHistoriaClinica($conx, $idHxClinica);
        $Respid = $historiaClinica->obtenerPidHistoriaClinica($conx, $idHxClinica);

        while($resultadoPid = $Respid->fetch_array()) {
            $pid = $resultadoPid['pid'];
        }

        $pexistencia = $historiaClinica->obtenerDatosPaciente($conx, $pid);

        while($datosPaciente = $pexistencia->fetch_array()) {
            $nombre1 = ($datosPaciente['nombre1']);
            $nombre2 = ($datosPaciente['nombre2']);
            $apellido1 = ($datosPaciente['apellido1']);
            $apellido2 = ($datosPaciente['apellido2']);
            $sexo = $datosPaciente['sexo'];
            $sistemanum = trim($datosPaciente['sistemanum']);
            $estaturacm0 = trim($datosPaciente['estaturacm0']);
            $pesoactuallbs0 = trim($datosPaciente['pesoactuallbs0']);
            $estaturapies = trim($datosPaciente['estaturapies']);
            $estaturapulgadas = trim($datosPaciente['estaturapulgadas']);
            $pesoactuallbs = trim($datosPaciente['pesoactuallbs']);
            $estaturacm = trim($datosPaciente['estaturacm']);
            $pesoactualkg = trim($datosPaciente['pesoactualkg']);
            $fechanac = $datosPaciente['fechanac'];
            $consultapor = $datosPaciente['causaprimeravisita'];
            $pesoideal = $datosPaciente['pesoideal'];
            $porcentajedegrasa = $datosPaciente['porcentajedegrasa'];
        }

        echo "<div align='center'><img src='../../assets/images/logo_cargos.png' width='290px' height='80px' border='0'></div><br />";

        echo "<div align='center' style='font-size:15px;'>HOJA HISTORIA Cx PRIMERA VEZ<b></b></div>";

        echo "<div align='center'><b>".$nombre1." ".$nombre2." ".$apellido1." ".$apellido2."</b></div>";



        while($datosHxClinica = $existePrimeraCiru->fetch_array()) {
            $primeraciruid = $datosHxClinica['id'];
            $presenteenfermedad1a = $datosHxClinica['presenteenfermedad1a'];

            $pa1a = $datosHxClinica['pa1a'];
            $pulso1a = $datosHxClinica['pulso1a'];
            $fr1a = $datosHxClinica['fr1a'];
            $t1a = $datosHxClinica['t1a'];

            $complementofisico1a = $datosHxClinica['complementofisico1a'];
            $diagnostico_principal = $datosHxClinica['diagnostico_principal'];
            $complementodiagnostico1a = $datosHxClinica['complementodiagnostico1a'];

            $esteuser = $datosHxClinica['usuario'];
            $consultaPor = $datosHxClinica['consulta_por'];

            $estafecha = $datosHxClinica['fecha'];
            $horacreacion = $datosHxClinica['hora'];


            $antecedentes = $datosHxClinica['antecedentes'];
            $plan = $datosHxClinica['plan'];

            $observaciones = $datosHxClinica['observaciones'];
            $cirugia_programada = $datosHxClinica['cirugia_programada'];
            $tipo_cirugia = $datosHxClinica['tipo_cirugia'];

            $proximacita = $datosHxClinica['proximacita'];
        }

        $nomUsuario = $historiaClinica->obtenerNombreUsuario($conx, $esteuser);

        while($datosNomUsuario = $nomUsuario->fetch_array()) {
            $nombre = $datosNomUsuario['nombre'];
            $apellido = $datosNomUsuario['apellido'];
            $mostrarusuario = $nombre." ".$apellido;
        }

        echo "<div class='contenedor'>";
            echo "<div align='center' style='color:#000;'>Creada el ".fechaok($estafecha)." por <b>".$mostrarusuario." (".$esteuser.")</b></div><br />";
            echo "<div class='recuadrogris'>";
                echo "<div class='textoazul'><b>Fecha de creación</b> <br /><span style='color:#000;'>".fechanice($estafecha)." $horacreacion</span></div>";
            echo "</div><br />";
            echo "<div class='recuadrogris'>";
                echo "<div class='textoazul'><b>Consulta por</b> <br /><span style='color:#000;'>".$consultaPor."</span></div>";
            echo "</div><br />";

            echo "<div class='recuadrogris'>";
                echo "<div class='textoazul'><b>Presente Enfermedad</b> <br /><span style='color:#000;'>".$presenteenfermedad1a."</span></div>";
            echo "</div><br />";

            echo "<div class='recuadrogris'>";
                echo "<div class='textoazul'><b>Antecedentes Personales y Familiares</b><br /> <span style='color:#000;'>".$antecedentes."</span></div>";
            echo "</div><br />";

            echo "<div class='recuadrogris'>";
                echo "<div class='textoazul'><b>Examen Físico</b> </div><br />";

                echo "<b>Signos Vitales</b><br />";

                echo "<b>-PA:</b> <span style='color:#990000;'>".$pa1a."</span> mm de Hg ";
                echo "<b>-Pulso:</b> <span style='color:#990000;'>".$pulso1a."</span> por min ";
                echo "<b>-FR:</b> <span style='color:#990000;'>".$fr1a."</span> por min ";
                echo "<b>-T:</b> <span style='color:#990000;'>".$t1a."</span> ºC";
                echo "<br /><br />";

                echo <<<ESTEIMC
                    <table cellpadding="0" cellspacing="0">
                        <tr>
                            <td>
                ESTEIMC;
                                if($sistemanum == "sistnum0"){
                                    echo "Escogió el sistema: <u>Libras-Centímetros</u>";
                                }

                                if($sistemanum == "sistnum1"){
                                    echo "Escogió el sistema: <u>Libras-Pies/Pulgadas</u>";
                                }

                                if($sistemanum == "sistnum2"){
                                    echo "Escogió el sistema: <u>Kilogramos-Centímetros</u>";
                                }
                echo <<<ESTEIMC
                            </td>
                        </tr>
                        <tr>
                            <td>
                ESTEIMC;
                                if($sistemanum == "sistnum0"){
                                    $estatm = $estaturacm0/100;
                                    $estatcuad = $estatm * $estatm;
                                    $pesoact = $pesoactuallbs0/(2.2);

                                    $imc = $pesoact/$estatcuad;
                                    $imc = number_format($imc, 1, '.', '');

                                    echo "Estatura: ".$estaturacm0." Cms.<br />";
                                    echo "Peso: ".$pesoactuallbs0." Lbs.<br />";
                                    echo "<b>IMC:</b> ".$imc." kg/m2";

                                    if($pesoideal != ""){
                                        $excesodepeso = $pesoactuallbs0 - $pesoideal;
                                    }else{
                                        $excesodepeso = "";
                                    }
                                } // del if sistemanum

                                if($sistemanum == "sistnum1"){
                                    $cuantaspulgadas = $estaturapies*12;
                                    $alturatotal = $cuantaspulgadas + $estaturapulgadas;
                                    $estaturacuad = $alturatotal * $alturatotal;

                                    $imc = $pesoactuallbs/$estaturacuad*703;
                                    $imc = number_format($imc, 1, '.', '');

                                    echo "Estatura: ".$estaturapies." Pies - ".$estaturapulgadas." Pulgadas <br />";
                                    echo "Peso: ".$pesoactuallbs." Lbs.<br />";
                                    echo "<b>IMC:</b> ".$imc." kg/m2";

                                    if($pesoideal != ""){
                                        $excesodepeso = $pesoactuallbs - $pesoideal;
                                    }else{
                                        $excesodepeso = "";
                                    }
                                } // del if sistemanum

                                if($sistemanum == "sistnum2") {
                                    $estatm = $estaturacm/100;
                                    $estatcuad = $estatm * $estatm;

                                    $imc = $pesoactualkg/$estatcuad;
                                    $imc = number_format($imc, 1, '.', '');

                                    echo "Estatura: ".$estaturacm." Cms. <br />";
                                    echo "Peso: ".$pesoactualkg." Kgs.<br />";
                                    echo "<b>IMC:</b> ".$imc." kg/m2";

                                    if($pesoideal != ""){
                                        $excesodepeso = $pesoactualkg*(2.2) - $pesoideal;
                                    }else{
                                        $excesodepeso = "";
                                    }
                                } // del if sistemanum
                echo <<<ESTEIMC
                            </td>
                        </tr>
                    </table>
                ESTEIMC;

                echo "<br />";

                echo "<b>Complemento Exámen Físico: </b><span style='color:#000;'><br />".$complementofisico1a."</span><br />";
            echo "</div><br />";

            //----------------------

            echo "<div class='recuadrogris'>";
                echo "<div class='textoazul'><b>Diagnóstico principal</b> <span style='color:#000;'><br />".$diagnostico_principal."</span></div>";
            echo "</div><br />";

            echo "<div class='recuadrogris'>";
                echo "<div class='textoazul'><b>Otros Diagnósticos agregados</b> <span style='color:#000;'><br />";
                    $diagnosticosArray = explode(",", $complementodiagnostico1a);

                    echo "<ul>";
                        // Generar los elementos de la lista en HTML
                        foreach ($diagnosticosArray as $diagnostico) {
                            echo "<li>" . $diagnostico . "</li>";
                        }
                    echo "</ul>";
                echo "</span></div>";
            echo "</div><br />";

            echo "<div class='recuadrogris'>";
                echo "<div class='textoazul'><b>Otros diagnósticos</b> <span style='color:#000;'><br />";
                    echo categoria($imc);
                echo "</span></div>";
            echo "</div><br />";

            echo "<div class='recuadrogris'>";
                echo "<div class='textoazul'><b>Plan Terapéutico</b> <span style='color:#000;'>".$plan."</span></div>";
            echo "</div><br />";

            echo "<div class='recuadrogris'>";
                echo '<div class="textoazul"><b>Cirugía programada:</b></div>';
                echo ''.$cirugia_programada;
                echo '<br />';
                echo '<label><b>Tipo de cirugía:</b></label>';
                echo '<br>';
                echo '<span style="color:#000;">'.$tipo_cirugia.'</span>';
            echo "</div><br />";

            echo "<div class='recuadrogris'>";
                echo "<div class='textoazul'><b>Próxima Cita</b> <span style='color:#000;'>".$proximacita."</span></div>";
            echo "</div><br />";

            echo "<div class='recuadrogris'>";
                echo "<div class='textoazul'><b>Observaciones (ADM)</b> <span style='color:#000;'><br />".$observaciones."</span></div>";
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