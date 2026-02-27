<?php
session_start();
require('../../models/conexion-latin1.php');
require('../../controllers/functions.php');
require('../../models/reportes_operatorios/mReportesO.php');
$obj = new Reportes();
if (isset($_POST['id_cirugia']) && isset($_POST['pid'])) {
    // Definir zona horaria y fecha
    date_default_timezone_set('America/El_Salvador');

    $fechadehoyy = date('Y-m-d');
    // Datos recibidos por POST
    $id_cirugia = $_POST['id_cirugia'];
    $pid = $_POST['pid'];
    $resultado1 = $obj->ObtenerDatosPaciente($conx, $pid);
    $respexistencia = $obj->ObtenerCantDatosPaciente($conx, $pid);
    if ($respexistencia == 0) {
        echo "<div class='form-title'>Lo sentimos, no existe este paciente. Intente una <a href='index.php?acc=list_pacientes'>Nueva Búsqueda</a></div>";
    } else {
        // Consulta a base de datos
        $datosCirugia = $obj->seleccionarCirugiaPorID($conx, $id_cirugia);
        while ($data = $datosCirugia->fetch_array()) {
            $id_cirugia = $data['id'];
            $tipodecirugia = $data['tipodecirugia'];
            $nombre_especifico = $data['nombre_especifico'];
            $cirujanoPrinicipal = $data['cirujanoprincipal'];
            $primerAyudante = $data['primerayudante'];
            $segundoAyudante = $data['segundoayudante'];
            $anestesiologo = $data['anestesiologo'];
            $enfermera = $data['enfermera'];
            $hospital = $data['hospital'];
            $asesor = $data['asesor'];
            $fechacirugia = $data['fechacirugia'];
        }
        // Datos del paciente
        while ($info = $resultado1->fetch_array()) {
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
        $resultado2 = $obj->ObtenerComplementoDiagnostico($conx, $pid);

        $resversiexiste = $obj->ObtenerCantComplementoDiagnostico($conx, $pid);
        if ($resversiexiste == 0) {
            $complementodiagnostico1acirugia = "";
        } else {
            while ($datos1acirugia = $resultado2->fetch_array()) {
                $complementodiagnostico1acirugia = $datos1acirugia['complementodiagnostico1a'];
            }
        }
        if ($nuevocuestionarioid != "") {
            $resultado3 = $obj->ObtenerDatosCuestionario($conx, $nuevocuestionarioid);
            $resdatoscuestionario = $obj->ObtenerCantDatosCuestionario($conx, $nuevocuestionarioid);

            if ($resdatoscuestionario == 0) {
            } else {
                while ($datos = $resultado3->fetch_array()) {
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
        $resvercirugiaid = $obj->ObtenerCantCirugiaID($conx, $fechacirugia, $pid);
        //Datos del personal.
        //Nombre de medicos y personal de cirugia
        $nombrecirujano = unresmas(mysqli_query($conx, "select nombre from medicos where login='$cirujanoPrinicipal'"), 0);
        if ($primerAyudante != "") {
            $nombreprimer = unresmas(mysqli_query($conx, "select nombre from medicos where login='$primerAyudante'"), 0);
        } else {
            $nombreprimer = "";
        }
        if ($segundoAyudante != "") {
            $nombresegundo = unresmas(mysqli_query($conx, "select nombre from medicos where login='$segundoAyudante'"), 0);
        } else {
            $nombresegundo = "";
        }
        if ($anestesiologo != "") {
            $nombreanestesiologo = unresmas(mysqli_query($conx, "select nombre from medicos where login='$anestesiologo'"), 0);
        } else {
            $nombreanestesiologo = "";
        }

        if ($enfermera != "") {
            $nombreenfermera = unresmas(mysqli_query($conx, "select nombre from medicos where login='$enfermera'"), 0);
        } else {
            $nombreenfermera = "";
        }
?>
        <form>
            <div class="divspar">
                <div class="primero">
                    <label for="" class="form-label">Fecha de la Cirugía</label>
                    <input class="form-input" id="fechareporte" name="fechareporte" type="text" onclick='scwShow(this,event);' value='<?php echo $fechadehoyy ?>' readonly>
                </div>
                <div class="primero">
                    <label for="" class="form-label">Cirujano</label>
                    <input type="text" class="form-input" value="<?php echo $nombrecirujano ?>" name="uno" id="uno" onkeyup="lookup_uno_reporte(this.value);" onblur="fill_uno_reporte(this.value);">
                    <div class="suggestionsBox" id="suggestions_uno_reporte" style="display: none;">
                        <div class="suggestionList" id="autoSuggestionsList_uno_reporte">
                            &nbsp;
                        </div>
                    </div>
                </div>
            </div><br>
            <div class="divspar">
                <div class="primero">
                    <label for="" class="form-label">1er Ayudante</label>
                    <input type="text" class="form-input" value="<?php echo $nombreprimer ?>" name="dos" id="dos" onkeyup="lookup_dos_reporte(this.value);" onblur="fill_dos_reporte(this.value);">
                    <div class="suggestionsBox" id="suggestions_dos_reporte" style="display: none;">
                        <div class="suggestionList" id="autoSuggestionsList_dos_reporte">
                            &nbsp;
                        </div>
                    </div>
                </div>
                <div class="primero">
                    <label for="" class="form-label">2o Ayudante</label>
                    <input type="text" class="form-input" value="<?php echo $nombresegundo ?>" name="tres" id="tres" onkeyup="lookup_tres_reporte(this.value);" onblur="fill_tres_reporte(this.value);">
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
                    <input type="text" class="form-input" value="<?php echo $nombreanestesiologo ?>" name="cuatro" id="cuatro" onkeyup="lookup_cuatro_reporte(this.value);" onblur="fill_cuatro_reporte(this.value);">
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
                            <input type="text" class="form-input" value="<?php echo $nombreenfermera ?>" name="cinco" id="cinco" onkeyup="lookup_cinco_reporte(this.value);" onblur="fill_cinco_reporte(this.value);">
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
                                    <option value=""></option>
                                    <?php
                                    for ($i = 0; $i <= 23; $i++) {

                                        $formattedNumber = sprintf('%02d', $i);

                                        echo "<option value='" . $formattedNumber . "'>" . $formattedNumber . "</option>";
                                    }
                                    ?>
                                </select>
                                <select name="anestesiadesdeemin" id="anestesiadesdeemin" class="form-select">
                                    <option value=""></option>
                                    <?php
                                    for ($i = 0; $i <= 59; $i++) {

                                        $formattedNumber = sprintf('%02d', $i);

                                        echo "<option value='" . $formattedNumber . "'>" . $formattedNumber . "</option>";
                                    }
                                    ?>
                                </select>
                            </div>
                        </div>
                        <div class="par">
                            <label for="" class="form-label">Hora Final</label>
                            <div class="divspar">
                                <select name="anestesiahastaahoras" id="anestesiahastaahoras" class="form-select">
                                    <option value=""></option>
                                    <?php
                                    for ($i = 0; $i <= 23; $i++) {

                                        $formattedNumber = sprintf('%02d', $i);

                                        echo "<option value='" . $formattedNumber . "'>" . $formattedNumber . "</option>";
                                    }
                                    ?>
                                </select>
                                <select name="anestesiahastaamin" id="anestesiahastaamin" class="form-select" onchange="minutosanestesia();">
                                    <option value=""></option>
                                    <?php
                                    for ($i = 0; $i <= 59; $i++) {

                                        $formattedNumber = sprintf('%02d', $i);

                                        echo "<option value='" . $formattedNumber . "'>" . $formattedNumber . "</option>";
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
                                    <option value=""></option>
                                    <?php
                                    for ($i = 0; $i <= 23; $i++) {

                                        $formattedNumber = sprintf('%02d', $i);

                                        echo "<option value='" . $formattedNumber . "'>" . $formattedNumber . "</option>";
                                    }
                                    ?>
                                </select>
                                <select name="operatoriodesdeemin" id="operatoriodesdeemin" class="form-select">
                                    <option value=""></option>
                                    <?php
                                    for ($i = 0; $i <= 59; $i++) {

                                        $formattedNumber = sprintf('%02d', $i);

                                        echo "<option value='" . $formattedNumber . "'>" . $formattedNumber . "</option>";
                                    }
                                    ?>
                                </select>
                            </div>
                        </div>
                        <div class="par">
                            <label for="" class="form-label">Hora Final</label>
                            <div class="divspar">
                                <select name="operatoriohastaahoras" id="operatoriohastaahoras" class="form-select">
                                    <option value=""></option>
                                    <?php
                                    for ($i = 0; $i <= 23; $i++) {

                                        $formattedNumber = sprintf('%02d', $i);

                                        echo "<option value='" . $formattedNumber . "'>" . $formattedNumber . "</option>";
                                    }
                                    ?>
                                </select>
                                <select name="operatoriohastaamin" id="operatoriohastaamin" class="form-select" onchange="minutosoperatorio();">
                                    <option value=""></option>
                                    <?php
                                    for ($i = 0; $i <= 59; $i++) {

                                        $formattedNumber = sprintf('%02d', $i);

                                        echo "<option value='" . $formattedNumber . "'>" . $formattedNumber . "</option>";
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
                    <?php
                    $preoperatorio = "";
                    $postoperatorio = "";
                    ?>
                    <label for="" class="form-label">Preoperatorio</label>
                    <?php
                    if ($diabetes == "si") {
                        $preoperatorio .= " -Diabetes Mellitus- ";
                        $postoperatorio .= " -Diabetes Mellitus- ";
                    }
                    if ($hipertension == "si") {
                        $preoperatorio .= " -Hipertensión Arterial- ";
                        $postoperatorio .= " -Hipertensión Arterial- ";
                    }
                    if ($grasas == "si") {
                        $preoperatorio .= " -Dislipidemias- ";
                        $postoperatorio .= " -Dislipidemias- ";
                    }
                    if ($articulares == "si") {
                        $preoperatorio .= " -Artropatía- ";
                        $postoperatorio .= " -Artropatía- ";
                    }
                    if ($ronca == "si" && $seduerme == "si") {
                        $preoperatorio .= " -Apnea del Sueño- ";
                        $postoperatorio .= " -Apnea del Sueño- ";
                    }
                    $preoperatorio .= $complementodiagnostico1acirugia;
                    $postoperatorio .= $complementodiagnostico1acirugia;
                    ?>
                    <textarea name="preoperatorio" id="preoperatorio" class="form-input textarea"><?php echo $preoperatorio ?></textarea>
                </div>
                <div class="primero">
                    <label for="" class="form-label">Complemento Dx. Preoperatorio</label>
                    <input type='text' name='dxpreopnew' id='dxpreopnew' class="form-input">
                </div>
            </div><br>
            <div class="divspar">
                <div class="primero">
                    <div class="par">
                        <?php
                        if ($resvercirugiaid > 0) {
                            echo "<label class='form-label'>Operación practicada: $tipodecirugia +</label>
                                <input type='text' name='otracirugia' id='otracirugia' class='form-input'>";
                        } else {
                            echo "<input type='hidden' name='otracirugia' id='otracirugia' value='' class='form-input'>";
                        }
                        ?>
                    </div>
                    <div class="par menor">
                        <label for="" class="form-label">Código</label>
                        <input type="text" name="codigo" id="codigo" class="form-input">
                    </div>
                </div>
                <div class="primero">
                    <label for="" class="form-label">Diagnóstico Post-Operatorio</label>
                    <textarea name='postoperatorio' id='postoperatorio' class="form-input textarea"><?php echo $postoperatorio ?></textarea>
                </div>
            </div><br>
            <div class="divspar">
                <div class="primero">
                    <label for="" class="form-label">Hallazgos Operatorios</label>
                    <textarea name="hallazgo" id="hallazgo" class="form-input textarea textarea2"></textarea>
                </div>
                <div class="primero">
                    <label class="form-label">Hallazgos Operatorios</label><span id='hacerdiv'></span>
                    <div class="otroflex">
                        <?php
                        $rol = $_SESSION['vsRol'];
                        if ($rol == 1 || $rol == 2 || $rol == 10) {
                            $resultado6 = $obj->ObtenerHallazgosAll($conx);
                            $resverrap = $obj->ObtenerCantHallazgosAll($conx);
                            if ($resverrap == 0) {
                                echo "Sin hallazgos ";
                            } else {
                                while ($datoss = $resultado6->fetch_array()) {
                                    $numero = $datoss['id'];
                                    $nombre = $datoss['nombre'];
                                    echo "<a href=javascript:hallazgos_reportes('" . $numero . "') class='sobree'>" . $nombre . "</a><br>";
                                }
                            }
                        } else {
                            $resultado7 = $obj->ObtenerEspecialidadesMedico($conx, $id_medico);
                            while ($datos = $resultado7->fetch_array()) {
                                $id_especialidad = $datos['id_especialidad'];
                                $resultado8 = $obj->ObtenerHallazgosUser($conx, $user, $id_especialidad);
                                $resverrap = $obj->ObtenerCantHallazgosUser($conx, $user, $id_especialidad);
                                if ($resverrap == 0) {
                                    echo "<a class='sobree'>Sin hallazgos</a>";
                                } else {
                                    while ($datoss = $resultado8->fetch_array()) {
                                        $numero = $datoss['id'];
                                        $nombre = $datoss['nombre'];
                                        echo "<a href=javascript:hallazgos_reportes('" . $numero . "') class='sobree'>" . $nombre . "</a><br>";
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
                    <label class="form-label">Drenajes</label>
                    <input type="text" name="drenajes" id="drenajes" class="form-input">
                </div>
                <div class="primero">
                    <label for="" class="form-label">Especímenes remitidos al Lab.</label>
                    <input type="text" name="especimenes" id="especimenes" class="form-input">
                </div>
            </div><br>
            <div class="divspar">
                <div class="primero">
                    <label for="" class="form-label">Descripción de Técnicas Quirúrgicas</label>
                    <textarea name="tecnica" id="tecnica" class="form-input textarea2"></textarea>
                </div>
                <div class="primero">
                    <label for="" class="form-label">Técnicas Quirúrgicas</label>
                    <div class="otroflex">
                        <?php
                        if ($rol == 1 || $rol == 2 || $rol == 10) {
                            $resultado6 = $obj->ObtenerTecnicasAll($conx);
                            $resverrap = $obj->ObtenerCantTecnicasAll($conx);

                            if ($resverrap == 0) {
                                echo "Sin Técnicas.";
                            } else {
                                while ($datoss = $resultado6->fetch_array()) {
                                    $numero = $datoss['id'];
                                    $nombre = $datoss['nombre'];
                                    echo "<a href=javascript:tecnicas_reportes('" . $numero . "') class='sobree'>" . $nombre . "</a><br /><br/>";
                                }
                            }
                        } else {
                            $resultado7 = $obj->ObtenerEspecialidadesMedico($conx, $id_medico);
                            while ($datos = $resultado7->fetch_array()) {
                                $id_especialidad = $datos['id_especialidad'];
                                $resultado8 = $obj->ObtenerTecnicasUser($conx, $user, $id_especialidad);
                                $resverrap = $obj->ObtenerCantTecnicasUser($conx, $user, $id_especialidad);
                                if ($resverrap == 0) {
                                    echo "Sin Técnicas.";
                                } else {
                                    while ($datoss = $resultado8->fetch_array()) {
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
                    <input type='text' name='habitacion' id='habitacion' class='form-input'>
                    <label for="" class="form-label">No. de Registro</label>
                    <input type='text' name='registro' id='registro' class='form-input'>
                </div>
                <div class="primero">
                    <label for="" class="form-label">Observaciones Adicionales (Uso Interno)</label>
                    <textarea name='observaciones' id='observaciones' class="form-input textarea2"></textarea>
                </div>
            </div><br>
            <?php
            if ($resvercirugiaid == 0) {
            } else {
                echo <<<ESTEBOTON
                    <input type="hidden" name="pid" id="pid" value="$pid">
                    <input type="hidden" name="id_cirugia" id="id_cirugia" value="$id_cirugia">
                    <input type="button" value="Agregar Reporte" name="addboton" id="addboton" class="submit-button finals" 
                    onclick="addReporteOperatorio(this.form);">
                ESTEBOTON;
            }
            echo <<<ESTEBOTON
                <div align="center">
                    <span id="mensajes"></span> <span id="mensajes2" style="color:#fff;"></span>
                </div>
            ESTEBOTON;
            ?>
        </form>

        <script>
            $("#anestesiadesdee, #anestesiahastaa").timePicker({
                endTime: new Date(0, 0, 0, 23, 55, 0),
                step: 5
            });

            var oldTime = $.timePicker("#anestesiadesdee").getTime();



            $("#anestesiahastaa").change(function() {

                if ($.timePicker("#anestesiadesdee").getTime() > $.timePicker(this).getTime()) {

                    $(this).addClass("error_date_op");

                } else {

                    $(this).removeClass("error_date_op");

                }

            });
        </script>



        <script>
            $("#operatoriodesdee, #operatoriohastaa").timePicker({
                endTime: new Date(0, 0, 0, 23, 55, 0),
                step: 5
            });

            var oldTime = $.timePicker("#operatoriodesdee").getTime();



            $("#operatoriohastaa").change(function() {

                if ($.timePicker("#operatoriodesdee").getTime() > $.timePicker(this).getTime()) {

                    $(this).addClass("error_date_op");

                } else {

                    $(this).removeClass("error_date_op");

                }

            });
        </script>
        <script src="assets/js/reportes_operatorios/addReporteOperatorio.js"></script>
        <script type="text/javascript" src="assets/js/cirugias/jquery.timePicker.js"></script>

        <script type="text/javascript" src="./assets/js/reportes_operatorios/reportes_operatorios.js"></script>

        <script type="text/javascript" src="./assets/js/reportes_operatorios/searchmeds.js"></script>
<?php
    }
}
