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
    <title>INTERLAP | Agregar honorarios</title>
    <link rel="stylesheet" href="./assets/css/general.css">
    <link rel="stylesheet" href="./assets/css/cargos/addhononew.css">
    <script type="text/javascript" src="./assets/js/cargos/honorarios.js"></script>
</head>
<body>
    <div class="rightdiv2">
        <div class="contenedor">
            <?php
                if (array_key_exists('id', $_GET) && $_GET['id'] != "") {
                    $id = trim($_GET['id']);
                    $id = (int)($id);
                    $pid = trim($_GET['pid']);
                    $pid = (int)($pid);

                    if ($respexistencia == 0) {
                        echo "<div class='form-label'>Lo sentimos, no existe este paciente. Intente una <a href='index.php?acc=list_pacientes'>Nueva Búsqueda</a></div>";
                    } else {
                        while ($nombrepaciente = $resultado1->fetch_array()) {
                            $nombre1 = $nombrepaciente['nombre1'];
                            $nombre2 = $nombrepaciente['nombre2'];
                            $apellido1 = $nombrepaciente['apellido1'];
                            $apellido2 = $nombrepaciente['apellido2'];
                        }
                    }
                    $hoy = date("Y-m-d");
                    $paciente = "paciente ficticio";
            
                    echo <<<CONTENT
                        <div class="contenidoarriba">
                            <div class="form-title">Paciente <b>$nombre1 $nombre2 $apellido1 $apellido2</b></div>
                            <div class="action-buttons">
                                <a href="index.php?acc=vRegistroHonorarios&id=$id&pid=$pid" class="btn-primary">REGRESAR</a>
                            </div>
                        </div>
                        <div class="contenidobajo">
                            <form name='add_honorario_medico_cargos' id='add_honorario_medico_cargos' action='index.php?acc=insert_honorario_medico_cargos' method='POST' class="form">
                                <div class="primero">
                                    <label class="form-label">Fecha de pago</label>
                                    <input type="date" name="fecha" id="fecha" value="$hoy" class="form-input">
                                </div>
                                <div class="prueba">
                                    <label class="form-label">Seleccionar medico</label>
                                    <input type="text" size="30" value="" name="medico_honorario" id="medico_honorario" autocomplete="off" onkeyup="lookup_medico_honorario(this.value);"
                                        onblur="fill_medico_honorario(this.value);" class="form-input">
                                    <input type="hidden" name="medico_honorario_user" id="medico_honorario_user">
                                    <div class="suggestionsBox" id="suggestions_medico_honorario" style="display: none;">
                                        <div class="suggestionList" id="autoSuggestionsList_medico_honorario">
                                            &nbsp;
                                        </div>
                                    </div>
                                </div>
                                <div class="primero">
                                    <label  class="form-label">Especialidad</label>
                                    <select name="especialidad" id="especialidad" class="form-select">
                                        <option value="">----Seleccione----</option>
                                        <option value="Anestesia">Anestesia</option>
                                        <option value="Ayudante">Ayudante</option>
                                        <option value="Interconsulta">Interconsulta</option>
                                        <option value="Médico Principal">Médico Principal</option>
                                        <option value="Nutrición">Nutrición</option>
                                        <option value="Patología o biopsia">Patología o biopsia</option>
                                        <option value="Ultrasonografía">Ultrasonografía</option>
                                        <option value="Terapia respiratoria">Terapia respiratoria</option>
                                    </select>
                                </div>
                                <div class="primero">
                                    <label  class="form-label">Código de Servicio</label>
                                    <select name="codigo_servicio" id="codigo_servicio" class="form-select">
                                        <option value="">----Seleccione----</option>
                                        <option value="1">Cirugía</option>
                                        <option value="2">Operación</option>
                                        <option value="3">Tratamiento Médico</option>
                                        <option value="4">Cirugía Instituto Salvadoreño de Bienestar Magisterial</option>
                                        <option value="5">Operación Instituto Salvadoreño de Bienestar Magisterial</option>
                                        <option value="6">Tratamiento Médico Instituto Salvadoreño de Bienestar Magisterial</option>
                                    </select>
                                </div>
                                <div class="primero">
                                    <label  class="form-label">Monto</label>
                                    <input type="text" name="monto" id="monto" value="0.00" class="form-input">
                                    <input type="hidden" name="id" id="id" value="$id" class="form-input">
                                    <input type="hidden" name="pid" id="pid" value="$pid" class="form-input">
                                </div>
                                <div class="primero">
                                    <label  class="form-label">Seguro Médico</label>
                                    <select name="seguro_medico" id="seguro_medico" onchange="d1(this)" class="form-select">
                                        <option value="No">No</option>
                                        <option value="Si">Si</option>
                                    </select>
                                </div>
                                <div class="primero">
                                    <label id="porcentaje1" style="visibility: hidden;" class="form-label">Porcentaje 1 Paciente (%)</label>
                                    <select name="paciente1" id="paciente1" style="visibility: hidden;" class="form-select">
                                        <option value="0">0</option>
                                        <option value="5">5</option>
                                        <option value="10">10</option>
                                        <option value="15">15</option>
                                        <option value="20">20</option>
                                        <option value="25">25</option>
                                        <option value="30">30</option>
                                        <option value="35">35</option>
                                        <option value="40">40</option>
                                        <option value="45">45</option>
                                        <option value="50">50</option>
                                        <option value="55">55</option>
                                        <option value="60">60</option>
                                        <option value="65">65</option>
                                        <option value="70">70</option>
                                        <option value="75">75</option>
                                        <option value="80">80</option>
                                        <option value="85">85</option>
                                        <option value="90">90</option>
                                        <option value="95">95</option>
                                        <option value="100">100</option>
                                    </select>
                                </div>
                                <div class="primero">
                                    <label id="porcentaje2" style="visibility: hidden;" class="form-label">Porcentaje 2 Aseguradora (%)</label>
                                    <select name="aseguradora2" id="aseguradora2" style="visibility: hidden;" class="form-select">
                                        <option value="0">0</option>
                                        <option value="5">5</option>
                                        <option value="10">10</option>
                                        <option value="15">15</option>
                                        <option value="20">20</option>
                                        <option value="25">25</option>
                                        <option value="30">30</option>
                                        <option value="35">35</option>
                                        <option value="40">40</option>
                                        <option value="45">45</option>
                                        <option value="50">50</option>
                                        <option value="55">55</option>
                                        <option value="60">60</option>
                                        <option value="65">65</option>
                                        <option value="70">70</option>
                                        <option value="75">75</option>
                                        <option value="80">80</option>
                                        <option value="85">85</option>
                                        <option value="90">90</option>
                                        <option value="95">95</option>
                                        <option value="100">100</option>
                                    </select>
                                </div>
                                <div class="primero">
                                    <label id="nom_ase" style="visibility: hidden;" class="form-label">Nombre Aseguradora</label>
                                    <select name='nombre_aseguradora' id='nombre_aseguradora' style='visibility: hidden;' class="form-select">
                                        <option value=''></option>
                    CONTENT;
                                        while ($datos = $resultado2->fetch_array()) {
                                            $id = $datos['id'];
                                            $nombre = $datos['nombre_aseguradora'];

                                            echo "<option value='$id'>$nombre</option>";
                                        }
                    echo <<<CONTENT
                                        <input type="hidden" name="agregado_por" id="agregado_por" value="$user">
                                    </select>
                                </div>
                                <div id="resultado_honorario"></div>
                                <div class="primero btn">
                                    <input type="submit" id="submitForm" class="submit-button" value="Agregar">
                                </div>
                            </form>
                        </div>
                    CONTENT;
                }
            ?>
        </div>
    </div>
    <script type="text/javascript" src="./assets/js/cargos/validar_addHonorarios.js"></script>
</body>

</html>