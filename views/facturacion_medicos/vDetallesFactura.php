<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>INTERLAP | Ver detalles de factura</title>
    <link rel="stylesheet" href="./assets/css/general.css">
    <link rel="stylesheet" href="./assets/css/facturacion_medicos/vAdd.css">
</head>

<body>
    <div>
        <div class="contenedor2">
            <div class="form-title">Detalles de la Factura</div>
            <div class="subcontenedor">
                <div class="subcontenedor1" align='center'>
                    <b>Factura ID# <?php echo $id_factura; ?> de <?php echo $cliente . ' - ' . $mostrartipo; ?></b>
                    <br>
                    <b style="color:black;">Agregado por <?php echo $usuario; ?></b>
                </div>
                <div class="subcontenedor2" align='center'>
                    <span>
                        <b>Tipo:</b>
                        <?php echo $tipofactura . ' - '; ?>
                        <b>Método:</b>
                        <?php echo $tipopago; ?>
                        <b>Descuento:</b>
                        <?php
                        if ($descuento == 0 || empty($descuento)) {
                            $descuento = "-";
                        }
                        echo $descuento;
                        ?>
                        <b>Fecha de impresión:</b>
                        <?php echo fechanice($fecha); ?>
                    </span>
                    <table>
                        <thead>
                            <tr>
                                <th width="20" style="text-align: center;">Cantidad</th>
                                <th style="text-align: center;">Codigo</th>
                                <th style="text-align: center;">Tipo</th>
                                <th style="text-align: center;">Nombre</th>
                                <th style="text-align: center;">Unidad</th>
                                <th style="text-align: center;">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $total_general = 0;
                            foreach ($resultado as $item) {
                                echo "<tr>";
                                $id = $item['id'];
                                $factura = $item['facturaid'];
                                $itemid = $item['item'];
                                $codigo = $item['codigo'];
                                $nombre = $item['nombre'];
                                $tipoitem = $item['tipoitem'];
                                if ($tipoitem == "s") {
                                    $tipoitem = "Servicio";
                                }
                                $mostrarnombre = null;
                                if ($itemid == 0 && $codigo == "") {
                                    $mostrarnombre = $nombre;
                                } else {
                                    $mostrarnombre = $obj->nombreServicioPorId($conx, $itemid);
                                }
                                $cantidad = $item['cantidad'];
                                $precio = $item['precio'];
                                $subtotal = $cantidad * $precio;
                                $total_general += $subtotal;
                                echo "<td style='text-align: center;'>" . $cantidad . "</td>";
                                echo "<td style='text-align: center;'>" . $codigo . "</td>";
                                echo "<td style='text-align: center;'>" . $tipoitem . "</td>";
                                echo "<td style='text-align: center;'>" . $mostrarnombre . "</td>";
                                echo "<td style='text-align: center;'>$" . number_format($precio, 2, '.', '') . "</td>";
                                echo "<td style='text-align: center;'>$" . number_format($subtotal, 2) . "</td>";
                                echo "</tr>";
                            }
                            // Mostrar descuento si existe
                            if (!empty($descuento) && floatval($descuento) != 0) {
                                echo "<tr><td colspan='5' style='text-align: center;'><b>Descuento</b></td><td style='text-align: center;'>$" . number_format($descuento, 2) . "</td></tr>";
                            }
                            $total_final = $total_general - floatval($descuento);

                            $monto_retencion = 0;
                            if ($retencion == "s") {
                                // Calcular retención del 1%
                                $monto_retencion = $total_final * 0.01;
                                echo "<tr>
                                <td colspan='5' style='text-align: center;'><b>Retención 1%</b></td>
                                <td style='text-align: center;'>$" . number_format($monto_retencion, 2) . "</td>
                                </tr>";
                                $total_final = $total_final - $monto_retencion;
                            }

                            // Total menos retención

                            echo "<tr>
                                <td colspan='5' style='text-align: center;'><b>Total</b></td>
                                <td style='text-align: center;'>$" . number_format($total_final, 2) . "</td>
                            </tr>";
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</body>

</html>