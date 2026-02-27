<?php

function numero_a_letras($numero)
{

    // Arrays con las palabras para números

    $unidades = array("", "uno", "dos", "tres", "cuatro", "cinco", "seis", "siete", "ocho", "nueve");

    $decenas = array("", "diez", "veinte", "treinta", "cuarenta", "cincuenta", "sesenta", "setenta", "ochenta", "noventa");

    $especiales = array("once", "doce", "trece", "catorce", "quince", "dieciséis", "diecisiete", "dieciocho", "diecinueve");

    $centenas = array("", "ciento", "doscientos", "trescientos", "cuatrocientos", "quinientos", "seiscientos", "setecientos", "ochocientos", "novecientos");



    // Función auxiliar para convertir números menores a 1000

    function convertir_grupo($n, $unidades, $decenas, $especiales, $centenas)
    {

        $resultado = "";

        if ($n >= 100) {

            $resultado .= $centenas[intval($n / 100)] . " ";

            $n %= 100;
        }

        if ($n >= 20) {

            $resultado .= $decenas[intval($n / 10)] . " ";

            $n %= 10;
        } elseif ($n >= 11 && $n <= 19) {

            $resultado .= $especiales[$n - 11] . " ";

            $n = 0;
        } elseif ($n == 10) {

            $resultado .= "diez ";

            $n = 0;
        }

        if ($n > 0 && $n < 10) {

            $resultado .= $unidades[$n] . " ";
        }

        return trim($resultado);
    }



    // Convertir el número a string y separar parte entera y decimal

    $numero_str = strval($numero);

    $partes = explode('.', $numero_str);

    $entero = intval($partes[0]);

    $decimal = isset($partes[1]) ? intval($partes[1]) : 0;



    // Convertir la parte entera

    if ($entero == 0) {

        $resultado = "cero";
    } else {

        $resultado = "";

        if ($entero >= 1000000) {

            $millones = intval($entero / 1000000);

            $resultado .= convertir_grupo($millones, $unidades, $decenas, $especiales, $centenas) . " millón" . ($millones > 1 ? "es " : " ");

            $entero %= 1000000;
        }

        if ($entero >= 1000) {

            $miles = intval($entero / 1000);

            $resultado .= convertir_grupo($miles, $unidades, $decenas, $especiales, $centenas) . " mil ";

            $entero %= 1000;
        }

        if ($entero > 0) {

            $resultado .= convertir_grupo($entero, $unidades, $decenas, $especiales, $centenas) . " ";
        }

        $resultado = trim($resultado);
    }



    // Convertir la parte decimal

    if ($decimal > 0) {

        $resultado .= " con " . convertir_grupo($decimal, $unidades, $decenas, $especiales, $centenas) . " centavos";
    }



    return ucfirst(trim($resultado));
}



//-----------------------------------------------------------------------------------------------------------------------------------------------



function generarUUIDConGuiones()
{

    // Genera un UUID único

    $uuid = md5(uniqid(mt_rand(), true));



    // Formatea el UUID con guiones

    $uuidFormateado = substr($uuid, 0, 8) . '-' .

        substr($uuid, 8, 4) . '-' .

        substr($uuid, 12, 4) . '-' .

        substr($uuid, 16, 4) . '-' .

        substr($uuid, 20, 12);



    return $uuidFormateado;
}



//-----------------------------------------------------------------------------------------------------------------------------------------------



// Funciones para agregar un ítem a $line_items Consumidor Final



//Gravada

function agregarItem1(&$line_items, $item_number, $description, $unit_price, $precioglobal, $quantity, $item_type, $vat_item)
{
    $c1 = $unit_price * $quantity;
    $c1 = number_format($c1, 2, '.', '');
    $vat_item = number_format($vat_item, 2, '.', '');
    $line_items[] = [

        "item_number" => $item_number,

        "item_code" => null,

        "unit_of_measure" => 59,

        "unit_price" => $unit_price,

        "discount_amount" => 0,

        "purchase_amount" => $precioglobal,

        "description" => $description,

        "quantity" => $quantity,

        "item_type" => $item_type,

        "tax_code" => null,

        "taxes" => null,

        "non_taxable" => 0,

        "suggested_retail_price" => 0,

        "document_number" => null,

        "taxable_amount" => $c1,

        "exempt_amount" => 0,

        "non_subject_amount" => 0,

        "vat_item" => $vat_item

    ];
}
//Gravada Notas de Credito
function agregarItem1notasCredito(&$line_items, $item_number, $description, $unit_price, $quantity, $item_type, $documentnumber)
{

    $calculos1 = number_format(((doubleval($unit_price) / 1.13) * intval($quantity)), 2, '.', '');
    $line_items[] = [
        "item_number" => $item_number,
        "item_code" => null,
        "unit_of_measure" => 99,
        "unit_price" => $calculos1,
        "discount_amount" => 0,
        "purchase_amount" => null,
        "description" => $description,
        "quantity" => $quantity,
        "item_type" => $item_type,
        "tax_code" => null,
        "taxes" => [
            "20"
        ],
        "non_taxable" => null,
        "suggested_retail_price" => null,
        "document_number" => $documentnumber,
        "taxable_amount" => $calculos1,
        "exempt_amount" => 0,
        "non_subject_amount" => 0,
        "vat_item" => null
    ];
}

