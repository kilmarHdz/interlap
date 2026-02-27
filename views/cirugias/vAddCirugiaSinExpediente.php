<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Programación de Cirugía</title>
    <link rel="stylesheet" href="assets/css/cirugias/new_addSinExp2.css">
    <link rel="stylesheet" href="./assets/css/general.css">
    <script type="text/javascript" src="./assets/js/cirugias/cirugias_all.js"></script>
    <script type="text/javascript" src="./assets/js/cirugias/jquery.timePicker.js"></script>
    <!-- <script type="text/javascript" src="./assets/js/cirugias/timePicker.js"></script> -->
</head>

<body>
    <div class="rightdiv2">
        <div class="container">
            <form name="addcirsinexp" id="addcirsinexp" action="index.php?acc=insertCir_sinExp" method="POST" class="form-container">
                <h2 class="form-title">Programar Cirugía</h2>
                <div class="form-grid">
                    <div class="form-group">
                        <label for="fechacirugia" class="form-label">Fecha de la Cirugía</label>
                        <input id="fechacirugia" name="fechacirugia" type="text" class="form-input" onclick='scwShow(this,event);' readonly placeholder="Seleccionar fecha" />
                    </div>
                    <div class="form-group">
                        <label class="form-label">Detalles de Cirugía</label>
                        <div class="inline-grid">
                            <input type="text" name="desde" id="desde" value="14:00" readonly="readonly" class="form-input time-input" />
                            <select name="duracion_cirugia" id="duracion_cirugia" class="form-select">
                                <option value="0.5">0.5 horas</option>
                                <option value="1">1 hora</option>
                                <option value="2" selected>2 horas</option>
                                <option value="3">3 horas</option>
                                <option value="4">4 horas</option>
                                <option value="5">5 horas</option>
                                <option value="6">6 horas</option>
                                <option value="7">7 horas</option>
                                <option value="8">8 horas</option>
                                <option value="9">9 horas</option>
                                <option value="10">10 horas</option>
                                <option value="11">11 horas</option>
                                <option value="12">12 horas</option>
                                <option value="13">13 horas</option>
                                <option value="14">≥14 horas</option>
                            </select>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="paciente" class="form-label">Nombre del Paciente</label>
                        <input type="text" id="paciente" name="paciente" class="form-input" placeholder="Nombre completo del paciente" />
                    </div>
                    <div class="form-group">
                        <label for="procedimiento_pro_sin_exp" class="form-label">Cirugía</label>
                        <textarea name="procedimiento_pro_sin_exp" id="procedimiento_pro_sin_exp" class="form-input form-textarea" rows="2" onkeyup="lookup_pro_sin_exp(this.value);"
                            onblur="fill_pro_sin_exp(this.value);" placeholder="Describa el procedimiento"></textarea>
                        <div id="suggestions_pro_sin_exp" class="suggestions-box hidden">
                            <div id="autoSuggestionsList_pro_sin_exp" class="suggestion-list"></div>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="nom_especifico" class="form-label">Nombre Específico</label>
                        <textarea name="nom_especifico" id="nom_especifico" class="form-input form-textarea" rows="2" placeholder="Nombre específico del procedimiento"></textarea>
                    </div>
                    <div class="form-group">
                        <label for="cirujano_sin_expp" class="form-label">Cirujano</label>
                        <input type="text" size="30" value="" name="cirujano_sin_exp" id="cirujano_sin_exp" onkeyup="lookup_cirujano_sin_exp(this.value);" onblur="fill_cirujano_sin_exp(this.value);" class="form-input" />
                        <input type="hidden" name="cirujano_user_sin_exp" id="cirujano_user_sin_exp">
                        <div class="suggestionsBox" id="suggestions_cirujano_sin_exp" style="display: none;">
                            <div class="suggestionList" id="autoSuggestionsList_cirujano_sin_exp">
                                &nbsp;
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="primerayudante_sin_expp" class="form-label">Primer Ayudante</label>
                        <input type="text" size="30" value="" name="payudante_sin_exp" id="payudante_sin_exp" onkeyup="lookup_payudante_sin_exp(this.value);" onblur="fill_payudante_sin_exp(this.value);" class="form-input" />
                        <input type="hidden" name="payudante_user_sin_exp" id="payudante_user_sin_exp">
                        <div class="suggestionsBox" id="suggestions_payudante_sin_exp" style="display: none;">
                            <div class="suggestionList" id="autoSuggestionsList_payudante_sin_exp">
                                &nbsp;
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="segundoayudante_sin_expp" class="form-label">Segundo Ayudante</label>
                        <input type="text" size="30" value="" name="sayudante_sin_exp" id="sayudante_sin_exp" onkeyup="lookup_sayudante_sin_exp(this.value);" onblur="fill_sayudante_sin_exp(this.value);" class="form-input" />
                        <input type="hidden" name="sayudante_user_sin_exp" id="sayudante_user_sin_exp">
                        <div class="suggestionsBox" id="suggestions_sayudante_sin_exp" style="display: none;">
                            <div class="suggestionList" id="autoSuggestionsList_sayudante_sin_exp">
                                &nbsp;
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="instrumentista_sin_expp" class="form-label">Enfermera(o) Instrumentista</label>
                        <input type="text" size="30" value="" name="instrumentista_sin_exp" id="instrumentista_sin_exp" onkeyup="lookup_instrumentista_sin_exp(this.value);" onblur="fill_instrumentista_sin_exp(this.value);" class="form-input" />
                        <input type="hidden" name="instrumentista_user_sin_exp" id="instrumentista_user_sin_exp">
                        <div class="suggestionsBox" id="suggestions_instrumentista_sin_exp" style="display: none;">
                            <div class="suggestionList" id="autoSuggestionsList_instrumentista_sin_exp">
                                &nbsp;
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="circulante_sin_expp" class="form-label">Enfermera(o) Circulante</label>
                        <input type="text" size="30" value="" name="circulante_sin_exp" id="circulante_sin_exp" onkeyup="lookup_circulante_sin_exp(this.value);" onblur="fill_circulante_sin_exp(this.value);" class="form-input" />
                        <input type="hidden" name="circulante_user_sin_exp" id="circulante_user_sin_exp">
                        <div class="suggestionsBox" id="suggestions_circulante_sin_exp" style="display: none;">
                            <div class="suggestionList" id="autoSuggestionsList_circulante_sin_exp">
                                &nbsp;
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="anestesiologo_sin_exp" class="form-label">Anestesiólogo</label>
                        <input type="text" size="30" value="" name="anestesiologo_sin_exp" id="anestesiologo_sin_exp" onkeyup="lookup_anestesiologo_sin_exp(this.value);" onblur="fill_anestesiologo_sin_exp(this.value);" class="form-input" />
                        <input type="hidden" name="anestesiologo_user_sin_exp" id="anestesiologo_user_sin_exp">
                        <div class="suggestionsBox" id="suggestions_anestesiologo_sin_exp" style="display: none;">
                            <div class="suggestionList" id="autoSuggestionsList_anestesiologo_sin_exp">
                                &nbsp;
                            </div>
                        </div>
                    </div>
                    <div class="form-group quirofano-group">
                        <label for="quirofano" class="form-label">Quirófano</label>
                        <select name="quirofano" id="quirofano" class="form-select">
                            <option value="">Seleccionar Quirófano</option>
                            <option value="1">Quirófano 1</option>
                            <option value="2">Quirófano 2</option>
                            <option value="Procedimientos">Procedimientos</option>
                        </select>
                    </div>
                    <div class="form-group quirofano-group">
                        <label for="cotizacion" class="form-label">Cotizacion del cirujano</label>
                        <?php
                        if ($id_cotizacion == 0) {
                        ?>
                            <input type="text" size="30" value="" name="cotizacion" id="cotizacion" onkeyup="lookup_cotizacion_sin_exp(this.value);" onblur="fill_cotizacion_sin_exp(this.value);" class="form-input">
                            <div class="suggestionsBox" id="suggestions_cotizacion" style="display: none;">
                                <div class="suggestionList" id="autoSuggestionsList_cotizacion">
                                    &nbsp;
                                </div>
                            </div>
                        <?php
                        } else {

                            echo "<input type='hidden' name='cotizacion' id='cotizacion' value='-' class='form-input'>";
                        }
                        ?>
                    </div>
                    <div class="form-group quirofano-group">
                        <label for="pagador" class="form-label">Pagador</label>
                        <select name="pagador" id="pagador" onchange="pagador_nom();" class="form-select">
                            <option value=""></option>
                            <option value="Paciente">Paciente</option>
                            <option value="Medico">Médico</option>
                            <option value="Seguro Medico">Seguro Médico</option>
                            <option value="INELBAL">INELBAL</option>
                            <option value="Otro">Otro</option>

                        </select>
                        <span id="nompagador1" style="display:none;" class="form-label">Nombre Pagador:</span>
                        <span id="nompagador2" style="display:none;">
                            <input type="text" name="nom_pagador" id="nom_pagador" class="form-input">
                        </span>
                    </div>
                    <div class="form-group quirofano-group">
                        <label class="form-label">Tipo de Paquete</label>
                        <select name="tipo_paquete" id="tipo_paquete" class="form-select">
                            <option value=""></option>
                            <option value="Estandar">Estándar</option>
                            <option value="Economico">Económico</option>
                            <option value="Seguro_Medico">Seguro Medico</option>
                            <option value="Premium">Premium</option>
                        </select>
                    </div>
                    <div class="form-group quirofano-group">
                        <label class="form-label">Presupuesto</label>
                        <input type="text" name="presupuesto" id="presupuesto" class="form-input">
                    </div>
                </div>
                <!-- <input type="hidden" name="cotizacion" id="cotizacion" value=""> -->
                <input type="hidden" name="user_login" id="user_login" value="<?php echo $user; ?>">
                <input type="hidden" name="id_cotizacion" id="id_cotizacion" value="<?php echo $id_cotizacion; ?>">
                <button type="submit" name="addcirugia" id="addcirugia" class="submit-button">Programar Cirugía</button>
            </form>
            <div id="cirugiadiv"></div>
        </div>
    </div>
    <script type="text/javascript" src="./assets/js/cirugias/timePicker.js"></script>
    <script type="text/javascript" src="./assets/js/cirugias/validacion_add.js"></script>
</body>

</html>