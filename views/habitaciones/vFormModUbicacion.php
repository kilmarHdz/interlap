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
    <title>INTERLAP | Modificar Ubicacion</title>
    <link rel="stylesheet" href="./assets/css/general.css">
    <link rel="stylesheet" href="./assets/css/autocompletar/new_hallazgos_medicos.css">
</head>

<body>
    <div class="rightdiv2">
        <div class="contenedor">
            <div class="form-title">Modificar Ubicación</div>
            <div class="action-buttons">
                <a href='index.php?acc=vUbicacionesHabitaciones' class="btn-primary">Listado de Ubicaciones</a>
            </div>
            <form name='mod_ubicacion_habitacion' id='mod_ubicacion_habitacion' action='index.php?acc=update_ubicacion_habitacion' method='POST' class="formulario_listadocirugia">

                <label class="form-label">Nombre:</label>

                <input type="text" name="nombre_ubicacion" id="nombre_ubicacion" size="35" value="<?php echo $ubicacion; ?>" class="form-input">

                <div class="action-buttons">
                    <input type="hidden" name="id_ubicacion" id="id_ubicacion" value="<?php echo $id_ubicacion; ?>">

                    <input type="submit" value="Modificar" name="addboton" id="addboton" class="submit-button">

                    <input type="reset" value="Limpiar" class="submit-button" name="limpiarboton" id="limpiarboton">
                </div>
                <div id="uhabitaciondiv"></div>

            </form>
        </div>
    </div>
    <script type="text/javascript" src="./assets/js/habitaciones/validar_modUbicacionHabitacion.js"></script>
</body>

</html>