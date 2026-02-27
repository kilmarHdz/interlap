<?php
session_start();
if (!isset($_SESSION['vsUser']) || empty($_SESSION['vsUser'])) {
    // header("Location: index.php?acc=vlogin");
    echo "<script>top.location.replace('../../index.php?acc=vlogin');</script>";
    exit;
}
$esteUsuario = $_SESSION['vsUser'];
require_once(__DIR__ . '/../../controllers/functions.php');
require_once(__DIR__ . '/../../models/conexion-latin1.php');
require_once(__DIR__ . '/../../models/signos_vitales/mSignosVitales.php');
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>INTERLAP | Agregar Signos</title>
    <link rel="stylesheet" type="text/css" href="../../assets/css/signos_vitales/add_signonew.css" />
    <link rel="stylesheet" type="text/css" href="../../assets/css/general.css" />
    <script type="text/javascript" src="scw.js"></script>
    <script type="text/javascript" src="addSigno.js"></script>
</head>

<body>
    <div class="contenido">
        <div class="contenido2">
            <?php
            if (array_key_exists('id', $_GET) && $_GET['id'] != "") {
                $id = (int)$_GET['id'];

                $signosVitales3 = new signosVitales();

                $infoGrupoSignos = $signosVitales3->obtenerDatosGrupoSignos($conx, $id);
                $resInfoGrupoSignos = $signosVitales3->obtenerFilaDatosGrupoSignos($conx, $id);
                if ($resInfoGrupoSignos < 1) {
                    echo "<div class='form-title'>No existe este Grupo<br /></div>";
                } else {
                    while ($datosGrupoSignos = $infoGrupoSignos->fetch_array()) {
                        $pid = $datosGrupoSignos['pid'];
                        $fechaGrupo = $datosGrupoSignos['fechacirugia'];
                        $tipoCirugia = $datosGrupoSignos['tipodecirugia'];
                        $fechaFormatoGrupo = fechaok($fechaGrupo);
                        $habitacion = $datosGrupoSignos['habitacion'];
                    }

                    $existenciaPaciente = $signosVitales3->obtenerDatosPaciente($conx, $pid);

                    while ($datosPaciente = $existenciaPaciente->fetch_array()) {
                        $nombre1 = $datosPaciente['nombre1'];
                        $nombre2 = $datosPaciente['nombre2'];
                        $apellido1 = $datosPaciente['apellido1'];
                        $apellido2 = $datosPaciente['apellido2'];
                        $fechaNac = $datosPaciente['fechanac'];
                    }
                    $nombrePaciente = "$nombre1 $nombre2 $apellido1 $apellido2";
            ?>
                    <div class="contenidoarriba">
                        <div class="form-title"><span>NUEVO REGISTRO DE SIGNOS VITALES - </span><b><?php echo $nombrePaciente ?></b></div>
                        <div class="form-label" align='center'>Grupo de Signos vitales del <?php echo $fechaFormatoGrupo ?></div>
                    </div>
                    <?php
                    $hoy = date("Y-m-d");
                    ?>
                    <div class="contenidoform">
                        <form method="post" class="formulario">
                            <div class="divspar">
                                <div class="contenidotal">
                                    <label class="form-label">
                                        Pulso (lpm)
                                    </label>
                                    <input type="text" name="pulso" id="pulso" class="form-input">
                                </div>
                                <div class="contenidotal">
                                    <label class="form-label">
                                        TA (mm Hg)
                                    </label>
                                    <input type="text" name="ta" id="ta" class="form-input separados"><span style="font-weight: bold; font-size:25px;"> / </span>
                                    <input type="text" name="ta2" id="ta2" class="form-input separados">
                                </div>
                            </div>

                            <div class="divspar">
                                <div class="contenidotal">
                                    <label class="form-label">
                                        FR (rpm)
                                    </label>
                                    <input type="text" name="fr" id="fr" class="form-input">
                                </div>
                                <div class="contenidotal">
                                    <label class="form-label">
                                        SAT 02 (%)
                                    </label>
                                    <input type="text" name="sat02" id="sat02" class="form-input">
                                </div>
                            </div>

                            <div class="divspar">
                                <div class="contenidotal">
                                    <label class="form-label">
                                        TEMP (°C)
                                    </label>
                                    <input type="text" name="temp" id="temp" class="form-input">
                                </div>
                                <div class="contenidotal">
                                    <label class="form-label">
                                        DRENO (ml)
                                    </label>
                                    <input type="text" name="dreno" id="dreno" class="form-input">
                                </div>
                            </div>
                            <div class="divspar">
                                <div class="contenidotal">
                                    <label class="form-label">
                                        DIURESIS (ml)
                                    </label>
                                    <input type="text" name="diuresis" id="diuresis" class="form-input">

                                </div>
                                <div class="contenidotal">
                                    <label class="form-label">
                                        HGT (mg/dL)
                                    </label>
                                    <input type="text" name="hgt" id="hgt" class="form-input">
                                </div>
                            </div>
                            <input type="hidden" name="esteid" id="esteid" value="<?php echo $id ?>">

                            <input type="button" name="botonpagar" id="botonpagar" value="GUARDAR SIGNO VITAL" class="submit-button" onclick="doadd();">
                        </form>
                        <div id="pagodiv" style="color:#ffffff;"></div>
                    </div>
            <?php
                }
            }
            ?>
        </div>
    </div>
</body>

</html>