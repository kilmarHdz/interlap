<?php
session_start();
$usuario_conectado = $_SESSION['vsUser'];
require('../../models/conexion-latin1.php');
require('../../models/facturacion_medicos/mFacturacionMedicos.php');
require('functions_fact_electronica.php');
$obj = new mFacturacionMedicos();
//--------------------------------------------------------------------//
//Obtener ID de factura
$id = $_GET['idfactura'];
$tipoDte = "03";
//--------------------------------------------------------------------//
//Funcion UUID de factura
$uuid = generarUUIDConGuiones();
$uuid = strtoupper($uuid);
//--------------------------------------------------------------------//
//Funcion para crear numero control de factura
//--------------------------------------------------------------------------------------------//
$anio_actual_inicio = date("Y") . '-01-01';
$anio_actual_fin = date("Y") . '-12-31';
$anio_actual = (int) date("Y");
$num_control_a_asignar = null;
$codigo_factura = null;
$anio_inicio_correlativo = 2026;
if ($anio_actual >= $anio_inicio_correlativo) {

    $anio_actual_inicio = $anio_actual . '-01-01';
    $anio_actual_fin    = $anio_actual . '-12-31';

    $query_num_control = "
        SELECT num_control
        FROM facturacion_medicos
        WHERE fechaimpresion BETWEEN ? AND ? AND usuario = ?
        ORDER BY num_control DESC
        LIMIT 1
    ";

    $stmt_num_control = $conx->prepare($query_num_control);
    $stmt_num_control->bind_param("sss", $anio_actual_inicio, $anio_actual_fin, $usuario_conectado);
    $stmt_num_control->execute();

    $resultado_num_control = $stmt_num_control->get_result();

    $ultimo_valor = 0;
    if ($resultado_num_control->num_rows > 0) {
        $fila = $resultado_num_control->fetch_assoc();
        $ultimo_valor = (int) $fila['num_control'];
    }

    $stmt_num_control->close();

    $num_control_a_asignar = $ultimo_valor + 1;

    $codigo_factura = generarCodigoFactura($tipoDte, $num_control_a_asignar);
} else {
    $codigo_factura = generarCodigoFactura($tipoDte, $id);
}
//--------------------------------------------------------------------------------------------//
//--------------------------------------------------------------------//
//Obtener los datos de la factura segun id
$resultado = $obj->seleccionarFacturaPorID($conx, $id);
$cliente = $resultado['cliente']; //id de cliente
$tipocliente = $resultado['tipocliente']; //np o p
$paciente = $resultado['paciente']; //nombre del paciente
$pid = $resultado['pid']; //id del paciente
$tipofactura = $resultado['tipofactura']; //tipo de factura
$tipopago = $resultado['tipopago']; //tipo de pago
$descuento = $resultado['descuento']; //descuento
$fecha = $resultado['fechaimpresion']; //fecha de factura
$retencion = $resultado['retencion']; //retencion
$usuario = $resultado['usuario']; //usuario que creo la factura
//--------------------------------------------------------------------//
//Validamos cliente o paciente
if ($tipocliente == "" && $cliente == 0) { //es paciente
    $mostrarcliente = $paciente; //paciente es la variable que guarda el nombre del paciente
} else { //es cliente
    $mostrarcliente = $obj->seleccionarCliente($conx, $cliente);
}
//--------------------------------------------------------------------//
//Calcular monto de factura
$monto_total = null;
$monto_total = $obj->seleccionarMontoFactura($conx, $id);
// echo "Imprimiendo monto total aca: $monto_total";
$monto_total = number_format($monto_total, 2, '.', '');
//--------------------------------------------------------------------//
//Calular retencion
$monto_retencion = null;
if ($retencion == "s") {
    $monto_retencion = $monto_total * 0.01; //1% de retencion
    $monto_retencion = number_format($monto_retencion, 2, '.', '');
}
//--------------------------------------------------------------------//
//Datos de emisor de factura
$resultado2 = $obj->seleccionarEmisores($conx, $usuario);
foreach ($resultado2 as $data2) {
    $nombre                     = $data2['nombre'];
    $nit                        = $data2['nit'];
    $nrc                        = $data2['nrc'];
    $codigo_actividad           = $data2['codigo_actividad'];
    $descripcion_actividad      = $data2['descripcion_actividad'];
    $telefono                   = $data2['telefono'];
    $correo                     = $data2['correo'];
    $nombre_comercial           = $data2['nombre_comercial'];
    $tipo_establecimiento       = $data2['tipo_establecimiento'];
    $complemento                = $data2['complemento'];
    $departamento               = $data2['departamento'];
    $municipio                  = $data2['municipio'];
    $codigo_est_mh              = $data2['codigo_est_mh'];
    $codigo_est                 = $data2['codigo_est'];
    $codigo_punto_venta_mh      = $data2['codigo_punto_venta_mh'];
    $codigo_punto_venta         = $data2['codigo_punto_venta'];
}
//--------------------------------------------------------------------//
//Datos de receptor de factura
$data_cliente = $obj->seleccionarClientePrivadoPorId($conx, $cliente);
if (empty($data_cliente)) {
    //si devuelve vacio / null, no es cliente es paciente
    $data_pte = $obj->seleccionarPacientePorId($conx, $pid);
    foreach ($data_pte as $data3) {
        $insurance_client = null;
        $id_pte_cli                         = $data3['pid'] ?? '';
        $mostrarclienteimpresion            = $paciente;
        $nitcliente                         = $data3['nit'] ?? '';
        $nrfcliente                         = $data3['nrf'] ?? '';
        $girocliente                        = $data3['giro'] ?? '';
        $direccioncliente                   = substr($data3['direccion'], 0, 50) ?? '';
        $tipo_doc_cliente                   = $data3['doc'] ?? '';
        $duicliente                         = $data3['numdoc'] ?? '';
        $pais                               = $data3['pais'] ?? '';
        $email_rec                          = $data3['email'] ?? '';
        $telefono_rec                       = $data3['telefono'] ?? '';
        $celular_rec                        = $data3['celular'] ?? '';
        $municipio_receptor                 = $data3['cod_municipio'] ?? '';
        $departamento_receptor              = $data3['cod_departamento'] ?? '';
    }
} else {
    //es cliente
    $insurance_client                        = $paciente;
    $id_pte_cli                              = $data_cliente['id'] ?? '';
    $mostrarclienteimpresion                 = $mostrarcliente;
    $nitcliente                              = $data_cliente['nit'] ?? '';
    $nrfcliente                              = $data_cliente['registro'] ?? '';
    $girocliente                             = $data_cliente['giro'] ?? '';
    $direccioncliente                        = substr($data_cliente['direccion'], 0, 50) ?? '';
    $duicliente                              = $data_cliente['dui'] ?? '';
    $pais                                    = $data_cliente['pais'] ?? '';
    $email_rec                               = $data_cliente['email_facturacion'] ?? '';
    $tipo_persona                            = $data_cliente['tipo_persona'] ?? '';
    $tipo_doc_cliente                        = $data_cliente['tipo_documento'] ?? '';
    $pasaporte                               = $data_cliente['pasaporte'] ?? '';
    $documento_ca                            = $data_cliente['documento_ca'] ?? '';
    $telefono1                               = $data_cliente['tel1'] ?? '';
    $telefono2                               = $data_cliente['tel2'] ?? '';
    $telefono3                               = $data_cliente['tel'] ?? '';
    $municipio_receptor                      = $data_cliente['cod_municipio'] ?? '';
    $departamento_receptor                   = $data_cliente['cod_departamento'] ?? '';
    $codigo_act_receptor                     = $data_cliente['codigo_actividad'] ?? '';
}
$discount_percentage = 0;
//--------------------------------------------------------------------//
//Datos de departamentos y municipios
$resultado3 = $obj->ObtenerDepartamentosDte($conx);
while ($data3 = $resultado3->fetch_array()) {
    $codigo_depto = $data3['codigo'];
    $id_depto = $data3['id'];
    if ($codigo_depto == $departamento_receptor) {
        $depto_receptor = $codigo_depto;
        $depto_id = $id_depto;
        break;
    } else {
        $depto_receptor = "1";
        $depto_id = "";
    }
}
if ($depto_receptor != "" && $depto_id != "") {
    $resultado4 = $obj->ObtenerMunicipiosDte($conx, $depto_id);
    while ($data4 = $resultado4->fetch_array()) {
        $codigo_muni = $data4['codigo'];
        if ($municipio_receptor == $codigo_muni) {
            $muni_reptor = $codigo_muni;
            break;
        } else {
            $muni_reptor = "";
        }
    }
} else {
    $muni_reptor = "";
}
//--------------------------------------------------------------------//
//Identificacion
$consulta_ambiente = $obj->consultarAmbiente($conx, $usuario_conectado);
$ambiente = null;
if ($consulta_ambiente == 0) {
    $ambiente = "00";
} else if ($consulta_ambiente == 1) {
    $ambiente = "01";
} else {
    $ambiente = "00";
}
// $ambiente = "01";                                       //environment
$tipo_dte = $tipoDte;                                   //document_type
$numero_control = $codigo_factura;                      //control_number
$codigo_generacion = $uuid;                             //generation_code
$tipo_modelo = 1;                                       //model_type
$tipo_operacion = 1;                                    //operation_type
$fecha_emision = $fecha;                                //issue_date
date_default_timezone_set('America/El_Salvador');
$hora_emision = date("H:i:s");                          //issue_time
$tipo_moneda = "USD";                                   //currency_type
$tipo_contingencia = null;                              //contingency_type
$motivo_contingencia = null;                            //contingency_reason
$doc_relacionado = null;                                //related_document
//--------------------------------------------------------------------//
//Emisor
$muni_emisor = $municipio;                                                              //municipality
$depto_emisor = $departamento;                                                          //department
$complemento = $complemento;                                                            //complement
$nit = $nit;                                                                            //tax_id
$nrc = $nrc;                                                                            //registration_number
$nombre_emisor = $nombre;                                                               //name
$cod_actividad = $codigo_actividad;                                                     //activity_code
$desc_actividad = $descripcion_actividad;                                               //activity_description
$tel_emisor = $telefono;                                                                //phone
$mail_emisor = $correo;                                                                 //email
$nom_comercial = $nombre_comercial;                                                     //business_name
$tipo_estblisment = $tipo_establecimiento;                                              //establishment_type
$cod_estable_mh = empty($codigo_est_mh) ? null : $codigo_est_mh;                        //mh_establishment_code
$cod_estable = empty($codigo_est) ? null : $codigo_est;                                 //establishment_code
$cod_punto_venta_mh = empty($codigo_punto_venta_mh) ? null : $codigo_punto_venta_mh;    //mh_point_of_sale_code
$cod_punto_venta = empty($codigo_punto_venta) ? null : $codigo_punto_venta;             //point_of_sale_code
//--------------------------------------------------------------------//
//Receptor
$cod_act_receptor = $codigo_act_receptor;                                               //activity_code
$muni_receptor = $muni_reptor;                                                          //municipality
$depto_receptor = $depto_receptor;                                                      //department
$direccion_receptor = $direccioncliente;                                                //complement
$nrc_receptor = quitarGuiones($nrfcliente);                                             //registration_number
$desc_act_receptor = $girocliente;                                                      //activity_description
$mail_receptor = $email_rec;                                                            //email
$nombre_receptor = $mostrarclienteimpresion;                                            //name