//Gravada Notas de debito
function agregarItem1notasDebito(&$line_items, $item_number, $description, $unit_price, $quantity, $item_type, $documentnumber)
{
    //$calculos1 = doubleval($unit_price) * intval($quantity);
    $calculos1 = number_format(((doubleval($unit_price) / 1.13) * intval($quantity)), 2, '.', '');
    $line_items[] = [
        "item_number" => $item_number,
        "item_code" => null,
        "unit_of_measure" => 99,
        "unit_price" => $calculos1,
        "discount_amount" => 0,
        "purchase_amount" => null,
        "description" => $description,
        "quantity" => $quantity,
        "item_type" => $item_type,
        "tax_code" => null,
        "taxes" => [
            "20"
        ],
        "non_taxable" => null,
        "suggested_retail_price" => null,
        "document_number" => $documentnumber,
        "taxable_amount" => $calculos1,
        "exempt_amount" => 0,
        "non_subject_amount" => 0,
        "vat_item" => null
    ];
}

//No Gravada

function agregarItem2(&$line_items, $item_number, $description, $unit_price, $quantity, $item_type)
{
    $line_items[] = [
        "item_number" => $item_number,
        "item_code" => null,
        "unit_of_measure" => 59,
        "unit_price" => $unit_price,
        "discount_amount" => 0,
        "purchase_amount" => $unit_price,
        "description" => $description,
        "quantity" => $quantity,
        "item_type" => $item_type,
        "tax_code" => null,
        "taxes" => null,
        "non_taxable" => 0,
        "suggested_retail_price" => 0,
        "document_number" => null,
        "taxable_amount" => 0,
        "exempt_amount" => 0,
        "non_subject_amount" => $unit_price,
        "vat_item" => 0
    ];
}

//Dedicuble - Gravada
function agregarItem5(&$line_items, $item_number, $unit_of_mesure, $description, $unit_price, $quantity, $item_type, $vat_item)
{

    $line_items[] = [

        "item_number" => $item_number,

        "item_code" => null,

        "unit_of_measure" => $unit_of_mesure,

        "unit_price" => $unit_price,

        "discount_amount" => 0,

        "purchase_amount" => $unit_price,

        "description" => $description,

        "quantity" => $quantity,

        "item_type" => $item_type,

        "tax_code" => null,

        "taxes" => null,

        "non_taxable" => 0,

        "suggested_retail_price" => 0,

        "document_number" => null,

        "taxable_amount" => $unit_price,

        "exempt_amount" => 0,

        "non_subject_amount" => 0,

        "vat_item" => $vat_item

    ];
}



//Deducible - No Gravada

function agregarItem6(&$line_items, $item_number, $unit_of_mesure, $description, $unit_price, $quantity, $item_type)
{

    $line_items[] = [

        "item_number" => $item_number,

        "item_code" => null,

        "unit_of_measure" => $unit_of_mesure,

        "unit_price" => $unit_price,

        "discount_amount" => 0,

        "purchase_amount" => null,

        "description" => $description,

        "quantity" => $quantity,

        "item_type" => $item_type,

        "tax_code" => null,

        "taxes" => null,

        "non_taxable" => $unit_price,

        "suggested_retail_price" => 0,

        "document_number" => null,

        "taxable_amount" => null,

        "exempt_amount" => 0,

        "non_subject_amount" => 0,

        "vat_item" => 0

    ];
}



//Excenta

function agregarItem3(&$line_items, $item_number, $description, $unit_price, $quantity, $item_type)
{

    $line_items[] = [

        "item_number" => $item_number,

        "item_code" => null,

        "unit_of_measure" => 59,

        "unit_price" => $unit_price,

        "discount_amount" => 0,

        "purchase_amount" => null,

        "description" => $description,

        "quantity" => $quantity,

        "item_type" => $item_type,

        "tax_code" => null,

        "taxes" => null,

        "non_taxable" => 0,

        "suggested_retail_price" => 0,

        "document_number" => null,

        "taxable_amount" => 0,

        "exempt_amount" => $unit_price,

        "non_subject_amount" => 0,

        "vat_item" => 0

    ];
}



