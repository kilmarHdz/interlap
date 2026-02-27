<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>INTERLAP | Emisor Médicos</title>
    <link rel="stylesheet" href="./assets/css/general.css">
    <link rel="stylesheet" href="./assets/css/facturacion_medicos/vAdd.css">

</head>

<body>
    <div class="rightdiv2">
        <div class="contenedor">
            <div class="form-title">Datos Emisor de factura</div>
            <div class="action-buttons">
                <?php
                if ($resultadoscont < 1) {
                ?>
                    <a href="index.php?acc=vAddEmisorMedicos" class="btn-primary">Agregar Emisor</a>
                <?php
                }
                ?>
                <?php if ($resultadoscont > 0) { ?>
                    <a href="index.php?acc=vModificarEmisorMedicos&id=<?php echo $id; ?>" class="btn-secondary">Modificar Emisor</a>
                    <!-- <a href="index.php?acc=EliminarEmisorMedicos&id=<?php echo $id; ?>" class="btn-primary" onclick="return confirm('¿Estás seguro de que deseas eliminar este emisor?');">Eliminar Emisor</a> -->
                <?php } ?>
            </div>
            <?php if ($resultadoscont > 0) { ?>
                <div class="informacion">
                    <div class="flex2">
                        <div class="parte2">
                            <span>Nombre: <?php echo $nombre; ?></span>
                        </div>
                        <div class="parte2">
                            <span>NIT: <?php echo $nit; ?></span>
                        </div>
                        <div class="parte2">
                            <span>NRC: <?php echo $nrc; ?></span>
                        </div>
                        <div class="parte2">
                            <span>Código de Actividad: <?php echo $codigo_actividad; ?></span>
                        </div>
                        <div class="parte2">
                            <span>Descripción de Actividad: <?php echo $descripcion_actividad; ?></span>
                        </div>
                        <div class="parte2">
                            <span>Teléfono: <?php echo $telefono; ?></span>
                        </div>
                        <div class="parte2">
                            <span>Correo: <?php echo $correo; ?></span>
                        </div>
                        <div class="parte2">
                            <span>Nombre Comercial: <?php echo $nombre_comercial; ?></span>
                        </div>
                        <div class="parte2">
                            <span>Tipo de establecimiento: <?php echo $tipoestablecimiento_nombre; ?></span>
                        </div>
                        <div class="parte2">
                            <span>Dirección: <?php echo $complemento; ?></span>
                        </div>
                        <div class="parte2">
                            <span>Departamento: <?php echo $departamento2; ?></span>
                        </div>
                        <div class="parte2">
                            <span>Municipio: <?php echo $municipio2; ?></span>
                        </div>
                        <div class="parte2">
                            <span>Código establecimiento MH: <?php echo $codigo_est_mh; ?></span>
                        </div>
                        <div class="parte2">
                            <span>Código establecimiento: <?php echo $codigo_est; ?></span>
                        </div>
                        <div class="parte2">
                            <span>Código punto de venta MH: <?php echo $codigo_punto_venta_mh; ?></span>
                        </div>
                        <div class="parte2">
                            <span>Código punto de venta: <?php echo $codigo_punto_venta; ?></span>
                        </div>
                    </div>
                </div>
            <?php } else { ?>
            <?php echo "<div align='center'><b>No hay emisores registrados</b></div>";
            } ?>
        </div>
    </div>
</body>

</html>