if (empty($data_cliente)) {
    if ($telefono_rec == "" && $celular_rec != "") {
        $tel_receptor = $celular_rec;
    } else if ($celular_rec == "" && $telefono_rec != "") {
        $tel_receptor = $telefono_rec;
    } else if ($telefono_rec != '' && $celular_rec != '') {
        $tel_receptor = $celular_rec;
    } else {
        $tel_receptor = null;                                                           //phone
    }
} else {
    if ($telefono1 != "" && $telefono2 == "") {
        $tel_receptor = $telefono1;
    } else if ($telefono2 != "" && $telefono1 == "") {
        $tel_receptor = $telefono2;
    } else if ($telefono2 != "" && $telefono1 != "") {
        $tel_receptor = $telefono1;
    } else {
        $tel_receptor = null;
    }
}
$nom_comercial_receptor = null;                                                         //business_name    TEMPORAL HAY QUE CAMBIARLO PARA TRAERLO
$nit_receptor = quitarGuiones($nitcliente);                                                            //tax_id
$tipo_documento = (empty($data_cliente)) ? "13" : (
    ($tipo_persona == "Persona Juridica" || $tipo_persona == "") ? "36" : (
        ($tipo_persona == "Persona Natural") ? (
            ($tipo_doc_cliente == "dui") ? "13" : (
                ($tipo_doc_cliente == "pasaporte") ? "03" : (
                    ($tipo_doc_cliente == "documento centroamericano") ? "37" : null
                )
            )
        ) : null
    )
);
//document_number, tax_id
$num_doc_receptor = (empty($data_cliente)) ? $duicliente : (
    ($tipo_persona == "Persona Juridica" || $tipo_persona == "") ? $nitcliente : (
        ($tipo_persona == "Persona Natural") ? (
            ($tipo_doc_cliente == "dui") ? $duicliente : (
                ($tipo_doc_cliente == "pasaporte") ? $pasaporte : (
                    ($tipo_doc_cliente == "documento centroamericano") ? $documento_ca : null
                )
            )
        ) : null
    )
);
$otros_documento = null;
$venta_tercero = null;
//--------------------------------------------------------------------//
$total_compra = number_format($monto_total, 2, '.', '');
$sub_total = number_format($monto_total, 2, '.', '');

