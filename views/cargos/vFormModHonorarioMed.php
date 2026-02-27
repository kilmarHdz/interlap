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
    <title>INTERLAP | Modificar Honorarios</title>
    <link rel="stylesheet" href="./assets/css/general.css">
    <link rel="stylesheet" href="./assets/css/cargos/honorariosnew.css">
    <script src="./assets/js/cargos/honorarios.js"></script>
</head>

<body>
    <?php
    $idget = $_GET['id'];
    foreach ($modificar1 as $row) {
        $id = $row['id'];
        $pid = $row['pid'];
        $nombre_doctor = $row['nombre_doctor'];
        $cuenta_id = $row['cuenta_id'];
        $especialidad = $row['especialidad'];
        $seguro_medico = strtolower($row['seguro_medico']); //Si o No
        $id_aseguradora = $row['id_aseguradora'];
        $medico_id = $row['medicoid'];
    }
    ?>
    <div class="rightdiv2">
        <div class="contenedor">

            <div align='center'>
                <h3>Modificar Honorario Médico #<?php echo $id; ?><br></h3>
                <span style="font-weight: bold;">Dr./Dra. <?php echo $nombre_doctor; ?></span>
            </div>
            <div class="action-buttons">
                <a href="index.php?acc=vRegistroHonorarios&id=<?php echo $cuenta_id; ?>&pid=<?php echo $pid; ?>" class="btn-primary">REGRESAR</a>
                <!-- <a href="index.php?acc=vFormAddHonorario&id=$id&pid=$pid" class="btn-secondary">Registro de Hono.</a> -->
            </div>
            <form action="index.php?acc=modificar_honorario_cargo" method="post" class="form-container">
                <!-- fecha -->
                <!-- <label for="fecha" class="form-label">Fecha</label> -->
                <!-- <input type="date" name="fecha" id="fecha" class="form-input" value="<?php echo $row['fecha']; ?>" required> -->
                <!-- monto -->
                <label for="monto" class="form-label">Monto</label>
                <input type="text" name="monto" id="monto" class="form-input" value="<?php echo $row['monto']; ?>" required readonly>
                <!-- medico -->
                <div class="prueba">
                    <label for="medico_honorario" class="form-label">Seleccionar Médico</label>
                    <input type="text" size="30" name="medico_honorario" id="medico_honorario" value="<?php echo $nombre_doctor; ?>" autocomplete="off" onkeyup="buscar_medico2(this.value);"
                        onblur="fill_medico_honorario2(this.value);" class="form-input">
                    <!-- campos ocultos de medico, login y el id -->
                    <input type="hidden" name="medico_honorario_user" id="medico_honorario_user">
                    <input type="hidden" name="medico_honorario_id" id="medico_honorario_id" value="<?php echo $medico_id; ?>">
                    <div class="suggestionsBox" id="suggestions_medico_honorario" style="display: none;">
                        <div class="suggestionList" id="autoSuggestionsList_medico_honorario">
                            &nbsp;
                        </div>
                    </div>
                </div>
                <!-- especialidad -->
                <label for="especialidad" class="form-label">Especialidad</label>
                <!-- <input type="text" name="especialidad" id="especialidad" class="form-input" value="<?php echo $row['especialidad']; ?>" required> -->
                <select name="especialidad" id="especialidad" class="form-select">
                    <option value="">----Seleccione----</option>
                    <?php
                    $especialidades = [
                        "Anestesia",
                        "Ayudante",
                        "Interconsulta",
                        "Médico Principal",
                        "Nutrición",
                        "Patología o biopsia",
                        "Ultrasonografía",
                        "Terapia respiratoria"
                    ];
                    foreach ($especialidades as $esp) {
                        $selected = ($especialidad == $esp) ? 'selected' : '';
                        echo "<option value=\"$esp\" $selected>$esp</option>";
                    }
                    if ($especialidad && !in_array($especialidad, $especialidades)) {
                        echo "<option value=\"$especialidad\" selected>$especialidad</option>";
                    }
                    ?>
                </select>
                <!-- codigo de servicio -->
                <label for="codigo_servicio" class="form-label">Código de servicio</label>
                <select name="codigo_servicio" id="codigo_servicio" class="form-select">
                    <option value="">----Seleccione----</option>
                    <?php
                    $codigos_servicio = [
                        "1" => "Cirugía",
                        "2" => "Operación",
                        "3" => "Tratamiento Médico",
                        "4" => "Cirugía Instituto Salvadoreño de Bienestar Magisterial",
                        "5" => "Operación Instituto Salvadoreño de Bienestar Magisterial",
                        "6" => "Tratamiento Médico Instituto Salvadoreño de Bienestar Magisterial"
                    ];
                    foreach ($codigos_servicio as $key => $label) {
                        $selected = ($row['cod_servicio'] == $key) ? 'selected' : '';
                        echo "<option value=\"$key\" $selected>$label</option>";
                    }
                    if (!empty($row['cod_servicio']) && !array_key_exists($row['cod_servicio'], $codigos_servicio)) {
                        echo "<option value=\"{$row['cod_servicio']}\" selected>{$row['cod_servicio']}</option>";
                    }
                    ?>
                </select>
                <!-- seguro medico -->
                <?php if ($seguro_medico == "si") { ?>
                    <label for="seguro_medico" class="form-label">Seguro Médico</label>
                    <select name="aseguradora" id="aseguradora" class="form-select">
                        <option value=''>----Seleccionar----</option>
                        <?php
                        while ($datos = $aseguradoras1->fetch_array()) {
                            $id = $datos['id'];
                            $nombre = $datos['nombre_aseguradora'];

                            if ($id_aseguradora == $id) {
                                echo "<option value='$id' selected>$nombre</option>";
                            } else {
                                echo "<option value='$id'>$nombre</option>";
                            }
                        }
                        ?>
                    </select>
                <?php }  ?>
                <!-- campos ocultos -->
                <input type="hidden" name="id" value="<?php echo $idget; ?>">
                <input type="hidden" name="pid" value="<?php echo $pid; ?>">
                <input type="hidden" name="cuentaid" value="<?php echo $cuenta_id; ?>">
                <!-- Guardar cambios -->
                <input type="submit" value="Guardar Cambios" class="submit-button">
            </form>
        </div>
    </div>
    <script>
        document.getElementById('monto').addEventListener('input', function() {
            let valor = this.value;

            // Reemplazar comas por puntos
            valor = valor.replace(/,/g, '.');

            // Eliminar cualquier caracter que no sea número o punto
            valor = valor.replace(/[^0-9.]/g, '');

            // Evitar más de un punto decimal
            let partes = valor.split('.');
            if (partes.length > 2) {
                valor = partes[0] + '.' + partes.slice(1).join('');
            }

            this.value = valor;
        });
    </script>
</body>

</html>