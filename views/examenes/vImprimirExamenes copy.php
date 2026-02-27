<?php
ob_start();
session_start();
// Verifica si la variable de sesión está definida
if (!isset($_SESSION['vsUser'])) {
    // Muestra un script para redirigir mediante JavaScript
    echo '<script type="text/javascript">
                                    window.location.href = "../../index.php?acc=vlogin"; 
                                    </script>';
    exit; // Detiene la ejecución
}
require_once("../../models/conexion-latin1.php");
require_once("../../models/examenes/mExamenes.php");
require_once("../../controllers/functions.php");
require("../../views/examenes/FuncionesExamenes.php");
require_once('../../assets/vendor/autoload.php'); // Asegúrate de que esta ruta sea correcta para incluir TCPDF


$Pid = $_GET['pid'];
$OrdenId = $_GET['ordenid'];
$GrupoId = $_GET['grupoid'];

$ElPaciente = mysqli_query($conx, "select nombre1,nombre2,apellido1,apellido2,sexo,fechanac from pacientes where pid='$Pid'");
while ($info = mysqli_fetch_array($ElPaciente)) {
    $Nombre1 = $info['nombre1'];
    $Nombre2 = $info['nombre2'];
    $Apellido1 = $info['apellido1'];
    $Apellido2 = $info['apellido2'];
    $Sexo = $info['sexo'];
    $FechaNac = $info['fechanac'];
}
$FechaNacimiento = new DateTime($FechaNac);
date_default_timezone_set('America/El_Salvador');
$Hoy = new DateTime(); // Fecha actual
$Edad = $FechaNacimiento->diff($Hoy)->y;
$FechaActual = $Hoy->format('d-m-y');

$NombrePaciente = $Nombre1 . ' ' . $Nombre2 . ' ' . $Apellido1 . ' ' . $Apellido2;

$InfoLaboratorio2 = mysqli_query($conx, "select * from laboratorio2 where ordenid='$OrdenId'");
while ($info = mysqli_fetch_array($InfoLaboratorio2)) {
    $Protocolo = $info['protocolo'];
    $TipoDeMuestra = $info['tipo_muestra'];
    $Fecha = $info['fecha'];
    $Doctor = $info['doctor'];
}
$RespuestasExamenes = mysqli_query($conx, "select * from resultados_exams where ordenid='$OrdenId' and grupoid='$GrupoId' and pid='$Pid'");
$Examenes = [];
while ($info = mysqli_fetch_array($RespuestasExamenes)) {
    $Examenes[] = [
        'Examen1' => $info['examen1'],
        'Resultado1' => $info['resultado1'],
        'Examen_Relacionado' => $info['examen_relacionado'],
        'Sensible' => $info['sensible'],
        'Resistente' => $info['resistente']
    ];
}
usort($Examenes, function ($a, $b) {
    return empty($a['Examen_Relacionado']) <=> empty($b['Examen_Relacionado']);
});


$pdf = new TCPDF();
$pdf->SetCreator(PDF_CREATOR);
$pdf->SetAuthor('INTERLAP');
$pdf->SetTitle('Examenes de laboratorio por grupo');
$pdf->SetHeaderData('', '', 'INTERLAP', 'Avenida Masferrer #616, San Salvador');
$pdf->setHeaderFont(array(PDF_FONT_NAME_MAIN, '', 10));
$pdf->setFooterFont(array(PDF_FONT_NAME_DATA, '', 8));
$pdf->SetMargins(15, 30, 15);
$pdf->SetAutoPageBreak(TRUE, PDF_MARGIN_BOTTOM);

$html .='
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PDF</title>
    <style>
        body {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
            font-family: Arial, sans-serif;
            font-size: 12px;
        }

        .image-container {
            width: auto;
        }

        .image-container img {
            width: 80%;
            height: auto;
        }

        .box-container {
            display: flex;
            width: auto;
            gap: 10px;
            /* Reduce el espacio entre las cajas */

        }

        .box {
            text-align: left;
            display: flex;
            flex-direction: column;
            justify-content: center;
            width: 300px;
            /* Establece un ancho fijo */
            min-height: 100px;
            /* Altura mínima */
            padding: 10px;
            border: 2px solid black;
            margin: 5px;
            white-space: nowrap;
        }

        .box p {
            margin: 3px 0;
            /* Reduce el espacio entre los párrafos */
        }

        .contenido-conteiner {
            display: grid;
            width: 100%;
            gap: 10px;
            /* Reduce el espacio entre las cajas */
        }

        .contenido-conteiner .image-container {
            width: auto;
        }

        .contenido-conteiner .image-container img {
            width: 80%;
            height: auto;
        }

        .contenido-conteiner .box-container {
            display: flex;
            width: auto;
            gap: 10px;
            /* Reduce el espacio entre las cajas */

        }

        .contenido-conteiner .box {
            text-align: left;
            display: flex;
            flex-direction: column;
            justify-content: center;
            width: 300px;
            /* Establece un ancho fijo */
            min-height: 100px;
            /* Altura mínima */
            padding: 10px;
            border: 2px solid black;
            margin: 5px;
            white-space: nowrap;
        }

        .contenido-conteiner .box p {
            margin: 3px 0;
            /* Reduce el espacio entre los párrafos */
        }
    </style>
</head>

