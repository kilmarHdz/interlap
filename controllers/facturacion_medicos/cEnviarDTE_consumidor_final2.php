<?php
// echo "estoy en enviardte2";
session_start();
require('../../models/conexion-latin1.php');
require('../../models/facturacion_medicos/mFacturacionMedicos.php');
require('functions_fact_electronica.php');
$obj = new mFacturacionMedicos();
$usuario_conectado = $_SESSION['vsUser'];
//--------------------Obtener a traves de GET el ID de la factura-------------------------
$id = $_POST['idfactura'];
$tipoDte = 01;
//----------------------------------------------------------------------------------------
//----------Usar la función para obtener el UUID que se enviará con la factura------------
$uuid = generarUUIDConGuiones();
$uuid = strtoupper($uuid);
//----------------------------------------------------------------------------------------
//------------Usar la función para crear el Numero de Control de la factura---------------
//--------------------------------------------------------------------------------------------//
// $query_num_control = "SELECT num_control FROM facturacion_medicos ORDER BY num_control DESC LIMIT 1";
// $stmt_num_control = $conx->prepare($query_num_control);
// if (!$stmt_num_control) {
//     die("Error al preparar la consulta de num_control: " . $conx->error);
// }
// if (!$stmt_num_control->execute()) {
//     die("Error al ejecutar la consulta de num_control: " . $stmt_num_control->error);
// }
// $resultado_num_control = $stmt_num_control->get_result();
// $ultimo_valor = 0;
// if ($resultado_num_control->num_rows > 0) {
//     $fila = $resultado_num_control->fetch_assoc();
//     $ultimo_valor = (int)$fila['num_control'];
// }
// $stmt_num_control->close();
// if ($ultimo_valor == 0) {
//     $num_control_a_asignar = 1;
// } else {
//     $num_control_a_asignar = $ultimo_valor + 1;
// }
// $id_interno_factura = $id;
// $codigo_factura = generarCodigoFactura($tipoDte, $id, $num_control_a_asignar);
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
//----------------------------------------------------------------------------------------
//---------------Obtener los datos de la factura utilizando el ID obtenido----------------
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
//----------------------------------------------------------------------------------------
//validamos si es cliente o paciente//
if ($tipocliente == "" && $cliente == 0) { //es paciente
    $mostrarcliente = $paciente; //paciente es la variable que guarda el nombre del paciente
} else { //es cliente
    $mostrarcliente = $obj->seleccionarCliente($conx, $cliente);
}
//--------calcular el monto total de la factura---------//
$monto_total = null;
$monto_total = $obj->seleccionarMontoFactura($conx, $id);
$monto_total = number_format($monto_total, 2, '.', '');
//-----------------------------------------------------//
//--------calcular la retencion------------------------//
$monto_retencion = null;
if ($retencion == "s") {
    $monto_retencion = $monto_total * 0.01; //1% de retencion
    $monto_retencion = number_format($monto_retencion, 2, '.', '');
}
//-----------------------------------------------------//
//-----------------------------------------------------//
//--------datos de emisor de facturas------------------//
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
//-----------------------------------------------------//
//--------datos de receptor de factura-----------------//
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
}
//------------------------------------------------------------------------------------------------------//
//----------------------obtener datos de municipios y departamentos de bdd------------------------------//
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
//------------------------------------------------------------------------------------------------------//
//--------------------------------------------------------------------------------------------------------//
//Datos para la creación del JSON que se enviará a la API.
//----------------------------------Identification--------------------------------------------------------//
$consulta_ambiente = $obj->consultarAmbiente($conx, $usuario_conectado);
$ambiente = null;
if ($consulta_ambiente == 0) {
    $ambiente = "00";
} else if ($consulta_ambiente == 1) {
    $ambiente = "01";
} else {
    $ambiente = "00";
}
// $ambiente = "01";
$tipo_dte = "01";
$numero_control = $codigo_factura;
$codigo_generacion = $uuid;
$tipo_modelo = 1;
$tipo_operacion = 1;
$fecha_emision = $fecha;
date_default_timezone_set('America/El_Salvador');
$hora_emision = date("H:i:s");
$tipo_moneda = "USD";
$tipo_contingencia = null;
$motivo_contingencia = null;
$doc_relacionado = null;
$otros_documento = null;
$venta_tercero = null;
//--------------------------------------------------------------------------------------------------------//
//----------------------------------Emisor----------------------------------------------------------------//
$nit = $nit;
$nrc = $nrc;
$nombre_emisor = $nombre;
$cod_actividad = $codigo_actividad;
$desc_actividad = $descripcion_actividad;
$tel_emisor = $telefono;
$mail_emisor = $correo;
$nom_comercial = $nombre_comercial;
$tipo_estblisment = $tipo_establecimiento;

