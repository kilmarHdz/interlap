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

    require_once(__DIR__ . '/../../models/historia_clinica/mControlesNotasMedicas.php');



    $interconsultas2 = new Interconsultas();



    date_default_timezone_set("America/El_Salvador");

    $usuario = $_SESSION['vsUser'];

    $fecha = date("Y-m-d");

    $hora = date("H:i");



    //Obtener los datos enviados por POST

    $idIngreso = $_POST['idIngreso'];

    $pid = $_POST['pid'];

    $evolucion = $_POST['evolucion'];

    $pa = $_POST['pa'];

    $pulso = $_POST['pulso'];

    $fr = $_POST['fr'];

    $temp = $_POST['temp'];

    $estatura = $_POST['estatura'];

    $peso = $_POST['peso'];

    $complementoFisico = $_POST['complementoFisico'];

    $diagnostico_principal = $_POST['diagnostico_principal'];

    $plan = $_POST['plan'];

    $cirugiaProgramada = $_POST['cirugiaProgramada'];

    $tipoCirugia = $_POST['tipoCirugia'];

    $proximaCita = $_POST['proximaCita'];

    $observaciones = $_POST['observaciones'];

    $diagnosticos = $_POST['diagnosticos'];



    $tipoControl = "interconsulta";



    // Establecer los diagnósticos separados por coma

    if (is_array($diagnosticos)) {

        $diagnosticosSeparados = implode(', ', $diagnosticos);

    } else {

        $diagnosticosSeparados = $diagnosticos;

    }



    $interconsultas2->agregarInterconsulta($conx, $pid, $fecha, $hora, $usuario, $evolucion, $pa, $pulso, 
    $fr, $temp, $estatura, $peso, $complementoFisico, $diagnostico_principal, $diagnosticosSeparados, $plan, 
    $cirugiaProgramada, $tipoCirugia, $proximaCita, $observaciones, $tipoControl, $idIngreso);



    echo "Exito";

?>