<?php
// Mostrar errores en pantalla (opcional mientras desarrollas)

use Spipu\Html2Pdf\Tag\Html\S;

ini_set('display_errors', 1);

// Reportar todos los errores
error_reporting(E_ALL);

// Registrar errores en el archivo de log
ini_set('log_errors', 1);
ini_set('error_log', __DIR__ . '/error_log.txt');

session_start();

if (!isset($_SESSION['vsUser']) || empty($_SESSION['vsUser'])) {
    // header("Location: index.php?acc=vlogin");
    echo "<script>top.location.replace('../../index.php?acc=vlogin');</script>";
    exit;
}
?>
<?php
require_once("../../models/examenes/mExamenes.php");
require_once("../../models/conexion-latin1.php");
require_once("../../controllers/functions.php");

$ExamenesModel = new Examenes($conx);

if (array_key_exists('pid', $_POST) && $_POST['pid'] != "") {
    $usuario = $_SESSION['vsUser'];
    $pid = $_POST['pid'];
    $fecha = date("Y-m-d");
    $examenes = array();
    $examenes = isset($_POST['examenes']) && is_array($_POST['examenes']) ? $_POST['examenes'] : [];
    $doctor = isset($_POST['doctor']) ? $_POST['doctor'] : '';
    $ordenid = isset($_POST['ordenid']) ? $_POST['ordenid'] : '';
    $otro = isset($_POST['otro']) ? $_POST['otro'] : '';
    $examenesnum = count($examenes) + (!empty($otro) ? 1 : 0);
    if ($ordenid === '0') {
        $resinforden = $ExamenesModel->ObtenerMaxOrdenID($conx);
        if ($resinforden == "") {
            $ordenid = 1;
        } else {
            $ordenid = $resinforden + 1;
        }
        // Agregar a laboratorio2
        $insertarOrden = $ExamenesModel->InsertarOrdenLaboratorio($conx, $pid, $ordenid, $fecha, $usuario, $doctor);
        //Agregar a laboratorio
    }

    $nombreExamen = '';
    $grupos_con_observaciones = [];

    for ($i = 0; $i < $examenesnum; $i++) {
        if (isset($examenes) && !empty($examenes)) {
            $esteexamen = $examenes[$i];
            // Supongamos que $examenes[$i] tiene el valor "Eosinofilos en Sangre - HEMATOLOGIA"
            $contenido = $esteexamen;
            // Usamos explode() para separar la cadena en dos partes, utilizando el guion (-) como delimitador
            $partes = explode(' - ', $contenido);
            $grupo;
            // Verificamos que la cadena se haya dividido correctamente
            if (count($partes) == 2) {
                $nombreExamen = $partes[0];  // Parte antes del guion
                $categoria = $partes[1];     // Parte después del guion 
                //Buscamos el id de el grupo para la insersion cuando son examenes individuales
                $categoria = trim($categoria);
                $grupo = $ExamenesModel->ObtenerIdGrupoExamen($conx, $categoria);
            } else {
                // Si no se encuentra un guion, quiere decir que es un grupo de examenes, y se procede con su busueda
                $esteexamen = trim($esteexamen);
                $grupo = $ExamenesModel->ObtenerIdGrupoExamen1($conx, $esteexamen);
            }
        }
        //Caso cuando se manda otro tipo de examen que no se encuentra en el formulario
        else if ($otro !== null && $otro !== '') {
            $esteexamen = $otro;
            $nombreExamen = $otro;
            $grupo_buscar = 'Otra Categoria';
            $grupo = $ExamenesModel->ObtenerIdGrupoExamen1($conx, $grupo_buscar);
        }
        // Esto debe ir fuera del switch y mantenerse durante todas las ejecuciones (por ejemplo, antes del loop que contiene el switch):
        switch ($esteexamen) {
            case "PERFIL METABOLICO 1":
                $ExamenesModel->PerfilMetabolico1($conx, $ordenid, $grupo, $pid);
                break;
            case "PERFIL METABOLICO 2":
                $ExamenesModel->PerfilMetabolico2($conx, $ordenid, $grupo, $pid);
                break;
            case "PERFIL METABOLICO 3":
                $ExamenesModel->PerfilMetabolico3($conx, $ordenid, $grupo, $pid);
                break;
            case "BACTEROLOGIA":
                $ExamenesModel->Bacteriologia($conx, $ordenid, $grupo, $pid);
                break;
            case "PERFIL TOLERANCIA GLUCOSA":
                $ExamenesModel->PerfilToleranciaGlucosa($conx, $ordenid, $grupo, $pid);
                break;
            case "PERFIL ELECTROLITOS":
                $ExamenesModel->PerfilElectrolitos($conx, $ordenid, $grupo, $pid);
                break;
            case "FROTIS DE SANGRE PERIFERICA":
                $ExamenesModel->FrotisDeSangrePeriferica($conx, $ordenid, $grupo, $pid);
                break;
            case "PERFIL HEMATOLOGIA 1":
                $ExamenesModel->PerfilHematologia1($conx, $ordenid, $grupo, $pid);
                break;
            case "FROTIS/COLORACION DE GRAM":
                $ExamenesModel->FrotisColoracionDeGram($conx, $ordenid, $grupo, $pid);
                break;
            case "PERFIL HEMOGRAMA COMPLETO":
                $ExamenesModel->PerfilHemogramaCompleto($conx, $ordenid, $grupo, $pid);
                break;
            case "PERFIL HEPATICO":
                $ExamenesModel->PerfilHepatico($conx, $ordenid, $grupo, $pid);
                break;
            case "PERFIL TIROIDEO":
                $ExamenesModel->PerfilTiroideo($conx, $ordenid, $grupo, $pid);
                break;
            case "PERFIL CARDIACO":
                $ExamenesModel->PerfilCardiaco($conx, $ordenid, $grupo, $pid);
                break;
            case "PERFIL DE COAGULACION":
                $ExamenesModel->PerfilCoagulacion($conx, $ordenid, $grupo, $pid);
                break;
            case "PERFIL ECONOMICO DE RUTINA":
                $ExamenesModel->PerfilEconomicoDeRutina($conx, $ordenid, $grupo, $pid);
                break;
            case "PERFIL REUMATOIDEO":
                $ExamenesModel->PerfilReumatoideo($conx, $ordenid, $grupo, $pid);
                break;
            case "PERFIL QUIMICO":
                $ExamenesModel->PerfilQuimico($conx, $ordenid, $grupo, $pid);
                break;
            case "PERFIL DROGAS DE ABUSO":
                $ExamenesModel->PerfilDrogasDeAbuso($conx, $ordenid, $grupo, $pid);
                break;
            case "PERFIL PRE-OPERATORIO":
                $ExamenesModel->PerfilPreOperatorio($conx, $ordenid, $grupo, $pid);
                break;
            case "PERFIL FEBRIL":
                $ExamenesModel->PerfilFebril($conx, $ordenid, $grupo, $pid);
                break;
            case "PERFIL RENAL":
                $ExamenesModel->PerfilRenal($conx, $ordenid, $grupo, $pid);
                break;
            case "PERFIL PRENATAL PARCIAL":
                $ExamenesModel->PerfilPreNatalParcial($conx, $ordenid, $grupo, $pid);
                break;
            case "PERFIL PRE-NATAL":
                $ExamenesModel->PerfilPreNatal($conx, $ordenid, $grupo, $pid);
                break;
            case "PERFIL LIPIDOS TOTALES":
                $ExamenesModel->PerfilLipidosTotales($conx, $ordenid, $grupo, $pid);
                break;
            case "PERFIL DE RUTINA":
                $ExamenesModel->PerfilDeRutina($conx, $ordenid, $grupo, $pid);
                break;
            case "PERFIL EJECUTIVO":
                $ExamenesModel->PerfilEjecutivo($conx, $ordenid, $grupo, $pid);
                break;
            case "PERFIL HEMATOLOGICO":
                $ExamenesModel->PerfilHematologico($conx, $ordenid, $grupo, $pid);
                break;
            case "PERFIL COMPLETO":
                $ExamenesModel->PerfilCompleto($conx, $ordenid, $grupo, $pid);
                break;
            case "Tiempo y Valor de Protrombina":
                $ExamenesModel->TiempoYValorDeProtrombina($conx, $ordenid, $grupo, $pid);
                break;
            default:
                $ExamenesModel->ExamenesIndividuales($conx, $ordenid, $grupo, $nombreExamen, $pid, $grupos_con_observaciones);
                break;
        }
    }
    $redirect = <<<REDIRECT
                    <script type="text/javascript" language="javascript">
                        top.location.href="/interlap/sistema/index.php?acc=vExamenes&pid=$pid";
                    </script>
                REDIRECT;
    echo $redirect;
} else {
    echo "<script>top.location.replace('../../index.php?acc=vlogin');</script>";
}
?>