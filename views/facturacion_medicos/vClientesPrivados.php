<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>INTERLAP | Clientes privados medicos</title>
    <script type='text/javascript' src='./assets/js/dataTableConfig_exp.js'></script>
    <link rel="stylesheet" href="./assets/css/general.css">
    <link rel="stylesheet" href="./assets/css/facturacion_medicos/vAdd.css">
    <script type="text/javascript" src="./assets/highslide/highslide-with-html.js"></script>
    <link rel="stylesheet" type="text/css" href="./assets/highslide/highslide.css" />
    <script type='text/javascript' src='./assets/js/medicos/highslide.js'></script>
</head>

<body>
    <div class="rightdiv2">
        <div class="contenedor">
            <div class="form-title">
                Clientes Privados
            </div>
            <div class="action-buttons">
                <a href="index.php?acc=vAgregarClientesPrivadosMedicos" class="btn-primary">Agregar Cliente</a>
            </div>
            <table class="display">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>NRF</th>
                        <th>Cliente</th>
                        <th>Teléfono</th>
                        <th>Email</th>
                        <th>Acción</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    if ($resultadoscont > 0) {
                        foreach ($clientes as $item) {
                            $mostrartelefono = null;
                            $tel1 = $item['tel1'];
                            $tel2 = $item['tel2'];
                            $tipo_persona = $item['tipo_persona'];
                            $telcontacto = $item['telefono_contacto'];
                            if (empty($tel1)) {
                                $mostrartelefono = $tel2;
                            }
                            if (empty($tel2)) {
                                $mostrartelefono = $tel1;
                            }
                            if (!empty($tel1) && !empty($tel2)) {
                                $mostrartelefono = $tel1;
                            }
                            if ($tipo_persona == "Persona Juridica") {
                                if (empty($tel1)) {
                                    $mostrartelefono = $tel2;
                                }
                                if (empty($tel2)) {
                                    $mostrartelefono = $tel1;
                                }
                                if (!empty($tel1) && !empty($tel2)) {
                                    $mostrartelefono = $tel1;
                                }
                                if (empty($mostrartelefono) && !empty($telcontacto)) {
                                    $mostrartelefono = $telcontacto;
                                }
                            }
                            echo "<tr>
                                <td style='text-align:center;'>" . $item['id'] . "</td>
                                <td style='text-align:center;'>" . $item['registro'] . "</td>
                                <td>" . $item['nombre'] . "</td>
                                <td style='text-align:center;'>" . $mostrartelefono . "</td>
                                <td style='text-align:center;'>" . $item['email'] . "</td>
                                <td style='text-align:center;'>
                                    <a href='index.php?acc=vDetallesClientesPrivados&id=" . $item['id'] . "' onclick=\"return openResponsiveHighslide(this, { objectType: 'iframe' , minWidth: 800, minHeight: 600});\"><img src='./assets/images/search.png' alt='Ver'></a>";
                            if ($puedeModificar || $item['usuario'] == $usuario_conectado) {
                                echo "<a href='index.php?acc=vModificarClientePrivado&id=" . $item['id'] . "'><img src='./assets/images/editmini.png' alt='Editar'></a>
                                        <a href='index.php?acc=EliminarClientesPrivadosMedicos&id=" . $item['id'] . "' onclick=\"return confirm('¿Estás seguro de que deseas eliminar este cliente?');\" title='Eliminar Cliente'>
                                            <img src='./assets/images/trash.png' alt='Eliminar'>
                                        </a></td>
                                </tr>";
                            }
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