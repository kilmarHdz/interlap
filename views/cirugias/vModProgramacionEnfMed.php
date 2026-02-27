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
    <title>INTERLAP | Modificar Programacion</title>
    <script type="text/javascript" src="./assets/js/cirugias/cirugias_all.js"></script>
    <script type="text/javascript" src="./assets/js/cirugias/obt_cotizaciones.js"></script>
    <script type="text/javascript" src="./assets/js/cirugias/jquery.timePicker.js"></script>
    <script type="text/javascript" src="./assets/js/cirugias/borrar_detalles_cirugia.js"></script>
    <link rel="stylesheet" href="./assets/css/general.css">
    <link rel="stylesheet" href="./assets/css/cirugias_exp/modnew.css">
</head>

<body>
    <div class="rightdiv2">
        <div class="contenedor">
            <div class="form-title">Modificar una Cirugía</div>
            <div class="contenidobajo">
                <form name='mod_cirugia_sin_Exp_EnfMed' id='mod_cirugia_sin_Exp_EnfMed' action='index.php?acc=update_cirugia_sin_exp_EnfMed' method='POST' class="form2">
                    <div class="flex">
                        <div class="primero">
                            <label  class="form-label">Fecha de la Cirugía</label>
                            <input id="fechacirugia" name="fechacirugia" type="text" size="9" onclick='scwShow(this,event);' value="<?php echo $fechacirugia; ?>" class="form-input" readonly />
                        </div>
                        <div class="primero">
                            <label  class="form-label">Hora desde</label>
                            <input type="text" name="desde" id="desde" size="5" value="<?php echo $desde; ?>" readonly="readonly" class="form-input">
                        </div>
                    </div>
                    <div class="flex">
                        <div class="primero">
                            <label  class="form-label">Duración de cirugía (Horas)</label>
                            <?php
                            $duracioncirugia = "<select name='duracion_cirugia' id='duracion_cirugia' class='form-select'>";
                            for ($i = 0; $i < 16; $i++) {
                                if ($duracion_cirugia == $opcionesduracion[$i]) {
                                    $duracioncirugia = $duracioncirugia . "<option value='" . $opcionesduracion[$i] . "' selected>" . $opcionesduracion[$i] . "</option>";
                                } else {
                                    $duracioncirugia = $duracioncirugia . "<option value='" . $opcionesduracion[$i] . "'>" . $opcionesduracion[$i] . "</option>";
                                }
                            } // del for
                            $duracioncirugia = $duracioncirugia . "</select>";
                            // -----------------------------------------------------
                            echo $duracioncirugia;
                            ?>
                        </div>
                        <div class="primero">
                            <label  class="form-label">Seleccione al paciente</label>
                            <input type="text" size="30" value="<?php echo $paciente; ?>" id="paciente" name="paciente" class="form-input">
                        </div>
                    </div>
                    <div class="primero">
                        <label  class="form-label">Cirugía</label>
                        <textarea name="procedimiento_pro_sin_exp" id="procedimiento_pro_sin_exp" cols="30" rows="2" onkeyup="lookup_pro_sin_exp(this.value);" onblur="fill_pro_sin_exp(this.value);" class="form-input textarea"><?php echo $tipodecirugia; ?></textarea>
                        <div class="suggestionsBox" id="suggestions_pro_sin_exp" style="display: none;">
                            <div class="suggestionList" id="autoSuggestionsList_pro_sin_exp">
                                &nbsp;
                            </div>
                        </div>
                    </div>
                    <div class="primero">
                        <label  class="form-label">Nombre Especifico</label>
                        <textarea name="nom_especifico" id="nom_especifico" cols="30" rows="2" class="form-input textarea"><?php echo $nombre_especifico; ?></textarea>
                    </div>
                    <div class="flex">
                        <div class="primero">
                            <label  class="form-label">Cirujano</label>
                            <input type="text" size="30" value="<?php echo $nombre_cirujano; ?>" name="cirujano_sin_expp" id="cirujano_sin_expp" onkeyup="lookup_cirujano_sin_expp(this.value);" onblur="fill_cirujano_sin_expp(this.value);" class="form-input">
                            <input type="hidden" name="cirujano_user_sin_expp" id="cirujano_user_sin_expp" value="<?php echo $cirujanoprincipal; ?>">
                            <div class="suggestionsBox" id="suggestions_cirujano_sin_expp" style="display: none;">
                                <div class="suggestionList" id="autoSuggestionsList_cirujano_sin_expp">
                                    &nbsp;
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="flex">
                        <div class="primero">
                            <label for="primerayudante_sin_expp" class="form-label">Primer Ayudante</label>
                            <input type="text" size="30" value="<?php echo $payudante; ?>" name="payudante_sin_exp" id="payudante_sin_exp" onkeyup="lookup_payudante_sin_exp(this.value);" onblur="fill_payudante_sin_exp(this.value);" class="form-input" />
                            <input type="hidden" name="payudante_user_sin_exp" id="payudante_user_sin_exp" value="<?php echo $primerayudante; ?>">
                            <div class="suggestionsBox" id="suggestions_payudante_sin_exp" style="display: none;">
                                <div class="suggestionList" id="autoSuggestionsList_payudante_sin_exp">
                                    &nbsp;
                                </div>
                            </div>
                        </div>
                        <div class="primero">
                            <label for="segundoayudante_sin_expp" class="form-label">Segundo Ayudante</label>
                            <input type="text" size="30" value="<?php echo $sayudante; ?>" name="sayudante_sin_exp" id="sayudante_sin_exp" onkeyup="lookup_sayudante_sin_exp(this.value);" onblur="fill_sayudante_sin_exp(this.value);" class="form-input" />
                            <input type="hidden" name="sayudante_user_sin_exp" id="sayudante_user_sin_exp" value="<?php echo $segundoayudante; ?>">
                            <div class="suggestionsBox" id="suggestions_sayudante_sin_exp" style="display: none;">
                                <div class="suggestionList" id="autoSuggestionsList_sayudante_sin_exp">
                                    &nbsp;
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="flex">
                        <div class="primero">
                            <label for="instrumentista_sin_expp" class="form-label">Enfermera(o) Instrumentista</label>
                            <input type="text" size="30" value="<?php echo $instrumentista; ?>" name="instrumentista_sin_exp" id="instrumentista_sin_exp" onkeyup="lookup_instrumentista_sin_exp(this.value);" onblur="fill_instrumentista_sin_exp(this.value);" class="form-input" />
                            <input type="hidden" name="instrumentista_user_sin_exp" id="instrumentista_user_sin_exp" value="<?php echo $enfermera; ?>">
                            <div class="suggestionsBox" id="suggestions_instrumentista_sin_exp" style="display: none;">
                                <div class="suggestionList" id="autoSuggestionsList_instrumentista_sin_exp">
                                    &nbsp;
                                </div>
                            </div>
                        </div>
                        <div class="primero">
                            <label for="circulante_sin_expp" class="form-label">Enfermera(o) Circulante</label>
                            <input type="text" size="30" value="<?php echo $circulante; ?>" name="circulante_sin_exp" id="circulante_sin_exp" onkeyup="lookup_circulante_sin_exp(this.value);" onblur="fill_circulante_sin_exp(this.value);" class="form-input" />
                            <input type="hidden" name="circulante_user_sin_exp" id="circulante_user_sin_exp" value="<?php echo $circulante; ?>">
                            <div class="suggestionsBox" id="suggestions_circulante_sin_exp" style="display: none;">
                                <div class="suggestionList" id="autoSuggestionsList_circulante_sin_exp">
                                    &nbsp;
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="flex">
                        <div class="primero">
                            <label  class="form-label">Anestesiólogo</label>
                            <input type="text" size="30" value="<?php echo $nombre_anestesiologo; ?>" name="anestesiologo_sin_exp" id="anestesiologo_sin_exp" onkeyup="lookup_anestesiologo_sin_exp(this.value);" onblur="fill_anestesiologo_sin_exp(this.value);" class="form-input">
                            <input type="hidden" name="anestesiologo_user_sin_exp" id="anestesiologo_user_sin_exp" value="<?php echo $anestesiologo; ?>">
                            <div class="suggestionsBox" id="suggestions_anestesiologo_sin_exp" style="display: none;">
                                <div class="suggestionList" id="autoSuggestionsList_anestesiologo_sin_exp">
                                    &nbsp;
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="flex">
                        <div class="primero">
                            <label  class="form-label">Quirófano</label>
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
                    <input type='hidden' name='cotizacion' id='cotizacion' value='' disabled>
                    <input type="hidden" name="user_login" id="user_login" value="<?php echo $user; ?>">
                    <input type="hidden" name="cirugiaid" id="cirugiaid" value="<?php echo $id; ?>">
                    <input type="hidden" name="modificado_por" id="modificado_por" value="<?php echo $modificado_por; ?>">

                    <div class="primero">
                        <div class="action-buttons">
                            <?php
                            if ($cotizacion2 != 0) {
                                $id_det_cotizacion = '';
                                echo " " . "<a href='index.php?acc=vFormModDetalles&id=$id_det_cotizacion&idcir=$id' class='btn-primary'>Modificar Detalles</a>";

                                echo " " . "<a href='javascript:void(0);' onclick=borrar_detalles_cirugia('$id_det_cotizacion','$id') class='btn-three'>Borrar Detalles</a>";
                            } else {

                                echo " " . "<a href='index.php?acc=vFormAddDetalles&idcir=$id' class='btn-primary'>Agregar Detalles</a>";
                            }
                            ?>
                        </div>
                    </div>
                    <input type="submit" name="modcirugia" id="modcirugia" value="Modificar Cirugia" class="submit-button">
                    <div id="cirugiadiv"></div>
                </form>
            </div>
        </div>
    </div>
    <script type="text/javascript" src="./assets/js/cirugias/timePicker.js"></script>

    <script type="text/javascript" src="./assets/js/cirugias/validar_modCirugiaSinExpMedEnf.js"></script>
</body>

</html>