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
    <title>INTERLAP | Modificar Habitación</title>
    <link rel="stylesheet" href="./assets/css/general.css">
    <link rel="stylesheet" href="./assets/css/autocompletar/new_hallazgos_medicos.css">
</head>

<body>
    <div class="rightdiv2">
        <div class="contenedor">
            <div class="form-title">Modificar Habitación</div>
            <div class="action-buttons">
                <a href='index.php?acc=vHabitaciones' class="btn-primary">Listado de Habitaciones</a>
            </div>
            <form name='mod_habitacion' id='mod_habitacion' action='index.php?acc=update_habitacion' method='POST' class="formulario_listadocirugia">
                <label for="" class="form-label">N° de Habitación</label>
                <input type="text" name="numero_habitacion" id="numero_habitacion" size="10" value="<?php echo $numero_habitacion; ?>" class="form-input">
                <label for="" class="form-label">Ubicación</label>
                <?php echo $select_ubicaciones; ?>
                <input type="hidden" name="id_habitacion" id="id_habitacion" value="<?php echo $id_habitacion; ?>">
                <label for="tiposervicio" class="form-label">Tipo de habitacion</label>
                <select name="tiposervicio" id="tiposervicio" class="form-select">
                    <option value=""></option>
                    <option value="economica" <?php if ($tiposervicio == 'economica') echo 'selected'; ?>>Economica</option>
                    <option value="estandar" <?php if ($tiposervicio == 'estandar') echo 'selected'; ?>>Estandar</option>
                    <option value="presidencial" <?php if ($tiposervicio == 'presidencial') echo 'selected'; ?>>Presidencial</option>
                </select>
                <div class="action-buttons">
                    <input type="submit" value="Modificar" name="addboton" id="addboton" class="submit-button">

                    <input type="reset" value="Limpiar" class="submit-button" name="limpiarboton" id="limpiarboton">

                </div>
                <div id="habitaciondiv"></div>
            </form>
        </div>
    </div>
    <script type="text/javascript" src="./assets/js/habitaciones/validar_modHabitacion.js"></script>
</body>

</html>