$cod_estable_mh = empty($codigo_est_mh) ? null : $codigo_est_mh;
$cod_estable = empty($codigo_est) ? null : $codigo_est;
$cod_punto_venta_mh = empty($codigo_punto_venta_mh) ? null : $codigo_punto_venta_mh;
$cod_punto_venta = empty($codigo_punto_venta) ? null : $codigo_punto_venta;

$muni_emisor = $municipio;
$depto_emisor = $departamento;
$complemento = $complemento;
//--------------------------------------------------------------------------------------------------------//
//----------------------------------Receptor--------------------------------------------------------------//
$cod_act_receptor = null;
$direccion_receptor = $direccioncliente;

if ($pais == "SVAAA") {
    $depto_receptor = $depto_receptor;
    $muni_receptor = $muni_reptor;
} else {
    $depto_receptor = "00";
    $muni_receptor = "00";
}

$nrc_receptor = null;
$desc_act_receptor = null;
$mail_receptor = $email_rec;

if (empty($data_cliente)) {
    if ($tipo_doc_cliente == "DUI") {
        $tipo_documento = "13";
    } else if ($tipo_doc_cliente == "Pasaporte") {
        $tipo_documento = "03";
    } else {
        $tipo_documento = "37";
    }
} elseif ($tipo_persona == "Persona Juridica" || $tipo_persona == "") {
    $tipo_documento = "36";
} elseif ($tipo_persona == "Persona Natural") {
    if ($tipo_doc_cliente == "dui") {
        $tipo_documento = "13";
    } elseif ($tipo_doc_cliente == "pasaporte") {
        $tipo_documento = "03";
    } elseif ($tipo_doc_cliente == "documento_centroamericano") {
        $tipo_documento = "37";
    } else {
        $tipo_documento = null;
    }
} else {
    $tipo_documento = null;
}

$num_doc_receptor = (empty($data_cliente)) ? $duicliente : (
    ($tipo_persona == "Persona Juridica" || $tipo_persona == "") ? quitarGuiones($nitcliente) : (
        ($tipo_persona == "Persona Natural") ? (
            ($tipo_doc_cliente == "dui") ? $duicliente : (
                ($tipo_doc_cliente == "pasaporte") ? $pasaporte : (
                    ($tipo_doc_cliente == "documento centroamericano") ? $documento_ca : null
                )
            )
        ) : null
    )
);

if (empty($data_cliente)) {
    if ($telefono_rec == "" && $celular_rec != "") {
        $tel_receptor = $celular_rec;
    } else if ($celular_rec == "" && $telefono_rec != "") {
        $tel_receptor = $telefono_rec;
    } else if ($telefono_rec != '' && $celular_rec != '') {
        $tel_receptor = $celular_rec;
    } else {
        $tel_receptor = null;
    }
} else {
    if ($telefono1 != "" && $telefono2 == "") {
        $tel_receptor = $telefono1;
    } else if ($telefono2 != "" && $telefono1 == "") {
        $tel_receptor = $telefono2;
    } else if ($telefono1 != "" && $telefono2 != "") {
        $tel_receptor = $telefono1;
    } else {
        $tel_receptor = null;
    }
}

