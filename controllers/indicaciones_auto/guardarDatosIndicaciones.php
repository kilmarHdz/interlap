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

require_once(__DIR__ . '/../../models/indicaciones_auto/mIndicacionesAuto.php');

$obj = new IndicacionesAuto();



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

if (array_key_exists('id_grupo', $_POST) || array_key_exists('medidas', $_POST) || array_key_exists('medicamentos', $_POST) || array_key_exists('examenes', $_POST) || array_key_exists('gabinete', $_POST)) {
    //Establecer los diagnosticos separados por coma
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

                $obj->IngresarIndicaciones($conx, $id_grupo, $medida, 'medidas');
            }
        }
    }





    //Ingresar Medicamentos.

    if ($medicamentos != "") {

        if (is_array($arrayMeds)) {

            foreach ($arrayMeds as $medicamento) {

                $obj->IngresarIndicaciones($conx, $id_grupo, $medicamento, 'medicamento');
            }
        }
    }



    //Ingresar Exámenes de Laboratorio.

    if ($examenes != "") {

        if (is_array($arrayExamenes)) {

            foreach ($arrayExamenes as $examen) {

                $obj->IngresarIndicaciones($conx, $id_grupo, $examen, 'examen');
            }
        }
    }



    //Ingresar Exámenes de Gabinete.

    if ($gabinete != "") {

        if (is_array($arrayGabinete)) {

            foreach ($arrayGabinete as $gab) {

                $obj->IngresarIndicaciones($conx, $id_grupo, $gab, 'gabinete');
            }
        }
    }



    echo 'Exito';
}else{
    echo "<script>top.location.replace('../../index.php?acc=vlogin');</script>";
}

?>