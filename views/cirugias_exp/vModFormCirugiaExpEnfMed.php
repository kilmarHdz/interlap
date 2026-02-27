<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <script type="text/javascript" src="./assets/js/cirugias_exp/cirugias_exp_all.js"></script>
    <script type="text/javascript" src="./assets/js/cirugias/obt_cotizaciones.js"></script>
    <script type="text/javascript" src="./assets/js/cirugias_exp/show_pte_exp.js"></script>
    <script type="text/javascript" src="./assets/js/cirugias_exp/borrar_detalles_cirugia.js"></script>
    <script type="text/javascript" src="./assets/js/cirugias/jquery.timePicker.js"></script>
    <link rel="stylesheet" href="./assets/css/general.css">
    <link rel="stylesheet" href="./assets/css/cirugias_exp/modnew.css">
</head>

<body onload='show_pte_exp("<?php echo $pid; ?>");'>
    <div class="rightdiv2">
        <div class="contenedor">
            <div class="form-title">Modificar una Cirugía</div>
            <div class="contenidobajo">
                <form name="update_cirugia_con_exp_enf" id="update_cirugia_con_exp_enf" action="index.php?acc=update_cirugia_con_exp_enf" method="POST" class="form2">
                    <div class="flex">
                        <div class="primero">
                            <label for="fechacirugia" class="form-label">Fecha de la Cirugía</label>
                            <input id="fechacirugia" name="fechacirugia" type="text" size="9" onclick='scwShow(this,event);' value="<?php echo $fechacirugia ?>" readonly class="form-input">
                        </div>
                        <div class="primero">
                            <label for="desde" class="form-label">Hora desde</label>
                            <input type="text" name="desde" id="desde" size="5" value="<?php echo $desde ?>" readonly="readonly" class="form-input">
                        </div>
                    </div>
                    <div class="flex">
                        <div class="primero">
                            <label class="form-label">Duración de la cirugía</label>
                            <select name="duracion_cirugia" id="duracion_cirugia" class="form-select">
                                <?php
                                for ($i = 0; $i < 16; $i++) {
                                    if ($duracion_cirugia == $opcionesduracion[$i]) {
                                        echo "<option value='" . $opcionesduracion[$i] . "' selected>" . $opcionesduracion[$i] . "</option>";
                                    } else {
                                        echo "<option value='" . $opcionesduracion[$i] . "'>" . $opcionesduracion[$i] . "</option>";
                                    }
                                }
                                ?>
                            </select>
                        </div>
                        <div class="primero">
                            <label class="form-label">Seleccione al paciente</label>
                            <input type="text" size="30" value="" id="inputString_pte_exp" onkeyup="lookup_pte_exp(this.value);" onblur="fill_pte_exp();" class="form-input">
                            <div class="suggestionsBox" id="suggestions_pte_exp" style="display: none;">
                                <div class="suggestionList" id="autoSuggestionsList_pte_exp">
                                    &nbsp;
                                </div>
                            </div>
                            <div><span id="nompac"></span></div>
                            <div id="infopaciente" style="display: none;"></div>
                        </div>
                    </div>
                    <div class="flex">
                        <div class="primero">
                            <label for="procedimiento_con_exp" class="form-label">Cirugía</label>
                            <textarea name="procedimiento_con_exp" id="procedimiento_con_exp" cols="30" rows="2" class="form-input textarea" onkeyup="lookup_pro_con_exp(this.value);" onblur="fill_pro_con_exp(this.value);"><?php echo $tipodecirugia ?></textarea>
                            <div class="suggestionsBox" id="suggestions_pro_con_exp" style="display: none;">
                                <div class="suggestionList" id="autoSuggestionsList_pro_con_exp">
                                    &nbsp;
                                </div>
                            </div>
                        </div>
                        <div class="primero">
                            <label class="form-label">Nombre Especifico</label>
                            <textarea name="nom_especifico_pro_con_exp" id="nom_especifico_pro_con_exp" cols="30" rows="2" class="form-input textarea"><?php echo $nombre_especifico; ?></textarea>
                        </div>
                    </div>
                    <div class="flex">
                        <div class="primero">
                            <label class="form-label">Cirujano principal</label>
                            <input type="text" size="30" value="<?php echo $nombre_cirujano; ?>" name="cirujano_principal_exp" id="cirujano_principal_exp" onkeyup="lookup_cirujano_principal_exp(this.value);" onblur="fill_cirujano_principal_exp(this.value);" class="form-input" autocomplete="off" />

                            <input type="hidden" name="cirujano_user_principal_exp" id="cirujano_user_principal_exp" value="<?php echo $cirujanoprincipal; ?>">
                            <div class="suggestionsBox" id="suggestions_cirujano_principal_exp" style="display: none;">
                                <div class="suggestionList" id="autoSuggestionsList_cirujano_principal_exp">
                                    &nbsp;
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="flex">
                        <div class="primero">
                            <label class="form-label">Primer ayudante</label>
                            <input type="text" size="30" value="<?php echo $nombre_primerayudante; ?>" class="form-input" autocomplete="off" name="primerayudante" id="primerayudante" onkeyup="lookup_primerayudante(this.value);" onblur="fill_primerayudante(this.value);" autocomplete="off" />

                            <input type="hidden" name="primerayudante_user" id="primerayudante_user" value="<?php echo $primerayudante; ?>">
                            <div class="suggestionsBox" id="suggestions_primerayudante" style="display: none;">
                                <div class="suggestionList" id="autoSuggestionsList_primerayudante">
                                    &nbsp;
                                </div>
                            </div>
                        </div>
                        <div class="primero">
                            <label class="form-label">Segundo ayudante</label>
                            <input type="text" size="30" value="<?php echo $nombre_segundoayudante; ?>" name="segundoayudante" id="segundoayudante" onkeyup="lookup_segundoayudante(this.value);" onblur="fill_segundoayudante(this.value);" class="form-input" autocomplete="off" />
                            <input type="hidden" name="segundoayudante_user" id="segundoayudante_user" value="<?php echo $segundoayudante; ?>">
                            <div class="suggestionsBox" id="suggestions_segundoayudante" style="display: none;">
                                <div class="suggestionList" id="autoSuggestionsList_segundoayudante">
                                    &nbsp;
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="flex">
                        <div class="primero">
                            <label class="form-label">Anestesiólogo</label>
                            <input type="text" size="30" value="<?php echo $nombre_anestesiologo; ?>" name="anestesiologo_con_exp" id="anestesiologo_con_exp" onkeyup="lookup_anestesiologo_con_exp(this.value);" onblur="fill_anestesiologo_con_exp(this.value);" class="form-input" autocomplete="off" />
                            <input type="hidden" name="anestesiologo_user_con_exp" id="anestesiologo_user_con_exp" value="<?php echo $anestesiologo; ?>">
                            <div class="suggestionsBox" id="suggestions_anestesiologo_con_exp" style="display: none;">
                                <div class="suggestionList" id="autoSuggestionsList_anestesiologo_con_exp">
                                    &nbsp;
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- revisar -->
                    <div class="flex">
                        <div class="primero">
                            <label class="form-label">Enfermera(o) Instrumentista</label>
                            <input type="text" size="30" value="<?php echo $nombre_enfermera; ?>" name="enfermera" id="enfermera" onkeyup="lookup_enfermera(this.value);" onblur="fill_enfermera(this.value);" class="form-input" autocomplete="off" />
                            <input type="hidden" name="enfermera_user" id="enfermera_user" value="<?php echo $enfermera; ?>">
                            <div class="suggestionsBox" id="suggestions_enfermera" style="display: none;">
                                <div class="suggestionList" id="autoSuggestionsList_enfermera">
                                    &nbsp;
                                </div>
                            </div>
                        </div>
                        <div class="primero">
                            <label class="form-label">Enfermera(o) Circulante</label>
                            <input type="text" size="30" value="<?php echo $nombre_circulante; ?>" name="circulante" id="circulante" onkeyup="lookup_circulante(this.value);" onblur="fill_circulante(this.value);" class="form-input" autocomplete="off" />
                            <input type="hidden" name="circulante_user" id="circulante_user" value="<?php echo $circulante; ?>">
                            <div class="suggestionsBox" id="suggestions_circulante" style="display: none;">
                                <div class="suggestionList" id="autoSuggestionsList_circulante">
                                    &nbsp;
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="flex">
                        <div class="primero">
                            <label class="form-label">Hospital</label>
                            <input type="text" name="hospital" id="hospital" value="INTERLAP" readonly class="form-input">
                        </div>
                    </div>
                    <div class="flex">
                        <div class="primero">
                            <label class="form-label">Ejecutivo encargado de cuenta</label>
                            <input type="text" size="30" value="<?php echo $nombre_asesor; ?>" name="asesor_cirugia" class="form-input" id="asesor_cirugia" onkeyup="lookup_asesor_cirugia(this.value);" onblur="fill_asesor_cirugia(this.value);" style="width: 250px;" />
                            <input type="hidden" name="asesor_cirugia_user" id="asesor_cirugia_user" value="<?php echo $asesor; ?>">
                            <div class="suggestionsBox" id="suggestions_asesor_cirugia" style="display: none;">
                                <div class="suggestionList" id="autoSuggestionsList_asesor_cirugia">
                                    &nbsp;
                                </div>
                            </div>
                        </div>
                        <div class="primero">
                            <label class="form-label">Quirófano</label>
                            <?php
                            $opcintentobajar = array();
                            $opcintentobajar[0] = "1";
                            $opcintentobajar[1] = "2";
                            $opcintentobajar[2] = "Procedimientos";

                            $mostrarintentobajar = "<select name='quirofano' id='quirofano' class='form-select'>";
                            for ($i = 0; $i < 3; $i++) {
                                if ($quirofano == $opcintentobajar[$i]) {
                                    $mostrarintentobajar = $mostrarintentobajar . "<option value='" . $opcintentobajar[$i] . "' selected>" . $opcintentobajar[$i] . "</option>";
                                } else {
                                    $mostrarintentobajar = $mostrarintentobajar . "<option value='" . $opcintentobajar[$i] . "'>" . $opcintentobajar[$i] . "</option>";
                                }
                            } // del for
                            $mostrarintentobajar = $mostrarintentobajar . "</select>";
                            // -----------------------------------------------------
                            echo $mostrarintentobajar;
                            ?>
                        </div>
                    </div>
                    <input type="hidden" name="user_login" id="user_login" value="<?php echo $user; ?>">
                    <input type="hidden" name="cirugiaid" id="cirugiaid" value="<?php echo $id; ?>">
                    <input type="hidden" name="modificado_por" id="modificado_por" value="<?php echo $modificado_por; ?>">
                    <div class="primero">
                        <div class="action-buttons">
                            <?php
                            if ($cotizacion2 != 0) {

                                echo " " . "<a href='index.php?acc=vFormModDetallesExp&id=$id_det_cotizacion&idcir=$id' class='btn-primary'>Modificar Detalles</a>";

                                echo " " . "<a href='javascript:void(0);' onclick=borrar_detalles_cirugia_exp('$id_det_cotizacion','$id') class='btn-three'>Borrar Detalles</a>";
                            } else {

                                echo " " . "<a href='index.php?acc=vFormAddDetallesExp&idcir=$id' class='btn-primary'>Agregar Detalles</a>";
                            }
                            ?>
                        </div>
                        <input type="submit" name="modcirugia" id="modcirugia" value="Modificar Cirugia" class="submit-button">
                    </div>
                    <div id="cirugiadiv"></div>
                </form>
            </div>
        </div>
        <script type="text/javascript" src="./assets/js/cirugias/timePicker.js"></script>

        <script type="text/javascript" src="./assets/js/cirugias_exp/validar_modCirugiaEnfMed.js"></script>
    </div>
</body>

</html>