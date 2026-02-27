<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Agregar Servicio</title>
    <link rel="stylesheet" href="./assets/css/general.css">
    <link rel="stylesheet" href="./assets/css/facturacion_medicos/vAdd.css">
    <script src="./assets/js/facturacion_medicos/funciones5.js"></script>
</head>

<body>
    <div class="rightdiv2">
        <div class="contenedor">
            <div class="form-title"><span>Agregar Servicio</span></div>
            <div class="action-buttons" align='center'>
                <a href="index.php?acc=vServiciosFacturacionMedicos" class="btn-primary">Regresar</a>
            </div>
            <form action="./controllers/facturacion_medicos/cAgregarServicio.php" method="post" class="form-principal">
                <label for="codigo" class="form-label">Código:</label>
                <input type="text" id="codigo" name="codigo" class="form-input" value="<?php echo $codigo_generado; ?>" readonly>
                <label for="nombre" class="form-label">Nombre:</label>
                <input type="text" id="nombre" name="nombre" class="form-input" required>
                <!-- <label for="descripcion" class="form-label">Descripción:</label> -->
                <!-- <textarea id="descripcion" name="descripcion" class="form-input" required></textarea> -->
                <label for="precio" class="form-label">Precio con IVA:</label>
                <input type="number" id="precio" name="precio" class="form-input" required step="0.01">
                <?php
                if ($idrol == 1 || $idrol == 2 || $idrol == 9) {
                    if (!$facturacion_permiso) {
                ?>
                        <label for="medicoselect" class="form-label">Para Médico?</label>
                        <select name="medicoselect" id="medicoselect" onchange="mostrarOcultarMedico(this.value);" class="form-input" required>
                            <option value=""></option>
                            <option value="s">Si</option>
                            <option value="n">No</option>
                        </select>
                <?php
                    }
                }
                ?>
                <div id="oculto" style="display: none;">
                    <label for="medico" class="form-label">Médico:</label>
                    <input type="text" name="medico" id="medico" class="form-input" onkeypress="buscarMedico(this.value);">
                    <div id="resultados_medico"></div>
                </div>
                <input type="hidden" name="usuario" id="usuario" value="<?php echo $usuario_conectado; ?>">
                <br>
                <button type="submit" class="submit-button">Agregar Servicio</button>
            </form>
        </div>
    </div>
</body>

</html>