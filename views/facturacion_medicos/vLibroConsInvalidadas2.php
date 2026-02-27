<?php
// 
session_start();
$usuario_conectado = $_SESSION['vsUser'];
$usuario_seleccionado = $_POST['usuariooculto'];
if ($usuario_seleccionado == '') {
    $usuario_seleccionado = $usuario_conectado;
}
set_time_limit(0);
require("../../models/conexion-latin1.php");
require("../../models/facturacion_medicos/mLibros.php");
require("../../controllers/functions.php");
$obj = new mLibros();
if (array_key_exists('mes', $_POST)) {
    $mes = trim($_POST['mes']);
    $anho = trim($_POST['anho']);
    $desde = "$anho-$mes-01";
    $hasta = $obj->obtenerUltimoDia($conx, $desde);

    $mostrarfechadesde = fechanice($desde);
    $mostrarfechahasta = fechanice($hasta);

    $start    = new DateTime($desde);
    $end      = (new DateTime($hasta))->modify('+1 day');
    $interval = new DateInterval('P1D');
    $period   = new DatePeriod($start, $interval, $end);
    echo <<<ENCABEZADO
        <div align="center" style='display:flex; gap:20px; justify-content:center;'>
            <form method='post' action='excel_libroconsInvalidadas2.php?usuariooculto=$usuario_seleccionado' target='_blank'>
                <input type='hidden' name='mes' value='$mes'>
                <input type='hidden' name='anho' value='$anho'>
                <input type='submit' value='Exportar a Excel'>
            </form>
        </div><br />

        <table cellpadding="0" cellspacing="0" id='estatabla' class='table table-bordered table-hover'>
            <thead>
                <tr>
                    <td width="100"><div align="center" class="textoazul"><b>NUMERO DE RESOLUCIÓN</b></div></td>
                    <td width="50"><div align="center" class="textoazul"><b>CLASE DE DOCUMENTO</b></div></td>
                    <td width="50"><div align="center" class="textoazul"><b>DESDE(PREIMPRESO)</b></div></td>
                    <td width="300"><div align="center" class="textoazul"><b>HASTA(PREIMPRESO)</b></div></td>
                    <td width="400"><div align="center" class="textoazul"><b>TIPO DE DOCUMENTO</b></div></td>
                    <td width="380"><div align="center" class="textoazul"><b>TIPO DE DETALLE</b></div></td>
                    <td width="50"><div align="center" class="textoazul"><b>SERIE</b></div></td>
                    <td width="180"><div align="center" class="textoazul"><b>DESDE</b></div></td>
                    <td width="250"><div align="center" class="textoazul"><b>HASTA</b></div></td>
                    <td width="100"><div align="center" class="textoazul"><b>CODIGO DE GENERACIÓN</b></div></td>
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

    $ambiente = $obj->ObtenerAmbiente($conx, $usuario_seleccionado);
    if ($ambiente == "0") {
        $ambiente = "00";
    } else {
        $ambiente = "01";
    }

    $consulta = $obj->ObtenerFacturasDteMesIndividuales2($conx, $desde, $hasta, $usuario_seleccionado, $ambiente);
    $resconsulta = count($consulta);

    if ($resconsulta < 1) {
        echo "<div align='center'><b>Sin resultados para este criterio</b></div>";
    } else {
        foreach ($consulta as $datos) {
            //$id = $datos['id'];
            $id_factura = $datos['id_factura'];
            $ambiente = $datos['ambiente'];
            $tipo_dte = $datos['tipo_dte'];
            $numero_control = $datos['numero_control'];
            $sello_recibido = $datos['sello_recibido'];
            // $primer_codigo = $datos['primer_codigo'];
            // $ultimo_codigo = $datos['ultimo_codigo'];
            $codigo_generacion = $datos['codigo_generacion'];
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
                    <td><div class="textoazul">$numero_control</div></td>
                    <td><div class="textoazul">4</div></td>
                    <td><div class="textoazul">0</div></td>
                    <td><div class="textoazul">0</div></td>
                    <td><div class="textoazul">01</div></td>
                    <td><div class="textoazul">D</div></td>
                    <td><div class="textoazul">$sello_recibido</div></td>
                    <td><div class="textoazul">0</div></td>
                    <td><div class="textoazul">0</div></td>
                    <td><div class="textoazul">$codigo_generacion</div></td>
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
    echo <<<ESTOOO
            </tbody>
        </table>
    ESTOOO;

    exit();
}
