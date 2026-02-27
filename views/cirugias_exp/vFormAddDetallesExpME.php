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
    <title>INTERLAP | Agregar Detalles Cirugia</title>
    <script type="text/javascript" src="./assets/js/cirugias_exp/autoload_detalles.js"></script>
    <script type="text/javascript" src="./assets/js/cirugias_exp/detalles_cirugia.js"></script>
    <script type="text/javascript" src="./assets/js/cirugias_exp/add_insumos.js"></script>
    <script type="text/javascript" src="./assets/js/cirugias_exp/borrar_insumo.js"></script>
    <link rel="stylesheet" href="./assets/css/general.css">
    <link rel="stylesheet" href="./assets/css/cirugias_exp/modnew.css">
</head>

<body onload='show_items_enfmed();'>
    <div class="rightdiv2">
        <div class="contenedor">
            <div class="contenidoarriba">
                <div class="form-title">Agregar Detalles de Cirugía</div>
                <div class="action-buttons">
                    <a href='index.php?acc=vModCirugiaConExp&id=<?php echo $id_cirugia ?>' class="btn-primary">Modificar Cirugía</a>
                </div>
            </div>
            <div class="contenidobajo">
                <form name='add_detalles_cirugia_exp' id='add_detalles_cirugia_exp' action='index.php?acc=insert_detalles_cirugia_exp' method='POST' class="form2">
                    <input type='hidden' name='id_cirugia_exp' id='id_cirugia_exp' value="<?php echo $id_cirugia ?>">
                    <div class="flex">
                        <div class="primero">
                            <label class="form-label">Nombre de Cirugía</label>
                            <input type='text' name='cirugia_exp' id='cirugia_exp' size='40' class="form-input">
                        </div>
                        <div class="primero">
                            <label class="form-label">Tipo de Servicio</label>
                            <?php

                            echo "<select name='paquete_exp' id='paquete_exp' class='form-select'>";

                            echo "<option value='Economico'>Económico</option>";

                            echo "<option value='Estandar'>Estándar</option>";

                            echo "<option value='Premium'>VIP</option>";

                            echo "<option value='Premium'>Seguro Médico</option>";

                            echo "</select>";

                            ?>
                        </div>
                    </div>
                    <div class="flex">
                        <div class="primero">
                            <label class="form-label">Duración de Procedimiento</label>
                            <?php

                            echo "<select name='tiempo_exp' id='tiempo_exp' class='form-select'>";

                            echo "<option value=''></option>";

                            echo "<option value='30 min'>30 min</option>";

                            echo "<option value='1 hora'>1 hora</option>";

                            echo "<option value='1 hora 30 min'>1 hora 30 min</option>";

                            echo "<option value='2 horas'>2 horas</option>";

                            echo "<option value='3 horas'>3 horas</option>";

                            echo "<option value='4 horas'>4 horas</option>";

                            echo "<option value='5 horas'>5 horas</option>";

                            echo "<option value='6 horas'>6 horas</option>";

                            echo "<option value='7 horas'>7 horas</option>";

                            echo "<option value='8 horas'>8 horas</option>";

                            echo "<option value='Mas de 8 horas'>Más de 8 horas</option>";

                            echo "</select>";

                            ?>
                        </div>
                        <div class="primero">
                            <label class="form-label">Días de estancia hospitalaria</label>
                            <?php

                            echo "<select name='dias_exp' id='dias_exp' class='form-select'>";

                            echo "<option value=''></option>";

                            echo "<option value='Ambulatorio'>Ambulatorio</option>";

                            echo "<option value='1 dia'>1 dia</option>";

                            echo "<option value='2 dias'>2 dias</option>";

                            echo "<option value='3 dias'>3 dias</option>";

                            echo "<option value='4 dias'>4 dias</option>";

                            echo "<option value='5 dias'>5 dias</option>";

                            echo "<option value='Mas de 5 dias'>Mas de 5 dias</option>";

                            echo "</select>";

                            ?>
                        </div>
                    </div>
                    <div class="flex">
                        <div class="primero">
                            <label class="form-label">Tipo de anestesia</label>
                            <?php

                            echo "<select name='anestesia_exp' id='anestesia_exp' class='form-select'>";

                            echo "<option value='General intravenosa'>General intravenosa</option>";

                            echo "<option value='Anestesia local'>Anestesia local</option>";

                            echo "<option value='Raquidea'>Raquídea</option>";

                            echo "<option value='Epidural'>Epidural</option>";

                            echo "<option value='General con gas'>General con gas</option>";

                            echo "<option value='Otro tipo'>Otro tipo</option>";

                            echo "</select>";

                            ?>
                        </div>
                        <div class="primero">
                            <label class="form-label">Abordaje</label>
                            <select name="tipo_cirugia_exp" id="tipo_cirugia_exp" class="form-select">

                                <option value="Abierta">Abierta</option>

                                <option value="Laparoscopica Basica">Laparoscópica Básica</option>

                                <option value="Laparoscopica Avanzada">Laparoscópica Avanzada</option>

                                <option value="Artroscopia">Artroscopia</option>

                                <option value="Endoscopica Urologia/ORL">Endoscópica Urología/ORL</option>

                            </select>
                        </div>
                    </div>
                    <div class="primero">
                        <fieldset>
                            <legend class="form-label">Equipo de Electrocirugía Requerido</legend>
                            <div class="checkbox-group">
                                <label class="checkbox-item">
                                    <input type="checkbox" name="c1" id="c1" value="Cauterio Monopolar" checked>
                                    Cauterio Monopolar
                                </label>
                                <label class="checkbox-item">
                                    <input type="checkbox" name="c2" id="c2" value="Cauterio Bipolar">
                                    Cauterio Bipolar
                                </label>
                                <label class="checkbox-item">
                                    <input type="checkbox" name="c3" id="c3" value="Ligasure o similar">
                                    Ligasure o similar
                                </label>
                                <label class="checkbox-item">
                                    <input type="checkbox" name="c4" id="c4" value="Bisturi Armonico">
                                    Bisturí Armónico
                                </label>
                            </div>
                        </fieldset>
                    </div>
                    <div class="primero">
                        <fieldset>
                            <legend class="form-label">Otro Equipo Requerido</legend>
                            <div class="checkbox-group">
                                <label class="checkbox-item">
                                    <input type="checkbox" name="d1" id="d1" value="Gastroscopio o Duodenoscopio">
                                    Gastroscopio o Duodenoscopio
                                </label>
                                <label class="checkbox-item">
                                    <input type="checkbox" name="d2" id="d2" value="Colonoscopio">
                                    Colonoscopio
                                </label>
                                <label class="checkbox-item">
                                    <input type="checkbox" name="d3" id="d3" value="Brazo en C o Fluoroscopio">
                                    Brazo en C o Fluoroscopio
                                </label>
                                <label class="checkbox-item">
                                    <input type="checkbox" name="d4" id="d4" value="Rayos X Portatil">
                                    Rayos X Portátil
                                </label>
                                <label class="checkbox-item">
                                    <input type="checkbox" name="d5" id="d5" value="USG en Quirofano">
                                    USG en Quirófano
                                </label>
                            </div>
                        </fieldset>
                    </div>
                    <div class="primero">
                        <fieldset>
                            <legend class="form-label">Enfermedades que padece</legend>
                            <div class="checkbox-group">
                                <label class="checkbox-item">
                                    <input type="checkbox" name="e1" id="e1" value='Diabetes'>
                                    Diabetes
                                </label>
                                <label class="checkbox-item">
                                    <input type="checkbox" name="e2" id="e2" value='Hipertension'>
                                    Hipertensión
                                </label>
                                <label class="checkbox-item">
                                    <input type="checkbox" name="e3" id="e3" value='Cardiopatia'>
                                    Cardiopatía
                                </label>
                                <label class="checkbox-item">
                                    <input type="checkbox" name="e4" id="e4" value='Neumopatia'>
                                    Neumopatía
                                </label>
                                <label class="checkbox-item">
                                    <input type="checkbox" name="e5" id="e5" value='Transtorno renal'>
                                    Transtorno renal
                                </label>
                                <label class="checkbox-item">
                                    <input type="checkbox" name="e5" id="e5" value='Coagulopatia'>
                                    Coagulopatia
                                </label>
                                <label class="checkbox-item">
                                    <input type="checkbox" name="e5" id="e5" value='Otra enfermedad'>
                                    Otra enfermedad
                                </label>
                            </div>
                        </fieldset>
                    </div>
                    <div class="primero">
                        <fieldset>
                            <legend class="form-label">Enfermedades que padece</legend>
                            <div class="checkbox-group">
                                <label class="checkbox-item">
                                    <input type="checkbox" name="e1" id="e1" value='Diabetes'>
                                    Diabetes
                                </label>
                                <label class="checkbox-item">
                                    <input type="checkbox" name="e2" id="e2" value='Hipertension'>
                                    Hipertensión
                                </label>
                                <label class="checkbox-item">
                                    <input type="checkbox" name="e3" id="e3" value='Cardiopatia'>
                                    Cardiopatía
                                </label>
                                <label class="checkbox-item">
                                    <input type="checkbox" name="e4" id="e4" value='Neumopatia'>
                                    Neumopatía
                                </label>
                                <label class="checkbox-item">
                                    <input type="checkbox" name="e5" id="e5" value='Transtorno renal'>
                                    Transtorno renal
                                </label>
                                <label class="checkbox-item">
                                    <input type="checkbox" name="e5" id="e5" value='Coagulopatia'>
                                    Coagulopatia
                                </label>
                                <label class="checkbox-item">
                                    <input type="checkbox" name="e5" id="e5" value='Otra enfermedad'>
                                    Otra enfermedad
                                </label>
                            </div>
                        </fieldset>
                    </div>
                    <div class="flex">
                        <div class="primero">
                            <label class="form-label">Edad (años)</label>
                            <input type="text" size="2" name="edad_exp" id="edad_exp" maxlength="3" class="form-input">
                        </div>
                        <div class="primero">
                            <label class="form-label">Área a Utilizar</label>
                            <select name="area_exp" id="area_exp" class="form-select">

                                <option value="Quirofano">Quirofano</option>

                                <option value="Pequena Cirugia">Pequeña Cirugía</option>

                            </select>
                        </div>
                    </div>
                    <div class="primero">
                        <label class="form-label">Antibióticos, medicamentos o insumos especiales requeridos</label>
                        <div class="flex">

                            <select id="cantidad_exp2" name="cantidad_exp2" class="form-select small">
                                <?php
                                for ($i = 1; $i <= 20; $i++) {
                                    echo "<option value='$i'>$i</option>";
                                }
                                ?>
                            </select>
                            <input type="text" size="30" value="" id="inputString_exp2" onkeyup="lookup_insumos_exp2(this.value);"
                                onblur="fill_insumos_exp2();" class="form-input small2">
                            <div class="suggestionsBox" id="suggestions_exp2" style="display: none;">
                                <div class="suggestionList" id="autoSuggestionsList_exp2">&nbsp;</div>
                            </div>
                        </div>
                    </div>
                    <div class="primero">
                        <label class="form-label">Agregar equipo, Servicios ó Examen</label>
                        <div class="flex">
                            <select id="cantidaddd_exp" name="cantidaddd_exp" class="form-select small">

                                <?php

                                for ($i = 1; $i <= 20; $i++) {

                                    echo "<option value='$i'>$i</option>";
                                }

                                ?>

                            </select>
                            <input type="text" size="30" value="" id="inputStringgg_exp" onkeyup="lookup_examen_exp(this.value);" onblur="fill_examen_exp();" class="form-input small2">
                            <div class="suggestionsBoxx" id="suggestionsss_exp" style="display: none;">
                                <div class="suggestionListt" id="autoSuggestionsListtt_exp">&nbsp;</div>
                            </div>
                        </div>
                    </div>
                    <div class="primero">
                        <label class="form-label">Agregar información</label>
                        <textarea name="info_exp" id="info_exp" rows="2" cols="25" class="form-input textarea"></textarea>
                    </div>
                    <div id="show_items_admin" align="center"></div>
                    <input type="submit" name="add_detalles_cirugia" id="add_detalles_cirugia" value="Guardar Detalles" class="submit-button">
                    <div id="resdiv"></div>
                </form>
            </div>
        </div>
    </div>
    <script type="text/javascript" src="./assets/js/cirugias_exp/validar_addDetallesCirugia.js"></script>
</body>

</html>