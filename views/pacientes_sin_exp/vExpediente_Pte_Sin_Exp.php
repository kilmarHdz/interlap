<?php
if (!isset($_SESSION['vsUser']) || empty($_SESSION['vsUser'])) {
    // header("Location: index.php?acc=vlogin");
    echo "<script>top.location.replace('../../index.php?acc=vlogin');</script>";
    exit;
}
// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>INTERLAP | Expedientes</title>
    <script src="./views/pacientes_sin_exp/SpryAssets/SpryTabbedPanels.js" type="text/javascript"></script>
    <link href="./views/pacientes_sin_exp/SpryAssets/SpryTabbedPanels.css" rel="stylesheet" type="text/css" />
    <link rel="stylesheet" href="assets/css/pacientes/new_exp.css">
</head>

<body>
    <div class="rightdiv2">
        <div class="contenedor">
            <?php
            $pid = $_GET['pid'];

            $resultado1 = $obj->ObtenerPacienteSinExpID($conx, $pid);

            $respexistencia = $obj->ObtenerCantPacientesSinExpID($conx, $pid);
            if (array_key_exists('pid', $_GET) && $_GET['pid'] != "") {

                if ($respexistencia == "0") {
                    echo "<div class='form-label' align='center'>Lo sentimos, no existe este PTE sin Expediente.</div>";
                } else {
                    while ($datos = $resultado1->fetch_array()) {
                        $nombre1 = $datos['nombre1'];
                        $nombre2 = $datos['nombre2'];
                        $apellido1 = $datos['apellido1'];
                        $apellido2 = $datos['apellido2'];
                        $fechanac = $datos['fechanac'];
                        $email = $datos['email'];
                        $celular = $datos['celular'];
                        $registrofecha = $datos['registrofecha'];
                        $limite = $datos['limite'];
                        $plazomaximo = $datos['plazomaximo'];
                        $disponibilidad = $datos['disponibilidad'];
                        // error_reporting(0);
                        $resverdis = $obj->ObtenerCantRegistrosCargosNoID($conx, $pid);
                        $resverdiss = $obj->ObtenerCantRegistrosRotativosID($conx, $pid);

                        $datos1 = $obj->ObtenerDatosCargosPagados($conx, $pid);
                        $datos2 = $obj->ObtenerDatosRotativosNoPagados($conx, $pid);
                        // print_r($resverdiss);
                        // Inicializar variables para evitar errores
                        $sumacreditos = 0;
                        $sumacreditoss = 0;
                        
                        if ($resverdis < 1 && $resverdiss < 1) {
                            // No hay registros de créditos, disponibilidad completa
                            $mostrardisponibilidad = $limite;
                        } else {
                            // Procesar cargos pagados
                            if ($resverdis >= 1) {
                                while ($estadis = mysqli_fetch_array($datos1)) {
                                    $creditoasignado = $estadis['creditoasignado'];
                                    $sumacreditos += $creditoasignado;
                                }
                            }
                            
                            // Procesar créditos rotativos no pagados
                            if ($resverdiss >= 1) {
                                while ($estadiss = mysqli_fetch_array($datos2)) {
                                    $creditoasignadoo = $estadiss['creditoasignado'];
                                    $sumacreditoss += $creditoasignadoo;
                                }
                            }
                            
                            $mostrardisponibilidad = $limite - $sumacreditos - $sumacreditoss;
                        }
                        
                        $totalsumacreditos = $sumacreditos + $sumacreditoss;

                        $nombres = $nombre1 . " " . $nombre2;

                        $apellidos = $apellido1 . " " . $apellido2;
                        if ($fechanac == "0000-00-00") {

                            $mostraredad = "Edad sin establecer";
                        } else {

                            $mostraredad = calcage($fechanac) . " años";
                        }


                        $nombres = substr($nombres, 0, 29);

                        $apellidos = substr($apellidos, 0, 29);
                        $checkroll = unresmas(mysqli_query($conx, "select admin from usuarios where login='$ahoritaconectado'"), 0);

                        if ($checkroll == "m") {

                            $checkroll2 = unresmas(mysqli_query($conx, "select cat from medicos where login='$ahoritaconectado'"), 0);

                            if ($checkroll2 != "Enfermera") {

                                $mostrarcelular  = "";

                                $mostrarelmail = "";
                            }
                        }
                        $registroel = fechanice($datos['registrofecha']);
            ?>
                        <div class="contenidoarriba2">
                            <div class="nombre-persona">
                                <div class="name">
                                    <span class="text"><?php echo "$nombre1 $apellido1"; ?></span>
                                    <?php
                                    $registrofechanice = fechanice($registrofecha);
                                    $ultimosDigitosAno = substr($registrofecha, 2, 2);
                                    ?>
                                    <div class="estecontenido">
                                        <a href='index.php?acc=vFormModPacienteSinExp&pid=<?php echo $pid; ?>'>
                                            <img src='./assets/img/boton-editar.png' width='25px' class='img-iconos'>
                                        </a>
                                    </div>
                                </div>
                            </div>
                            <br>
                            <div class="contenedor-exp">
                                <div class="contenedor-exp-inferior">
                                    <div class="divspar">
                                        <div class="segundo"><?php echo "<b> Expediente: " . $pid . "-" . $ultimosDigitosAno . "</b>"; ?></div>
                                        <div class="tercero"><?php echo $mostraredad; ?></div>
                                    </div>
                                </div><br>
                            </div>
                            <div class="botones-extras">
                                <!-- cargos -->
                                <div class="btn-dentro" align='center'>
                                    <a href="index.php?acc=vCargosNo&pid=<?php echo $pid ?>"><img src='./assets/images/billete-de-banco.png' border='0'></a>
                                </div>
                            </div>
                            <div class="informacion-adicional">
                                <div class="form-title" style="color: black;">Información Adicional</div>
                                <div class="info-ad">
                                    <span class="form-label">Fecha de nacimiento: </span>
                                    <div class="info-ad2"><span><?php echo fechanice($fechanac); ?></span></div>
                                </div>
                                <div class="info-ad">
                                    <span class="form-label">Email: </span>
                                    <div class="info-ad2"><span><?php echo $email; ?></span></div>
                                </div>
                                <div class="info-ad">
                                    <span class="form-label">Celular: </span>
                                    <div class="info-ad2"><span><?php echo $celular; ?></span></div>
                                </div>
                                <div class="info-ad">
                                    <span class="form-label">Límite de Crédito</span>
                                    <div class="info-ad2"><span>US$ <?php echo $limite; ?></span></div>
                                </div>
                                <div class="info-ad">
                                    <span class="form-label">Plazo Máximo</span>
                                    <div class="info-ad2"><span><?php echo $plazomaximo . ' Dias'; ?></span></div>
                                </div>
                                <div class="info-ad">
                                    <span class="form-label">Crédito Disponible</span>
                                    <div class="info-ad2"><span>US$ <?php echo $mostrardisponibilidad; ?></span></div>
                                </div>
                                <div class="info-ad">
                                    <span class="form-label">Saldo</span>
                                    <div class="info-ad2"><span>US$ <?php echo $totalsumacreditos; ?></span></div>
                                </div>
                            </div>
                        </div>
            <?php
                    } //fin while
                }
            }
            ?>
        </div>
    </div>
</body>

</html>