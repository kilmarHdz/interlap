<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>INTERLAP | Notas de debito</title>
    <link rel="stylesheet" href="./assets/css/general.css">

    <link rel="stylesheet" href="assets/css/pacientes/vListado.css">

    <script type='text/javascript' src='./assets/js/dataTableConfig_exp.js'></script>

    <!-- <script type="text/javascript" src="./assets/highslide/highslide-with-html.js"></script>

    <link rel="stylesheet" type="text/css" href="./assets/highslide/highslide.css" />

    <script type='text/javascript' src='./assets/js/medicos/highslide.js'></script> -->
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
            <div class="form-title">
                Notas de débito
            </div>
            <div align='center'>
                <?php
                // $usuarioconectado = $_SESSION['vsUser'];
                // $sqsl = "select * from facturacion_medicos where nd_procesado = 's' and dte_invalidado != 's' and usuario='$usuarioconectado'";
                // $sql2 = mysqli_query($conx, $sqsl);
                // $cont = mysqli_num_rows($sql2);
                // echo "notas procesadas: $cont";
                ?>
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
                        <th>Acción</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    require('./controllers/facturacion_medicos/functions_fact_electronica.php');
                    $contado = 1;
                    foreach ($notas as $nota) {
                        $id = $nota['id'];
                        $cliente = $nota['cliente'];
                        $nombrecliente = $obj->seleccionarCliente($conx, $cliente);
                        $tipocliente = $nota['tipocliente'];
                        $fechadecreacion = $nota['fecha'];
                        $paciente = $nota['paciente'];
                        $pid = $nota['pid'];
                        $depositada = $nota['depositada'];
                        $dte_procesada = $nota['dte_procesado'];
                        $descuento = $nota['descuento'];
                        $retencion = $nota['retencion'];
                        $nd_procesado = $nota['nd_procesado'];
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
                        if ($retencion == "s") {
                            $retencion2 = $monto * 0.01;
                            $monto = $monto - $retencion2;
                        }
                        if ($descuento > 0) {
                            $monto = $monto - $descuento;
                            // $monto = $monto - $descuento2;
                        }
                        $monto = number_format($monto, 2, '.', ',');
                        echo "<tr>
                                <td>$contado</td>
                                <td>$id</td>
                                <td>$nombrecliente</td>
                                <td>$paciente</td>
                                <td>" . date('d-m-Y', strtotime($nota['fecha'])) . "</td>
                                <td>$$monto</td>
                                <td>$pagada</td>
                                <td>$depositada</td>
                                <td>$dte_procesada</td>";
                        echo "<td>";
                        $calcular_fecha = validarFechaEnMesActual($fechadecreacion);
                        if ($nd_procesado == 's' && $nd_procesado != "") {
                            if ($calcular_fecha == 0) {
                                echo "<a href='views/facturacion_medicos/descargar_pdf_dte.php?id=$id' target='_blank'>";
                                echo "<img src='assets/images/pdfmini.png' style='width: 20px; height: 20px;' border='0'/>";
                                echo "</a>";
                            }
                        } else {
                            echo "<a href='./views/facturacion_medicos/vNotasDebito2.php?id=$id&montoRecibido=$monto' onclick=\"return hs.htmlExpand(this, { objectType: 'iframe', minWidth: 700, objectHeight: 400 })\" data-reload-on-close='true'><img src='assets/images/send_invoice.png' width='15px'></a>
";
                        }
                        echo "</td>";
                        echo "</tr>";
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