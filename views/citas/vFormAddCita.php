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
    <title>INTERLAP | Agregar cita</title>
    <script type="text/javascript" src="./assets/js/citas/medico_cita.js"></script>
    <script type="text/javascript" src="./assets/js/cirugias/jquery.timePicker.js"></script>
    <link rel="stylesheet" href="./assets/css/general.css">
    <link rel="stylesheet" href="./assets/css/citas/addnew.css">
</head>

<body>
    <div class="rightdiv2">
        <div class="contenedor">
            <?php
            if (array_key_exists('pid', $_GET) && $_GET['pid'] != "") {
                $pid = $_GET['pid'];
                $pid = (int)($pid);

                $pexistencia = mysqli_query($conx, "select nombre1,nombre2,apellido1,apellido2 from pacientes where pid='$pid'");
                $respexistencia = mysqli_num_rows($pexistencia);

                if ($respexistencia == 0) {
                    echo "Lo sentimos, no existe este paciente. Intente una <a href='../pacientes/buscarexp.php'>Nueva Búsqueda</a><br /><br />";
                } else {
                    while ($info = mysqli_fetch_array($pexistencia)) {
                        $nombre1 = $info['nombre1'];
                        $nombre2 = $info['nombre2'];
                        $apellido1 = $info['apellido1'];
                        $apellido2 = $info['apellido2'];
                    }
            ?>
                    <div class="contenidoarriba">
                        <div class="form-title">
                            <span>Agregar Cita al Expediente de <b><?php echo "$nombre1 $nombre2 $apellido1 $apellido2" ?></b></span>
                        </div>
                        <div class="action-buttons">
                            <a href='index.php?acc=exp&pid=<?php echo $pid ?>' class="btn-primary">VER EXPEDIENTE</a>
                            <a href='index.php?acc=vCitas&pid=<?php echo $pid ?>' class="btn-secondary">VER CITAS</a>
                        </div>
                    </div>
                    <div class="contenedorform">
                        <form name='add_cita_paciente' id='add_cita_paciente' action='index.php?acc=insert_cita_paciente' method='POST'>
                            <label for="" class="form-label">Fecha de la cita</label>
                            <input type="text" name="fechacita" id="fechacita" size="9" onclick='scwShow(this,event);' readonly class="form-input">

                            <label for="" class="form-label">Hora desde</label>
                            <input type="text" name="desde" id="desde" size="5" value="11:00" readonly="readonly" class="form-input">

                            <label for="" class="form-label">Duración</label>
                            <select name="duracion_cita" id="duracion_cita" class="form-select">
                                <option value="15">15 minutos</option>
                                <option value="30" selected>30 minutos</option>
                                <option value="45">45 minutos</option>
                                <option value="60">1 Hora</option>
                            </select>

                            <label for="" class="form-label">Médico</label>
                            <input type="text" size="30" value=""
                                name="medico_cita" id="medico_cita" onkeyup="lookup_medico_cita(this.value);" onblur="fill_medico_cita(this.value);" class="form-input">
                            <input type="hidden" name="medico_cita_user" id="medico_cita_user">
                            <div class="suggestionsBox" id="suggestions_medico_cita" style="display: none; ">
                                <div class="suggestionList" id="autoSuggestionsList_medico_cita">
                                    &nbsp;
                                </div>
                            </div>
                            <label for="" class="form-label">Tipo</label>
                            <select name="modo" id="modo" class="form-select">
                                <option value="Presencial">Presencial</option>
                                <option value="A Distancia">A Distancia</option>
                            </select>

                            <label for="" class="form-label">Motivo</label>
                            <select id="motivo" name="motivo" class="form-select">
                                <option value="">-----Ninguno-----</option>
                                <option value="Consulta Medica">Consulta Médica</option>
                                <option value="Ultrasonido">Ultrasonido</option>
                                <option value="Rayos X">Rayos X</option>
                                <option value="Electrocardiograma">Electrocardiograma</option>
                            </select>

                            <input type="hidden" name="user_conectado" id="user_conectado" value="<?php echo $user ?>">
                            <input type="hidden" name="pid" id="pid" value="<?php echo $pid ?>">

                            <input type="submit" class="submit-button" name="addcitaa" id="addcitaa" value="Crear Cita"><br /><br />
                            <span id="citadiv" align="left"></span>
                        </form>
                    </div>
            <?php
                }
            } //principal
            ?>
        </div>
    </div>
    <script type="text/javascript" src="./assets/js/cirugias/timePicker.js"></script>
    <script type="text/javascript" src="./assets/js/citas/validar_addCita.js"></script>
</body>

</html>