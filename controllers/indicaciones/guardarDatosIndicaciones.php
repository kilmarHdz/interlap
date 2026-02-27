<?php
session_start();
if (!isset($_SESSION['vsUser']) || empty($_SESSION['vsUser'])) {
    // header("Location: index.php?acc=vlogin");
    echo "<script>top.location.replace('../../index.php?acc=vlogin');</script>";
    exit;
}
?>
<?php
// session_start();
//Recibir los datos del cuerpo de la solicitud POST
$datosRecibidos = json_decode(file_get_contents('php://input'), true);

require_once(__DIR__ . '/../../models/conexion-latin1.php');
require_once(__DIR__ . '/../../models/indicaciones/mIndicaciones.php');
require_once(__DIR__ . '/../../controllers/functions.php');
$obj = new Indicaciones();

date_default_timezone_set("America/El_Salvador");
//Lista de variables
$usuario = $_SESSION['vsUser'];
$fecha = date("Y-m-d");
$hora = date("H:i");

// Obtener los datos enviados por AJAX
$id_grupo = $_POST['id_grupo'];
//$diagnosticos = $_POST['diagnosticos'];
$medidas = $_POST['medidas'];
$medicamentos = $_POST['medicamentos'];
$examenes = $_POST['examenes'];
$gabinete = $_POST['gabinete'];
$user = $_POST['user'];
$pid = $_POST['pid'];

if (array_key_exists('medidas', $_POST) || array_key_exists('medicamentos', $_POST)|| array_key_exists('examenes', $_POST)|| array_key_exists('gabinete', $_POST)) {
    //Establecer los diagnosticos separados por coma
    //$diagnosticosSeparados = implode(', ', $diagnosticos);

    // Establecer los diagnósticos separados por coma
    //--------------------------------------------------------------------------
    $arrayMedidas = explode(",", $medidas);
    //--------------------------------------------------------------------------

    //--------------------------------------------------------------------------
    $arrayMeds = explode(",", $medicamentos);
    //--------------------------------------------------------------------------

    //--------------------------------------------------------------------------
    $arrayExamenes = explode(",", $examenes);
    //--------------------------------------------------------------------------

    //--------------------------------------------------------------------------
    $arrayGabinete = explode(",", $gabinete);
    //--------------------------------------------------------------------------

    //Ingresar Medidas Generales.
    if ($medidas != "") {
        if (is_array($arrayMedidas)) {
            foreach ($arrayMedidas as $medida) {
                $obj->IngresarIndicaciones($conx, $id_grupo, $fecha, $hora, $medida, 'medidas', $usuario);
            }
        }
    }
    //-------------------------------------------------------------------------------------------------------------

    //Ingresar Medicamentos.
    if ($medicamentos != "") {
        if (is_array($arrayMeds)) {
            foreach ($arrayMeds as $medicamento) {
                //Ingresar Medicamentos.
                $obj->IngresarIndicaciones($conx, $id_grupo, $fecha, $hora, $medicamento, 'medicamento', $usuario);
            }
        }
    }
    //-------------------------------------------------------------------------------------------------------------

    //Ingresar Exámenes de Laboratorio.
    if ($examenes != "") {
        if (is_array($arrayExamenes)) {
            foreach ($arrayExamenes as $examen) {
                $obj->IngresarIndicaciones($conx, $id_grupo, $fecha, $hora, $examen, 'examen', $usuario);
            }
        }
    }
    //-------------------------------------------------------------------------------------------------------------

    //Ingresar Exámenes de Gabinete.
    if ($gabinete != "") {
        if (is_array($arrayGabinete)) {
            foreach ($arrayGabinete as $gab) {
                $obj->IngresarIndicaciones($conx, $id_grupo, $fecha, $hora, $gab, 'gabinete', $usuario);
            }
        }
    }
    //-------------------------------------------------------------------------------------------------------------
    
    //Agregar la orden con los exámenes de laboratorio únicamente si los hay

    if ($examenes != "") {
        $inforden = mysqli_query($conx, "select max(ordenid) from laboratorio2");
        $resinforden = unresmas($inforden, 0);

        $consulta_medico_nombre = mysqli_query($conx, "SELECT nombre from medicos where login = '$user'");
        $nombre_medico = unresmas($consulta_medico_nombre, 0);
        

        if ($resinforden == "") {
            $ordenid = 1;
        } else {
            $ordenid = $resinforden + 1;
        }
        $grupos_con_observaciones = [];

        $obj->IngresarOrdenLaboratorio($conx, $pid, $ordenid, $fecha, $user, $nombre_medico);
        if (is_array($arrayExamenes)) {
            foreach ($arrayExamenes as $item) {
                list($nombre_examen, $grupo_examen) = explode("|", $item);
                $obj->IngresarExamenesLaboratorio($conx, $ordenid, $nombre_examen, $grupo_examen);
                $obj->ExamenesIndividuales($conx, $ordenid, $grupo_examen, $nombre_examen, $pid, $grupos_con_observaciones);
            }
        }

    }
    //-------------------------------------------------------------------------------------------------------------

    //Agregar la orden con los exámenes de gabinete.
    /*$infordengab = mysqli_query($conx,"select max(ordenid) from rayosx2");
    $resinfordengab = unresmas($infordengab,0);

    if ($resinfordengab == ""){
        $ordenid_gab = 1;
    }else{
        $ordenid_gab = $resinfordengab + 1;
    }

    $obj->IngresarOrdenGabinete($conx, $pid, $ordenid_gab, $fecha, $user);

    if($gabinete != ""){
        if(is_array($arrayGabinete)){
            foreach ($arrayGabinete as $gab) {
                $obj->IngresarExamenesGabinete($conx, $ordenid_gab, $gab);
            }
        }
    }*/

    if ($gabinete != "") {
        if (is_array($arrayGabinete)) {
            foreach ($arrayGabinete as $gab) {
                $infordengab = mysqli_query($conx, "select max(ordenid) from rayosx2");
                $resinfordengab = unresmas($infordengab, 0);

                if ($resinfordengab == "") {
                    $ordenid_gab = 1;
                } else {
                    $ordenid_gab = $resinfordengab + 1;
                }

                $obj->IngresarOrdenGabinete($conx, $pid, $ordenid_gab, $fecha, $user);

                $obj->IngresarExamenesGabinete($conx, $ordenid_gab, $gab);
            }
        }
    }
    //-------------------------------------------------------------------------------------------------------------

    echo 'Exito';
}else{
    echo "<script>top.location.replace('../../index.php?acc=vlogin');</script>";
}
?>