<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>INTERLAP | Modificar cotizacion</title>
    <link rel="stylesheet" type="text/css" href="../../assets/css/cotizar_procedimiento/mod_cotizacion.css" />

    <script type="text/javascript" src="./assets/js/cotizar_procedimiento/mod_cotizacion.js"></script>
    <link rel="stylesheet" href="./assets/css/general.css">
    <link rel="stylesheet" href="./assets/css/cotizar_procedimiento/habitualnew3.css">
</head>

<body onload="showticketactual(<?php echo $id; ?>);">
    <div class="rightdiv2">
        <div class="contenedor">
            <?php
            if (array_key_exists('id', $_GET) && $_GET['id'] != "") {

                if ($rescheck < 1) {

                    echo "<div class='form-label'>Lo sentimos, esta Cotización no está registrada</div>";
                } else {
            ?>
                    <div class="contenedorarriba">
                        <div class="form-title">Modificación de Cotización <b>ID <?php echo $id; ?></b></div>
                    </div>
                    <div class="contenedorform">
                        <input type="hidden" id="id" name="id" value="<?php echo $id; ?>">
                        <div class="divspar">
                            <div class="primero">
                                <label for="" class="form-label">Nombre de la Cirugía</label>
                                <input type="text" id="cirugia" name="cirugia" value="<?php echo $cirugia; ?>" class="form-input">
                            </div>

                        </div>
                        <div class="divspar">
                            <div class="primero">
                                <label for="" class="form-label">Tipo de Servicio</label>
                                <?php
                                $package = array("Economico", "Estandar", "Premium", "Premium");
                                $package2 = array("Económico", "Estándar", "VIP", "Seguro Médico");

                                $pack = "<select name='paquete' id='paquete' class='form-select'>";
                                for ($i = 0; $i < 4; $i++) {
                                    if ($paquete == $package[$i]) {
                                        $pack = $pack . "<option value='" . $package[$i] . "' selected>" . $package2[$i] . "</option>";
                                    } else {
                                        $pack = $pack . "<option value='" . $package[$i] . "'>" . $package2[$i] . "</option>";
                                    }
                                }
                                $pack = $pack . "</select>";
                                echo $pack;
                                ?>
                            </div>
                            <div class="primero">
                                <label for="" class="form-label">Duración de Procedimiento</label>
                                <?php
                                $time = array();
                                $time[0] = "";
                                $time[1] = "30 min";
                                $time[2] = "1 hora";
                                $time[3] = "1 hora 30 min";
                                $time[4] = "2 horas";
                                $time[5] = "3 horas";
                                $time[6] = "4 horas";
                                $time[7] = "5 horas";
                                $time[8] = "6 horas";
                                $time[9] = "7 horas";
                                $time[10] = "8 horas";
                                $time1 = "<select name='tiempo' id='tiempo' class='form-select'>";
                                for ($i = 0; $i < 11; $i++) {
                                    if ($tiempo == $time[$i]) {
                                        $time1 = $time1 . "<option value='" . $time[$i] . "' selected>" . $time[$i] . "</option>";
                                    } else {
                                        $time1 = $time1 . "<option value='" . $time[$i] . "'>" . $time[$i] . "</option>";
                                    }
                                }
                                $time1 = $time1 . "</select>";
                                echo $time1;
                                ?>
                            </div>
                        </div>
                        <div class="divspar">
                            <div class="primero">
                                <label for="" class="form-label">Días de estancia hospitalaria</label>
                                <?php
                                $est = array();

                                $est[0] = "";

                                $est[1] = "Ambulatorio";

                                $est[2] = "1 dia";

                                $est[3] = "2 dias";

                                $est[4] = "3 dias";

                                $est[5] = "4 dias";

                                $est[6] = "5 dias";

                                $est[7] = "6 dias";

                                $est[8] = "7 dias";



                                $est1 = "<select name='dias' id='dias' class='form-select'>";

                                for ($i = 0; $i < 9; $i++) {

                                    if ($dias == $est[$i]) {

                                        $est1 = $est1 . "<option value='" . $est[$i] . "' selected>" . $est[$i] . "</option>";
                                    } else {

                                        $est1 = $est1 . "<option value='" . $est[$i] . "'>" . $est[$i] . "</option>";
                                    }
                                }

                                $est1 = $est1 . "</select>";



                                echo $est1;
                                ?>
                            </div>
                            <div class="primero">
                                <label for="" class="form-label">Tipo de anestesia</label>
                                <?php
                                $anes = array();

                                $anes[0] = "";

                                $anes[1] = "Anestesia local";

                                $anes[2] = "Raquidea";

                                $anes[3] = "Epidural";

                                $anes[4] = "General intravenosa";

                                $anes[5] = "General con gas";

                                $anes[6] = "Otro tipo";



                                $anes1 = "<select name='anestesia' id='anestesia' class='form-select'>";

                                for ($i = 0; $i < 7; $i++) {

                                    if ($anestesia == $anes[$i]) {

                                        $anes1 = $anes1 . "<option value='" . $anes[$i] . "' selected>" . $anes[$i] . "</option>";
                                    } else {

                                        $anes1 = $anes1 . "<option value='" . $anes[$i] . "'>" . $anes[$i] . "</option>";
                                    }
                                }

                                $anes1 = $anes1 . "</select>";



                                echo $anes1;
                                ?>
                            </div>
                        </div>
                        <div class="divspar">
                            <div class="primero">
                                <label for="" class="form-label">Abordaje</label>
                                <?php
                                $abor = array();

                                $abor[0] = "";

                                $abor[1] = "Abierta";

                                $abor[2] = "Laparoscopica Basica";

                                $abor[3] = "Laparoscopica Avanzada";

                                $abor[4] = "Artroscopia";

                                $abor[5] = "Endoscopica Urologia/ORL";



                                $abor1 = "<select name='tipo_cirugia' id='tipo_cirugia' class='form-select'>";

                                for ($i = 0; $i < 6; $i++) {

                                    if ($abordaje == $abor[$i]) {

                                        $abor1 = $abor1 . "<option value='" . $abor[$i] . "' selected>" . $abor[$i] . "</option>";
                                    } else {

                                        $abor1 = $abor1 . "<option value='" . $abor[$i] . "'>" . $abor[$i] . "</option>";
                                    }
                                }

                                $abor1 = $abor1 . "</select>";



                                echo $abor1;
                                ?>
                            </div>
                        </div>
                        <div class="divspar">
                            <div class="primero">
                                <fieldset>
                                    <legend class="form-label">Equipo de Electrocirugía Requerido</legend>
                                    <?php
                                    if (preg_match('/\bCauterio Monopolar\b/', $equipo_coagulacion, $coincidencia)) {

                                        $cauterio = $coincidencia[0];
                                    } else {

                                        $cauterio = "";
                                    }

                                    if (preg_match('/\bCauterio Bipolar\b/', $equipo_coagulacion, $coincidencia)) {

                                        $cauterio_b = $coincidencia[0];
                                    } else {

                                        $cauterio_b = "";
                                    }

                                    if (preg_match('/\bLigasure o similar\b/', $equipo_coagulacion, $coincidencia)) {

                                        $ligasure = $coincidencia[0];
                                    } else {

                                        $ligasure = "";
                                    }

                                    if (preg_match('/\bBisturi Armonico\b/', $equipo_coagulacion, $coincidencia)) {

                                        $bisturi = $coincidencia[0];
                                    } else {

                                        $bisturi = "";
                                    }





                                    if ($cauterio == "Cauterio Monopolar") {

                                        echo <<<ENF

                                    <input type="checkbox" name="c1" id="c1" value='Cauterio Monopolar' checked>Cauterio Monopolar

                                ENF;
                                    } else {

                                        echo <<<ENF

                                    <input type="checkbox" name="c1" id="c1" value='Cauterio Monopolar'>Cauterio Monopolar

                                ENF;
                                    }

                                    if ($cauterio_b == "Cauterio Bipolar") {

                                        echo <<<ENF

                                    <input type="checkbox" name="c2" id="c2" value='Cauterio Bipolar' checked>Cauterio Bipolar

                                ENF;
                                    } else {

                                        echo <<<ENF

                                    <input type="checkbox" name="c2" id="c2" value='Cauterio Bipolar'>Cauterio Bipolar

                                ENF;
                                    }

                                    if ($ligasure == "Ligasure o similar") {

                                        echo <<<ENF

                                    <input type="checkbox" name="c3" id="c3" value='Ligasure o similar' checked>Ligasure o similar

                                ENF;
                                    } else {

                                        echo <<<ENF

                                    <input type="checkbox" name="c3" id="c3" value='Ligasure o similar'>Ligasure o similar

                                ENF;
                                    }

                                    if ($bisturi == "Bisturi Armonico") {

                                        echo <<<ENF

                                    <input type="checkbox" name="c4" id="c4" value='Bisturi Armonico' checked>Bisturí Armonico

                                ENF;
                                    } else {

                                        echo <<<ENF

                                    <input type="checkbox" name="c4" id="c4" value='Bisturi Armonico'>Bisturí Armonico

                                ENF;
                                    }
                                    ?>
                                </fieldset>
                            </div>
                        </div>
                        <div class="divspar">
                            <div class="primero">
                                <fieldset>
                                    <legend class="form-label">Otro Equipo Requerido</legend>
                                    <?php
                                    if (preg_match('/\bGastroscopio o Duodenoscopio\b/', $otro_equipo, $coincidencia)) {

                                        $gastroscopio = $coincidencia[0];
                                    } else {

                                        $gastroscopio = "";
                                    }

                                    if (preg_match('/\bColonoscopio\b/', $otro_equipo, $coincidencia)) {

                                        $colonoscopio = $coincidencia[0];
                                    } else {

                                        $colonoscopio = "";
                                    }

                                    if (preg_match('/\bBrazo en C o Fluoroscopio\b/', $otro_equipo, $coincidencia)) {

                                        $brazo_c = $coincidencia[0];
                                    } else {

                                        $brazo_c = "";
                                    }

                                    if (preg_match('/\bRayos X Portatil\b/', $otro_equipo, $coincidencia)) {

                                        $rayos_x = $coincidencia[0];
                                    } else {

                                        $rayos_x = "";
                                    }
                                    if (preg_match('/\bUSG en Quirofano\b/', $otro_equipo, $coincidencia)) {

                                        $usg = $coincidencia[0];
                                    } else {

                                        $usg = "";
                                    }



                                    if ($gastroscopio == "Gastroscopio o Duodenoscopio") {

                                        echo <<<ENF

                                            <input type="checkbox" name="d1" id="d1" value='Gastroscopio o Duodenoscopio' checked>Gastroscopio o Duodenoscopio

                                        ENF;
                                    } else {

                                        echo <<<ENF

                                            <input type="checkbox" name="d1" id="d1" value='Gastroscopio o Duodenoscopio'>Gastroscopio o Duodenoscopio

                                        ENF;
                                    }

                                    if ($colonoscopio == "Colonoscopio") {

                                        echo <<<ENF

                                            <input type="checkbox" name="d2" id="d2" value='Colonoscopio' checked>Colonoscopio

                                        ENF;
                                    } else {

                                        echo <<<ENF

                                            <input type="checkbox" name="d2" id="d2" value='Colonoscopio'>Colonoscopio

                                        ENF;
                                    }

                                    if ($brazo_c == "Brazo en C o Fluoroscopio") {

                                        echo <<<ENF

                                            <input type="checkbox" name="d3" id="d3" value='Brazo en C o Fluoroscopio' checked>Brazo en C o Fluoroscopio<br />

                                        ENF;
                                    } else {

                                        echo <<<ENF

                                            <input type="checkbox" name="d3" id="d3" value='Brazo en C o Fluoroscopio'>Brazo en C o Fluoroscopio<br />

                                        ENF;
                                    }

                                    if ($rayos_x == "Rayos X Portatil") {

                                        echo <<<ENF

                                            <input type="checkbox" name="d4" id="d4" value='Rayos X Portatil' checked>Rayos X Portátil

                                        ENF;
                                    } else {

                                        echo <<<ENF

                                            <input type="checkbox" name="d4" id="d4" value='Rayos X Portatil'>Rayos X Portátil

                                        ENF;
                                    }

                                    if ($usg == "USG en Quirofano") {

                                        echo <<<ENF

                                            <input type="checkbox" name="d5" id="d5" value='USG en Quirofano' checked>USG en Quirófano

                                        ENF;
                                    } else {

                                        echo <<<ENF

                                            <input type="checkbox" name="d5" id="d5" value='USG en Quirofano'>USG en Quirófano

                                        ENF;
                                    }
                                    ?>
                                </fieldset>
                            </div>
                        </div>
                        <div class="divspar">
                            <div class="primero">
                                <fieldset>
                                    <legend class="form-label">Enfermedades que padece</legend>
                                    <?php

                                    if (preg_match('/\bDiabetes\b/', $enfermedades, $coincidencia)) {

                                        $diabetes = $coincidencia[0];
                                    } else {

                                        $diabetes = "";
                                    }



                                    if (preg_match('/\bHipertension\b/', $enfermedades, $coincidencia)) {

                                        $hipertension = $coincidencia[0];
                                    } else {

                                        $hipertension = "";
                                    }

                                    if (preg_match('/\bCardiopatia\b/', $enfermedades, $coincidencia)) {

                                        $cardiopatia = $coincidencia[0];
                                    } else {

                                        $cardiopatia = "";
                                    }

                                    if (preg_match('/\bNeumopatia\b/', $enfermedades, $coincidencia)) {

                                        $neumopatia = $coincidencia[0];
                                    } else {

                                        $neumopatia = "";
                                    }

                                    if (preg_match('/\bTranstorno renal\b/', $enfermedades, $coincidencia)) {

                                        $transtorno = $coincidencia[0];
                                    } else {

                                        $transtorno = "";
                                    }

                                    if (preg_match('/\bCoagulopatia\b/', $enfermedades, $coincidencia)) {

                                        $coagulopatia = $coincidencia[0];
                                    } else {

                                        $coagulopatia = "";
                                    }

                                    if (preg_match('/\bOtra enfermedad\b/', $enfermedades, $coincidencia)) {

                                        $otra_enf = $coincidencia[0];
                                    } else {

                                        $otra_enf = "";
                                    }





                                    if ($diabetes == "Diabetes") {

                                        echo <<<ENF

                                            <input type="checkbox" name="e1" id="e1" value='Diabetes' checked>Diabetes

                                        ENF;
                                    } else {

                                        echo <<<ENF

                                            <input type="checkbox" name="e1" id="e1" value='Diabetes'>Diabetes

                                        ENF;
                                    }

                                    if ($hipertension == "Hipertension") {

                                        echo <<<ENF

                                            <input type="checkbox" name="e2" id="e2" value='Hipertension' checked>Hipertensión

                                        ENF;
                                    } else {

                                        echo <<<ENF

                                            <input type="checkbox" name="e2" id="e2" value='Hipertension'>Hipertensión

                                        ENF;
                                    }

                                    if ($cardiopatia == "Cardiopatia") {

                                        echo <<<ENF

                                            <input type="checkbox" name="e3" id="e3" value='Cardiopatia' checked>Cardiopatía

                                        ENF;
                                    } else {

                                        echo <<<ENF

                                            <input type="checkbox" name="e3" id="e3" value='Cardiopatia'>Cardiopatía

                                        ENF;
                                    }

                                    if ($neumopatia == "Neumopatia") {

                                        echo <<<ENF

                                                <input type="checkbox" name="e4" id="e4" value='Neumopatia' checked>Neumopatía

                                            ENF;
                                    } else {

                                        echo <<<ENF

                                            <input type="checkbox" name="e4" id="e4" value='Neumopatia'>Neumopatía

                                        ENF;
                                    }

                                    if ($transtorno == "Transtorno renal") {

                                        echo <<<ENF

                                            <input type="checkbox" name="e5" id="e5" value='Transtorno renal' checked>Transtorno renal<br />

                                        ENF;
                                    } else {

                                        echo <<<ENF

                                            <input type="checkbox" name="e5" id="e5" value='Transtorno renal'>Transtorno renal<br />

                                            ENF;
                                    }

                                    if ($coagulopatia == "Coagulopatia") {

                                        echo <<<ENF

                                            <input type="checkbox" name="e6" id="e6" value='Coagulopatia' checked>Coagulopatia

                                        ENF;
                                    } else {

                                        echo <<<ENF

                                            <input type="checkbox" name="e6" id="e6" value='Coagulopatia'>Coagulopatia

                                        ENF;
                                    }

                                    if ($otra_enf == "Otra enfermedad") {

                                        echo <<<ENF

                                            <input type="checkbox" name="e7" id="e7" value='Otra enfermedad' checked>Otra enfermedad

                                        ENF;
                                    } else {

                                        echo <<<ENF

                                            <input type="checkbox" name="e7" id="e7" value='Otra enfermedad'>Otra enfermedad

                                        ENF;
                                    }
                                    ?>
                                </fieldset>
                            </div>
                        </div>
                        <div class="divspar">
                            <div class="primero">
                                <label for="" class="form-label">Edad del Paciente</label>
                                <input type="text" id="edad" name="edad" value="<?php echo $edad; ?>" class="form-input">
                            </div>
                            <div class="primero">
                                <label for="" class="form-label">Área a Utilizar</label>
                                <?php
                                $area = array();

                                $area[0] = "Quirofano";

                                $area[1] = "Pequena Cirugia";



                                $area1 = "<select name='area' id='area' class='form-select'>";

                                for ($i = 0; $i < 2; $i++) {

                                    if ($area_utilizar == $area[$i]) {

                                        $area1 = $area1 . "<option value='" . $area[$i] . "' selected>" . $area[$i] . "</option>";
                                    } else {

                                        $area1 = $area1 . "<option value='" . $area[$i] . "'>" . $area[$i] . "</option>";
                                    }
                                }

                                $area1 = $area1 . "</select>";



                                echo $area1;
                                ?>
                            </div>
                        </div>
                        <div class="divspar">
                            <div class="primero">
                                <?php
                                if ($user == "drarias" || $user == "gerencia" || $user == "jortega" || $user == "gfunes" || $user == "jcruz") {
                                    echo <<<CONTENT
                                        <input type="button" name="subtotal1" id="subtotal1" value="Calcular Subtotal 1" class="submit-button" onclick="sum1();">
                                        <div id="div_cal1" align="center"></div>
                                    CONTENT;
                                }
                                ?>
                            </div>
                        </div>
                        <div class="divspar">
                            <!-- Medicamentos -->
                            <div class="primero">
                                <label class="form-label">Antibióticos, medicamentos o insumos especiales requeridos</label>
                                <div class="divspar">
                                    <input type="number" id="cantidad_mod_cotizacion" name="cantidad_mod_cotizacion" value="1" class="form-select primero-small" />
                                    <input type="text" size="30" value="" id="inputString_mod_cotizacion" onkeyup="lookup_mod_cotizacion(this.value);" onblur="fill_mod_cotizacion();" class="form-input">
                                </div>
                                <div class="primero">
                                    <div class="suggestionsBoxx" id="suggestions_mod_cotizacion" style="display: none;">
                                        <div class="suggestionList" id="autoSuggestionsList_mod_cotizacion">&nbsp;</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <section class="primero primero2">
                            <div class="form-label label2">
                                <p>Escoja primero la cantidad y luego seleccione el medicamento o insumo a agregar.</p>
                                <p>Detalle aquí: antibióticos, procoagulantes, anticoagulantes, drenos, mallas, y otros que rutinariamente no se incluyen.</p>
                                <p>No necesita detallar: anestésicos, guantes, sueros, descartables, catéteres, jeringas.</p>
                            </div>
                        </section>
                        <div class="divspar">
                            <div class="primero">
                                <div align='center'><a href="index.php?acc=vListaMedicamentosIncluidos" target="_blank">
                                        LISTA DE MEDICAMENTOS E INSUMOS INCLUIDOS
                                    </a>
                                </div>
                                <div class="form-label">Agregar Hemoderivados y Examen:</div>
                                <div class="divspar">
                                    <input type="number" id="cantidadd_mod_cotizacion" name="cantidadd_mod_cotizacion" value="1" class="form-select primero-small" />
                                    <input type="text" size="30" value="" id="inputStringg_mod_cotizacion" onkeyup="lookupp_mod_cotizacion(this.value);" onblur="filll_mod_cotizacion();" class="form-input">
                                </div>
                                <div class="primero">
                                    <div class="suggestionsBoxx" id="suggestionss_mod_cotizacion" style="display: none;">
                                        <div class="suggestionList" id="autoSuggestionsListt_mod_cotizacion">&nbsp;</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="divspar">
                            <div class="primero">
                                <label for="" class="form-label">Información Adicional</label>
                                <textarea name="info" id="info" class="form-input textarea"><?php echo $info; ?></textarea>
                            </div>
                        </div>
                        <br>
                        <div id="ticketactualdiv" align="center"></div>
                        <div class="divspar">
                            <?php
                            if ($user == "drarias" || $user == "gerencia" || $user == "jortega" || $user == "gfunes" || $user == "jcruz") {
                                echo <<<CONTENT
                                    <div class='primero'>
                                        <input type="button" name="subtotal2" id="subtotal2" value="Calcular Subtotal 2" class="submit-button" onclick="sum2($id);">
                                        <div id="div_cal2" align="center"></div>
                                    </div>
                                    <div class='primero'>
                                        <input type="button" name="total" id="total" value="Calcular Total" class="submit-button" onclick="total();">
                                        <div id="total_suma" align="center"></div>
                                    </div>
                                CONTENT;
                            }
                            ?>
                        </div>
                        <div class="divspar">
                            <div class="primero">
                                <input type="button" name="modcotizacion" id="modcotizacion" value="Modificar Cotización" onclick="modestacot();" class="submit-button">
                            </div>
                        </div>
                        <br>
                        <div class="primero">
                            <div id="resdiv"></div>
                        </div>
                    </div>
            <?php

                }
            }
            ?>
        </div>
    </div>
</body>

</html>