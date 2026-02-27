<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>INTERLAP | Emisores de medicos</title>
    <link rel="stylesheet" href="./assets/css/general.css">
    <link rel="stylesheet" href="./assets/css/facturacion_medicos/vAdd.css">
    <script type='text/javascript' src='./assets/js/dataTableConfig_exp.js'></script>
    <script type="text/javascript" src="./assets/highslide/highslide-with-html.js"></script>
    <link rel="stylesheet" type="text/css" href="./assets/highslide/highslide.css" />
    <script type='text/javascript' src='./assets/js/medicos/highslide.js'></script>
</head>

<body>
    <div class="rightdiv2">
        <div class="contenedor">
            <div class="form-title">Emisores de Medicos</div>
            <div class="action-buttons">
                <a href="index.php?acc=vAddEmisorMedicos" class="btn-primary">Agregar Emisor</a>
            </div>
            <table class="display">
                <thead>
                    <tr>
                        <th width="20">ID</th>
                        <th>Nombre Comercial</th>
                        <th>Médico</th>
                        <th width="40">Acción</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    if ($resultadoscont > 0) {
                        foreach ($emisores as $emisor) {
                            $agregado_por = $emisor['agregado_por'];
                            //traer nombre de medicos
                            $nombre_medico = $obj->seleccionarNombreMedico($conx, $agregado_por);
                    ?>
                            <tr>
                                <td><?php echo $emisor['id']; ?></td>
                                <td><?php echo $emisor['nombre_comercial']; ?></td>
                                <td><?php echo $nombre_medico; ?></td>
                                <td align='center'>
                                    <a href="index.php?acc=vDetallesEmisor&id=<?php echo $emisor['id']; ?>" onclick="return openResponsiveHighslide(this, { objectType: 'iframe' , minWidth: 800, minHeight: 600});">
                                        <img src="./assets/images/search.png" />
                                    </a>
                                    <a href="index.php?acc=vModificarEmisorMedicos&id=<?php echo $emisor['id']; ?>"><img src="./assets/images/editmini.png"></a>
                                    <a href="index.php?acc=EliminarEmisorMedicos&id=<?php echo $emisor['id']; ?>" onclick="return confirm('¿Estás seguro de que deseas eliminar este emisor?');"><img src="./assets/images/trash.png"></a>
                                </td>
                            </tr>
                    <?php
                        }
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
    <script>
        // Función para abrir un iframe responsivo con highslide
        function openResponsiveHighslide(element, options) {
            const screenWidth = window.innerWidth;
            const screenHeight = window.innerHeight;
            const width = Math.min(options.minWidth || 800, screenWidth * 0.9);
            const height = Math.min(options.minHeight || 375, screenHeight * 0.8);

            return hs.htmlExpand(element, {
                objectType: options.objectType || 'iframe',
                width: width,
                height: height,
                align: 'center',
                draggable: true
            });
        }
    </script>
</body>

</html>