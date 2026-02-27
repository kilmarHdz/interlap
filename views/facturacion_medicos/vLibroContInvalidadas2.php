<?php
// 
session_start();
$usuario_conectado = $_SESSION['vsUser'];
$usuario_seleccionado = $_POST['usuariooculto'];
if ($usuario_seleccionado == '') {
    $usuario_seleccionado = $usuario_conectado;
}
require("../../models/conexion-latin1.php");
require("../../models/facturacion_medicos/mLibros.php");
require("../../controllers/functions.php");
$obj  = new mLibros();
$mes = trim($_POST['mes']);
$anho = trim($_POST['anho']);
$desde = "$anho-$mes-01";
$hasta = $obj->obtenerUltimoDia($conx, $desde);

function quitarGuiones($texto)
{
    return str_replace('-', '', $texto);
}

echo <<<ESTOOO
    <div align="center">
        <form method='post' action='excel_librocontInvalidadas.php?usuariooculto=$usuario_seleccionado' target='_blank'>
            <input type='hidden' name='mes' value='$mes'>
            <input type='hidden' name='anho' value='$anho'>
            <input type='submit' value='Exportar a Excel'>
        </form>
    </div><br />
ESTOOO;
echo <<<ENCABEZADO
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
$global_no_sujetas = 0.0;
$global_gravada = 0.0;
$global_debito_fiscal = 0.0;
$global_ventas_cuenta_tercero = 0.0;
$global_debito_fiscal_ventas_cuenta_tercero = 0.0;
$global_total_pagar = 0.0;
$ambiente = $obj->ObtenerAmbiente($conx, $usuario_seleccionado);
if ($ambiente == "0") {
    $ambiente = "00";
} else {
    $ambiente = "01";
}
$consulta = $obj->ObtenerCreditosDteMes2($conx, $desde, $hasta, $usuario_seleccionado, $ambiente);
$resconsulta = count($consulta);

if ($resconsulta < 1) {
    echo "<div align='center'><b>Sin resultados para este criterio</b></div>";
} else {
    foreach ($consulta as $datos) {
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
        $global_no_sujetas += $total_no_sujetas;
        $global_gravada += $total_gravada;
        $global_debito_fiscal += $debito_fiscal;
        $global_ventas_cuenta_tercero += $ventas_cuenta_tercero;
        $global_debito_fiscal_ventas_cuenta_tercero += $debito_fiscal_ventas_cuenta_tercero;
        $global_total_pagar += $total_pagar;
    }
}
echo <<<ESTOOO
</tbody>
</table><br /><br />
ESTOOO;
exit();
