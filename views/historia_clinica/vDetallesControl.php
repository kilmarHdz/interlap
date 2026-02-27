<?php
if (!isset($_SESSION['vsUser']) || empty($_SESSION['vsUser'])) {
    // header("Location: index.php?acc=vlogin");
    echo "<script>top.location.replace('../../index.php?acc=vlogin');</script>";
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>INTERLAP | Detalle Subsecuente</title>
    <link rel="stylesheet" href="./assets/css/general.css">
    <link rel="stylesheet" href="./assets/css/historia_clinica/detallenew.css">
</head>

<body>
    <div class="rightdiv2">
        <div class="contenedor">
            <?php
            if ($resinfodelcontrol < 1) {
                echo "<div clas='form-title'>No existe este control</div>";
                exit();
            } else {
                while ($datosControl = $infoControl->fetch_array()) {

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
                }



                if ($estatura == "") {

                    $estatura = 1;
                }



                if ($pesoahorita == "") {

                    $peso = 1;
                }





                //Asignar el titulo por tipo de control

                if ($tipoControl = "subsecuente") {

                    $titulo = "<span>Ver Consulta Subsecuente</span>";
                }



                //obtener datos de consulta por primera vez

                $listadoHxClinica = $historiaClinica->obtenerDatosHistoriaClinica($conx, $idHx);

                while ($datosHx = $listadoHxClinica->fetch_array()) {

                    $idHxClinica = $datosHx['id'];

                    $estafecha = $datosHx['fecha'];

                    $consultaPor = $datosHx['consulta_por'];

                    $diagnosticoHx = $datosHx['diagnostico_principal'];

                    $diagnosticoHx_otros = $datosHx['complementodiagnostico1a'];

                    $cirugia_programada = $datosHx['cirugia_programada'];

                    $tipo_cirugia = $datosHx['tipo_cirugia'];

                    $proximacita = $datosHx['proximacita'];
                }



                $resNombreUsuario = $evolucionInterconsulta->obtenerNombreUsuario($conx, $esteuser);

                while ($datosNombreUsuario = $resNombreUsuario->fetch_array()) {

                    $nombre = $datosNombreUsuario['nombre'];

                    $apellido = $datosNombreUsuario['apellido'];

                    $mostrarusuario = $nombre . " " . $apellido;
                }



                $pacienteExistencia = $evolucionInterconsulta->obtenerDatosPaciente($conx, $pid);

                while ($datosPaciente = $pacienteExistencia->fetch_array()) {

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

                if ($edad == 0) {

                    $mostraredad = "Menos de 1 año";
                } else {

                    if ($edad < 0) {

                        $mostraredad = "No def.";
                    } else {

                        $mostraredad = $edad . " Años";
                    }
                }



                if ($sistemanum == "sistnum0") {

                    $estatm = $estaturacm0 / 100;

                    $estatcuad = $estatm * $estatm;

                    $pesoact = $pesoactuallbs0 / (2.2);

                    $imcc = $pesoact / $estatcuad;

                    $imcc = number_format($imcc, 1, '.', '');

                    $pesoinicial = $pesoactuallbs0;
                } // del if sistemanum







                if ($sistemanum == "sistnum1") {

                    $cuantaspulgadas = $estaturapies * 12;

                    $alturatotal = $cuantaspulgadas + $estaturapulgadas;

                    $estaturacuad = $alturatotal * $alturatotal;

                    $imcc = $pesoactuallbs / $estaturacuad * 703;

                    $imcc = number_format($imcc, 1, '.', '');

                    $pesoinicial = $pesoactuallbs;
                } // del if sistemanum





                if ($sistemanum == "sistnum2") {

                    $estatm = $estaturacm / 100;

                    $estatcuad = $estatm * $estatm;

                    $imcc = $pesoactualkg / $estatcuad;

                    $imcc = number_format($imcc, 1, '.', '');

                    $pesoinicial = $pesoactualkg / (2.2);

                    $pesoinicial = number_format($pesoinicial, 1, '.', '');
                } // del if sistemanum
            ?>
                <div class="contenidoarriba">
                    <div class="form-title">
                        <?php echo $titulo ?>
                        <br>
                        <span><?php echo "$nombre1 $nombre2 $apellido1 $apellido2 - $mostraredad" ?></span>
                    </div>
                    <div class="action-buttons">
                        <a href="./index.php?acc=exp&pid=<?php echo $pid ?>" class="btn-primary">VER EXPEDIENTE</a>
                        <a href="./index.php?acc=vHistoriaClinica&pid=<?php echo $pid ?>" class="btn-secondary">REGRESAR</a>
                    </div>
                </div>
                <div class="contenidotodo">
                    <?php
                    $existeHxPrimera = $evolucionInterconsulta->obtenerDatosHx($conx, $pid);

                    $resExisteHxPrimera = $evolucionInterconsulta->obtenerFilasDatosHx($conx, $pid);
                    if ($resExisteHxPrimera > 0 || $nuevocuestionarioid != "") {

                        if ($resExisteHxPrimera == 0) {

                            $complementodiagnostico1acirugia = "";
                        } else {

                            while ($datosExisteHx = $existeHxPrimera->fetch_array()) {

                                $complementodiagnostico1acirugia = $datosExisteHx['complementodiagnostico1a'];
                            }
                        }
                    }



                    if ($nuevocuestionarioid != "") {

                        $datosCuestionario = $evolucionInterconsulta->obtenerDatosCuestionario($conx, $nuevocuestionarioid);

                        $resDatosCuestionario = $evolucionInterconsulta->obtenerFilasDatosCuestionario($conx, $nuevocuestionarioid);



                        if ($resDatosCuestionario == 0) {
                        } else {

                            while ($datosCuestionario2 = $datosCuestionario->fetch_array()) {

                                $diabetes = trim($datosCuestionario2['diabetes']);

                                $hipertension = trim($datosCuestionario2['hipertension']);

                                $grasas = trim($datosCuestionario2['grasas']);

                                $articulares = trim($datosCuestionario2['articulares']);

                                $ronca = trim($datosCuestionario2['ronca']);

                                $seduerme = trim($datosCuestionario2['seduerme']);
                            }
                        }
                    } else {

                        $diabetes = "";

                        $hipertension = "";

                        $grasas = "";

                        $articulares = "";

                        $ronca = "";

                        $seduerme = "";
                    }
                    $fecha2 = fechaok($estafecha);
                    ?>

                    <div class="form-label" align='center'>
                        <span>Creada el <?php echo fechaok($estafecha) ?> por <b><?php echo "$mostrarusuario ($esteuser)" ?></b></span>
                        <a href="javascript:void(0)" onclick="window.open('views/historia_clinica/imprimirControl.php?id=<?php echo $id ?>', 'imphoja',  'width=715,height=650,toolbar=0,scrollbars=1,screenX=200,screenY=200,left=100,top=10')" /><img src='./assets/images/print.png' border='0'/></a>
                    </div>

                    <div class="primero">
                        <label for="" class="form-label">Consulta por 1a vez</label>
                        <span><b>Cx: <?php echo "$consultaPor,  $fecha2" ?></b></span>
                    </div>
                    <div class="primero">
                        <label for="" class="form-label">Cirugías</label>
                        <?php
                        $infoCirugias = $evolucionInterconsulta->obtenerCirugiasPaciente($conx, $pid, $hoy);

                        while ($datosInfoCirugias = $infoCirugias->fetch_array()) {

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



                            if ($primerayudante != "") {

                                $nombrePrimer = unresmas($evolucionInterconsulta->obtenerNombreMedico($conx, $primerayudante), 0);
                            } else {

                                $nombrePrimer = "";
                            }



                            if ($segundoayudante != "") {

                                $nombreSegundo = unresmas($evolucionInterconsulta->obtenerNombreMedico($conx, $segundoayudante), 0);
                            } else {

                                $nombreSegundo = "";
                            }



                            if ($anestesiologo != "") {

                                $nombreAnestesiologo = unresmas($evolucionInterconsulta->obtenerNombreMedico($conx, $anestesiologo), 0);
                            } else {

                                $nombreAnestesiologo = "";
                            }



                            if ($enfermera != "") {

                                $nombreEnfermera = unresmas($evolucionInterconsulta->obtenerNombreMedico($conx, $enfermera), 0);
                            } else {

                                $nombreEnfermera = "";
                            }


                            echo <<<INFODELACIRUGIA
        
                            <div class="primero">
        
                                <b>Fecha de la Cirugía:</b> $fechabuena <b>Tipo de Cirugía:</b> $tipodecirugia<br />
        
                                <b>Cirujano principal:</b> $nombreCirujano <b>Hospital:</b> $hospital
        
                            </div><br />
        
                            INFODELACIRUGIA;
                        }
                        ?>
                    </div>
                    <div class="primero">
                        <label for="" class="form-label">Evolución Clínica</label>
                        <span class="form-label"><?php echo $evolucion ?></span>
                    </div>
                    <div class="primero">
                        <span class="form-label">Exámen Físico Actual</span>
                        <span class="form-label">PA: <?php echo $pa . "- mmHg" ?></span>
                        <span class="form-label">Pulso: <?php echo $pulso . "- min" ?></span>
                        <span class="form-label">FR: <?php echo $fr . "- min" ?></span>
                        <span class="form-label">T: <?php echo $t . "- ºC" ?></span>
                        <?php
                        if ($pesoahorita == 0 || $pesoahorita == "") {

                            $perdidadepeso = "";
                        } else {

                            $perdidadepeso = $pesoinicial - $pesoahorita;
                        }



                        $estatm = $estatura / 100;

                        $estatcuad = $estatm * $estatm;

                        if ($estatura == 1) {

                            $estatura = 0;

                            $imc = 0;
                        } else {

                            $imc = (float)$pesoahorita / (2.2) / $estatcuad;
                        }

                        $imc = number_format($imc, 1, '.', '');
                        echo "<b>Estatura: </b>" . $estatura . " Cms. - ";

                        echo "<b>Peso: </b>" . $pesoahorita . " Lbs. - ";

                        echo "<b>IMC:</b> " . $imc . " kg/m2 <br />";
                        echo $complementoexamenfisico;
                        ?>
                    </div>
                    <div class="primero">
                        <label for="" class="form-label">Diagnósticos previos</label>
                        <?php
                        echo $diagnosticoHx;
                        $diagnosticosArray = explode(",", $diagnosticoHx_otros);
                        echo "<ul>";
                        foreach ($diagnosticosArray as $diagnostico) {
                            echo "<li>" . $diagnostico . "</li>";
                        }
                        echo "</ul>";
                        ?>
                    </div>
                    <div class="primero">
                        <label for="" class="form-label">Diagnóstico principal</label>
                        <?php echo $diagnostico_control; ?>
                    </div>
                    <div class="primero">
                        <label for="" class="form-label">Otros diagnósticos agregados</label>
                        <?php
                        $diagnosticosArrayControl = explode(",", $otros_diagnosticos);
                        echo "<ul>";
                            foreach ($diagnosticosArrayControl as $diagnosticoControl) {
                                echo "<li>" . $diagnosticoControl . "</li>";
                            }
                        echo "</ul>";
                        ?>
                    </div>
                    <?php
                    if ($imc >= 18.5 && $imc <= 24.9 || $imc == 0) {
                    } else {
            
                        echo "<div class='primero'>";
            
                        echo "<div class='form-label'>Otros diagnósticos</div>";
            
                        echo categoria($imc);
            
                        echo "</div>";
                    }
                    ?>
                    <div class="primero">
                        <label for="" class="form-label">Plan Terapéutico</label>
                        <?php echo $plan; ?>
                    </div>
                    <div class="primero">
                        <label for="" class="form-label">Requiere cirugía</label>
                        <?php echo $requiereCirugia ?>
                        <?php
                        if ($requiereCirugia == "SI") {
                            echo '<span class="form-label">Tipo de cirugía</span>';
                            echo '<br>';
                            echo '<span>' . $tipoCirugia . '</span>';
                        }
                        ?>
                    </div>
                    <div class="primero">
                        <label for="" class="form-label">Próxima Cita</label>
                        <span><?php echo $proximacita ?></span>
                    </div>
                    <?php
                    if ($_SESSION['vsRol'] == 1 || $_SESSION['vsUser'] == $esteuser) {
                        echo "<div class='primero'>";
                        echo "<span class='form-label'>Observaciones (Adm)</span>";
                        echo $observaciones;
                        echo "</div>";
                    }
                    ?>
                </div>
            <?php
            }
            ?>
        </div>
    </div>
</body>

</html>