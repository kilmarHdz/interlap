<?php
session_start();
$usuario_conectado = $_SESSION['vsUser'];
set_time_limit(0);
require('../../models/conexion-latin1.php');
require('../../models/facturacion_medicos/mLibros.php');
require('../../controllers/functions.php');
$obj = new mLibros();

if (array_key_exists('mes', $_POST) && $_POST['mes'] != "" && array_key_exists('anho', $_POST) && $_POST['anho'] != "") {
    $mes = trim($_POST['mes']);
    $anho = trim($_POST['anho']);

    header("Content-type: application/vnd.ms-excel");
    header("Content-Disposition: attachment; filename=LIBRO_VENTAS_CONSUMIDOR_INVALIDADAS_" . $mes . "_" . $anho . ".xls");

    echo <<<ARRIBA
            <!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
            <html xmlns="http://www.w3.org/1999/xhtml">
            <head>
            <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
            <style type="text/css">
                body{
                    font-family: Arial, Helvetica, sans-serif;
                    font-size: 14px;
                }

                .tab {
                    background-color:#FFFFFF;
                    color:#000000;
                }
                .tab1 {
                    background-color:#c0c0c0;
                    color:#000000;
                }

                .textoazul{
                    color:#000000;
                    border: solid 1px #000000;
                    padding: 1px 1px 1px 1px;
                }

                .establa{
                    border: solid 1px #000000;
                    padding: 1px 1px 1px 1px;
                }

                .tablefixedd {
                    table-layout:fixed;
                    overflow:hidden;
                    font-size: 10px;
                }

                .viewinfo {
                    overflow: hidden;
                    word-wrap: break-word;
                }
            </style>
            </head>
            <body>
        ARRIBA;
    $nombre_comercial = $obj->seleccionarNombreComercial($conx, $usuario_conectado);
    echo <<<ENCABEZADO
                <div align="center">
                <span style="color:#000099"><b>LIBRO DE VENTAS A CONSUMIDOR INVALIDADAS</b></span><br /><br />
                <span style="color:#000099"><b>$nombre_comercial</b></span><br />
                <span style="color:black"><b>SERVICIOS HOSPITALARIOS</b></span>
                <br /><br />
                <span><b>MES:</b></span> $mes  - <span><b>AÑO:</b></span> $anho 
                </div>
                <br />
            ENCABEZADO;

    $desde = "$anho-$mes-01";
    $hasta = $obj->obtenerUltimoDia($conx, $desde);

    $mostrarfechadesde = fechanice($desde);
    $mostrarfechahasta = fechanice($hasta);


    $start    = new DateTime($desde);
    $end      = (new DateTime($hasta))->modify('+1 day');
    $interval = new DateInterval('P1D');
    $period   = new DatePeriod($start, $interval, $end);

    echo <<<ENCABEZADO
                <table cellpadding="0" cellspacing="0" class="tablefixedd viewinfo" width="1200">
                    <thead>
                        <tr>
                            <td width="100"><div class="textoazul"><b>FECHA DE EMISION</b></div></td>
                            <td width="50"><div class="textoazul"><b>CLASE DE DOCUMENTO</b></div></td>
                            <td width="50"><div class="textoazul"><b>TIPO DE DOCUMENTO</b></div></td>
                            <td width="50"><div class="textoazul"><b>NUMERO DE RESOLUCIÓN</b></div></td>
                            <td width="50"><div class="textoazul"><b>SERIE DE DOCUMENTO</b></div></td>
                            <td width="50"><div class="textoazul"><b>NUMERO DE CONTROL INTERNO DEL</b></div></td>
                            <td width="50"><div class="textoazul"><b>NUMERO DE CONTROL INTERNO AL</b></div></td>
                            <td width="360"><div class="textoazul"><b>NUMERO DE DOCUMENTO DEL</b></div></td>
                            <td width="360"><div class="textoazul"><b>NUMERO DE DOCUMENTO AL</b></div></td>
                            <td width="50"><div class="textoazul"><b>NUMERO DE MAQUINA REGISTRADORA</b></div></td>

                            <td width="100"><div class="textoazul"><b>VENTAS EXENTAS</b></div></td>
                            <td width="100"><div class="textoazul"><b>VENTAS INTERNAS EXENTAS NO SUJETAS A PROPORCIONALIDAD</b></div></td>
                            <td width="100"><div class="textoazul"><b>VENTAS NO SUJETAS</b></div></td>
                            <td width="100"><div class="textoazul"><b>VENTAS GRAVADAS LOCALES</b></div></td>
                            <td width="100"><div class="textoazul"><b>EXPORTACIONES DENTRO DEL AREA DE C.A</b></div></td>
                            <td width="100"><div class="textoazul"><b>EXPORTACIONES FUERA DEL AREA DE C.A</b></div></td>
                            <td width="100"><div class="textoazul"><b>EXPORTACIONES DE SERVICIO</b></div></td>
                            <td width="100"><div class="textoazul"><b>VENTAS A ZONA FRANCA U DPA (TASA CERO)</b></div></td>
                            <td width="100"><div class="textoazul"><b>VENTAS A CUENTA DE TERCERO NO DOMICILIADO</b></div></td>
                            <td width="100"><div class="textoazul"><b>TOTAL VENTAS</b></div></td>
                            <td width="50"><div class="textoazul"><b>Tipo de Operación (Renta)</b></div></td>
                            <td width="50"><div class="textoazul"><b>Tipo de Ingreso (Renta)</b></div></td>
                            <td width="50"><div class="textoazul"><b>NUMERO DE ANEXO</b></div></td>
                        </tr>
                    </thead>
                    <tbody>
            ENCABEZADO;

    // Inicializa las variables como floats (no strings)
    $global_exenta = 0.0;
    $global_proporcionalidad = 0.0;
    $global_no_sujetas = 0.0;
    $global_gravada = 0.0;
    $global_exportaciones_dentro_ca = 0.0;
    $global_exportaciones_fuera_ca = 0.0;
    $global_exportaciones_servicios = 0.0;
    $global_ventas_zona_franca = 0.0;
    $global_ventas_cuenta_tercero = 0.0;
    $global_total_pagar = 0.0;


    $ambiente = $obj->ObtenerAmbiente($conx, $usuario_conectado);
    if ($ambiente == "0") {
        $ambiente = "00";
    } else {
        $ambiente = "01";
    }

    $consulta = $obj->ObtenerFacturasDteMes2($conx, $desde, $hasta, $usuario_conectado, $ambiente);
    $resconsulta = count($consulta);

    if ($resconsulta < 1) {
        echo "<div align='center'><b>Sin resultados para este criterio</b></div>";
    } else {
        foreach ($consulta as $datos) {
            //$id = $datos['id'];
            $id_factura = $datos['id_factura'];
            $ambiente = $datos['ambiente'];
            $tipo_dte = $datos['tipo_dte'];
            //$numero_control = $datos['numero_control'];
            $primer_codigo = $datos['primer_codigo'];
            $ultimo_codigo = $datos['ultimo_codigo'];
            //$codigo_generacion = $datos['codigo_generacion'];
            //$tipo_modelo = $datos['tipo_modelo'];
            $tipo_operacion = $datos['tipo_operacion'];
            $fecha_emision = $datos['fecha_emision'];
            $fecha = fechanice($fecha_emision);
            //$hora_emision = $datos['hora_emision'];
            $total_exenta = (float)$datos['total_exenta'];
            $proporcionalidad = 0.0; // Valor fijo como float
            $total_no_sujetas = (float)$datos['total_no_gravado'];
            $total_gravada = (float)$datos['total_gravada'];
            $exportaciones_dentro_ca = 0.0;
            $exportaciones_fuera_ca = 0.0;
            $exportaciones_servicios = 0.0;
            $ventas_zona_franca = 0.0;
            $ventas_cuenta_tercero = 0.0;
            $total_pagar = (float)$datos['total_pagar'];
            $total_no_gravado = (float)$datos['total_no_gravado'];
            $tipo_ingreso = 2;
            $numero_anexo = 2;

            // Formatea SOLO para mostrar en la tabla
            $total_exenta_formatted = number_format($total_exenta, 2, '.', '');
            $total_gravada_formatted = number_format($total_gravada, 2, '.', '');
            $total_no_sujetas_formatted = number_format($total_no_sujetas, 2, '.', '');
            $proporcionalidad_formatted = number_format($proporcionalidad, 2, '.', '');
            $exportaciones_dentro_ca_formatted = number_format($exportaciones_dentro_ca, 2, '.', '');
            $exportaciones_fuera_ca_formatted = number_format($exportaciones_fuera_ca, 2, '.', '');
            $exportaciones_servicios_formatted = number_format($exportaciones_servicios, 2, '.', '');
            $ventas_zona_franca_formatted = number_format($ventas_zona_franca, 2, '.', '');
            $ventas_cuenta_tercero_formatted = number_format($ventas_cuenta_tercero, 2, '.', '');
            $total_pagar_formatted = number_format($total_pagar, 2, '.', '');
            $total_no_gravado_formatted = number_format($total_no_gravado, 2, '.', '');

            if ($total_gravada_formatted != "0.00") {
                $tipo_operacion = 1;
            } else if ($total_no_gravado_formatted != "0.00") {
                $tipo_operacion = 2;
            }

            echo <<<ESTOOO
                                    <tr>
                                        <td><div class="establa">$fecha</div></td>
                                        <td><div class="establa">4</div></td>
                                        <td><div class="establa">$tipo_dte</div></td>
                                        <td><div class="establa">N/A</div></td>
                                        <td><div class="establa">N/A</div></td>
                                        <td><div class="establa">N/A</div></td>
                                        <td><div class="establa">N/A</div></td>
                                        <td><div class="textoazul">$primer_codigo</div></td>
                                        <td><div class="textoazul">$ultimo_codigo</div></td>
                                        <td><div class="establa">&nbsp</div></td>
                                        <td><div class="establa">$total_exenta_formatted</div></td>
                                        <td><div class="establa">$proporcionalidad_formatted</div></td>
                                        <td><div class="establa">$total_no_sujetas_formatted</div></td>
                                        <td><div class="establa">$total_gravada_formatted</div></td>
                                        <td><div class="establa">$exportaciones_dentro_ca_formatted</div></td>
                                        <td><div class="establa">$exportaciones_fuera_ca_formatted</div></td>
                                        <td><div class="establa">$exportaciones_servicios_formatted</div></td>
                                        <td><div class="establa">$ventas_zona_franca_formatted</div></td>
                                        <td><div class="establa">$ventas_cuenta_tercero_formatted</div></td>
                                        <td><div class="establa">$total_pagar_formatted</div></td>
                                        <td><div class="establa">$tipo_operacion</div></td>
                                        <td><div class="establa">$tipo_ingreso</div></td>
                                        <td><div class="establa">$numero_anexo</div></td>
                                    </tr>
                                ESTOOO;

            // Suma los valores numéricos (sin number_format)
            $global_exenta += $total_exenta;
            $global_gravada += $total_gravada;
            $global_no_sujetas += $total_no_sujetas;
            $global_proporcionalidad += $proporcionalidad;
            $global_exportaciones_dentro_ca += $exportaciones_dentro_ca;
            $global_exportaciones_fuera_ca += $exportaciones_fuera_ca;
            $global_exportaciones_servicios += $exportaciones_servicios;
            $global_ventas_zona_franca += $ventas_zona_franca;
            $global_ventas_cuenta_tercero += $ventas_cuenta_tercero;
            $global_total_pagar += $total_pagar;
        }
    }

    // Formatea los totales finales
    $global_exenta_formatted = number_format($global_exenta, 2, '.', '');
    $global_gravada_formatted = number_format($global_gravada, 2, '.', '');
    $global_no_sujetas_formatted = number_format($global_no_sujetas, 2, '.', '');
    $global_proporcionalidad_formatted = number_format($global_proporcionalidad, 2, '.', '');
    $global_exportaciones_dentro_ca_formatted = number_format($global_exportaciones_dentro_ca, 2, '.', '');
    $global_exportaciones_fuera_ca_formatted = number_format($global_exportaciones_fuera_ca, 2, '.', '');
    $global_exportaciones_servicios_formatted = number_format($global_exportaciones_servicios, 2, '.', '');
    $global_ventas_zona_franca_formatted = number_format($global_ventas_zona_franca, 2, '.', '');
    $global_ventas_cuenta_tercero_formatted = number_format($global_ventas_cuenta_tercero, 2, '.', '');
    $global_total_pagar_formatted = number_format($global_total_pagar, 2, '.', '');

    echo <<<ESTOOO
                        <tr>
                            <td colspan="10" class="establa"><div><b>TOTAL:</b></div></td>
                            <td><div class="establa">$global_exenta_formatted</div></td>
                            <td><div class="establa">$global_proporcionalidad_formatted</div></td>
                            <td><div class="establa">$global_no_sujetas_formatted</div></td>
                            <td><div class="establa">$global_gravada_formatted</div></td>
                            <td><div class="establa">$global_exportaciones_dentro_ca_formatted</div></td>
                            <td><div class="establa">$global_exportaciones_fuera_ca_formatted</div></td>
                            <td><div class="establa">$global_exportaciones_servicios_formatted</div></td>
                            <td><div class="establa">$global_ventas_zona_franca_formatted</div></td>
                            <td><div class="establa">$global_ventas_cuenta_tercero_formatted</div></td>
                            <td><div class="establa">$global_total_pagar_formatted</div></td>
                            <td><div class="establa">&nbsp</div></td>
                            <td><div class="establa">&nbsp</div></td>
                            <td><div class="establa">&nbsp</div></td>
                        </tr>
                    </tbody>
                </table>
            ESTOOO;

    echo <<<ABAJO
                </body>
                </html>
            ABAJO;
}
