<?php
//controlador para actualizar datos de la factura en tiempo real
if (isset($_GET['accion'])) {
    require('../../models/conexion-latin1.php');
    require('../../models/facturacion_medicos/mFacturacionMedicos.php');
    $obj = new mFacturacionMedicos();
    $accion = $_GET['accion'] ?? '';
    switch ($accion) {
        case 1: //actualizar tipo de factura
            $tipofactura = $_GET['tipofactura'] ?? '';
            $idfactura = $_GET['idfactura'] ?? '';
            $resultado = $obj->actualizarTipoFactura($conx, $tipofactura, $idfactura);
            break;
        case 2: //actualizar tipo de pago
            $tipopago = $_GET['tipopago'] ?? ''; //tarjeta, contado
            $idfactura = $_GET['idfactura'] ?? ''; //id de la factura
            $idpost = $_GET['idpost'] ?? ''; //post de la tarjeta
            $post = $_GET['post'] ?? ''; //nombre de la tarjeta
            $numero_banco = $_GET['numero_banco'] ?? ''; //numero de cuenta de banco
            $resultado = $obj->actualizarTipoPago($conx, $tipopago, $idfactura, $idpost, $post, $numero_banco);
            break;
        case 3: //actualizar descuento
            $descuento = $_GET['descuento'] ?? '';
            $idfactura = $_GET['idfactura'] ?? '';
            $resultado = $obj->actualizarDescuento($conx, $descuento, $idfactura);
            break;
        case 4: //actualizar cliente
            $idcliente = $_GET['idcliente'] ?? '';
            $idfactura = $_GET['idfactura'] ?? '';
            $nombre = $_GET['nombre'] ?? '';
            $resultado = $obj->actualizarClienteFacturaMedicos($conx, $idcliente, $idfactura, $nombre);
            break;
        case 5: //actualizar paciente
            $idpaciente = $_GET['idpaciente'] ?? '';
            $idfactura = $_GET['idfactura'] ?? '';
            $pacientename = $_GET['pacientename'] ?? '';
            $tipopaciente = $_GET['tipopaciente'] ?? '';
            if ($tipopaciente == "p") {
                $tipopaciente = '';
            }
            $obj->actualizarNombrePacienteFacturaMedicos($conx, $pacientename, $idpaciente, $tipopaciente, $idfactura);
            echo "tipopaciente en php es " . $tipopaciente;
            break;
        case 6: //actualizar fecha de impresion
            $fecha_impresion = $_GET['fecha_impresion'] ?? '';
            $idfactura = $_GET['idfactura'] ?? '';
            $resultado = $obj->actualizarFechaImpresion($conx, $fecha_impresion, $idfactura);
            break;
        case 7: //actualizar retencion
            $retencion = $_GET['retencion'] ?? '';
            $idfactura = $_GET['idfactura'] ?? '';
            $resultado = $obj->actualizarRetencion($conx, $retencion, $idfactura);
            break;
        case 8: //insertar datos a facturacion_medicos2
            $idfactura = $_GET['idfactura'] ?? '';
            $codigoproducto = $_GET['codigo'] ?? '';
            $fila = $_GET['fila'] ?? '';
            $tipo = $_GET['tipo'] ?? ''; //tipo 's' para servicio, 'p' para producto
            if ($tipo == 's') {
                $servicio = $obj->seleccionarServicioPorId($conx, $fila);
                $precio = $servicio['precio'];
            } else if ($tipo == 'p') {
                $producto = $obj->seleccionarProductoPorId($conx, $fila);
                $precio = $producto['precio'];
            }
            $obj->insertarDatosFacturacionMedicos2($conx, $idfactura, $codigoproducto, $tipo, $fila, $precio);
            break;
        case 9: //eliminar item de la factura
            $idfactura = $_GET['idfactura'] ?? '';
            $fila = $_GET['fila'] ?? '';
            $obj->eliminarItemFacturaMedicos($conx, $idfactura, $fila);
            break;
        case 10: //actualizar precio en facturacion_medicos2
            $idfactura = $_GET['idfactura'] ?? '';
            $fila = $_GET['fila'] ?? ''; //id del item en facturacion_medicos2
            $precio = $_GET['valor'] ?? ''; //precio nuevo
            echo "id item: $fila, id factura: $idfactura, precio nuevo: $precio";
            $resultado = $obj->actualizarPrecioItemFacturaMedicos($conx, $idfactura, $fila, $precio);
            break;
        case 11: //actualizar cantidad en facturacion_medicos2
            $idfactura = $_GET['idfactura'] ?? '';
            $fila = $_GET['fila'] ?? ''; //id del item en facturacion_medicos2
            $cantidad = $_GET['valor'] ?? ''; //cantidad nueva
            $resultado = $obj->actualizarCantidadItemFacturaMedicos($conx, $idfactura, $fila, $cantidad);
            break;
        case 12: //actualizar nombre del item en facturacion_medicos2
            $idfactura = $_GET['idfactura'] ?? '';
            $fila = $_GET['fila'] ?? ''; //id del item en facturacion_medicos2
            $nombre = $_GET['valor'] ?? ''; //nombre nuevo
            $iditem = $obj->traerIdItemFacturaMedicos($conx, $idfactura, $fila);
            $resultado = $obj->actualizarNombreItemFacturaMedicos($conx, $iditem, $nombre);
            if ($resultado) {
                echo "Nombre actualizado correctamente $iditem - $nombre";
            } else {
                echo "Error al actualizar el nombre";
            }
            break;
        default:
            echo "Acción no válida";
            exit;
    }
}