if ($retencion == 's') {
    $ret = $monto_retencion;
} else {
    $ret = 0;
}
$monto_letras = numero_a_letras(($monto_total - $ret));
$monto_letras = $monto_letras . " US$ Dólares";
$amount = number_format(($monto_total - $ret), 2, '.', '');

$operation_condition = "1";
$period = null;
$ternm = null;
$code = "01";
$reference = null;
$tax_code = null; //Codigo tributo
$unidad_medida = 59;
$codigo = null;
$cantidad_item = 1;
$tributos = null;



$tipo_venta = $obj->obtenerTipoVenta($conx, $id);
$saldo_favor = 0;
$num_pago_electronico = 0;
$taxes = null;
$sub_total_numerico = floatval(str_replace(',', '', $sub_total));

if ($tipo_venta == "" || $tipo_venta == "Gravada") {
    // $taxes_value = number_format((($monto_total / 1.13) * 0.13), 2, '.', '');
    $taxes_value = ($monto_total / 1.13) * 0.13;
    $taxes_value = number_format($taxes_value, 2, '.', '');
    // $taxes_value = doubleval($taxes_value);
    $total_no_sujeto = 0;
    $sub_total_ventas = number_format(($sub_total_numerico - $taxes_value), 2, '.', '');
    $total_gravada = number_format(($sub_total_numerico - $taxes_value), 2, '.', '');
    $monto_total_operacion = number_format($sub_total_numerico, 2, '.', '');
    //$monto_total_operacion = number_format(($sub_total_numerico - $ret), 2, '.', '');
    $total_excenta = 0;
    $non_subject_discount = 0;
    $exempt_discount = 0;
    $taxable_discount = 0;
    //Descuento solo es por cantidad
    if ($descuento > 0 || $descuento != null) {
        $total_discount = $descuento;
    } else {
        $total_discount = 0;
    }
    $subtotal = number_format(($sub_total_numerico - $taxes_value), 2, '.', '');
    $vat_perception = number_format($ret, 2, '.', '');
    $income_withholding = 0;
    $total_non_taxable = 0;
    if ($retencion == "s") {
        $total_playable = number_format(($monto_total - $vat_perception), 2, '.', '');
    } else {
        $total_playable = number_format($monto_total, 2, '.', '');
    }
} else if ($tipo_venta == "No Gravada") {
    //PENDIENTE
    $taxes_value = number_format((($monto_total / 1.13) * 0.13), 2, '.', '');
    $total_no_sujeto = 0;
    $sub_total_ventas = number_format($sub_total, 2, '.', '');
    $total_gravada = 0;
    $monto_total_operacion = number_format($sub_total, 2, '.', '');
    $total_excenta = 0;
    $non_subject_discount = 0;
    $exempt_discount = 0;
    $taxable_discount = 0;
    //Descuento solo es por cantidad
    if ($descuento > 0 || $descuento != null) {
        $total_discount = $descuento;
    } else {
        $total_discount = 0;
    }
    $subtotal = number_format($sub_total, 2, '.', '');
    //$vat_perception = 0;
    $vat_perception = number_format($ret, 2, '.', '');
    //$income_withholding = $ret;
    $income_withholding = 0;
    $total_non_taxable = number_format($sub_total, 2, '.', '');
    $total_playable = number_format($monto_total, 2, '.', '');
}
//--------------------------------------------------------------------//
//Otros campos del JSON
$documento_entrega = null;
$nombre_recibe = null;
$observaciones = null;
$placa_vehiculo = null;
$nombre_entrega = null;
$documento_recibe = null;
$apendice = null;
//--------------------------------------------------------------------//
//Armar el contenido JSON
// Datos de related_document