$nombre_receptor = $mostrarclienteimpresion;
//--------------------------------------------------------------------------------------------------------//
//----------------------------------Resumen (line items)--------------------------------------------------//
$total_compra = number_format($monto_total, 2, '.', ',');
$sub_total = number_format($monto_total, 2, '.', ',');

if ($retencion == 's') {
    $ret = $monto_retencion;
} else {
    $ret = 0;
}

$monto_letras = numero_a_letras($monto_total);
$monto_letras = $monto_letras . " US$ Dólares";
$amount = number_format($monto_total, 2, '.', '');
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
//--------------------------------------------------------------------------------------------------------//
//----------------------------------Resumen (summary)-----------------------------------------------------//
$tipo_venta = $obj->obtenerTipoVenta($conx, $id); //retorna Gravada, No Gravada

$saldo_favor = 0;
$num_pago_electronico = 0;
$taxes = null;

$sub_total_numerico = floatval(str_replace(',', '', $sub_total));

if ($tipo_venta == "" || $tipo_venta == "Gravada") {
    $total_no_sujeto = 0;
    $sub_total_ventas = number_format($sub_total_numerico, 2, '.', '');
    $total_gravada = number_format($sub_total_numerico, 2, '.', '');
    $monto_total_operacion = number_format($sub_total_numerico, 2, '.', '');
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
    $subtotal = number_format($sub_total_numerico, 2, '.', '');
    //$vat_perception = 0;
    $vat_perception = number_format($ret, 2, '.', '');
    //$income_withholding = $ret;
    $income_withholding = 0;
    $total_non_taxable = 0;
    $total_playable = number_format(($monto_total - $vat_perception), 2, '.', '');
} else {
    //PENDIENTE
    $total_no_sujeto = 0;
    $sub_total_ventas = number_format($sub_total_numerico, 2, '.', '');
    $total_gravada = 0;
    $monto_total_operacion = number_format($sub_total_numerico, 2, '.', '');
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
    $subtotal = number_format($sub_total_numerico, 2, '.', '');
    //$vat_perception = 0;
    $vat_perception = number_format($ret, 2, '.', '');
    //$income_withholding = $ret;
    $income_withholding = 0;
    $total_non_taxable = number_format($sub_total_numerico, 2, '.', '');
    $total_playable = number_format(($monto_total - $vat_perception), 2, '.', '');
}
//--------------------------------------------------------------------------------------------------------//
//----------------------------------Otros campos del JSON-------------------------------------------------//
$documento_entrega = null;
$nombre_recibe = null;
$observaciones = null;
$placa_vehiculo = null;
$nombre_entrega = null;
$documento_recibe = null;
$apendice = null;
//--------------------------------------------------------------------------------------------------------//
//----------------------------------VALIDACIONES-------------------------------------------------------//
if ($muni_emisor == "") {
    echo "<div id='mensajeerror'>El municipio del emisor está vacío, por favor agregarlo o modificarlo en el sistema.</div>";
    exit();
}
if ($depto_emisor == "") {
    echo "<div id='mensajeerror'>El departamento del emisor está vacío, por favor agregarlo o modificarlo en el sistema.</div>";
    exit();
}
if ($complemento == "") {
    echo "<div id='mensajeerror'>La dirección del emisor está vacía, por favor agregarlo o modificarlo en el sistema.</div>";
    exit();
}
if ($nit == "") {
    echo "<div id='mensajeerror'>El NIT del emisor está vacío, por favor agregarlo o modificarlo en el sistema.</div>";
    exit();
}
if ($nrc == "") {
    echo "<div id='mensajeerror'>El NRC del emisor está vacío, por favor agregarlo o modificarlo en el sistema.</div>";
    exit();
}
if ($nombre_emisor == "") {
    echo "<div id='mensajeerror'>El Nombre del emisor está vacío, por favor agregarlo o modificarlo en el sistema.</div>";
    exit();
}
if ($cod_actividad == "") {
    echo "<div id='mensajeerror'>El Código de Actividad del emisor está vacío, por favor agregarlo o modificarlo en el sistema.</div>";
    exit();
}
if ($tel_emisor == "") {
    echo "<div id='mensajeerror'>El Teléfono del Emisor está vacío, por favor agregarlo o modificarlo en el sistema.</div>";
    exit();
}
if ($mail_emisor == "") {
    echo "<div id='mensajeerror'>El Correo del Emisor está vacío, por favor agregarlo o modificarlo en el sistema.</div>";
    exit();
}
if ($nom_comercial == "") {
    echo "<div id='mensajeerror'>El Nombre Comercial del Emisor está vacío, por favor agregarlo o modificarlo en el sistema.</div>";
    exit();
}
if ($tipo_estblisment == "") {
    echo "<div id='mensajeerror'>El Tipo de Establecimiento del Emisor está vacío, por favor agregarlo o modificarlo en el sistema.</div>";
    exit();
}
if ($direccion_receptor  == "") {
    echo "<div id='mensajeerror'>La dirección del receptor está vacía, por favor agregarla o modificarla en el sistema.</div>";
    if (!empty($data_cliente)) {
        echo "<a href='index.php?acc=vModificarClientePrivado&id=$cliente' target='_blank'>Editar cliente</a>";
    } else {
        echo "<a href='index.php?acc=exp&pid=$pid' target='_blank'>Editar paciente</a>";
    }
    exit();
}
if ($depto_receptor == "") {
    echo "<div id='mensajeerror'>El departamento del receptor está vacío, por favor agregarlo o modificarlo en el sistema.</div>";
    if (!empty($data_cliente)) {
        echo "<a href='index.php?acc=vModificarClientePrivado&id=$cliente' target='_blank'>Editar cliente</a>";
    } else {
        echo "<a href='index.php?acc=exp&pid=$pid' target='_blank'>Editar paciente</a>";
    }
    exit();
}
if ($muni_receptor == "") {
    echo "<div id='mensajeerror'>El municipio del receptor está vacío, por favor agregarlo o modificarlo en el sistema.</div>";
    if (!empty($data_cliente)) {
        echo "<a href='index.php?acc=vModificarClientePrivado&id=$cliente' target='_blank'>Editar cliente</a>";
    } else {
        echo "<a href='index.php?acc=exp&pid=$pid' target='_blank'>Editar paciente</a>";
    }
    exit();
}
if ($mail_receptor == "") {
    echo "<div id='mensajeerror'>El correo del receptor está vacío, por favor agregarlo o modificarlo en el sistema.</div>";
    if (!empty($data_cliente)) {
        echo "<a href='index.php?acc=vModificarClientePrivado&id=$cliente' target='_blank'>Editar cliente</a>";
    } else {
        echo "<a href='index.php?acc=exp&pid=$pid' target='_blank'>Editar paciente</a>";
    }
    exit();
}
if ($tel_receptor == "") {
    echo "<div id='mensajeerror'>El teléfono del receptor está vacío, por favor agregarlo o modificarlo en el sistema.</div>";
    if (!empty($data_cliente)) {
        echo "<a href='index.php?acc=vModificarClientePrivado&id=$cliente' target='_blank'>Editar cliente</a>";
    } else {
        echo "<a href='index.php?acc=exp&pid=$pid' target='_blank'>Editar paciente</a>";
    }
    exit();
}
if ($num_doc_receptor == "") {
    echo "<div id='mensajeerror'>El número de documento del receptor está vacío, por favor agregarlo o modificarlo en el sistema.</div>";
    if (!empty($data_cliente)) { //cliente
        echo "<a href='index.php?acc=vModificarClientePrivado&id=$cliente' target='_blank'>Editar cliente</a>";
    } else { //paciente
        echo "<a href='index.php?acc=exp&pid=$pid' target='_blank'>Editar paciente</a>";
    }
    exit();
}
//--------------------------------------------------------------------------------------------------------//
//----------------------------------Armar contenido JSON--------------------------------------------------//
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
    "mh_establishment_code" => "M001",
    "establishment_code" => $cod_estable,
    "mh_point_of_sale_code" => "P001",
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
    "registration_number" => null,
    "activity_description" => null,
    "email" => $mail_receptor,
    "name" => $nombre_receptor,
    "phone" => $tel_receptor,
    "business_name" => null,
    "tax_id" => null,
    "document_type" => $tipo_documento,
    "document_number" => $num_doc_receptor
];
// Datos de line_items
$line_items = []; // Arreglo base para $line_items
$item_number = 1; // Contador para el número de ítem
//--------------------------------------------------------//
$iva_total = 0;
$total_no_gravada = 0;
//--------------------------------------------------------//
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
        $precio_item            = number_format($data5['precio'], 2, '.', '');
        $totalglobal = $precio_item * $cantidad_item;
        $totalglobal = number_format($totalglobal, 2, '.', '');
        if ($tipo_item == "s") { //Servicio
            // $iva_del_item = round((($precio_item / 1.13) * 0.13), 2);
            $iva_del_item = round((($precio_item * $cantidad_item / 1.13) * 0.13), 2);
            if ($id_item == 0 && $codigo_item == "") {
                $nombre_servicio = $nombre_item;
            } else {
                $nombre_servicio = $obj->nombreServicioPorId($conx, $id_item);
            }
            agregarItem1($line_items, $item_number++, $nombre_servicio, $precio_item, $totalglobal, $cantidad_item, 2, $iva_del_item);
            $iva_total = $iva_total + $iva_del_item;
        }
    }
} elseif ($tipo_venta == "No Gravada") {
    //EN DESARROLLO

    //SELECCIONAR ITEMS DE FACTURA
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
            // $iva_del_item = round((($precio_item / 1.13) * 0.13), 2);
            $iva_del_item = round((($precio_item * $cantidad_item / 1.13) * 0.13), 2);
            if ($id_item == 0 && $codigo_item == "") {
                $nombre_servicio = $nombre_item;
            } else {
                $nombre_servicio = $obj->nombreServicioPorId($conx, $id_item);
            }
            agregarItem2($line_items, $item_number++, $nombre_servicio, $iva_del_item, $cantidad_item, 2);
            $total_no_gravada = $total_no_gravada + $iva_del_item;
        }
    }
}
$iva_total = number_format($iva_total, 2, '.', '');
$total_no_gravada = number_format($total_no_gravada, 2, '.', '');
$discount_percentage = 0;
if ($tipo_venta == "" || $tipo_venta == "Gravada") {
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
                "code" => null,
                "description" => null,
                "value" => null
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
        "total_vat" => $iva_total
    ];
} else if ($tipo_venta == "No Gravada") {
    //EN DESARROLLO
    $monto_letras = numero_a_letras2($total_no_gravada);
    $monto_letras = $monto_letras . " US$ Dólares";

    $summary = [
        "total_discount" => $total_discount,
        "subtotal" => $total_no_gravada,
        "income_withholding" => $income_withholding,
        "total_payable" => $total_no_gravada,
        "amount_in_words" => $monto_letras,
        "operation_condition" => $operation_condition,
        "payments" => [
            [
                "period" => $period,
                "term" => $ternm,
                "amount" => $total_no_gravada,
                "code" => $code,
                "reference" => $reference
            ]
        ],
        "balance_in_favor" => $saldo_favor,
        "electronic_payment_number" => $num_pago_electronico,
        "non_subject_total" => $total_no_gravada,
        "taxes" => [
            [
                "code" => null,
                "description" => null,
                "value" => null
            ]
        ],
        "exempt_total" => 0,
        "subtotal_sales" => $total_no_gravada,
        "taxable_total" => $total_gravada,
        "total_operation_amount" => $total_no_gravada,
        "non_subject_discount" => $non_subject_discount,
        "exempt_discount" => $exempt_discount,
        "taxable_discount" => $taxable_discount,
        "discount_percentage" => $discount_percentage,
        "total_non_taxable" => 0,
        "vat_perception" => $vat_perception,
        "total_vat" => $iva_total
    ];
}
//EXTENSION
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
//CREAR EL ARRAY CON LA ESTRUCTURA
$data = [
    "identification" => [
        "version" => 1,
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
//--------------------------------------------------------------------------------------------------------//
$credenciales = $obj->obtenerCredencialesPorUsuario($conx, $usuario_conectado);
$user_api = $credenciales['usuario'];
$pass_api = $credenciales['pwd'];
// echo "$user_api $pass_api";
// exit();
$user = [
    "username" => $user_api,
    "password" => $pass_api
];
$userdata = json_encode($user, JSON_PRETTY_PRINT);
$json_data = json_encode($data, JSON_PRETTY_PRINT);
// $url = 'http://143.198.235.185/auth/login';
$url = 'http://143.198.235.185/auth/login';
$opciones = [
    'http' => [
        'method' => 'POST',
        'header' => [
            'Content-Type: application/json'
        ],
        'content' => $userdata
    ]
];
$contexto = stream_context_create($opciones);
$respuesta = file_get_contents($url, false, $contexto);
if ($respuesta === false) {
    $error = error_get_last();
    echo "<div class='mensajeerror'>Error al enviar la solicitud. Detalles: " . htmlspecialchars($error['message']) . "</div>";
    // echo "<script>alert('Error al enviar la solicitud. Detalles: " . htmlspecialchars($error['message']) . "');</script>";
    exit();
} else {
    //decodificar
    $respuesta_decodificada = json_decode($respuesta, true);
    //token de api
    $token = $respuesta_decodificada['token'];
    //url de api
    // $url = "http://143.198.235.185/DTE/FCF";
    $url = 'http://143.198.235.185/DTE/FCF';
    $opciones = [
        'http' => [
            'method' => 'POST',
            'header' => [
                'Content-Type: application/json',
                'Authorization: Bearer ' . $token
            ],
            'content' => $json_data
        ]
    ];
    $contexto = stream_context_create($opciones);
    $respuesta = file_get_contents($url, false, $contexto);
    if ($respuesta === false) {
        // Capture error details
        $error = error_get_last();
        echo "<div class='mensajeerror'>";
        echo "Error al enviar la solicitud.<br />";
        echo "HTTP Status Code: $status_code<br />";
        if ($error) {
            echo "Error Message: " . $error['message'] . "<br />";
        }
        echo "</div>";
        exit();
    } else {
        //decodificar
        $respuesta_decodificada = json_decode($respuesta, true);
        if (json_last_error() === JSON_ERROR_NONE) {
            // Asignar cada valor a una variable
            $firma_respuesta = $respuesta_decodificada['firma'];
            $sello = 1;
            $version_respuesta = $respuesta_decodificada['version'];
            $ambiente_respuesta = $respuesta_decodificada['ambiente'];
            $versionApp_respuesta = $respuesta_decodificada['versionApp'];
            $estado_respuesta = $respuesta_decodificada['estado'];
            $codigoGeneracion_respuesta = $respuesta_decodificada['codigoGeneracion'];
            $selloRecibido_respuesta = $respuesta_decodificada['selloRecibido'];
            $fhProcesamiento_respuesta = $respuesta_decodificada['fhProcesamiento'];
            $clasificaMsg_respuesta = $respuesta_decodificada['clasificaMsg'];
            $codigoMsg_respuesta = $respuesta_decodificada['codigoMsg'];
            $descripcionMsg_respuesta = $respuesta_decodificada['descripcionMsg'];
            //--------------------------------------------------------------------------------------------------------//
            //PARA PRUEBAS
            // $firma_respuesta = 'firma';
            // $sello = 1;
            // $version_respuesta = 'version';
            // $ambiente_respuesta = 'ambiente';
            // $versionApp_respuesta = 'versionApp';
            // $estado_respuesta = 'estado';
            // $codigoGeneracion_respuesta = 'codigoGeneracion';
            // $selloRecibido_respuesta = 'selloRecibido';
            // $fhProcesamiento_respuesta = 'fhProcesamiento';
            // $clasificaMsg_respuesta = 'clasificaMsg';
            // $codigoMsg_respuesta = 'codigoMsg';
            // $descripcionMsg_respuesta = 'descripcionMsg';
            // $estado_respuesta = "PROCESADO";
            //--------------------------------------------------------------------------------------------------------//
            if ($estado_respuesta == "PROCESADO") {
                //ingresar en la base de datos
                $obj->IngresarDteFacturaProcesada($conx, $id, $ambiente, $tipo_dte, $numero_control, $codigo_generacion, $tipo_modelo, $tipo_operacion, $fecha_emision, $hora_emision, $tipo_moneda, $tipo_contingencia, $motivo_contingencia, $doc_relacionado, $otros_documento, $venta_tercero, $nit, $nrc, $nombre_emisor, $cod_actividad, $desc_actividad, $tel_emisor, $mail_emisor, $nom_comercial, $tipo_estblisment, $cod_estable_mh, $cod_estable, $cod_punto_venta_mh, $cod_punto_venta, $muni_emisor, $depto_emisor, $complemento, $cod_act_receptor, $direccion_receptor, $nrc_receptor, $desc_act_receptor, $mail_receptor, $tipo_documento, $nombre_receptor, $tel_receptor, $num_doc_receptor, $operation_condition, $iva_total, $saldo_favor, $num_pago_electronico, $total_no_sujeto, $taxes, $monto_letras, $total_excenta, $sub_total_ventas, $total_gravada, $monto_total_operacion, $non_subject_discount, $exempt_discount, $taxable_discount, $discount_percentage, $total_discount, $subtotal, $vat_perception, $income_withholding, $total_non_taxable, $total_playable, $period, $ternm, $amount, $code, $reference, $documento_entrega, $nombre_recibe, $observaciones, $placa_vehiculo, $nombre_entrega, $documento_recibe, $apendice, $firma_respuesta, $sello, $version_respuesta, $ambiente_respuesta, $versionApp_respuesta, $estado_respuesta, $codigoGeneracion_respuesta, $selloRecibido_respuesta, $fhProcesamiento_respuesta, $clasificaMsg_respuesta, $codigoMsg_respuesta, $descripcionMsg_respuesta, $usuario);
                $resultado5 = $obj->ObtenerIDFacturaDteProcesada($conx);
                while ($data5 = $resultado5->fetch_array()) {
                    $id_facturacion_dte = $data5['id'];
                }
                //actualizar el numero de control
                if ($anio_actual >= $anio_inicio_correlativo) {
                    $stmt_update = $conx->prepare("
                        UPDATE facturacion_medicos
                        SET num_control = ?
                        WHERE id = ?
                    ");
                    $stmt_update->bind_param("ii", $num_control_a_asignar, $id);
                    $stmt_update->execute();
                    $stmt_update->close();
                }

                //gravada o no gravada
                $item_number = 1; // Reiniciar el contador para el número de ítem
                if ($tipo_venta == "" || $tipo_venta == "Gravada") {
                    $estaconsulta = $obj->cargarContenidoFactura($conx, $id);
                    foreach ($estaconsulta as $estaconsulta2) {
                        $facturaid_item         = $estaconsulta2['facturaid'];
                        $id_item                = $estaconsulta2['item'];
                        $codigo_item            = $estaconsulta2['codigo'];
                        $nombre_item            = $estaconsulta2['nombre'];
                        $tipo_item              = $estaconsulta2['tipoitem'];
                        $cantidad_item          = $estaconsulta2['cantidad'];
                        $precio_item            = number_format($estaconsulta2['precio'], 2, '.', '');
                        $precioglobal = $precio_item * $cantidad_item;
                        $precioglobal2 = number_format($precioglobal, 2, '.', '');
                        if ($tipo_item == "s") { //Servicio
                            // $iva_del_item = round((($precio_item / 1.13) * 0.13), 2);
                            $iva_del_item = round((($precio_item * $cantidad_item / 1.13) * 0.13), 2);
                            if ($id_item == 0 && $codigo_item == "") {
                                $nombre_servicio = $nombre_item;
                            } else {
                                $nombre_servicio = $obj->nombreServicioPorId($conx, $id_item);
                            }
                            $obj->IngresarCuerpoDteFacturaProcesada(
                                $conx,
                                $id_facturacion_dte,
                                $tax_code,
                                $nombre_servicio,
                                $unidad_medida,
                                $codigo,
                                $cantidad_item,
                                $item_number++,
                                $tributos,
                                $iva_del_item,
                                0.00,
                                0.00,
                                0.00,
                                0.00,
                                null,
                                $precio_item,
                                $precioglobal2,
                                0.00,
                                0.00,
                                2
                            );
                        }
                    }
                } else if ($tipo_venta == "No Gravada") {
                    $estaconsulta = $obj->cargarContenidoFactura($conx, $id);
                    foreach ($estaconsulta as $estaconsulta2) {
                        $facturaid_item         = $estaconsulta2['facturaid'];
                        $id_item                = $estaconsulta2['item'];
                        $codigo_item            = $estaconsulta2['codigo'];
                        $nombre_item            = $estaconsulta2['nombre'];
                        $tipo_item              = $estaconsulta2['tipoitem'];
                        $cantidad_item          = $estaconsulta2['cantidad'];
                        $precio_item            = number_format($estaconsulta2['precio'], 2, '.', '');
                        $precioglobal = $precio_item * $cantidad_item;
                        $precioglobal2 = number_format($precioglobal, 2, '.', '');
                        if ($tipo_item == "s") { //Servicio
                            // $iva_del_item = round((($precio_item / 1.13) * 0.13), 2);
                            $iva_del_item = round((($precio_item * $cantidad_item / 1.13) * 0.13), 2);
                            if ($id_item == 0 && $codigo_item == "") {
                                $nombre_servicio = $nombre_item;
                            } else {
                                $nombre_servicio = $obj->nombreServicioPorId($conx, $id_item);
                            }
                            $obj->IngresarCuerpoDteFacturaProcesada(
                                $conx,
                                $id_facturacion_dte,
                                $tax_code,
                                $nombre_servicio,
                                $unidad_medida,
                                $codigo,
                                $cantidad_item,
                                $item_number++,
                                $tributos,
                                0.00,
                                $precio_item,
                                0.00,
                                0.00,
                                0.00,
                                null,
                                $precio_item,
                                0.00,
                                0.00,
                                0.00,
                                2
                            );
                        }
                    }
                }
                $obj->ActualizarFacturaProcesadaDte($conx, $id);
            } else {
                echo "<div class='mensajeerror'>";
                echo "La Factura ha sido rechazada.<br /><br />";
                echo "Motivo: " . $descripcionMsg_respuesta . "<br /><br />";
                if (!empty($respuesta_decodificada['observaciones'])) {
                    echo "Observaciones:<br />";
                    foreach ($respuesta_decodificada['observaciones'] as $observacion) {
                        echo $observacion . "<br />";
                    }
                }
                echo "</div>";
                exit();
            }
        } else {
            echo "<div class='mensajeerror'>";
            echo "Error al decodificar la respuesta JSON.";
            echo "</div>";
            exit();
        }
    }
}
echo "1";
