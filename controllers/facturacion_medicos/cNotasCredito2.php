<?php
session_start();
$usuarioconectado = $_SESSION['vsUser'];
if (isset($_POST['id'])) {
    require('../../models/conexion-latin1.php');
    require('../../models/facturacion_medicos/mFacturacionMedicos.php');
    require('functions_fact_electronica.php');
    $obj = new mFacturacionMedicos();
    //Datos por POST
    $id = $_POST['id'];
    $unit_price = $_POST['monto'];
    $anio_inicio_correlativo = 2026;
    $anio_actual_inicio = date("Y") . '-01-01';
    $anio_actual_fin = date("Y") . '-12-31';
    $anio_actual = (int) date("Y");
    //-----------------------------------------//
    $tipoDte = 05;
    $uuid = generarUUIDConGuiones();
    $uuid = strtoupper($uuid);
    // $codigo_factura = generarCodigoFactura($tipoDte, $id);
    if ($anio_actual >= $anio_inicio_correlativo) {

        $anio_actual_inicio = $anio_actual . '-01-01';
        $anio_actual_fin    = $anio_actual . '-12-31';

        $query_num_nc = "
                SELECT num_nc
                FROM facturacion_medicos
                WHERE fechaimpresion BETWEEN ? AND ?
                ORDER BY num_nc DESC
                LIMIT 1";

        $stmt_num_control = $conx->prepare($query_num_nc);
        $stmt_num_control->bind_param("ss", $anio_actual_inicio, $anio_actual_fin);
        $stmt_num_control->execute();

        $resultado_num_control = $stmt_num_control->get_result();

        $ultimo_valor = 0;
        if ($resultado_num_control->num_rows > 0) {
            $fila = $resultado_num_control->fetch_assoc();
            $ultimo_valor = (int) $fila['num_nc'];
        }

        $stmt_num_control->close();

        $num_control_a_asignar = $ultimo_valor + 1;

        $codigo_factura = generarCodigoFactura($tipoDte, $num_control_a_asignar);
    } else {
        $codigo_factura = generarCodigoFactura($tipoDte, $id);
    }
    //-----------------------------------------//
    $resultado1 = $obj->ObtenerFacturacionDteID($conx, $id);
    while ($data1 = $resultado1->fetch_array()) {
        $fecha_emision_dte = $data1['fecha_emision'];
        $codigo_generacion_dte = $data1['codigo_generacion'];
    }
    $tipo_venta = $obj->obtenerTipoVenta($conx, $id);
    //-----------------------------------------//
    $resultado2     = $obj->seleccionarFacturaPorID($conx, $id);
    $cliente        = $resultado2['cliente'];           //id de cliente
    $tipocliente    = $resultado2['tipocliente'];       //np o p
    $paciente       = $resultado2['paciente'];          //nombre del paciente
    $pid            = $resultado2['pid'];               //id del paciente
    $tipofactura    = $resultado2['tipofactura'];       //tipo de factura
    $tipopago       = $resultado2['tipopago'];          //tipo de pago
    $descuento      = $resultado2['descuento'];         //descuento
    $fecha          = $resultado2['fecha'];             //fecha de factura
    $retencion      = $resultado2['retencion'];         //retencion
    $usuario        = $resultado2['usuario'];           //usuario que creo la factura
    //-----------------------------------------//
    if ($tipocliente == "" && $cliente == 0) {
        $mostrarcliente = $paciente;
    } else {
        $mostrarcliente = $obj->seleccionarCliente($conx, $cliente);
    }
    //-----------------------------------------//
    $monto_total = null;
    $monto_total = $obj->seleccionarMontoFactura($conx, $id);
    $monto_total = number_format($monto_total, 2, '.', '');

    if ($retencion == "s") {
        $retencion      = $monto_total * 0.01;
        $monto_total    = $monto_total - $retencion;
    }
    if ($descuento > 0) {
        $monto_total = $monto_total - $descuento;
    }
    //-----------------------------------------//
    $resultado3 = $obj->seleccionarEmisores($conx, $usuario);
    foreach ($resultado3 as $data3) {
        $nombre                     = $data3['nombre'];
        $nit                        = $data3['nit'];
        $nrc                        = $data3['nrc'];
        $codigo_actividad           = $data3['codigo_actividad'];
        $descripcion_actividad      = $data3['descripcion_actividad'];
        $telefono                   = $data3['telefono'];
        $correo                     = $data3['correo'];
        $nombre_comercial           = $data3['nombre_comercial'];
        $tipo_establecimiento       = $data3['tipo_establecimiento'];
        $complemento                = $data3['complemento'];
        $departamento               = $data3['departamento'];
        $municipio                  = $data3['municipio'];
        $codigo_est_mh              = $data3['codigo_est_mh'];
        $codigo_est                 = $data3['codigo_est'];
        $codigo_punto_venta_mh      = $data3['codigo_punto_venta_mh'];
        $codigo_punto_venta         = $data3['codigo_punto_venta'];
    }
    //-----------------------------------------//
    $data_cliente = $obj->seleccionarClientePrivadoPorId($conx, $cliente);
    if (empty($data_cliente)) {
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
            $codigo_actividad_receptor          = null;
            $actividad_economica_receptor       = null;
        }
    } else {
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
        $codigo_actividad_receptor               = $data_cliente['codigo_actividad'] ?? '';
        $actividad_economica_receptor            = $data_cliente['actividad_economica'] ?? '';
    }
    //-----------------------------------------//
    $resultado4 = $obj->ObtenerDepartamentosDte($conx);
    while ($data4 = $resultado4->fetch_array()) {
        $codigo_depto = $data4['codigo'];
        $id_depto = $data4['id'];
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
        $resultado5 = $obj->ObtenerMunicipiosDte($conx, $depto_id);
        while ($data5 = $resultado5->fetch_array()) {
            $codigo_muni = $data5['codigo'];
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
    //-----------------------------------------//
    $consulta_ambiente = $obj->consultarAmbiente($conx, $usuarioconectado);
    $ambiente = null;
    if ($consulta_ambiente == 0) {
        $ambiente = "00";
    } else if ($consulta_ambiente == 1) {
        $ambiente = "01";
    } else {
        $ambiente = "00";
    }
    // $ambiente = "00";
    $tipo_dte = "05";
    $numero_control = $codigo_factura;
    $codigo_generacion = $uuid;
    $tipo_modelo = 1;
    $tipo_operacion = 1;
    date_default_timezone_set('America/El_Salvador');
    $fecha_emision = date("Y-m-d");
    $hora_emision = date("H:i:s");
    $tipo_moneda = "USD";
    $tipo_contingencia = null;
    $motivo_contingencia = null;
    $doc_relacionado = null;
    $otros_documento = null;
    $venta_tercero = null;
    //-----------------------------------------//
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
    //-----------------------------------------//
    $cod_act_receptor = $codigo_actividad_receptor;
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
    //-----------------------------------------//
    $line_items     = [];
    $item_number    = 1;
    $descripcion    = "Devolución en $nom_comercial";
    $quantity       = 1;
    $item_type      = 1;
    $unit_price     = number_format($unit_price, 2, '.', '');
    if ($tipo_venta == "" || $tipo_venta == "Gravada") {
        agregarItem1notasCredito($line_items, $item_number++, $descripcion, $unit_price, $quantity, $item_type, $codigo_generacion_dte);
    }
    $calculos1 = number_format(doubleval($unit_price) * intval($quantity), 2, '.', '');
    $calculos3 = number_format($unit_price / 1.13, 2, '.', '');
    $iva = number_format(($unit_price - $calculos3), 2, '.', '');
    $monto_letras = numero_a_letras($calculos1);
    $monto_letras = $monto_letras . " US$ Dólares";
    //-----------------------------------------//
    if (empty($unit_price)) {
        echo "<div class='mensajeerror'>Ingrese por favor un monto a descontar.</div>";
        exit();
    }
    if (!filter_var($unit_price, FILTER_VALIDATE_FLOAT)) {
        echo "<div class='mensajeerror'>El monto ingresado no es válido. Solo se permiten números (enteros o con decimales).</div>";
        exit();
    }
    if ($unit_price > $monto_total) {
        echo "<div class='mensajeerror'>No puedes descontar mas del monto de la factura.</div>";
        exit();
    }
    //-----------------------------------------//
    if ($muni_emisor == "") {
        echo "<div class='mensajeerror'>El Municipio del Emisor es obligatorio, por favor agregarlo o modificarlo en el sistema.</div>";
        exit();
    }
    if ($depto_emisor == "") {
        echo "<div class='mensajeerror'>El Departamento del Emisor es obligatorio, por favor agregarlo o modificarlo en el sistema.</div>";
        exit();
    }
    if ($complemento == "") {
        echo "<div class='mensajeerror'>La Dirección del Emisor es obligatoria, por favor agregarla o modificarla en el sistema.</div>";
        exit();
    }
    if ($nit == "") {
        echo "<div class='mensajeerror'>El NIT del Emisor es obligatorio, por favor agregarlo o modificarlo en el sistema.</div>";
        exit();
    }
    if ($nrc == "") {
        echo "<div class='mensajeerror'>El NRC del Emisor es obligatorio, por favor agregarlo o modificarlo en el sistema.</div>";
        exit();
    }
    if ($nombre_emisor == "") {
        echo "<div class='mensajeerror'>El Nombre del Emisor es obligatorio, por favor agregarlo o modificarlo en el sistema.</div>";
        exit();
    }
    if ($cod_actividad == "") {
        echo "<div class='mensajeerror'>El Código de Actividad del Emisor es obligatorio, por favor agregarlo o modificarlo en el sistema.</div>";
        exit();
    }
    if ($tel_emisor == "") {
        echo "<div class='mensajeerror'>El Telefono del Emisor es obligatorio, por favor agregarlo o modificarlo en el sistema.</div>";
        exit();
    }
    if ($mail_emisor == "") {
        echo "<div class='mensajeerror'>El Correo del Emisor es obligatorio, por favor agregarlo o modificarlo en el sistema.</div>";
        exit();
    }
    if ($nom_comercial == "") {
        echo "<div class='mensajeerror'>El Nombre Comercial del Emisor es obligatorio, por favor agregarlo o modificarlo en el sistema.</div>";
        exit();
    }
    if ($tipo_estblisment == "") {
        echo "<div class='mensajeerror'>El Tipo de Establecimiento del Emisor es obligatorio, por favor agregarlo o modificarlo en el sistema.</div>";
        exit();
    }
    //-----------------------------------------//
    if ($nombre_receptor == "") {
        echo "<div class='mensajeerror'>El nombre del receptor es obligatorio, por favor agregarlo o modificarlo en el sistema.</div>";
        exit();
    }
    if ($direccion_receptor == "") {
        echo "<div class='mensajeerror'>La dirección del receptor es obligatorio, por favor agregarlo o modificarlo en el sistema.</div>";
        exit();
    }
    if ($tel_receptor == "") {
        echo "<div class='mensajeerror'>El telefono del receptor es obligatorio, por favor agregarlo o modificarlo en el sistema.</div>";
        exit();
    }
    if ($mail_receptor == "") {
        echo "<div class='mensajeerror'>La dirección de correo electronico del receptor es obligatorio, por favor agregarlo o modificarlo en el sistema.</div>";
        exit();
    }
    if ($num_doc_receptor == "") {
        echo "<div class='mensajeerror'>El numero de documento del receptor es obligatorio, por favor agregarlo o modificarlo en el sistema.</div>";
        exit();
    }
    if ($muni_receptor == "") {
        echo "<div class='mensajeerror'>La ciudad del receptor es obligatorio, por favor agregarlo o modificarlo en el sistema.</div>";
        exit();
    }
    if ($depto_receptor == "") {
        echo "<div class='mensajeerror'>El departamento del receptor es obligatorio, por favor agregarlo o modificarlo en el sistema.</div>";
        exit();
    }
    $related_document = [
        [
            "document_type" => "03",
            "generation_type" => 1,
            "document_number" => $codigo_generacion_dte,
            "issue_date" => $fecha_emision_dte
        ]
    ];
    $issuer = [
        "tax_id" => $nit,
        "registration_number" => $nrc,
        "name" => $nombre_emisor,
        "activity_code" => $cod_actividad,
        "activity_description" => $desc_actividad,
        "business_name" => $nom_comercial,
        "establishment_type" => "20",
        "mh_establishment_code" => $cod_estable_mh,
        "establishment_code" => $cod_estable,
        "mh_point_of_sale_code" => $cod_punto_venta_mh,
        "point_of_sale_code" => $cod_punto_venta,
        "address" => [
            "municipality" => $muni_emisor,
            "department" => $depto_emisor,
            "complement" => $complemento
        ],
        "phone" => $tel_emisor,
        "email" => $mail_emisor
    ];
    $recipient = [
        "tax_id" => quitarGuiones($nitcliente),
        "registration_number" => quitarGuiones($nrfcliente),
        "name" => $nombre_receptor,
        "activity_code" => $cod_act_receptor,
        "business_name" => null,
        "address" => [
            "municipality" => $muni_receptor,
            "department" => $depto_receptor,
            "complement" => $direccion_receptor
        ],
        "activity_description" => $actividad_economica_receptor,
        "email" => $mail_receptor,
        "phone" => $tel_receptor,
        "document_type" => null,
        "document_number" => null,
        "other_documents" => null
    ];
    $summary = [
        "total_discount" => 0,
        "subtotal" => $calculos3,
        "income_withholding" => 0,
        "total_payable" => $calculos1,
        "amount_in_words" => $monto_letras,
        "operation_condition" => 1,
        "payments" => null,
        "balance_in_favor" => null,
        "electronic_payment_number" => null,
        "non_subject_total" => 0,
        "taxes" => [
            [
                "code" => "20",
                "description" => "Impuesto al Valor Agregado 13%",
                "value" => $iva
            ]
        ],
        "exempt_total" => 0,
        "subtotal_sales" => $calculos3,
        "taxable_total" => $calculos3,
        "total_operation_amount" => $calculos1,
        "non_subject_discount" => 0,
        "exempt_discount" => 0,
        "taxable_discount" => 0,
        "discount_percentage" => null,
        "total_non_taxable" => null,
        "vat_perception" => 0
    ];
    $extension = [
        "delivery_document" => null,
        "receiver_name" => null,
        "observations" => "",
        "vehicle_plate" => null,
        "delivery_name" => null,
        "receiver_document" => null
    ];
    $appendix = null;
    $signature = null;
    $received_seal = null;
    $sealed = false;
    $id_bill = 2;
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
        "excluded_subject" => null,
        "third_party_sales" => null,
        "line_items" => $line_items,
        "summary" => $summary,
        "extension" => $extension,
        "appendix" => $appendix,
        "signature" => $signature,
        "received_seal" => $received_seal,
        "sealed" => $sealed,
        "id_bill" => $id_bill,
        "bill_id" => $id
    ];
    $credenciales = $obj->obtenerCredencialesPorUsuario($conx, $usuarioconectado);
    $user_api = $credenciales['usuario'];
    $pass_api = $credenciales['pwd'];
    $user = [
        "username" => $user_api,
        "password" => $pass_api
    ];
    $userdata = json_encode($user, JSON_PRETTY_PRINT);
    $json_data = json_encode($data, JSON_PRETTY_PRINT);
    // $url = '';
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
        echo "Error al enviar la solicitud.";
    } else {
        $respuesta_decodificada = json_decode($respuesta, true);
        if (json_last_error() === JSON_ERROR_NONE) {
            // echo "<pre>";
            //print_r($respuesta_decodificada["token"]);
            // echo "</pre>";
        } else {
            echo "Error al decodificar la respuesta JSON.";
        }
        $token = $respuesta_decodificada['token'];
        // $url = "";
        $url = "http://143.198.235.185/DTE/NC";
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
            $error = error_get_last();
            echo "Error al enviar la solicitud.\n";
            echo "HTTP Status Code: $status_code\n";
            if ($error) {
                echo "Error Message: " . $error['message'] . "\n";
            }
        } else {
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
                $discount_percentage = 0;
                $item_number = 1;
                $operation_condition = 1;
                $iva_total = $iva;
                $saldo_favor = 0;
                $num_pago_electronico = 0;
                $non_subject_discount = 0;
                $total_no_sujeto = 0;
                $taxes = null;
                $period = null;
                $ternm = null;
                $reference = null;
                $documento_entrega = null;
                $nombre_recibe = null;
                $observaciones = null;
                $placa_vehiculo = null;
                $nombre_entrega = null;
                $documento_recibe = null;
                $apendice = null;
                $code = "01";
                $total_excenta = 0;
                $exempt_discount = 0;
                $taxable_discount = 0;
                $total_discount = 0;
                $vat_perception = 0;
                $income_withholding = 0;
                $total_non_taxable = 0;
                $sub_total = $calculos1;
                $sub_total_numerico = floatval(str_replace(',', '', $sub_total));
                $sub_total_ventas = number_format($calculos3, 2, '.', '');
                $total_gravada = number_format($calculos3, 2, '.', '');
                $monto_total_operacion = number_format($calculos1, 2, '.', '');
                $subtotal = number_format($calculos3, 2, '.', '');
                $amount = number_format($calculos1, 2, '.', '');
                $total_playable = $calculos1;
                if ($estado_respuesta == "PROCESADO") {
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
                        $num_doc_receptor,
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
                    $resultado11 = $obj->ObtenerIDFacturaDteProcesada($conx);
                    while ($data5 = $resultado11->fetch_array()) {
                        $id_facturacion_dte = $data5['id'];
                    }
                    if ($anio_actual >= $anio_inicio_correlativo) {
                        $stmt_update = $conx->prepare("
                                UPDATE facturacion_medicos
                                SET num_nc = ?
                                WHERE id = ?
                            ");
                        $stmt_update->bind_param("ii", $num_control_a_asignar, $id);
                        $stmt_update->execute();
                        $stmt_update->close();
                    }
                    $tax_code = null;
                    $codigo = null;
                    $tributos = null;
                    $unidad_medida = 99;
                    $cantidad_item = 1;
                    $iva_del_item = 0;
                    $descripcion_item = $descripcion;
                    $obj->IngresarCuerpoDteFacturaProcesada(
                        $conx,
                        $id_facturacion_dte,
                        $tax_code,
                        $descripcion_item,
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
                        $unit_price,
                        $unit_price,
                        0.00,
                        0.00,
                        1
                    );
                    $updateee = $obj->updateNcProcesado($conx, $id);
                    echo "1";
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
}
