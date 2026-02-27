<?php
session_start();
if (!isset($_SESSION['vsUser']) || empty($_SESSION['vsUser'])) {
    echo "<script>top.location.replace('../../index.php?acc=vlogin');</script>";
    exit;
}
?>

<style>
    .mensajeerror {
        background-color: #ffadad;
        border: 1px solid red;
        padding: 10px;
        border-radius: 10px;
        position: absolute;
        left: 50%;
        top: 20px;
        transform: translateX(-50%);
    }
</style>
<?php
if ($_SERVER['REQUEST_METHOD'] === 'GET') {

    require("./views/fotos/img.php");
} elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $usuario = $_SESSION['vsUser'];
    $ordenid = isset($_POST['ordenid']) ? intval($_POST['ordenid']) : 0;

    require_once("../../models/gabinete/mGabinete.php");
    require_once("../../models/conexion-latin1.php");

    $obj = new Gabinete($conx);

    $pid = isset($_POST['pid']) ? intval($_POST['pid']) : 0;

    if ($pid <= 0) {
        echo "Error: Identificador de paciente no válido.";
        exit;
    }

    $ExamenesGabinete = $obj->ObtenerExamenesOrdenGabinete($conx, $ordenid);

    foreach($ExamenesGabinete as $datos){
        $examen = $datos['examen'];
    }
    
    $DatosPaciente = $obj->ObtenerPacienteID($conx, $pid);

    foreach($DatosPaciente as $info){
        $nombre1 = $info['nombre1']; 
        $nombre2 = $info['nombre2']; 
        $apellido1 = $info['apellido1']; 
        $apellido2 = $info['apellido2']; 

    }
    
    if($nombre1 && $nombre2 && $apellido1 && $apellido2){
        $nombrePaciente = $nombre1 . "-" . $nombre2 . "-" . $apellido1 . "-" . $apellido2; // en los registros antiguos con los 4 campos llenos
    }
    else{
        $nombrePaciente = $nombre1 . "-" . $apellido1; // en los registros recientes con 2 campos llenos
    }

    $fecha = date("y-m-d");

    // Formatear el nombre de la carpeta eliminando caracteres especiales
    $nombreCarpeta = $fecha . "-pid-" . $pid . '-ordenid-' . $ordenid . '-' . preg_replace('/[^A-Za-z0-9- ]/', '', $nombrePaciente);

    $palabrasClave = [
        'rayos x'   => ['../../assets/gabinete/rayosx/', './assets/gabinete/rayosx/'],
        'Esofagografía'   => ['../../assets/gabinete/rayosx/', './assets/gabinete/rayosx/'],
        'TDS'   => ['../../assets/gabinete/rayosx/', './assets/gabinete/rayosx/'],
        'Enema baritado'   => ['../../assets/gabinete/rayosx/', './assets/gabinete/rayosx/'],
        'Transito intestinal'   => ['../../assets/gabinete/rayosx/', './assets/gabinete/rayosx/'],

        'Tomografía'   => ['../../assets/gabinete/tomografias/', './assets/gabinete/tomografias/'],

        'Ultrasonografía'   => ['../../assets/gabinete/ultrasonografias/', './assets/gabinete/ultrasonografias/'],

        'Reporte Endoscopias'   => ['../../assets/gabinete/endoscopias/', './assets/gabinete/endoscopias/'],
        'endoscopia'   => ['../../assets/gabinete/endoscopias/', './assets/gabinete/endoscopias/'],
        'colonoscopia'   => ['../../assets/gabinete/endoscopias/', './assets/gabinete/endoscopias/'],
        'fibrobroncoscopia'   => ['../../assets/gabinete/endoscopias/', './assets/gabinete/endoscopias/'],
        'histeroscopia'   => ['../../assets/gabinete/endoscopias/', './assets/gabinete/endoscopias/'],

        'Electrocardiograma'   => ['../../assets/gabinete/electrocardiogramas/', './assets/gabinete/electrocardiogramas/'],

        'Ecocardiograma'   => ['../../assets/gabinete/ecocardiogramas/', './assets/gabinete/ecocardiogramas/'],
        
        'resonancia'   => ['../../assets/gabinete/resonancia/', './assets/gabinete/resonancia/'],

        'espirometria' => ['../../assets/gabinete/otros/', './assets/gabinete/otros/'],

        'Angiotac' => ['../../assets/gabinete/otros/', './assets/gabinete/otros/'],
    ];

    
    $rutaFisica = '../../assets/gabinete/'; // Ruta por defecto
    $rutaBD = './assets/gabinete/';
    
    foreach ($palabrasClave as $clave => $rutas) {
        if (stripos($examen, $clave) !== false) {
            $rutaFisicaBase = $rutas[0];
            $rutaBDBase = $rutas[1];
            break; // Una vez encontrada una coincidencia, salimos del bucle
        }
    }
    
    // Agregar la carpeta personalizada del paciente
    $rutaFisica = $rutaFisicaBase . $nombreCarpeta . '/';
    $rutaBD = $rutaBDBase . $nombreCarpeta . '/';
    
    // Buscar si ya existe una carpeta con el mismo pid y ordenid
    $coincidencias = glob($rutaFisicaBase . "*-pid-$pid-ordenid-$ordenid-*/");

    if (!empty($coincidencias)) {
        // Obtener la primera coincidencia
        $rutaExistente = reset($coincidencias);

        // Usar la misma ruta tanto para archivos como para la BD
        $rutaFisica = $rutaExistente;
        $rutaBD = str_replace('../../assets', './assets', $rutaExistente); 

    } else {
        // Si no hay coincidencias, crear la carpeta con la fecha actual
        if (!file_exists($rutaFisica)) {
            mkdir($rutaFisica, 0777);
        }
    }

    
    $resultado = $obj->subirImagen($_FILES['imagen'], $pid, $conx, $rutaFisica, $rutaBD, $ordenid, $usuario);
    if ($resultado['success']) { 
        echo "<script>
            setTimeout(function() {
                window.parent.location.href = '../../index.php?acc=vImagenesGabinete&pid=" . $pid . "&ordenid=" . $ordenid . "';
            });
          </script>";
    } else {
        echo "<span class='mensajeerror'>Error al subir imagen: " . $resultado['error'] . "</span>";
        echo "<script>
            setTimeout(function() {
                window.parent.location.href = '../../index.php?acc=vGabineteExams&pid=" . $pid . "';
            },3000);
          </script>";
    }
    
}
?>