//No Sujeta

function agregarItem4(&$line_items, $item_number, $description, $unit_price, $quantity, $item_type)
{

    $line_items[] = [

        "item_number" => $item_number,

        "item_code" => null,

        "unit_of_measure" => 59,

        "unit_price" => $unit_price,

        "discount_amount" => 0,

        "purchase_amount" => null,

        "description" => $description,

        "quantity" => $quantity,

        "item_type" => $item_type,

        "tax_code" => null,

        "taxes" => null,

        "non_taxable" => 0,

        "suggested_retail_price" => 0,

        "document_number" => null,

        "taxable_amount" => 0,

        "exempt_amount" => 0,

        "non_subject_amount" => $unit_price,

        "vat_item" => 0

    ];
}



//-----------------------------------------------------------------------------------------------------------------------------------------------



// function generarCodigoFactura($tipo_dte, $id_factura)
// {

//     // Formato base del código de factura

//     $formato = "DTE-XX-M001P001-000000000000000";



//     // Asegurarse de que el tipo de DTE tenga exactamente 2 dígitos

//     $tipo_dte_formateado = str_pad($tipo_dte, 2, '0', STR_PAD_LEFT);



//     // Convertir el ID de la factura a una cadena de 8 dígitos

//     $id_formateado = str_pad($id_factura, 8, '0', STR_PAD_LEFT);



//     // Reemplazar el "XX" en el formato con el tipo de DTE formateado

//     $codigo_factura = substr_replace($formato, $tipo_dte_formateado, 4, 2);



//     // Reemplazar los últimos 8 dígitos del formato con el ID formateado

//     $codigo_factura = substr_replace($codigo_factura, $id_formateado, -8);



//     return $codigo_factura;
// }
// function generarCodigoFactura($tipo_dte, $id_factura, $num_control_a_asignar)
// {
//     date_default_timezone_set('America/El_Salvador');

//     $anio_actual = date('Y');

//     $num_control_formatear = $num_control_a_asignar;

//     if ($anio_actual == '2025') {

//         $formato = "DTE-XX-M001P001-000000000000000";

//         $tipo_dte_formateado = str_pad($tipo_dte, 2, '0', STR_PAD_LEFT);

//         $id_formateado = str_pad($id_factura, 8, '0', STR_PAD_LEFT);

//         $codigo_factura = substr_replace($formato, $tipo_dte_formateado, 4, 2);

//         $codigo_factura = substr_replace($codigo_factura, $id_formateado, -8);

//         return $codigo_factura;
//     } else {

//         $formato = "DTE-XX-M001P001-000000000000000";

//         $tipo_dte_formateado = str_pad($tipo_dte, 2, '0', STR_PAD_LEFT);

//         $id_formateado = str_pad($num_control_formatear, 8, '0', STR_PAD_LEFT);

//         $codigo_factura = substr_replace($formato, $tipo_dte_formateado, 4, 2);

//         $codigo_factura = substr_replace($codigo_factura, $id_formateado, -8);

//         return $codigo_factura;
//     }
// }
function generarCodigoFactura($tipo_dte, $num_control)
{
    $formato = "DTE-XX-M001P001-000000000000000";

    $tipo_dte_formateado = str_pad($tipo_dte, 2, '0', STR_PAD_LEFT);
    $num_control_formateado = str_pad($num_control, 15, '0', STR_PAD_LEFT);

    $codigo = substr_replace($formato, $tipo_dte_formateado, 4, 2);
    $codigo = substr_replace($codigo, $num_control_formateado, -15);

    return $codigo;
}

//-----------------------------------------------------------------------------------------------------------------------------------------------



// Funciones para agregar un ítem a $line_items CCF



//Gravada

function agregarItemCCF1(&$line_items, $item_number, $description, $unit_price, $quantity, $item_type)
{
    $c1 = $unit_price * $quantity;
    $c1 = number_format($c1, 2, '.', '');
    $line_items[] = [

        "item_number" => $item_number,

        "item_code" => null,

        "unit_of_measure" => 59,

        "unit_price" => $unit_price,

        "discount_amount" => 0,

        "purchase_amount" => $unit_price,

        "description" => $description,

        "quantity" => $quantity,

        "item_type" => $item_type,

        "tax_code" => null,

        "taxes" => ["20"],

        "non_taxable" => 0,

        "suggested_retail_price" => 0,

        "document_number" => null,

        "taxable_amount" => $c1,

        "exempt_amount" => 0,

        "non_subject_amount" => 0,

        "vat_item" => 0

    ];
}



