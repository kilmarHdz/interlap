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
    <title>INTERLAP | Modificar Paquetes Preestablecidos</title>
    <script type="text/javascript" src="./assets/js/cotizar_procedimiento/autoload_items_paquete_mod.js"></script>

    <script type="text/javascript" src="./assets/js/cotizar_procedimiento/show_items_paquetes_mod.js"></script>

    <script type="text/javascript" src="./assets/js/cotizar_procedimiento/mod_items_paquetes.js"></script>

    <script type="text/javascript" src="./assets/js/cotizar_procedimiento/borrar_items_paquetes_mod.js"></script>
    <link rel="stylesheet" href="./assets/css/general.css">
    <link rel="stylesheet" href="./assets/css/cotizar_procedimiento/addpaquetesnew.css">
</head>

<body onload="mod_medicamentos_paquete_pre(); mod_insumos_paquete_pre(); mod_equipos_paquete_pre(); mod_servicios_paquete_pre(); mod_examenes_paquete_pre(); mod_alimentos_paquete_pre();">
    <div class="rightdiv2">
        <div class="contenedor">
            <div class="form-title">Modificar Paquete de Cirugía Preestablecido</div>
            <div class="action-buttons">
                <a href='index.php?acc=vPaquetesPreestablecidos' class="btn-primary">Regresar</a>
            </div>
            <div class="contenedorabajo">
                <?php
                if ($resdatos < 1) {

                    echo "<div class='form-label'>No hay datos sobre este Paquete Preestablecido.</div>";
                } else {
                ?>
                    <form name='mod_paquete_preestablecido_cirugia' id='mod_paquete_preestablecido_cirugia' action='index.php?acc=update_paquete_preestablecido_cirugia' method='POST'>
                        <div class="flex">
                            <div class="primero">
                                <input type="hidden" id="ciru" name="ciru" value="<?php echo $cirugia; ?>">
                                <input type="hidden" id="id_paquete_pre" name="id_paquete_pre" value="<?php echo $id; ?>">
                                <label for="" class="form-label">Seleccione Especialidad</label>
                                <select name='especialidad_paquete_mod' id='especialidad_paquete_mod' onchange='docirugia();' class="form-select">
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
                                <label for="" class="form-label">Nombre de la Cirugía</label>
                                <input type='text' id='cirugia_paquete_mod' name='cirugia_paquete_mod' value='<?php echo $cirugia; ?>' class="form-input">
                            </div>
                        </div>
                        <div class="flex">
                            <div class="primero">
                                <label for="" class="form-label">Duración de Procedimiento</label>
                                <select name='tiempo_paquete_mod' id='tiempo_paquete_mod' class="form-select">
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
                                <label for="" class="form-label">Días de estancia hospitalaria</label>
                                <select name="dias_paquete_mod" id="dias_paquete_mod" class="form-select">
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
                                <label for="" class="form-label">Tipo de anestesia</label>
                                <select name="anestesia_paquete_mod" id="anestesia_paquete_mod" class="form-select">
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
                                <label for="" class="form-label">Abordaje</label>
                                <select name='tipo_cirugia_paquete_mod' id='tipo_cirugia_paquete_mod' class="form-select">
                                    <?php
                                    for ($i = 0; $i < 6; $i++) {

                                        if ($abordaje == $abor[$i]) {

                                            echo  "<option value='" . $abor[$i] . "' selected>" . $abor[$i] . "</option>";
                                        } else {

                                            echo  "<option value='" . $abor[$i] . "'>" . $abor[$i] . "</option>";
                                        }
                                    }
                                    ?>
                                </select>
                            </div>
                        </div>
                        <div class="flex">
                            <div class="primero">
                                <label for="" class="form-label">Medicamentos Incluidos</label>
                                <div class="flex">
                                    <select id="cantidad_medicamento_paquete" name="cantidad_medicamento_paquete" class="form-select small">
                                        <?php
                                        for ($i = 1; $i <= 100; $i++) {
                                            echo "<option value='$i'>$i</option>";
                                        }
                                        ?>
                                    </select>
                                    <input type="text" size="30" value="" id="inputString_medicamentos_paquete_mod" onkeyup="lookup_medicamentos_paquete_mod(this.value);" onblur="fill_medicamentos_paquete_mod();" class="form-input">
                                    <div class="suggestionsBox" id="suggestions_medicamentos_paquete_mod" style="display: none;">
                                        <div class="suggestionList" id="autoSuggestionsList_medicamentos_paquete_mod">&nbsp;</div>
                                    </div>
                                </div>
                            </div>
                            <div class="primero">
                                <label for="" class="form-label">Total de Medicamentos</label>
                                <input type='text' name='total_meds' id='total_meds' value='<?php echo $total_meds; ?>' class='form-input' placeholder="$">
                            </div>
                        </div>
                        <br>
                        <div id="div_meds2" align="center"></div>
                        <div class="flex">
                            <div class="primero">
                                <label for="" class="form-label">Insumos Incluidos</label>
                                <div class="flex">
                                    <select id="cantidad_insumo_paquete" name="cantidad_insumo_paquete" class="form-select small">
                                        <?php
                                        for ($i = 1; $i <= 100; $i++) {

                                            echo "<option value='$i'>$i</option>";
                                        }
                                        ?>
                                    </select>
                                    <input type="text" size="30" value="" id="inputString_insumos_paquete_mod" onkeyup="lookup_insumos_paquete_mod(this.value);" onblur="fill_insumos_paquete_mod();" class="form-input">
                                    <div class="suggestionsBox" id="suggestions_insumos_paquete_mod" style="display: none;">
                                        <div class="suggestionList" id="autoSuggestionsList_insumos_paquete_mod">&nbsp;</div>
                                    </div>
                                </div>
                            </div>
                            <div class="primero">
                                <label for="" class="form-label">Total de Insumos</label>
                                <input type='text' name='total_insumos' id='total_insumos' value='<?php echo $total_ins; ?>' class='form-input'>
                            </div>
                        </div>
                        <br>
                        <div id="div_ins2" align="center"></div>
                        <div class="flex">
                            <div class="primero">
                                <label for="" class="form-label">Equipos Incluidos</label>
                                <div class="flex">
                                    <select id="cantidad_equipo_paquete" name="cantidad_equipo_paquete" class="form-select small">
                                        <?php
                                        for ($i = 1; $i <= 100; $i++) {

                                            echo "<option value='$i'>$i</option>";
                                        }
                                        ?>
                                        <input type="text" size="30" value="" id="inputString_equipos_paquete_mod" onkeyup="lookup_equipos_paquete_mod(this.value);" onblur="fill_equipos_paquete_mod();" class="form-input">
                                        <div class="suggestionsBoxx" id="suggestions_equipos_paquete_mod" style="display: none;">
                                            <div class="suggestionListt" id="autoSuggestionsList_equipos_paquete_mod">&nbsp;</div>
                                        </div>
                                    </select>
                                </div>
                            </div>
                            <div class="primero">
                                <label for="" class="form-label">Total en Equipos</label>
                                <input type='text' name='total_equipos' id='total_equipos' value='<?php echo $total_equi; ?>' class='form-input'>
                            </div>
                        </div>
                        <br>
                        <div id="div_equi2" align="center"></div>
                        <div class="flex">
                            <div class="primero">
                                <label for="" class="form-label">Servicios Incluidos</label>
                                <div class="flex">
                                    <select id="cantidad_servicio_paquete" name="cantidad_servicio_paquete" class="form-select small">
                                        <?php
                                        for ($i = 1; $i <= 100; $i++) {

                                            echo "<option value='$i'>$i</option>";
                                        }

                                        ?>
                                    </select>
                                    <input type="text" size="30" value="" id="inputString_servicios_paquete_mod" onkeyup="lookup_servicios_paquete_mod(this.value);" onblur="fill_servicios_paquete_mod();" class="form-input">
                                    <div class="suggestionsBoxx" id="suggestions_servicios_paquete_mod" style="display: none;">
                                        <div class="suggestionListt" id="autoSuggestionsList_servicios_paquete_mod">&nbsp;</div>
                                    </div>
                                </div>
                            </div>
                            <div class="primero">
                                <label for="" class="form-label">Total en Servicios</label>
                                <input type='text' name='total_servicios' id='total_servicios' value='<?php echo $total_ser; ?>' class='form-input'>
                            </div>
                        </div>
                        <br>
                        <div id="div_ser2" align="center"></div>
                        <div class="flex">
                            <div class="primero">
                                <label for="" class="form-label">Exámenes Incluidos</label>
                                <div class="flex">
                                    <select id="cantidad_examen_paquete" name="cantidad_examen_paquete" class="form-select small">
                                        <?php
                                        for ($i = 1; $i <= 100; $i++) {

                                            echo "<option value='$i'>$i</option>";
                                        }
                                        ?>
                                    </select>
                                    <input type="text" size="30" value="" id="inputString_examenes_paquete_mod" onkeyup="lookup_examenes_paquete_mod(this.value);" onblur="fill_examenes_paquete_mod();" class="form-input">
                                    <div class="suggestionsBoxx" id="suggestions_examenes_paquete_mod" style="display: none;">
                                        <div class="suggestionListt" id="autoSuggestionsList_examenes_paquete_mod">&nbsp;</div>
                                    </div>
                                </div>
                            </div>
                            <div class="primero">
                                <label for="" class="form-label">Total en Exámenes</label>
                                <input type='text' name='total_examenes' id='total_examenes' value='<?php echo $total_exa; ?>' class="form-input">
                            </div>
                        </div>
                        <br>
                        <div id="div_exa2" align="center"></div>
                        <div class="flex">
                            <div class="primero">
                                <label for="" class="form-label">Alimentos Incluidos</label>
                                <div class="flex">
                                    <select id="cantidad_alimento_paquete" name="cantidad_alimento_paquete" class="form-select small">
                                        <?php
                                        for ($i = 1; $i <= 100; $i++) {

                                            echo "<option value='$i'>$i</option>";
                                        }
                                        ?>
                                    </select>
                                    <input type="text" size="30" value="" id="inputString_alimentos_paquete_mod" onkeyup="lookup_alimentos_paquete_mod(this.value);" onblur="fill_alimentos_paquete_mod();" class="form-input">
                                    <div class="suggestionsBoxx" id="suggestions_alimentos_paquete_mod" style="display: none;">
                                        <div class="suggestionListt" id="autoSuggestionsList_alimentos_paquete_mod">&nbsp;</div>
                                    </div>
                                </div>
                            </div>
                            <div class="primero">
                                <label for="" class="form-label">Total en Alimentos</label>
                                <input type='text' name='total_alimentos' id='total_alimentos' value='<?php echo $total_ali; ?>' class="form-input">
                            </div>
                        </div>
                        <br>
                        <div id="div_ali2" align="center"></div>
                        <div class="flex">
                            <div class="primero">
                                <label for="" class="form-label">Precio en Paquete Ecónomico</label>
                                <input type='text' name='precio_paquete_mod' id='precio_paquete_mod' value='<?php $precio; ?>' class="form-input">
                            </div>
                        </div>
                        <div class="primero">
                            <label for="" class="form-label">Condiciones Especiales</label>
                            <textarea name='condiciones_paquete_mod' id='condiciones_paquete_mod' rows='8' cols='50' class="form-input textarea"><?php echo $condiciones; ?></textarea>
                        </div>
                        <div class="primero">
                            <input type="submit" name="modpaquete" id="modpaquete" value="Modificar Paquete" class="submit-button">
                        </div><br>
                        <div id="resdiv"></div>
                    </form>
                <?php
                }
                ?>
            </div>
        </div>
    </div>
</body>

</html>