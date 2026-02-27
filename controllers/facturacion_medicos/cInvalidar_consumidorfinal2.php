<?php
session_start();
require('../../models/conexion-latin1.php');
require('../../models/facturacion_medicos/mFacturacionMedicos.php');
require('functions_fact_electronica.php');
$obj = new mFacturacionMedicos();
$usuario = $_SESSION['vsUser'];
$id = $_POST['id_fact'];
$invalidation_reason = $_POST['razon'];
//---------------//
$resultado1 = $obj->ObtenerFacturacionDteID($conx, $id);
while ($data = $resultado1->fetch_array()) {
    $id_dte = $data['id'];                               //id del dte en la tabla facturacion_dte
    $tax_id = $data['nit'];                                     //nit emisor
    $name = $data['nombre_emisor'];                             //nombre emisor
    $establishment_type = $data['tipo_establecimiento'];        //Tipo de establecimiento.
    $business_name = $data['nombre_comercial'];                 //Nombre comercial
    $phone = $data['telefono_emisor'];                          //Telefono del emisor
    $email = $data['correo_emisor'];                            //Correo del emisor
    $mh_establishment_code = $data['codigo_est_mh'];            //Codigo de establecimiento del Ministerio de Hacienda
    $establishment_code = $data['codigo_est'];                  //Codigo de establecimiento
    $mh_point_of_sale_code = $data['codigo_punto_venta_mh'];    //Codigo punto de venta del Ministerio de Hacienda
    $point_of_sale_code = $data['codigo_punto_venta'];          //Codigo punto de venta
    $document_type = $data['tipo_dte'];                         //Tipo de documento del dte
    $generation_code = $data['codigo_generacion'];              //Codigo de generación del dte
    $received_seal = $data['sello_recibido'];                   //Sello de recibido del MH
    $control_number = $data['numero_control'];                  //Numero de control del dte
    $issue_date = $data['fecha_emision'];                       //Fecha de emisión
    $vat_amount = number_format($data['total_iva'], 2, '.', ''); //Iva total de summary
    $recipient_document_type = $data['tipo_documento'];         //Tipo de documento del receptor
    $recipient_document_number = $data['num_documento'];        //Numero de documento del receptor
    $recipient_name = $data['nombre'];                          //Nombre del receptor
    $recipient_phone = $data['telefono'];                       //Telefono del receptor
    $recipient_email = $data['correo_receptor'];                //Correo del receptor
}

///----------------//
$uuid = generarUUIDConGuiones();
$generationcode = strtoupper($uuid);
$invalidation_date = date("Y-m-d");
date_default_timezone_set('America/El_Salvador');
$invalidation_time = date("H:i:s");

$mh_establishment_code = empty($mh_establishment_code) ? null : $mh_establishment_code;
$establishment_code = empty($establishment_code) ? null : $establishment_code;
$mh_point_of_sale_code = empty($mh_point_of_sale_code) ? null : $mh_point_of_sale_code;
$point_of_sale_code = empty($point_of_sale_code) ? null : $point_of_sale_code;

$recipient_generation_code = null;

$responsible_name = $name;
$responsible_document_type = "36";
$responsible_document_number = $tax_id;
$requester_name = $name;
$requester_document_type = "36";
$requester_document_number = $tax_id;
//----------------------------------Armar el contenido de JSON------------------------------------
$consulta_ambiente = $obj->consultarAmbiente($conx, $usuario);
$ambiente = null;
if ($consulta_ambiente == 0) {
    $ambiente = "00";
} else if ($consulta_ambiente == 1) {
    $ambiente = "01";
} else {
    $ambiente = "00";
}
$identification = [
    "version" => 2,
    "environment" => $ambiente,
    "generation_code" => $generationcode,
    "invalidation_date" => $invalidation_date,
    "invalidation_time" => $invalidation_time
];