//No Gravada

function agregarItemCCF2(&$line_items, $item_number, $description, $unit_price, $quantity, $item_type)
{

    $line_items[] = [

        "item_number" => $item_number,

        "item_code" => null,

        "unit_of_measure" => 59,

        "unit_price" => $unit_price,

        "discount_amount" => 0,

        "purchase_amount" => null,

        "description" => $description,

        "quantity" => $quantity,

        "item_type" => $item_type,

        "tax_code" => null,

        "taxes" => ["20"],

        "non_taxable" => $unit_price,

        "suggested_retail_price" => 0,

        "document_number" => null,

        "taxable_amount" => null,

        "exempt_amount" => 0,

        "non_subject_amount" => 0,

        "vat_item" => 0

    ];
}



//Deducible - Gravada

function agregarItemCCF5(&$line_items, $item_number, $unit_of_mesure, $description, $unit_price, $quantity, $item_type)
{

    $line_items[] = [

        "item_number" => $item_number,

        "item_code" => null,

        "unit_of_measure" => $unit_of_mesure,

        "unit_price" => $unit_price,

        "discount_amount" => 0,

        "purchase_amount" => $unit_price,

        "description" => $description,

        "quantity" => $quantity,

        "item_type" => $item_type,

        "tax_code" => null,

        "taxes" => ["20"],

        "non_taxable" => 0,

        "suggested_retail_price" => 0,

        "document_number" => null,

        "taxable_amount" => $unit_price,

        "exempt_amount" => 0,

        "non_subject_amount" => 0,

        "vat_item" => 0

    ];
}



//Deducible - No Gravada

function agregarItemCCF6(&$line_items, $item_number, $unit_of_mesure, $description, $unit_price, $quantity, $item_type)
{

    $line_items[] = [

        "item_number" => $item_number,

        "item_code" => null,

        "unit_of_measure" => $unit_of_mesure,

        "unit_price" => $unit_price,

        "discount_amount" => 0,

        "purchase_amount" => null,

        "description" => $description,

        "quantity" => $quantity,

        "item_type" => $item_type,

        "tax_code" => null,

        "taxes" => ["20"],

        "non_taxable" => $unit_price,

        "suggested_retail_price" => 0,

        "document_number" => null,

        "taxable_amount" => null,

        "exempt_amount" => 0,

        "non_subject_amount" => 0,

        "vat_item" => 0

    ];
}



//-----------------------------------------------------------------------------------------------------------------------------------------------------------------------



function quitarGuiones($texto)
{

    return str_replace('-', '', $texto);
}

function numero_a_letras2($numero)
{
    // Arrays con las palabras para números
    $unidades = array("", "uno", "dos", "tres", "cuatro", "cinco", "seis", "siete", "ocho", "nueve");
    $decenas = array("", "diez", "veinte", "treinta", "cuarenta", "cincuenta", "sesenta", "setenta", "ochenta", "noventa");
    $especiales = array("once", "doce", "trece", "catorce", "quince", "dieciséis", "diecisiete", "dieciocho", "diecinueve");
    $centenas = array("", "ciento", "doscientos", "trescientos", "cuatrocientos", "quinientos", "seiscientos", "setecientos", "ochocientos", "novecientos");

    // Función auxiliar para convertir números menores a 1000
    function convertir_grupo2($n, $unidades, $decenas, $especiales, $centenas)
    {
        $resultado = "";
        if ($n >= 100) {
            $resultado .= $centenas[intval($n / 100)] . " ";
            $n %= 100;
        }
        if ($n >= 20) {
            $resultado .= $decenas[intval($n / 10)] . " ";
            $n %= 10;
        } elseif ($n >= 11 && $n <= 19) {
            $resultado .= $especiales[$n - 11] . " ";
            $n = 0;
        } elseif ($n == 10) {
            $resultado .= "diez ";
            $n = 0;
        }
        if ($n > 0 && $n < 10) {
            $resultado .= $unidades[$n] . " ";
        }
        return trim($resultado);
    }

    // Convertir el número a string y separar parte entera y decimal
    $numero_str = strval($numero);
    $partes = explode('.', $numero_str);
    $entero = intval($partes[0]);
    $decimal = isset($partes[1]) ? intval($partes[1]) : 0;

    // Convertir la parte entera
    if ($entero == 0) {
        $resultado = "cero";
    } else {
        $resultado = "";
        if ($entero >= 1000000) {
            $millones = intval($entero / 1000000);
            $resultado .= convertir_grupo2($millones, $unidades, $decenas, $especiales, $centenas) . " millón" . ($millones > 1 ? "es " : " ");
            $entero %= 1000000;
        }
        if ($entero >= 1000) {
            $miles = intval($entero / 1000);
            $resultado .= convertir_grupo2($miles, $unidades, $decenas, $especiales, $centenas) . " mil ";
            $entero %= 1000;
        }
        if ($entero > 0) {
            $resultado .= convertir_grupo2($entero, $unidades, $decenas, $especiales, $centenas) . " ";
        }
        $resultado = trim($resultado);
    }

    // Convertir la parte decimal
    if ($decimal > 0) {
        $resultado .= " con " . convertir_grupo2($decimal, $unidades, $decenas, $especiales, $centenas) . " centavos";
    }

    return ucfirst(trim($resultado));
}

