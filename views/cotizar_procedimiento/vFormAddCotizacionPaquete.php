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
    <title>INTERLAP | Cotizar Paquete</title>
    <script type="text/javascript" src="./assets/js/cotizar_procedimiento/paquete_preestablecido.js"></script>
    <script type="text/javascript" src="./assets/js/cotizar_procedimiento/cotizaciones.js"></script>
    <link rel="stylesheet" href="./assets/css/cotizar_procedimiento/habitualnew3.css">
</head>

<body>
    <div class="rightdiv2">
        <div class="contenedor">
            <div class="contenidoarriba">
                <div class="form-title">
                    <span>Paquetes Preestablecidos</span>
                </div>
            </div>
            <div class="contenedorform">
                <form name='add_cotizacion_paquete' id='add_cotizacion_paquete' action='index.php?acc=insert_cotizacion_paquete' method='POST'>
                    <div class="primero">
                        <label for="" class="form-label">Especialidad</label>
                        <select name="especialidad_paquete" id="especialidad_paquete" onchange="paquete_cirugia();" class="form-select">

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
                        <label for="" class="form-label">Nombre de la Cirugía</label>
                        <?php

                        echo "<div name='cirugiasdiv' id='cirugiasdiv'>";

                        echo "<select name='cirugia_paquete' id='cirugia_paquete' class='form-select'>";

                        echo "<option value=''></option>";

                        echo "</select>";

                        echo "</div>";

                        ?>
                    </div>
                    <div class="primero">
                        <label for="" class="form-label">Asignar a medico</label>
                        <input type="text" size="30" value="" name="medico_asignado" id="medico_asignado" onkeyup="lookup_medico_asignado(this.value);" onblur="fill_medico_asignado(this.value);" class="form-input">
                        <input type="hidden" name="medico_asignado_user" id="medico_asignado_user">
                        <div class="suggestionsBox" id="suggestions_medico_asignado" style="display: none;">
                            <div class="suggestionList" id="autoSuggestionsList_medico_asignado">
                                &nbsp;
                            </div>
                        </div>
                    </div>
                    <div class="primero">
                        <p>Si la cirugía que desea consultar no se encuentra en la lista, <br />puede solicitar cotización en el área de COTIZACIÓN <br />HABITUAL DE CIRUGÍA haciendo click <a href="index.php?acc=vFormAddCotizacionHabitual">AQUÍ</a>.</p></label>
                    </div>

                    <input type="submit" name="addpaquete" id="addpaquete" value="Enviar" class="submit-button">
                </form>
                <div id="resdiv"></div>
            </div>
        </div>
    </div>
</body>
<script type="text/javascript" src="./assets/js/cotizar_procedimiento/validar_addCotizacionPaquete.js"></script>
</html>