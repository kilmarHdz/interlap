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

    require_once("./controllers/functions.php");

    require_once("./models/recordatorios/mRecordatorios.php");



    $obj = new Recordatorios();

    switch ($ac_recordatorio) {

        case 1: //Mostrar la vista de Recordatorios de Cirugía al Staff Médico.

            $resultado1 = $obj->ObtenerCirugiaID($conx, $event_id);

            $cuantascirugias = $obj->CantObtenerCirugiaID($conx, $event_id);

            require("./views/recordatorios/vRecordatorios.php");

            break;

        case 2: //Mostrar la vista de Enviar Felicitación de Cumpleaños al Staff Médico.

            $resultado1 = $obj->ObtenerCumpleMedicos($conx);

            $rescumplemedicos = $obj->CantObtenerCumpleMedicos($conx);

            require("./views/recordatorios/vRecordatorioCumpleStaff.php");

            break;

        case 3: //Mostrar la vista de Enviar Felicitación de Cumpleaños a Pacientes.

            $resultado1 = $obj->ObtenerCumplePacientes($conx);

            $rescumplepacientes = $obj->CantObtenerCumplePacientes($conx);

            require("./views/recordatorios/vRecordatorioCumplePacientes.php");

            break;

        default:

            # code...

            break;

    }

?>