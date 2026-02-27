<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>INTERLAP | Editar Factura</title>
    <link rel="stylesheet" href="./assets/css/general.css">
    <link rel="stylesheet" href="./assets/css/facturacion_medicos/vAdd.css">
    <script src="./assets/js/facturacion_medicos/scw.js"></script>
    <script src="./assets/js/facturacion_medicos/funciones.js"></script>
</head>

<body onload="cargarContenidoFactura('<?php echo $pagada; ?>', '<?php echo $procesada; ?>');">
    <!-- <?php echo 'Imprimiendo esto ' . $pagada; ?> -->
    <?php $deshabilitar = ($pagada == 's') ? 'disabled' : ''; ?>
    <div class="rightdiv2">
        <div class="contenedor">
            <!-- id oculto -->
            <input type="hidden" name="idfactura" id="idfactura" value="<?php echo $id_factura; ?>">
            <div class="form-title">Factura ID #<?php echo $id_factura; ?></div>
            <div class="action-buttons">
                <a href="index.php?acc=vFacturacionMedicos" class="btn-primary" onclick="confirm('¿Estás seguro de que deseas salir?');">Regresar</a>
            </div>
            <div align='center'>
                <span style="color:brown;">Modificando factura de <?php echo $paciente; ?></span>
            </div>
            <div class="flex">
                <!-- modificar paciente -->
                <div class="estaparte" style="text-align: center;">
                    <b>Paciente:</b>
                    <input type="text" name="paciente" id="paciente" class="form-input small" onkeydown="buscarPacienteFacturaMedicos(this.value);" autocomplete="off" value="<?php echo $paciente; ?>" <?php echo $deshabilitar; ?>>
                    <input type="hidden" name="idpaciente" id="idpaciente" value="<?php echo $idpaciente; ?>">
                    <div id="resultado_paciente"></div>
                </div>
                <!-- modificar cliente -->
                <div class="estaparte" style="text-align: center;">
                    <b>Cliente:</b>
                    <input type="text" name="cliente" id="cliente" class="form-input small" onclick="this.value='';" onkeydown="buscarClienteFacturaMedicos(this.value);" value="<?php echo $mostrarcliente; ?>" autocomplete="off" <?php echo $deshabilitar; ?>>
                    <input type="hidden" name="idcliente" id="idcliente" value="<?php echo $cliente; ?>">
                    <div id="resultado_cliente"></div>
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
                        <option value="">---Seleccionar---</option>
                        <!-- <option value="Factura Comercial" <?php if ($tipofactura == "Factura Comercial") echo "selected"; ?>>Factura Comercial</option> -->
                        <option value="CCF" <?php if ($tipofactura == "CCF") echo "selected"; ?>>CCF</option>
                        <option value="Consumidor Final" <?php if ($tipofactura == "Consumidor Final") echo "selected"; ?>>Consumidor Final</option>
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
            <!-- boton de pagar factura o mensaje de pagada -->
            <?php if ($pagada == 's') : ?>
                <div align='center' style="margin-top: 10px; margin-bottom: 10px;">
                    <span style="color: green; font-weight: bold;">Esta factura ya está pagada y procesada.</span><br>
                    <?php if ($procesada == 'n' || $procesada == '') : ?>
                        <br>
                        <a href="#" class="btn-primary" onclick="enviar_dte_api();">Enviar DTE</a>
                    <?php endif; ?>
                </div>
            <?php else: ?>
                <div align='center' style="margin-top: 10px; margin-bottom: 10px;">
                    <span style="color:brown;">Al hacer clic la factura sera pagada y enviada a Hacienda.</span><br><br>
                    <a href="#" class="btn-primary disableed" <?php echo $deshabilitar; ?> onclick="validarPagoFactura();">Enviar Factura</a>
                </div>
            <?php endif; ?>
            <!--<div align='center'>
                <a href="#" onclick="enviar_dte_ccf();">Descargar CCF</a>
                <a href="#" onclick="enviar_dte();">Descargar CF</a>
            </div>-->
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
            <div id="mensaje_envio" align='center' style="background-color: #ffdddd; color: #a94442; border: 1px solid #a94442; padding: 10px; margin: 10px 0; border-radius: 4px; font-weight: bold; display:none;"></div>
            <br>
            <!-- div para metodo de pago tarjeta estara oculto inicialmente -->
            <div id="metodotarjeta" align='center' style="display: none;">
                <!-- contenido para metodo de pago tarjeta -->
                <b style="color:brown;">Pago con tarjeta de Crédito</b><br>
                <!-- <select name="tarjeta" id="tarjeta" class="form-select small"> -->
                <?php
                if ($resultadoscont2 > 0) { ?>
                    <select name="tarjetas" id="tarjetas" class="form-select small" <?php echo $deshabilitar; ?>>
                        <option value="">Seleccione una opción</option>
                        <?php
                        foreach ($tarjetas as $tarjeta) {
                            $idpost = $tarjeta['id'];
                            $post = $tarjeta['pos'];
                            $idcuenta = $tarjeta['cuenta'];
                            $numero_banco = $obj->seleccionarCuentaBanco($conx, $idcuenta);
                            // Pasar idpost, post y numero_banco como atributos data-*
                            echo "<option value='$idpost' data-idpost='$idpost' data-post='$post' data-numero_banco='$numero_banco'>$post - $numero_banco</option>";
                        }
                        ?>
                    </select> <br>
                    <br>
                    <input type="button" value="Modificar" class="btn-primary" onclick="
                        var select = document.getElementById('tarjetas');
                        var selected = select.options[select.selectedIndex];
                        var idpost = selected.getAttribute('data-idpost');
                        var post = selected.getAttribute('data-post');
                        var numero_banco = selected.getAttribute('data-numero_banco');
                        cambiarTipoPago2('Tarjeta', idpost, post, numero_banco);
                    " <?php echo $deshabilitar; ?>>
                <?php
                }
                ?>
                <!-- </select> -->
            </div>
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
                <?php if ($pagada == 's') : ?>
                    <script>
                        document.addEventListener('DOMContentLoaded', function() {
                            var contenedor = document.querySelector('.contenedor');
                            if (contenedor) {
                                var elements = contenedor.querySelectorAll('input, select, button, textarea, a.disableed');
                                elements.forEach(function(el) {
                                    el.disabled = true;
                                    if (el.tagName === 'A') {
                                        el.onclick = function(e) {
                                            e.preventDefault();
                                        };
                                        el.classList.add('disabled');
                                    }
                                });
                            }
                        });
                    </script>
                <?php endif; ?>
                <div id="busquedafinal" style="width: 400px"></div>
            </div>
        </div>
    </div>
</body>

</html>