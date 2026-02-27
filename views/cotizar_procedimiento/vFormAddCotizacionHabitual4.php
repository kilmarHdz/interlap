<?php
    if (!isset($_SESSION['vsUser']) || empty($_SESSION['vsUser'])) {
        // header("Location: index.php?acc=vlogin");
        echo "<script>top.location.replace('../../index.php?acc=vlogin');</script>";
        exit;
    }
?>
<script type="text/javascript" src="./assets/js/cotizar_procedimiento/cotizaciones.js"></script>

<script type="text/javascript" src="./assets/js/cotizar_procedimiento/autoload_items.js"></script>

<script type="text/javascript" src="./assets/js/cotizar_procedimiento/eliminar_item_cotizacion.js"></script>

<script type="text/javascript" src="./assets/js/cotizar_procedimiento/add_items.js"></script>

<?php

    echo "<body onload='autoload_items2(\"$rol\");'>"; 

?>

    <div class="right_content">

        <div align="center" class="tituloverde" >Pedir Cotización de Procedimiento/Cirugía</div><br />

        <form name='add_cotizacion_habitual' id='add_cotizacion_habitual' action='index.php?acc=insert_cotizacion_habitual' method='POST'>

            <table>

                <tr>

                    <td>Asignar a Médico INTERLAP:</td>

                    <td>

                        <div>

                            <input type="text" size="30" value="" name="medico_asignado" id="medico_asignado" onkeyup="lookup_medico_asignado(this.value);" onblur="fill_medico_asignado(this.value);" style="width: 280px;"/>

                            <input type="hidden" name="medico_asignado_user" id="medico_asignado_user">

                        </div>



                        <div class="suggestionsBox" id="suggestions_medico_asignado" style="display: none;">

                            <img src="./assets/images/upArrow.png" style="position: relative; top: -12px; left: 30px;" alt="upArrow" />

                            <div class="suggestionList" id="autoSuggestionsList_medico_asignado" style="width: 250px;">

                                &nbsp;

                            </div>

                        </div>

                    </td>

                </tr>

                <tr>

                    <td>

                        Nombre de Cirugía:

                    </td>

                    <td>

                        <input type='text' name='cirugia_cot' id='cirugia_cot' size='40'>

                    </td>

                </tr>

                <tr>

                    <td>

                        Tipo de Servicio: 

                    </td>

                    <td>

                        <select name='paquete_cot' id='paquete_cot'>

                            <option value='Economico'>Económico</option>

                            <option value='Estandar'>Estándar</option>

                            <option value='Premium'>VIP</option>

                            <option value='Premium'>Seguro Médico</option>

                        </select>

                    </td>

                </tr>

                <tr>

                    <td>

                        Duración de Procedimiento: 

                    </td>

                    <td>

                        <select name='tiempo_cot' id='tiempo_cot'>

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

                    </td>

                </tr>

                <tr>

                    <td>

                        Días de estancia

                        hospitalaria: 

                    </td>

                    <td>



                        <select name='dias_cot' id='dias_cot'>

                            <option value=''></option>

                            <option value='Ambulatorio'>Ambulatorio</option>

                            <option value='1 dia'>1 dia</option>

                            <option value='2 dias'>2 dias</option>

                            <option value='3 dias'>3 dias</option>

                            <option value='4 dias'>4 dias</option>

                            <option value='5 dias'>5 dias</option>

                            <option value='Mas de 5 dias'>Mas de 5 dias</option>

                        </select>

                    </td>

                </tr>

                <tr>

                    <td>

                        Tipo de anestesia: 

                    </td>

                    <td>

                        <select name='anestesia_cot' id='anestesia_cot'>

                            <option value='General intravenosa'>General intravenosa</option>

                            <option value='Anestesia local'>Anestesia local</option>

                            <option value='Raquidea'>Raquídea</option>

                            <option value='Epidural'>Epidural</option>

                            <option value='General con gas'>General con gas</option>

                            <option value='Otro tipo'>Otro tipo</option>

                        </select>

                    </td>

                </tr>

                <tr>

                    <td>

                        Abordaje:

                    </td>

                    <td>

                        <select name="tipo_cirugia_cot" id="tipo_cirugia_cot">

                            <option value="Abierta">Abierta</option>

                            <option value="Laparoscopica Basica">Laparoscópica Básica</option>

                            <option value="Laparoscopica Avanzada">Laparoscópica Avanzada</option>

                            <option value="Artroscopia">Artroscopia</option>

                            <option value="Endoscopica Urologia/ORL">Endoscópica Urología/ORL</option>

                        </select>

                    </td>

                </tr>

                <tr>

                    <td>

                        Equipo de Electrocirugía Requerido: 

                    </td>

                    <td>

                        <input type="checkbox" name="c1" id="c1" value='Cauterio Monopolar' checked>Cauterio Monopolar

                        <input type="checkbox" name="c2" id="c2" value='Cauterio Bipolar'>Cauterio Bipolar

                        <input type="checkbox" name="c3" id="c3" value='Ligasure o similar'>Ligasure o similar

                        <input type="checkbox" name="c4" id="c4" value='Bisturi Armonico'>Bisturí Armonico

                    </td>

                </tr>

                <tr>

                    <td>

                        Otro Equipo Requerido: 

                    </td>

                    <td>

                        <input type="checkbox" name="d1" id="d1" value='Gastroscopio o Duodenoscopio'>Gastroscopio o Duodenoscopio

                        <input type="checkbox" name="d2" id="d2" value='Colonoscopio'>Colonoscopio

                        <input type="checkbox" name="d3" id="d3" value='Brazo en C o Fluoroscopio'>Brazo en C o Fluoroscopio<br />

                        <input type="checkbox" name="d4" id="d4" value='Rayos X Portatil'>Rayos X Portátil

                        <input type="checkbox" name="d5" id="d5" value='USG en Quirofano'>USG en Quirófano

                    </td>

                </tr>

                <tr>

                    <td>

                        Edad del paciente: 

                    </td>

                    <td>

                        <input type="text" size="2" name="edad_cot" id="edad_cot" maxlength="3"> años

                    </td>

                </tr>

                <tr>

                    <td>

                    Enfermedades que padece: 

                    </td>

                    <td>

                        <input type="checkbox" name="e1" id="e1" value='Diabetes'>Diabetes

                        <input type="checkbox" name="e2" id="e2" value='Hipertension'>Hipertensión

                        <input type="checkbox" name="e3" id="e3" value='Cardiopatia'>Cardiopatía

                        <input type="checkbox" name="e4" id="e4" value='Neumopatia'>Neumopatía

                        <input type="checkbox" name="e5" id="e5" value='Transtorno renal'>Transtorno renal<br />

                        <input type="checkbox" name="e6" id="e6" value='Coagulopatia'>Coagulopatia

                        <input type="checkbox" name="e7" id="e7" value='Otra enfermedad'>Otra enfermedad

                    </td>

                </tr>

                <tr>

                    <td>

                        Área a Utilizar: 

                    </td>

                    <td>

                        <select name="area_cot" id="area_cot">

                            <option value="Quirofano">Quirofano</option>

                            <option value="Pequena Cirugia">Pequeña Cirugía</option>

                        </select>

                    </td>

                </tr>

                <tr>

                    <td>

                        Antibióticos, medicamentos o <br />	insumos especiales requeridos: 

                    </td>

                    <td>

                        <input type="number" id="cantidad_items1" name="cantidad_items1" value="1" class="form-select primero-small" />

                        <input type="text" size="30" value="" id="inputString_items_admins_enf" onkeyup="lookup_items_admins_enf(this.value);" onblur="fill_items_admins_enf();" />

                        <div class="suggestionsBox" id="suggestions_items_admins_enf" style="display: none;">

                        <img src="./assets/images/upArrow.png" style="position: relative; top: -12px; left: 30px;" alt="upArrow" />

                        <div class="suggestionList" id="autoSuggestionsList_items_admins_enf">&nbsp;</div><br />

                    </td>

                </tr>

                <tr>

                    <td colspan="2" align="justify">

                        <label class="sub_titulo_cotizacion">

                            <p>Escoja primero la cantidad y luego seleccione el medicamento o insumo a agregar.</p>

                            <p>Detalle aquí: antibióticos, procoagulantes, anticoagulantes, drenos, mallas, y otros que rutinariamente no se incluyen. <br />No necesita detallar

                            aquí: anestésicos, guantes, sueros, descartables, catéteres, jeringas. Si quiere consultar la <br />lista completa de medicamentos e insumos que no requiere detallar porque se incluyen de forma rutinaria, haga <br />clic en el siguiente link.</p>

                        </label>

                    </td>

                </tr>

                <tr>

                    <td colspan="2" align="center">

                        <p><a href="index.php?acc=vListaMedicamentosIncluidos" target="_blank">LISTA DE MEDICAMENTOS E INSUMOS INCLUIDOS</a></p>

                    </td>

                </tr>

                <tr>

                    <td>

                        Agregar Hemoderivados <br /> y Examen: 

                    </td>

                    <td>

                        <input type="number" id="cantidad_items2" name="cantidad_items2" value="1" class="form-select primero-small" />

                        <input type="text" size="30" value="" id="inputStringg_items_admins_enf2" onkeyup="lookup_items_admins_enf2(this.value);" onblur="fill_items_admins_enf2();" />

                        <div class="suggestionsBoxx" id="suggestionss_items_admins_enf2" style="display: none;">

                        <img src="./assets/images/upArrow.png" style="position: relative; top: -12px; left: 30px;" alt="upArrow" />

                        <div class="suggestionListt" id="autoSuggestionsListt_items_admins_enf2">&nbsp;</div>

                    </td>

                </tr>

                <tr>

                    <td>

                        Agregar información: 

                    </td>

                    <td>

                        <textarea name="info_cot" id="info_cot" rows="2" cols="25"></textarea>

                    </td>

                </tr>

            </table>

            <br /><br />



            <div id="items_cotizacion" align="center"></div>

            <br /><br />



            <input type="hidden" name="user_rol" id="user_rol" value="<?php echo $rol; ?>">

            <input type="submit" name="add_cotizacion" id="add_cotizacion" value="Enviar Solicitud" class="new_btn_principal">

        </form>

        <br />

        <div id="resdiv"></div>    

        <br /><br />

    </div>

</body>

<script type="text/javascript" src="./assets/js/cotizar_procedimiento/validar_addCotizacionHabitual.js"></script>