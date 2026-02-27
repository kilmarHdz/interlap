<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>INTERLAP | Modificar Acceso</title>
    <link rel="stylesheet" href="./assets/css/general.css">
    <link rel="stylesheet" href="./assets/css/facturacion_medicos/vAdd.css">
</head>

<body>
    <div class="contenedor2">
        <div class="form-title">Modificar Acceso a Generar Facturas</div>
        <form action="index.php?acc=ModificarAcceso" method='POST' align='center' class="form-container">
            <label for="facturacion" class="form-label">Acceso</label>
            <select name="facturacion" id="facturacion" class="form-select small">
                <?php
                $selected_si = ($facturacion === 's') ? 'selected' : '';
                $selected_no = ($facturacion === 'n') ? 'selected' : '';
                ?>
                <option value="s" <?php echo $selected_si; ?>>SI</option>
                <option value="n" <?php echo $selected_no; ?>>NO</option>
                <?php
                if ($facturacion === 's') {
                    echo "<script>document.getElementById('facturacion').value = 's';</script>";
                } else {
                    echo "<script>document.getElementById('facturacion').value = 'n';</script>";
                }
                ?>
            </select>
            <input type="hidden" name="id_usuario" value="<?php echo htmlspecialchars($id); ?>">
            <br><br>
            <input type="submit" value="Guardar Cambios" class="submit-button">
        </form>
    </div>
</body>

</html>