<body>
    <div class="contenido-conteiner">
    '; 
        $IndexDefault = 1;
        $SaltoDePagina = false;
        $TotalExamenes = count($Examenes);
        $ContadorExamenes = 1;
        $AntibiogramaContador = 1;
        // Estructura de la tabla
        foreach ($Examenes as $examen) {
            $funciones = new FuncionesExamenes;
            $medida = $funciones->Medida($examen['Examen1']);
            $ValorReferencia = $funciones->ValoresDeReferencia($examen['Examen1']);
            $Examen = $examen['Examen1'] . ' - ' . $examen['Examen_Relacionado'];
            switch ($Examen) {
                    //Comienzan los subexamenes de hemograma
                case 'Glóbulos Rojos - Hemograma':
                    $html .= "</div>";
                    $html .= "<div class='image-container'>
                        <img src='../../assets/images/logo1b.png' alt='Imagen Centrada'>
                        </div>
                        <div class='box-container'>
                            <div class='box'>
                                <p><b>Fecha: $FechaActual</p>
                                <p>Nombre: $NombrePaciente</p>
                                <p>Sexo: $Sexo</p>
                                <p>Edad: $Edad años.</b></p>
                            </div>
                            <div class='box'>
                                <p><b>Protocolo: $Protocolo </p>
                                <p>Tipo de muestra: $TipoDeMuestra</p>
                                <p>Fecha de Toma: $Fecha</p>
                                <p>Doctor: $Doctor</b></p>
                            </div>
                        </div>";
                    $html .= "<div class='contenido-conteiner'>";
                    $html .= "<table width='100%' style='border-collapse: collapse; text-align: center; '>";
                    $html .= "<table width='100%' style='border-collapse: collapse; text-align: center; '>";
                    $html .= "<tr>";
                    $html .= "<td colspan='3' style='text-align: center;'><b>RESULTADOS DE EXAMEN DE HEMOGRAMA</b></td>";
                    $html .= "</tr>";
                    $html .= "<tr>";
                    $html .= "<td colspan='3' style='text-align: center;'><b>LÍNEA ROJA</b></td>";
                    $html .= "</tr>";
                    $html .= "<tr>
                    <th width='33%'>PRUEBA</th>
                    <th width='33%'>RESULTADO</th>
                    <th width='33%'>VALORES DE REFERENCIA</th>
                    </tr>";
                    // Agregar fila con los datos
                    $html .= "<tr>";
                    $html .= "<td>" . $examen['Examen1'] . "</td>"; // Prueba
                    $html .= "<td>" . $examen['Resultado1'] . " 10^12/L</td>"; // Resultado
                    $html .= "<td>Hombre: 4.5 - 5.7 / Mujeres: 4.0 - 5.0</td>"; // Valores de referencia
                    $html .= "</tr>";
                    break;
                case 'HT - Hemograma':
                    // Agregar fila con los datos
                    $html .= "<tr>";
                    $html .= "<td>" . $examen['Examen1'] . "</td>"; // Prueba
                    $html .= "<td>" . $examen['Resultado1'] . " %</td>"; // Resultado
                    $html .= "<td>Hombre: 42 - 52 / Mujeres: 37 - 48</td>"; // Valores de referencia
                    $html .= "</tr>";
                    break;
                case 'Hemoglobina - Hemograma':
                    // Agregar fila con los datos
                    $html .= "<tr>";
                    $html .= "<td>" . $examen['Examen1'] . "</td>"; // Prueba
                    $html .= "<td>" . $examen['Resultado1'] . " g/dl</td>"; // Resultado
                    $html .= "<td>Hombres: 13 - 16 / Mujeres: 11.5 - 14.5</td>"; // Valores de referencia
                    $html .= "</tr>";
                    break;
                case 'VCM - Hemograma':
                    // Agregar fila con los datos
                    $html .= "<tr>";
                    $html .= "<td>" . $examen['Examen1'] . "</td>"; // Prueba
                    $html .= "<td>" . $examen['Resultado1'] . " fl</td>"; // Resultado
                    $html .= "<td>Hombres: 86 - 98 / Mujeres: 86 - 98</td>"; // Valores de referencia
                    $html .= "</tr>";
                    break;
                case 'MCH - Hemograma':
                    // Agregar fila con los datos
                    $html .= "<tr>";
                    $html .= "<td>" . $examen['Examen1'] . "</td>"; // Prueba
                    $html .= "<td>" . $examen['Resultado1'] . " pgr</td>"; // Resultado
                    $html .= "<td>Hombres: 27 - 32 / Mujeres: 27 - 32</td>"; // Valores de referencia
                    $html .= "</tr>";
                    break;
                case 'MCHC - Hemograma':
                    // Agregar fila con los datos
                    $html .= "<tr>";
                    $html .= "<td>" . $examen['Examen1'] . "</td>"; // Prueba
                    $html .= "<td>" . $examen['Resultado1'] . " gr/dl</td>"; // Resultado
                    $html .= "<td>Hombres: 33 - 37 / Mujeres: 33 - 37</td>"; // Valores de referencia
                    $html .= "</tr>";
                    break;
                case 'RDW-CV - Hemograma':
                    // Agregar fila con los datos
                    $html .= "<tr>";
                    $html .= "<td>" . $examen['Examen1'] . "</td>"; // Prueba
                    $html .= "<td>" . $examen['Resultado1'] . " %</td>"; // Resultado
                    $html .= "<td></td>"; // Valores de referencia
                    $html .= "</tr>";
                    break;
                case 'RDW-SD - Hemograma':
                    // Agregar fila con los datos
                    $html .= "<tr>";
                    $html .= "<td>" . $examen['Examen1'] . "</td>"; // Prueba
                    $html .= "<td>" . $examen['Resultado1'] . " fl</td>"; // Resultado
                    $html .= "<td>Hombres: 37 - 54 / Mujeres: 37 - 54</td>"; // Valores de referencia
                    $html .= "</tr>";
                    break;
                case 'Glóbulos Blancos - Hemograma':
                    $html .= "<tr>";
                    $html .= "<td colspan='3' style='text-align: center;'><b>LÍNEA BLANCA</b></td>";
                    $html .= "</tr>";
                    // Estructura de la tabla
                    // Agregar fila con los datos
                    $html .= "<tr>";
                    $html .= "<td>" . $examen['Examen1'] . "</td>"; // Prueba
                    $html .= "<td>" . $examen['Resultado1'] . " 10^9/L</td>"; // Resultado
                    $html .= "<td>5.0 - 10.0</td>"; // Valores de referencia
                    $html .= "</tr>";
                    break;
                case 'Granulocitos - Hemograma':
                    // Agregar fila con los datos
                    $html .= "<tr>";
                    $html .= "<td>" . $examen['Examen1'] . "</td>"; // Prueba
                    $html .= "<td>" . $examen['Resultado1'] . " %</td>"; // Resultado
                    $html .= "<td>50 - 65</td>"; // Valores de referencia
                    $html .= "</tr>";
                    break;
                case 'Linfocitos - Hemograma':
                    // Agregar fila con los datos
                    $html .= "<tr>";
                    $html .= "<td>" . $examen['Examen1'] . "</td>"; // Prueba
                    $html .= "<td>" . $examen['Resultado1'] . " %</td>"; // Resultado
                    $html .= "<td>23 - 35</td>"; // Valores de referencia
                    $html .= "</tr>";
                    break;
                case 'Células Medias - Hemograma':
                    // Agregar fila con los datos
                    $html .= "<tr>";
                    $html .= "<td>" . $examen['Examen1'] . "</td>"; // Prueba
                    $html .= "<td>" . $examen['Resultado1'] . " %</td>"; // Resultado
                    $html .= "<td>4 - 8</td>"; // Valores de referencia
                    $html .= "</tr>";
                    break;
                case 'Neutrófilos - Hemograma':
                    $html .= "<tr>";
                    $html .= "<td colspan='3' style='text-align: center;'><b>RECUENTO MANUAL</b></td>";
                    $html .= "</tr>";
                    // Estructura de la tabla
                    // Agregar fila con los datos
                    $html .= "<tr>";
                    $html .= "<td>" . $examen['Examen1'] . "</td>"; // Prueba
                    $html .= "<td>" . $examen['Resultado1'] . " %</td>"; // Resultado
                    $html .= "<td>40 - 60</td>"; // Valores de referencia
                    $html .= "</tr>";
                    break;
                case 'Monocitos - Hemograma':
                    // Agregar fila con los datos
                    $html .= "<tr>";
                    $html .= "<td>" . $examen['Examen1'] . "</td>"; // Prueba
                    $html .= "<td>" . $examen['Resultado1'] . " %</td>"; // Resultado
                    $html .= "<td>1 - 6</td>"; // Valores de referencia
                    $html .= "</tr>";
                    break;
                case 'Eosinófilos - Hemograma':
                    // Agregar fila con los datos
                    $html .= "<tr>";
                    $html .= "<td>" . $examen['Examen1'] . "</td>"; // Prueba
                    $html .= "<td>" . $examen['Resultado1'] . " %</td>"; // Resultado
                    $html .= "<td>0 - 5</td>"; // Valores de referencia
                    $html .= "</tr>";
                    break;
                case 'Basófilos - Hemograma':
                    // Agregar fila con los datos
                    $html .= "<tr>";
                    $html .= "<td>" . $examen['Examen1'] . "</td>"; // Prueba
                    $html .= "<td>" . $examen['Resultado1'] . " %</td>"; // Resultado
                    $html .= "<td>0 - 1</td>"; // Valores de referencia
                    $html .= "</tr>";
                    break;
                case 'Bandas - Hemograma':
                    // Agregar fila con los datos
                    $html .= "<tr>";
                    $html .= "<td>" . $examen['Examen1'] . "</td>"; // Prueba
                    $html .= "<td>" . $examen['Resultado1'] . " %</td>"; // Resultado
                    $html .= "<td>2 - 6</td>"; // Valores de referencia
                    $html .= "</tr>";
                    break;
                case 'Plaquetas - Hemograma':
                    $html .= "<tr>";
                    $html .= "<td colspan='3' style='text-align: center;'><b>LÍNEA PLAQUETARIA</b></td>";
                    $html .= "</tr>";
                    // Estructura de la tabla
                    // Agregar fila con los datos
                    $html .= "<tr>";
                    $html .= "<td>" . $examen['Examen1'] . "</td>"; // Prueba
                    $html .= "<td>" . $examen['Resultado1'] . " 10^9/L</td>"; // Resultado
                    $html .= "<td>150 - 450</td>"; // Valores de referencia
                    $html .= "</tr>";
                    break;
                case 'MVP - Hemograma':
                    // Agregar fila con los datos
                    $html .= "<tr>";
                    $html .= "<td>" . $examen['Examen1'] . "</td>"; // Prueba
                    $html .= "<td>" . $examen['Resultado1'] . " fl</td>"; // Resultado
                    $html .= "<td>6.5 - 12</td>"; // Valores de referencia
                    $html .= "</tr>";
                    break;
                case 'PDW - Hemograma':
                    // Agregar fila con los datos
                    $html .= "<tr>";
                    $html .= "<td>" . $examen['Examen1'] . "</td>"; // Prueba
                    $html .= "<td>" . $examen['Resultado1'] . " %</td>"; // Resultado
                    $html .= "<td>10 - 16</td>"; // Valores de referencia
                    $html .= "</tr>";
                    break;
                case 'PCT - Hemograma':
                    // Agregar fila con los datos
                    $html .= "<tr>";
                    $html .= "<td>" . $examen['Examen1'] . "</td>"; // Prueba
                    $html .= "<td>" . $examen['Resultado1'] . " %</td>"; // Resultado
                    $html .= "<td>0.11 - 0.6</td>"; // Valores de referencia
                    $html .= "</tr>";
                    $html .= "<tr>";
                    $html .= "<td colspan='3' style='text-align: center;'><b>FIN DE LOS RESULTADOS PARA HEMOGRAMA</b></td>";
                    $html .= "</tr>";
                    $html .= "</table>";
                    // Contenedor de la imagen con un `div` de 100% de ancho y `clear: both;` para evitar que flote a la derecha
                    $html .= "<div style='width: 100%; display: flex; justify-content: space-evenly; align-items: center; margin-top: 20px;'>
                        <img src='../../assets/images/sello2.png' alt='Imagen Centrada' style='width: 120px;'>
                        <img src='../../assets/images/sello1.png' alt='Imagen Centrada' style='width: 120px;'>
                        <img src='../../assets/images/firma.png' alt='Imagen Centrada' style='width: 120px;'>
                    </div>";
                    $html .= "<div style='width: 100%; display: flex; justify-content: space-evenly; align-items: center; margin-top: 0px;'>
                        <img src='../../assets/images/pie2.png' alt='Imagen Centrada' style='width: 100%;'>
                    </div>
                    </div>";
                    $SaltoDePagina = true;
                    //Fin de los resultados de hemograma
                    break;
                    //Comienza el examen general de orina
                case 'Color - EXAMEN GENERAL DE ORINA':
                    $html .= "<div class='image-container'>
                    <img src='../../assets/images/logo1b.png' alt='Imagen Centrada'>
                    </div>
                    <div class='box-container'>
                        <div class='box'>
                            <p><b>Fecha: $FechaActual</p>
                            <p>Nombre: $NombrePaciente</p>
                            <p>Sexo: $Sexo</p>
                            <p>Edad: $Edad años.</b></p>
                        </div>
                        <div class='box'>
                            <p><b>Protocolo: $Protocolo </p>
                            <p>Tipo de muestra: $TipoDeMuestra</p>
                            <p>Fecha de Toma: $Fecha</p>
                            <p>Doctor: $Doctor</b></p>
                        </div>
                    </div>";
                    $html .= "<div class='contenido-conteiner'>";
                    $html .= "<table width='100%' style='border-collapse: collapse; text-align: center; '>";
                    $html .= "<tr>";
                    $html .= "<td colspan='3' style='text-align: center;'><b>RESULTADOS DE EL EXAMEN GENERAL DE ORINA</b></td>";
                    $html .= "</tr>";
                    $html .= "<tr>";
                    $html .= "<td colspan='3' style='text-align: center;'><b>EXAMEN FISICO-QUIMICO</b></td>";
                    $html .= "</tr>";
                    $html .= "<tr>";
                    $html .= "<tr>
                    <th width='33%'>PRUEBA</th>
                    <th width='33%'>RESULTADO</th>
                    <th width='33%'>VALORES DE REFERENCIA</th>
                    </tr>";
                    $html .= "<td>" . $examen['Examen1'] . "</td>"; // Prueba
                    $html .= "<td>" . $examen['Resultado1'] . " 10^12/L</td>"; // Resultado
                    $html .= "<td>-</td>"; // Valores de referencia
                    $html .= "</tr>";
                    break;
                case 'Densidad - EXAMEN GENERAL DE ORINA':
                    $html .= "<tr>";
                    $html .= "<td>" . $examen['Examen1'] . "</td>"; // Prueba
                    $html .= "<td>" . $examen['Resultado1'] . " 10^12/L</td>"; // Resultado
                    $html .= "<td>-</td>"; // Valores de referencia
                    $html .= "</tr>";
                    break;
                case 'Aspecto - EXAMEN GENERAL DE ORINA':
                    $html .= "<tr>";
                    $html .= "<td>" . $examen['Examen1'] . "</td>"; // Prueba
                    $html .= "<td>" . $examen['Resultado1'] . " 10^12/L</td>"; // Resultado
                    $html .= "<td>-</td>"; // Valores de referencia
                    $html .= "</tr>";
                    break;
                case 'Ph - EXAMEN GENERAL DE ORINA':
                    $html .= "<tr>";
                    $html .= "<td>" . $examen['Examen1'] . "</td>"; // Prueba
                    $html .= "<td>" . $examen['Resultado1'] . " 10^12/L</td>"; // Resultado
                    $html .= "<td>-</td>"; // Valores de referencia
                    $html .= "</tr>";
                    break;
                case 'Sangre/Hemoglobina - EXAMEN GENERAL DE ORINA':
                    $html .= "<tr>";
                    $html .= "<td>" . $examen['Examen1'] . "</td>"; // Prueba
                    $html .= "<td>" . $examen['Resultado1'] . " 10^12/L</td>"; // Resultado
                    $html .= "<td>-</td>"; // Valores de referencia
                    $html .= "</tr>";
                    break;
                case 'Esterasa Leucocitaria - EXAMEN GENERAL DE ORINA':
                    $html .= "<tr>";
                    $html .= "<td>" . $examen['Examen1'] . "</td>"; // Prueba
                    $html .= "<td>" . $examen['Resultado1'] . " 10^12/L</td>"; // Resultado
                    $html .= "<td>-</td>"; // Valores de referencia
                    $html .= "</tr>";
                    break;
                case 'Nitritos - EXAMEN GENERAL DE ORINA':
                    $html .= "<tr>";
                    $html .= "<td>" . $examen['Examen1'] . "</td>"; // Prueba
                    $html .= "<td>" . $examen['Resultado1'] . " 10^12/L</td>"; // Resultado
                    $html .= "<td>-</td>"; // Valores de referencia
                    $html .= "</tr>";
                    break;
                case 'Proteínas - EXAMEN GENERAL DE ORINA':
                    $html .= "<tr>";
                    $html .= "<td>" . $examen['Examen1'] . "</td>"; // Prueba
                    $html .= "<td>" . $examen['Resultado1'] . " 10^12/L</td>"; // Resultado
                    $html .= "<td>-</td>"; // Valores de referencia
                    $html .= "</tr>";
                    break;
                case 'Glucosa - EXAMEN GENERAL DE ORINA':
                    $html .= "<tr>";
                    $html .= "<td>" . $examen['Examen1'] . "</td>"; // Prueba
                    $html .= "<td>" . $examen['Resultado1'] . " 10^12/L</td>"; // Resultado
                    $html .= "<td>-</td>"; // Valores de referencia
                    $html .= "</tr>";
                    break;
                case 'Cuerpos Cetonicos - EXAMEN GENERAL DE ORINA':
                    $html .= "<tr>";
                    $html .= "<td>" . $examen['Examen1'] . "</td>"; // Prueba
                    $html .= "<td>" . $examen['Resultado1'] . " 10^12/L</td>"; // Resultado
                    $html .= "<td>-</td>"; // Valores de referencia
                    $html .= "</tr>";
                    break;
                case 'Urobilinogeno - EXAMEN GENERAL DE ORINA':
                    $html .= "<tr>";
                    $html .= "<td>" . $examen['Examen1'] . "</td>"; // Prueba
                    $html .= "<td>" . $examen['Resultado1'] . " 10^12/L</td>"; // Resultado
                    $html .= "<td>-</td>"; // Valores de referencia
                    $html .= "</tr>";
                    break;
                case 'Bilirrubina - EXAMEN GENERAL DE ORINA':
                    $html .= "<tr>";
                    $html .= "<td>" . $examen['Examen1'] . "</td>"; // Prueba
                    $html .= "<td>" . $examen['Resultado1'] . " 10^12/L</td>"; // Resultado
                    $html .= "<td>-</td>"; // Valores de referencia
                    $html .= "</tr>";
                    break;
                case 'Hematíes - EXAMEN GENERAL DE ORINA':
                    $html .= "<tr>";
                    $html .= "<td colspan='3' style='text-align: center;'><b>EXAMEN MICROSCOPICO</b></td>";
                    $html .= "</tr>";
                    $html .= "<tr>";
                    $html .= "<tr>";
                    $html .= "<td>" . $examen['Examen1'] . "</td>"; // Prueba
                    $html .= "<td>" . $examen['Resultado1'] . " 10^12/L</td>"; // Resultado
                    $html .= "<td>-</td>"; // Valores de referencia
                    $html .= "</tr>";
                    break;
                case 'Leucocitos - EXAMEN GENERAL DE ORINA':
                    $html .= "<tr>";
                    $html .= "<td>" . $examen['Examen1'] . "</td>"; // Prueba
                    $html .= "<td>" . $examen['Resultado1'] . " 10^12/L</td>"; // Resultado
                    $html .= "<td>-</td>"; // Valores de referencia
                    $html .= "</tr>";
                    break;
                case 'Cel. Epiteliales Escamosas - EXAMEN GENERAL DE ORINA':
                    $html .= "<tr>";
                    $html .= "<td>" . $examen['Examen1'] . "</td>"; // Prueba
                    $html .= "<td>" . $examen['Resultado1'] . " 10^12/L</td>"; // Resultado
                    $html .= "<td>-</td>"; // Valores de referencia
                    $html .= "</tr>";
                    break;
                case 'Cel. Epiteliales Redondas - EXAMEN GENERAL DE ORINA':
                    $html .= "<tr>";
                    $html .= "<td>" . $examen['Examen1'] . "</td>"; // Prueba
                    $html .= "<td>" . $examen['Resultado1'] . " 10^12/L</td>"; // Resultado
                    $html .= "<td>-</td>"; // Valores de referencia
                    $html .= "</tr>";
                    break;
                case 'Cilindros - EXAMEN GENERAL DE ORINA':
                    $html .= "<tr>";
                    $html .= "<td>" . $examen['Examen1'] . "</td>"; // Prueba
                    $html .= "<td>" . $examen['Resultado1'] . " 10^12/L</td>"; // Resultado
                    $html .= "<td>-</td>"; // Valores de referencia
                    $html .= "</tr>";
                    break;
                case 'Cristales - EXAMEN GENERAL DE ORINA':
                    $html .= "<tr>";
                    $html .= "<td>" . $examen['Examen1'] . "</td>"; // Prueba
                    $html .= "<td>" . $examen['Resultado1'] . " 10^12/L</td>"; // Resultado
                    $html .= "<td>-</td>"; // Valores de referencia
                    $html .= "</tr>";
                    break;
                case 'Bacterias - EXAMEN GENERAL DE ORINA':
                    $html .= "<tr>";
                    $html .= "<td>" . $examen['Examen1'] . "</td>"; // Prueba
                    $html .= "<td>" . $examen['Resultado1'] . " 10^12/L</td>"; // Resultado
                    $html .= "<td>-</td>"; // Valores de referencia
                    $html .= "</tr>";
                    break;
                case 'Levaduras - EXAMEN GENERAL DE ORINA':
                    $html .= "<tr>";
                    $html .= "<td>" . $examen['Examen1'] . "</td>"; // Prueba
                    $html .= "<td>" . $examen['Resultado1'] . " 10^12/L</td>"; // Resultado
                    $html .= "<td>-</td>"; // Valores de referencia
                    $html .= "</tr>";
                    break;
                case 'HIFAS - EXAMEN GENERAL DE ORINA':
                    $html .= "<tr>";
                    $html .= "<td>" . $examen['Examen1'] . "</td>"; // Prueba
                    $html .= "<td>" . $examen['Resultado1'] . " 10^12/L</td>"; // Resultado
                    $html .= "<td>-</td>"; // Valores de referencia
                    $html .= "</tr>";
                    break;
                case 'Filamentos Mucoides - EXAMEN GENERAL DE ORINA':
                    $html .= "<tr>";
                    $html .= "<td>" . $examen['Examen1'] . "</td>"; // Prueba
                    $html .= "<td>" . $examen['Resultado1'] . " 10^12/L</td>"; // Resultado
                    $html .= "<td>-</td>"; // Valores de referencia
                    $html .= "</tr>";
                    break;
                case 'Parasitos - EXAMEN GENERAL DE ORINA':
                    $html .= "<tr>";
                    $html .= "<td>" . $examen['Examen1'] . "</td>"; // Prueba
                    $html .= "<td>" . $examen['Resultado1'] . " 10^12/L</td>"; // Resultado
                    $html .= "<td>-</td>"; // Valores de referencia
                    $html .= "</tr>";
                    $html .= "<tr>";
                    $html .= "<td colspan='3' style='text-align: center;'><b>FIN DE LOS RESULTADOS PARA EL EXAMEN GENERAL DE ORINA</b></td>";
                    $html .= "</tr>";
                    $html .= "</table>";
                    // Contenedor de la imagen con un `div` de 100% de ancho y `clear: both;` para evitar que flote a la derecha
                    $html .= "<div style='width: 100%; display: flex; justify-content: space-evenly; align-items: center; margin-top: 20px;'>
                        <img src='../../assets/images/sello2.png' alt='Imagen Centrada' style='width: 120px;'>
                        <img src='../../assets/images/sello1.png' alt='Imagen Centrada' style='width: 120px;'>
                        <img src='../../assets/images/firma.png' alt='Imagen Centrada' style='width: 120px;'>
                    </div>";
                    $html .= "<div style='width: 100%; display: flex; justify-content: space-evenly; align-items: center; margin-top: 20px;'>
                        <img src='../../assets/images/pie2.png' alt='Imagen Centrada' style='width: 100%;'>
                    </div>
                    </div>";
                    $SaltoDePagina = true;
                    break;
                    //Fin de los resultados de el examen general de orina
                    //Caso de el grupo bacteriologia para antibiograma
                case 'Antibiograma - ':

                    if ($AntibiogramaContador === 1) {
                        $html .= "</table>";
                        $html .= "ANTIBIOGRAMA";
                        $html .= "<div class='contenido-conteiner'>";
                        $html .= "<table style='border: 1px solid black; border-collapse: collapse; width: 50%; margin: 0 auto;'>";
                        $html .= "<tr>";
                        $html .= "<th style='border: 1px solid black; padding: 5px;'>SENSIBLE</th>";
                        $html .= "<th style='border: 1px solid black; padding: 5px;'>RESISTENTE</th>";
                        $html .= "</tr>";
                        $html .= "<tr>";
                        $html .= "<td style='border: 1px solid black; text-align: center; padding: 5px;'>" . $examen['Sensible'] . "</td>"; // Valor ejemplo
                        $html .= "<td style='border: 1px solid black; text-align: center; padding: 5px;'>" . $examen['Resistente'] . "</td>"; // Valor ejemplo
                        $html .= "</tr>";
                    } else {
                        $html .= "<tr>";
                        $html .= "<td style='border: 1px solid black; text-align: center; padding: 5px;'>" . $examen['Sensible'] . "</td>"; // Valor ejemplo
                        $html .= "<td style='border: 1px solid black; text-align: center; padding: 5px;'>" . $examen['Resistente'] . "</td>"; // Valor ejemplo
                        $html .= "</tr>";
                    }
                    if ($ContadorExamenes === $TotalExamenes) {
                        $html .= "</table>";
                        // Contenedor de la imagen con un `div` de 100% de ancho y `clear: both;` para evitar que flote a la derecha
                        $html .= "<div style='width: 100%; display: flex; justify-content: space-evenly; align-items: center; margin-top: 20px;'>
                        <img src='../../assets/images/sello2.png' alt='Imagen Centrada' style='width: 120px;'>
                        <img src='../../assets/images/sello1.png' alt='Imagen Centrada' style='width: 120px;'>
                        <img src='../../assets/images/firma.png' alt='Imagen Centrada' style='width: 120px;'>
                        </div>";
                        $html .= "<div style='width: 100%; display: flex; justify-content: space-evenly; align-items: center; margin-top: 20px;'>
                            <img src='../../assets/images/pie2.png' alt='Imagen Centrada' style='width: 100%;'>
                        </div>
                        </div>";
                    }
                    $AntibiogramaContador++;

                    break;
                    //Fin de el grupo de Bacteriología
                    //Comienza el examen general de heces
                case 'Color - Heces General':
                    $html .= "<div class='image-container'>
                    <img src='../../assets/images/logo1b.png' alt='Imagen Centrada'>
                    </div>
                    <div class='box-container'>
                        <div class='box'>
                            <p><b>Fecha: $FechaActual</p>
                            <p>Nombre: $NombrePaciente</p>
                            <p>Sexo: $Sexo</p>
                            <p>Edad: $Edad años.</b></p>
                        </div>
                        <div class='box'>
                            <p><b>Protocolo: $Protocolo </p>
                            <p>Tipo de muestra: $TipoDeMuestra</p>
                            <p>Fecha de Toma: $Fecha</p>
                            <p>Doctor: $Doctor</b></p>
                        </div>
                    </div>";
                    $html .= "<div class='contenido-conteiner'>";
                    $html .= "<table width='100%' style='border-collapse: collapse; text-align: center; '>";
                    $html .= "<tr>";
                    $html .= "<td colspan='3' style='text-align: center;'><b>RESULTADOS DE EL EXAMEN GENERAL DE HECES</b></td>";
                    $html .= "</tr>";
                    $html .= "<tr>";
                    $html .= "<tr>
                    <th width='33%'>PRUEBA</th>
                    <th width='33%'>RESULTADO</th>
                    <th width='33%'>VALORES DE REFERENCIA</th>
                    </tr>";
                    $html .= "<td>" . $examen['Examen1'] . "</td>"; // Prueba
                    $html .= "<td>" . $examen['Resultado1'] . " 10^12/L</td>"; // Resultado
                    $html .= "<td>-</td>"; // Valores de referencia
                    $html .= "</tr>";
                    break;
                case 'Consistencia - Heces General':
                    $html .= "<tr>";
                    $html .= "<td>" . $examen['Examen1'] . "</td>"; // Prueba
                    $html .= "<td>" . $examen['Resultado1'] . " 10^12/L</td>"; // Resultado
                    $html .= "<td>-</td>"; // Valores de referencia
                    $html .= "</tr>";
                    break;
                case 'Mucus - Heces General':
                    $html .= "<tr>";
                    $html .= "<td>" . $examen['Examen1'] . "</td>"; // Prueba
                    $html .= "<td>" . $examen['Resultado1'] . " 10^12/L</td>"; // Resultado
                    $html .= "<td>-</td>"; // Valores de referencia
                    $html .= "</tr>";
                    break;
                case 'Activos - Heces General':
                    $html .= "<tr>";
                    $html .= "<td>" . $examen['Examen1'] . "</td>"; // Prueba
                    $html .= "<td>" . $examen['Resultado1'] . " 10^12/L</td>"; // Resultado
                    $html .= "<td>-</td>"; // Valores de referencia
                    $html .= "</tr>";
                    break;
                case 'Quistes - Heces General':
                    $html .= "<tr>";
                    $html .= "<td>" . $examen['Examen1'] . "</td>"; // Prueba
                    $html .= "<td>" . $examen['Resultado1'] . " 10^12/L</td>"; // Resultado
                    $html .= "<td>-</td>"; // Valores de referencia
                    $html .= "</tr>";
                    break;
                case 'Huevos - Heces General':
                    $html .= "<tr>";
                    $html .= "<td>" . $examen['Examen1'] . "</td>"; // Prueba
                    $html .= "<td>" . $examen['Resultado1'] . " 10^12/L</td>"; // Resultado
                    $html .= "<td>-</td>"; // Valores de referencia
                    $html .= "</tr>";
                    break;
                case 'Larvas - Heces General':
                    $html .= "<tr>";
                    $html .= "<td>" . $examen['Examen1'] . "</td>"; // Prueba
                    $html .= "<td>" . $examen['Resultado1'] . " 10^12/L</td>"; // Resultado
                    $html .= "<td>-</td>"; // Valores de referencia
                    $html .= "</tr>";
                    break;
                case 'Otros - Heces General':
                    $html .= "<tr>";
                    $html .= "<td>" . $examen['Examen1'] . "</td>"; // Prueba
                    $html .= "<td>" . $examen['Resultado1'] . " 10^12/L</td>"; // Resultado
                    $html .= "<td>-</td>"; // Valores de referencia
                    $html .= "</tr>";
                    break;
                case 'Restos Alimenticios macroscópicos - Heces General':
                    $html .= "<tr>";
                    $html .= "<td>" . $examen['Examen1'] . "</td>"; // Prueba
                    $html .= "<td>" . $examen['Resultado1'] . " 10^12/L</td>"; // Resultado
                    $html .= "<td>-</td>"; // Valores de referencia
                    $html .= "</tr>";
                    break;
                case 'Restos Alimenticios microscópicos - Heces General':
                    $html .= "<tr>";
                    $html .= "<td>" . $examen['Examen1'] . "</td>"; // Prueba
                    $html .= "<td>" . $examen['Resultado1'] . " 10^12/L</td>"; // Resultado
                    $html .= "<td>-</td>"; // Valores de referencia
                    $html .= "</tr>";
                    break;
                case 'Leucocitos - Heces General':
                    $html .= "<tr>";
                    $html .= "<td>" . $examen['Examen1'] . "</td>"; // Prueba
                    $html .= "<td>" . $examen['Resultado1'] . " 10^12/L</td>"; // Resultado
                    $html .= "<td>-</td>"; // Valores de referencia
                    $html .= "</tr>";
                    break;
                case 'Hematíes - Heces General':
                    $html .= "<tr>";
                    $html .= "<td>" . $examen['Examen1'] . "</td>"; // Prueba
                    $html .= "<td>" . $examen['Resultado1'] . " 10^12/L</td>"; // Resultado
                    $html .= "<td>-</td>"; // Valores de referencia
                    $html .= "</tr>";
                    $html .= "<tr>";
                    $html .= "<td colspan='3' style='text-align: center;'><b>FIN DE LOS RESULTADOS PARA EL EXAMEN GENERAL DE HECES</b></td>";
                    $html .= "</tr>";
                    $html .= "</table>";
                    // Contenedor de la imagen con un `div` de 100% de ancho y `clear: both;` para evitar que flote a la derecha
                    $html .= "<div style='width: 100%; display: flex; justify-content: space-evenly; align-items: center; margin-top: 20px;'>
                        <img src='../../assets/images/sello2.png' alt='Imagen Centrada' style='width: 120px;'>
                        <img src='../../assets/images/sello1.png' alt='Imagen Centrada' style='width: 120px;'>
                        <img src='../../assets/images/firma.png' alt='Imagen Centrada' style='width: 120px;'>
                    </div>";
                    $html .= "<div style='width: 100%; display: flex; justify-content: space-evenly; align-items: center; margin-top: 20px;'>
                        <img src='../../assets/images/pie2.png' alt='Imagen Centrada' style='width: 100%;'>
                    </div>";
                    $SaltoDePagina = true;
                    break;
                default: // Abre la fila de la tabla
                    if ($SaltoDePagina === true || $IndexDefault === 1) {
                        $html .= "</div>";
                        $html .= "<div class='image-container'>
                        <img src='../../assets/images/logo1b.png' alt='Imagen Centrada'>
                        </div>
                        <div class='box-container'>
                            <div class='box'>
                                <p><b>Fecha: $FechaActual</p>
                                <p>Nombre: $NombrePaciente</p>
                                <p>Sexo: $Sexo</p>
                                <p>Edad: $Edad años.</b></p>
                            </div>
                            <div class='box'>
                                <p><b>Protocolo: $Protocolo </p>
                                <p>Tipo de muestra: $TipoDeMuestra</p>
                                <p>Fecha de Toma: $Fecha</p>
                                <p>Doctor: $Doctor</b></p>
                            </div>
                        </div>";
                        $html .= "<div class='contenido-conteiner'>";
                        $html .= "<table width='100%' style='border-collapse: collapse; text-align: center; '>";
                        $SaltoDePagina = false;
                    } else {
                    }
                    if ($IndexDefault === 1) {
                        $html .= "<tr>";
                        $html .= "<td colspan='3' style='text-align: center;'><b>RESULTADOS DE LOS EXAMENES</b></td>";
                        $html .= "</tr>";
                        $html .= "<tr>
                        <th width='33%'>PRUEBA</th>
                        <th width='33%'>RESULTADO</th>
                        <th width='33%'>VALORES DE REFERENCIA</th>
                        </tr>";
                        $html .= "<tr>";
                        $html .= "<td>" . $examen['Examen1'] . "</td>"; // Prueba
                        $html .= "<td>" . $examen['Resultado1'] . " $medida</td>"; // Resultado con unidad de medida
                        $html .= "<td>$ValorReferencia</td>"; //Valores de referencia extraidos de una funcion
                        $html .= "</tr>";
                    } else {
                        $html .= "<tr>";
                        $html .= "<td>" . $examen['Examen1'] . "</td>"; // Prueba
                        $html .= "<td>" . $examen['Resultado1'] . " $medida</td>"; // Resultado con unidad de medida
                        $html .= "<td>$ValorReferencia</td>"; //Valores de referencia extraidos de una funcion
                        $html .= "</tr>";
                    }

                    if ($TotalExamenes === $ContadorExamenes) {
                        $html .= "</table>";
                        // Contenedor de la imagen con un `div` de 100% de ancho y `clear: both;` para evitar que flote a la derecha
                        $html .= "<div style='width: 100%; display: flex; justify-content: space-evenly; align-items: center; margin-top: 20px;'>
                        <img src='../../assets/images/sello2.png' alt='Imagen Centrada' style='width: 120px;'>
                        <img src='../../assets/images/sello1.png' alt='Imagen Centrada' style='width: 120px;'>
                        <img src='../../assets/images/firma.png' alt='Imagen Centrada' style='width: 120px;'>
                    </div>";
                        $html .= "<div style='width: 100%; display: flex; justify-content: space-evenly; align-items: center; margin-top: 20px;'>
                        <img src='../../assets/images/pie2.png' alt='Imagen Centrada' style='width: 100%;'>
                    </div>";
                    }

                    $IndexDefault++; // Incrementa el contador solo para "default".
                    break;
            }
            $ContadorExamenes++;
        }
        ?>
        <?php 
        $html .='
    </div>
</body>

</html>
';    

$pdf->AddPage();

$pdf->writeHTML($html, true, false, true, false, '');
ob_end_clean(); // Limpia cualquier salida antes de enviar el PDF

// Cerrar y generar el PDF
echo $html;
?>