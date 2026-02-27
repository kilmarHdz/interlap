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

    require_once(__DIR__ . '/../../models/historia_clinica/mHistoriaClinica.php');

    $historiaClinica = new historiaClinica();



    date_default_timezone_set("America/El_Salvador");

    //Lista de variables

    $usuario = $_SESSION['vsUser'];

    $fecha = date("Y-m-d");

    $hora = date("H:i");



    // Obtener los datos enviados por AJAX

    $consultaPor = $_POST['consultaPor'];

    $presenteenfermedad1a = $_POST['presenteenfermedad1a'];

    $pa1a = $_POST['pa1a'];

    $pulso1a = $_POST['pulso1a'];

    $fr1a = $_POST['fr1a'];

    $t1a = $_POST['t1a'];

    $estatura = $_POST['estatura'];

    $pesoahorita = $_POST['pesoahorita'];

    $complementofisico1a = $_POST['complementofisico1a'];

    $antecedentes = $_POST['antecedentes'];

    $plan = $_POST['plan'];

    $observaciones = $_POST['observaciones'];

    $proximacita = $_POST['proximacita'];

    $cirugiaprogramada = $_POST['cirugiaprogramada'];

    $tipodecirugia = $_POST['tipodecirugia'];

    $pid = $_POST['pid'];

    $diagnostico_principal = $_POST['diagnostico_principal'];

    $diagnosticos = $_POST['diagnosticos'];



    //Establecer los diagnosticos separados por coma

    //$diagnosticosSeparados = implode(', ', $diagnosticos);



    // Establecer los diagnósticos separados por coma

    if (is_array($diagnosticos)) {

        $diagnosticosSeparados = implode(', ', $diagnosticos);

    } else {

        $diagnosticosSeparados = $diagnosticos;

    }



    $historiaClinica->agregarHistoriaClinica($conx, $pid, $fecha, $hora, $usuario, $consultaPor, $presenteenfermedad1a, $pa1a, $pulso1a, $fr1a, $t1a, $complementofisico1a, $antecedentes, $plan, $observaciones, $cirugiaprogramada, $tipodecirugia, $diagnostico_principal, $diagnosticosSeparados, $proximacita, $estatura, $pesoahorita);

    

    echo 'Exito';

?>