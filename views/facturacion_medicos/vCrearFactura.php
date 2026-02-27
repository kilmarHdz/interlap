<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>INTERLAP | Crear factura</title>
    <link rel="stylesheet" href="./assets/css/general.css">
    <link rel="stylesheet" href="./assets/css/facturacion_medicos/vAdd.css">
    <script src="./assets/js/facturacion_medicos/scw.js"></script>
    <script src="./assets/js/facturacion_medicos/funciones.js"></script>
</head>

<body onload="cargarContenidoFactura('<?php echo $pagada; ?>');">
    <?php $deshabilitar = ($pagada == 's') ? 'disabled' : ''; ?>
    <div class="rightdiv2">
        <div class="contenedor">
            <!-- id oculto -->
            <input type="hidden" name="idfactura" id="idfactura" value="<?php echo $ultimo_id; ?>">
            <div class="form-title">Factura ID #<?php echo $ultimo_id; ?></div>
            <div class="action-buttons">
                <a href="index.php?acc=vFacturacionMedicos" class="btn-primary" onclick="confirm('¿Estás seguro de que deseas salir?');">Regresar</a>
            </div>
            <div align='center'>
                <span style="color:brown;">Modificando factura de <?php echo $paciente; ?></span>
            </div>
            <?php if ($pagada == 's' && $dte_procesado == 's'): ?>
                <div align="center" style="background-color: #ffdddd; color: #a94442; border: 1px solid #a94442; padding: 10px; margin: 10px 0; border-radius: 4px; font-weight: bold;">
                    La factura ha sido pagada y procesada y no puede ser modificada.
                </div>
            <?php elseif ($pagada == 's'): ?>
                <div align="center" style="background-color: #ffdddd; color: #a94442; border: 1px solid #a94442; padding: 10px; margin: 10px 0; border-radius: 4px; font-weight: bold;">
                    La factura ya ha sido pagada y no puede ser modificada.
                </div>
            <?php endif; ?>
            <div class="flex">
                <!-- modificar paciente -->
                <div class="estaparte" style="text-align: center;">
                    <b>Paciente:</b>
                    <input type="text" name="paciente" id="paciente" class="form-input small" onkeydown="buscarPacienteFacturaMedicos(this.value);" autocomplete="off" value="<?php echo $paciente; ?>" <?php echo $deshabilitar; ?>>
                    <input type="hidden" name="idpaciente" id="idpaciente" value="<?php echo $pid; ?>">
                    <div id="resultado_paciente" align='center'></div>
                </div>
                <!-- modificar cliente -->
                <div class="estaparte" style="text-align: center;">
                    <b>Cliente:</b>
                    <input type="text" name="cliente" id="cliente" class="form-input small" onclick="this.value='';" onkeydown="buscarClienteFacturaMedicos(this.value);" value="<?php echo $mostrarcliente; ?>" autocomplete="off" <?php echo $deshabilitar; ?>>
                    <input type="hidden" name="idcliente" id="idcliente" value="<?php echo $cliente; ?>">
                    <div id="resultado_cliente" align='center'></div>
                </div>
            </div>
            <input type="hidden" name="tipopaciente" id="tipopaciente" value="<?php echo $tipocliente; ?>">
            <div align='center'>
                <b>Tipo: <?php echo $tipofactura; ?> - Método: <?php echo $tipopago; ?> - DESC: US$ <?php echo $descuento; ?> - Fecha impresión: <?php echo $fecha; ?></b>
                <br>
                <span style="color:black;">Editar Factura</span>
                <br>
                <span style="color:brown;">Los cambios se guardan automaticamente</span>
            </div>
            <div align='center' class="flex">
                <div class="estaparte">
                    <b>Tipo de factura:</b>
                    <select name="tipofactura" id="tipofactura" class="form-select small" onchange="cambiarTipoFactura(this.value);" <?php echo $deshabilitar; ?>>
                        <option value="Consumidor Final" <?php if ($tipofactura == "Consumidor Final") echo "selected"; ?>>Consumidor Final</option>
                        <option value="CCF" <?php if ($tipofactura == "CCF") echo "selected"; ?>>CCF</option>
                    </select>
                </div>
                <div class="estaparte">
                    <b>Forma de pago:</b>
                    <select name="tipopago" id="tipopago" class="form-select small" onchange='cambiarTipoPago(this.value);' <?php echo $deshabilitar; ?>>
                        <option value="Contado" <?php if ($tipopago == "Contado") echo "selected"; ?>>Contado</option>
                        <option value="Tarjeta" <?php if ($tipopago == "Tarjeta") echo "selected"; ?>>Tarjeta</option>
                        <option value="Transferencia" <?php if ($tipopago == "Transferencia") echo "selected"; ?>>Transferencia</option>
                    </select>
                </div>
                <div class="estaparte">
                    <b>Descuento:</b>
                    <input type="number" name="descuento" id="descuento" class="form-input small" value="<?php echo $descuento; ?>" onblur="cambiarDescuento(this.value);" step="0.01" min="0" <?php echo $deshabilitar; ?>>
                </div>
                <div class="estaparte">
                    <b>Fecha de impresion:</b>
                    <input type="text" name="fecha_impresion" id="fecha_impresion" style='text-align:center;' class="form-input small" value="<?php echo $fecha; ?>" readonly onclick="scwShow(this,event);" onchange="cambiarFechaImpresion();" <?php echo $deshabilitar; ?>>
                </div>
            </div>
            <div align='center'>
                <b>Aplicar retencion 1%</b>
                <input type="checkbox" name="retencion" id="retencion" value="s"
                    <?php if ($retencion == 's') echo 'checked'; ?>
                    onclick="aplicarRetencion(this.checked ? 's' : 'n');" <?php echo $deshabilitar; ?>>
                <br>
                <?php if ($retencion == 's') {
                    echo "<span style='color:green;'>Retención aplicada</span>";
                }
                ?>
            </div>
            <br>
            <!-- boton de pagar factura -->
            <div align='center' style="margin-top: 10px; margin-bottom: 10px;">
                <span style="color:brown;">Al hacer clic la factura sera pagada y enviada a Hacienda.</span><br><br>
                <!-- <a href="#" onclick="enviar_dte_ccf();">descargar ccf</a><br>
                <a href="#" onclick="enviar_dte();">descargar cf</a><br> -->
                <?php if ($pagada != 's'): ?>
                    <a href="#" class="btn-primary" onclick="validarPagoFactura();">Enviar factura</a>
                <?php elseif ($pagada == 's' && ($dte_procesado == 'n' || $dte_procesado == '')): ?>
                    <a href="#" class="btn-primary" onclick="enviar_dte_api();">Enviar DTE</a>
                <?php endif; ?>
                <!-- <a href="#" class="btn-primary" onclick="validarPagoFactura();">boton de prueba</a> -->
            </div>
            <?php
            if ($idrol == 1 || $idrol == 2 || $idrol == 9) {
                if ($facturacion_permiso === true) {
                    $valor = 's';
                } else {
                    $valor = 'n';
                }
            } else {
                $valor = 'n';
            }
            ?>
            <input type="hidden" name="facturacion_permiso" id="facturacion_permiso" value="<?php echo $valor; ?>">
            <!-- <div align='center'>
                <a href="#" class="btn-primary" onclick="enviar_dte();">Enviar factura ccf</a>
            </div> -->
            <br>
            <div id="mensaje_envio" align='center'></div>
            <!-- contenido de la factura -->
            <div class="contenidofactura" align='center' style="background-color: white; padding: 10px; border: 1px solid #ccc; margin-top: 10px;">
                <div align='center' style="background-color: #ccc;">Contenido de la factura</div>

                <div id="contenidoamostrar" style="width: 100%;"></div>
            </div>
            <!-- agregar productos o servicios -->
            <div align='left'>
                <b>Buscar servicio</b>
                <br>
                <input type="text" name="buscaritem" id="buscaritem" class="form-input large" onkeydown="buscarItemFacturaMedicos(this.value);" autocomplete="off" placeholder="Escriba el nombre o código del servicio" style="width: 100%;" <?php echo $deshabilitar; ?>>
                <div id="busquedafinal" style="width: 400px"></div>
            </div>
        </div>
    </div>
</body>

</html>