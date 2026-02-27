<?php
// 
session_start();

require("../../models/conexion-latin1.php");
require("../../models/facturacion_medicos/mLibros.php");
require('../../controllers/functions.php');
$obj = new mLibros();
$usuario_conectado = $_SESSION['vsUser'];
$usuario_seleccionado = $_GET['usuariooculto'];
if ($usuario_seleccionado == '') {
    $usuario_seleccionado = $usuario_conectado;
}
if (array_key_exists('mes', $_POST) && $_POST['mes'] != "" && array_key_exists('anho', $_POST) && $_POST['anho'] != "") {
    $mes = trim($_POST['mes']);
    $anho = trim($_POST['anho']);

    header("Content-type: application/vnd.ms-excel");
    header("Content-Disposition: attachment; filename=VENTAS_CONTRIBUYENTES_MEDICOS_" . $mes . "_" . $anho . ".xls");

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
    $nombre_comercial = $obj->seleccionarNombreComercial($conx, $usuario_seleccionado);
    echo <<<ENCABEZADO
                <div align="center">
                    <span style="color:#000099"><b>LIBRO DE VENTAS A CONTRIBUYENTES</b></span><br /><br />
                    <span style="color:#000099"><b>$nombre_comercial</b></span><br />
                    <span style="color:black"><b>SERVICIOS HOSPITALARIOS</b></span><br /><br />
                    <span><b>MES:</b></span> $mes  - <span><b>AÑO:</b></span> $anho 
                </div><br />
        ENCABEZADO;

    $desde = "$anho-$mes-01";
    $hasta = $obj->obtenerUltimoDia($conx, $desde);

    function quitarGuiones($texto)
    {
        return str_replace('-', '', $texto);
    }

    echo <<<ENCABEZADO
                    <table cellpadding="0" cellspacing="0" class="tablefixedd viewinfo" width="1300">
                        <thead>
                            <tr>
                                <td width="100"><div align="center" class="textoazul"><b>FECHA DE EMISION</b></div></td>
                                <td width="50"><div align="center" class="textoazul"><b>CLASE DE DOCUMENTO</b></div></td>
                                <td width="50"><div align="center" class="textoazul"><b>TIPO DE DOCUMENTO</b></div></td>
                                <td width="300"><div align="center" class="textoazul"><b>NUMERO DE RESOLUCION</b></div></td>
                                <td width="400"><div align="center" class="textoazul"><b>NUMERO DE SERIE DE DOCUMENTO</b></div></td>
                                <td width="380"><div align="center" class="textoazul"><b>NUMERO DE DOCUMENTO</b></div></td>
                                <td width="50"><div align="center" class="textoazul"><b>NUMERO DE CONTROL INTERNO</b></div></td>
                                <td width="180"><div align="center" class="textoazul"><b>NIT</b></div></td>
                                <td width="250"><div align="center" class="textoazul"><b>NOMBRE RAZON SOCIAL O DENOMINACION</b></div></td>
                                <td width="100"><div align="center" class="textoazul"><b>VENTAS EXENTAS</b></div></td>
                                <td width="100"><div align="center" class="textoazul"><b>VENTAS NO SUJETAS</b></div></td>
                                <td width="100"><div align="center" class="textoazul"><b>VENTAS GRAVADAS LOCALES</b></div></td>
                                <td width="100"><div align="center" class="textoazul"><b>DEBITO FISCAL</b></div></td>
                                <td width="100"><div align="center" class="textoazul"><b>VENTAS A CUENTA DE TERCEROS NO DOMICILIADOS</b></div></td>
                                <td width="100"><div align="center" class="textoazul"><b>DEBITO FISCAL POR VENTAS A CUENTAS A TERCEROS</b></div></td>
                                <td width="100"><div align="center" class="textoazul"><b>TOTAL VENTAS</b></div></td>
                                <td width="100"><div align="center" class="textoazul"><b>DUI DEL CLIENTE</b></div></td>
                                <td width="100"><div align="center" class="textoazul"><b>Tipo de Operacion (Renta)</b></div></td>
                                <td width="100"><div align="center" class="textoazul"><b>Tipo de Ingreso (Renta)</b></div></td>
                                <td width="100"><div align="center" class="textoazul"><b>Numero de anexo</b></div></td>
                            </tr>
                        </thead>
                        <tbody>
                ENCABEZADO;
    $ambiente = $obj->ObtenerAmbiente($conx, $usuario_seleccionado);
    if ($ambiente == "0") {
        $ambiente = "00";
    } else {
        $ambiente = "01";
    }
    $consulta = $obj->ObtenerCreditosDteMes($conx, $desde, $hasta, $usuario_seleccionado, $ambiente);
    $resconsulta = count($consulta);

    if ($resconsulta < 1) {
        echo "<div align='center'><b>Sin resultados para este criterio</b></div>";
    } else {
        // Inicializa las variables como floats (no strings)
        $global_exenta = 0.0;
        $global_no_sujetas = 0.0;
        $global_gravada = 0.0;
        $global_debito_fiscal = 0.0;
        $global_ventas_cuenta_tercero = 0.0;
        $global_debito_fiscal_ventas_cuenta_tercero = 0.0;
        $global_total_pagar = 0.0;

        foreach ($consulta as $datos) {
            $id = $datos['id'];
            $id_factura = $datos['id_factura'];
            $ambiente = $datos['ambiente'];
            $tipo_dte = $datos['tipo_dte'];
            $numero_control = quitarGuiones($datos['numero_control']);
            $sello_recibido = $datos['sello_recibido'];
            $codigo_generacion = quitarGuiones($datos['codigo_generacion']);
            $num_documento = strval($datos['num_documento']);
            $nombre_cliente = $datos['nombre'];
            $tipo_modelo = $datos['tipo_modelo'];
            $tipo_operacion = $datos['tipo_operacion'];
            $fecha_emision = $datos['fecha_emision'];
            $fecha = fechanice($fecha_emision);
            $hora_emision = $datos['hora_emision'];
            $total_exenta = (float)$datos['total_exenta'];
            $total_no_sujetas = (float)$datos['total_no_gravado'];
            $total_gravada = (float)$datos['total_gravada'];
            $debito_fiscal = (float)$datos['total_iva'];
            $ventas_cuenta_tercero = 0.0;
            $debito_fiscal_ventas_cuenta_tercero = 0.0;
            $total_pagar = (float)$datos['total_pagar'];
            $total_no_gravado = (float)$datos['total_no_gravado'];
            $tipo_ingreso = 2;
            $numero_anexo = 1;

            // Formatea SOLO para mostrar en la tabla
            $total_exenta_formatted = number_format($total_exenta, 2, '.', '');
            $total_no_sujetas_formatted = number_format($total_no_sujetas, 2, '.', '');
            $total_gravada_formatted = number_format($total_gravada, 2, '.', '');
            $debito_fiscal_formatted = number_format($debito_fiscal, 2, '.', '');
            $ventas_cuenta_tercero_formatted = number_format($ventas_cuenta_tercero, 2, '.', '');
            $debito_fiscal_ventas_cuenta_tercero_formatted = number_format($debito_fiscal_ventas_cuenta_tercero, 2, '.', '');
            $total_pagar_formatted = number_format($total_pagar, 2, '.', '');

            if ($total_gravada_formatted != "0.00") {
                $tipo_operacion = 1;
            } else if ($total_no_gravado_formatted != "0.00") {
                $tipo_operacion = 2;
            }

            if (strlen($num_documento) == 9) {
                $dui = $num_documento;
                $nit = "&nbsp";
            } else {
                $dui = "&nbsp";
                $nit = $num_documento;
            }

            echo <<<ESTOOO
                <tr>
                    <td><div class="textoazul">$fecha</div></td>
                    <td><div class="textoazul">4</div></td>
                    <td><div class="textoazul">$tipo_dte</div></td>
                    <td><div class="textoazul">$numero_control</div></td>
                    <td><div class="textoazul">$sello_recibido</div></td>
                    <td><div class="textoazul">$codigo_generacion</div></td>
                    <td><div class="textoazul">&nbsp</div></td>
                    <td><div class="textoazul" style="mso-number-format:'\@';">$nit</div></td>
                    <td><div class="textoazul">$nombre_cliente</div></td>
                    <td><div class="textoazul">$total_exenta_formatted</div></td>
                    <td><div class="textoazul">$total_no_sujetas_formatted</div></td>
                    <td><div class="textoazul">$total_gravada_formatted</div></td>
                    <td><div class="textoazul">$debito_fiscal_formatted</div></td>
                    <td><div class="textoazul">$ventas_cuenta_tercero_formatted</div></td>
                    <td><div class="textoazul">$debito_fiscal_ventas_cuenta_tercero_formatted</div></td>
                    <td><div class="textoazul">$total_pagar_formatted</div></td>
                    <td><div class="textoazul" style="mso-number-format:'\@';">$dui</div></td>
                    <td><div class="textoazul">$tipo_operacion</div></td>
                    <td><div class="textoazul">$tipo_ingreso</div></td>
                    <td><div class="textoazul">$numero_anexo</div></td>
                </tr>
            ESTOOO;

            // Suma los valores numéricos (sin number_format)
            $global_exenta += $total_exenta;
            $global_no_sujetas += $total_no_sujetas;
            $global_gravada += $total_gravada;
            $global_debito_fiscal += $debito_fiscal;
            $global_ventas_cuenta_tercero += $ventas_cuenta_tercero;
            $global_debito_fiscal_ventas_cuenta_tercero += $debito_fiscal_ventas_cuenta_tercero;
            $global_total_pagar += $total_pagar;
        }
    }

    // Formatea los totales finales
    $global_exenta_formatted = number_format($global_exenta, 2, '.', '');
    $global_no_sujetas_formatted = number_format($global_no_sujetas, 2, '.', '');
    $global_gravada_formatted = number_format($global_gravada, 2, '.', '');
    $global_debito_fiscal_formatted = number_format($global_debito_fiscal, 2, '.', '');
    $global_ventas_cuenta_tercero_formatted = number_format($global_ventas_cuenta_tercero, 2, '.', '');
    $global_debito_fiscal_ventas_cuenta_tercero_formatted = number_format($global_debito_fiscal_ventas_cuenta_tercero, 2, '.', '');
    $global_total_pagar_formatted = number_format($global_total_pagar, 2, '.', '');

    echo <<<ESTOOO
                <tr>
                    <td colspan="9"><div class="textoazul">TOTAL:</div></td>
                    <td><div class="textoazul">$global_exenta_formatted</div></td>
                    <td><div class="textoazul">$global_no_sujetas_formatted</div></td>
                    <td><div class="textoazul">$global_gravada_formatted</div></td>
                    <td><div class="textoazul">$global_debito_fiscal_formatted</div></td>
                    <td><div class="textoazul">$global_ventas_cuenta_tercero_formatted</div></td>
                    <td><div class="textoazul">$global_debito_fiscal_ventas_cuenta_tercero_formatted</div></td>
                    <td><div class="textoazul">$global_total_pagar_formatted</div></td>
                    <td><div class="textoazul">&nbsp</div></td>
                    <td><div class="textoazul">&nbsp</div></td>
                    <td><div class="textoazul">&nbsp</div></td>
                    <td><div class="textoazul">&nbsp</div></td>
                </tr>
            </tbody>
        </table><br /><br />
    ESTOOO;

    $consulta2 = $obj->ObtenerNotasCreditosDteMes($conx, $desde, $hasta, $usuario_seleccionado, $ambiente);
    $resconsulta2 = count($consulta2);

    if ($resconsulta2 < 1) {
        echo "<div align='center'><b>Sin resultados para este criterio de Notas de Crédito.</b></div>";
    } else {
        echo <<<ENCABEZADO
            <table cellpadding="0" cellspacing="0" id='estatabla' class='table table-bordered table-hover'>
                <thead>
                    <tr>
                        <td colspan="20"><div align="center" class="textoazul"><b>NOTAS DE CRÉDITO</b></div></td>
                    </tr>
                    <tr>
                        <td><div align="center" class="textoazul"><b>FECHA DE EMISION</b></div></td>
                        <td><div align="center" class="textoazul"><b>CLASE DE DOCUMENTO</b></div></td>
                        <td><div align="center" class="textoazul"><b>TIPO DE DOCUMENTO</b></div></td>
                        <td><div align="center" class="textoazul"><b>NUMERO DE RESOLUCION</b></div></td>
                        <td><div align="center" class="textoazul"><b>NUMERO DE SERIE DE DOCUMENTO</b></div></td>
                        <td><div align="center" class="textoazul"><b>NUMERO DE DOCUMENTO</b></div></td>
                        <td><div align="center" class="textoazul"><b>NUMERO DE CONTROL INTERNO</b></div></td>
                        <td><div align="center" class="textoazul"><b>NIT</b></div></td>
                        <td><div align="center" class="textoazul"><b>NOMBRE RAZON SOCIAL O DENOMINACION</b></div></td>
                        <td><div align="center" class="textoazul"><b>VENTAS EXENTAS</b></div></td>
                        <td><div align="center" class="textoazul"><b>VENTAS NO SUJETAS</b></div></td>
                        <td><div align="center" class="textoazul"><b>VENTAS GRAVADAS LOCALES</b></div></td>
                        <td><div align="center" class="textoazul"><b>DEBITO FISCAL</b></div></td>
                        <td><div align="center" class="textoazul"><b>VENTAS A CUENTA DE TERCEROS NO DOMICILIADOS</b></div></td>
                        <td><div align="center" class="textoazul"><b>DEBITO FISCAL POR VENTAS A CUENTAS A TERCEROS</b></div></td>
                        <td><div align="center" class="textoazul"><b>TOTAL VENTAS</b></div></td>
                        <td><div align="center" class="textoazul"><b>DUI DEL CLIENTE</b></div></td>
                        <td><div align="center" class="textoazul"><b>Tipo de Operacion (Renta)</b></div></td>
                        <td><div align="center" class="textoazul"><b>Tipo de Ingreso (Renta)</b></div></td>
                        <td><div align="center" class="textoazul"><b>Numero de anexo</b></div></td>
                    </tr>
                </thead>
                <tbody>
        ENCABEZADO;

        // Inicializa las variables como floats (no strings)
        $global_exenta = 0.0;
        $global_no_sujetas = 0.0;
        $global_gravada = 0.0;
        $global_debito_fiscal = 0.0;
        $global_ventas_cuenta_tercero = 0.0;
        $global_debito_fiscal_ventas_cuenta_tercero = 0.0;
        $global_total_pagar = 0.0;

        foreach ($consulta2 as $datos) {
            $id = $datos['id'];
            $id_factura = $datos['id_factura'];
            $ambiente = $datos['ambiente'];
            $tipo_dte = $datos['tipo_dte'];
            $numero_control = quitarGuiones($datos['numero_control']);
            $sello_recibido = $datos['sello_recibido'];
            $codigo_generacion = quitarGuiones($datos['codigo_generacion']);
            $num_documento = $datos['num_documento'];
            $nombre_cliente = $datos['nombre'];
            $tipo_modelo = $datos['tipo_modelo'];
            $tipo_operacion = $datos['tipo_operacion'];
            $fecha_emision = $datos['fecha_emision'];
            $fecha = fechanice($fecha_emision);
            $hora_emision = $datos['hora_emision'];
            $total_exenta = (float)$datos['total_exenta'];
            $total_no_sujetas = (float)$datos['total_no_gravado'];
            $total_gravada = (float)$datos['total_gravada'];
            $debito_fiscal = (float)$datos['total_iva'];
            $ventas_cuenta_tercero = 0.0;
            $debito_fiscal_ventas_cuenta_tercero = 0.0;
            $total_pagar = (float)$datos['total_pagar'];
            $total_no_gravado = (float)$datos['total_no_gravado'];
            $tipo_ingreso = 2;
            $numero_anexo = 1;

            // Formatea SOLO para mostrar en la tabla
            $total_exenta_formatted = number_format($total_exenta, 2, '.', '');
            $total_no_sujetas_formatted = number_format($total_no_sujetas, 2, '.', '');
            $total_gravada_formatted = number_format($total_gravada, 2, '.', '');
            $debito_fiscal_formatted = number_format($debito_fiscal, 2, '.', '');
            $ventas_cuenta_tercero_formatted = number_format($ventas_cuenta_tercero, 2, '.', '');
            $debito_fiscal_ventas_cuenta_tercero_formatted = number_format($debito_fiscal_ventas_cuenta_tercero, 2, '.', '');
            $total_pagar_formatted = number_format($total_pagar, 2, '.', '');

            if ($total_gravada_formatted != "0.00") {
                $tipo_operacion = 1;
            } else if ($total_no_gravado_formatted != "0.00") {
                $tipo_operacion = 2;
            }

            if (strlen($num_documento) == 9) {
                $dui = $num_documento;
                $nit = "";
            } else {
                $dui = "";
                $nit = $num_documento;
            }

            echo <<<ESTOOO
                <tr>
                    <td><div class="textoazul">$fecha</div></td>
                    <td><div class="textoazul">4</div></td>
                    <td><div class="textoazul">$tipo_dte</div></td>
                    <td><div class="textoazul">$numero_control</div></td>
                    <td><div class="textoazul">$sello_recibido</div></td>
                    <td><div class="textoazul">$codigo_generacion</div></td>
                    <td><div class="textoazul"></div></td>
                    <td><div class="textoazul">$nit</div></td>
                    <td><div class="textoazul">$nombre_cliente</div></td>
                    <td><div class="textoazul">$total_exenta_formatted</div></td>
                    <td><div class="textoazul">$total_no_sujetas_formatted</div></td>
                    <td><div class="textoazul">$total_gravada_formatted</div></td>
                    <td><div class="textoazul">$debito_fiscal_formatted</div></td>
                    <td><div class="textoazul">$ventas_cuenta_tercero_formatted</div></td>
                    <td><div class="textoazul">$debito_fiscal_ventas_cuenta_tercero_formatted</div></td>
                    <td><div class="textoazul">$total_pagar_formatted</div></td>
                    <td><div class="textoazul">$dui</div></td>
                    <td><div class="textoazul">$tipo_operacion</div></td>
                    <td><div class="textoazul">$tipo_ingreso</div></td>
                    <td><div class="textoazul">$numero_anexo</div></td>
                </tr>
            ESTOOO;

            // Suma los valores numéricos (sin number_format)
            $global_exenta += $total_exenta;
            $global_no_sujetas += $total_no_sujetas;
            $global_gravada += $total_gravada;
            $global_debito_fiscal += $debito_fiscal;
            $global_ventas_cuenta_tercero += $ventas_cuenta_tercero;
            $global_debito_fiscal_ventas_cuenta_tercero += $debito_fiscal_ventas_cuenta_tercero;
            $global_total_pagar += $total_pagar;
        }

        // Formatea los totales finales
        $global_exenta_formatted = number_format($global_exenta, 2, '.', '');
        $global_no_sujetas_formatted = number_format($global_no_sujetas, 2, '.', '');
        $global_gravada_formatted = number_format($global_gravada, 2, '.', '');
        $global_debito_fiscal_formatted = number_format($global_debito_fiscal, 2, '.', '');
        $global_ventas_cuenta_tercero_formatted = number_format($global_ventas_cuenta_tercero, 2, '.', '');
        $global_debito_fiscal_ventas_cuenta_tercero_formatted = number_format($global_debito_fiscal_ventas_cuenta_tercero, 2, '.', '');
        $global_total_pagar_formatted = number_format($global_total_pagar, 2, '.', '');

        echo <<<ESTOOO
                    <tr>
                        <td colspan="9"><div class="textoazul">TOTAL:</div></td>
                        <td><div class="textoazul">$global_exenta_formatted</div></td>
                        <td><div class="textoazul">$global_no_sujetas_formatted</div></td>
                        <td><div class="textoazul">$global_gravada_formatted</div></td>
                        <td><div class="textoazul">$global_debito_fiscal_formatted</div></td>
                        <td><div class="textoazul">$global_ventas_cuenta_tercero_formatted</div></td>
                        <td><div class="textoazul">$global_debito_fiscal_ventas_cuenta_tercero_formatted</div></td>
                        <td><div class="textoazul">$global_total_pagar_formatted</div></td>
                        <td><div class="textoazul"></div></td>
                        <td><div class="textoazul"></div></td>
                        <td><div class="textoazul"></div></td>
                        <td><div class="textoazul"></div></td>
                    </tr>
                </tbody>
            </table><br /><br />
        ESTOOO;
    }

    $consulta3 = $obj->ObtenerNotasDebitosDteMes($conx, $desde, $hasta, $usuario_seleccionado, $ambiente);
    $resconsulta3 = count($consulta3);

    if ($resconsulta3 < 1) {
        echo "<div align='center'><b>Sin resultados para este criterio de Notas de Débito.</b></div>";
    } else {
        echo <<<ENCABEZADO
            <table cellpadding="0" cellspacing="0" id='estatabla' class='table table-bordered table-hover'>
                <thead>
                    <tr>
                        <td colspan="20"><div align="center" class="textoazul"><b>NOTAS DE DÉBITO</b></div></td>
                    </tr>
                    <tr>
                        <td><div align="center" class="textoazul"><b>FECHA DE EMISION</b></div></td>
                        <td><div align="center" class="textoazul"><b>CLASE DE DOCUMENTO</b></div></td>
                        <td><div align="center" class="textoazul"><b>TIPO DE DOCUMENTO</b></div></td>
                        <td><div align="center" class="textoazul"><b>NUMERO DE RESOLUCION</b></div></td>
                        <td><div align="center" class="textoazul"><b>NUMERO DE SERIE DE DOCUMENTO</b></div></td>
                        <td><div align="center" class="textoazul"><b>NUMERO DE DOCUMENTO</b></div></td>
                        <td><div align="center" class="textoazul"><b>NUMERO DE CONTROL INTERNO</b></div></td>
                        <td><div align="center" class="textoazul"><b>NIT</b></div></td>
                        <td><div align="center" class="textoazul"><b>NOMBRE RAZON SOCIAL O DENOMINACION</b></div></td>
                        <td><div align="center" class="textoazul"><b>VENTAS EXENTAS</b></div></td>
                        <td><div align="center" class="textoazul"><b>VENTAS NO SUJETAS</b></div></td>
                        <td><div align="center" class="textoazul"><b>VENTAS GRAVADAS LOCALES</b></div></td>
                        <td><div align="center" class="textoazul"><b>DEBITO FISCAL</b></div></td>
                        <td><div align="center" class="textoazul"><b>VENTAS A CUENTA DE TERCEROS NO DOMICILIADOS</b></div></td>
                        <td><div align="center" class="textoazul"><b>DEBITO FISCAL POR VENTAS A CUENTAS A TERCEROS</b></div></td>
                        <td><div align="center" class="textoazul"><b>TOTAL VENTAS</b></div></td>
                        <td><div align="center" class="textoazul"><b>DUI DEL CLIENTE</b></div></td>
                        <td><div align="center" class="textoazul"><b>Tipo de Operacion (Renta)</b></div></td>
                        <td><div align="center" class="textoazul"><b>Tipo de Ingreso (Renta)</b></div></td>
                        <td><div align="center" class="textoazul"><b>Numero de anexo</b></div></td>
                    </tr>
                </thead>
                <tbody>
        ENCABEZADO;

        // Inicializa las variables como floats (no strings)
        $global_exenta = 0.0;
        $global_no_sujetas = 0.0;
        $global_gravada = 0.0;
        $global_debito_fiscal = 0.0;
        $global_ventas_cuenta_tercero = 0.0;
        $global_debito_fiscal_ventas_cuenta_tercero = 0.0;
        $global_total_pagar = 0.0;

        foreach ($consulta3 as $datos) {
            $id = $datos['id'];
            $id_factura = $datos['id_factura'];
            $ambiente = $datos['ambiente'];
            $tipo_dte = $datos['tipo_dte'];
            $numero_control = quitarGuiones($datos['numero_control']);
            $sello_recibido = $datos['sello_recibido'];
            $codigo_generacion = quitarGuiones($datos['codigo_generacion']);
            $num_documento = $datos['num_documento'];
            $nombre_cliente = $datos['nombre'];
            $tipo_modelo = $datos['tipo_modelo'];
            $tipo_operacion = $datos['tipo_operacion'];
            $fecha_emision = $datos['fecha_emision'];
            $fecha = fechanice($fecha_emision);
            $hora_emision = $datos['hora_emision'];
            $total_exenta = (float)$datos['total_exenta'];
            $total_no_sujetas = (float)$datos['total_no_gravado'];
            $total_gravada = (float)$datos['total_gravada'];
            $debito_fiscal = (float)$datos['total_iva'];
            $ventas_cuenta_tercero = 0.0;
            $debito_fiscal_ventas_cuenta_tercero = 0.0;
            $total_pagar = (float)$datos['total_pagar'];
            $total_no_gravado = (float)$datos['total_no_gravado'];
            $tipo_ingreso = 2;
            $numero_anexo = 1;

            // Formatea SOLO para mostrar en la tabla
            $total_exenta_formatted = number_format($total_exenta, 2, '.', '');
            $total_no_sujetas_formatted = number_format($total_no_sujetas, 2, '.', '');
            $total_gravada_formatted = number_format($total_gravada, 2, '.', '');
            $debito_fiscal_formatted = number_format($debito_fiscal, 2, '.', '');
            $ventas_cuenta_tercero_formatted = number_format($ventas_cuenta_tercero, 2, '.', '');
            $debito_fiscal_ventas_cuenta_tercero_formatted = number_format($debito_fiscal_ventas_cuenta_tercero, 2, '.', '');
            $total_pagar_formatted = number_format($total_pagar, 2, '.', '');

            if ($total_gravada_formatted != "0.00") {
                $tipo_operacion = 1;
            } else if ($total_no_gravado_formatted != "0.00") {
                $tipo_operacion = 2;
            }

            if (strlen($num_documento) == 9) {
                $dui = $num_documento;
                $nit = "";
            } else {
                $dui = "";
                $nit = $num_documento;
            }

            echo <<<ESTOOO
                <tr>
                    <td><div class="textoazul">$fecha</div></td>
                    <td><div class="textoazul">4</div></td>
                    <td><div class="textoazul">$tipo_dte</div></td>
                    <td><div class="textoazul">$numero_control</div></td>
                    <td><div class="textoazul">$sello_recibido</div></td>
                    <td><div class="textoazul">$codigo_generacion</div></td>
                    <td><div class="textoazul"></div></td>
                    <td><div class="textoazul">$nit</div></td>
                    <td><div class="textoazul">$nombre_cliente</div></td>
                    <td><div class="textoazul">$total_exenta_formatted</div></td>
                    <td><div class="textoazul">$total_no_sujetas_formatted</div></td>
                    <td><div class="textoazul">$total_gravada_formatted</div></td>
                    <td><div class="textoazul">$debito_fiscal_formatted</div></td>
                    <td><div class="textoazul">$ventas_cuenta_tercero_formatted</div></td>
                    <td><div class="textoazul">$debito_fiscal_ventas_cuenta_tercero_formatted</div></td>
                    <td><div class="textoazul">$total_pagar_formatted</div></td>
                    <td><div class="textoazul">$dui</div></td>
                    <td><div class="textoazul">$tipo_operacion</div></td>
                    <td><div class="textoazul">$tipo_ingreso</div></td>
                    <td><div class="textoazul">$numero_anexo</div></td>
                </tr>
            ESTOOO;

            // Suma los valores numéricos (sin number_format)
            $global_exenta += $total_exenta;
            $global_no_sujetas += $total_no_sujetas;
            $global_gravada += $total_gravada;
            $global_debito_fiscal += $debito_fiscal;
            $global_ventas_cuenta_tercero += $ventas_cuenta_tercero;
            $global_debito_fiscal_ventas_cuenta_tercero += $debito_fiscal_ventas_cuenta_tercero;
            $global_total_pagar += $total_pagar;
        }

        // Formatea los totales finales
        $global_exenta_formatted = number_format($global_exenta, 2, '.', '');
        $global_no_sujetas_formatted = number_format($global_no_sujetas, 2, '.', '');
        $global_gravada_formatted = number_format($global_gravada, 2, '.', '');
        $global_debito_fiscal_formatted = number_format($global_debito_fiscal, 2, '.', '');
        $global_ventas_cuenta_tercero_formatted = number_format($global_ventas_cuenta_tercero, 2, '.', '');
        $global_debito_fiscal_ventas_cuenta_tercero_formatted = number_format($global_debito_fiscal_ventas_cuenta_tercero, 2, '.', '');
        $global_total_pagar_formatted = number_format($global_total_pagar, 2, '.', '');

        echo <<<ESTOOO
                    <tr>
                        <td colspan="9"><div class="textoazul">TOTAL:</div></td>
                        <td><div class="textoazul">$global_exenta_formatted</div></td>
                        <td><div class="textoazul">$global_no_sujetas_formatted</div></td>
                        <td><div class="textoazul">$global_gravada_formatted</div></td>
                        <td><div class="textoazul">$global_debito_fiscal_formatted</div></td>
                        <td><div class="textoazul">$global_ventas_cuenta_tercero_formatted</div></td>
                        <td><div class="textoazul">$global_debito_fiscal_ventas_cuenta_tercero_formatted</div></td>
                        <td><div class="textoazul">$global_total_pagar_formatted</div></td>
                        <td><div class="textoazul"></div></td>
                        <td><div class="textoazul"></div></td>
                        <td><div class="textoazul"></div></td>
                        <td><div class="textoazul"></div></td>
                    </tr>
                </tbody>
            </table>
        ESTOOO;
    }

    echo <<<ABAJO
            </body>
            </html>
        ABAJO;
}
