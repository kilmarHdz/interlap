<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>INTERLAP | Agregar Ingreso</title>
    <script type="text/javascript" src="./assets/js/ingreso_egreso/ingreso_egreso.js"></script>
    <link rel="stylesheet" href="./assets/css/general.css">
    <link rel="stylesheet" href="./assets/css/ingreso-egreso/add_new.css">
</head>

<body>
    <div class="rightdiv2">
        <div class="contenedor">
            <?php
            if (array_key_exists('pid', $_GET) && $_GET['pid'] != "") {
                date_default_timezone_set("America/El_Salvador");
                $hoy = date("Y-m-d");
                $horahoy = date("H:i");
                if ($respexistencia == 0) {
                    echo "Lo sentimos, no existe este paciente. Intente una Nueva Búsqueda</a><br /><br />";
                } else {
            ?>
                    <div class="form-title">
                        Agregar Hoja de Ingreso-Egreso de <b><?php echo "$nombre1 $nombre2 $apellido1 $apellido2" ?></b>
                    </div>
                    <div align='center'>
                        <div class="action-buttons">
                            <a href='./index.php?acc=exp&pid=<?php echo $pid ?>' class='btn-primary'>VER EXPEDIENTE</a>
                            <span class="button-separator">•</span>
                            <a href='./index.php?acc=vIngresoEgreso&pid=<?php echo $pid ?>' class='btn-secondary'>HOJAS DE INGRESO-EGRESO</a>
                        </div>
                    </div><br />
                    <div class="contenedor-form">
                        <form name='add_ingreso' id='add_ingreso' action='index.php?acc=insert_ingreso' method='POST' class="form-principal">
                            <div class="divspar">
                                <div class="primeropar">
                                    <label class="form-label">Fecha de ingreso</label>
                                    <input id='fecha' name='fecha' type='text' size='9' onclick='scwShow(this,event);' value="<?php echo $hoy ?>" readonly class="form-input" />
                                </div>

                                <div class="primeropar">
                                    <label class="form-label">Hora de ingreso</label>
                                    <input type="time" id="hora" name="hora" size="5" min="00:00" max="23:59" class="form-input" value="<?php echo $horahoy; ?>">
                                </div>
                            </div>
                            <div class="divspar">
                                <div class="primeropar">
                                    <label for="dias" class="form-label">Dias de estancia</label>
                                    <input type="number" name="dias" id="dias" placeholder="Ingrese numero de dias" min="1" step="1" pattern="\d+" title="Solo números enteros" class="form-input" onchange="calcularFechaEgreso(this.value);" value="1" required>
                                </div>
                            </div>
                            <div class="divspar">
                                <div class="primeropar">
                                    <label class="form-label">Habitación</label>
                                    <select id="habitacion" name="habitacion" class="form-select">
                                        <?php
                                        while ($data = $resultado1->fetch_array()) {
                                            $id_habitacion = $data['id'];
                                            $nom_habitacion = $data['numero'];

                                            echo "<option value='$id_habitacion'>$nom_habitacion</option>";
                                        }
                                        ?>
                                    </select>
                                </div>

                                <div class="primeropar">
                                    <label class="form-label">Familiar responsable</label>
                                    <input type="text" id="familiar" name="familiar" size='40' class="form-input">
                                </div>
                            </div>

                            <div class="divspar">
                                <div class="primeronopar">
                                    <label class="form-label">Médico a cargo</label>
                                    <input type="text" size="30" value="" name="medico_a_cargo" id="medico_a_cargo"
                                        onkeyup="lookup_medico_a_cargo(this.value);" onblur="fill_medico_a_cargo(this.value);" class="form-input" />
                                    <input type="hidden" name="medico_a_cargo_user" id="medico_a_cargo_user">
                                    <div class="suggestionsBox" id="suggestions_medico_a_cargo" style="display: none;">
                                        <div class="suggestionList" id="autoSuggestionsList_medico_a_cargo">
                                            &nbsp;
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="divspar">
                                <div class="primeropar">
                                    <label class="form-label">Tipo de servicio</label>
                                    <select id="tipodeservicio" name="tipodeservicio" class="form-select">
                                        <option value="Particular Estandar">Particular Estándar</option>
                                        <option value="Particular Economico">Particular Económico</option>
                                        <option value="Particular Presidencial">Particular Presidencial</option>
                                        <!-- <option value="Seguro Medico">Seguro Médico</option> -->
                                    </select>

                                </div>
                                <div class="primeropar">
                                    <label class="form-label">Diagnóstico de ingreso</label>
                                    <textarea name="diagnostico" id="diagnostico" rows="6" cols="60" class="form-input textarea"></textarea>
                                </div>

                            </div>
                            <div class="divspar">
                                <div class="primeronopar">
                                    <label for="tieneseguro" class="form-label">Seguro Médico?</label>
                                    <select name="tieneseguro" id="tieneseguro" onchange="doseguro();" class="form-select">
                                        <option value="n">No</option>
                                        <option value="s">Si</option>
                                    </select>
                                </div>
                            </div>
                            <div class="divspar">
                                <div class="primeropar">
                                    <div id="polizadiv1" style="display: none;">
                                        <label class="form-label">Número de póliza</label>
                                    </div>
                                    <div id="polizadiv2" style="display: none;">
                                        <input type="text" id="poliza" name="poliza" class="form-input">
                                    </div>
                                </div>
                                <div class="primeropar">
                                    <div id="segurodiv1" style="display: none;">
                                        <label class="form-label">Compañía de seguro</label>
                                    </div>
                                    <div id="segurodiv2" style="display: none;">
                                        <select id="seguro" name="seguro" class="form-select">
                                            <option value=""></option>
                                            <?php
                                            while ($data2 = $resultado2->fetch_array()) {
                                                $id_aseguradora = $data2['id'];
                                                $nom_aseguradora = $data2['nombre_aseguradora'];

                                                echo "<option value='$id_aseguradora'>$nom_aseguradora</option>";
                                            }
                                            ?>
                                        </select>
                                    </div>
                                </div>

                            </div>

                            <div class="divspar">
                                <div class="primeropar">
                                    <label class="form-label">Cirugía programada</label>
                                    <select id="cirugiaprogramada" name="cirugiaprogramada" onchange="dotipocir();" class="form-select">
                                        <option value="NO">NO</option>
                                        <option value="SI">SI</option>
                                    </select>
                                </div>
                                <div class="primeropar">
                                    <div id="cirdiv1" style="display: none;">
                                        <label class="form-label">Tipo de cirugía</label>
                                        <input type="text" size="30" value="" name="cirugia_programada" id="cirugia_programada"
                                            onkeyup="lookup_cirugia_programada(this.value);" onblur="fill_cirugia_programada(this.value);" class="form-input" />
                                    </div>
                                    <div class="suggestionsBox" id="suggestions_cirugia_programada" style="display: none;">
                                        <div class="suggestionList" id="autoSuggestionsList_cirugia_programada">
                                            &nbsp;
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="divspar">
                                <div class="primeronopar" id="ant" style="display: none;">
                                    <label class="form-label">Anestesiólogo</label>
                                    <input type="text" size="30" value="" name="anestesiologo" id="anestesiologo"
                                        onkeyup="lookup_anestesiologo(this.value);" onblur="fill_anestesiologo(this.value);" class="form-input" />
                                    <input type="hidden" name="anestesiologo_user" id="anestesiologo_user">
                                    <div class="suggestionsBox" id="suggestions_anestesiologo" style="display: none;">
                                        <div class="suggestionList" id="autoSuggestionsList_anestesiologo">
                                            &nbsp;
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="divspar">
                                <div class="primeropar">
                                    <input type='hidden' name='pid' id='pid' value='<?php echo $pid ?>'>
                                    <input type="submit" value="Agregar" name="addboton" id="addboton" class="submit-button">
                                </div>
                            </div>
                            <div class="divspar">
                                <div id="ingresodiv"></div>
                            </div>
                        </form>
                    </div>
            <?php
                }
            }
            ?>
        </div>
    </div>
</body>
<script>
    $('input').attr('autocomplete', 'off');
</script>
<script type="text/javascript" src="./assets/js/ingreso_egreso/validar_addIngreso.js"></script>

</html>