$related_document = [

    [

        "document_type" => null,

        "generation_type" => null,

        "document_number" => null,

        "issue_date" => null

    ]

];



// Datos de issuer

$issuer = [

    "address" => [

        "municipality" => $muni_emisor,

        "department" => $depto_emisor,

        "complement" => $complemento

    ],

    "tax_id" => $nit,

    "registration_number" => $nrc,

    "name" => $nombre_emisor,

    "activity_code" => $cod_actividad,

    "activity_description" => $desc_actividad,

    "phone" => $tel_emisor,

    "email" => $mail_emisor,

    "business_name" => $nom_comercial,

    "establishment_type" => $tipo_estblisment,

    "mh_establishment_code" => $cod_estable_mh,

    "establishment_code" => $cod_estable,

    "mh_point_of_sale_code" => $cod_punto_venta_mh,

    "point_of_sale_code" => $cod_punto_venta

];



// Datos de recipient

$recipient = [

    "activity_code" => $cod_act_receptor,

    "address" => [

        "municipality" => $muni_receptor,

        "department" => $depto_receptor,

        "complement" => $direccion_receptor

    ],

    "registration_number" => $nrc_receptor,

    "activity_description" => $desc_act_receptor,

    "email" => $mail_receptor,

    "name" => $nombre_receptor,

    "phone" => $tel_receptor,

    "business_name" => $nom_comercial_receptor,

    "tax_id" => $nit_receptor,

    "document_type" => 36,

    "document_number" => quitarGuiones($nit_receptor)

];

