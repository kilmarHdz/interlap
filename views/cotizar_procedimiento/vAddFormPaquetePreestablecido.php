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
    <title>INTERLAP | Agregar Paquetes preestablecidos</title>
    <script type="text/javascript" src="./assets/js/cotizar_procedimiento/autoload_items_paquetes.js"></script>

    <script type="text/javascript" src="./assets/js/cotizar_procedimiento/show_items_paquetes.js"></script>

    <script type="text/javascript" src="./assets/js/cotizar_procedimiento/add_items_paquetes.js"></script>

    <script type="text/javascript" src="./assets/js/cotizar_procedimiento/borrar_items_paquetes.js"></script>
    <link rel="stylesheet" href="./assets/css/general.css">
    <link rel="stylesheet" href="./assets/css/cotizar_procedimiento/addpaquetesnew.css">
</head>

<body onload="medicamentos_paquete_pre(); insumos_paquete_pre(); equipos_paquete_pre(); servicios_paquete_pre(); examenes_paquete_pre(); alimentos_paquete_pre();">
    <div class="rightdiv2">
        <div class="contenedor">
            <div class="contenedorarriba">
                <div class="form-title">Agregar Nuevo Paquete de Cirugía Preestablecido</div>
                <div class="action-buttons">
                    <a href='index.php?acc=vPaquetesPreestablecidos' class="btn-primary">Regresar</a>
                </div>
            </div>
            <div class="contenedorabajo">
                <form name='add_paquete_preestablecido_cirugia' id='add_paquete_preestablecido_cirugia' action='index.php?acc=insert_paquete_preestablecido_cirugia' method='POST'>
                    <div class="flex">
                        <div class="primero">
                            <label  class="form-label">Seleccione especialidad</label>
                            <select name="especialidad_paquete_pre" id="especialidad_paquete_pre" class="form-select">

                                <option value="">Seleccione</option>

                                <option value="Cirugia General">Cirugía General</option>

                                <option value="Ginecologia">Ginecología</option>

                                <option value="Cirugia Bariatrica">Cirugía Bariátrica</option>

                                <option value="Coloproctologia">Coloproctología</option>

                                <option value="Urologia">Urología</option>

                                <option value="Ortopedia">Ortopedia</option>

                                <option value="Neurocirugia">Neurocirugía</option>

                                <option value="Cirugia Plastica">Cirugía Plastica</option>

                                <option value="ORL">ORL</option>

                                <option value="Otra Especialidad">Otra Especialidad</option>

                            </select>
                        </div>
                        <div class="primero">
                            <label  class="form-label">Nombre de la Cirugía</label>
                            <input type="text" id="cirugia_paquete_pre" name="cirugia_paquete_pre" value="" class="form-input">
                        </div>
                    </div>
                    <div class="flex">
                        <div class="primero">
                            <label  class="form-label">Duración de Procedimiento</label>
                            <select name='tiempo_paquete_pre' id='tiempo_paquete_pre' class="form-select">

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

                            </select>
                        </div>
                        <div class="primero">
                            <label  class="form-label">Días de estancia hospitalaria</label>
                            <select name='dias_paquete_pre' id='dias_paquete_pre' class="form-select">

                                <option value=''></option>

                                <option value='Ambulatorio'>Ambulatorio</option>

                                <option value='1 dia'>1 dia</option>

                                <option value='2 dias'>2 dias</option>

                                <option value='3 dias'>3 dias</option>

                                <option value='4 dias'>4 dias</option>

                                <option value='5 dias'>5 dias</option>

                                <option value='6 dias'>6 dias</option>

                                <option value='7 dias'>7 dias</option>

                            </select>
                        </div>
                    </div>
                    <div class="flex">
                        <div class="primero">
                            <label  class="form-label">Tipo de anestesia</label>
                            <select name='anestesia_paquete_pre' id='anestesia_paquete_pre' class="form-select">

                                <option value=''></option>

                                <option value='Anestesia local'>Anestesia local</option>

                                <option value='Raquidea'>Raquídea</option>

                                <option value='Epidural'>Epidural</option>

                                <option value='General intravenosa'>General intravenosa</option>

                                <option value='General con gas'>General con gas</option>

                                <option value='Otro tipo'>Otro tipo</option>

                            </select>
                        </div>
                        <div class="primero">
                            <label  class="form-label">Abordaje</label>
                            <select name="tipo_cirugia_paquete_pre" id="tipo_cirugia_paquete_pre" class="form-select">

                                <option value=""></option>

                                <option value="Abierta">Abierta</option>

                                <option value="Laparoscopica Basica">Laparoscópica Básica</option>

                                <option value="Laparoscopica Avanzada">Laparoscópica Avanzada</option>

                                <option value="Artroscopia">Artroscopia</option>

                                <option value="Endoscopica Urologia/ORL">Endoscópica Urología/ORL</option>

                            </select>
                        </div>
                    </div>
                    <div class="flex">
                        <div class="primero">
                            <label  class="form-label">Medicamentos Incluidos</label>
                            <div class="flex">
                                <select id="cantidad_medicamento_paquete" name="cantidad_medicamento_paquete" class="form-select small">
                                    <?php
                                    for ($i = 1; $i <= 100; $i++) {

                                        echo "<option value='$i'>$i</option>";
                                    }
                                    ?>
                                </select>
                                <input type="text" size="30" value="" id="inputString_medicamentos_paquete" onkeyup="lookup_medicamentos_paquete(this.value);" onblur="fill_medicamentos_paquete();" class="form-input">
                            </div>
                            <div class="suggestionsBox" id="suggestions_medicamentos_paquete" style="display: none;">
                                <div class="suggestionList" id="autoSuggestionsList_medicamentos_paquete">&nbsp;</div>
                            </div>
                        </div>
                        <div class="primero">
                            <label  class="form-label">Total de Medicamentos</label>
                            <input type="text" name="total_meds" id="total_meds" value="" class="form-select   " placeholder="$">
                        </div>
                    </div>
                    <br>
                    <div id="div_meds" align="center"></div>
                    <div class="flex">
                        <div class="primero">
                            <label  class="form-label">Insumos Incluidos</label>
                            <div class="flex">
                                <select id="cantidad_insumo_paquete" name="cantidad_insumo_paquete" class="form-select small">
                                    <?php
                                    for ($i = 1; $i <= 100; $i++) {
                                        echo "<option value='$i'>$i</option>";
                                    }
                                    ?>
                                </select>
                                <input type="text" class="form-input" size="30" value="" id="inputString_insumos_paquete" onkeyup="lookup_insumos_paquete(this.value);" onblur="fill_insumos_paquete();" />
                            </div>
                            <div class="suggestionsBox" id="suggestions_insumos_paquete" style="display: none;">
                                <div class="suggestionList" id="autoSuggestionsList_insumos_paquete">&nbsp;</div>
                            </div>
                        </div>
                        <div class="primero">
                            <label  class="form-label">Total de Insumos</label>
                            <input type="text" name="total_insumos" id="total_insumos" value="" class="form-input" placeholder="$">
                        </div>
                    </div>
                    <br>
                    <div id="div_ins" align="center"></div>
                    <div class="flex">
                        <div class="primero">
                            <label  class="form-label">Equipos Incluidos</label>
                            <div class="flex">
                                <select id="cantidad_equipo_paquete" name="cantidad_equipo_paquete" class="form-select small">

                                    <?php

                                    for ($i = 1; $i <= 100; $i++) {

                                        echo "<option value='$i'>$i</option>";
                                    }

                                    ?>

                                </select>
                                <input type="text" size="30" value="" id="inputString_equipos_paquete" onkeyup="lookup_equipos_paquete(this.value);" onblur="fill_equipos_paquete();" class="form-input">
                            </div>
                            <div class="suggestionsBoxx" id="suggestions_equipos_paquete" style="display: none;">
                                <div class="suggestionListt" id="autoSuggestionsList_equipos_paquete">&nbsp;</div>
                            </div>
                        </div>
                        <div class="primero">
                            <label  class="form-label">Total en Equipos</label>
                            <input type="text" name="total_equipos" id="total_equipos" value="" class="form-input" placeholder="$">
                        </div>
                    </div>
                    <br>
                    <div id="div_equi" align="center"></div>
                    <div class="flex">
                        <div class="primero">
                            <label  class="form-label">Servicios Incluidos</label>
                            <div class="flex">
                                <select id="cantidad_servicio_paquete" name="cantidad_servicio_paquete" class="form-select small">
                                    <?php
                                    for ($i = 1; $i <= 100; $i++) {
                                        echo "<option value='$i'>$i</option>";
                                    }
                                    ?>
                                </select>
                                <input type="text" size="30" value="" id="inputString_servicios_paquete" onkeyup="lookup_servicios_paquete(this.value);" onblur="fill_servicios_paquete();" class="form-input">
                                <div class="suggestionsBoxx" id="suggestions_servicios_paquete" style="display: none;">
                                    <div class="suggestionListt" id="autoSuggestionsList_servicios_paquete">&nbsp;</div>
                                </div>
                            </div>
                        </div>
                        <div class="primero">
                            <label  class="form-label">Total en Servicios</label>
                            <input type="text" name="total_servicios" id="total_servicios" value="" class="form-input" placeholder="$">
                        </div>
                    </div>
                    <br>
                    <div id="div_ser" align="center"></div>
                    <div class="flex">
                        <div class="primero">
                            <label  class="form-label">Exámenes Incluidos</label>
                            <div class="flex">
                                <select id="cantidad_examen_paquete" name="cantidad_examen_paquete" class="form-select small">

                                    <?php

                                    for ($i = 1; $i <= 100; $i++) {

                                        echo "<option value='$i'>$i</option>";
                                    }

                                    ?>

                                </select>

                                <input type="text" size="30" value="" id="inputString_examenes_paquete" onkeyup="lookup_examenes_paquete(this.value);" onblur="fill_examenes_paquete();" class="form-input">
                                <div class="suggestionsBoxx" id="suggestions_examenes_paquete" style="display: none;">
                                    <div class="suggestionListt" id="autoSuggestionsList_examenes_paquete">&nbsp;</div>
                                </div>
                            </div>
                        </div>
                        <div class="primero">
                            <label  class="form-label">Total en Exámenes</label>
                            <input type="text" name="total_examenes" id="total_examenes" value="" class="form-input" placeholder="$">
                        </div>
                    </div>
                    <br>
                    <div id="div_exa" align="center"></div>
                    <div class="flex">
                        <div class="primero">
                            <label  class="form-label">Alimentos Incluidos</label>
                            <div class="flex">
                                <select id="cantidad_alimento_paquete" name="cantidad_alimento_paquete" class="form-select small">

                                    <?php

                                    for ($i = 1; $i <= 100; $i++) {

                                        echo "<option value='$i'>$i</option>";
                                    }

                                    ?>

                                </select>
                                <input type="text" size="30" value="" id="inputString_alimentos_paquete" onkeyup="lookup_alimentos_paquete(this.value);" onblur="fill_alimentos_paquete();" class="form-input">
                                <div class="suggestionsBoxx" id="suggestions_alimentos_paquete" style="display: none;">
                                    <div class="suggestionListt" id="autoSuggestionsList_alimentos_paquete">&nbsp;</div>
                                </div>
                            </div>
                        </div>
                        <div class="primero">
                            <label  class="form-label">Total en Alimentos</label>
                            <input type="text" name="total_alimentos" id="total_alimentos" value="" class="form-input" placeholder="$">
                        </div>
                    </div>
                    <br>
                    <div id="div_ali" align="center"></div>
                    <div class="flex">
                        <div class="primero">
                            <label  class="form-label">Precio en Paquete Ecónomico</label>
                            <input type="text" name="precio_paquete_pre" id="precio_paquete_pre" value="" class="form-input" placeholder="$">
                        </div>
                    </div>

                    <div class="primero">
                        <label  class="form-label">Condiciones Especiales</label>
                        <textarea name="condiciones_paquete_pre" id="condiciones_paquete_pre" rows="8" cols="50" class="form-input textarea"></textarea>
                    </div>
                    <div class="primero">
                        <input type="submit" name="addpaquetepre" id="addpaquetepre" value="Agregar Cirugia" class="submit-button">
                    </div>
                    <br>
                    <div id="resdiv"></div>    
                </form>
            </div>
        </div>
    </div>
    <script type="text/javascript" src="./assets/js/cotizar_procedimiento/validar_addPaquetePreestablecido.js"></script>
</body>

</html>