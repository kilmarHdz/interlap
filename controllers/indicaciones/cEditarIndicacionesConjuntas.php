<?php
    if (!isset($_SESSION['vsUser']) || empty($_SESSION['vsUser'])) {
        // header("Location: index.php?acc=vlogin");
        echo "<script>top.location.replace('../../index.php?acc=vlogin');</script>";
        exit;
    }
    
require_once("./models/conexion-latin1.php");
require_once("./models/indicaciones/mIndicaciones.php");
require_once("./controllers/functions.php");

$indicacionesModel = new Indicaciones;


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $grupo = $_POST['grupo'] ?? null;
    $jsonData = $_POST['datos'] ?? ''; 


    // Decodificar JSON
    $indicacionesData = json_decode($jsonData, true);

    if (!$grupo || !$indicacionesData) {
        echo "Error: No se recibieron datos válidos para editar.";
        exit;
    }

    // Arrays para almacenar las indicaciones categorizadas
    $medidas = [];
    $medicamento = [];
    $examen = [];
    $gabinete = [];

    // Asignar cada dato del JSON a una variable individual y filtrarlos por tipo
    foreach ($indicacionesData as $index => $indicacion) { 
        
        // Filtrar según el tipo
        if ($indicacion['tipo'] == 'medidas') {
            $medidas[] = [
                'indicacion' => $indicacion['indicacion'],
            ];
        } elseif ($indicacion['tipo'] == 'medicamento') {
            $medicamento[] = [
                'indicacion' => $indicacion['indicacion'],
                'tipo' => $indicacion['tipo']
            ];
        } elseif ($indicacion['tipo'] == 'examen') {
            $examen[] = [
                'indicacion' => $indicacion['indicacion'],
                'tipo' => $indicacion['tipo']
            ];
        } elseif ($indicacion['tipo'] == 'gabinete') {
            $gabinete[] = [
                'indicacion' => $indicacion['indicacion'],
                'tipo' => $indicacion['tipo']
            ];
        }
    }
    $medidasJSON = json_encode($medidas);  // Convierte el array a JSON
    $medicamentosJSON = json_encode($medicamento);  // Convierte el array a JSON
    $examenJSON = json_encode($examen);  // Convierte el array a JSON
    $gabineteJSON = json_encode($gabinete);  // Convierte el array a JSON



} else {
    echo "Acceso no permitido.";
    exit;
}




$datos = $indicacionesModel->ObtenerGrupoIndicacionesID($conx, $grupo);

foreach ($datos as $dato) {
    $pid = $dato['pid'];

    $fechacirugia = $dato['fechacirugia'];

    $tipodecirugia = $dato['tipodecirugia'];

    $fechayabuena = fechaok($fechacirugia);

    $estecirujano = $dato['cirujanoprincipal'];

    $habitacion = $dato['habitacion'];
}


$InfoPaciente = [];

$pacienteinfo = $indicacionesModel->ObtenerPacienteID($conx, $pid);

foreach ($pacienteinfo as $info) {
    $nombre1 = $info['nombre1'];

    $nombre2 = $info['nombre2'];

    $apellido1 = $info['apellido1'];

    $apellido2 = $info['apellido2'];

    $fechanac = $info['fechanac'];
}

$nombrepaciente = "$nombre1 $nombre2 $apellido1 $apellido2";

$edad = calcage($fechanac);
if ($edad == 0) {
    $mostraredad = "Menos de un año";
} else {
    if ($edad < 0) {
        $mostraredad = "No definida";
    } else {
        $mostraredad = $edad . " Años";
    }
}

if ($estecirujano != "") {
    $mostrarcirujano = unresmas(mysqli_query($conx, "select nombre from medicos where login='$estecirujano'"), 0);
} else {
    $mostrarcirujano = "";
}






require("views/indicaciones/vEditarIndicacionesConjuntas.php");
