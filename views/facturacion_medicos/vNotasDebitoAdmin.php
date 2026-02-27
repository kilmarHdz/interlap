<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>INTERLAP | Notas de debito</title>
    <link rel="stylesheet" href="./assets/css/general.css">

    <link rel="stylesheet" href="assets/css/pacientes/vListado.css">

    <script type='text/javascript' src='./assets/js/dataTableConfig_exp.js'></script>

    <script type="text/javascript" src="./assets/highslide/highslide-with-html.js"></script>

    <link rel="stylesheet" type="text/css" href="./assets/highslide/highslide.css" />

    <script type='text/javascript' src='./assets/js/medicos/highslide.js'></script>
</head>

<body>
    <div class="rightdiv2">
        <div class="contenedor">
            <div class="form-title">
                Notas de débito de Médicos
            </div>
            <table class="display">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Factura</th>
                        <th>Cliente</th>
                        <th>Paciente</th>
                        <th>Fecha</th>
                        <th>Monto</th>
                        <th>Pagada</th>
                        <th>Depositada</th>
                        <th>Procesada</th>
                        <th>Usuario</th>
                        <th>Acción</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $contado = 1;
                    foreach ($notas as $nota) {
                        $id = $nota['id'];
                        $cliente = $nota['cliente'];
                        $nombrecliente = $obj->seleccionarCliente($conx, $cliente);
                        $tipocliente = $nota['tipocliente'];
                        $paciente = $nota['paciente'];
                        $pid = $nota['pid'];
                        $depositada = $nota['depositada'];
                        $dte_procesada = $nota['dte_procesado'];
                        $usuario = $nota['usuario'];
                        $nombreusuario = $obj->seleccionarNombreMedico($conx, $usuario);
                        if (strlen($nombreusuario) > 20) {
                            $nombreusuario = substr($nombreusuario, 0, 20) . '...';
                        }
                        if ($dte_procesada == 's') {
                            $dte_procesada = 'Si';
                        } else {
                            $dte_procesada = 'No';
                        }
                        $pagada =   $nota['pagada'];
                        if ($pagada == 's') {
                            $pagada = 'Si';
                        } else {
                            $pagada = 'No';
                        }
                        if ($cliente == 0 && $tipocliente == "") {
                            $nombrecliente = $paciente;
                        }
                        if ($depositada == 's') {
                            $depositada = 'Si';
                        } else {
                            $depositada = 'No';
                        }
                        $monto = $obj->seleccionarMontoFactura($conx, $id);
                        $monto = number_format($monto, 2, '.', '');
                        echo "<tr>
                                <td>$contado</td>
                                <td>$id</td>
                                <td>$nombrecliente</td>
                                <td>$paciente</td>
                                <td>" . date('d-m-Y', strtotime($nota['fecha'])) . "</td>
                                <td>$$monto</td>
                                <td>$pagada</td>
                                <td>$depositada</td>
                                <td>$dte_procesada</td>
                                <td>$nombreusuario</td>
                                <td><a href='./views/facturacion_medicos/vNotasDebito2.php?id=$id&montoRecibido=$monto' onclick=\"return openResponsiveHighslide(this, { objectType: 'iframe', minWidth: 700, minHeight: 400 })\"><img src='assets/images/send_invoice.png' width='15px'></a></td>
                            </tr>";
                        $contado++;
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