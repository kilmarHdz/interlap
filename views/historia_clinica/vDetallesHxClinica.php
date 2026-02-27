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
    <title>INTERLAP | Detalles de Hx</title>
    <link rel="stylesheet" href="./assets/css/general.css">
    <link rel="stylesheet" href="./assets/css/historia_clinica/detallenew.css">
</head>

<body>
    <div class="rightdiv2">
        <div class="contenedor">
            <?php
            if ($resDatos < 1) {
                echo "<div class='form-title'>No existe la hoja clinica seleccionada</div>";
            } else {
                while ($datosPaciente = $pexistencia->fetch_array()) {
                    $nombre1 = $datosPaciente['nombre1'];
                    $nombre2 = $datosPaciente['nombre2'];
                    $apellido1 = $datosPaciente['apellido1'];
                    $apellido2 = $datosPaciente['apellido2'];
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
            ?>
                <div class="contenidoarriba">
                    <div class="form-title">
                        <span>Hisotira Cx Primera Vez <b><?php echo "$nombre1 $nombre2 $apellido1 $apellido2" ?></b></span>
                    </div>
                    <div class="action-buttons">
                        <a href="./index.php?acc=exp&pid=<?php echo $pid ?>" class="btn-primary">VER EXPEDIENTE</a>
                        <a href="./index.php?acc=vHistoriaClinica&pid=<?php echo $pid ?>" class="btn-secondary">REGRESAR</a>
                    </div>
                </div>
                <?php
                while ($datosHxClinica = $existePrimeraCiru->fetch_array()) {
                    $primeraciruid = $datosHxClinica['id'];
                    $presenteenfermedad1a = $datosHxClinica['presenteenfermedad1a'];
                    $pa1a = $datosHxClinica['pa1a'];
                    $pulso1a = $datosHxClinica['pulso1a'];
                    $fr1a = $datosHxClinica['fr1a'];
                    $t1a = $datosHxClinica['t1a'];
                    $estatura = $datosHxClinica['estatura'];
                    $peso = $datosHxClinica['pesoahorita'];
                    $complementofisico1a = $datosHxClinica['complementofisico1a'];
                    $diagnostico_principal = $datosHxClinica['diagnostico_principal'];
                    $complementodiagnostico1a = $datosHxClinica['complementodiagnostico1a'];
                    $esteuser = $datosHxClinica['usuario'];
                    $consultaPor = $datosHxClinica['consulta_por'];
                    $estafecha = $datosHxClinica['fecha'];
                    $antecedentes = $datosHxClinica['antecedentes'];
                    $plan = $datosHxClinica['plan'];
                    $observaciones = $datosHxClinica['observaciones'];
                    $cirugia_programada = $datosHxClinica['cirugia_programada'];
                    $tipo_cirugia = $datosHxClinica['tipo_cirugia'];
                    $proximacita = $datosHxClinica['proximacita'];
                }
                if ($estatura == "") {
                    $estatura = 1;
                }
                if ($peso == "") {
                    $peso = 1;
                }
                $nomUsuario = $historiaClinica->obtenerNombreUsuario($conx, $esteuser);
                while ($datosNomUsuario = $nomUsuario->fetch_array()) {
                    $nombre = $datosNomUsuario['nombre'];
                    $apellido = $datosNomUsuario['apellido'];
                    $mostrarusuario = $nombre . " " . $apellido;
                }
                ?>
                <div class="form-label" align='center'>
                    <span>Creada el <?php echo fechaok($estafecha) ?> por <b><?php echo "$mostrarusuario ($esteuser)" ?></b></span>
                    <a href="javascript:void(0)" onclick="window.open('views/historia_clinica/imprimirHxClinica.php?id=<?php echo $idHxClinica ?>', 'imphoja',  'width=715,height=650,toolbar=0,scrollbars=1,screenX=200,screenY=200,left=100,top=10')" /><img src='./assets/images/print.png' border='0'/></a>
                </div>
                <div class="contenidotodo">
                    <div class="primero">
                        <span class="form-label">Consulta por</span>
                        <?php echo $consultaPor ?>
                    </div>
                    <div class="primero">
                        <span class="form-label">Presente Enfermedad</span>
                        <?php echo $presenteenfermedad1a ?>
                    </div>
                    <div class="primero">
                        <span class="form-label">Antecedentes Personales y Familiares</span>
                        <?php echo $antecedentes ?>
                    </div>
                    <div class="primero">
                        <span class="form-label">Examen Físico</span>
                        <span class="form-label">Signos Vitales</span>
                        <span class="form-label">PA: <?php echo $pa1a ?></span>
                        
                        <span class="form-label">Pulso: <?php echo $pulso1a ?></span>
                        
                        <span class="form-label">FR: <?php echo $fr1a ?></span>
                        
                        <span class="form-label">T: <?php echo $t1a ?></span>
                        

                        <?php
                        if ($sistemanum == "sistnum0") {
                            echo "Escogió el sistema: <u>Libras-Centímetros</u>";
                        }
                        if ($sistemanum == "sistnum1") {
                            echo "Escogió el sistema: <u>Libras-Pies/Pulgadas</u>";
                        }
                        if ($sistemanum == "sistnum2") {
                            echo "Escogió el sistema: <u>Kilogramos-Centímetros</u>";
                        }
                        if ($sistemanum == "sistnum0") {
                            (float)$estatm = (float)$estatura / 100;
                            $estatcuad = $estatm * $estatm;
                            (float)$pesoact = (float)$peso / (2.2);
                            $imc = $pesoact / $estatcuad;
                            $imc = number_format($imc, 1, '.', '');
                            if ($estatura == 1) {
                                $estatura = 0;
                                $imc = 0;
                            }
                            if ($peso == 1) {
                                $peso = 0;
                            }

                            echo " Estatura: " . $estatura . " Cms.<br />";
                            echo " Peso: " . $peso . " Lbs.<br />";
                            echo " <b>IMC:</b> " . $imc . " kg/m2";
                            if ($pesoideal != "") {
                                $excesodepeso = $pesoactuallbs0 - $pesoideal;
                            } else {
                                $excesodepeso = "";
                            }
                        } //if sistnum0
                        if ($sistemanum == "sistnum1") {



                            $cuantaspulgadas = $estaturapies * 12;



                            $alturatotal = $cuantaspulgadas + $estaturapulgadas;



                            $estaturacuad = $alturatotal * $alturatotal;



                            $imc = $pesoactuallbs / $estaturacuad * 703;



                            $imc = number_format($imc, 1, '.', '');



                            echo "Estatura: " . $estaturapies . " Pies - " . $estaturapulgadas . " Pulgadas <br />";

                            echo "Peso: " . $pesoactuallbs . " Lbs.<br />";

                            echo "<b>IMC:</b> " . $imc . " kg/m2";



                            if ($pesoideal != "") {

                                $excesodepeso = $pesoactuallbs - $pesoideal;
                            } else {

                                $excesodepeso = "";
                            }
                        } //if sistnum1
                        if ($sistemanum == "sistnum2") {



                            $estatm = $estaturacm / 100;



                            $estatcuad = $estatm * $estatm;



                            $imc = $pesoactualkg / $estatcuad;



                            $imc = number_format($imc, 1, '.', '');



                            echo "Estatura: " . $estaturacm . " Cms. <br />";

                            echo "Peso: " . $pesoactualkg . " Kgs.<br />";

                            echo "<b>IMC:</b> " . $imc . " kg/m2";



                            if ($pesoideal != "") {

                                $excesodepeso = $pesoactualkg * (2.2) - $pesoideal;
                            } else {

                                $excesodepeso = "";
                            }
                        } //if sistnum2
                        ?>
                    </div>
                    <div class="primero">
                        <span class="form-label">Complemento Exámen Físico</span>
                        <?php echo $complementofisico1a ?>
                    </div>
                    <div class="primero">
                        <span class="form-label">Diagnóstico principal</span>
                        <?php echo $diagnostico_principal ?>
                    </div>
                    <div class="primero">
                        <span class="form-label">Otros Diagnósticos agregados</span>
                        <?php
                        $diagnosticosArray = explode(",", $complementodiagnostico1a);
                        echo "<ul>";
                        // Generar los elementos de la lista en HTML
                        foreach ($diagnosticosArray as $diagnostico) {
                            echo "<li>" . $diagnostico . "</li>";
                        }
                        echo "</ul>";
                        ?>
                    </div>
                    <div class="primero">
                        <span class="form-label">Plan Terapéutico</span>
                        <?php echo $plan ?>
                    </div>
                    <div class="primero">
                        <span class="form-label">Requiere cirugía</span>
                        <?php echo $cirugia_programada ?>
                    </div>
                    <div class="primero">
                        <span class="form-label">Tipo de cirugía</span>
                        <?php echo $tipo_cirugia ?>
                    </div>
                    <div class="primero">
                        <span class="form-label">Próxima Cita</span>
                        <?php echo $proximacita ?>
                    </div>
                    <div class="primero">
                        <span class="form-label">Observaciones (ADM)</span>
                        <?php echo $observaciones ?>
                    </div>
                </div>
            <?php
            }
            ?>
        </div>
    </div>
</body>

</html>