<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>INTERLAP | Detalles de emisor</title>
    <link rel="stylesheet" href="./assets/css/general.css">
    <link rel="stylesheet" href="./assets/css/facturacion_medicos/vAdd.css">
</head>

<body>
    <div>
        <div class="form-title">Detalles de Emisor</div>
        <?php if (isset($emisor) && is_array($emisor)) { ?>
            <table class="detalle-emisor-table">
                <tr>
                    <td class="label">Nombre:</td>
                    <td class="value"><?php echo $emisor['nombre'] ?? ''; ?></td>
                </tr>
                <tr>
                    <td class="label">NIT:</td>
                    <td class="value"><?php echo $emisor['nit'] ?? ''; ?></td>
                </tr>
                <tr>
                    <td class="label">NRC:</td>
                    <td class="value"><?php echo $emisor['nrc'] ?? ''; ?></td>
                </tr>
                <tr>
                    <td class="label">Código Actividad:</td>
                    <td class="value"><?php echo $emisor['codigo_actividad'] ?? ''; ?></td>
                </tr>
                <tr>
                    <td class="label">Descripción Actividad:</td>
                    <td class="value"><?php echo $emisor['descripcion_actividad'] ?? ''; ?></td>
                </tr>
                <tr>
                    <td class="label">Teléfono:</td>
                    <td class="value"><?php echo $emisor['telefono'] ?? ''; ?></td>
                </tr>
                <tr>
                    <td class="label">Correo:</td>
                    <td class="value"><?php echo $emisor['correo'] ?? ''; ?></td>
                </tr>
                <tr>
                    <td class="label">Nombre Comercial:</td>
                    <td class="value"><?php echo $emisor['nombre_comercial'] ?? ''; ?></td>
                </tr>
                <tr>
                    <td class="label">Tipo Establecimiento:</td>
                    <td class="value"><?php echo $tipoestablecimiento_nombre; ?></td>
                </tr>
                <tr>
                    <td class="label">Dirección:</td>
                    <td class="value"><?php echo $emisor['complemento'] ?? ''; ?></td>
                </tr>
                <tr>
                    <td class="label">Departamento:</td>
                    <td class="value"><?php echo $departamento2; ?></td>
                </tr>
                <tr>
                    <td class="label">Municipio:</td>
                    <td class="value"><?php echo $municipio2; ?></td>
                </tr>
                <tr>
                    <td class="label">Código Est. MH:</td>
                    <td class="value"><?php echo $emisor['codigo_est_mh'] ?? ''; ?></td>
                </tr>
                <tr>
                    <td class="label">Código Est.:</td>
                    <td class="value"><?php echo $emisor['codigo_est'] ?? ''; ?></td>
                </tr>
                <tr>
                    <td class="label">Código Punto Venta MH:</td>
                    <td class="value"><?php echo $emisor['codigo_punto_venta_mh'] ?? ''; ?></td>
                </tr>
                <tr>
                    <td class="label">Código Punto Venta:</td>
                    <td class="value"><?php echo $emisor['codigo_punto_venta'] ?? ''; ?></td>
                </tr>
            </table>
        <?php } else { ?>
            <div>No hay datos de emisor para mostrar.</div>
        <?php } ?>
    </div>
</body>

</html>