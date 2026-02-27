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
    <title>INTERLAP | Asistio a cita</title>
    <link rel="stylesheet" href="./assets/css/general.css">
    <link rel="stylesheet" href="./assets/css/citas/asistio.css">
    <!-- nuevo -->
    <script type="text/javascript" src="./assets/js/citas/cita_honorario.js"></script>
</head>

<body>
    <div class="contenido">
        <?php
        if (array_key_exists('cita', $_GET) && $_GET['cita'] != "") {
        ?>
            <div class="contenido2">
                <div class='form-title'>Agregar Honorarios</div>
                <div class="contenidoform">
                    <form name='add_honorario_cita' id='add_honorario_cita' action='./index.php?acc=insert_honorario_cita' method='POST'>

                        <label for="" class="form-label">Fecha</label>
                        <input type="text" name="fecha" id="fecha" value="<?php echo $fecha ?>" readonly class="form-input">

                        <label for="" class="form-label">Paciente</label>
                        <input type="text" name="nombre_pte" id="nombre_pte" value="<?php echo $nombre_completo ?>" readonly class="form-input">

                        <label for="" class="form-label">Médico</label>
                        <input type="text" name="nombre_medico" id="nombre_medico" value="<?php echo $nombredeestemedico ?>" readonly class="form-input">

                        <label for="" class="form-label">Especialidad</label>
                        <input type="text" name="especialidad" id="especialidad" value="<?php echo $especialidad ?>" readonly class="form-input">

                        <label for="" class="form-label">Código de servicio</label>
                        <select name="codigo_servicio" id="codigo_servicio" class="form-select">
                            <option value="">----Seleccione----</option>
                            <option value="1">Cirugía</option>
                            <option value="2">Operación</option>
                            <option value="3">Tratamiento Médico</option>
                            <option value="4">Cirugía Instituto Salvadoreño de Bienestar Magisterial</option>
                            <option value="5">Operación Instituto Salvadoreño de Bienestar Magisterial</option>
                            <option value="6">Tratamiento Médico Instituto Salvadoreño de Bienestar Magisterial</option>
                        </select>

                        <label for="" class="form-label">Procedimiento</label>
                        <input type="text" name="procedimiento" id="procedimiento" value="Cita" disabled class="form-input">



                        <label for="" class="form-label">Monto con IVA</label>
                        <input type="text" name="monto" id="monto" value="" class="form-input">

                        <label for="" class="form-label">Seguro Médico</label>
                        <select name="seguro_medico" id="seguro_medico" onchange="d1(this)" class="form-select">
                            <option value="No">No</option>
                            <option value="Si">Si</option>
                        </select>
                        <label id="porcentaje1" style="visibility: hidden;" class="form-label">Porcentaje 1 Paciente (%)</label>
                        <select name="paciente1" id="paciente1" style='visibility: hidden;' class="form-select">
                            <?php
                            foreach ($por as $valor) {
                                echo '<option value="' . $valor . '">' . $valor . '</option>';
                            }
                            ?>
                        </select>
                        <label id="por1" style="visibility: hidden;" class="form-label">%</label>

                        <label id="porcentaje2" style="visibility: hidden;" class="form-label">Porcentaje 2 Aseguradora (%)</label>
                        <select name="aseguradora2" id="aseguradora2" style='visibility: hidden;' class="form-select">
                            <?php
                            foreach ($por as $valor) {
                                echo '<option value="' . $valor . '">' . $valor . '</option>';
                            }
                            ?>
                        </select>
                        <label id="por2" style="visibility: hidden;" class="form-label">%</label>
                        <label id="nom_ase" style="visibility: hidden;" class="form-label">Nombre Aseguradora</label>
                        <select name='nombre_aseguradora' id='nombre_aseguradora' style='visibility: hidden;' class="form-select">
                            <option value=""></option>
                            <?php
                            while ($datos = $resultado3->fetch_array()) {
                                $id = $datos['id'];
                                $nombre = $datos['nombre_aseguradora'];

                                echo "<option value='" . $id . "'>" . $nombre . "</option>";
                            }
                            ?>
                        </select>
                        <input type="hidden" name="user" id="user" value="<?php echo $user ?>">

                        <input type="hidden" name="medico_id" id="medico_id" value="<?php echo $medico_id ?>">

                        <input type="hidden" name="telefono" id="telefono" value="<?php echo $telefono ?>">

                        <input type="hidden" name="pid" id="pid" value="<?php echo $pid ?>">

                        <input type="hidden" name="cita" id="cita" value="<?php echo $cita ?>">
                        <span id="honodiv"></span><br /><br />

                        <input type="submit" class="submit-button" name="addhono" id="addhono" value="Guardar">
                    </form>
                </div>
            </div>
        <?php

        }
        ?>
    </div>
    <script type="text/javascript" src="./assets/js/citas/validar_addHonorarioCita.js"></script>
</body>

</html>