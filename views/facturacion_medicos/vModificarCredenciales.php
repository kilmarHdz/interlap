<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>INTERLAP | Modificar credenciales</title>
    <link rel="stylesheet" href="./assets/css/general.css">
    <link rel="stylesheet" href="./assets/css/facturacion_medicos/vAdd.css">
</head>

<body>
    <div class="rightdiv2">
        <div class="contenedor">
            <div class="form-title">Modificar credenciales</div>
            <div class="action-buttons">
                <a href="index.php?acc=vCredencialesMedicosAPI" class="btn-primary">Regresar</a>
            </div>
            <form action="index.php?acc=ModificarCredenciales" method="POST" class="form-principal">
                <label for="usuario" class="form-label">Usuario:</label>
                <input type="text" name="usuario" id="usuario" class="form-input" value="<?php echo htmlspecialchars($credencial['usuario']); ?>" required>
                <label for="pwd" class="form-label">Contraseña:</label>
                <input type="password" name="pwd" id="pwd" class="form-input">
                <label for="pwd_confirm" class="form-label">Confirmar Contraseña:</label>
                <input type="password" name="pwd_confirm" id="pwd_confirm" class="form-input">
                <input type="hidden" name="id" value="<?php echo htmlspecialchars($credencial['id']); ?>">
                <br>
                <button type="submit" class="btn-primary" name="modificarCredencialesMedicos">Guardar Cambios</button>
            </form>
        </div>
    </div>
</body>

</html>