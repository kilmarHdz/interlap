<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>INTERLAP | Usuarios</title>
    <script type='text/javascript' src='./assets/js/dataTableConfig_exp.js'></script>
    <link rel="stylesheet" href="./assets/css/general.css">
    <link rel="stylesheet" href="./assets/css/facturacion_medicos/vAdd.css">
    <link rel="stylesheet" type="text/css" href="assets/highslide/highslide.css" />
    <script type="text/javascript" src="assets/highslide/highslide-full.js"></script>
    <script type="text/javascript">
        hs.graphicsDir = 'assets/highslide/graphics/';
        hs.outlineType = 'rounded-white';
        hs.wrapperClassName = 'no-footer no-move';
        hs.allowSizeReduction = false;
        hs.showCredits = false;
        hs.preserveContent = false;
        hs.align = 'center';
        hs.lang = {
            closeText: 'CERRAR',
            loadingText: 'Cargando...'
        };
        hs.Expander.prototype.onAfterClose = function() {
            if (this.a && this.a.getAttribute('data-reload-on-close') === 'true') {
                location.reload();
            }
        };
    </script>
</head>

<body>
    <div class="rightdiv2">
        <div class="contenedor">
            <div class="form-title">Acceso a creación de Facturas</div>
            <div align='justify' style="margin-bottom: 15px;">
                <span style="color:brown">INDICACIÓN: Los usuarios con rol Gerencial, Administrador y Coordinador disponen de acceso general al módulo de Facturación. Sin embargo, si se requiere que cualquiera de estos usuarios tenga la capacidad de generar facturas para su propia persona, es necesario modificar su permiso de acceso a "Sí". Al habilitar este acceso, el usuario obtendrá la funcionalidad para crear y gestionar facturas, notas, servicios y clientes, además de poder generar reportes específicos asociados únicamente a su propia actividad de facturación.</span>
            </div>
            <div>
                <table class="display">
                    <thead>
                        <tr>
                            <!-- <th>#</th> -->
                            <th>Nombre</th>
                            <th>Usuario</th>
                            <th>Rol</th>
                            <th>Facturación</th>
                            <th>Acc</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($usuariosFacturacion as $usuario): ?>
                            <tr>
                                <!-- <td><?php echo $contador; ?></td> -->
                                <td><?php echo htmlspecialchars($usuario['nombre'] . ' ' . $usuario['apellido']); ?></td>
                                <td><?php echo htmlspecialchars($usuario['login']); ?></td>
                                <td><?php echo htmlspecialchars($usuario['nombre_rol']); ?></td>
                                <td><?php echo ($usuario['facturacion'] === 's') ? 'SI' : 'NO'; ?></td>
                                <td align='center'>
                                    <a href="index.php?acc=vModificarAccesoFacturacion&id=<?php echo $usuario['id']; ?>" onclick="return openResponsiveHighslide(this, { objectType: 'iframe', minWidth: 700, minHeight: 400 })"><img src="./assets/images/editmini.png" alt="Editar"></a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <script>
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