//----------------------------------------------------//
$line_items = []; // Arreglo base para $line_items
$item_number = 1; // Contador para el número de ítem
//----------------------------------------------------//
//Validar y agregar items segun tipo
$iva_total = 0;
if ($tipo_venta == "" || $tipo_venta == "Gravada") {
    //SELECCIONAR ITEMS DE FACTURA
    $resultado5 = $obj->cargarContenidoFactura($conx, $id);
    foreach ($resultado5 as $data5) {
        $facturaid_item         = $data5['facturaid'];
        $id_item                = $data5['item'];
        $codigo_item            = $data5['codigo'];
        $nombre_item            = $data5['nombre'];
        $tipo_item              = $data5['tipoitem'];
        $cantidad_item          = $data5['cantidad'];
        $precio_item            = $data5['precio'];
        $pruebas = $cantidad_item * $precio_item;
        // $iva_aca = (($precio_item * 1) / 1.13) * 0.13;
        if ($tipo_item == "s") { //Servicio
            $iva_del_item = number_format(((($precio_item * 1) / 1.13) * 0.13), 5, '.', '');
            $total_sin_iva = number_format(($precio_item - $iva_del_item), 5, '.', '');
            // $total_sin_iva  = $total_sin_iva = number_format(($total_sin_iva * $cantidad_item), 2, '.', '');
            if ($id_item == 0 && $codigo_item == "") {
                $nombre_servicio = $nombre_item;
            } else {
                $nombre_servicio = $obj->nombreServicioPorId($conx, $id_item);
            }
            agregarItemCCF1($line_items, $item_number++, $nombre_servicio, $total_sin_iva, $cantidad_item, 2);
            //pruebas
            $iva_total = ($iva_total + ($iva_del_item * $cantidad_item));
            $c1 = $total_sin_iva * $cantidad_item;
            $c1 = number_format($c1, 2, '.', '');
        }
    }
} else if ($tipo_venta == "" || $tipo_venta == "No Gravada") {
    $resultado5 = $obj->cargarContenidoFactura($conx, $id);
    foreach ($resultado5 as $data5) {
        $facturaid_item         = $data5['facturaid'];
        $id_item                = $data5['item'];
        $codigo_item            = $data5['codigo'];
        $nombre_item            = $data5['nombre'];
        $tipo_item              = $data5['tipoitem'];
        $cantidad_item          = $data5['cantidad'];
        $precio_item            = number_format($data5['precio'], 2, '.', '');
        if ($tipo_item == "s") { //Servicio
            if ($id_item == 0 && $codigo_item == "") {
                $nombre_servicio = $nombre_item;
            } else {
                $nombre_servicio = $obj->nombreServicioPorId($conx, $id_item);
            }
            agregarItemCCF2($line_items, $item_number++, $nombre_servicio, $precio_item, 1, 2);
        }
    }
}

$iva_total = number_format($iva_total, 2, '.', '');

// echo "Subtotal sin IVA: $sub_total - $iva_total<br>";
// echo "Imprimiendo el IVA total: $iva_total<br> Iva individual: $iva_del_item<br>Cantidad: $cantidad_item<br>Precio: $precio_item<br> Calculo: $pruebas<br>";
// Datos de summary