$issuer = [
    "tax_id" => $tax_id,
    "name" => $name,
    "establishment_type" => $establishment_type,
    "business_name" => $business_name,
    "phone" => $phone,
    "email" => $email,
    "mh_establishment_code" => $mh_establishment_code,
    "establishment_code" => $establishment_code,
    "mh_point_of_sale_code" => $mh_point_of_sale_code,
    "point_of_sale_code" => $point_of_sale_code
];
$document = [
    "document_type" => $document_type,
    "generation_code" => $generation_code,
    "received_seal" => $received_seal,
    "control_number" => $control_number,
    "issue_date" => $issue_date,
    "vat_amount" => $vat_amount,
    "recipient_generation_code" => $recipient_generation_code,
    "recipient_document_type" => $recipient_document_type,
    "recipient_document_number" => $recipient_document_number,
    "recipient_name" => $recipient_name,
    "recipient_phone" => $recipient_phone,
    "recipient_email" => $recipient_email
];
$reason = [
    "invalidation_type" => 2,
    "invalidation_reason" => $invalidation_reason,
    "responsible_name" => $responsible_name,
    "responsible_document_type" => $responsible_document_type,
    "responsible_document_number" => $responsible_document_number,
    "requester_name" => $requester_name,
    "requester_document_type" => $requester_document_type,
    "requester_document_number" => $requester_document_number
];

// Crear el array con la estructura deseada
$data = [
    "identification" => $identification,
    "issuer" => $issuer,
    "document" => $document,
    "reason" => $reason,
    "id_bill" => 3
];
// var_dump($data);
// exit();
$credenciales = $obj->obtenerCredencialesPorUsuario($conx, $usuario);
$user_api = $credenciales['usuario'];
$pass_api = $credenciales['pwd'];
$user = [
    "username" => $user_api,
    "password" => $pass_api
];
//Convertir en el array de user y password para la autenticación en JSON.
$userdata = json_encode($user, JSON_PRETTY_PRINT);

// Convertir el array a JSON
$json_data = json_encode($data, JSON_PRETTY_PRINT);
//------------------------------------------------------------------------------------------------

// URL de la autenticación de la API
$url = 'http://143.198.235.185/auth/login';
// $url = '';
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

// Enviar la solicitud y obtener la respuesta
$respuesta = file_get_contents($url, false, $contexto);

$respuesta === true;
if ($respuesta === false) {
    echo "<div class='mensajeerror'>Error al enviar la solicitud.</div>";
    exit();
} else {
    // Decodificar la respuesta JSON
    $respuesta_decodificada = json_decode($respuesta, true);

    //Token de autenticación para la API.
    $token = $respuesta_decodificada['token'];

    //URL de la API
    $url = "http://143.198.235.185/INV/FCF";
    // $url = '';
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

    // Enviar la solicitud y obtener la respuesta
    $respuesta = file_get_contents($url, false, $contexto);

    $respuesta === true;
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
        // Decodificar la respuesta JSON
        $respuesta_decodificada = json_decode($respuesta, true);

        if (json_last_error() === JSON_ERROR_NONE) {
            // Asignar cada valor a una variable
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
            // $estado_respuesta = "PROCESADO";
            if ($estado_respuesta == "PROCESADO") {
                $obj->InvalidarDteFacturaProcesada($conx, $version_respuesta, $ambiente_respuesta, $versionApp_respuesta, $estado_respuesta, $codigoGeneracion_respuesta, $selloRecibido_respuesta, $fhProcesamiento_respuesta, $clasificaMsg_respuesta, $codigoMsg_respuesta, $descripcionMsg_respuesta, $usuario, $id_dte);

                $obj->InvalidarFacturaProcesadaDte($conx, $id);

                //Enviar correo de confirmación de invalidación al cliente.
                $mensaje = <<<MEN
                        <font face='arial'>
                           $business_name<br />
                            Facturación Electrónica<br /><br />

                            Estimado cliente: $recipient_name<br />
                            Tu DTE $generation_code fue invalidado.<br />
                            Número de Control: $control_number
                        </font>
                    MEN;

                $to = $recipient_email;
                $cc = "facturacionhinterlap@gmail.com";
                $subject = "Invalidación de DTE " . $generation_code;
                $from = "facturaempresasunidas@intercirugia.com";
                $mailsend = mail("$to", "$subject", "$mensaje", "From:$from\r\nReply-To:$to\r\nCc:$cc\r\nMIME-Version: 1.0\r\nContent-type: text/html; charset=utf-8");
                echo "1";
            } else {
                echo "<div class='mensajeerror'>";
                echo "La Factura no ha sido invalidada.<br /><br />";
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