function validarFechaEnMesActual($fecha)
{
    // Convertir la fecha ingresada a objeto DateTime
    $fechaObjeto = DateTime::createFromFormat('Y-m-d', $fecha);

    // Si el formato es inválido, retorna -1 (error)
    if (!$fechaObjeto) {
        return -1; // Opcional: manejo de error
    }
    $fechaObjeto->setTime(0, 0, 0);

    // Obtener primer y último día del mes actual
    $primerDiaMes = new DateTime('first day of this month');
    $ultimoDiaMes = new DateTime('last day of this month');
    $primerDiaMes->setTime(0, 0, 0);
    $ultimoDiaMes->setTime(23, 59, 59);

    // Retorna 0 (mismo mes) o 1 (mes diferente)
    return ($fechaObjeto >= $primerDiaMes && $fechaObjeto <= $ultimoDiaMes) ? 0 : 1;
}

//Para procesar dte 
//separe ambas funciones porque daba error al procesar mas de 1 dte a la vez
function convertir_grupo3($n, $unidades, $decenas, $especiales, $centenas)
{
    $resultado = "";
    if ($n >= 100) {
        $resultado .= $centenas[intval($n / 100)] . " ";
        $n %= 100;
    }
    if ($n >= 20) {
        $resultado .= $decenas[intval($n / 10)] . " ";
        $n %= 10;
    } elseif ($n >= 11 && $n <= 19) {
        $resultado .= $especiales[$n - 11] . " ";
        $n = 0;
    } elseif ($n == 10) {
        $resultado .= "diez ";
        $n = 0;
    }
    if ($n > 0 && $n < 10) {
        $resultado .= $unidades[$n] . " ";
    }
    return trim($resultado);
}

function numero_a_letras3($numero)
{
    $unidades = array("", "uno", "dos", "tres", "cuatro", "cinco", "seis", "siete", "ocho", "nueve");
    $decenas = array("", "diez", "veinte", "treinta", "cuarenta", "cincuenta", "sesenta", "setenta", "ochenta", "noventa");
    $especiales = array("once", "doce", "trece", "catorce", "quince", "dieciséis", "diecisiete", "dieciocho", "diecinueve");
    $centenas = array("", "ciento", "doscientos", "trescientos", "cuatrocientos", "quinientos", "seiscientos", "setecientos", "ochocientos", "novecientos");

    $numero_str = strval($numero);
    $partes = explode('.', $numero_str);
    $entero = intval($partes[0]);
    $decimal = isset($partes[1]) ? intval($partes[1]) : 0;

    $resultado = "";
    if ($entero == 0) {
        $resultado = "cero";
    } else {
        if ($entero >= 1000000) {
            $millones = intval($entero / 1000000);
            $resultado .= convertir_grupo3($millones, $unidades, $decenas, $especiales, $centenas) . " millón" . ($millones > 1 ? "es " : " ");
            $entero %= 1000000;
        }
        if ($entero >= 1000) {
            $miles = intval($entero / 1000);
            $resultado .= convertir_grupo3($miles, $unidades, $decenas, $especiales, $centenas) . " mil ";
            $entero %= 1000;
        }
        if ($entero > 0) {
            $resultado .= convertir_grupo3($entero, $unidades, $decenas, $especiales, $centenas) . " ";
        }
        $resultado = trim($resultado);
    }

    if ($decimal > 0) {
        $resultado .= " con " . convertir_grupo3($decimal, $unidades, $decenas, $especiales, $centenas) . " centavos";
    }

    return ucfirst(trim($resultado));
}