$summary = [

    "total_discount" => $total_discount,

    "subtotal" => $subtotal,

    "income_withholding" => $income_withholding,

    "total_payable" => $total_playable,

    "amount_in_words" => $monto_letras,

    "operation_condition" => $operation_condition,

    "payments" => [

        [

            "period" => $period,

            "term" => $ternm,

            "amount" => $amount,

            "code" => $code,

            "reference" => $reference

        ]

    ],

    "balance_in_favor" => $saldo_favor,

    "electronic_payment_number" => $num_pago_electronico,

    "non_subject_total" => $total_no_sujeto,

    "taxes" => [

        [

            "code" => "20",

            "description" => "Impuesto al Valor Agregado 13%",

            "value" => $iva_total

        ]

    ],

    "exempt_total" => 0,

    "subtotal_sales" => $sub_total_ventas,

    "taxable_total" => $total_gravada,

    "total_operation_amount" => $monto_total_operacion,

    "non_subject_discount" => $non_subject_discount,

    "exempt_discount" => $exempt_discount,

    "taxable_discount" => $taxable_discount,

    "discount_percentage" => $discount_percentage,

    "total_non_taxable" => $total_non_taxable,

    "vat_perception" => $vat_perception,

    "total_vat" => 0

];



// Datos de extension

$extension = [

    "delivery_document" => null,

    "receiver_name" => null,

    "observations" => "",

    "vehicle_plate" => null,

    "delivery_name" => null,

    "receiver_document" => null

];



// Datos de appendix, signature, received_seal y sealed

$appendix = null;

$signature = null;

$received_seal = null;

$sealed = false;



// Crear el array con la estructura deseada

$data = [

    "identification" => [

        "version" => 3,

        "environment" => $ambiente,

        "document_type" => $tipo_dte,

        "control_number" => $numero_control,

        "generation_code" => $codigo_generacion,

        "model_type" => $tipo_modelo,

        "operation_type" => $tipo_operacion,

        "issue_date" => $fecha_emision,

        "issue_time" => $hora_emision,

        "currency_type" => $tipo_moneda,

        "contingency_type" => $tipo_contingencia,

        "contingency_reason" => $motivo_contingencia

    ],

    "related_document" => $related_document,

    "issuer" => $issuer,

    "recipient" => $recipient,

    "other_documents" => null,

    "third_party_sales" => null,

    "line_items" => $line_items,

    "summary" => $summary,

    "extension" => $extension,

    "appendix" => $appendix,

    "signature" => $signature,

    "received_seal" => $received_seal,

    "sealed" => $sealed,

    "id_bill" => 1,

    "insurance_client" => $insurance_client,
    "bill_id" => $id

];
$json_data = json_encode($data, JSON_PRETTY_PRINT);
if (isset($_GET['download'])) {
    // Definir el nombre del archivo
    $filename = "DTE_CCF_FACTURACION_MEDICOS.json";
    // Establecer las cabeceras para forzar la descarga
    header('Content-Type: application/json');
    header('Content-Disposition: attachment; filename="' . $filename . '"');
    // Imprimir el contenido JSON
    echo $json_data;
    exit; // Terminar la ejecución del script
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>

    <!-- <link rel="stylesheet" href="../../assets/css/facturacion_new/ccf_div.css"> -->
    <!-- <link rel="stylesheet" href="../../assets/css/facturacion_new/mod_info_fact.css"> -->

    <!-- <script type="text/javascript" src="../../assets/js/facturacion_new/facturacion_cf_dte.js"></script> -->
</head>

<body>
    <div class='recuadrogris' align='center'>
        <h1>Envio de Facturación Electrónica</h1>
        <p>INDICACIÓN: Para modificar campos de la factura para casos especificos, por favor de clic en Personalizar.</p>
        <a href="?download=true&idfactura=<?php echo $id; ?>" download>
            <button>Descargar JSON</button>
        </a><br /><br />
        <?php $id = $_GET['idfactura'];  ?>
        <form>
            <input type="hidden" id="id_fact" name="id_fact" value="<?php echo $id; ?>" />
        </form>
        <table>
            <tr>
                <td>
                    <input type='button' name='dosendfact' id='dosendfact' value='Continuar a Facturación' class='botonazul' onclick='senddtemh(this.form);'>
                </td>
                <td>
                    <input type='button' name='domoddte' id='domoddte' value='Personalizar Factura' class='botonazul' onclick='modfactdte(this.form);'>
                </td>
            </tr>
        </table><br />
        <div id="divmessageerror"></div><br />
    </div>
</body>

</html>