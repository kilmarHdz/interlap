<?php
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

$Pid = $_GET['pid'];
$OrdenId = $_GET['ordenid'];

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
    $Protocolo = $info['ordenid'];
    $TipoDeMuestra = $info['tipo_muestra'];
    $Fecha = $info['fecha'];
    $Doctor = $info['doctor'];
}

// Primera consulta: Obtener solo los grupos que tienen AL MENOS UN resultado completado
$GruposSolicitados = mysqli_query($conx, "SELECT DISTINCT grupoid FROM resultados_exams WHERE ordenid = '$OrdenId' AND pid = '$Pid' AND resultado1 IS NOT NULL AND resultado1 != '' AND TRIM(resultado1) != ''");
$gruposConExamenes = [];
while ($grupo = mysqli_fetch_assoc($GruposSolicitados)) {
    $gruposConExamenes[] = $grupo['grupoid'];
}

// Segunda consulta: Obtener TODOS los exámenes de los grupos que tienen al menos un resultado
if (!empty($gruposConExamenes)) {
    $gruposStr = "'" . implode("','", $gruposConExamenes) . "'";
    $RespuestasExamenes = mysqli_query($conx, "SELECT * FROM resultados_exams WHERE ordenid = '$OrdenId' AND pid = '$Pid' AND grupoid IN ($gruposStr)");
} else {
    // Si no hay grupos con resultados, crear una consulta vacía
    $RespuestasExamenes = mysqli_query($conx, "SELECT * FROM resultados_exams WHERE 1=0");
}

$Examenes = [];
while ($row = mysqli_fetch_assoc($RespuestasExamenes)) {
    // Si grupoid es 0, asignar "Sin grupo", de lo contrario, buscar el nombre del grupo
    if ($row['grupoid'] == 0) {
        $row['grupo_nombre'] = "Sin grupo";
    } else {
        // Consulta para obtener el nombre del grupo
        $consultaGrupo = mysqli_query($conx, "SELECT nombre FROM grup_exam_laboratorio WHERE id = '{$row['grupoid']}'");
        $grupo = mysqli_fetch_assoc($consultaGrupo);
        $row['grupo_nombre'] = $grupo ? $grupo['nombre'] : "Desconocido";
    }

    // Agregar TODOS los registros al array de Examenes, incluso los que no tienen resultado
    $Examenes[] = [
        'Examen1' => $row['examen1'],
        'Resultado1' => $row['resultado1'] ?: '', // Si está vacío, mostrar string vacío
        'Examen_Relacionado' => $row['examen_relacionado'],
        'Sensible' => $row['sensible'],
        'Resistente' => $row['resistente'],
        'NombreGrupo' => $row['grupo_nombre'],
        'Antibiotico' => $row['antibiotico'],
        'cim' => $row['cim'],
        'Microorganismo' => $row['microorganismo_aislado'],
        'isi' => $row['isi'],
        'inr' => $row['inr'],
        //nuevos campos debido a prueba cruzada
        'componente' => $row['componente'],
        'tipo' => $row['tipo'],
        'donante' => $row['donante'],
        'fecha_prueba_cruzada' => $row['fecha_prueba_cruzada']
    ];
}

