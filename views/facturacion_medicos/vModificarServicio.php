<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modificar Servicio</title>
    <!-- <link rel="stylesheet" href="./assets/css/general.css"> -->
    <link rel="stylesheet" href="./assets/css/facturacion_medicos/vAdd.css">
    <link rel="stylesheet" href="./assets/css/general.css">
</head>

<body>
    <div class="rightdiv2">
        <div class="contenedor">
            <div class="form-title">Modificar Servicio Medico ID #<?php echo htmlspecialchars($id); ?></div>
            <div class="action-buttons" align='center'>
                <a href="index.php?acc=vServiciosFacturacionMedicos" class="btn-primary">Regresar</a>
            </div>
            <form action="./controllers/facturacion_medicos/cModificarServicioMedico.php" method="post" class="form-principal">
                <!-- <div class="flex"> -->
                <!-- <div class="primeropar"> -->
                <label for="codigo" class="form-label">Código:</label>
                <input type="text" name="codigo" id="codigo" class="form-input" value="<?php echo htmlspecialchars($codigo); ?>" readonly>
                <!-- </div> -->
                <!-- <div class="primeropar"> -->
                <label for="nombre" class="form-label">Nombre:</label>
                <input type="text" name="nombre" id="nombre" class="form-input" value="<?php echo htmlspecialchars($nombre); ?>">
                <!-- </div> -->
                <!-- </div> -->
                <!-- <div class="flex"> -->
                <!-- <div class="primeropar"> -->
                <!-- <label for="descripcion" class="form-label">Descripción:</label> -->
                <!-- <input type="text" name="descripcion" id="descripcion" class="form-input" value="<?php echo htmlspecialchars($descripcion); ?>"> -->
                <!-- </div> -->
                <!-- <div class="primeropar"> -->
                <label for="precio" class="form-label">Precio con IVA:</label>
                <input type="text" name="precio" id="precio" class="form-input" value="<?php echo htmlspecialchars($precio); ?>" step="0.01">
                <!-- </div> -->
                <!-- </div> -->
                <input type="hidden" name="id" value="<?php echo htmlspecialchars($id); ?>">
                <!-- <div align="center"> -->
                <button type="submit" class="btn-primary">Guardar Cambios</button>
                <!-- </div> -->
            </form>
        </div>
    </div>
</body>

</html>