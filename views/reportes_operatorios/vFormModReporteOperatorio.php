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
    <title>INTERLAP | Modificar Reporte Operatorio</title>

    <script type="text/javascript" src="assets/js/cirugias/jquery.timePicker.js"></script>
    <script type="text/javascript" src="./assets/js/reportes_operatorios/reportes_operatorios.js"></script>
    <script type="text/javascript" src="./assets/js/reportes_operatorios/searchmeds.js"></script>
    <link rel="stylesheet" href="./assets/css/general.css">
    <link rel="stylesheet" href="./assets/css/reportes_operatorios/addnew.css">
</head>

<body>
    <div class="rightdiv2">
        <div class="contenedor">
            <?php
            if (array_key_exists('id', $_GET) && $_GET['id'] != "") {
                $id_cirugia = $_GET['id_cirugia'];
                if ($resinfodelcontrol == 0) {
                    echo "<div align='center'>
                        <span class='form-label'>No existe este reporte</span>
                    </div>";
                } else {
                    while ($datosdelcontrol = $resultado1->fetch_array()) {

                        $id = $datosdelcontrol['id'];

                        $pid = $datosdelcontrol['pid'];

                        $fecha = $datosdelcontrol['fecha'];
                        $fecha2 = $datosdelcontrol['fecha_reporte'];
                        $fecha2_un_dia_antes = date('Y-m-d', strtotime($fecha2 . ' -1 day'));
                        $esteuser = $datosdelcontrol['usuario'];

                        $uno = $datosdelcontrol['cirujano'];

                        $dos = $datosdelcontrol['primer_ayudante'];

                        $tres = $datosdelcontrol['segundo_ayudante'];

                        $cuatro = $datosdelcontrol['anestesiologo'];

                        $instrumentista = $datosdelcontrol['instrumentista'];

                        $anestesiadesdee = $datosdelcontrol['anestesiadesdee'];

                        $anestesiahastaa = $datosdelcontrol['anestesiahastaa'];

                        $operatoriodesdee = $datosdelcontrol['operatoriodesdee'];

                        $operatoriohastaa = $datosdelcontrol['operatoriohastaa'];

                        $otracirugia = $datosdelcontrol['otracirugia'];

                        $codigo = $datosdelcontrol['codigo'];

                        $postoperatorio = $datosdelcontrol['postoperatorio'];

                        $hallazgo = $datosdelcontrol['hallazgo'];

                        $tecnica = $datosdelcontrol['tecnica'];

                        $drenajes = $datosdelcontrol['drenajes'];

                        $especimenes = $datosdelcontrol['especimenes'];

                        $habitacion = $datosdelcontrol['habitacion'];

                        $registro = $datosdelcontrol['registro'];

                        $observaciones = $datosdelcontrol['observaciones'];

                        $dxpreopnew = $datosdelcontrol['dxpreopnew'];

                        $preoperatorio = $datosdelcontrol['preoperatorio'];
                    }
                    $resultado2 = $obj->ObtenerUserLogin($conx, $esteuser);

                    $resnombreusuario = $obj->ObtenerCantUserLogin($conx, $esteuser);



                    if ($resnombreusuario > 0) {

                        while ($esteusuario = $resultado2->fetch_array()) {

                            $nombre = $esteusuario['nombre'];

                            $apellido = $esteusuario['apellido'];

                            $mostrarusuario = $nombre . " " . $apellido;
                        }
                    } else {

                        $mostrarusuario = "";
                    }



                    $resultado3 = $obj->ObtenerDatosPaciente($conx, $pid);

                    $respexistencia = $obj->ObtenerCantDatosPaciente($conx, $pid);



                    if ($respexistencia == 0) {

                        echo "Lo sentimos, no existe este paciente. Intente una <a href='index.php?acc=list_pacientes'>Nueva Búsqueda</a><br /><br />";
                    } else {

                        while ($info = $resultado3->fetch_array()) {

                            $nombre1 = $info['nombre1'];

                            $nombre2 = $info['nombre2'];

                            $apellido1 = $info['apellido1'];

                            $apellido2 = $info['apellido2'];

                            $fechanac = $info['fechanac'];

                            $sistemanum = $info['sistemanum'];

                            $estaturacm0 = $info['estaturacm0'];

                            $pesoactuallbs0 = $info['pesoactuallbs0'];

                            $estaturapies = $info['estaturapies'];

                            $estaturapulgadas = $info['estaturapulgadas'];

                            $pesoactuallbs = $info['pesoactuallbs'];

                            $estaturacm = $info['estaturacm'];

                            $pesoactualkg = $info['pesoactualkg'];

                            $pesoideal = $info['pesoideal'];

                            $porcentajedegrasa = $info['porcentajedegrasa'];

                            $nuevocuestionarioid = $info['nuevocuestionarioid'];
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
                        }



                        if ($sistemanum == "sistnum1") {

                            $cuantaspulgadas = $estaturapies * 12;

                            $alturatotal = $cuantaspulgadas + $estaturapulgadas;

                            $estaturacuad = $alturatotal * $alturatotal;

                            $imcc = $pesoactuallbs / $estaturacuad * 703;

                            $imcc = number_format($imcc, 1, '.', '');
                        }



                        if ($sistemanum == "sistnum2") {

                            $estatm = $estaturacm / 100;

                            $estatcuad = $estatm * $estatm;

                            $imcc = $pesoactualkg / $estatcuad;

                            $imcc = number_format($imcc, 1, '.', '');
                        }



                        $resultado4 = $obj->ObtenerComplementoDiagnostico($conx, $pid);

                        $resversiexiste = $obj->ObtenerCantComplementoDiagnostico($conx, $pid);
            ?>
                        <div class="contenidoarriba">
                            <div align='center'>
                                <span class="form-title">Modificar Reporte Operatorio - Cirugía <b><?php echo "$nombre1 $nombre2 $apellido1 $apellido2" ?></b></span>
                            </div>
                            <div class="action-buttons">
                                <a href='index.php?acc=vReportes_Operatorios&pid=<?php echo $pid ?>' class="btn-primary">VER REPORTES OP.</a>
                                <a href='index.php?acc=exp&pid=<?php echo $pid ?>' class="btn-secondary">VER EXPEDIENTE</a>
                            </div>
                            <div align='center'>
                                <span class="form-label">Reporte del <?php echo fechaok($fecha) ?> Por <b> <?php echo "$mostrarusuario ($esteuser) " ?></b></span>
                            </div>
                        </div>
                        <?php
                        if ($resversiexiste == 0) {
                            $complementodiagnostico1acirugia = "";
                        } else {
                            while ($datos1acirugia = $resultado4->fetch_array()) {
                                $complementodiagnostico1acirugia = $datos1acirugia['complementodiagnostico1a'];
                            }
                        }
                        if ($nuevocuestionarioid != "") {
                            $resultado5 = $obj->ObtenerDatosCuestionario($con, $nuevocuestionarioid);
                            $resdatoscuestionario = $obj->ObtenerCantDatosCuestionario($conx, $nuevocuestionarioid);
                            if ($resdatoscuestionario == 0) {
                                //vacio
                            } else {
                                while ($datos = $resultado5->fetch_array()) {
                                    $diabetes = trim($datos['diabetes']);
                                    $hipertension = trim($datos['hipertension']);
                                    $grasas = trim($datos['grasas']);
                                    $articulares = trim($datos['articulares']);
                                    $ronca = trim($datos['ronca']);
                                    $seduerme = trim($datos['seduerme']);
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
                        // $vercirugiafecha = unresmas(mysqli_query($conx, "select max(fechacirugia) from cirugias where pid='$pid'"), 0);
                        // $resultado6 = $obj->ObtenerCirugiaID($conx, $vercirugiafecha, $pid);
                        // $resvercirugiaid = $obj->ObtenerCantCirugiaID($conx, $vercirugiafecha, $pid);
                        $datos_cirugia = $obj->ObtenerDatosCirugia($conx, $id_cirugia);
                        $resvercirugiaid = mysqli_num_rows($datos_cirugia);
                        $tipodecirugia = null;

                        if ($datos_cirugia && $datos_cirugia->num_rows > 0) {
                            while ($fila = $datos_cirugia->fetch_array()) {
                                $tipodecirugia = $fila['tipodecirugia'];
                            }
                        }

                        if (empty($tipodecirugia) || empty($id_cirugia)) {
                            $sql = "SELECT tipodecirugia, hospital 
                                            FROM cirugias 
                                            WHERE pid= '$pid' AND fechacirugia BETWEEN '$fecha2_un_dia_antes' AND '$fecha2'
                                            ORDER BY id DESC 
                                            LIMIT 1";
                            $rescirugia = mysqli_query($conx, $sql);

                            if ($rescirugia && $fila2 = $rescirugia->fetch_array()) {
                                $tipodecirugia = $fila2['tipodecirugia'];
                                $hospital = $fila2['hospital'];
                            } else {
                                $tipodecirugia = "-";
                                $hospital = "";
                            }
                            $resvercirugiaid = mysqli_num_rows($rescirugia);
                        }
                        ?>
                        <div class="contenidotodo">
                            <div class="contenidoform">
                                <?php
                                if ($resvercirugiaid == 0) {
                                    echo "<div align='center'>
                                        <span class='form-label'>No se puede modificar un Reporte Operatorio ya que no existe una Cirugía programada para este paciente. <br>
                                        Por favor <a href='index.php?acc=vAdd'>AGREGAR</a> la Cirugía antes de modificar el Reporte Operatorio.
                                        </span>
                                    </div>";
                                } else {
                                    // $cirugiaid = unresmas($resultado6, 0);
                                    $resultado7 = $obj->ObtenerDatosCirugia($conx, $id_cirugia);
                                    $conteoresultado7 = mysqli_num_rows($resultado7);
                                    if ($conteoresultado7 > 0) {
                                        while ($datoscirugia = $resultado7->fetch_array()) {
                                            $fechacirugia = $datoscirugia['fechacirugia'];
                                            $fechabuena = fechaok($fechacirugia);
                                            $desde = $datoscirugia['desde'];
                                            $hasta = $datoscirugia['hasta'];
                                            $tipodecirugia = $datoscirugia['tipodecirugia'];
                                            $cirujanoprincipal = $datoscirugia['cirujanoprincipal'];
                                            $primerayudante = $datoscirugia['primerayudante'];
                                            $segundoayudante = $datoscirugia['segundoayudante'];
                                            $anestesiologo = $datoscirugia['anestesiologo'];
                                            $enfermera = $datoscirugia['enfermera'];
                                            $hospital = $datoscirugia['hospital'];
                                        }
                                    }
                                    // $horas = array("00","01","02","03","04","05","06","07","08","09","10","11","12","13","14","15","16","17","18","19","20","21","22","23");
                                    // $minutos = array("00", "01", "02", "03", "04", "05", "06", "07", "08", "09", "10", "11", "12", "13", "14", "15", "16", "17", "18", "19", 
                                    // "20", "21", "22", "23", "24", "25", "26", "27", "28", "29", "30", "31", "32", "33", "34", "35", "36", "37", "38", "39", "40", "41", "42", 
                                    // "43", "44", "45", "46", "47", "48", "49", "50", "51", "52", "53", "54", "55", "56", "57", "58", "59");
                                    $horas = range(0, 23);
                                    $horas = array_map(function ($n) {
                                        return str_pad($n, 2, '0', STR_PAD_LEFT);
                                    }, $horas);

                                    $minutos = range(0, 59);
                                    $minutos = array_map(function ($n) {
                                        return str_pad($n, 2, '0', STR_PAD_LEFT);
                                    }, $minutos);
                                    $horaSeparada_anestesia = explode(":", $anestesiadesdee);
                                    $hora_anestesia_desde = $horaSeparada_anestesia[0];
                                    $minutos_anestesia_desde = $horaSeparada_anestesia[1];
                                    $horaSeparada_anestesia2 = explode(":", $anestesiahastaa);
                                    $hora_anestesia_hasta = $horaSeparada_anestesia2[0];
                                    $minutos_anestesia_hasta = $horaSeparada_anestesia2[1];
                                    //
                                    $horaSeparada_operatorio = explode(":", $operatoriodesdee);
                                    $hora_operatorio_desde = $horaSeparada_operatorio[0];
                                    $minutos_operatorio_desde = $horaSeparada_operatorio[1];
                                    $horaSeparada_operatorio2 = explode(":", $operatoriohastaa);
                                    $hora_operatorio_hasta = $horaSeparada_operatorio2[0];
                                    $minutos_operatorio_hasta = $horaSeparada_operatorio2[1];

                                ?>
                                    <form>
                                        <div class="divspar">
                                            <div class="primero">
                                                <label for="" class="form-label">Fecha de la Cirugía</label>
                                                <input id="fechareporte" name="fechareporte" type="text" class="form-input" onclick='scwShow(this,event);' value='<?php echo $fecha ?>' readonly />
                                            </div>
                                            <div class="primero">
                                                <label for="" class="form-label">Cirujano</label>
                                                <input type="text" value="<?php echo $uno ?>" name="uno" id="uno" onkeyup="lookup_uno_reporte(this.value);" onblur="fill_uno_reporte(this.value);" class="form-input">
                                                <div class="suggestionsBox" id="suggestions_uno_reporte" style="display: none;">
                                                    <div class="suggestionList" id="autoSuggestionsList_uno_reporte">
                                                        &nbsp;
                                                    </div>
                                                </div>
                                            </div>
                                        </div><br>
                                        <div class="divspar">
                                            <div class="primero">
                                                <label for="" class="form-label">1er. Ayudante</label>
                                                <input type="text" value="<?php echo $dos ?>" name="dos" id="dos" onkeyup="lookup_dos_reporte(this.value);" onblur="fill_dos_reporte(this.value);" class="form-input">
                                                <div class="suggestionsBox" id="suggestions_dos_reporte" style="display: none;">
                                                    <div class="suggestionList" id="autoSuggestionsList_dos_reporte">
                                                        &nbsp;
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="primero">
                                                <label for="" class="form-label">2o. Ayudante</label>
                                                <input type="text" value="<?php echo $tres ?>" name="tres" id="tres" onkeyup="lookup_tres_reporte(this.value);" onblur="fill_tres_reporte(this.value);" class="form-input">
                                                <div class="suggestionsBox" id="suggestions_tres_reporte" style="display: none;">
                                                    <div class="suggestionList" id="autoSuggestionsList_tres_reporte">
                                                        &nbsp;
                                                    </div>
                                                </div>
                                            </div>
                                        </div><br>
                                        <div class="divspar">
                                            <div class="primero">
                                                <label for="" class="form-label">Anestesiólogo</label>
                                                <input type="text" value="<?php echo $cuatro ?>" name="cuatro" id="cuatro" onkeyup="lookup_cuatro_reporte(this.value);" onblur="fill_cuatro_reporte(this.value);" class="form-input" />
                                                <div class="suggestionsBox" id="suggestions_cuatro_reporte" style="display: none;">
                                                    <div class="suggestionList" id="autoSuggestionsList_cuatro_reporte">
                                                        &nbsp;
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="primero">
                                                <div class="divspar">
                                                    <div class="par">
                                                        <label for="" class="form-label">Instrumentista</label>
                                                        <input type="text" class="form-input" value="<?php echo $instrumentista ?>" name="cinco" id="cinco" onkeyup="lookup_cinco_reporte(this.value);" onblur="fill_cinco_reporte(this.value);">
                                                        <div class="suggestionsBox" id="suggestions_cinco_reporte" style="display: none;">
                                                            <div class="suggestionList" id="autoSuggestionsList_cinco_reporte">
                                                                &nbsp;
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="par">
                                                        <label for="" class="form-label">Hospital</label>
                                                        <input type="text" value="<?php echo $hospital ?>" class="form-input" readonly>
                                                    </div>
                                                </div>
                                            </div>
                                        </div><br>
                                        <div class="divspar">
                                            <div class="primero">
                                                <label for="" class="form-label">Tiempo de Anestesia</label>
                                                <input type="text" name="tiempoanestesia" id="tiempoanestesia" class="form-input" readonly>
                                                <div class="divspar">
                                                    <div class="par">
                                                        <label for="" class="form-label">Hora Inicio</label>
                                                        <div class="divspar">
                                                            <select name="anestesiadesdeehoras" id="anestesiadesdeehoras" class="form-select">
                                                                <?php
                                                                for ($i = 0; $i < count($horas); $i++) {
                                                                    if ($hora_anestesia_desde == $horas[$i]) {
                                                                        echo "<option value='$horas[$i]' selected>$horas[$i]</option>";
                                                                    } else {
                                                                        echo "<option value='$horas[$i]'>$horas[$i]</option>";
                                                                    }
                                                                }
                                                                ?>
                                                            </select>
                                                            <select name="anestesiadesdeemin" id="anestesiadesdeemin" class="form-select">
                                                                <?php
                                                                for ($i = 0; $i < count($minutos); $i++) {
                                                                    if ($minutos_anestesia_desde == $minutos[$i]) {
                                                                        echo "<option value='" . $minutos[$i] . "' selected>" . $minutos[$i] . "</option>";
                                                                    } else {
                                                                        echo "<option value='" . $minutos[$i] . "'>" . $minutos[$i] . "</option>";
                                                                    }
                                                                }
                                                                ?>
                                                            </select>
                                                        </div>
                                                    </div>
                                                    <div class="par">
                                                        <label for="" class="form-label">Hora Final</label>
                                                        <div class="divspar">
                                                            <select name="anestesiahastaahoras" id="anestesiahastaahoras" class="form-select">
                                                                <?php
                                                                for ($i = 0; $i < count($horas); $i++) {

                                                                    if ($hora_anestesia_hasta == $horas[$i]) {

                                                                        echo "<option value='" . $horas[$i] . "' selected>" . $horas[$i] . "</option>";
                                                                    } else {

                                                                        echo "<option value='" . $horas[$i] . "'>" . $horas[$i] . "</option>";
                                                                    }
                                                                }
                                                                ?>
                                                            </select>
                                                            <select name="anestesiahastaamin" id="anestesiahastaamin" class="form-select" onchange="minutosanestesia();">
                                                                <?php
                                                                for ($i = 0; $i < count($minutos); $i++) {
                                                                    if ($minutos_anestesia_hasta == $minutos[$i]) {
                                                                        echo "<option value='" . $minutos[$i] . "' selected>" . $minutos[$i] . "</option>";
                                                                    } else {
                                                                        echo "<option value='" . $minutos[$i] . "'>" . $minutos[$i] . "</option>";
                                                                    }
                                                                }
                                                                ?>
                                                            </select>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="primero">
                                                <label for="" class="form-label">Tiempo Operatorio</label>
                                                <input type="text" name="tiempooperatorio" id="tiempooperatorio" class="form-input" readonly>

                                                <div class="divspar">

                                                    <div class="par">
                                                        <label for="" class="form-label">Hora Inicio</label>
                                                        <div class="divspar">
                                                            <select name="operatoriodesdeehoras" id="operatoriodesdeehoras" class="form-select">

                                                                <?php
                                                                for ($i = 0; $i < count($horas); $i++) {

                                                                    if ($hora_operatorio_desde == $horas[$i]) {

                                                                        echo "<option value='" . $horas[$i] . "' selected>" . $horas[$i] . "</option>";
                                                                    } else {

                                                                        echo "<option value='" . $horas[$i] . "'>" . $horas[$i] . "</option>";
                                                                    }
                                                                }
                                                                ?>
                                                            </select>
                                                            <select name="operatoriodesdeemin" id="operatoriodesdeemin" class="form-select">

                                                                <?php
                                                                for ($i = 0; $i < count($minutos); $i++) {

                                                                    if ($minutos_operatorio_desde == $minutos[$i]) {

                                                                        echo "<option value='" . $minutos[$i] . "' selected>" . $minutos[$i] . "</option>";
                                                                    } else {

                                                                        echo "<option value='" . $minutos[$i] . "'>" . $minutos[$i] . "</option>";
                                                                    }
                                                                }
                                                                ?>
                                                            </select>
                                                        </div>
                                                    </div>
                                                    <div class="par">
                                                        <label for="" class="form-label">Hora Final</label>
                                                        <div class="divspar">
                                                            <select name="operatoriohastaahoras" id="operatoriohastaahoras" class="form-select">

                                                                <?php
                                                                for ($i = 0; $i < count($horas); $i++) {

                                                                    if ($hora_operatorio_hasta == $horas[$i]) {

                                                                        echo "<option value='" . $horas[$i] . "' selected>" . $horas[$i] . "</option>";
                                                                    } else {

                                                                        echo "<option value='" . $horas[$i] . "'>" . $horas[$i] . "</option>";
                                                                    }
                                                                }
                                                                ?>
                                                            </select>
                                                            <select name="operatoriohastaamin" id="operatoriohastaamin" class="form-select" onchange="minutosoperatorio();">
                                                                <?php
                                                                for ($i = 0; $i < count($minutos); $i++) {

                                                                    if ($minutos_operatorio_hasta == $minutos[$i]) {

                                                                        echo "<option value='" . $minutos[$i] . "' selected>" . $minutos[$i] . "</option>";
                                                                    } else {

                                                                        echo "<option value='" . $minutos[$i] . "'>" . $minutos[$i] . "</option>";
                                                                    }
                                                                }
                                                                ?>
                                                            </select>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div><br>
                                        <div class="divspar">
                                            <div class="primero">
                                                <label for="" class="form-label">Dx Preoperatorio</label>
                                                <textarea name="preoperatorio" id="preoperatorio" class="form-input textarea"><?php echo $preoperatorio ?></textarea>
                                            </div>
                                            <div class="primero">
                                                <label for="" class="form-label">Complemento Dx Preoperatorio</label>
                                                <input type='text' name='dxpreopnew' id='dxpreopnew' class='form-input' value='<?php echo $dxpreopnew ?>'>
                                            </div>
                                        </div><br>
                                        <div class="divspar">
                                            <div class="primero">

                                                <div class="par">
                                                    <?php
                                                    if ($resvercirugiaid > 0) {
                                                        echo "<label class='form-label'>Operación practicada: $tipodecirugia +</label>
                                                            <input type='text' name='otracirugia' id='otracirugia' class='form-input' value='$otracirugia'>";
                                                    } else {
                                                        echo "<input type='hidden' name='otracirugia' id='otracirugia' value='' class='form-input'>";
                                                    }
                                                    ?>
                                                </div>
                                                <div class="par menor">
                                                    <label for="" class="form-label">Código</label>
                                                    <input type="text" name="codigo" id="codigo" class="form-input" value="<?php echo $codigo ?>">
                                                </div>

                                            </div>
                                            <div class="primero">
                                                <label for="" class="form-label">Diagnóstico Post-Operatorio</label>
                                                <textarea name='postoperatorio' id='postoperatorio' class="form-input textarea"><?php echo $postoperatorio ?></textarea>
                                            </div>
                                        </div><br>
                                        <div class="divspar">
                                            <div class="primero">
                                                <label class="form-label">Hallazgos Operatorios</label>
                                                <textarea name="hallazgo" id="hallazgo" class="form-input textarea2"><?php echo $hallazgo ?></textarea>
                                            </div>
                                            <div class="primero">
                                                <label class="form-label">Hallazgos Operatorios</label><span id='hacerdiv'></span>
                                                <div class="otroflex">
                                                    <?php
                                                    if ($rol == 1 || $rol == 2 || $rol == 10) {
                                                        $resultado8 = $obj->ObtenerHallazgosAll($conx);
                                                        $resverrap = $obj->ObtenerCantHallazgosAll($conx);
                                                        if ($resverrap == 0) {
                                                            echo "<a class='sobree'>Sin hallazgos</a>";
                                                        } else {
                                                            while ($datoss = $resultado8->fetch_array()) {
                                                                $numero = $datoss['id'];
                                                                $nombre = $datoss['nombre'];
                                                                echo "<a href=javascript:hallazgos_reportes('" . $numero . "') class='sobree'>" . $nombre . "</a><br /><br/>";
                                                            }
                                                        }
                                                    } else {
                                                        $resultado9 = $obj->ObtenerEspecialidadesMedico($conx, $id_medico);
                                                        while ($datos = $resultado9->fetch_array()) {
                                                            $id_especialidad = $datos['id_especialidad'];
                                                            $resultado10 = $obj->ObtenerHallazgosUser($conx, $user, $id_especialidad);
                                                            $resverrap = $obj->ObtenerCantHallazgosUser($conx, $user, $id_especialidad);
                                                            if ($resverrap == 0) {
                                                                echo "<a class='sobree'>Sin hallazgos</a>";
                                                            } else {
                                                                while ($datoss = $resultado10->fetch_array()) {
                                                                    $numero = $datoss['id'];
                                                                    $nombre = $datoss['nombre'];
                                                                    echo "<a href=javascript:hallazgos_reportes('" . $numero . "') class='sobree'>" . $nombre . "</a><br /><br/>";
                                                                }
                                                            }
                                                        }
                                                    }
                                                    ?>
                                                </div>
                                            </div>
                                        </div><br>
                                        <div class="divspar">
                                            <div class="primero">
                                                <label for="" class="form-label">Drenajes</label>
                                                <input type='text' name='drenajes' id='drenajes' value='<?php echo $drenajes ?>' class="form-input">
                                            </div>
                                            <div class="primero">
                                                <label for="" class="form-label">Especímenes remitidos al Lab.</label>
                                                <input type="text" name="especimenes" id="especimenes" class="form-input" value="<?php echo $especimenes ?>">
                                            </div>
                                        </div><br>
                                        <div class="divspar">
                                            <div class="primero">
                                                <label for="" class="form-label">Descripción de Técnicas Quirúrgicas</label>
                                                <textarea name="tecnica" id="tecnica" class="form-input textarea2"><?php echo $tecnica ?></textarea>
                                            </div>
                                            <div class="primero">
                                                <label for="" class="form-label">Técnicas Quirúrgicas
                                                    <span id='hacer2div'></span>
                                                </label>
                                                <div class="otroflex">
                                                    <?php
                                                    if ($rol == 1 || $rol == 2 || $rol == 10) {
                                                        $resultado11 = $obj->ObtenerTecnicasAll($conx);

                                                        $resverrap = $obj->ObtenerCantTecnicasAll($conx);



                                                        if ($resverrap == 0) {

                                                            echo "<a class='sobree'>Sin Técnicas.</a>";
                                                        } else {

                                                            while ($datoss = $resultado11->fetch_array()) {

                                                                $numero = $datoss['id'];

                                                                $nombre = $datoss['nombre'];

                                                                echo "<a href=javascript:tecnicas_reportes('" . $numero . "') class='sobree'>" . $nombre . "</a><br /><br/>";
                                                            }
                                                        }
                                                    } else {
                                                        $resultado12 = $obj->ObtenerEspecialidadesMedico($conx, $id_medico);

                                                        while ($datos = $resultado12->fetch_array()) {

                                                            $id_especialidad = $datos['id_especialidad'];



                                                            $resultado13 = $obj->ObtenerTecnicasUser($conx, $user, $id_especialidad);

                                                            $resverrap = $obj->ObtenerCantTecnicasUser($conx, $user, $id_especialidad);



                                                            if ($resverrap == 0) {

                                                                echo "<a class='sobree'>Sin Técnicas.</a>";
                                                            } else {

                                                                while ($datoss = $resultado13->fetch_array()) {

                                                                    $numero = $datoss['id'];

                                                                    $nombre = $datoss['nombre'];

                                                                    echo "<a href=javascript:tecnicas_reportes('" . $numero . "') class='sobree'>" . $nombre . "</a><br /><br/>";
                                                                }
                                                            }
                                                        }
                                                    }
                                                    ?>
                                                </div>
                                            </div>
                                        </div><br>
                                        <div class="divspar">
                                            <div class="primero">
                                                <label for="" class="form-label">Nombre del paciente</label>
                                                <input type="text" name="paciente" id="paciente" class="form-input"
                                                    value="<?php echo "$nombre1 $nombre2 $apellido1 $apellido2" ?>" readonly>
                                                <label for="" class="form-label">No. Habitación</label>
                                                <input type='text' name='habitacion' id='habitacion' class='form-input' value="<?php echo $habitacion ?>">
                                                <label for="" class="form-label">No. de Registro</label>
                                                <input type='text' name='registro' id='registro' class='form-input' value='<?php echo $registro ?>'>
                                            </div>
                                            <div class="primero">
                                                <?php
                                                if ($rol == 1 || $rol == 2 || $user == $esteuser) {
                                                    echo "<label class='form-label'>Observaciones Adicionales (Uso Interno)</label>";
                                                    echo "<textarea name='observaciones' id='observaciones' class='form-input textarea2'>$observaciones</textarea>";
                                                    echo "<br /><br />";
                                                } else {

                                                    echo "<input type='hidden' name='observaciones' id='observaciones' value='$observaciones' class='form-input textarea2'>";
                                                }
                                                ?>
                                            </div>
                                        </div><br>
                                        <?php
                                        if ($resvercirugiaid == 0) {
                                        } else {
                                            echo <<<ESTEBOTON
                                                <div align="center">
                                                    <input type="hidden" name="id" id="id" value="$id">
                                                    <input type="hidden" name="id_cirugia" id="id_cirugia" value="$id_cirugia">
                                                    <input type="button" value="Modificar Reporte" name="modboton" id="modboton" class="submit-button" onclick="modReporteOperatorio(this.form);">
                                                </div><br />
                                            ESTEBOTON;
                                        }
                                        echo <<<ESTEBOTON
                                            <div align="center">
                                                <span id="mensajes"></span> <span id="mensajes2" style="color:#fff;"></span>
                                            </div>
                                        ESTEBOTON;
                                        ?>
                                    </form>
                                <?php
                                }
                                ?>
                            </div>
                        </div>
            <?php
                    }
                }
            } else {
                echo "<script>top.location.replace('../../index.php?acc=vlogin');</script>";
            }
            if ($resvercirugiaid > 0) {

                echo <<<ESTOSSCRIPTS
    
                    <script>
    
                        $("#anestesiadesdee, #anestesiahastaa").timePicker({endTime: new Date(0, 0, 0, 23, 55, 0),step: 5});
    
                        var oldTime = $.timePicker("#anestesiadesdee").getTime();
    
    
    
                        $("#anestesiahastaa").change(function() {
    
                        if($.timePicker("#anestesiadesdee").getTime() > $.timePicker(this).getTime()) {
    
                            $(this).addClass("error_date_op");
    
                        }
    
                        else {
    
                            $(this).removeClass("error_date_op");
    
                        }
    
                        });
    
                    </script>
    
    
    
                    <script>
    
                        $("#operatoriodesdee, #operatoriohastaa").timePicker({endTime: new Date(0, 0, 0, 23, 55, 0),step: 5});
    
                        var oldTime = $.timePicker("#operatoriodesdee").getTime();
    
    
    
                        $("#operatoriohastaa").change(function() {
    
                        if($.timePicker("#operatoriodesdee").getTime() > $.timePicker(this).getTime()) {
    
                            $(this).addClass("error_date_op");
    
                        }
    
                        else {
    
                            $(this).removeClass("error_date_op");
    
                        }
    
                        });
    
                    </script>
    
                ESTOSSCRIPTS;
            }
            ?>
        </div>
    </div>
    <script>
        minutosanestesia();

        minutosoperatorio();
    </script>
    <script type="text/javascript" src="./assets/js/reportes_operatorios/modReporteOperatorio.js"></script>
</body>

</html>