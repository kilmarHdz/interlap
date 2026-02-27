<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>INTERLAP | Modificar Detalles</title>
    <link rel="stylesheet" href="./assets/css/general.css">
    <link rel="stylesheet" href="./assets/css/cirugias_exp/modnew.css">
    <script type="text/javascript" src="./assets/js/cirugias_exp/autoload_insumos.js"></script>
    <script type="text/javascript" src="./assets/js/cirugias/mod_detalles_cirugia.js"></script>
    <script type="text/javascript" src="./assets/js/cirugias/add_mod_insumos.js"></script>
    <script type="text/javascript" src="./assets/js/cirugias/borrar_insumo_separado.js"></script>
    <script type="text/javascript" src="./assets/js/cirugias/autoload_insumos.js"></script>
</head>
<!-- <script>
    document.addEventListener("DOMContentLoaded", function() {
        showticketactual_meds_exp();
        showticketactual_ins_exp();
        showticketactual_equi_exp();
        showticketactual_ser_exp();
        showticketactual_exa_exp();
        showticketactual_ali_exp();
    });
</script> -->
<body onload="showticketactual_meds_exp(); showticketactual_ins_exp(); showticketactual_equi_exp(); showticketactual_ser_exp(); showticketactual_exa_exp(); showticketactual_ali_exp();">
    <div class="rightdiv2">
        <div class="contenedor">
            <div class="contenidoarriba">
                <div class="form-title">Editar Detalles de Cirugía</div>
                <div class="action-buttons">
                    <a href='index.php?acc=vModCirugiaConExp&id=<?php echo $idcir ?>' class="btn-primary">Modificar Cirugía</a>
                </div>
            </div>
            <div class="contenidobajo">
                <form name='mod_detalles_cirugia_exp' id='mod_detalles_cirugia_exp' action='index.php?acc=update_detalles_con_exp' method='POST' class="form2">
                    <input type="hidden" id="ciru" name="ciru" value="<?php echo $cirugia; ?>">
                    <input type="hidden" id="id_detalles_cirugia" name="id_detalles_cirugia" value="<?php echo $id; ?>">
                    <input type="hidden" id="id_ciru" name="id_ciru" value="<?php echo $idcir; ?>">
                    <div class="flex">
                        <div class="primero">
                            <label class="form-label">Seleccione Especialidad</label>
                            <select name="especialidad" id="especialidad" class="form-select">
                                <?php
                                for ($i = 0; $i < 9; $i++) {

                                    if ($especialidad == $estaesp[$i]) {

                                        echo "<option value='" . $estaesp[$i] . "' selected>" . $estaesp[$i] . "</option>";
                                    } else {

                                        echo "<option value='" . $estaesp[$i] . "'>" . $estaesp[$i] . "</option>";
                                    }
                                }
                                ?>
                            </select>
                        </div>
                        <div class="primero">
                            <label class="form-label">Nombre de la Cirugía</label>
                            <input type="text" id="cirugia" name="cirugia" value="<?php echo $cirugia; ?>" class="form-input">
                        </div>
                    </div>
                    <div class="flex">
                        <div class="primero">
                            <label class="form-label">Duración de Procedimiento</label>
                            <select name='tiempo' id='tiempo' class="form-select">
                                <?php
                                for ($i = 0; $i < 11; $i++) {

                                    if ($tiempo == $time[$i]) {

                                        echo "<option value='" . $time[$i] . "' selected>" . $time[$i] . "</option>";
                                    } else {

                                        echo "<option value='" . $time[$i] . "'>" . $time[$i] . "</option>";
                                    }
                                }
                                ?>
                            </select>
                        </div>
                        <div class="primero">
                            <label class="form-label">Días de estancia hospitalaria</label>
                            <select name="dias" id="dias" class="form-select">
                                <?php
                                for ($i = 0; $i < 9; $i++) {

                                    if ($dias == $est[$i]) {

                                        echo "<option value='" . $est[$i] . "' selected>" . $est[$i] . "</option>";
                                    } else {

                                        echo "<option value='" . $est[$i] . "'>" . $est[$i] . "</option>";
                                    }
                                }
                                ?>
                            </select>
                        </div>
                    </div>
                    <div class="flex">
                        <div class="primero">
                            <label class="form-label">Tipo de anestesia</label>
                            <select name='anestesia' id='anestesia' class="form-select">
                                <?php
                                for ($i = 0; $i < 7; $i++) {

                                    if ($anestesia == $anes[$i]) {

                                        echo "<option value='" . $anes[$i] . "' selected>" . $anes[$i] . "</option>";
                                    } else {

                                        echo "<option value='" . $anes[$i] . "'>" . $anes[$i] . "</option>";
                                    }
                                }
                                ?>
                            </select>
                        </div>
                        <div class="primero">
                            <label class="form-label">Abordaje</label>
                            <select name='tipo_cirugia' id='tipo_cirugia' class="form-select">
                                <?php
                                for ($i = 0; $i < 6; $i++) {

                                    if ($abordaje == $abor[$i]) {

                                        echo "<option value='" . $abor[$i] . "' selected>" . $abor[$i] . "</option>";
                                    } else {

                                        echo "<option value='" . $abor[$i] . "'>" . $abor[$i] . "</option>";
                                    }
                                }
                                ?>
                            </select>
                        </div>
                    </div>
                    <div class="primero">
                        <fieldset>
                            <legend class="form-label">Equipo de Electrocirugía Requerido</legend>
                            <?php
                            if (preg_match('/\bCauterio Monopolar\b/', $electrocirugia, $coincidencia)) {

                                $cauterio = $coincidencia[0];
                            } else {

                                $cauterio = "";
                            }

                            if (preg_match('/\bCauterio Bipolar\b/', $electrocirugia, $coincidencia)) {

                                $cauterio_b = $coincidencia[0];
                            } else {

                                $cauterio_b = "";
                            }

                            if (preg_match('/\bLigasure o similar\b/', $electrocirugia, $coincidencia)) {

                                $ligasure = $coincidencia[0];
                            } else {

                                $ligasure = "";
                            }

                            if (preg_match('/\bBisturi Armonico\b/', $electrocirugia, $coincidencia)) {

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
                    <div class="flex">
                        <div class="primero">
                            <label class="form-label">Edad del Paciente</label>
                            <input type="text" id="edad" name="edad" value="<?php echo $edad; ?>" class="form-input">
                        </div>
                        <div class="primero">
                            <label class="form-label">Área a Utilizar</label>
                            <select name='area' id='area' class="form-select">
                                <?php
                                for ($i = 0; $i < 3; $i++) {

                                    if ($area_utilizar == $area[$i]) {

                                        echo "<option value='" . $area[$i] . "' selected>" . $area[$i] . "</option>";
                                    } else {

                                        echo "<option value='" . $area[$i] . "'>" . $area[$i] . "</option>";
                                    }
                                }
                                ?>
                            </select>
                        </div>
                    </div>
                    <div class="primero">
                        <label class="form-label">Medicamentos Incluidos</label>
                        <div class="flex">

                            <select id="cantidad1" name="cantidad1" class="form-select small">
                                <?php
                                for ($i = 1; $i <= 100; $i++) {

                                    echo "<option value='$i'>$i</option>";
                                }
                                ?>
                            </select>
                            <input type="text" size="30" value="" id="inputString1" onkeyup="lookup_meds(this.value);" onblur="fill_meds();" class="form-input">
                            <div class="suggestionsBox" id="suggestions1" style="display: none;">
                                <div class="suggestionList" id="autoSuggestionsList1">&nbsp;</div><br />
                            </div>
                        </div>
                    </div>
                    <br>
                    <div class="primero">
                        <div id="div_meds" align="center"></div>
                    </div>
                    <div class="primero">
                        <label class="form-label">Insumos Incluidos</label>
                        <div class="flex">
                            <select name="cantidad2" id="cantidad2" class="form-select small">
                                <?php
                                for ($i = 1; $i <= 100; $i++) {

                                    echo "<option value='$i'>$i</option>";
                                }
                                ?>
                            </select>
                            <input type="text" size="30" value="" id="inputString2" onkeyup="lookup_insumos(this.value);" onblur="fill_insumos();" class="form-input">
                            <div class="suggestionsBox" id="suggestions2" style="display: none;">
                                <div class="suggestionList" id="autoSuggestionsList2">&nbsp;</div>
                            </div>
                        </div>
                    </div>
                    <br>
                    <div class="primero">
                        <div id="div_ins" align="center"></div>
                    </div>
                    <div class="primero">
                        <label class="form-label">Equipos Incluidos</label>
                        <div class="flex">
                            <select name="cantidad3" id="cantidad3" class="form-select small">
                                <?php
                                for ($i = 1; $i <= 100; $i++) {

                                    echo "<option value='$i'>$i</option>";
                                }
                                ?>
                            </select>
                            <input type="text" size="30" value="" id="inputString3" onkeyup="lookup_equipos(this.value);" onblur="fill_equipos();" class="form-input">
                            <div class="suggestionsBoxx" id="suggestions3" style="display: none;">
                                <div class="suggestionListt" id="autoSuggestionsList3">&nbsp;</div>
                            </div>
                        </div>
                    </div><br>
                    <div class="primero">
                        <div id="div_equi" align="center"></div>
                    </div>
                    <div class="primero">
                        <label class="form-label">Servicios Incluidos</label>
                        <div class="flex">
                            <select id="cantidad4" name="cantidad4" class="form-select small">
                                <?php
                                for ($i = 1; $i <= 100; $i++) {

                                    echo "<option value='$i'>$i</option>";
                                }
                                ?>
                            </select>
                            <input type="text" size="30" value="" id="inputString4" onkeyup="lookup_servicios(this.value);" onblur="fill_servicios();" class="form-input">
                            <div class="suggestionsBoxx" id="suggestions4" style="display: none;">
                                <div class="suggestionListt" id="autoSuggestionsList4">&nbsp;</div>
                            </div>
                        </div>
                    </div>
                    <br>
                    <div class="primero">
                        <div id="div_ser" align="center"></div>
                    </div>
                    <div class="primero">
                        <label class="form-label">Exámenes Incluidos</label>
                        <div class="flex">
                            <select id="cantidad5" name="cantidad5" class="form-select small">
                                <?php
                                for ($i = 1; $i <= 100; $i++) {

                                    echo "<option value='$i'>$i</option>";
                                }
                                ?>
                            </select>
                            <input type="text" size="30" value="" id="inputString5" onkeyup="lookup_examenes(this.value);" onblur="fill_examenes();" class="form-input">
                            <div class="suggestionsBoxx" id="suggestions5" style="display: none;">
                                <div class="suggestionListt" id="autoSuggestionsList5">&nbsp;</div>
                            </div>
                        </div>
                    </div>
                    <br>
                    <div class="primero">
                        <div id="div_exa" align="center"></div>
                    </div>
                    <div class="primero">
                        <label class="form-label">Alimentos Incluidos</label>
                        <div class="flex">
                            <select id="cantidad6" name="cantidad6" class="form-select small">
                                <?php
                                for ($i = 1; $i <= 100; $i++) {
                                    echo "<option value='$i'>$i</option>";
                                }
                                ?>
                            </select>
                            <input type="text" size="30" value="" id="inputString6" onkeyup="lookup_alimentos(this.value);" onblur="fill_alimentos();" class="form-input">
                            <div class="suggestionsBoxx" id="suggestions6" style="display: none;">
                                <div class="suggestionListt" id="autoSuggestionsList6">&nbsp;</div>
                            </div>
                        </div>
                    </div><br>
                    <div class="primero">
                        <div id="div_ali" align="center"></div>
                    </div>
                    <div class="primero">
                        <label class="form-label">Agregar Información</label>
                        <textarea name="condiciones" id="condiciones" rows="8" cols="50" class="form-input textarea"><?php echo $condiciones; ?></textarea>
                    </div>
                    <input type="submit" name="addcirugia" id="addcirugia" value="Editar Detalles Cirugía" class="submit-button">
                    <div id="resdiv"></div>
                </form>
            </div>
        </div>
    </div>
</body>

</html>