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
    $Protocolo = $info['ordenid'];
    $TipoDeMuestra = $info['tipo_muestra'];
    $Fecha = $info['fecha'];
    $Doctor = $info['doctor'];
}
$RespuestasExamenes = mysqli_query($conx, "SELECT r.*, g.nombre AS grupo_nombre 
FROM resultados_exams r 
INNER JOIN grup_exam_laboratorio g ON r.grupoid = g.id
WHERE r.ordenid = '$OrdenId' AND r.grupoid='$GrupoId' AND r.pid='$Pid'");

$Examenes = [];
while ($info = mysqli_fetch_array($RespuestasExamenes)) {
    $Examenes[] = [
        'Examen1' => $info['examen1'],
        'Resultado1' => $info['resultado1'],
        'Examen_Relacionado' => $info['examen_relacionado'],
        'Sensible' => $info['sensible'],
        'Resistente' => $info['resistente'],
        'Antibiotico' => $info['antibiotico'],
        'cim' => $info['cim'],
        'NombreGrupo' => $info['grupo_nombre'],
        'Microorganismo' => $info['microorganismo_aislado'],
        'isi' => $info['isi'],
        'inr' => $info['inr']
    ];
}
usort($Examenes, function ($a, $b) {
    return empty($a['Examen_Relacionado']) <=> empty($b['Examen_Relacionado']);
});

class MYPDF extends TCPDF
{
    // Propiedades para almacenar variables
    public $FechaActual;
    public $NombrePaciente;
    public $Sexo;
    public $Edad;
    public $Protocolo;
    public $TipoDeMuestra;
    public $Fecha;
    public $Doctor;

    public function Header()
    {
        // Obtener el ancho de la página
        $pageWidth = $this->getPageWidth();

        // Definir el nuevo ancho de la imagen
        $imageWidth = 100; // Ajusta según necesites

        // Calcular la posición X para centrar la imagen
        $imageX = ($pageWidth - $imageWidth) / 2;

        // Agregar la imagen centrada
        $this->Image('../../assets/images/logo1b.png', $imageX, 10, $imageWidth);
        $this->SetY(40); // Mueve la posición hacia abajo después del logo

        // Contenido del encabezado con variables
        $html = '<table width="100%" border="1" cellpadding="5">
                        <tr>
                            <td width="50%" valign="top">
                                <b>Fecha: </b>' . $this->FechaActual . '<br>
                                <b>Nombre: </b>' . $this->NombrePaciente . '<br>
                                <b>Sexo: </b>' . $this->Sexo . '<br>
                                <b>Edad: </b>' . $this->Edad . ' años.
                            </td>
                            <td width="50%" valign="top">
                                <b>Protocolo: </b>' . $this->Protocolo . '<br>
                                <b>Tipo de muestra: </b>' . $this->TipoDeMuestra . '<br>
                                <b>Fecha de Toma: </b>' . $this->Fecha . '<br>
                                <b>Doctor: </b>' . $this->Doctor . '
                            </td>
                        </tr>
                    </table>';

        // Escribir el HTML en el header
        $this->writeHTML($html, true, false, false, false, '');
    }
    public function Footer()
    {
        // Obtener dimensiones de la página
        $pageWidth = $this->getPageWidth();
        $pageHeight = $this->getPageHeight();

        // Definir la altura del pie de página
        $imageHeight = 30; // Ajusta según el tamaño real de tu imagen

        // Posicionar la imagen exactamente en el borde inferior, ocupando todo el ancho
        $this->Image('../../assets/images/pie2.png', 0, $pageHeight - $imageHeight, $pageWidth, $imageHeight);
    }
}


// Crear un nuevo documento PDF usando la clase personalizada
$pdf = new MYPDF();

// Asignar valores a las variables antes de agregar la página
$pdf->FechaActual = $FechaActual;
$pdf->NombrePaciente = $NombrePaciente;
$pdf->Sexo = $Sexo;
$pdf->Edad = $Edad;
$pdf->Protocolo = $Protocolo;
$pdf->TipoDeMuestra = $TipoDeMuestra;
$pdf->Fecha = $Fecha;
$pdf->Doctor = $Doctor;

// Configuración del documento
$pdf->SetCreator(PDF_CREATOR);
$pdf->SetAuthor('INTERLAP');
$pdf->SetTitle('Examenes de laboratorio');
$pdf->SetSubject('Reporte por grupos');
$pdf->SetKeywords('PDF, reporte, Examenes');
$pdf->setHeaderFont(array(PDF_FONT_NAME_MAIN, '', 10));
$pdf->setFooterFont(array(PDF_FONT_NAME_DATA, '', 8));
// Eliminar el encabezado y pie de página predeterminados
$pdf->setPrintHeader(true);
$pdf->setPrintFooter(true);

// Configuración de márgenes
$pdf->SetMargins(10, 10, 10);

// Añadir una página
$pdf->AddPage();
$pdf->SetY(65); // Asegura que el contenido no se superponga con el encabezado

$html  = '';
$html = <<<CONT

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>GENERAR PRESUPUESTO</title>

<style type="text/css">

body
{
font-family:Arial, Helvetica, sans-serif;
font-size:10px;
color: #000000;
top-margin:0px;
}

.recuadrogris {
	border-radius: 9px;
	border: solid 1px #000000;
	padding:5px 5px 5px 5px;
	width:710px;
}

.recuadro {
	border-radius: 8px;
	border: solid 1px #000000;
	padding:5px 5px 5px 5px;
	width:690px;
}

 .establa{
	border: solid 1px #000;
	padding:1px 1px 1px 1px;
}

</style>

 

</head>
<body>
CONT;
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
            $pdf->setPrintHeader(true);
            $html .= '
            <table width="100%" style="border-collapse: collapse; text-align: left;">
            <tr>
                <td colspan="3" align="center"><b>RESULTADOS DE EXAMEN DE HEMOGRAMA</b></td>
            </tr>
            <tr>
                <td colspan="3"><br></td>
            </tr>
            <tr>
                <td colspan="3" align="center"><b>LÍNEA ROJA</b></td>
            </tr>
            <tr>
                <th width="33%"><b>PRUEBA</b></th>
                <th width="33%"><b>RESULTADO</b></th>
                <th width="33%"><b>VALORES DE REFERENCIA</b></th>
            </tr>
            <tr>
                <td>' . $examen["Examen1"] . '</td>
                <td>' . $examen["Resultado1"] . ' 10^12/L</td>
                <td>Hombre: 4.5 - 5.7 / Mujeres: 4.0 - 5.0</td>
            </tr>';
            break;
        case 'HT - Hemograma':
            // Agregar fila con los datos
            $html .= '<tr>';
            $html .= '<td>' . $examen['Examen1'] . '</td>'; // Prueba
            $html .= '<td>' . $examen['Resultado1'] . ' %</td>'; // Resultado
            $html .= '<td>Hombre: 42 - 52 / Mujeres: 37 - 48</td>'; // Valores de referencia
            $html .= '</tr>';
            break;
        case 'Hemoglobina - Hemograma':
            // Agregar fila con los datos
            $html .= '<tr>';
            $html .= '<td>' . $examen['Examen1'] . '</td>'; // Prueba
            $html .= '<td>' . $examen['Resultado1'] . ' g/dl</td>'; // Resultado
            $html .= '<td>Hombres: 13 - 16 / Mujeres: 11.5 - 14.5</td>'; // Valores de referencia
            $html .= '</tr>';
            break;
        case 'VCM - Hemograma':
            // Agregar fila con los datos
            $html .= '<tr>';
            $html .= '<td>' . $examen['Examen1'] . '</td>'; // Prueba
            $html .= '<td>' . $examen['Resultado1'] . ' fl</td>'; // Resultado
            $html .= '<td>Hombres: 86 - 98 / Mujeres: 86 - 98</td>'; // Valores de referencia
            $html .= '</tr>';
            break;
        case 'MCH - Hemograma':
            // Agregar fila con los datos
            $html .= '<tr>';
            $html .= '<td>' . $examen['Examen1'] . '</td>'; // Prueba
            $html .= '<td>' . $examen['Resultado1'] . ' pgr</td>'; // Resultado
            $html .= '<td>Hombres: 27 - 32 / Mujeres: 27 - 32</td>'; // Valores de referencia
            $html .= '</tr>';
            break;
        case 'MCHC - Hemograma':
            // Agregar fila con los datos
            $html .= '<tr>';
            $html .= '<td>' . $examen['Examen1'] . '</td>'; // Prueba
            $html .= '<td>' . $examen['Resultado1'] . ' gr/dl</td>'; // Resultado
            $html .= '<td>Hombres: 33 - 37 / Mujeres: 33 - 37</td>'; // Valores de referencia
            $html .= '</tr>';
            break;
        case 'RDW-CV - Hemograma':
            // Agregar fila con los datos
            $html .= '<tr>';
            $html .= '<td>' . $examen['Examen1'] . '</td>'; // Prueba
            $html .= '<td>' . $examen['Resultado1'] . ' %</td>'; // Resultado
            $html .= '<td></td>'; // Valores de referencia
            $html .= '</tr>';
            break;
        case 'RDW-SD - Hemograma':
            // Agregar fila con los datos
            $html .= '<tr>';
            $html .= '<td>' . $examen['Examen1'] . '</td>'; // Prueba
            $html .= '<td>' . $examen['Resultado1'] . ' fl</td>'; // Resultado
            $html .= '<td>Hombres: 37 - 54 / Mujeres: 37 - 54</td>'; // Valores de referencia
            $html .= '</tr>';
            break;
        case 'Glóbulos Blancos - Hemograma':
            $html .= '<tr>';
            $html .= '<td colspan="3" style="text-align: center;"><b>LÍNEA BLANCA</b></td>';
            $html .= '</tr>';
            // Estructura de la tabla
            // Agregar fila con los datos
            $html .= '<tr>';
            $html .= '<td>' . $examen['Examen1'] . '</td>'; // Prueba
            $html .= '<td>' . $examen['Resultado1'] . ' 10^9/L</td>'; // Resultado
            $html .= '<td>5.0 - 10.0</td>'; // Valores de referencia
            $html .= '</tr>';
            break;
        case 'Granulocitos - Hemograma':
            // Agregar fila con los datos
            $html .= '<tr>';
            $html .= '<td>' . $examen['Examen1'] . '</td>'; // Prueba
            $html .= '<td>' . $examen['Resultado1'] . ' %</td>'; // Resultado
            $html .= '<td>50 - 65</td>'; // Valores de referencia
            $html .= '</tr>';
            break;
        case 'Linfocitos - Hemograma':
            // Agregar fila con los datos
            $html .= '<tr>';
            $html .= '<td>' . $examen['Examen1'] . '</td>'; // Prueba
            $html .= '<td>' . $examen['Resultado1'] . ' %</td>'; // Resultado
            $html .= '<td>23 - 35</td>'; // Valores de referencia
            $html .= '</tr>';
            break;
        case 'Células Medias - Hemograma':
            // Agregar fila con los datos
            $html .= '<tr>';
            $html .= '<td>' . $examen['Examen1'] . '</td>'; // Prueba
            $html .= '<td>' . $examen['Resultado1'] . ' %</td>'; // Resultado
            $html .= '<td>4 - 8</td>'; // Valores de referencia
            $html .= '</tr>';
            break;
        case 'Neutrófilos - Hemograma':
            $html .= '<tr>';
            $html .= '<td colspan="3" style="text-align: center;"><b>RECUENTO MANUAL</b></td>';
            $html .= '</tr>';
            // Estructura de la tabla
            // Agregar fila con los datos
            $html .= '<tr>';
            $html .= '<td>' . $examen['Examen1'] . '</td>'; // Prueba
            $html .= '<td>' . $examen['Resultado1'] . ' %</td>'; // Resultado
            $html .= '<td>40 - 60</td>'; // Valores de referencia
            $html .= '</tr>';
            break;
        case 'Monocitos - Hemograma':
            // Agregar fila con los datos
            $html .= '<tr>';
            $html .= '<td>' . $examen['Examen1'] . '</td>'; // Prueba
            $html .= '<td>' . $examen['Resultado1'] . ' %</td>'; // Resultado
            $html .= '<td>1 - 6</td>'; // Valores de referencia
            $html .= '</tr>';
            break;
        case 'Eosinófilos - Hemograma':
            // Agregar fila con los datos
            $html .= '<tr>';
            $html .= '<td>' . $examen['Examen1'] . '</td>'; // Prueba
            $html .= '<td>' . $examen['Resultado1'] . ' %</td>'; // Resultado
            $html .= '<td>0 - 5</td>'; // Valores de referencia
            $html .= '</tr>';
            break;
        case 'Basófilos - Hemograma':
            // Agregar fila con los datos
            $html .= '<tr>';
            $html .= '<td>' . $examen['Examen1'] . '</td>'; // Prueba
            $html .= '<td>' . $examen['Resultado1'] . ' %</td>'; // Resultado
            $html .= '<td>0 - 1</td>'; // Valores de referencia
            $html .= '</tr>';
            break;
        case 'Bandas - Hemograma':
            // Agregar fila con los datos
            $html .= '<tr>';
            $html .= '<td>' . $examen['Examen1'] . '</td>'; // Prueba
            $html .= '<td>' . $examen['Resultado1'] . ' %</td>'; // Resultado
            $html .= '<td>2 - 6</td>'; // Valores de referencia
            $html .= '</tr>';
            break;
        case 'Plaquetas - Hemograma':
            $html .= '<tr>';
            $html .= '<td colspan="3" style="text-align: center;"><b>LÍNEA PLAQUETARIA</b></td>';
            $html .= '</tr>';
            // Estructura de la tabla
            // Agregar fila con los datos
            $html .= '<tr>';
            $html .= '<td>' . $examen['Examen1'] . '</td>'; // Prueba
            $html .= '<td>' . $examen['Resultado1'] . ' 10^9/L</td>'; // Resultado
            $html .= '<td>150 - 450</td>'; // Valores de referencia
            $html .= '</tr>';
            break;
        case 'MVP - Hemograma':
            // Agregar fila con los datos
            $html .= '<tr>';
            $html .= '<td>' . $examen['Examen1'] . '</td>'; // Prueba
            $html .= '<td>' . $examen['Resultado1'] . ' fl</td>'; // Resultado
            $html .= '<td>6.5 - 12</td>'; // Valores de referencia
            $html .= '</tr>';
            break;
        case 'PDW - Hemograma':
            // Agregar fila con los datos
            $html .= '<tr>';
            $html .= '<td>' . $examen['Examen1'] . '</td>'; // Prueba
            $html .= '<td>' . $examen['Resultado1'] . ' %</td>'; // Resultado
            $html .= '<td>10 - 16</td>'; // Valores de referencia
            $html .= '</tr>';
            break;
        case 'PCT - Hemograma':
            // Agregar fila con los datos
            $html .= '<tr>';
            $html .= '<td>' . $examen['Examen1'] . '</td>'; // Prueba
            $html .= '<td>' . $examen['Resultado1'] . ' %</td>'; // Resultado
            $html .= '<td>0.11 - 0.6</td>'; // Valores de referencia
            $html .= '</tr>';
            $html .= '<tr>';
            $html .= '<td colspan="3" style="text-align: center;"><b><br/></b></td>';
            $html .= '</tr>';
            $html .= '<tr>';
            $html .= '<td colspan="3" style="text-align: center;"><b>FIN DE LOS RESULTADOS PARA HEMOGRAMA</b></td>';
            $html .= '</tr>';
            $html .= '</table><br/><br/><br/><br/><br/><br/><br/><br/><br/><br/><br/><br/><br/><br/><br/><br/><br/><br/><br/><br/>
            <br/><br/><br/><br/><br/><br/><br/><br/><br/><br/><br/>';
            $SaltoDePagina = true;
            $pdf->setPrintFooter(true);
            //Fin de los resultados de hemograma
            break;
        //Comienza el examen general de orina
        case 'Color - EXAMEN GENERAL DE ORINA':
            $html .= '<table width="100%" style="border-collapse: collapse; text-align: left; ">';
            $html .= '<tr>';
            $html .= '<td colspan="3" style="text-align: center;"><b>RESULTADOS DE EL EXAMEN GENERAL DE ORINA</b></td>';
            $html .= '</tr>';
            $html .= '<tr>';
            $html .= '<td colspan="3" style="text-align: center;"><b><br/></b></td>';
            $html .= '</tr>';
            $html .= '<tr>';
            $html .= '<td colspan="3" style="text-align: center;"><b>EXAMEN FISICO-QUIMICO</b></td>';
            $html .= '</tr>';
            $html .= '<tr>';
            $html .= '<td colspan="3" style="text-align: center;"><b><br/></b></td>';
            $html .= '</tr>';
            //<th width="33%"><b>VALORES DE REFERENCIA</b></th>
            $html .= '<tr>
                    <th width="33%"><b>PRUEBA</b></th>
                    <th width="33%"><b>RESULTADO</b></th>
                    
                    </tr>';
            $html .= '<tr>';
            $html .= '<td>' . $examen['Examen1'] . '</td>'; // Prueba
            $html .= '<td>' . $examen['Resultado1'] . '</td>'; // Resultado
            // // $html .= '<td>-</td>'; // Valores de referencia
            $html .= '</tr>';
            break;
        case 'Densidad - EXAMEN GENERAL DE ORINA':
            $html .= '<tr>';
            $html .= '<td>' . $examen['Examen1'] . '</td>'; // Prueba
            $html .= '<td>' . $examen['Resultado1'] . '</td>'; // Resultado
            // $html .= '<td>-</td>'; // Valores de referencia
            $html .= '</tr>';
            break;
        case 'Aspecto - EXAMEN GENERAL DE ORINA':
            $html .= '<tr>';
            $html .= '<td>' . $examen['Examen1'] . '</td>'; // Prueba
            $html .= '<td>' . $examen['Resultado1'] . '</td>'; // Resultado
            // $html .= '<td>-</td>'; // Valores de referencia
            $html .= '</tr>';
            break;
        case 'Ph - EXAMEN GENERAL DE ORINA':
            $html .= '<tr>';
            $html .= '<td>' . $examen['Examen1'] . '</td>'; // Prueba
            $html .= '<td>' . $examen['Resultado1'] . '</td>'; // Resultado
            // $html .= '<td>-</td>'; // Valores de referencia
            $html .= '</tr>';
            break;
        case 'Sangre/Hemoglobina - EXAMEN GENERAL DE ORINA':
            //cambios 07-08-25
            //asignar unidad de medida a variable
            $eryul = '';
            //si resultado es negativo limpiar variable de medida
            if (strtolower($examen['Resultado1']) === "negativo") {
                $eryul = '';
            } else {
                $eryul = 'Ery/ul';
            }
            //----------//------//
            $html .= '<tr>';
            $html .= '<td>' . $examen['Examen1'] . '</td>'; // Prueba
            $html .= '<td>' . $examen['Resultado1'] . ' ' . $eryul . '</td>'; // Resultado
            // $html .= '<td>-</td>'; // Valores de referencia
            $html .= '</tr>';
            break;
        case 'Esterasa Leucocitaria - EXAMEN GENERAL DE ORINA':
            //cambios 07-08-25
            //asignar unidad de medida a variable
            $Leuul = '';
            //si resultado es negativo limpiar variable de medida
            if (strtolower($examen['Resultado1']) === "negativo") {
                $Leuul = '';
            } else {
                $Leuul = 'Leu/ul';
            }
            //----------//------//
            $html .= '<tr>';
            $html .= '<td>' . $examen['Examen1'] . '</td>'; // Prueba
            $html .= '<td>' . $examen['Resultado1'] . ' ' . $Leuul . '</td>'; // Resultado
            // $html .= '<td>-</td>'; // Valores de referencia
            $html .= '</tr>';
            break;
        case 'Nitritos - EXAMEN GENERAL DE ORINA':
            $html .= '<tr>';
            $html .= '<td>' . $examen['Examen1'] . '</td>'; // Prueba
            $html .= '<td>' . $examen['Resultado1'] . '</td>'; // Resultado
            // $html .= '<td>-</td>'; // Valores de referencia
            $html .= '</tr>';
            break;
        case 'Proteínas - EXAMEN GENERAL DE ORINA':
            //cambios 07-08-25
            //asignar unidad de medida a variable
            $mgdl1 = '';
            //si resultado es negativo limpiar variable de medida
            if (strtolower($examen['Resultado1']) === "negativo") {
                $mgdl1 = '';
            } else {
                $mgdl1 = ' mg/dl';
            }
            //----------//------//
            $html .= '<tr>';
            $html .= '<td>' . $examen['Examen1'] . '</td>'; // Prueba
            $html .= '<td>' . $examen['Resultado1'] . ' ' . $mgdl1 . '</td>'; // Resultado
            // $html .= '<td>-</td>'; // Valores de referencia
            $html .= '</tr>';
            break;
        case 'Glucosa - EXAMEN GENERAL DE ORINA':
            //cambios 07-08-25
            //asignar unidad de medida a variable
            $mgdl2 = '';
            //si resultado es negativo limpiar variable de medida
            if (strtolower($examen['Resultado1']) === "negativo") {
                $mgdl2 = '';
            } else {
                $mgdl2 = ' mg/dl';
            }
            //------//------//
            $html .= '<tr>';
            $html .= '<td>' . $examen['Examen1'] . '</td>'; // Prueba
            $html .= '<td>' . $examen['Resultado1'] . ' ' . $mgdl2 . '</td>'; // Resultado
            // $html .= '<td>-</td>'; // Valores de referencia
            $html .= '</tr>';
            break;
        case 'Cuerpos Cetonicos - EXAMEN GENERAL DE ORINA':
            //cambios 07-08-25
            //asignar unidad de medida a variable
            $mgdl3 = '';
            //si resultado es negativo limpiar variable de medida
            if (strtolower($examen['Resultado1']) === "negativo") {
                $mgdl3 = '';
            } else {
                $mgdl3 = ' mg/dl';
            }
            //------//------//
            $html .= '<tr>';
            $html .= '<td>' . $examen['Examen1'] . '</td>'; // Prueba
            $html .= '<td>' . $examen['Resultado1'] . ' ' . $mgdl3 . '</td>'; // Resultado
            // $html .= '<td>-</td>'; // Valores de referencia
            $html .= '</tr>';
            break;
        case 'Urobilinogeno - EXAMEN GENERAL DE ORINA':
            $html .= '<tr>';
            $html .= '<td>' . $examen['Examen1'] . '</td>'; // Prueba
            $html .= '<td>' . $examen['Resultado1'] . '</td>'; // Resultado
            // $html .= '<td>-</td>'; // Valores de referencia
            $html .= '</tr>';
            break;
        case 'Bilirrubina - EXAMEN GENERAL DE ORINA':
            //cambios 07-08-25
            //asignar unidad de medida a variable
            $mgdl4 = '';
            //si resultado es negativo limpiar variable de medida
            if (strtolower($examen['Resultado1']) === "negativo") {
                $mgdl4 = '';
            } else {
                $mgdl4 = ' mg/dl';
            }
            //------//------//
            $html .= '<tr>';
            $html .= '<td>' . $examen['Examen1'] . '</td>'; // Prueba
            $html .= '<td>' . $examen['Resultado1'] . ' ' . $mgdl4 . '</td>'; // Resultado
            // $html .= '<td>-</td>'; // Valores de referencia
            $html .= '</tr>';
            $html .= '<tr>';
            $html .= '<td colspan="3" style="text-align: center;"><b><br/></b></td>';
            $html .= '</tr>';
            break;
        case 'Hematíes - EXAMEN GENERAL DE ORINA':
            $html .= '<tr>';
            $html .= '<td colspan="3" style="text-align: center;"><b>EXAMEN MICROSCOPICO</b></td>';
            $html .= '</tr>';
            $html .= '<tr>';
            $html .= '<td colspan="3" style="text-align: center;"><b><br/></b></td>';
            $html .= '</tr>';
            $html .= '<tr>';
            $html .= '<tr>';
            $html .= '<td>' . $examen['Examen1'] . '</td>'; // Prueba
            $html .= '<td>' . $examen['Resultado1'] . '</td>'; // Resultado
            // $html .= '<td>-</td>'; // Valores de referencia
            $html .= '</tr>';
            break;
        case 'Leucocitos - EXAMEN GENERAL DE ORINA':
            $html .= '<tr>';
            $html .= '<td>' . $examen['Examen1'] . '</td>'; // Prueba
            $html .= '<td>' . $examen['Resultado1'] . ' X Campo</td>'; // Resultado
            // $html .= '<td>-</td>'; // Valores de referencia
            $html .= '</tr>';
            break;
        case 'Cel. Epiteliales Escamosas - EXAMEN GENERAL DE ORINA':
            $html .= '<tr>';
            $html .= '<td>' . $examen['Examen1'] . '</td>'; // Prueba
            $html .= '<td>' . $examen['Resultado1'] . ' X Campo</td>'; // Resultado
            // $html .= '<td>-</td>'; // Valores de referencia
            $html .= '</tr>';
            break;
        case 'Cel. Epiteliales Redondas - EXAMEN GENERAL DE ORINA':
            $html .= '<tr>';
            $html .= '<td>' . $examen['Examen1'] . '</td>'; // Prueba
            $html .= '<td>' . $examen['Resultado1'] . '</td>'; // Resultado
            // $html .= '<td>-</td>'; // Valores de referencia
            $html .= '</tr>';
            break;
        case 'Cilindros - EXAMEN GENERAL DE ORINA':
            $html .= '<tr>';
            $html .= '<td>' . $examen['Examen1'] . '</td>'; // Prueba
            $html .= '<td>' . $examen['Resultado1'] . '</td>'; // Resultado
            // $html .= '<td>-</td>'; // Valores de referencia
            $html .= '</tr>';
            break;
        case 'Cristales - EXAMEN GENERAL DE ORINA':
            $html .= '<tr>';
            $html .= '<td>' . $examen['Examen1'] . '</td>'; // Prueba
            $html .= '<td>' . $examen['Resultado1'] . '</td>'; // Resultado
            // $html .= '<td>-</td>'; // Valores de referencia
            $html .= '</tr>';
            break;
        case 'Bacterias - EXAMEN GENERAL DE ORINA':
            $html .= '<tr>';
            $html .= '<td>' . $examen['Examen1'] . '</td>'; // Prueba
            $html .= '<td>' . $examen['Resultado1'] . '</td>'; // Resultado
            // $html .= '<td>-</td>'; // Valores de referencia
            $html .= '</tr>';
            break;
        case 'Levaduras - EXAMEN GENERAL DE ORINA':
            $html .= '<tr>';
            $html .= '<td>' . $examen['Examen1'] . '</td>'; // Prueba
            $html .= '<td>' . $examen['Resultado1'] . '</td>'; // Resultado
            // $html .= '<td>-</td>'; // Valores de referencia
            $html .= '</tr>';
            break;
        case 'HIFAS - EXAMEN GENERAL DE ORINA':
            $html .= '<tr>';
            $html .= '<td>' . $examen['Examen1'] . '</td>'; // Prueba
            $html .= '<td>' . $examen['Resultado1'] . '</td>'; // Resultado
            // $html .= '<td>-</td>'; // Valores de referencia
            $html .= '</tr>';
            break;
        case 'Filamentos Mucoides - EXAMEN GENERAL DE ORINA':
            $html .= '<tr>';
            $html .= '<td>' . $examen['Examen1'] . '</td>'; // Prueba
            $html .= '<td>' . $examen['Resultado1'] . '</td>'; // Resultado
            // $html .= '<td>-</td>'; // Valores de referencia
            $html .= '</tr>';
            break;
        case 'Parasitos - EXAMEN GENERAL DE ORINA':
            $html .= '<tr>';
            $html .= '<td>' . $examen['Examen1'] . '</td>'; // Prueba
            $html .= '<td>' . $examen['Resultado1'] . '</td>'; // Resultado
            // $html .= '<td>-</td>'; // Valores de referencia
            $html .= '</tr>';
            $html .= '<tr>';
            $html .= '<td colspan="3" style="text-align: center;"><b><br/></b></td>';
            $html .= '</tr>';
            $html .= '<tr>';
            $html .= '<td colspan="3" style="text-align: center;"><b>FIN DE LOS RESULTADOS PARA EL EXAMEN GENERAL DE ORINA</b></td>';
            $html .= '</tr>';
            $html .= '</table><br/><br/><br/><br/><br/><br/><br/><br/><br/><br/><br/>
            <br/><br/><br/><br/><br/><br/><br/><br/><br/><br/><br/>';
            $SaltoDePagina = true;
            break;
        //Fin de los resultados de el examen general de orina
        //Caso de el grupo bacteriologia para antibiograma
        case 'Antibiograma - ':
            if ($AntibiogramaContador === 1) {
                $html .= '</table>';
                $html .= '<div style="text-align: center; font-weight: bold;">ANTIBIOGRAMA</div>
                <br/>';
                $html .= '<table align="center" style="border: 1px solid black; border-collapse: collapse; width: 70%;">';
                $html .= '<tr>';
                $html .= '<th style="border: 1px solid black; padding: 5px;"><b>ANTIBIOTICO</b></th>';
                $html .= '<th style="border: 1px solid black; padding: 5px;"><b>CIM</b></th>';
                $html .= '<th style="border: 1px solid black; padding: 5px;"><b>SENSIBLE</b></th>';
                $html .= '<th style="border: 1px solid black; padding: 5px;"><b>RESISTENTE</b></th>';
                $html .= '</tr>';
                $html .= '<tr>';
                $html .= '<td style="border: 1px solid black; padding: 5px;">' . $examen['Antibiotico'] . '</td>'; // Valor ejemplo
                $html .= '<td style="border: 1px solid black; padding: 5px;">' . $examen['cim'] . '</td>'; // Valor ejemplo
                $html .= '<td style="border: 1px solid black; padding: 5px;">' . $examen['Sensible'] . '</td>'; // Valor ejemplo
                $html .= '<td style="border: 1px solid black; padding: 5px;">' . $examen['Resistente'] . '</td>'; // Valor ejemplo
                $html .= '</tr>';
            } else {
                $html .= '<tr>';
                $html .= '<td style="border: 1px solid black; padding: 5px;">' . $examen['Antibiotico'] . '</td>'; // Valor ejemplo
                $html .= '<td style="border: 1px solid black; padding: 5px;">' . $examen['cim'] . '</td>'; // Valor ejemplo
                $html .= '<td style="border: 1px solid black; padding: 5px;">' . $examen['Sensible'] . '</td>'; // Valor ejemplo
                $html .= '<td style="border: 1px solid black; padding: 5px;">' . $examen['Resistente'] . '</td>'; // Valor ejemplo
                $html .= '</tr>';
            }
            if ($ContadorExamenes === $TotalExamenes) {
                $html .= '</table>
                <br/>';
                $html .= '<div style="text-align: center; font-weight: bold;">Microorganismo Aislado: ' . $examen['Microorganismo'] . '</div><br/><br/>';
            }
            $AntibiogramaContador++;
            break;
        //Fin de el grupo de Bacteriología
        //Comienza el examen general de heces
        case 'Color - Heces General':

            $html .= '<table width="100%" style="border-collapse: collapse; text-align: left; ">';
            $html .= '<tr>';
            $html .= '<td colspan="3" style="text-align: center;"><b>RESULTADOS DE EL EXAMEN GENERAL DE HECES</b></td>';
            $html .= '</tr>';
            $html .= '<tr>';
            $html .= '<td colspan="3" style="text-align: center;"><b><br/></b></td>';
            $html .= '</tr>';
            $html .= '<tr>';
            $html .= '<th width="33%"><b>PRUEBA</b></th>
                    <th width="33%"><b>RESULTADO</b></th>
                    <th width="33%"><b>VALORES DE REFERENCIA</b></th>
                    </tr>
                    <tr>';
            $html .= '<td>' . $examen['Examen1'] . '</td>'; // Prueba
            $html .= '<td>' . $examen['Resultado1'] . '</td>'; // Resultado
            // $html .= '<td>-</td>'; // Valores de referencia
            $html .= '</tr>';
            break;
        case 'Consistencia - Heces General':
            $html .= '<tr>';
            $html .= '<td>' . $examen['Examen1'] . '</td>'; // Prueba
            $html .= '<td>' . $examen['Resultado1'] . '</td>'; // Resultado
            // $html .= '<td>-</td>'; // Valores de referencia
            $html .= '</tr>';
            break;
        case 'Mucus - Heces General':
            $html .= '<tr>';
            $html .= '<td>' . $examen['Examen1'] . '</td>'; // Prueba
            $html .= '<td>' . $examen['Resultado1'] . '</td>'; // Resultado
            // $html .= '<td>-</td>'; // Valores de referencia
            $html .= '</tr>';
            break;
        case 'Activos - Heces General':
            $html .= '<tr>';
            $html .= '<td>' . $examen['Examen1'] . '</td>'; // Prueba
            $html .= '<td>' . $examen['Resultado1'] . '</td>'; // Resultado
            // $html .= '<td>-</td>'; // Valores de referencia
            $html .= '</tr>';
            break;
        case 'Quistes - Heces General':
            $html .= '<tr>';
            $html .= '<td>' . $examen['Examen1'] . '</td>'; // Prueba
            $html .= '<td>' . $examen['Resultado1'] . '</td>'; // Resultado
            // $html .= '<td>-</td>'; // Valores de referencia
            $html .= '</tr>';
            break;
        case 'Huevos - Heces General':
            $html .= '<tr>';
            $html .= '<td>' . $examen['Examen1'] . '</td>'; // Prueba
            $html .= '<td>' . $examen['Resultado1'] . '</td>'; // Resultado
            // $html .= '<td>-</td>'; // Valores de referencia
            $html .= '</tr>';
            break;
        case 'Larvas - Heces General':
            $html .= '<tr>';
            $html .= '<td>' . $examen['Examen1'] . '</td>'; // Prueba
            $html .= '<td>' . $examen['Resultado1'] . '</td>'; // Resultado
            // $html .= '<td>-</td>'; // Valores de referencia
            $html .= '</tr>';
            break;
        case 'Otros - Heces General':
            $html .= '<tr>';
            $html .= '<td>' . $examen['Examen1'] . '</td>'; // Prueba
            $html .= '<td>' . $examen['Resultado1'] . '</td>'; // Resultado
            // $html .= '<td>-</td>'; // Valores de referencia
            $html .= '</tr>';
            break;
        case 'Restos Alimenticios macroscópicos - Heces General':
            $html .= '<tr>';
            $html .= '<td>' . $examen['Examen1'] . '</td>'; // Prueba
            $html .= '<td>' . $examen['Resultado1'] . '</td>'; // Resultado
            // $html .= '<td>-</td>'; // Valores de referencia
            $html .= '</tr>';
            break;
        case 'Restos Alimenticios microscópicos - Heces General':
            $html .= '<tr>';
            $html .= '<td>' . $examen['Examen1'] . '</td>'; // Prueba
            $html .= '<td>' . $examen['Resultado1'] . '</td>'; // Resultado
            // $html .= '<td>-</td>'; // Valores de referencia
            $html .= '</tr>';
            break;
        case 'Leucocitos - Heces General':
            $html .= '<tr>';
            $html .= '<td>' . $examen['Examen1'] . '</td>'; // Prueba
            $html .= '<td>' . $examen['Resultado1'] . 'X Campo</td>'; // Resultado
            // $html .= '<td>-</td>'; // Valores de referencia
            $html .= '</tr>';
            break;
        case 'Hematíes - Heces General':
            $html .= '<tr>';
            $html .= '<td>' . $examen['Examen1'] . '</td>'; // Prueba
            $html .= '<td>' . $examen['Resultado1'] . 'X Campo</td>'; // Resultado
            // $html .= '<td>-</td>'; // Valores de referencia
            $html .= '</tr>';
            $html .= '<tr>';
            $html .= '<td colspan="3" style="text-align: center;"><b><br/></b></td>';
            $html .= '</tr>';
            $html .= '<tr>';
            $html .= '<td colspan="3" style="text-align: center;"><b>FIN DE LOS RESULTADOS PARA EL EXAMEN GENERAL DE HECES</b></td>';
            $html .= '</tr>';
            $html .= '</table>
            ';
            $SaltoDePagina = true;
            break;
        //Casos para coagulacion
        case 'Tiempo de Protombina - Factores de Coagulacion':
            if ($ContadorExamenes === 1) {
                $html .= '<table><tr><td colspan="3" style="text-align: center;"><b>COAGULACION</b></td></tr></table><br/><br/>';
                $html .= '<table style="border: 1px solid black; border-collapse: collapse; width: 100%; margin: 0 auto;">';
                $html .= '<tr>';
                $html .= '<th style="border: 1px solid black; padding: 5px;">PRUEBA</th>';
                $html .= '<th style="border: 1px solid black; padding: 5px;">PACIENTE</th>';
                $html .= '<th style="border: 1px solid black; padding: 5px;">VALORES NORMALES</th>';
                $html .= '<th style="border: 1px solid black; padding: 5px;">ISI</th>';
                $html .= '<th style="border: 1px solid black; padding: 5px;">CONTROL DEL DÍA</th>';
                $html .= '<th style="border: 1px solid black; padding: 5px;">INR</th>';
                $html .= '</tr>';
                $html .= '<tr>';
                $html .= '<td style="border: 1px solid black; text-align: center; padding: 5px;">' . $examen['Examen1'] . ' Seg.</td>';
                $html .= '<td style="border: 1px solid black; text-align: center; padding: 5px;">' . $examen['Resultado1'] . '</td>';
                $html .= '<td style="border: 1px solid black; text-align: center; padding: 5px;">(10.0 a 14.0) Seg.</td>';
                $html .= '<td style="border: 1px solid black; text-align: center; padding: 5px;">' . $examen['isi'] . '</td>';
                $html .= '<td style="border: 1px solid black; text-align: center; padding: 5px;">14 Seg</td>';
                $html .= '<td style="border: 1px solid black; text-align: center; padding: 5px;">' . $examen['inr'] . '</td>';
                $html .= '</tr>';
            } else {
                $html .= '</table>';
                $html .= 'COAGULACION';
                $html .= '<table style="border: 1px solid black; border-collapse: collapse; width: 60%; margin: 0 auto;">';
                $html .= '<tr>';
                $html .= '<th style="border: 1px solid black; padding: 5px;">PRUEBA</th>';
                $html .= '<th style="border: 1px solid black; padding: 5px;">PACIENTE</th>';
                $html .= '<th style="border: 1px solid black; padding: 5px;">VALORES NORMALES</th>';
                $html .= '<th style="border: 1px solid black; padding: 5px;">ISI</th>';
                $html .= '<th style="border: 1px solid black; padding: 5px;">CONTROL DEL DÍA</th>';
                $html .= '<th style="border: 1px solid black; padding: 5px;">INR</th>';
                $html .= '</tr>';
                $html .= '<tr>';
                $html .= '<td style="border: 1px solid black; text-align: center; padding: 5px;">' . $examen['Examen1'] . ' Seg.</td>';
                $html .= '<td style="border: 1px solid black; text-align: center; padding: 5px;">' . $examen['Resultado1'] . '</td>';
                $html .= '<td style="border: 1px solid black; text-align: center; padding: 5px;">(10.0 a 14.0) Seg.</td>';
                $html .= '<td style="border: 1px solid black; text-align: center; padding: 5px;">' . $examen['isi'] . '</td>';
                $html .= '<td style="border: 1px solid black; text-align: center; padding: 5px;">14 Seg</td>';
                $html .= '<td style="border: 1px solid black; text-align: center; padding: 5px;">' . $examen['inr'] . '</td>';
                $html .= '</tr>';
            }
            break;
        case 'Tiempo de Tromboplastina Parcial Activa - Factores de Coagulacion':
            $html .= '<tr>';
            $html .= '<td style="border: 1px solid black; text-align: center; padding: 5px;">' . $examen['Examen1'] . ' Seg.</td>';
            $html .= '<td style="border: 1px solid black; text-align: center; padding: 5px;">' . $examen['Resultado1'] . '</td>';
            $html .= '<td style="border: 1px solid black; text-align: center; padding: 5px;">(21.0 a 33.0) Seg.</td>';
            $html .= '<td style="border: 1px solid black; text-align: center; padding: 5px;">' . $examen['isi'] . '</td>';
            $html .= '<td style="border: 1px solid black; text-align: center; padding: 5px;">32 Seg</td>';
            $html .= '<td style="border: 1px solid black; text-align: center; padding: 5px;">' . $examen['inr'] . '</td>';
            $html .= '</tr>';
            break;
        case 'Tiempo de Trombina - Factores de Coagulacion':
            $html .= '<tr>';
            $html .= '<td style="border: 1px solid black; text-align: center; padding: 5px;">' . $examen['Examen1'] . ' Seg.</td>';
            $html .= '<td style="border: 1px solid black; text-align: center; padding: 5px;">' . $examen['Resultado1'] . '</td>';
            $html .= '<td style="border: 1px solid black; text-align: center; padding: 5px;">(17-21) Seg.</td>';
            $html .= '<td style="border: 1px solid black; text-align: center; padding: 5px;">' . $examen['isi'] . '</td>';
            $html .= '<td style="border: 1px solid black; text-align: center; padding: 5px;"></td>';
            $html .= '<td style="border: 1px solid black; text-align: center; padding: 5px;">' . $examen['inr'] . '</td>';
            $html .= '</tr>';
            break;
        case 'Fibrinogeno - Factores de Coagulacion':
            $html .= '<tr>';
            $html .= '<td style="border: 1px solid black; text-align: center; padding: 5px;">' . $examen['Examen1'] . '</td>';
            $html .= '<td style="border: 1px solid black; text-align: center; padding: 5px;">' . $examen['Resultado1'] . ' ' . $medida . '</td>';
            $html .= '<td style="border: 1px solid black; text-align: center; padding: 5px;">(200-400) mg/dl</td>';
            $html .= '<td style="border: 1px solid black; text-align: center; padding: 5px;">' . $examen['isi'] . '</td>';
            $html .= '<td style="border: 1px solid black; text-align: center; padding: 5px;">368.0 ' . $medida . '</td>';
            $html .= '<td style="border: 1px solid black; text-align: center; padding: 5px;">' . $examen['inr'] . '</td>';
            $html .= '</tr></table><br/><br/><br/>';
            $SaltoDePagina = true;
            break;
        default: // Abre la fila de la tabla
            if ($SaltoDePagina === true || $IndexDefault === 1) {
                $html .= '<table width="100%" style="border-collapse: collapse; text-align: left;">';
                $SaltoDePagina = false;
            }
            if ($IndexDefault === 1) {
                $html .= '
            <tr>
                <td colspan="3" align="center"><b>RESULTADOS DE ' . $examen["NombreGrupo"] . '</b></td>
            </tr> 
            <tr>
            <td colspan="3" style="text-align: center;"><b><br/></b></td>
            </tr>
            <tr>
                <th width="33%"><b>PRUEBA</b></th>
                <th width="33%"><b>RESULTADO</b></th>
                <th width="33%"><b>VALORES DE REFERENCIA</b></th>
            </tr>
            <tr>
                <td>' . $examen["Examen1"] . '</td>
                <td>' . $examen["Resultado1"] . $medida . '/L</td>
                <td>' . $ValorReferencia . '</td>
            </tr>';
                $grupoAnterior = $examen["NombreGrupo"];
            } else {
                if ($examen["NombreGrupo"] !== $grupoAnterior) {
                    $html .= '
                <tr>
                    <td colspan="3" align="center"><b>RESULTADOS DE ' . $examen["NombreGrupo"] . '</b></td>
                </tr> 
                <tr>
                    <th width="33%"><b>PRUEBA</b></th>
                    <th width="33%"><b>RESULTADO</b></th>
                    <th width="33%"><b>VALORES DE REFERENCIA</b></th>
                </tr>';

                    // Actualizamos el nombre del grupo anterior para la próxima iteración
                    $grupoAnterior = $examen["NombreGrupo"];
                }
                $html .= '
            <tr>
                <td>' . $examen["Examen1"] . '</td>
                <td>' . $examen["Resultado1"] . $medida . '</td>
                <td>' . $ValorReferencia . '</td>
            </tr>';
            }

            if ($TotalExamenes === $ContadorExamenes) {
                $html .= '</table>';
                $pdf->setPrintFooter(true);
            }

            $IndexDefault++; // Incrementa el contador solo para "default".
            break;
    }
    $ContadorExamenes++;
}
$html .= '
</body>
</html> ';

$pdf->writeHTML($html, true, false, true, false, '');

// Cerrar y generar el PDF
$pdf->Output('nota_abono.pdf', 'I'); // 'I' para ver en el navegador, 'D' para descarga
