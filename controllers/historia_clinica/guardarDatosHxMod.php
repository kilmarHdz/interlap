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

    require_once(__DIR__ . '/../../models/historia_clinica/mHistoriaClinica.php');



    $historiaClinica = new historiaClinica();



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

    $idHx = $_POST['idHx'];



    if (is_array($diagnosticos)) {

        $diagnosticosSeparados = implode(', ', $diagnosticos);

    } else {

        $diagnosticosSeparados = $diagnosticos;

    }



    $historiaClinica->modificarHistoriaClinica($conx, $consultaPor, $presenteenfermedad1a, $pa1a, $pulso1a, $fr1a, $t1a, $complementofisico1a, $antecedentes, $plan, $observaciones, $cirugiaprogramada, $tipodecirugia, $diagnostico_principal, $diagnosticosSeparados, $proximacita, $estatura, $pesoahorita, $idHx);



    echo 'Exito';

?>