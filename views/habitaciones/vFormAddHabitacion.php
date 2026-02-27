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
    <title>INTERLAP | Agregar Informacion</title>
    <link rel="stylesheet" href="./assets/css/general.css">
    <link rel="stylesheet" href="./assets/css/autocompletar/new_hallazgos_medicos.css">
</head>

<body>
    <div class="rightdiv2">
        <div class="contenedor">
            <div class="form-title">Agregar Habitación</div>
            <div class="action-buttons">
                <a href='index.php?acc=vHabitaciones' class="btn-primary">Listado de Habitaciones</a>
            </div>
            <form name='add_habitacion' id='add_habitacion' action='index.php?acc=insert_habitacion' method='POST' class="formulario_listadocirugia">
                <label class="form-label">N° de Habitación</label>
                <input type="text" name="numero_habitacion" id="numero_habitacion" size="10" class="form-input">
                <label class="form-label">Ubicación</label>
                <select id="ubicacion_habitacion" name="ubicacion_habitacion" class="form-select">
                    <option value=""></option>
                    <?php
                    while ($data = $resultado1->fetch_array()) {
                        $id = $data['id'];
                        $ubicacion = $data['ubicacion'];
                        echo "<option value='" . $id . "'>" . $ubicacion . "</option>";
                    }
                    ?>
                </select>
                <label for="tiposervicio" class="form-label">Tipo de habitación</label>
                <select name="tiposervicio" id="tiposervicio" class="form-select">
                    <option value=""></option>
                    <option value="economica">Economica</option>
                    <option value="estandar">Estandar</option>
                    <option value="presidencial">Presidencial</option>
                </select>

                <div class="action-buttons">
                    <input type="submit" value="Agregar" name="addboton" id="addboton" class="submit-button">
                    <input type="reset" value="Limpiar" class="submit-button" name="limpiarboton" id="limpiarboton">
                </div>
                <div id="habitaciondiv"></div>
            </form>
        </div>
    </div>
    <script type="text/javascript" src="./assets/js/habitaciones/validar_addHabitacion.js"></script>
</body>

</html>