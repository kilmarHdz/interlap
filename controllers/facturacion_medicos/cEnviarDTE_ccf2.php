<?php
session_start();
require('../../models/conexion-latin1.php');
require('../../models/facturacion_medicos/mFacturacionMedicos.php');
require('functions_fact_electronica.php');
$obj = new mFacturacionMedicos();
$usuarioconectado = $_SESSION['vsUser'];
//--------------------------------------------------------------------//
//Obtener ID de factura
$id = $_POST['idfactura'];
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
    $stmt_num_control->bind_param("sss", $anio_actual_inicio, $anio_actual_fin, $usuarioconectado);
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
$monto_total = number_format($monto_total, 2, '.', '');
// echo "montototal $monto_total";
// exit();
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
$data_cliente = $obj->select_clientes($conx, $cliente);
$data_cliente2 = count($data_cliente);
if ($data_cliente2 < 1) {
    $data_pte = $obj->select_pacientes($conx, $pid);
    foreach ($data_pte as $data) {
        $insurance_client = null;

        $id_pte_cli = $data['pid'];

        $mostrarclienteimpresion = $mostrarcliente;

        $nitcliente = $data['nit'];

        $nrfcliente = $data['nrf'];

        $girocliente = $data['giro'];

        $direccioncliente = substr($data['direccion'], 0, 50);

        $duicliente = $data['numdoc'];

        $pais = $data['pais'];

        $email_rec = $data['email'];

        $telefono_rec = $data['telefono'];

        $celular_rec = $data['celular'];

        $municipio_receptor = $data['cod_municipio'];

        $departamento_receptor = $data['cod_departamento'];
    }
} else {
    foreach ($data_cliente as $data_cliete) {
        $insurance_client = $paciente;
        $id_pte_cli = $data_cliete['id'];
        $mostrarclienteimpresion = $mostrarcliente;
        $nitcliente = $data_cliete['nit'];
        $nrfcliente = $data_cliete['registro'];
        $girocliente = $data_cliete['giro'];
        $direccioncliente = substr($data_cliete['direccion'], 0, 50);
        $duicliente = $data_cliete['dui'];
        $pais = $data_cliete['pais'];
        $email_rec = $data_cliete['email_facturacion'];
        $tipo_persona = $data_cliete['tipo_persona'];
        $tipo_doc_cliente = $data_cliete['tipo_documento'];
        $pasaporte = $data_cliete['pasaporte'];
        $documento_ca = $data_cliete['documento_ca'];
        $telefono1 = $data_cliete['tel1'];
        $telefono2 = $data_cliete['tel2'];
        $telefono3 = $data_cliete['tel'];
        $municipio_receptor = $data_cliete['cod_municipio'];
        $departamento_receptor = $data_cliete['cod_departamento'];
        $codigo_act_receptor = $data_cliete['codigo_actividad'];
    }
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
$consulta_ambiente = $obj->consultarAmbiente($conx, $usuarioconectado);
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

if ($data_cliente2 < 1) {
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
$nit_receptor = quitarGuiones($nitcliente);                                             //tax_id
$tipo_documento = ($data_cliente2 < 1) ? "13" : (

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
$num_doc_receptor = ($data_cliente2 < 1) ? $duicliente : (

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
$total_compra = number_format($monto_total, 2, '.', ',');
$sub_total = number_format($monto_total, 2, '.', ',');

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
    $taxes_value = number_format((($monto_total / 1.13) * 0.13), 5, '.', '');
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
    $total_non_taxable = number_format($sub_total, 2, '.', ',');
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
if ($muni_emisor == "") {

    echo "<div class='mensajeerror'>El Municipio de Emisor es obligatorio, por favor agregarlo o modificarlo en el sistema.</div>";

    exit();
}



if ($depto_emisor == "") {

    echo "<div class='mensajeerror'>El Departamento del Emisor no posee un valor valido, por favor modfiicarlo o agregarlo en el sistema.</div>";

    exit();
}



if ($complemento == "") {

    echo "<div class='mensajeerror'>La Dirección del Emisor no posee un valor valido, por favor modfiicarla o agregarla en el sistema.</div>";

    exit();
}



if ($nit == "") {

    echo "<div class='mensajeerror'>El NIT del Emisor no posee un valor valido, por favor modfiicarlo o agregarlo en el sistema.</div>";

    exit();
}



if ($nrc == "") {

    echo "<div class='mensajeerror'>El NRC del Emisor no posee un valor valido, por favor modfiicarlo o agregarlo en el sistema.</div>";

    exit();
}



if ($nombre_emisor == "") {

    echo "<div class='mensajeerror'>El Nombre del Emisor no posee un valor valido, por favor modfiicarlo o agregarlo en el sistema.</div>";

    exit();
}



if ($cod_actividad == "") {

    echo "<div class='mensajeerror'>El Código de Actividad del Emisor no posee un valor valido, por favor modfiicarlo o agregarlo en el sistema.</div>";

    exit();
}



if ($desc_actividad == "") {

    echo "<div class='mensajeerror'>La Descrfipción del Emisor no posee un valor valido, por favor modfiicarlo o agregarlo en el sistema.</div>";

    exit();
}



if ($tel_emisor == "") {

    echo "<div class='mensajeerror'>El Telefono del Emisor no posee un valor valido, por favor modfiicarlo o agregarlo en el sistema.</div>";

    exit();
}



if ($mail_emisor == "") {

    echo "<div class='mensajeerror'>El Email del Emisor no posee un valor valido, por favor modfiicarlo o agregarlo en el sistema.</div>";

    exit();
}



if ($nom_comercial == "") {

    echo "<div class='mensajeerror'>El Nombre Comercial del Emisor no posee un valor valido, por favor modfiicarlo o agregarlo en el sistema.</div>";

    exit();
}

if ($tipo_estblisment == "") {
    echo "<div class='mensajeerror'>El Tipo de Establecimiento del Emisor no posee un valor valido, por favor modfiicarlo o agregarlo en el sistema.</div>";
    exit();
}
if ($cod_act_receptor == "") {

    echo "<div class='mensajeerror'>";
    echo "El Código de Actividad del Receptor es obligatorio, por favor agregarlo o modificarlo en Cx o Cliente.<br /><br />";

    if ($data_cliente2 < 1) {
        echo "<a href='../../../sistema/index.php?acc=go_to_mod&pid=$id_pte_cli' target='_blank'>Modificar Paciente</a>";
    } else {
        echo "<a href='../../index.php?acc=vFormModCliente&id=$id_pte_cli' target='_blank'>Modificar Cliente</a>";
    }
    echo "</div>";

    exit();
}



if ($muni_receptor == "") {

    echo "<div class='mensajeerror'>";
    echo "El Municipio del Receptor no posee un valor valido, por favor modfiicarlo en Cx o Cliente.<br /><br />";

    if ($data_cliente2 < 1) {
        echo "<a href='../../../sistema/index.php?acc=go_to_mod&pid=$id_pte_cli' target='_blank'>Modificar Paciente</a>";
    } else {
        echo "<a href='../../index.php?acc=vFormModCliente&id=$id_pte_cli' target='_blank'>Modificar Cliente</a>";
    }
    echo "</div>";

    exit();
}



if ($depto_receptor == "") {

    echo "<div class='mensajeerror'>";
    echo "El Departamento del Receptor no posee un valor valido, por favor modfiicarlo en CX o Cliente.<br /><br />";

    if ($data_cliente2 < 1) {
        echo "<a href='../../../sistema/index.php?acc=go_to_mod&pid=$id_pte_cli' target='_blank'>Modificar Paciente</a>";
    } else {
        echo "<a href='../../index.php?acc=vFormModCliente&id=$id_pte_cli' target='_blank'>Modificar Cliente</a>";
    }
    echo "</div>";

    exit();
}



if ($direccion_receptor == "") {

    echo "<div class='mensajeerror'>";
    echo "La Dirección del Receptor es obligatoria, por favor agregarla o modificarla en Cx o Cliente.<br /><br />";

    if ($data_cliente2 < 1) {
        echo "<a href='../../../sistema/index.php?acc=go_to_mod&pid=$id_pte_cli' target='_blank'>Modificar Paciente</a>";
    } else {
        echo "<a href='../../index.php?acc=vFormModCliente&id=$id_pte_cli' target='_blank'>Modificar Cliente</a>";
    }
    echo "</div>";

    exit();
}



if ($nrc_receptor == "") {

    echo "<div class='mensajeerror'>";
    echo "El Numero de Registro del Receptor es obligatorio, por favor agregarlo o modificarlo en Cx o Cliente.<br /><br />";

    if ($data_cliente2 < 1) {
        echo "<a href='../../../sistema/index.php?acc=go_to_mod&pid=$id_pte_cli' target='_blank'>Modificar Paciente</a>";
    } else {
        echo "<a href='../../index.php?acc=vFormModCliente&id=$id_pte_cli' target='_blank'>Modificar Cliente</a>";
    }
    echo "</div>";

    exit();
}



if ($mail_receptor == "") {

    echo "<div class='mensajeerror'>";
    echo "El Email del Receptor no posee un valor valido, por favor modfiicarlo en Cx o Cliente.<br /><br />";

    if ($data_cliente2 < 1) {
        echo "<a href='../../../sistema/index.php?acc=go_to_mod&pid=$id_pte_cli' target='_blank'>Modificar Paciente</a>";
    } else {
        echo "<a href='../../index.php?acc=vFormModCliente&id=$id_pte_cli' target='_blank'>Modificar Cliente</a>";
    }
    echo "</div>";

    exit();
}



if ($nit_receptor == "") {

    echo "<div class='mensajeerror'>";
    echo "El NIT del Receptor no posee un valor valido, por favor modfiicarlo en Cx o Cliente.<br /><br />";

    if ($data_cliente2 < 1) {
        echo "<a href='../../../sistema/index.php?acc=go_to_mod&pid=$id_pte_cli' target='_blank'>Modificar Paciente</a>";
    } else {
        echo "<a href='../../index.php?acc=vFormModCliente&id=$id_pte_cli' target='_blank'>Modificar Cliente</a>";
    }
    echo "</div>";

    exit();
}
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
// var_dump($recipient);
// exit();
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
        $precio_item            = number_format($data5['precio'], 2, '.', '');
        // if ($tipo_item == "s") { //Servicio
        //     $iva_del_item = number_format(((($precio_item * 1) / 1.13) * 0.13), 5, '.', ',');
        //     // $iva_del_item = ($precio_item / 1.13) * 0.13;
        //     $iva_del_item = number_format($iva_del_item, 2, '.', '');
        //     $total_sin_iva = number_format(($precio_item - $iva_del_item), 5, '.', '');
        //     // $total_sin_iva  = $total_sin_iva = number_format(($total_sin_iva * $cantidad_item), 2, '.', '');
        //     if ($id_item == 0 && $codigo_item == "") {
        //         $nombre_servicio = $nombre_item;
        //     } else {
        //         $nombre_servicio = $obj->nombreServicioPorId($conx, $id_item);
        //     }
        //     agregarItemCCF1($line_items, $item_number++, $nombre_servicio, $total_sin_iva, $cantidad_item, 2);
        //     // $iva_total = $iva_total + $iva_del_item;
        //     $iva_total = ($iva_total + ($iva_del_item * $cantidad_item));
        //     $c1 = number_format(($total_sin_iva * $cantidad_item), 2, '.', '');
        // }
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
            $iva_total = ($iva_total + ($iva_del_item * $cantidad_item));
            //pruebas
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
// echo "$id, $ambiente, $tipo_dte, $numero_control, $codigo_generacion, $tipo_modelo, 
// $tipo_operacion, $fecha_emision, $hora_emision, $tipo_moneda, $tipo_contingencia, 
// $motivo_contingencia, $doc_relacionado, $otros_documento, $venta_tercero, $nit, $nrc, 
// $nombre_emisor, $cod_actividad, $desc_actividad, $tel_emisor, $mail_emisor, $nom_comercial, 
// $tipo_estblisment, $cod_estable_mh, $cod_estable, $cod_punto_venta_mh, $cod_punto_venta, 
// $muni_emisor, $depto_emisor, $complemento, $cod_act_receptor, $direccion_receptor, $nrc_receptor, 
// $desc_act_receptor, $mail_receptor, $tipo_documento, $nombre_receptor, $tel_receptor, 
// $num_doc_receptor, $operation_condition, $iva_total, $saldo_favor, $num_pago_electronico, 
// $total_no_sujeto, $taxes, $monto_letras, $total_excenta, $sub_total_ventas, $total_gravada, 
// $monto_total_operacion, $non_subject_discount, $exempt_discount, $taxable_discount, 
// $discount_percentage, $total_discount, $subtotal, $vat_perception, $income_withholding, 
// $total_non_taxable, $total_playable, $period, $ternm, $amount, $code, $reference, 
// $documento_entrega, $nombre_recibe, $observaciones, $placa_vehiculo, $nombre_entrega, 
// $documento_recibe, $apendice, $firma_respuesta, $sello, $version_respuesta, 
// $ambiente_respuesta, $versionApp_respuesta, $estado_respuesta, $codigoGeneracion_respuesta,
//  $selloRecibido_respuesta, $fhProcesamiento_respuesta, $clasificaMsg_respuesta, 
//  $codigoMsg_respuesta, $descripcionMsg_respuesta, $usuarioconectado";
// exit();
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
// echo "<pre>";
// echo "id: $id\n";
// echo "ambiente: $ambiente\n";
// echo "tipo_dte: $tipo_dte\n";
// echo "numero_control: $numero_control\n";
// echo "codigo_generacion: $codigo_generacion\n";
// echo "tipo_modelo: $tipo_modelo\n";
// echo "tipo_operacion: $tipo_operacion\n";
// echo "fecha_emision: $fecha_emision\n";
// echo "hora_emision: $hora_emision\n";
// echo "tipo_moneda: $tipo_moneda\n";
// echo "tipo_contingencia: $tipo_contingencia\n";
// echo "motivo_contingencia: $motivo_contingencia\n";
// echo "doc_relacionado: ";
// print_r($doc_relacionado);
// echo "\n";
// echo "otros_documento: ";
// print_r($otros_documento);
// echo "\n";
// echo "venta_tercero: ";
// print_r($venta_tercero);
// echo "\n";
// echo "nit: $nit\n";
// echo "nrc: $nrc\n";
// echo "nombre_emisor: $nombre_emisor\n";
// echo "cod_actividad: $cod_actividad\n";
// echo "desc_actividad: $desc_actividad\n";
// echo "tel_emisor: $tel_emisor\n";
// echo "mail_emisor: $mail_emisor\n";
// echo "nom_comercial: $nom_comercial\n";
// echo "tipo_estblisment: $tipo_estblisment\n";
// echo "cod_estable_mh: $cod_estable_mh\n";
// echo "cod_estable: $cod_estable\n";
// echo "cod_punto_venta_mh: $cod_punto_venta_mh\n";
// echo "cod_punto_venta: $cod_punto_venta\n";
// echo "muni_emisor: $muni_emisor\n";
// echo "depto_emisor: $depto_emisor\n";
// echo "complemento: $complemento\n";
// echo "cod_act_receptor: $cod_act_receptor\n";
// echo "direccion_receptor: $direccion_receptor\n";
// echo "nrc_receptor: $nrc_receptor\n";
// echo "desc_act_receptor: $desc_act_receptor\n";
// echo "mail_receptor: $mail_receptor\n";
// echo "tipo_documento: $tipo_documento\n";
// echo "nombre_receptor: $nombre_receptor\n";
// echo "tel_receptor: $tel_receptor\n";
// echo "num_doc_receptor: $num_doc_receptor\n";
// echo "operation_condition: $operation_condition\n";
// echo "iva_total: $iva_total\n";
// echo "saldo_favor: $saldo_favor\n";
// echo "num_pago_electronico: $num_pago_electronico\n";
// echo "total_no_sujeto: $total_no_sujeto\n";
// echo "taxes: ";
// print_r($taxes);
// echo "\n";
// echo "monto_letras: $monto_letras\n";
// echo "total_excenta: $total_excenta\n";
// echo "sub_total_ventas: $sub_total_ventas\n";
// echo "total_gravada: $total_gravada\n";
// echo "monto_total_operacion: $monto_total_operacion\n";
// echo "non_subject_discount: $non_subject_discount\n";
// echo "exempt_discount: $exempt_discount\n";
// echo "taxable_discount: $taxable_discount\n";
// echo "discount_percentage: $discount_percentage\n";
// echo "total_discount: $total_discount\n";
// echo "subtotal: $subtotal\n";
// echo "vat_perception: $vat_perception\n";
// echo "income_withholding: $income_withholding\n";
// echo "total_non_taxable: $total_non_taxable\n";
// echo "total_playable: $total_playable\n";
// echo "period: $period\n";
// echo "ternm: $ternm\n";
// echo "amount: $amount\n";
// echo "code: $code\n";
// echo "reference: $reference\n";
// echo "documento_entrega: $documento_entrega\n";
// echo "nombre_recibe: $nombre_recibe\n";
// echo "observaciones: $observaciones\n";
// echo "placa_vehiculo: $placa_vehiculo\n";
// echo "nombre_entrega: $nombre_entrega\n";
// echo "documento_recibe: $documento_recibe\n";
// echo "apendice: $apendice\n";
// echo "firma_respuesta: $firma_respuesta\n";
// echo "sello: $sello\n";
// echo "version_respuesta: $version_respuesta\n";
// echo "ambiente_respuesta: $ambiente_respuesta\n";
// echo "versionApp_respuesta: $versionApp_respuesta\n";
// echo "estado_respuesta: $estado_respuesta\n";
// echo "codigoGeneracion_respuesta: $codigoGeneracion_respuesta\n";
// echo "selloRecibido_respuesta: $selloRecibido_respuesta\n";
// echo "fhProcesamiento_respuesta: $fhProcesamiento_respuesta\n";
// echo "clasificaMsg_respuesta: $clasificaMsg_respuesta\n";
// echo "codigoMsg_respuesta: $codigoMsg_respuesta\n";
// echo "descripcionMsg_respuesta: $descripcionMsg_respuesta\n";
// echo "usuarioconectado: $usuarioconectado\n";
// echo "</pre>";
// exit();
$credenciales = $obj->obtenerCredencialesPorUsuario($conx, $usuarioconectado);
$user_api = $credenciales['usuario'];
$pass_api = $credenciales['pwd'];

$user = [
    "username" => $user_api,
    "password" => $pass_api
];

$userdata = json_encode($user, JSON_PRETTY_PRINT);
$json_data = json_encode($data, JSON_PRETTY_PRINT);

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
    echo "<div class='mensajeerror'>Error al enviar la solicitud.</div>";
    exit();
} else {
    $respuesta_decodificada = json_decode($respuesta, true);
    $token = $respuesta_decodificada['token'];

    $url2 = 'http://143.198.235.185/DTE/CF';
    $opciones2 = [
        'http' => [
            'method' => 'POST',
            'header' => [
                'Content-Type: application/json',
                'Authorization: Bearer ' . $token
            ],
            'content' => $json_data
        ]
    ];

    $contexto2 = stream_context_create($opciones2);
    $respuesta2 = file_get_contents($url2, false, $contexto2);

    if ($respuesta2 === false) {
        // 1. Extraer el status code del header especial de PHP
        if (isset($http_response_header) && is_array($http_response_header)) {
            // La primera línea suele ser "HTTP/1.1 200 OK" o similar
            preg_match('{HTTP\/\S*\s(\d{3})}', $http_response_header[0], $matches);
            $status_code = $matches[1] ?? 'Desconocido';
        } else {
            $status_code = 'No disponible';
        }

        $error = error_get_last();
        echo "<div class='mensajeerror'>";
        echo "Error al enviar la solicitud.<br />";
        echo "HTTP Status Code: $status_code<br />"; // Ahora ya tiene valor

        if ($error) {
            echo "Error Message: " . $error['message'] . "<br />";
        }
        echo "</div>";
        exit();
    } else {

        // Decodificar la respuesta JSON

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
            // $firma_respuesta = 'firma';

            // $sello = 1;

            // $version_respuesta = 'version';

            // $ambiente_respuesta = 'ambiente';

            // $versionApp_respuesta = 'versionApp';

            // $estado_respuesta = 'PROCESADO';

            // $codigoGeneracion_respuesta = 'codigoGeneracion';

            // $selloRecibido_respuesta = 'selloRecibido';

            // $fhProcesamiento_respuesta = 'fhProcesamiento';

            // $clasificaMsg_respuesta = 'clasificaMsg';

            // $codigoMsg_respuesta = 'codigoMsg';

            // $descripcionMsg_respuesta = 'descripcionMsg';

            if ($estado_respuesta == "PROCESADO") {
                // Imprimir variables antes de la consulta
                $obj->IngresarDteFacturaProcesada(
                    $conx,
                    $id,
                    $ambiente,
                    $tipo_dte,
                    $numero_control,
                    $codigo_generacion,
                    $tipo_modelo,
                    $tipo_operacion,
                    $fecha_emision,
                    $hora_emision,
                    $tipo_moneda,
                    $tipo_contingencia,
                    $motivo_contingencia,
                    $doc_relacionado,
                    $otros_documento,
                    $venta_tercero,
                    $nit,
                    $nrc,
                    $nombre_emisor,
                    $cod_actividad,
                    $desc_actividad,
                    $tel_emisor,
                    $mail_emisor,
                    $nom_comercial,
                    $tipo_estblisment,
                    $cod_estable_mh,
                    $cod_estable,
                    $cod_punto_venta_mh,
                    $cod_punto_venta,
                    $muni_emisor,
                    $depto_emisor,
                    $complemento,
                    $cod_act_receptor,
                    $direccion_receptor,
                    $nrc_receptor,
                    $desc_act_receptor,
                    $mail_receptor,
                    $tipo_documento,
                    $nombre_receptor,
                    $tel_receptor,
                    $nit_receptor,
                    $operation_condition,
                    $iva_total,
                    $saldo_favor,
                    $num_pago_electronico,
                    $total_no_sujeto,
                    $taxes,
                    $monto_letras,
                    $total_excenta,
                    $sub_total_ventas,
                    $total_gravada,
                    $monto_total_operacion,
                    $non_subject_discount,
                    $exempt_discount,
                    $taxable_discount,
                    $discount_percentage,
                    $total_discount,
                    $subtotal,
                    $vat_perception,
                    $income_withholding,
                    $total_non_taxable,
                    $total_playable,
                    $period,
                    $ternm,
                    $amount,
                    $code,
                    $reference,
                    $documento_entrega,
                    $nombre_recibe,
                    $observaciones,
                    $placa_vehiculo,
                    $nombre_entrega,
                    $documento_recibe,
                    $apendice,
                    $firma_respuesta,
                    $sello,
                    $version_respuesta,
                    $ambiente_respuesta,
                    $versionApp_respuesta,
                    $estado_respuesta,
                    $codigoGeneracion_respuesta,
                    $selloRecibido_respuesta,
                    $fhProcesamiento_respuesta,
                    $clasificaMsg_respuesta,
                    $codigoMsg_respuesta,
                    $descripcionMsg_respuesta,
                    $usuarioconectado
                );
                $resultado5 = $obj->ObtenerIDFacturaDteProcesada($conx);
                while ($data5 = $resultado5->fetch_array()) {
                    $id_facturacion_dte = $data5['id'];
                }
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

                $item_number = 1;
                if ($tipo_venta == "" || $tipo_venta == "Gravada") {
                    $aca = $obj->cargarContenidoFactura($conx, $id);
                    foreach ($aca as $aca2) {
                        $facturaid_item         = $aca2['facturaid'];
                        $id_item                = $aca2['item'];
                        $codigo_item            = $aca2['codigo'];
                        $nombre_item            = $aca2['nombre'];
                        $tipo_item              = $aca2['tipoitem'];
                        $cantidad_item          = $aca2['cantidad'];
                        $precio_item            = number_format($aca2['precio'], 2, '.', '');
                        $precioglobal = $precio_item * $cantidad_item;
                        $precioglobal = number_format($precioglobal, 2, '.', '');
                        if ($tipo_item == "s") { //Servicio
                            $iva_del_item = number_format(((($precio_item * 1) / 1.13) * 0.13), 2, '.', ',');
                            $total_sin_iva = number_format(($precio_item - $iva_del_item), 2, '.', '');
                            if ($id_item == 0 && $codigo_item == "") {
                                $nombre_servicio = $nombre_item;
                            } else {
                                $nombre_servicio = $obj->nombreServicioPorId($conx, $id_item);
                            }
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
                            0.00,
                            0.00,
                            0.00,
                            0.00,
                            null,
                            $precio_item,
                            $precioglobal,
                            0.00,
                            0.00,
                            2
                        );
                    }
                } else if ($tipo_venta == "" || $tipo_venta == "No Gravada") {
                    $aca = $obj->cargarContenidoFactura($conx, $id);
                    foreach ($aca as $aca2) {
                        $facturaid_item         = $aca2['facturaid'];
                        $id_item                = $aca2['item'];
                        $codigo_item            = $aca2['codigo'];
                        $nombre_item            = $aca2['nombre'];
                        $tipo_item              = $aca2['tipoitem'];
                        $cantidad_item          = $aca2['cantidad'];
                        $precio_item            = number_format($aca2['precio'], 2, '.', '');
                        $precioglobal = $precio_item * $cantidad_item;
                        $precioglobal = number_format($precioglobal, 2, '.', '');
                        if ($tipo_item == "s") { //Servicio
                            $iva_del_item = number_format(((($precio_item * 1) / 1.13) * 0.13), 2, '.', ',');
                            $total_sin_iva = number_format(($precio_item - $iva_del_item), 2, '.', '');
                            if ($id_item == 0 && $codigo_item == "") {
                                $nombre_servicio = $nombre_item;
                            } else {
                                $nombre_servicio = $obj->nombreServicioPorId($conx, $id_item);
                            }
                        }
                        $obj->IngresarCuerpoDteFacturaProcesada(
                            $conx,
                            $id_facturacion_dte,
                            $tax_code,
                            $descripcion_item,
                            $unidad_medida,
                            $codigo,
                            $cantidad_item,
                            $$item_number++,
                            $tributos,
                            0.00,
                            $precio_item,
                            0.00,
                            0.00,
                            0.00,
                            null,
                            $precioglobal,
                            0.00,
                            0.00,
                            0.00,
                            2
                        );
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
