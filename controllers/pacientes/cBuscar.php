<?php
    // session_start();
    if (!isset($_SESSION['vsUser']) || empty($_SESSION['vsUser'])) {
        // header("Location: index.php?acc=vlogin");
        echo "<script>top.location.replace('../../index.php?acc=vlogin');</script>";
        exit;
    }
?>
<?php

    require_once("./models/conexion.php");

    require("./models/pacientes/mBuscar.php");



    $obj = new SearchPaciente();

    switch ($ac_bus_pac) {

        case 1://Vista de Formulario (Buscar Paciente x Exp)

            require("./views/pacientes/vBuscar.php");

            break;

        case 2://Buscar expediente y mostrar resultado

            $expediente = trim($_POST['numexp']);



            if($expediente == ""){

                echo "Ingrese el Número de Expediente";

                exit();

            }



            $resultado = $obj->ObtenerExpediente($conx, $expediente);

            $resultado2 = $obj->ObtenerCantPaciente($conx, $expediente);

            

            while($paciente = $resultado->fetch_array()){

                $nombre1 = $paciente['nombre1'];

                $nombre2 = $paciente['nombre2'];

                $apellido1 = $paciente['apellido1'];

                $apellido2 = $paciente['apellido2'];

            

                $nombreCompleto = $nombre1." ".$nombre2." ".$apellido1." ".$apellido2;



            }

            if($resultado2 === 0){

                echo "No hay pacientes con este expediente";

            }else{

                echo "Pacientes con Expediente <b># ".$expediente."</b>";

                echo "<table>";

                echo "<tr>";

                echo "<td>";

                echo "<b>".$nombreCompleto."</b>";

                echo "</td>";

                echo "<td>";

                echo "<a href="."index.php?acc=go_to_mod&pid=".$expediente.">Ver Expediente</a>";

                echo "</td>";

                echo "</tr>";

                echo "</table>";

            }

            break;

        case 3://Ir al expediente.

            

            break;

        default:

            # code...

            break;

    }

?>