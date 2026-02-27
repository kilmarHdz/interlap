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
    <title>INTERLAP | Modificar Cita</title>
    <script type="text/javascript" src="./assets/js/citas/medico_cita.js"></script>
    <script type="text/javascript" src="./assets/js/cirugias/jquery.timePicker.js"></script>
    <link rel="stylesheet" href="./assets/css/general.css">
    <link rel="stylesheet" href="./assets/css/citas/addnew.css">
</head>

<body>
    <div class="rightdiv2">
        <div class="contenedor">
            <?php
            while ($data = $resultado1->fetch_array()) {
                $start_date = $data['start_date'];
                $end_date = $data['end_date'];
                $pid = $data['pid'];
                $estafecha = substr($start_date, 0, 10);
                $horainicio = substr($data['start_date'], 11, 5);
                $horafin = substr($data['end_date'], 11, 5);
                $duracion_cita = $data['duracion_cita'];
                $medico = $data['medico'];
                $modo = $data['modo'];
                $motivo = $data['motivo'];
                $mostrarfecha = fechaok($estafecha);

                $resultado2 = $obj->ObtenerPacienteID($conx, $pid);
                while ($info = $resultado2->fetch_array()) {
                    $nombre1 = $info['nombre1'];
                    $nombre2 = $info['nombre2'];
                    $apellido1 = $info['apellido1'];
                    $apellido2 = $info['apellido2'];
                }

                $resultado3 = $obj->ObtenerMedicoLogin($conx, $medico);
                while ($info2 = $resultado3->fetch_array()) {
                    $nombre_medico = $info2['nombre'];
                }
            ?>
                <div class="contenidoarriba">
                    <div class="form-title">
                        <span>Modificar Cita de <b><?php echo "$nombre1 $nombre2 $apellido1 $apellido2" ?></b></span>
                    </div>
                    <div class="action-buttons">
                        <a href="index.php?acc=exp&pid=<?php echo $pid ?>" class="btn-primary">VER EXPEDIENTE</a>
                        <a href="index.php?acc=vFormAddCita&pid=<?php echo $pid ?>" class="btn-secondary">AGREGAR CITA</a>
                        <a href="index.php?acc=vCitas&pid=<?php echo $pid ?>" class="btn-primary">VER CITAS</a>
                    </div>
                    <div class="form-label" align='center'>
                        <span>Cita del <?php echo $mostrarfecha ?></span>
                    </div>
                </div>
                <div class="contenedorform">
                    <form name='mod_cita_paciente' id='mod_cita_paciente' action='index.php?acc=update_cita_paciente' method='POST'>
                        <label for="" class="form-label">Fecha de Cita</label>
                        <input type="text" name="fechacita" id="fechacita" value="<?php echo $estafecha ?>" size="9" onclick='scwShow(this,event);' readonly class="form-input">

                        <label for="" class="form-label">Hora desde</label>
                        <input type="text" name="desde" id="desde" size="5" value="<?php echo $horainicio ?>" readonly="readonly" class="form-input">

                        <label for="" class="form-label">Duración (Horas)</label>
                        <?php
                        $duracioncita = "<select name='duracion_cita' id='duracion_cita' class='form-select'>";
                        for ($i = 0; $i < 5; $i++) {
                            if ($duracion_cita == $opcionesduracion[$i]) {
                                $duracioncita = $duracioncita . "<option value='" . $opcionesduracion[$i] . "' selected>" . $opcionesduracion[$i] . "</option>";
                            } else {
                                $duracioncita = $duracioncita . "<option value='" . $opcionesduracion[$i] . "'>" . $opcionesduracion[$i] . "</option>";
                            }
                        }

                        $duracioncita = $duracioncita . "</select>";
                        echo $duracioncita;
                        ?>

                        <label for="" class="form-label">Médico</label>
                        <input type="text" size="30" value="<?php echo $nombre_medico ?>" name="medico_cita" id="medico_cita" onkeyup="lookup_medico_cita(this.value);" onblur="fill_medico_cita(this.value);" class="form-input" />
                        <input type="hidden" name="medico_cita_user" id="medico_cita_user" value="<?php echo $medico ?>">

                        <div class="suggestionsBox" id="suggestions_medico_cita" style="display: none;">
                            <div class="suggestionList" id="autoSuggestionsList_medico_cita">
                                &nbsp;
                            </div>
                        </div>

                        <label for="" class="form-label">Tipo</label>
                        <?php
                        $opcintentobajar = array();
                        $opcintentobajar[0] = "Presencial";
                        $opcintentobajar[1] = "A Distancia";
                        $mostrarintentobajar = "<select name='modo' id='modo' class='form-select'>";

                        for ($i = 0; $i < 2; $i++) {
                            if ($modo == $opcintentobajar[$i]) {
                                $mostrarintentobajar = $mostrarintentobajar . "<option value='" . $opcintentobajar[$i] . "' selected>" . $opcintentobajar[$i] . "</option>";
                            } else {
                                $mostrarintentobajar = $mostrarintentobajar . "<option value='" . $opcintentobajar[$i] . "'>" . $opcintentobajar[$i] . "</option>";
                            }
                        }

                        $mostrarintentobajar = $mostrarintentobajar . "</select>";
                        echo $mostrarintentobajar;
                        ?>

                        <label for="" class="form-label">Motivo</label>
                        <?php
                        $array_motivo = array();
                        $array_motivo[0] = "";
                        $array_motivo[1] = "Consulta Medica";
                        $array_motivo[2] = "Ultrasonido";
                        $array_motivo[3] = "Rayos X";
                        $array_motivo[4] = "Electrocardiograma";
                        $mostrar_motivo = "<select name='motivo' id='motivo' class='form-select'>";

                        for ($i = 0; $i < 5; $i++) {
                            if ($motivo == $array_motivo[$i]) {
                                $mostrar_motivo = $mostrar_motivo . "<option value='" . $array_motivo[$i] . "' selected>" . $array_motivo[$i] . "</option>";
                            } else {
                                $mostrar_motivo = $mostrar_motivo . "<option value='" . $array_motivo[$i] . "'>" . $array_motivo[$i] . "</option>";
                            }
                        }

                        $mostrar_motivo = $mostrar_motivo . "</select>";
                        echo $mostrar_motivo;
                        ?>

                        <input type="hidden" name="user_conectado" id="user_conectado" value="<?php echo $user ?>">
                        <input type="hidden" name="pid" id="pid" value="<?php echo $pid ?>">
                        <input type="hidden" name="event_id" id="event_id" value="<?php echo $id ?>">
                        <input type="submit" class="submit-button" name="modcitaa" id="modcitaa" value="Modificar Cita"><br /><br />
                        <span id="moddiv" align="left"></span>
                    </form>
                </div>
            <?php
            }
            ?>
        </div>
    </div>
    <script type="text/javascript" src="./assets/js/cirugias/timePicker.js"></script>
    <script type="text/javascript" src="./assets/js/citas/validar_modCita.js"></script>
</body>

</html>