usort($Examenes, function ($a, $b) {
    return empty($a['Examen_Relacionado']) <=> empty($b['Examen_Relacionado']);
});
?>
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
            width: 60%;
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
            width: 250px;
            /* Establece un ancho fijo */
            min-height: 50px;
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
        <?php
        $IndexDefault = 1;
        $SaltoDePagina = false;
        $TotalExamenes = count($Examenes);
        $ContadorExamenes = 1;
        $AntibiogramaContador = 1;
        $grupoAnterior = '';
        // Estructura de la tabla
        foreach ($Examenes as $examen) {
            $funciones = new FuncionesExamenes;
            $medida = $funciones->Medida($examen['Examen1']);
            $ValorReferencia = $funciones->ValoresDeReferencia($examen['Examen1']);
            $Examen = $examen['Examen1'] . ' - ' . $examen['Examen_Relacionado'];
            switch ($Examen) {
                //Comienzan los subexamenes de hemograma
                case 'Glóbulos Rojos - Hemograma':
                    echo "</div>";
                    echo "<div class='image-container'>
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
                    echo "<div class='contenido-conteiner'>";
                    echo "<table width='100%' style='border-collapse: collapse; text-align: left; '>";
                    echo "<table width='100%' style='border-collapse: collapse; text-align: left; '>";
                    echo "<tr>";
                    echo "<td colspan='3' style='text-align: center;'><b>RESULTADOS DE EXAMEN DE HEMOGRAMA</b></td>";
                    echo "</tr>";
                    echo "<tr>";
                    echo "<td colspan='3' style='text-align: center;'><b>LÍNEA ROJA</b></td>";
                    echo "</tr>";
                    echo "<tr>
                    <th width='33%'>PRUEBA</th>
                    <th width='33%'>RESULTADO</th>
                    <th width='33%'>VALORES DE REFERENCIA</th>
                    </tr>";
                    // Agregar fila con los datos
                    echo "<tr>";
                    echo "<td>" . $examen['Examen1'] . "</td>"; // Prueba
                    echo "<td>" . ($examen['Resultado1'] ? $examen['Resultado1'] . " 10^12/L" : '---') . "</td>"; // Resultado o --- si está vacío
                    echo "<td>Hombre: 4.5 - 5.7 / Mujeres: 4.0 - 5.0</td>"; // Valores de referencia
                    echo "</tr>";
                    break;
                case 'HT - Hemograma':
                    // Agregar fila con los datos
                    echo "<tr>";
                    echo "<td>" . $examen['Examen1'] . "</td>"; // Prueba
                    echo "<td>" . ($examen['Resultado1'] ? $examen['Resultado1'] . " %" : '---') . "</td>"; // Resultado o --- si está vacío
                    echo "<td>Hombre: 42 - 52 / Mujeres: 37 - 48</td>"; // Valores de referencia
                    echo "</tr>";
                    break;
                case 'Hemoglobina - Hemograma':
                    // Agregar fila con los datos
                    echo "<tr>";
                    echo "<td>" . $examen['Examen1'] . "</td>"; // Prueba
                    echo "<td>" . ($examen['Resultado1'] ? $examen['Resultado1'] . " g/dl" : '---') . "</td>"; // Resultado o --- si está vacío
                    echo "<td>Hombres: 13 - 16 / Mujeres: 11.5 - 14.5</td>"; // Valores de referencia
                    echo "</tr>";
                    break;
                case 'VCM - Hemograma':
                    // Agregar fila con los datos
                    echo "<tr>";
                    echo "<td>" . $examen['Examen1'] . "</td>"; // Prueba
                    echo "<td>" . ($examen['Resultado1'] ? $examen['Resultado1'] . " fl" : '---') . "</td>"; // Resultado o --- si está vacío
                    echo "<td>Hombres: 86 - 98 / Mujeres: 86 - 98</td>"; // Valores de referencia
                    echo "</tr>";
                    break;
                case 'MCH - Hemograma':
                    // Agregar fila con los datos
                    echo "<tr>";
                    echo "<td>" . $examen['Examen1'] . "</td>"; // Prueba
                    echo "<td>" . ($examen['Resultado1'] ? $examen['Resultado1'] . " pgr" : '---') . "</td>"; // Resultado o --- si está vacío
                    echo "<td>Hombres: 27 - 32 / Mujeres: 27 - 32</td>"; // Valores de referencia
                    echo "</tr>";
                    break;
                case 'MCHC - Hemograma':
                    // Agregar fila con los datos
                    echo "<tr>";
                    echo "<td>" . $examen['Examen1'] . "</td>"; // Prueba
                    echo "<td>" . ($examen['Resultado1'] ? $examen['Resultado1'] . " gr/dl" : '---') . "</td>"; // Resultado o --- si está vacío
                    echo "<td>Hombres: 33 - 37 / Mujeres: 33 - 37</td>"; // Valores de referencia
                    echo "</tr>";
                    break;
                case 'RDW-CV - Hemograma':
                    // Agregar fila con los datos
                    echo "<tr>";
                    echo "<td>" . $examen['Examen1'] . "</td>"; // Prueba
                    echo "<td>" . ($examen['Resultado1'] ? $examen['Resultado1'] . " %" : '---') . "</td>"; // Resultado o --- si está vacío
                    echo "<td></td>"; // Valores de referencia
                    echo "</tr>";
                    break;
                case 'RDW-SD - Hemograma':
                    // Agregar fila con los datos
                    echo "<tr>";
                    echo "<td>" . $examen['Examen1'] . "</td>"; // Prueba
                    echo "<td>" . ($examen['Resultado1'] ? $examen['Resultado1'] . " fl" : '---') . "</td>"; // Resultado o --- si está vacío
                    echo "<td>Hombres: 37 - 54 / Mujeres: 37 - 54</td>"; // Valores de referencia
                    echo "</tr>";
                    break;
                case 'Glóbulos Blancos - Hemograma':
                    echo "<tr>";
                    echo "<td colspan='3' style='text-align: center;'><b>LÍNEA BLANCA</b></td>";
                    echo "</tr>";
                    // Estructura de la tabla
                    // Agregar fila con los datos
                    echo "<tr>";
                    echo "<td>" . $examen['Examen1'] . "</td>"; // Prueba
                    echo "<td>" . ($examen['Resultado1'] ? $examen['Resultado1'] . " 10^9/L" : '---') . "</td>"; // Resultado o --- si está vacío
                    echo "<td>5.0 - 10.0</td>"; // Valores de referencia
                    echo "</tr>";
                    break;
                case 'Granulocitos - Hemograma':
                    // Agregar fila con los datos
                    echo "<tr>";
                    echo "<td>" . $examen['Examen1'] . "</td>"; // Prueba
                    echo "<td>" . ($examen['Resultado1'] ? $examen['Resultado1'] . " %" : '---') . "</td>"; // Resultado o --- si está vacío
                    echo "<td>50 - 65</td>"; // Valores de referencia
                    echo "</tr>";
                    break;
                case 'Linfocitos - Hemograma':
                    // Agregar fila con los datos
                    echo "<tr>";
                    echo "<td>" . $examen['Examen1'] . "</td>"; // Prueba
                    echo "<td>" . ($examen['Resultado1'] ? $examen['Resultado1'] . " %" : '---') . "</td>"; // Resultado o --- si está vacío
                    echo "<td>23 - 35</td>"; // Valores de referencia
                    echo "</tr>";
                    break;
                case 'Células Medias - Hemograma':
                    // Agregar fila con los datos
                    echo "<tr>";
                    echo "<td>" . $examen['Examen1'] . "</td>"; // Prueba
                    echo "<td>" . ($examen['Resultado1'] ? $examen['Resultado1'] . " %" : '---') . "</td>"; // Resultado o --- si está vacío
                    echo "<td>4 - 8</td>"; // Valores de referencia
                    echo "</tr>";
                    break;
                case 'Neutrófilos - Hemograma':
                    echo "<tr>";
                    echo "<td colspan='3' style='text-align: center;'><b>RECUENTO MANUAL</b></td>";
                    echo "</tr>";
                    // Estructura de la tabla
                    // Agregar fila con los datos
                    echo "<tr>";
                    echo "<td>" . $examen['Examen1'] . "</td>"; // Prueba
                    echo "<td>" . ($examen['Resultado1'] ? $examen['Resultado1'] . " %" : '---') . "</td>"; // Resultado o --- si está vacío
                    echo "<td>40 - 60</td>"; // Valores de referencia
                    echo "</tr>";
                    break;
                case 'Monocitos - Hemograma':
                    // Agregar fila con los datos
                    echo "<tr>";
                    echo "<td>" . $examen['Examen1'] . "</td>"; // Prueba
                    echo "<td>" . ($examen['Resultado1'] ? $examen['Resultado1'] . " %" : '---') . "</td>"; // Resultado o --- si está vacío
                    echo "<td>1 - 6</td>"; // Valores de referencia
                    echo "</tr>";
                    break;
                case 'Eosinófilos - Hemograma':
                    // Agregar fila con los datos
                    echo "<tr>";
                    echo "<td>" . $examen['Examen1'] . "</td>"; // Prueba
                    echo "<td>" . ($examen['Resultado1'] ? $examen['Resultado1'] . " %" : '---') . "</td>"; // Resultado o --- si está vacío
                    echo "<td>0 - 5</td>"; // Valores de referencia
                    echo "</tr>";
                    break;
                case 'Basófilos - Hemograma':
                    // Agregar fila con los datos
                    echo "<tr>";
                    echo "<td>" . $examen['Examen1'] . "</td>"; // Prueba
                    echo "<td>" . ($examen['Resultado1'] ? $examen['Resultado1'] . " %" : '---') . "</td>"; // Resultado o --- si está vacío
                    echo "<td>0 - 1</td>"; // Valores de referencia
                    echo "</tr>";
                    break;
                case 'Bandas - Hemograma':
                    // Agregar fila con los datos
                    echo "<tr>";
                    echo "<td>" . $examen['Examen1'] . "</td>"; // Prueba
                    echo "<td>" . ($examen['Resultado1'] ? $examen['Resultado1'] . " %" : '---') . "</td>"; // Resultado o --- si está vacío
                    echo "<td>2 - 6</td>"; // Valores de referencia
                    echo "</tr>";
                    break;
                case 'Plaquetas - Hemograma':
                    echo "<tr>";
                    echo "<td colspan='3' style='text-align: center;'><b>LÍNEA PLAQUETARIA</b></td>";
                    echo "</tr>";
                    // Estructura de la tabla
                    // Agregar fila con los datos
                    echo "<tr>";
                    echo "<td>" . $examen['Examen1'] . "</td>"; // Prueba
                    echo "<td>" . ($examen['Resultado1'] ? $examen['Resultado1'] . " 10^9/L" : '---') . "</td>"; // Resultado o --- si está vacío
                    echo "<td>150 - 450</td>"; // Valores de referencia
                    echo "</tr>";
                    break;
                case 'MVP - Hemograma':
                    // Agregar fila con los datos
                    echo "<tr>";
                    echo "<td>" . $examen['Examen1'] . "</td>"; // Prueba
                    echo "<td>" . ($examen['Resultado1'] ? $examen['Resultado1'] . " fl" : '---') . "</td>"; // Resultado o --- si está vacío
                    echo "<td>6.5 - 12</td>"; // Valores de referencia
                    echo "</tr>";
                    break;
                case 'PDW - Hemograma':
                    // Agregar fila con los datos
                    echo "<tr>";
                    echo "<td>" . $examen['Examen1'] . "</td>"; // Prueba
                    echo "<td>" . ($examen['Resultado1'] ? $examen['Resultado1'] . " %" : '---') . "</td>"; // Resultado o --- si está vacío
                    echo "<td>10 - 16</td>"; // Valores de referencia
                    echo "</tr>";
                    break;
                case 'PCT - Hemograma':
                    // Agregar fila con los datos
                    echo "<tr>";
                    echo "<td>" . $examen['Examen1'] . "</td>"; // Prueba
                    echo "<td>" . ($examen['Resultado1'] ? $examen['Resultado1'] . " %" : '---') . "</td>"; // Resultado o --- si está vacío
                    echo "<td>0.11 - 0.6</td>"; // Valores de referencia
                    echo "</tr>";
                    // Contenedor de la imagen con un `div` de 100% de ancho y `clear: both;` para evitar que flote a la derecha

                    $SaltoDePagina = true;
                    //Fin de los resultados de hemograma
                    break;
                case 'Observaciones - Hemograma':
                    // Agregar fila con los datos
                    echo "<tr><td></td></tr>";
                    echo "<tr><td></td></tr>";
                    echo "<tr>";
                    echo "<td colspan='3' style='text-align: center;'>" . ($examen['Resultado1'] ?: 'Sin observaciones') . "</td>"; // Resultado o mensaje por defecto
                    echo "</tr>";
                    echo "<tr>";
                    echo "<td colspan='3' style='text-align: center;'><b>FIN DE LOS RESULTADOS PARA HEMOGRAMA</b></td>";
                    echo "</tr>";
                    echo "</table>";
                    // Contenedor de la imagen con un `div` de 100% de ancho y `clear: both;` para evitar que flote a la derecha

                    $SaltoDePagina = true;
                    //Fin de los resultados de hemograma
                    break;
                //Comienza el examen general de orina
                case 'Color - EXAMEN GENERAL DE ORINA':
                    echo "<div class='image-container'>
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
                    echo "<div class='contenido-conteiner'>";
                    echo "<table width='100%' style='border-collapse: collapse; text-align: left; '>";
                    echo "<tr>";
                    echo "<td colspan='3' style='text-align: center;'><b>RESULTADOS DE EL EXAMEN GENERAL DE ORINA</b></td>";
                    echo "</tr>";
                    echo "<tr>";
                    echo "<td colspan='3' style='text-align: center;'><b>EXAMEN FISICO-QUIMICO</b></td>";
                    echo "</tr>";
                    echo "<tr>";
                    echo "<tr>
                    <th width='33%'>PRUEBA</th>
                    <th width='33%'>RESULTADO</th>
                    <th width='33%'>VALORES DE REFERENCIA</th>
                    </tr>";
                    echo "<td>" . $examen['Examen1'] . "</td>"; // Prueba
                    echo "<td>" . ($examen['Resultado1'] ?: '---') . "</td>"; // Resultado o --- si está vacío
                    echo "<td>-</td>"; // Valores de referencia
                    echo "</tr>";
                    break;
                case 'Densidad - EXAMEN GENERAL DE ORINA':
                    echo "<tr>";
                    echo "<td>" . $examen['Examen1'] . "</td>"; // Prueba
                    echo "<td>" . ($examen['Resultado1'] ?: '---') . "</td>"; // Resultado o --- si está vacío
                    echo "<td>-</td>"; // Valores de referencia
                    echo "</tr>";
                    break;
                case 'Aspecto - EXAMEN GENERAL DE ORINA':
                    echo "<tr>";
                    echo "<td>" . $examen['Examen1'] . "</td>"; // Prueba
                    echo "<td>" . ($examen['Resultado1'] ?: '---') . "</td>"; // Resultado o --- si está vacío
                    echo "<td>-</td>"; // Valores de referencia
                    echo "</tr>";
                    break;
                case 'Ph - EXAMEN GENERAL DE ORINA':
                    echo "<tr>";
                    echo "<td>" . $examen['Examen1'] . "</td>"; // Prueba
                    echo "<td>" . ($examen['Resultado1'] ?: '---') . "</td>"; // Resultado o --- si está vacío
                    echo "<td>-</td>"; // Valores de referencia
                    echo "</tr>";
                    break;
                case 'Sangre/Hemoglobina - EXAMEN GENERAL DE ORINA':
                    echo "<tr>";
                    echo "<td>" . $examen['Examen1'] . "</td>"; // Prueba
                    echo "<td>" . ($examen['Resultado1'] ? $examen['Resultado1'] . "Ery/ul" : '---') . "</td>"; // Resultado o --- si está vacío
                    echo "<td>-</td>"; // Valores de referencia
                    echo "</tr>";
                    break;
                case 'Esterasa Leucocitaria - EXAMEN GENERAL DE ORINA':
                    echo "<tr>";
                    echo "<td>" . $examen['Examen1'] . "</td>"; // Prueba
                    echo "<td>" . ($examen['Resultado1'] ? $examen['Resultado1'] . "Leu/ul" : '---') . "</td>"; // Resultado o --- si está vacío
                    echo "<td>-</td>"; // Valores de referencia
                    echo "</tr>";
                    break;
                case 'Nitritos - EXAMEN GENERAL DE ORINA':
                    echo "<tr>";
                    echo "<td>" . $examen['Examen1'] . "</td>"; // Prueba
                    echo "<td>" . ($examen['Resultado1'] ?: '---') . "</td>"; // Resultado o --- si está vacío
                    echo "<td>-</td>"; // Valores de referencia
                    echo "</tr>";
                    break;
                case 'Proteínas - EXAMEN GENERAL DE ORINA':
                    echo "<tr>";
                    echo "<td>" . $examen['Examen1'] . "</td>"; // Prueba
                    echo "<td>" . ($examen['Resultado1'] ? $examen['Resultado1'] . "mg/dl" : '---') . "</td>"; // Resultado o --- si está vacío
                    echo "<td>-</td>"; // Valores de referencia
                    echo "</tr>";
                    break;
                case 'Glucosa - EXAMEN GENERAL DE ORINA':
                    echo "<tr>";
                    echo "<td>" . $examen['Examen1'] . "</td>"; // Prueba
                    echo "<td>" . ($examen['Resultado1'] ? $examen['Resultado1'] . "mg/dl" : '---') . "</td>"; // Resultado o --- si está vacío
                    echo "<td>-</td>"; // Valores de referencia
                    echo "</tr>";
                    break;
                case 'Cuerpos Cetonicos - EXAMEN GENERAL DE ORINA':
                    echo "<tr>";
                    echo "<td>" . $examen['Examen1'] . "</td>"; // Prueba
                    echo "<td>" . ($examen['Resultado1'] ? $examen['Resultado1'] . "mg/dl" : '---') . "</td>"; // Resultado o --- si está vacío
                    echo "<td>-</td>"; // Valores de referencia
                    echo "</tr>";
                    break;
                case 'Urobilinogeno - EXAMEN GENERAL DE ORINA':
                    echo "<tr>";
                    echo "<td>" . $examen['Examen1'] . "</td>"; // Prueba
                    echo "<td>" . ($examen['Resultado1'] ?: '---') . "</td>"; // Resultado o --- si está vacío
                    echo "<td>-</td>"; // Valores de referencia
                    echo "</tr>";
                    break;
                case 'Bilirrubina - EXAMEN GENERAL DE ORINA':
                    echo "<tr>";
                    echo "<td>" . $examen['Examen1'] . "</td>"; // Prueba
                    echo "<td>" . ($examen['Resultado1'] ? $examen['Resultado1'] . "mg/dl" : '---') . "</td>"; // Resultado o --- si está vacío
                    echo "<td>-</td>"; // Valores de referencia
                    echo "</tr>";
                    break;
                case 'Hematíes - EXAMEN GENERAL DE ORINA':
                    echo "<tr>";
                    echo "<td colspan='3' style='text-align: center;'><b>EXAMEN MICROSCOPICO</b></td>";
                    echo "</tr>";
                    echo "<table  width='100%' style='border-collapse: collapse; text-align: left; '>";
                    echo "<tr>
                    <b>
                    <th width='33%'>PRUEBA</th>
                    <th width='33%'>RESULTADO</th>
                    <th width='33%'>VALORES DE REFERENCIA</th>
                    </b>
                    </tr>";

                    echo "<tr>";
                    echo "<tr>";
                    echo "<td>" . $examen['Examen1'] . "</td>"; // Prueba
                    echo "<td>" . ($examen['Resultado1'] ? $examen['Resultado1'] . " X Campo" : '---') . "</td>"; // Resultado o --- si está vacío
                    // echo "<td>-</td>"; // Valores de referencia
                    echo "</tr>";
                    break;
                case 'Leucocitos - EXAMEN GENERAL DE ORINA':
                    echo "<tr>";
                    echo "<td>" . $examen['Examen1'] . "</td>"; // Prueba
                    echo "<td>" . ($examen['Resultado1'] ? $examen['Resultado1'] . " X Campo" : '---') . "</td>"; // Resultado o --- si está vacío
                    echo "<td>-</td>"; // Valores de referencia
                    echo "</tr>";
                    break;
                case 'Cel. Epiteliales Escamosas - EXAMEN GENERAL DE ORINA':
                    echo "<tr>";
                    echo "<td>" . $examen['Examen1'] . "</td>"; // Prueba
                    echo "<td>" . ($examen['Resultado1'] ?: '---') . "</td>"; // Resultado o --- si está vacío
                    echo "<td>-</td>"; // Valores de referencia
                    echo "</tr>";
                    break;
                case 'Cel. Epiteliales Redondas - EXAMEN GENERAL DE ORINA':
                    echo "<tr>";
                    echo "<td>" . $examen['Examen1'] . "</td>"; // Prueba
                    echo "<td>" . ($examen['Resultado1'] ?: '---') . "</td>"; // Resultado o --- si está vacío
                    echo "<td>-</td>"; // Valores de referencia
                    echo "</tr>";
                    break;
                case 'Cilindros - EXAMEN GENERAL DE ORINA':
                    echo "<tr>";
                    echo "<td>" . $examen['Examen1'] . "</td>"; // Prueba
                    echo "<td>" . ($examen['Resultado1'] ?: '---') . "</td>"; // Resultado o --- si está vacío
                    echo "<td>-</td>"; // Valores de referencia
                    echo "</tr>";
                    break;
                case 'Cristales - EXAMEN GENERAL DE ORINA':
                    echo "<tr>";
                    echo "<td>" . $examen['Examen1'] . "</td>"; // Prueba
                    echo "<td>" . ($examen['Resultado1'] ?: '---') . "</td>"; // Resultado o --- si está vacío
                    echo "<td>-</td>"; // Valores de referencia
                    echo "</tr>";
                    break;
                case 'Bacterias - EXAMEN GENERAL DE ORINA':
                    echo "<tr>";
                    echo "<td>" . $examen['Examen1'] . "</td>"; // Prueba
                    echo "<td>" . ($examen['Resultado1'] ?: '---') . "</td>"; // Resultado o --- si está vacío
                    echo "<td>-</td>"; // Valores de referencia
                    echo "</tr>";
                    break;
                case 'Levaduras - EXAMEN GENERAL DE ORINA':
                    echo "<tr>";
                    echo "<td>" . $examen['Examen1'] . "</td>"; // Prueba
                    echo "<td>" . ($examen['Resultado1'] ?: '---') . "</td>"; // Resultado o --- si está vacío
                    echo "<td>-</td>"; // Valores de referencia
                    echo "</tr>";
                    break;
                case 'HIFAS - EXAMEN GENERAL DE ORINA':
                    echo "<tr>";
                    echo "<td>" . $examen['Examen1'] . "</td>"; // Prueba
                    echo "<td>" . ($examen['Resultado1'] ?: '---') . "</td>"; // Resultado o --- si está vacío
                    echo "<td>-</td>"; // Valores de referencia
                    echo "</tr>";
                    break;
                case 'Filamentos Mucoides - EXAMEN GENERAL DE ORINA':
                    echo "<tr>";
                    echo "<td>" . $examen['Examen1'] . "</td>"; // Prueba
                    echo "<td>" . ($examen['Resultado1'] ?: '---') . "</td>"; // Resultado o --- si está vacío
                    echo "<td>-</td>"; // Valores de referencia
                    echo "</tr>";
                    break;
                case 'Parasitos - EXAMEN GENERAL DE ORINA':
                    echo "<tr>";
                    echo "<td>" . $examen['Examen1'] . "</td>"; // Prueba
                    echo "<td>" . ($examen['Resultado1'] ?: '---') . "</td>"; // Resultado o --- si está vacío
                    echo "<td>-</td>"; // Valores de referencia
                    echo "</tr>";
                    echo "<tr>";
                    echo "<td colspan='3' style='text-align: center;'><b>FIN DE LOS RESULTADOS PARA EL EXAMEN GENERAL DE ORINA</b></td>";
                    echo "</tr>";
                    echo "</table>";
                    break;
                case 'Observaciones - EXAMEN GENERAL DE ORINA':
                    // Agregar fila con los datos
                    echo "<tr><td></td></tr>";
                    echo "<tr><td></td></tr>";
                    echo "<tr>";
                    echo "<td colspan='3' style='text-align: center;'>" . ($examen['Resultado1'] ?: 'Sin observaciones') . "</td>"; // Resultado o mensaje por defecto
                    echo "</tr>";
                    // echo "<tr>";
                    // echo "<td colspan='3' style='text-align: center;'><b>FIN DE LOS RESULTADOS PARA EL EXAMEN GENERAL DE ORINA</b></td>";
                    // echo "</tr>";
                    echo "</table>";
                    // Contenedor de la imagen con un `div` de 100% de ancho y `clear: both;` para evitar que flote a la derecha

                    $SaltoDePagina = true;
                    break;
                //Fin de los resultados de el examen general de orina
                //Caso de el grupo bacteriologia para antibiograma
                case 'Antibiograma - ':
                    if ($AntibiogramaContador === 1) {
                        echo "</table>";
                        echo "ANTIBIOGRAMA";
                        echo "<div class='contenido-conteiner'>";
                        echo "<table style='border: 1px solid black; border-collapse: collapse; width: 50%; margin: 0 auto;'>";
                        echo "<tr>";
                        echo "<th style='border: 1px solid black; padding: 5px;'>ANTIBIOTICO</th>";
                        echo "<th style='border: 1px solid black; padding: 5px;'>CIM</th>";
                        echo "<th style='border: 1px solid black; padding: 5px;'>SENSIBLE</th>";
                        echo "<th style='border: 1px solid black; padding: 5px;'>RESISTENTE</th>";
                        echo "</tr>";
                        echo "<tr>";
                        echo "<td style='border: 1px solid black; text-align: center; padding: 5px;'>" . $examen['Antibiotico'] . "</td>";
                        echo "<td style='border: 1px solid black; text-align: center; padding: 5px;'>" . $examen['cim'] . "</td>";
                        echo "<td style='border: 1px solid black; text-align: center; padding: 5px;'>" . $examen['Sensible'] . "</td>";
                        echo "<td style='border: 1px solid black; text-align: center; padding: 5px;'>" . $examen['Resistente'] . "</td>";
                        echo "</tr>";
                    } else {
                        echo "<tr>";
                        echo "<td style='border: 1px solid black; text-align: center; padding: 5px;'>" . $examen['Antibiotico'] . "</td>";
                        echo "<td style='border: 1px solid black; text-align: center; padding: 5px;'>" . $examen['cim'] . "</td>";
                        echo "<td style='border: 1px solid black; text-align: center; padding: 5px;'>" . $examen['Sensible'] . "</td>";
                        echo "<td style='border: 1px solid black; text-align: center; padding: 5px;'>" . $examen['Resistente'] . "</td>";
                        echo "</tr>";
                    }
                    if ($ContadorExamenes === $TotalExamenes) {
                        echo "</table>";
                        echo "<div style='text-align: center; font-weight: bold;'>Microorganismo Aislado: " . $examen['Microorganismo'] . "</div><br/><br/>";
                    }
                    $AntibiogramaContador++;

                    break;
                //Fin de el grupo de Bacteriología
                //Comienza el examen general de heces
                case 'Color - Heces General':
                    echo "<div class='image-container'>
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
                    echo "<div class='contenido-conteiner'>";
                    echo "<table width='100%' style='border-collapse: collapse; text-align: left; '>";
                    echo "<tr>";
                    echo "<td colspan='3' style='text-align: center;'><b>RESULTADOS DE EL EXAMEN GENERAL DE HECES</b></td>";
                    echo "</tr>";
                    echo "<tr>";
                    echo "<tr>
                    <th width='33%'>PRUEBA</th>
                    <th width='33%'>RESULTADO</th>
                    <th width='33%'>VALORES DE REFERENCIA</th>
                    </tr>";
                    echo "<td>" . $examen['Examen1'] . "</td>"; // Prueba
                    echo "<td>" . $examen['Resultado1'] . " 10^12/L</td>"; // Resultado
                    echo "<td>-</td>"; // Valores de referencia
                    echo "</tr>";
                    break;
                case 'Consistencia - Heces General':
                    echo "<tr>";
                    echo "<td>" . $examen['Examen1'] . "</td>"; // Prueba
                    echo "<td>" . $examen['Resultado1'] . " 10^12/L</td>"; // Resultado
                    echo "<td>-</td>"; // Valores de referencia
                    echo "</tr>";
                    break;
                case 'Mucus - Heces General':
                    echo "<tr>";
                    echo "<td>" . $examen['Examen1'] . "</td>"; // Prueba
                    echo "<td>" . $examen['Resultado1'] . " 10^12/L</td>"; // Resultado
                    echo "<td>-</td>"; // Valores de referencia
                    echo "</tr>";
                    break;
                case 'Activos - Heces General':
                    echo "<tr>";
                    echo "<td>" . $examen['Examen1'] . "</td>"; // Prueba
                    echo "<td>" . $examen['Resultado1'] . " 10^12/L</td>"; // Resultado
                    echo "<td>-</td>"; // Valores de referencia
                    echo "</tr>";
                    break;
                case 'Quistes - Heces General':
                    echo "<tr>";
                    echo "<td>" . $examen['Examen1'] . "</td>"; // Prueba
                    echo "<td>" . $examen['Resultado1'] . " 10^12/L</td>"; // Resultado
                    echo "<td>-</td>"; // Valores de referencia
                    echo "</tr>";
                    break;
                case 'Huevos - Heces General':
                    echo "<tr>";
                    echo "<td>" . $examen['Examen1'] . "</td>"; // Prueba
                    echo "<td>" . $examen['Resultado1'] . " 10^12/L</td>"; // Resultado
                    echo "<td>-</td>"; // Valores de referencia
                    echo "</tr>";
                    break;
                case 'Larvas - Heces General':
                    echo "<tr>";
                    echo "<td>" . $examen['Examen1'] . "</td>"; // Prueba
                    echo "<td>" . $examen['Resultado1'] . " 10^12/L</td>"; // Resultado
                    echo "<td>-</td>"; // Valores de referencia
                    echo "</tr>";
                    break;
                case 'Otros - Heces General':
                    echo "<tr>";
                    echo "<td>" . $examen['Examen1'] . "</td>"; // Prueba
                    echo "<td>" . $examen['Resultado1'] . " 10^12/L</td>"; // Resultado
                    echo "<td>-</td>"; // Valores de referencia
                    echo "</tr>";
                    break;
                case 'Restos Alimenticios macroscópicos - Heces General':
                    echo "<tr>";
                    echo "<td>" . $examen['Examen1'] . "</td>"; // Prueba
                    echo "<td>" . $examen['Resultado1'] . " 10^12/L</td>"; // Resultado
                    echo "<td>-</td>"; // Valores de referencia
                    echo "</tr>";
                    break;
                case 'Restos Alimenticios microscópicos - Heces General':
                    echo "<tr>";
                    echo "<td>" . $examen['Examen1'] . "</td>"; // Prueba
                    echo "<td>" . $examen['Resultado1'] . " 10^12/L</td>"; // Resultado
                    echo "<td>-</td>"; // Valores de referencia
                    echo "</tr>";
                    break;
                case 'Leucocitos - Heces General':
                    echo "<tr>";
                    echo "<td>" . $examen['Examen1'] . "</td>"; // Prueba
                    echo "<td>" . $examen['Resultado1'] . " 10^12/L</td>"; // Resultado
                    echo "<td>-</td>"; // Valores de referencia
                    echo "</tr>";
                    break;
                case 'Hematíes - Heces General':
                    echo "<tr>";
                    echo "<td>" . $examen['Examen1'] . "</td>"; // Prueba
                    echo "<td>" . $examen['Resultado1'] . " 10^12/L</td>"; // Resultado
                    echo "<td>-</td>"; // Valores de referencia
                    echo "</tr>";
                    break;
                case 'Observaciones - EXAMEN GENERAL DE ORINA':
                    // Agregar fila con los datos
                    echo "<tr><td></td></tr>";
                    echo "<tr><td></td></tr>";
                    echo "<tr>";
                    echo "<td colspan='3' style='text-align: center;'>" . $examen['Resultado1'] . "</td>"; // Resultado
                    echo "</tr>";
                    echo "<tr>";
                    echo "<td colspan='3' style='text-align: center;'><b>FIN DE LOS RESULTADOS PARA EL EXAMEN GENERAL DE HECES</b></td>";
                    echo "</tr>";
                    echo "</table>";
                    // Contenedor de la imagen con un `div` de 100% de ancho y `clear: both;` para evitar que flote a la derecha

                    $SaltoDePagina = true;
                    break;
                //Casos para coagulacion
                case 'Tiempo de Protombina - Factores de Coagulacion':
                    if ($ContadorExamenes === 1) {
                        echo "</div>";
                        echo "<div class='image-container'>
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
                        echo "<div class='contenido-conteiner'>";
                        echo "COAGULACION";
                        echo "<table style='border: 1px solid black; border-collapse: collapse; width: 100%; margin: 0 auto;'>";
                        echo "<tr>";
                        echo "<th style='border: 1px solid black; padding: 5px;'>PRUEBA</th>";
                        echo "<th style='border: 1px solid black; padding: 5px;'>PACIENTE</th>";
                        echo "<th style='border: 1px solid black; padding: 5px;'>VALORES NORMALES</th>";
                        echo "<th style='border: 1px solid black; padding: 5px;'>ISI</th>";
                        echo "<th style='border: 1px solid black; padding: 5px;'>CONTROL DEL DÍA</th>";
                        echo "<th style='border: 1px solid black; padding: 5px;'>INR</th>";
                        echo "</tr>";
                        echo "<tr>";
                        echo "<td style='border: 1px solid black; text-align: center; padding: 5px;'>" . $examen['Examen1'] . " Seg.</td>";
                        echo "<td style='border: 1px solid black; text-align: center; padding: 5px;'>" . $examen['Resultado1'] . "</td>";
                        echo "<td style='border: 1px solid black; text-align: center; padding: 5px;'>(10.0 a 14.0) Seg.</td>";
                        echo "<td style='border: 1px solid black; text-align: center; padding: 5px;'>" . $examen['isi'] . "</td>";
                        echo "<td style='border: 1px solid black; text-align: center; padding: 5px;'>14 Seg</td>";
                        echo "<td style='border: 1px solid black; text-align: center; padding: 5px;'>" . $examen['inr'] . "</td>";
                        echo "</tr>";
                    } else {
                        echo "</table>";
                        echo "COAGULACION";
                        echo "<table style='border: 1px solid black; border-collapse: collapse; width: 60%; margin: 0 auto;'>";
                        echo "<tr>";
                        echo "<th style='border: 1px solid black; padding: 5px;'>PRUEBA</th>";
                        echo "<th style='border: 1px solid black; padding: 5px;'>PACIENTE</th>";
                        echo "<th style='border: 1px solid black; padding: 5px;'>VALORES NORMALES</th>";
                        echo "<th style='border: 1px solid black; padding: 5px;'>ISI</th>";
                        echo "<th style='border: 1px solid black; padding: 5px;'>CONTROL DEL DÍA</th>";
                        echo "<th style='border: 1px solid black; padding: 5px;'>INR</th>";
                        echo "</tr>";
                        echo "<tr>";
                        echo "<td style='border: 1px solid black; text-align: center; padding: 5px;'>" . $examen['Examen1'] . " Seg.</td>";
                        echo "<td style='border: 1px solid black; text-align: center; padding: 5px;'>" . $examen['Resultado1'] . "</td>";
                        echo "<td style='border: 1px solid black; text-align: center; padding: 5px;'>(10.0 a 14.0) Seg.</td>";
                        echo "<td style='border: 1px solid black; text-align: center; padding: 5px;'>" . $examen['isi'] . "</td>";
                        echo "<td style='border: 1px solid black; text-align: center; padding: 5px;'>14 Seg</td>";
                        echo "<td style='border: 1px solid black; text-align: center; padding: 5px;'>" . $examen['inr'] . "</td>";
                        echo "</tr>";
                    }
                    break;
                case 'Tiempo de Tromboplastina Parcial Activa - Factores de Coagulacion':
                    echo "<tr>";
                    echo "<td style='border: 1px solid black; text-align: center; padding: 5px;'>" . $examen['Examen1'] . " Seg.</td>";
                    echo "<td style='border: 1px solid black; text-align: center; padding: 5px;'>" . $examen['Resultado1'] . "</td>";
                    echo "<td style='border: 1px solid black; text-align: center; padding: 5px;'>(21.0 a 33.0) Seg.</td>";
                    echo "<td style='border: 1px solid black; text-align: center; padding: 5px;'>" . $examen['isi'] . "</td>";
                    echo "<td style='border: 1px solid black; text-align: center; padding: 5px;'>32 Seg</td>";
                    echo "<td style='border: 1px solid black; text-align: center; padding: 5px;'>" . $examen['inr'] . "</td>";
                    echo "</tr>";
                    break;
                case 'Tiempo de Trombina - Factores de Coagulacion':
                    echo "<tr>";
                    echo "<td style='border: 1px solid black; text-align: center; padding: 5px;'>" . $examen['Examen1'] . " Seg.</td>";
                    echo "<td style='border: 1px solid black; text-align: center; padding: 5px;'>" . $examen['Resultado1'] . "</td>";
                    echo "<td style='border: 1px solid black; text-align: center; padding: 5px;'>(17-21) Seg.</td>";
                    echo "<td style='border: 1px solid black; text-align: center; padding: 5px;'>" . $examen['isi'] . "</td>";
                    echo "<td style='border: 1px solid black; text-align: center; padding: 5px;'></td>";
                    echo "<td style='border: 1px solid black; text-align: center; padding: 5px;'>" . $examen['inr'] . "</td>";
                    echo "</tr>";
                    break;
                case 'Fibrinogeno - Factores de Coagulacion':
                    echo "<tr>";
                    echo "<td style='border: 1px solid black; text-align: center; padding: 5px;'>" . $examen['Examen1'] . "</td>";
                    echo "<td style='border: 1px solid black; text-align: center; padding: 5px;'>" . $examen['Resultado1'] . " " . $medida . "</td>";
                    echo "<td style='border: 1px solid black; text-align: center; padding: 5px;'>(200-400) mg/dl</td>";
                    echo "<td style='border: 1px solid black; text-align: center; padding: 5px;'>" . $examen['isi'] . "</td>";
                    echo "<td style='border: 1px solid black; text-align: center; padding: 5px;'>368.0 " . $medida . "</td>";
                    echo "<td style='border: 1px solid black; text-align: center; padding: 5px;'>" . $examen['inr'] . "</td>";
                    echo "</tr></table><br/><br/><br/>";
                    $SaltoDePagina = true;
                    break;
                case (strtolower($Examen) === 'prueba cruzada - ' ? $Examen : null):

                    echo "</div>
                        <div class='image-container'>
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
                    echo "<div class='contenido-conteiner'>";
                    echo "<table width='100%' style='border-collapse: collapse; text-align: left; '>";
                    echo "<tr>";
                    echo '
                    <tr>
                        <td colspan="6" align="center"><b>RESULTADOS DE ' . $examen["NombreGrupo"] . '</b></td>
                    </tr> 
                    <tr>
                    <td colspan="6" style="text-align: center;"><b><br/></b></td>
                    </tr>
                    <tr>
                        <th width="16.66%">PRUEBA</th>
                        <th width="16.66%">COMPONENTE </th>
                        <th width="16.66%">TIPO</th>
                        <th width="16.66%">RESULTADO</th>
                        <th width="16.66%">DONANTE</th>
                        <th witdh="16.66%">FECHA DE VENCIMIENTO</th>


                    </tr>
                    <tr>
                        <td>' . $examen["Examen1"] . '</td>
                        <td>' . $examen["componente"] . '</td>
                        <td>' . $examen["tipo"] . '</td>
                        <td>' . $examen["Resultado1"] . '</td>
                        <td>' . $examen["donante"] . '</td>
                        <td>' . $examen["fecha_prueba_cruzada"] . '</td>

                    </tr>
                    </div>';
                    break;
                default: // Abre la fila de la tabla
                    if ($SaltoDePagina === true || $IndexDefault === 1) {
                        echo "</div>";
                        echo "<div class='image-container'>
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
                        echo "<div class='contenido-conteiner'>";
                        echo "<table width='100%' style='border-collapse: collapse; text-align: left; '>";
                        $SaltoDePagina = false;
                    } else {
                    }
                    if ($IndexDefault === 1) {
                        echo "<tr>";
                        echo "<td colspan='3' style='text-align: center;'><b>RESULTADOS DE " . $examen['NombreGrupo'] . "</b></td>";
                        echo "</tr>";
                        echo "<tr>
                        <th width='33%'>PRUEBA</th>
                        <th width='33%'>RESULTADO</th>
                        <th width='33%'>VALORES DE REFERENCIA</th>
                        </tr>";
                        $grupoAnterior = $examen['NombreGrupo'];
                        echo "<tr>";
                        echo "<td>" . $examen['Examen1'] . "</td>"; // Prueba
                        echo "<td>" . (($examen['Resultado1'] !== '' && $examen['Resultado1'] !== null) ? $examen['Resultado1'] . " $medida" : '---') . "</td>"; // Resultado con unidad de medida o --- si está vacío
                        echo "<td>$ValorReferencia</td>"; //Valores de referencia extraidos de una funcion
                        echo "</tr>";
                    } else {
                        if ($examen['NombreGrupo'] !== $grupoAnterior) {
                            // Si el grupo cambió, imprimir los encabezados
                            echo "<tr>";
                            echo "<td colspan='3' style='text-align: center;'><b>RESULTADOS DE " . $examen['NombreGrupo'] . "</b></td>";
                            echo "</tr>";
                            echo "<tr>
                        <th width='33%'>PRUEBA</th>
                        <th width='33%'>RESULTADO</th>
                        <th width='33%'>VALORES DE REFERENCIA</th>
                        </tr>";

                            // Actualizamos el nombre del grupo anterior para la próxima iteración
                            $grupoAnterior = $examen['NombreGrupo'];
                        }
                        echo "<tr>";
                        echo "<td>" . $examen['Examen1'] . "</td>"; // Prueba
                        echo "<td>" . (($examen['Resultado1'] !== '' && $examen['Resultado1'] !== null) ? $examen['Resultado1'] . " $medida" : '---') . "</td>"; // Resultado con unidad de medida o --- si está vacío
                        echo "<td>$ValorReferencia</td>"; //Valores de referencia extraidos de una funcion
                        echo "</tr>";
                    }

                    if ($TotalExamenes === $ContadorExamenes) {
                        echo "</table>";
                        // Contenedor de la imagen con un `div` de 100% de ancho y `clear: both;` para evitar que flote a la derecha

                    }

                    $IndexDefault++; // Incrementa el contador solo para "default".
                    break;
            }
            $ContadorExamenes++;
        }
        ?>
    </div>
</body>

</html>