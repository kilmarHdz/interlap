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

    require_once(__DIR__ . '/../../models/conexion-latin1.php');

    require_once(__DIR__ . '/../../controllers/functions.php');

    require_once(__DIR__ . '/../../models/signos_vitales/mSignosVitales.php');



    $signosVitales2 = new signosVitales();



    $idGrupo = trim($_POST['idGrupo']);

    $fechaGrupo = trim($_POST['fechaGrupo']);

    $tipoCirugia = trim($_POST['tipoCirugia']);

    $habitacion = trim($_POST['habitacion']);

    $pid = trim($_POST['pid']);



    date_default_timezone_set('America/El_Salvador');

    $fecha = date("Y-m-d");

    $hora = date("H:i");

    $usuario = $_SESSION['vsUser'];



    if($fechaGrupo == "") {

        echo "La fecha es obligatoria";

        exit();

    }



    $check = $signosVitales2->verificarExisteGrupo($conx, $fechaGrupo, $pid);

    $resCheck = unresmas($check,0);



    if($resCheck > 0) {

        echo "Existente";

        exit();

    }



    $signosVitales2->modificarSignosVitales($conx, $tipoCirugia, $habitacion, $fechaGrupo, $fecha, $hora, $usuario, $idGrupo);



    echo 'Exito';

?>