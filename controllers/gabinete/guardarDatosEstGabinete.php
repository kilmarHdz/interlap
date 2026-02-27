<?php
    session_start();
    if (!isset($_SESSION['vsUser']) || empty($_SESSION['vsUser'])) {
        // header("Location: index.php?acc=vlogin");
        echo "<script>top.location.replace('../../index.php?acc=vlogin');</script>";
        exit;
    }
?>
<?php
    //Recibir los datos del cuerpo de la solicitud POST

    $datosRecibidos = json_decode(file_get_contents('php://input'), true);



    require_once(__DIR__ . '/../../models/conexion-latin1.php');

    require_once(__DIR__ . '/../../models/gabinete/mGabinete.php');

    require_once(__DIR__ . '/../../controllers/functions.php');

    $obj = new Gabinete();



    date_default_timezone_set("America/El_Salvador");

    //Lista de variables

    $usuario = $_SESSION['vsUser'];

    $fecha = date("Y-m-d");

    $hora = date("H:i");



    // Obtener los datos enviados por AJAX

    $gabinete = $_POST['gabinete'];

    $datosClinicos = $_POST['datosClinicos'];

    $user = $_POST['user'];

    $pid = $_POST['pid'];



    //Establecer los diagnosticos separados por coma

    //$diagnosticosSeparados = implode(', ', $diagnosticos);



    // Establecer los diagnósticos separados por coma

    //--------------------------------------------------------------------------

    $arrayGabinete = explode(",", $gabinete);

    //--------------------------------------------------------------------------



    if($gabinete != ""){

        if(is_array($arrayGabinete)){

            foreach ($arrayGabinete as $gab) {

                $infordengab = mysqli_query($conx,"select max(ordenid) from rayosx2");

                $resinfordengab = unresmas($infordengab,0);



                if ($resinfordengab == ""){

                    $ordenid_gab = 1;

                }else{

                    $ordenid_gab = $resinfordengab + 1;

                }



                $obj->IngresarOrdenGabinete($conx, $pid, $ordenid_gab, $fecha, $datosClinicos, $user);



                $obj->IngresarExamenesGabinete($conx, $ordenid_gab, $gab);

            }

        }

    }

    //-------------------------------------------------------------------------------------------------------------



    echo 'Exito';

?>