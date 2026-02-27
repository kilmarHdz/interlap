<?php
    // session_start();
    if (!isset($_SESSION['vsUser']) || empty($_SESSION['vsUser'])) {
        // header("Location: index.php?acc=vlogin");
        echo "<script>top.location.replace('../../index.php?acc=vlogin');</script>";
        exit;
    }
?>
<?php

    require_once('./models/conexion.php');

    require('./models/pacientes/mListado2.php');



    $obj = new Listado2();

    $resultado = $obj->ObtenerPacientes($conx);

    $resultado2 = $obj->ObtenerCantPacientes($conx);



    require('./views/pacientes/vListado2.php');

?>