<?php
    // session_start();
    if (!isset($_SESSION['vsUser']) || empty($_SESSION['vsUser'])) {
        // header("Location: index.php?acc=vlogin");
        echo "<script>top.location.replace('../../index.php?acc=vlogin');</script>";
        exit;
    }
?>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<?php

    require_once("./models/conexion-latin1.php");

    require_once("./models/consultar_cirugias/mConsultar.php");



    $obj = new Consultar();

    switch ($ac_consultar_cir) {

        case 1: //Mostrar la vista de Consultar de Cirugías.

            require("./views/consultar_cirugias/vConsultar.php");

            break;

        case 2: //Mostrar el highslide con el formulario para obtener cirugías programadas.

            require("./views/consultar_cirugias/vFormCirugiasRegistradas.php");

            break;

    }

?>