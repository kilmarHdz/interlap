<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>INTERLAP | Facturacion de medicos</title>
    <link rel="stylesheet" href="./assets/css/general.css">
    <link rel="stylesheet" href="./assets/css/facturacion_medicos/vAdd.css">
    <link rel="stylesheet" href="assets/css/pacientes/vListado.css">
    <script type='text/javascript' src='./assets/js/dataTableConfig_exp.js'></script>
    <!-- <script type="text/javascript" src="./assets/highslide/highslide-with-html.js"></script> -->
    <!-- <link rel="stylesheet" type="text/css" href="./assets/highslide/highslide.css" /> -->
    <!-- <script type='text/javascript' src='./assets/js/medicos/highslide.js'></script> -->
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
<style>
    table {
        width: 100%;
        border-collapse: collapse;
    }

    th,
    td {
        border: 1px solid #ddd;
        padding: 8px;
    }

    th {
        background-color: #287dadff;
        text-align: left;
        color: white;
    }

    .principal {
        padding: 20px;
    }
</style>

<body>
    <div class="rightdiv2">
        <div class="contenedor">
            <div class="form-title"><span>Facturas de Médicos</span></div>
            <div class="action-buttons">
                <a href="index.php?acc=vCrearFacturaMedicos" class="btn-primary">Crear Factura</a>
                <a href="index.php?acc=vFacturasInvalidadasMedicos" class="btn-secondary">Facturas Invalidadas</a>
            </div>
            <div align='center' style="color: brown;">

                <span>Mostrando <?php echo $resultadoscont; ?> Facturas en el Sistema</span>
                <?php
                    //-----SOlO PARA CONTROL DE VER CUANTAS HAY PROCESADAS-----//
                    // $usua = $_SESSION['vsUser'];
                    // $sql = "SELECT * FROM facturacion_medicos WHERE tipofactura='Consumidor Final' AND dte_procesado='s' AND usuario='$usua'";
                    // $eje = mysqli_query($conx, $sql);
                    // $cont = mysqli_num_rows($eje);
                    // echo "<br><span style='color:brown;'>CF procesados: $cont</span>";
                    // $sql2 = "SELECT * FROM facturacion_medicos WHERE tipofactura='CCF' AND dte_procesado='s' AND usuario='$usua'";
                    // $eje2 = mysqli_query($conx, $sql2);
                    // $count2 = mysqli_num_rows($eje2);
                    // echo "<br><span style='color:brown;'>CCF procesados: $count2</span>";
                    // $sql3 = "SELECT * FROM facturacion_medicos WHERE nc_procesado = 's' AND usuario='$usua'";
                    // $eje3 = mysqli_query($conx, $sql3);
                    // $count3 = mysqli_num_rows($eje3);
                    // echo "<br><span style='color:brown;'>Notas Credito procesados: $count3</span>";
                    // $sql4 = "SELECT * FROM facturacion_medicos WHERE nd_procesado = 's' AND usuario='$usua'";
                    // $eje4 = mysqli_query($conx, $sql4);
                    // $count4 = mysqli_num_rows($eje4);
                    // echo "<br><span style='color:brown;'>Notas Debito procesados: $count4</span>";
                ?>
                <br>
            </div>

            <!-- <div class="principal"> -->
            <!-- <br> -->
            <table class="display">
                <thead>
                    <tr>
                        <th>Fact.</th>
                        <th width="100">Fecha</th>
                        <th>Paciente</th>
                        <th>Cliente</th>
                        <th>Monto</th>
                        <!-- <th>Pago</th> -->
                        <th>Depos</th>
                        <th>Pagada</th>
                        <th>Procesada</th>
                        <th>Documento</th>
                        <th>Accion</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    require('./controllers/facturacion_medicos/functions_fact_electronica.php');
                    if ($resultadoscont > 0) {
                        foreach ($facturas as $datos) {
                            $id = $datos['id'];
                            $cliente = $datos['cliente'];
                            $tipocliente = $datos['tipocliente'];
                            $paciente = $datos['paciente'];
                            if (empty($paciente)) {
                                $paciente = "No Disponible";
                            }
                            $pid = $datos['pid'];
                            $mostrarpaciente = $paciente;
                            $mostrarcliente = null;
                            if ($cliente == 0 && $tipocliente == "") {
                                $mostrarcliente = $mostrarpaciente;
                            } else {
                                $mostrarcliente = $obj->seleccionarCliente($conx, $cliente);
                            }
                            $tipofactura = $datos['tipofactura'];
                            $tipopago = $datos['tipopago'];
                            $descuento = $datos['descuento'];
                            $fecha = $datos['fechaimpresion'];
                            $usuario = $datos['usuario'];
                            $retencion = $datos['retencion'];
                            $descuento = $datos['descuento'];
                            $depositada = strtolower($datos['depositada']);
                            if ($depositada == "n") {
                                $depositada = "No";
                            } else if ($depositada == "s") {
                                $depositada = "Si";
                            }
                            $creditoyapagado = $datos['creditoyapagado'];
                            $pagada = strtolower($datos['pagada']);
                            if ($pagada == "n" || $pagada == "") {
                                $pagada = "No";
                            } else if ($pagada == "s") {
                                $pagada = "Si";
                            }
                            $dte_procesada = $datos['dte_procesado'];
                            if ($dte_procesada == "n" || $dte_procesada == "") {
                                $dte_procesada = "No";
                            } else if ($dte_procesada == "s") {
                                $dte_procesada = "Si";
                            }
                            $fechadecreacion = $datos['fecha'];
                            $dte_invalidado = $datos['dte_invalidado'];
                            $facturareal = $datos['facturareal'];
                            $mostrarfecha = fechanice($fecha);
                            $consulta_monto = $obj->seleccionarMontoFactura($conx, $id);
                            if ($retencion == "s") {
                                $retencion = $consulta_monto * 0.01;
                                $consulta_monto = $consulta_monto - $retencion;
                            }
                            if ($descuento > 0) {
                                $descuentototal = $consulta_monto - $descuento;
                                $consulta_monto = $descuentototal;
                            }
                            $nc_procesado = $datos['nc_procesado'];
                            $nd_procesado = $datos['nd_procesado'];
                            echo "<tr>";
                            echo "<td>$id</td>";
                            echo "<td>$mostrarfecha</td>";
                            echo "<td>$mostrarpaciente</td>";
                            echo "<td>$mostrarcliente</td>";
                            echo "<td>$" . number_format($consulta_monto, 2, '.', ',') . "</td>";
                            // echo "<td>$tipopago</td>";
                            echo "<td>$depositada</td>";
                            echo "<td>$pagada</td>";
                            echo "<td>$dte_procesada</td>";
                            echo "<td>$tipofactura</td>";
                            echo "<td align='center'>
                            <a href='index.php?acc=vDetallesFacturasMedicos&idfactura=$id' onclick=\"return openResponsiveHighslide(this, { objectType: 'iframe', minWidth: 700, minHeight: 400 })\"><img src='./assets/images/search.png'></a>";
                            if ($pagada == "No" && $dte_procesada == "No") {
                                echo "<a href='index.php?acc=vEditarFacturaMedicos&idfactura=$id'><img src='./assets/images/editmini.png'></a>";
                            }
                            // echo "<td>
                            // if ($pagada == "Si" && $dte_procesada == "Si") {
                            //     echo "<a href='controllers/facturacion_medicos/cInvalidar_consumidorfinal.php?idfactura=$id' onclick=\"return openResponsiveHighslide(this, { objectType: 'iframe', minWidth: 700, minHeight: 400 })\"><img src='./assets/images/invalidate_invoice.png' width='18px'></a>";
                            // }
                            $fechaActual = new DateTime();
                            // echo "$nc_procesado - $nd_procesado";
                            if ($pagada == "Si") {

                                if ($nc_procesado != "s" && $nd_procesado != "s") {
                                    if ($tipofactura == "Consumidor Final") {
                                        if ($dte_procesada == "Si" && $dte_invalidado != "Si") {
                                            //Traer fecha de emision de facturacion_dte_medicos
                                            $fecha_emision = $obj->seleccionarFechaEmisionDTE($conx, $id);
                                            $fecha_procesado = new DateTime($fecha_emision);
                                            $diferencia = $fechaActual->diff($fecha_procesado);
                                            if ($dte_invalidado == "n" || $dte_invalidado == "") {
                                                if ($diferencia->days < 60) {
                                                    echo "<a href='controllers/facturacion_medicos/cInvalidar_consumidorfinal.php?idfactura=$id' onclick=\"return hs.htmlExpand(this, { objectType: 'iframe', minWidth: 600, objectHeight: 400 })\" data-reload-on-close='true'><img src='./assets/images/invalidate_invoice.png' width='18px'></a>";
                                                }
                                            }
                                            $calcular_fecha = validarFechaEnMesActual($fechadecreacion);
                                            if ($calcular_fecha == 0) {
                                                echo "<a href='views/facturacion_medicos/descargar_pdf_dte.php?id=$id' target='_blank'>";
                                                echo "<img src='assets/images/pdfmini.png' style='width: 20px; height: 20px;' border='0'/>";
                                                echo "</a>";
                                            }
                                        }
                                    }
                                    if ($tipofactura == "CCF") {
                                        if ($dte_procesada == "Si" && $dte_invalidado != "Si") {
                                            $fecha_emision = $obj->seleccionarFechaEmisionDTE($conx, $id);
                                            $fecha_procesado = new DateTime($fecha_emision);
                                            $diferencia = $fechaActual->diff($fecha_procesado);
                                            // echo "$diferencia->days";
                                            if ($dte_invalidado == "n" || $dte_invalidado == "") {
                                                if ($diferencia->days < 2) {
                                                    echo "<a href='controllers/facturacion_medicos/cInvalidar_consumidorfinal.php?idfactura=$id' onclick=\"return hs.htmlExpand(this, { objectType: 'iframe', minWidth: 600, objectHeight: 400 })\" data-reload-on-close='true'><img src='./assets/images/invalidate_invoice.png' width='18px'></a>";
                                                }
                                            }
                                            $calcular_fecha = validarFechaEnMesActual($fechadecreacion);
                                            if ($calcular_fecha == 0) {
                                                echo "<a href='views/facturacion_medicos/descargar_pdf_dte.php?id=$id' target='_blank'>";
                                                echo "<img src='assets/images/pdfmini.png' style='width: 20px; height: 20px;' border='0'/>";
                                                echo "</a>";
                                            }
                                        }
                                    }
                                } else {
                                    // echo "<a href='#' onclick=\"return confirm('Nota de credito o debito ya procesada');\"><img src='./assets/images/invalidate_invoice_gray.png' width='18px'></a>";
                                }
                            }
                            echo "<a href='index.php?acc=EliminarFacturaMedicos&idfactura=$id' onclick=\"return confirm('¿Estás seguro de eliminar esta factura?');\"><img src='./assets/images/trash.png'></a>
                            </td>";
                            echo "</tr>";
                        }
                    }
                    ?>
                </tbody>
            </table>
            <!-- </div> -->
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
    <script>
        function abrirHighslideConReload(link) {
            return hs.htmlExpand(link, {
                objectType: 'iframe',
                minWidth: 600,
                objectHeight: 400
            });
        }
    </script>

</body>

</html>