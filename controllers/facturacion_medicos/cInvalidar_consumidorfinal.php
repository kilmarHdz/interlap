<?php
session_start();
$usuario_conectado  = $_SESSION['vsUser'];
require('../../models/conexion-latin1.php');
require('../../models/facturacion_medicos/mFacturacionMedicos.php');
require('functions_fact_electronica.php');
$obj = new mFacturacionMedicos();
//Id de la factura por get
$id =  $_GET['idfactura'];
// echo "ID de factura es: $id";
$resultado1 = $obj->ObtenerFacturacionDteID($conx, $id);
while ($data = $resultado1->fetch_array()) {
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

    // Imprimir todos los datos para depuración
    // echo "<pre>";
    // echo "tax_id: $tax_id\n";
    // echo "name: $name\n";
    // echo "establishment_type: $establishment_type\n";
    // echo "business_name: $business_name\n";
    // echo "phone: $phone\n";
    // echo "email: $email\n";
    // echo "mh_establishment_code: $mh_establishment_code\n";
    // echo "establishment_code: $establishment_code\n";
    // echo "mh_point_of_sale_code: $mh_point_of_sale_code\n";
    // echo "point_of_sale_code: $point_of_sale_code\n";
    // echo "document_type: $document_type\n";
    // echo "generation_code: $generation_code\n";
    // echo "received_seal: $received_seal\n";
    // echo "control_number: $control_number\n";
    // echo "issue_date: $issue_date\n";
    // echo "vat_amount: $vat_amount\n";
    // echo "recipient_document_type: $recipient_document_type\n";
    // echo "recipient_document_number: $recipient_document_number\n";
    // echo "recipient_name: $recipient_name\n";
    // echo "recipient_phone: $recipient_phone\n";
    // echo "recipient_email: $recipient_email\n";
    // echo "</pre>";
}

//--//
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
//--//
$consulta_ambiente = $obj->consultarAmbiente($conx, $usuario_conectado);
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
    "invalidation_reason" => "Error en los datos del documento",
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
//Crear el array con los datos de la autenticación.
$user = [
    "username" => "interlap",
    "password" => "123"
];

//Convertir en el array de user y password para la autenticación en JSON.
$userdata = json_encode($user, JSON_PRETTY_PRINT);

// Convertir el array a JSON
$json_data = json_encode($data, JSON_PRETTY_PRINT);
//------------------------------------------------------------------------------------------------

// Verificar si se ha solicitado la descarga
if (isset($_GET['download'])) {
    // Definir el nombre del archivo
    $filename = "DTE_INVALIDAR_FACTURACION_MEDICOS.json";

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
    <script type="text/javascript" src="../../assets/js/facturacion_medicos/invalidacion_dte.js"></script>
    <!-- <link rel="stylesheet" href="../../assets/css/facturacion_medicos/vAdd.css"> -->
    <style>
        .recuadrogris {
            background-color: #efefef;
            border: solid 1px #8f8f8f;
            padding: 5px 5px 5px 5px;
            border-radius: 8px;
        }

        .mensajeok {
            width: 190px;
            clear: both;
            background: url(../../assets/images/valid.png) no-repeat left #edfce9;
            border: 1px #cceac4 solid;
            padding: 20px 20px 15px 60px;
        }
    </style>
</head>

<body>
    <div class='recuadrogris' align='center'>
        <h1>Invalidación de Facturación Electrónica</h1>
        <p>INDICACIÓN: Digite la razón de la invalidación en el siguiente campo.</p>
        <a href="?download=true&idfactura=<?php echo $id; ?>" download>
            <button>Descargar JSON</button>
        </a><br /><br />
        <form>
            <input type="hidden" id="id_fact" name="id_fact" value="<?php echo $id; ?>" />
            <table>
                <tr>
                    <td>Motivo:</td>
                </tr>
                <tr>
                    <td>
                        <textarea name="razon" id="razon" rows="5" cols="50"></textarea>
                    </td>
                </tr>
                <tr>
                    <td>
                        <input type='button' name='doinvalidfact' id='doinvalidfact' value='Invalidar Factura' class='botonazul' onclick='invaliddtemh(this.form);'>
                    </td>
                </tr>
            </table>
        </form><br />
        <div id="divmessages"></div>
    </div>
</body>

</html>