<?php
//controlador para cargar contenido de la factura
if (isset($_GET['idfactura'])) {
    require('../../models/conexion-latin1.php');
    require('../../models/facturacion_medicos/mFacturacionMedicos.php');
    $obj = new mFacturacionMedicos();
    $idfactura = $_GET['idfactura'] ?? '';
    $pagada = $_GET['pagada'] ?? '';
    $dte_procesado = $_GET['dte_procesado'] ?? '';
    $resultado = $obj->cargarContenidoFactura($conx, $idfactura);
    $retencion = 0;
    $traerretencion = $obj->traerRetencionFactura($conx, $idfactura);
    $traerdescuento = $obj->traerDescuentoFactura($conx, $idfactura);
    $traerdescuento = floatval($traerdescuento);

    // Si la factura está pagada, deshabilitar los campos
    $disabled = ($pagada == 's') ? 'disabled' : '';

    if (!empty($resultado) && is_array($resultado)) {
        echo '<table border="1" cellpadding="5" cellspacing="0" style="width: 100%; text-align: left; border-collapse: collapse;">';
        echo '<tr>
                <th width="8%" style="text-align:center;">Cantidad</th>
                <th width="12%" style="text-align:center;">Código</th>
                <th width="10%" style="text-align:center;">Tipo</th>
                <th width="30%" style="text-align:center;">Nombre</th>
                <th width="10%" style="text-align:center;">Precio U.</th>
                <th width="10%" style="text-align:center;">Subtotal</th>
                <th width="10%" style="text-align:center;">Acción</th>
              </tr>';
        $totalGeneral = 0;
        foreach ($resultado as $item) {
            $cantidad = $item['cantidad'];
            $codigo = $item['codigo'];
            if (empty($codigo)) {
                $codigo = "-";
            }
            $tipo = $item['tipoitem'];
            $itemid = $item['item'];
            $nombre = $item['nombre'];

            if ($tipo == 'a') {
                $tipoTexto = 'Alimento';
                $nombrees = $nombre;
            } else if ($tipo == 'p') {
                $tipoTexto = 'Producto';
                $nombrees = $obj->nombreProductoPorId($conx, $itemid);
            } else if ($tipo == 's') {
                $tipoTexto = 'Servicio';
                if (empty($itemid) || $itemid == 0) {
                    $nombrees = $nombre;
                } else {
                    $nombrees = $obj->nombreServicioPorId($conx, $itemid);
                }
            } else {
                $tipoTexto = '-';
                $nombrees = $nombre;
            }

            $unidad = number_format($item['precio'], 2, '.', '');
            $subtotal = number_format($item['cantidad'] * $item['precio'], 2, '.', '');
            $totalGeneral += $item['cantidad'] * $item['precio'];

            echo "<tr>
                <td style='text-align:center;'>
                <input type='number' step='1' min='1' value='{$cantidad}' 
                       style='width:60px; text-align:center;' 
                       onchange='modificarCantidad(\"{$itemid}\", this.value)' {$disabled} />
                </td>
                <td style='text-align:center;'>{$codigo}</td>
                <td style='text-align:center;'>{$tipoTexto}</td>
                <td style='text-align:center;'>
                <input type='text' value='{$nombrees}' 
                       style='width:95%; text-align:left;' 
                       onchange='modificarNombre(\"{$itemid}\", this.value)' {$disabled} />
                </td>
                <td style='text-align:right;'>
                <input type='number' step='0.01' min='0' value='{$unidad}' 
                       style='width:80px; text-align:right;' 
                       onchange='modificarPrecio(\"{$itemid}\", this.value)' {$disabled} />
                </td>
                <td style='text-align:right;'>$ {$subtotal}</td>
                <td style='text-align:center;'>
                <button type='button' onclick='eliminarItem(\"{$itemid}\")' {$disabled}><img src='./assets/images/trash.png'></button>
                </td>
              </tr>";
        }
        // Calcular retención si aplica
        $valorRetencion = 0;
        if ($traerretencion == "s") {
            $valorRetencion = $totalGeneral * 0.01;
            echo "<tr>
            <td colspan='5' style='text-align:right; font-weight:bold;'>Retención 1%:</td>
            <td style='text-align:right; font-weight:bold;'>$ " . number_format($valorRetencion, 2) . "</td>
            <td></td>
            </tr>";
        }
        // Mostrar descuento si aplica
        if ($traerdescuento != 0 && $traerdescuento != '') {
            echo "<tr>
            <td colspan='5' style='text-align:right; font-weight:bold;'>Descuento:</td>
            <td style='text-align:right; font-weight:bold;'>$ " . number_format($traerdescuento, 2) . "</td>
            <td></td>
            </tr>";
        }
        // Calcular total final
        $totalFinal = $totalGeneral - $traerdescuento - $valorRetencion;
        if ($totalFinal < 0) $totalFinal = 0;
        echo "<tr>
                <td colspan='5' style='text-align:right; font-weight:bold;'>Total:</td>
                <td style='text-align:right; font-weight:bold;'>$ " . number_format($totalFinal, 2) . "</td>
                <td></td>
              </tr>";
        echo '</table>';
    } else {
        echo 'No hay datos para mostrar.';
    }
}
