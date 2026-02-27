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

    require_once("./models/evaluacion_cirugias/mEvaluacion.php");



    $obj = new Evaluacion();

    switch ($ac_eva_cirugias) {

        case 1: //Mostrar la vista de Evaluaciones de Cirugías.

            require("./views/evaluacion_cirugias/vEvaluacion.php");

            break;

        case 2:

            require("./views/evaluacion_cirugias/vVerEvaluacion.php");

            break;

    }

?>