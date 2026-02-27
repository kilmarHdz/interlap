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
    <title>INTERLAP | Agregar cirugia</title>
    <script type="text/javascript" src="./assets/js/cirugias_exp/cirugias_exp_all.js"></script>

    <script type="text/javascript" src="./assets/js/cirugias_exp/show_pte_exp.js"></script>

    <script type="text/javascript" src="./assets/js/cirugias/jquery.timePicker.js"></script>
    <link rel="stylesheet" href="assets/css/general.css">
    <link rel="stylesheet" href="assets/css/cirugias_exp/new_add2.css">
</head>

<body>
    <?php
    // esto es para agarrar el pid si la redireccion viene desde un expediente e imprimir el nombre del paciente en el input indicado 

    if (isset($_GET['pid'])) {
        $get_pid = $_GET['pid'];
        $nombre_paciente = $obj->ObtenerNombrePaciente2($conx, $get_pid);
        $nombre_paciente = is_string($nombre_paciente) ? $nombre_paciente : '';
        $input_paciente = <<<INPUT
        <input type="text" size="30" class="form-input" id="inputString_pte_exp" 
               onkeyup="lookup_pte_exp(this.value);" onblur="fill_pte_exp();"
               placeholder="Seleccionar paciente" value="$nombre_paciente"/>
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                // Mostrar la información del paciente automáticamente
                show_pte_exp('$get_pid', false);
                
                // Asegurarse de que los divs de información estén visibles
                document.getElementById('nompac').style.display = 'block';
                document.getElementById('infopaciente').style.display = 'block';
            });
        </script>
        INPUT;
    } else {
        $input_paciente = <<<INPUT
        <input type="text" size="30" class="form-input" id="inputString_pte_exp" 
               onkeyup="lookup_pte_exp(this.value);" onblur="fill_pte_exp();"
               placeholder="Seleccionar paciente"/>
        INPUT;
    }
    ?>
    <div class="rightdiv2">
        <div class="container">
            <div align="center" class="tituloverde">Agregar Nueva Cirugía</div>
            <form name="addcirconexp" id="addcirconexp" action="index.php?acc=insert_cirugia_con_exp" method="POST" class="form-container">

                <div class="primero justify">
                    <label class="form-label">Nombre del Paciente</label>
                    <?php echo $input_paciente ?>
                    <div class="suggestionsBox" id="suggestions_pte_exp" style="display: none;">
                        <div class="suggestionList" id="autoSuggestionsList_pte_exp">
                            &nbsp;
                        </div>
                    </div>
                    <div><span id="nompac" style="display: none; "></span></div>
                    <div class="infopaciente" id="infopaciente" style="display: none;">
                    </div>
                    <input type="hidden" name="estacita" id="estacita" value="<?php echo $id; ?>">
                </div>
                <div class="segundo">
                    <label for="procedimiento_con_exp" class="form-label">Cirugía</label>
                    <textarea name="procedimiento_con_exp" id="procedimiento_con_exp" cols="30" rows="2"
                        onkeyup="lookup_pro_con_exp(this.value);" onblur="fill_pro_con_exp(this.value);" class="form-input form-textarea"
                        placeholder="Nombre de la cirugía"></textarea>
                    <div class="suggestionsBox" id="suggestions_pro_con_exp" style="display: none;">

                        <div class="suggestionList" id="autoSuggestionsList_pro_con_exp">

                            &nbsp;

                        </div>

                    </div>
                </div>

                <div class="primero">
                    <label class="form-label">Detalles de Cirugía</label>
                    <div class="divs-par">
                        <input type="text" name="desde" id="desde" size="5" value="14:00" readonly="readonly" class="form-input form-hors">
                        <select name="duracion_cirugia" id="duracion_cirugia" class="form-select">
                            <option value="0.5">0.5</option>
                            <option value="1">1</option>
                            <option value="2" selected>2</option>
                            <option value="3">3</option>
                            <option value="4">4</option>
                            <option value="5">5</option>
                            <option value="6">6</option>
                            <option value="7">7</option>
                            <option value="8">8</option>
                            <option value="9">9</option>
                            <option value="10">10</option>
                            <option value="11">11</option>
                            <option value="12">12</option>
                            <option value="13">13</option>
                            <option value="14">>=14</option>
                        </select>
                    </div>
                </div>
                <div class="segundo">
                    <label for="nom_especifico_pro_con_exp" class="form-label">Nombre Especifico</label>
                    <textarea class="form-input form-textarea" name="nom_especifico_pro_con_exp" id="nom_especifico_pro_con_exp" cols="30" rows="2"
                        placeholder="Nombre especifico del procedimiento"></textarea>
                </div>
                <div class="primero">
                    <label for="fechacirugia" class="form-label">Fecha de la Cirugía</label>
                    <input id="fechacirugia" name="fechacirugia" type="text" size="9" onclick='scwShow(this,event);'
                        class="form-input" placeholder="Seleccionar Fecha" readonly />
                </div>
                <div class="divs-par responsive">
                    <div class="primero normal-p">
                        <label for="cirujano_principal_exp" class="form-label">Cirujano</label>

                        <input type="text" size="30" value="" name="cirujano_principal_exp" id="cirujano_principal_exp" onkeyup="lookup_cirujano_principal_exp(this.value);" onblur="fill_cirujano_principal_exp(this.value);" class="form-input" autocomplete="off" />
                        <input type="hidden" name="cirujano_user_principal_exp" id="cirujano_user_principal_exp">
                        <div class="suggestionsBox" id="suggestions_cirujano_principal_exp" style="display: none;">
                            <div class="suggestionList" id="autoSuggestionsList_cirujano_principal_exp">
                                &nbsp;
                            </div>
                        </div>
                    </div>

                    <div class="segundo normal-s"><label class="form-label">Primer ayudante</label>
                        <input type="text" size="30" value="" name="primerayudante" id="primerayudante"onkeyup="lookup_primerayudante(this.value);" onblur="fill_primerayudante(this.value);" class="form-input" autocomplete="off" />
                        <input type="hidden" name="primerayudante_user" id="primerayudante_user">
                        <div class="suggestionsBox" id="suggestions_primerayudante" style="display: none;">
                            <div class="suggestionList" id="autoSuggestionsList_primerayudante">
                                &nbsp;
                            </div>
                        </div>
                    </div>
                </div>

                <div class="primero">
                    <label for="segundoayudante" class="form-label">Segundo ayudante</label>
                    <input type="text" size="30" value="" name="segundoayudante" id="segundoayudante" onkeyup="lookup_segundoayudante(this.value);" onblur="fill_segundoayudante(this.value);" class="form-input" autocomplete="off" />
                    <input type="hidden" name="segundoayudante_user" id="segundoayudante_user">
                    <div class="suggestionsBox" id="suggestions_segundoayudante" style="display: none;">
                        <div class="suggestionList" id="autoSuggestionsList_segundoayudante">
                            &nbsp;
                        </div>
                    </div>
                </div>

                <div class="divs-par responsive">
                    <div class="primero normal-p">
                        <label for="anestesiologo_con_exp" class="form-label">Anestesiólogo</label>
                        <input type="text" size="30" value="" name="anestesiologo_con_exp" id="anestesiologo_con_exp" onkeyup="lookup_anestesiologo_con_exp(this.value);" onblur="fill_anestesiologo_con_exp(this.value);" class="form-input" autocomplete="off" />
                        <input type="hidden" name="anestesiologo_user_con_exp" id="anestesiologo_user_con_exp">
                        <div class="suggestionsBox" id="suggestions_anestesiologo_con_exp" style="display: none;">
                            <div class="suggestionList" id="autoSuggestionsList_anestesiologo_con_exp">
                                &nbsp;
                            </div>
                        </div>
                    </div>

                    <div class="segundo normal-s">
                        <label for="enfermera" class="form-label">Enfermera(o) Instrumentista</label>
                        <input type="text" size="30" value="" name="enfermera" id="enfermera" onkeyup="lookup_enfermera(this.value);" onblur="fill_enfermera(this.value);" class="form-input" autocomplete="off" />
                        <input type="hidden" name="enfermera_user" id="enfermera_user">
                        <div class="suggestionsBox" id="suggestions_enfermera" style="display: none;">
                            <div class="suggestionList" id="autoSuggestionsList_enfermera">
                                &nbsp;
                            </div>
                        </div> 
                    </div>
                </div>

                <div class="primero">
                    <label for="circulante" class="form-label">Enfermera(o) Circulante</label>
                    <input type="text" size="30" value="" name="circulante" id="circulante" onkeyup="lookup_circulante(this.value);" onblur="fill_circulante(this.value);" class="form-input" autocomplete="off" />
                    <input type="hidden" name="circulante_user" id="circulante_user">
                    <div class="suggestionsBox" id="suggestions_circulante" style="display: none;">
                        <div class="suggestionList" id="autoSuggestionsList_circulante">
                            &nbsp;
                        </div>
                    </div> 
                </div>
                <div class="segundo">
                    <label for="hospital" class="form-label">Hospital</label>
                    <input type="text" value="INTERLAP" class="form-input" readonly>
                    <input type="hidden" name="hospital" id="hospital" value="INTERLAP">
                </div>
                <div class="primero">
                    <label for="asesor_cirugia" class="form-label">Asesor</label>
                    <input type="text" size="30" value="" name="asesor_cirugia" id="asesor_cirugia" onkeyup="lookup_asesor_cirugia(this.value);" onblur="fill_asesor_cirugia(this.value);" class="form-input" autocomplete="off" />
                    <input type="hidden" name="asesor_cirugia_user" id="asesor_cirugia_user">
                    <div class="suggestionsBox" id="suggestions_asesor_cirugia" style="display: none;">
                        <div class="suggestionList" id="autoSuggestionsList_asesor_cirugia">
                            &nbsp;
                        </div>
                    </div>
                </div>
                <div class="segundo">
                    <label for="quirofano" class="form-label">Quirófano</label>
                    <select name='quirofano' id='quirofano' class="form-select">

                        <option value=''></option>

                        <option value='1'>Quirófano 1</option>

                        <option value='2'>Quirófano 2</option>

                        <option value='Procedimientos'>Procedimientos</option>

                    </select>
                </div>
                <div class="primero">
                    <label class="form-label">Cotización del Cirujano</label>
                    <input type="text" size="30" value="" name="cotizacion" id="cotizacion" onkeyup="lookup_cotizacion_sin_exp(this.value);" onblur="fill_cotizacion_sin_exp(this.value);" class="form-input">
                    <div class="suggestionsBox" id="suggestions_cotizacion" style="display: none;">
                        <div class="suggestionList" id="autoSuggestionsList_cotizacion">
                        </div>
                    </div>
                </div>
                <div class="segundo">
                    <label class="form-label">Pagador</label>
                    <select name="pagador" id="pagador" onchange="pagador_nom();" class="form-select">

                        <option value=""></option>

                        <option value="Paciente">Paciente</option>

                        <option value="Medico">Médico</option>

                        <option value="Seguro Medico">Seguro Médico</option>

                        <option value="INELBAL">INELBAL</option>

                        <option value="Otro">Otro</option>

                    </select>
                    <span id="nompagador1" style="display:none;">Nombre Pagador:</span>
                    <span id="nompagador2" style="display:none;"><input type="text" name="nom_pagador" id="nom_pagador" style="width: 250px;"></span>
                </div>
                <div class="primero">
                    <label class="form-label">Tipo de Paquete</label>
                    <select name="tipo_paquete" id="tipo_paquete" class="form-select">

                        <option value=""></option>

                        <option value="Estandar">Estándar</option>

                        <option value="Economico">Económico</option>

                        <option value="Seguro_Medico">Seguro Medico</option>

                        <option value="Premium">Premium</option>
                    </select>
                </div>
                <div class="segundo">
                    <label class="form-label">Presupuesto</label>
                    <input type="text" name="presupuesto" id="presupuesto" class="form-input">
                </div>
                <input type="hidden" name="user_login_con_exp" id="user_login_con_exp" value="<?php echo $user ?>">

                <input type="submit" name="addcirugia" id="addcirugia" value="Agregar Cirugia" class="submit-button">
            </form>
        </div>
    </div>
</body>
<script type="text/javascript" src="./assets/js/cirugias/timePicker.js"></script>

<script type="text/javascript" src="./assets/js/cirugias_exp/validar_addCirugiaAdmin.js"></script>

</html>