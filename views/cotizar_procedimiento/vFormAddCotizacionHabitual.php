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
    <title>INTERLAP | Cotización Habitual</title>
    <link rel="stylesheet" href="./assets/css/general.css">
    <link rel="stylesheet" href="./assets/css/cotizar_procedimiento/habitualnew3.css">
    <script type="text/javascript" src="./assets/js/cotizar_procedimiento/cotizaciones.js"></script>
    <script type="text/javascript" src="./assets/js/cotizar_procedimiento/autoload_items.js"></script>
    <script type="text/javascript" src="./assets/js/cotizar_procedimiento/eliminar_item_cotizacion.js"></script>
    <script type="text/javascript" src="./assets/js/cotizar_procedimiento/add_items.js"></script>
</head>

<body onload="autoload_items();">
    <div class="rightdiv2">
        <div class="contenedor">
            <header class="contenidoarriba">
                <h1 class="form-title">Pedir Cotización de Procedimiento/Cirugía</h1>
            </header>
            <section class="contenedorform">
                <form name='add_cotizacion_habitual' id='add_cotizacion_habitual' action='index.php?acc=insert_cotizacion_habitual' method='POST'>
                    <div class="divspar">
                        <div class="primero">
                            <label for="" class="form-label">Asignar a Médico INTERLAP</label>
                            <input type="text" class="form-input" size="30" value="" name="medico_asignado" id="medico_asignado" onkeyup="lookup_medico_asignado(this.value);" onblur="fill_medico_asignado(this.value);" />
                            <input type="hidden" name="medico_asignado_user" id="medico_asignado_user">
                            <div class="suggestionsBox" id="suggestions_medico_asignado" style="display: none;">
                                <div class="suggestionList" id="autoSuggestionsList_medico_asignado">
                                    &nbsp;
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="divspar">
                        <div class="primero">
                            <label for="" class="form-label">Nombre de Cirugía</label>
                            <input type='text' name='cirugia_cot' id='cirugia_cot' size='40' class="form-input">
                        </div>
                        <div class="primero">
                            <label for="" class="form-label">Tipo de Servicio</label>
                            <select name='paquete_cot' id='paquete_cot' class="form-select">

                                <option value='Economico'>Económico</option>

                                <option value='Estandar'>Estándar</option>

                                <option value='Premium'>VIP</option>

                                <option value='Premium'>Seguro Médico</option>

                            </select>
                        </div>
                    </div>
                    <div class="divspar">
                        <div class="primero">
                            <label for="" class="form-label">Duración de Procedimiento</label>
                            <select name='tiempo_cot' id='tiempo_cot' class="form-select">

                                <option value=''></option>

                                <option value='30 min'>30 min</option>

                                <option value='1 hora'>1 hora</option>

                                <option value='1 hora 30 min'>1 hora 30 min</option>

                                <option value='2 horas'>2 horas</option>

                                <option value='3 horas'>3 horas</option>

                                <option value='4 horas'>4 horas</option>

                                <option value='5 horas'>5 horas</option>

                                <option value='6 horas'>6 horas</option>

                                <option value='7 horas'>7 horas</option>

                                <option value='8 horas'>8 horas</option>

                                <option value='Mas de 8 horas'>Más de 8 horas</option>

                            </select>
                        </div>
                        <div class="primero">
                            <label for="" class="form-label">Días de estancia hospitalaria</label>
                            <select name='dias_cot' id='dias_cot' class="form-select">

                                <option value=''></option>

                                <option value='Ambulatorio'>Ambulatorio</option>

                                <option value='1 dia'>1 dia</option>

                                <option value='2 dias'>2 dias</option>

                                <option value='3 dias'>3 dias</option>

                                <option value='4 dias'>4 dias</option>

                                <option value='5 dias'>5 dias</option>

                                <option value='Mas de 5 dias'>Mas de 5 dias</option>

                            </select>
                        </div>
                    </div>
                    <div class="divspar">
                        <div class="primero">
                            <label for="" class="form-label">Tipo de anestesia</label>
                            <select name='anestesia_cot' id='anestesia_cot' class="form-select">

                                <option value='General intravenosa'>General intravenosa</option>

                                <option value='Anestesia local'>Anestesia local</option>

                                <option value='Raquidea'>Raquídea</option>

                                <option value='Epidural'>Epidural</option>

                                <option value='General con gas'>General con gas</option>

                                <option value='Otro tipo'>Otro tipo</option>

                            </select>
                        </div>
                        <div class="primero">
                            <label for="" class="form-label">Abordaje</label>
                            <select name="tipo_cirugia_cot" id="tipo_cirugia_cot" class="form-select">

                                <option value="Abierta">Abierta</option>

                                <option value="Laparoscopica Basica">Laparoscópica Básica</option>

                                <option value="Laparoscopica Avanzada">Laparoscópica Avanzada</option>

                                <option value="Artroscopia">Artroscopia</option>

                                <option value="Endoscopica Urologia/ORL">Endoscópica Urología/ORL</option>

                            </select>
                        </div>
                    </div>
                    <div class="divspar">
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
                    </div>
                    <div class="divspar">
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
                    </div>
                    <div class="divspar">
                        <div class="primero">
                            <fieldset>
                                <legend class="form-label">Enfermedades que padece</legend>
                                <div class="checkbox-group">
                                    <label class="checkbox-item">
                                        <input type="checkbox" name="e1" id="e1" value="Diabetes">
                                        Diabetes
                                    </label>
                                    <label class="checkbox-item">
                                        <input type="checkbox" name="e2" id="e2" value="Hipertension">
                                        Hipertensión
                                    </label>
                                    <label class="checkbox-item">
                                        <input type="checkbox" name="e3" id="e3" value="Cardiopatia">
                                        Cardiopatía
                                    </label>
                                    <label class="checkbox-item">
                                        <input type="checkbox" name="e4" id="e4" value="Neumopatia">
                                        Neumopatía
                                    </label>
                                    <label class="checkbox-item">
                                        <input type="checkbox" name="e5" id="e5" value="Transtorno renal">
                                        Transtorno renal
                                    </label>
                                    <label class="checkbox-item">
                                        <input type="checkbox" name="e6" id="e6" value="Coagulopatia">
                                        Coagulopatía
                                    </label>
                                    <label class="checkbox-item">
                                        <input type="checkbox" name="e7" id="e7" value="Otra enfermedad">
                                        Otra enfermedad
                                    </label>
                                </div>
                            </fieldset>
                        </div>
                    </div>
                    <div class="divspar">
                        <div class="primero primero-small">
                            <label for="edad_cot" class="form-label">Edad del paciente</label>
                            <input type="number" name="edad_cot" id="edad_cot" min="0" max="150" class="form-input input-small">
                        </div>

                        <div class="primero primero-dos">
                            <label for="area_cot" class="form-label">Área a Utilizar</label>
                            <select name="area_cot" id="area_cot" class="form-select">
                                <option value="Quirofano">Quirófano</option>
                                <option value="Pequena Cirugia">Pequeña Cirugía</option>
                            </select>
                        </div>
                    </div>
                    <div class="divspar">
                        <div class="primero">
                            <input type="button" name="subtotal1" id="subtotal1" value="Calcular Subtotal 1" class="submit-button" onclick="suma_subtotal1();">
                            <div id="div_cal1" align="center"></div>
                        </div>
                    </div>
                    <div class="divspar">
                        <!-- Medicamentos -->
                        <div class="primero">
                            <label class="form-label">Antibióticos, medicamentos o insumos especiales requeridos</label>
                            <div class="divspar">
                                <input type="number" id="cantidad_items1" name="cantidad_items1" value="1" class="form-select primero-small" />
                                <input type="text" id="inputString_items_admins1"
                                    onkeyup="lookup_items_admins1(this.value);" onblur="lookup_items_admins1();"
                                    class="form-input">
                            </div>
                            <div class="suggestionsBox" id="suggestions_items_admins1" style="display: none;">
                                <div class="suggestionList" id="autoSuggestionsList_items_admins1">&nbsp;</div>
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
                                <input type="number" id="cantidad_items2" name="cantidad_items2" value="1" class="form-select primero-small" />
                                <input type="text" id="inputStringg_items_admins2"
                                    onkeyup="lookupp_items_admins2(this.value);"
                                    onblur="lookupp_items_admins2();"
                                    class="form-input">
                                <div id="suggestionss_items_admins2" class="suggestionsBoxx" style="display: none;">
                                    <div id="autoSuggestionsListt_items_admins2" class="suggestionListt"></div>
                                </div>
                            </div>

                        </div>
                    </div>
                    <section class="primero">
                        <label for="info_cot" class="form-label">Información Adicional</label>
                        <textarea name="info_cot" id="info_cot" class="form-input textarea"></textarea>
                        <div id="items_cotizacion" style="text-align: center;"></div>
                        <?php
                        $usuarioconectado = $_SESSION['vsUser'];
                        $prueba_esto = mysqli_query($conx, "select * from cotizar_insumos where login = '$usuarioconectado' limit 1");
                        if ($prueba_esto->num_rows > 0) {
                            while ($datos = mysqli_fetch_array($prueba_esto)) {
                                $prueba2 = $datos['identificador_usuario'];
                            }
                        } else {
                            $prueba2 = null;
                        }
                        ?>
                        <input type="hidden" name="user_cotizar" id="user_cotizar" value="<?php echo $prueba2; ?>" readonly>
                    </section>
                    <div class="divspar">
                        <div class="primero">
                            <input type="button" name="subtotal2" id="subtotal2" value="Calcular Subtotal 2" class="submit-button" onclick="suma_subtotal2();">
                            <div id="div_cal2" align="center"></div>
                        </div>
                        <div class="primero">
                            <input type="button" name="total" id="total" value="Calcular Total" class="submit-button" onclick="suma_total();">
                            <div id="total_suma" align="center"></div>
                        </div>
                    </div>
                    <input type="submit" name="add_cotizacion" id="add_cotizacion" value="Enviar Solicitud" class="submit-button">
                </form>
                <div id="resdiv"></div>
            </section>
        </div>
    </div>
    <script type="text/javascript" src="./assets/js/cotizar_procedimiento/validar_addCotizacionHabitual.js"></script>
</body>

</html>