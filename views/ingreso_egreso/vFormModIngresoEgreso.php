    <!DOCTYPE html>
    <html lang="en">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>INTERLAP | Modificar Ingreso Egreso</title>
        <script type="text/javascript" src="./assets/js/ingreso_egreso/ingreso_egreso.js"></script>
        <link rel="stylesheet" href="./assets/css/general.css">
        <link rel="stylesheet" href="./assets/css/ingreso-egreso/modIngreso_new.css">
        <script>
            function sumarDiasInput() {
                const dias = parseInt(document.getElementById('dias').value, 10);
                const fechaStr = document.getElementById('fecha').value;
                if (!isNaN(dias) && fechaStr) {
                    const fecha = new Date(fechaStr);
                    fecha.setDate(fecha.getDate() + dias);
                    const nuevaFecha = fecha.toISOString().split('T')[0];
                    document.getElementById('fechaegreso').value = nuevaFecha;
                    console.log('nueva fecha de egreso: ' + nuevaFecha);
                }
            }
        </script>
    </head>

    <body onload="doseguro(); dotipocir();">
        <div class="rightdiv2">
            <div class="contenedor">
                <?php
                if (array_key_exists('pid', $_GET) && $_GET['pid'] != "") {
                    date_default_timezone_set("America/El_Salvador");
                    $hoy = date("Y-m-d");
                    if ($respexistencia == 0) {
                        echo "Lo sentimos, no existe este paciente. Intente una Nueva Búsqueda</a><br /><br />";
                    } else {
                ?>
                        <div align='center' class="form-title">Modificar Hoja de Ingreso-Egreso de <b><?php echo "$nombre1 $nombre2 $apellido1 $apellido2" ?></b></div>
                        <div align='center'>

                            <?php
                            echo <<<BTN
                                <div class="action-buttons">
                                    <a href='./index.php?acc=exp&pid=$pid' class='btn-primary'>VER EXPEDIENTE</a>
                                    <a href='./index.php?acc=vIngresoEgreso&pid=$pid' class='btn-secondary'>HOJAS DE INGRESO-EGRESO</a>
                                </div>
                            BTN;

                            ?>
                        </div>
                        <form name='mod_ingreso' id='mod_ingreso' action='index.php?acc=update_ingreso' method='POST' class="form-principal">
                            <div class="divspar">
                                <div class="primeropar">
                                    <label for="fecha" class="form-label">Fecha de Ingreso</label>
                                    <input id='fecha' name='fecha' type='text' size='9' onclick='scwShow(this,event);' value="<?php echo $fecha_ingreso ?>" class="form-input" readonly />
                                </div>
                                <div class="primeropar">
                                    <label for="" class="form-label">Hora de ingreso</label>
                                    <input type="time" id="hora" name="hora" size="5" min="00:00" max="23:59" value="<?php echo $hora_ingreso ?>" class="form-input">
                                </div>
                            </div>
                            <div class="divspar">
                                <div class="primeropar">
                                    <label for="dias" class="form-label">Dias de estancia</label>
                                    <input type="number" name="dias" id="dias" placeholder="Ingrese numero de dias" min="1" step="1" pattern="\d+" title="Solo números enteros" required class="form-input" value="<?php echo $dias_estancia ?>" onchange="sumarDiasInput();">
                                </div>
                            </div>
                            <div class="divspar nopar">
                                <div class="primeronopar">
                                    <label for="habitacion" class="form-label">Habitación</label>
                                    <select name="habitacion" id="habitacion" class="form-select">
                                        <option value="<?php echo $habitacion ?>" selected><?php echo $nombre_habitacion ?></option>
                                        <?php
                                        while ($data = $resultado1->fetch_array()) {
                                            $id_habitacion = $data['id'];
                                            $nom_habitacion = $data['numero'];

                                            echo "<option value='$id_habitacion'>$nom_habitacion</option>";
                                        }
                                        ?>
                                    </select>
                                </div>
                            </div>
                            <div class="divspar">
                                <div class="primeropar">
                                    <label for="" class="form-label">Familiar responsable</label>
                                    <input type="text" id="familiar" name="familiar" size='40' value="<?php echo $familiar ?>" class="form-input">
                                </div>

                                <div class="primeropar">
                                    <label for="" class="form-label">Médico a cargo</label>
                                    <input type="text" size="30" value="<?php echo $medico_name ?>" name="medico_a_cargo" id="medico_a_cargo"
                                        onkeyup="lookup_medico_a_cargo(this.value);" onblur="fill_medico_a_cargo(this.value);" class="form-input" />

                                    <input type="hidden" name="medico_a_cargo_user" id="medico_a_cargo_user" value="<?php echo $medico_user ?>">

                                    <div class="suggestionsBox" id="suggestions_medico_a_cargo" style="display: none;">
                                        <div class="suggestionList" id="autoSuggestionsList_medico_a_cargo">
                                            &nbsp;
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="divspar">
                                <div class="primeropar">
                                    <label for="" class="form-label">Tipo de servicio</label>
                                    <select id="tipodeservicio" name="tipodeservicio" class="form-select">
                                        <?php
                                        $servicio = array('Particular Estandar', 'Particular Economico', 'Particular Presidencial');
                                        $servicio2 = array('Particular Estándar', 'Particular Económico', 'Particular Presidencial');

                                        for ($i = 0; $i < count($servicio); $i++) {
                                            if ($tipodeservicio == $servicio[$i]) {
                                                echo "<option value='$servicio[$i]' selected>$servicio2[$i]</option>";
                                            } else {
                                                echo "<option value='$servicio[$i]'>$servicio2[$i]</option>";
                                            }
                                        }
                                        ?>
                                    </select>
                                </div>

                                <div class="primeropar">
                                    <label for="tieneseguro" class="form-label">Seguro Médico?</label>
                                    <select name="tieneseguro" id="tieneseguro" class="form-select" onchange="doseguro();">
                                        <option value="n" <?php if ($tieneseguro == "n") echo "selected"; ?>>No</option>
                                        <option value="s" <?php if ($tieneseguro == "s") echo "selected"; ?>>Si</option>
                                    </select>
                                </div>
                            </div>
                            <div class="divspar">
                                <div class="primeronopar">
                                    <div id="segurodiv1" style="display: none;">
                                        <label for="" class="form-label">Compañía de seguro</label>
                                    </div>
                                    <div id="segurodiv2" style="display: none;">
                                        <select id="seguro" name="seguro" class="form-select">
                                            <option value=""></option>
                                            <?php
                                            while ($data2 = $resultado2->fetch_array()) {
                                                $id_aseguradora = $data2['id'];
                                                $nom_aseguradora = $data2['nombre_aseguradora'];

                                                if ($seguro == $id_aseguradora) {
                                                    echo "<option value='$id_aseguradora' selected>$nom_aseguradora</option>";
                                                } else {
                                                    echo "<option value='$id_aseguradora'>$nom_aseguradora</option>";
                                                }
                                            }
                                            ?>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="divspar">
                                <div class="primeronopar">
                                    <div id="polizadiv1" style="display: none;">
                                        Número de póliza:
                                    </div>
                                    <div id="polizadiv2" style="display: none;">
                                        <input type="text" id="poliza" name="poliza" value="<?php echo $poliza ?>" class="form-input">
                                    </div>
                                </div>
                            </div>
                            <div class="divspar">
                                <div class="primeronopar">
                                    <label for="" class="form-label">Diagnóstico de ingreso</label>
                                    <textarea name="diagnostico" id="diagnostico" rows="6" cols="60" class="form-input textarea"><?php echo $diagnostico ?></textarea>
                                </div>
                            </div>
                            <div class="divspar">
                                <div class="primeropar">
                                    <label for="" class="form-label">Cirugía programada</label>
                                    <select id="cirugiaprogramada" name="cirugiaprogramada" onchange="dotipocir();" class="form-select">
                                        <?php
                                        $program = array("NO", "SI");

                                        for ($i = 0; $i < 2; $i++) {
                                            if ($cirugiaprogramada == $program[$i]) {
                                                echo "<option value='$program[$i]' selected>$program[$i]</option>";
                                            } else {
                                                echo "<option value='$program[$i]'>$program[$i]</option>";
                                            }
                                        }
                                        ?>
                                    </select>
                                </div>

                                <div class="primeropar">
                                    <div id="cirdiv1" style="display: none;">
                                        <label for="" class="form-label">Tipo de cirugía</label>
                                    </div>
                                    <div id="cirdiv2" style="display: none;">
                                        <input type="text" size="30" value="<?php echo $tipodecirugia ?>" name="cirugia_programada" id="cirugia_programada" class="form-input" onkeyup="lookup_cirugia_programada(this.value);" onblur="fill_cirugia_programada(this.value);" />
                                        <div class="suggestionsBox" id="suggestions_cirugia_programada" style="display: none;">
                                            <div class="suggestionList" id="autoSuggestionsList_cirugia_programada">
                                                &nbsp;
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="divspar">
                                <div class="primeronopar">
                                    <label for="" class="form-label">Anestesiólogo</label>
                                    <input type="text" size="30" class="form-input" value="<?php echo $anestesiologo ?>" name="anestesiologo" id="anestesiologo" onkeyup="lookup_anestesiologo(this.value);" onblur="fill_anestesiologo(this.value);" />
                                    <input type="hidden" name="anestesiologo_user" id="anestesiologo_user" value="<?php echo $anestesiologo_user ?>">
                                    <div class="suggestionsBox" id="suggestions_anestesiologo" style="display: none;">
                                        <div class="suggestionList" id="autoSuggestionsList_anestesiologo">
                                            &nbsp;
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <br>
                            <hr>
                            <div class="divspar">
                                <div class="primeropar">
                                    <label for="" class="form-label">Fecha de egreso</label>
                                    <?php
                                    if ($fecha_egreso == "0000-00-00") {
                                        echo "<input id='fechaegreso' name='fechaegreso' type='text' size='9' onclick='scwShow(this,event);' value='$hoy' readonly class='form-input'/>";
                                    } else {
                                        echo "<input id='fechaegreso' name='fechaegreso' type='text' size='9' value='$fecha_egreso' readonly class='form-input'/>";
                                    }
                                    ?>
                                </div>
                                <div class="primeropar">
                                    <label for="" class="form-label">Hora de egreso</label>
                                    <input type="time" id="horaegreso" name="horaegreso" size="5" min="00:00" max="23:59" value="<?php echo $hora_egreso ?>" class="form-input">
                                </div>
                            </div>
                            <div class="divspar">
                                <div class="primeropar">
                                    <label for="" class="form-label">Diagnóstico de egreso</label>
                                    <textarea name="diagnosticoegreso" id="diagnosticoegreso" rows="6" cols="60" class="form-input textarea"><?php echo $diagnostico_egreso ?></textarea>
                                </div>
                                <div class="primeropar">
                                    <label for="" class="form-label">Código</label>
                                    <input type="text" id="codigoegreso" name="codigoegreso" size="10" value="<?php echo $codigo_egreso ?>" class="form-input">
                                </div>
                            </div>
                            <div class="divspar">
                                <div class="primeropar">
                                    <label for="" class="form-label">Tuvo cirugía</label>
                                    <select id="tuvocirugia" name="tuvocirugia" class="form-select">
                                        <option value=""></option>
                                        <?php
                                        $tuvo_cirugia = array("SI", "NO");

                                        for ($i = 0; $i < 2; $i++) {
                                            if ($tuvocirugia == $tuvo_cirugia[$i]) {
                                                echo "<option value='$tuvo_cirugia[$i]' selected>$tuvo_cirugia[$i]</option>";
                                            } else {
                                                echo "<option value='$tuvo_cirugia[$i]'>$tuvo_cirugia[$i]</option>";
                                            }
                                        }
                                        ?>
                                    </select>
                                </div>
                                <div class="primeropar">
                                    <label for="" class="form-label">Tipo de cirugía</label>
                                    <input type="text" size="30" value="<?php echo $cirugiaegreso ?>" name="cirugia_egreso" id="cirugia_egreso"
                                        onkeyup="lookup_cirugia_egreso(this.value);" onblur="fill_cirugia_egreso(this.value);" class="form-input" />
                                    <div class="suggestionsBox" id="suggestions_cirugia_egreso" style="display: none;">
                                        <div class="suggestionList" id="autoSuggestionsList_cirugia_egreso">
                                            &nbsp;
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="divspar">
                                <div class="primeronopar">
                                    <label for="" class="form-label">Condición al momento del alta</label>
                                    <select id="condicionegreso" name="condicionegreso" class="form-select">
                                        <option value=''></option>
                                        <?php
                                        $condicion = array("ESTABLE", "INESTABLE", "CURADO", "DEFUNCION", "OTRA");

                                        for ($i = 0; $i < 5; $i++) {
                                            if ($condicionegreso == $condicion[$i]) {
                                                echo "<option value='$condicion[$i]' selected>$condicion[$i]</option>";
                                            } else {
                                                echo "<option value='$condicion[$i]'>$condicion[$i]</option>";
                                            }
                                        }
                                        ?>
                                    </select>
                                </div>
                            </div>
                            <div class="divspar">
                                <div class="primeronopar">
                                    <label for="" class="form-label">Observación</label>
                                    <textarea name="observacionesegreso" id="observacionesegreso" rows="6" cols="60" class="form-input textarea"><?php echo $observacionesegreso ?></textarea>
                                </div>
                            </div>
                            <div class="divspar">
                                <div class="primeropar">
                                    <label for="" class="form-label">Nombre del médico que autoriza el alta</label>
                                    <input type="text" size="30" value="<?php echo $medico_egreso_name ?>" class="form-input" name="medico_egreso" id="medico_egreso" onkeyup="lookup_medico_egreso(this.value);" onblur="fill_medico_egreso(this.value);" style="width:310px;" />
                                    <input type="hidden" name="medico_egreso_user" id="medico_egreso_user" value="<?php echo $medico_egreso_user ?>">
                                    <div class="suggestionsBox" id="suggestions_medico_egreso" style="display: none;">
                                        <div class="suggestionList" id="autoSuggestionsList_medico_egreso">
                                            &nbsp;
                                        </div>
                                    </div>
                                </div>
                                <div class="primeropar">
                                    <label for="" class="form-label">Enfermería responsable</label>
                                    <input type="text" size="30" value="<?php echo $enfermeria_name ?>" name="enfermeria_responsable" id="enfermeria_responsable"
                                        onkeyup="lookup_enfermeria_responsable(this.value);" onblur="fill_enfermeria_responsable(this.value);" class="form-input" />
                                    <input type="hidden" name="enfermeria_responsable_user" id="enfermeria_responsable_user" value="<?php echo $enfermeria_user ?>">
                                    <div class="suggestionsBox" id="suggestions_enfermeria_responsable" style="display: none;">
                                        <div class="suggestionList" id="autoSuggestionsList_enfermeria_responsable">
                                            &nbsp;
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="divspar">
                                <div class="primeronopar">
                                    <input type='hidden' name='pid' id='pid' value='<?php echo $pid ?>'>
                                    <input type='hidden' name='id' id='id' value='<?php echo $id ?>'>
                                    <input type='hidden' name='id_habitacion' id='id_habitacion' value='<?php echo $habitacion ?>'>
                                    <input type="submit" value="Modificar" name="modboton" id="modboton" class="submit-button">
                                </div>
                            </div>
                        </form>
                <?php
                    }
                }
                ?>
            </div>
        </div>
    </body>

    </html>