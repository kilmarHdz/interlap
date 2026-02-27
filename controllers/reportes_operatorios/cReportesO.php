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

    require_once("./models/reportes_operatorios/mReportesO.php");

    require_once("./controllers/functions.php");



    $obj = new Reportes();

    switch ($ac_reporte_op) {

        case 1: //Ver los Reportes Operatorios.

            $pid = $_GET['pid'];

            $pid = (int)($pid);



            $user = $_SESSION["vsUser"];

            $rol = $_SESSION["vsRol"];



            $resultado1 = $obj->ObtenerDatosPaciente($conx, $pid);

            $respexistencia = $obj->ObtenerCantDatosPaciente($conx, $pid);



            $resultado2 = $obj->ObtenerReportesOperatorios($conx, $pid);

            $ressubsecuentes = $obj->ObtenerCantReportesOperatorios($conx, $pid);

            

            require("./views/reportes_operatorios/vReportesO.php");

            break;

        case 2://Ver Formulario para agregar Reporte Operatorio.

            $pid = $_GET['pid'];

            $pid = (int)($pid);



            $user = $_SESSION["vsUser"];

            $rol = $_SESSION["vsRol"];



            $resultado1 = $obj->ObtenerDatosPaciente($conx, $pid);

            $respexistencia = $obj->ObtenerCantDatosPaciente($conx, $pid);



            $resultado2 = $obj->ObtenerComplementoDiagnostico($conx, $pid);

            $resversiexiste = $obj->ObtenerCantComplementoDiagnostico($conx, $pid);



            $resultado9 = $obj->ObtenerMedicoID($conx, $user);

            while ($datos = $resultado9->fetch_array()) {

                $id_medico = $datos['id'];

            }

            

            require("./views/reportes_operatorios/vFormAddReporteOperatorio.php");

            break;

        case 3: //Ver Información del Reporte Operatorio.

            $id = $_GET['id'];

            $id = (int)($id);



            $user = $_SESSION["vsUser"];

            $rol = $_SESSION["vsRol"];



            $resultado1 = $obj->ObtenerReporteOperatorioID($conx, $id);

            $resinfodelcontrol = $obj->ObtenerCantReporteOperatorioID($conx, $id);

            

            require("./views/reportes_operatorios/vVerReporteOperatorio.php");

            break;

        case 4: //Imprimir Reporte Operatorio.

            $id = $_GET['id'];

            $id = (int)($id);



            $resultado1 = $obj->ObtenerReporteOperatorioID($conx, $id);

            $resinfodelcontrol = $obj->ObtenerCantReporteOperatorioID($conx, $id);



            require("./views/reportes_operatorios/vImprimirReporteO.php");

            break;

        case 5: //Eliminar Reporte Operatorio.

            $id = $_GET['id'];

            $id = (int)($id);



            $pid = unresmas(mysqli_query($conx,"select pid from operatorio where id='$id'"),0);



            $obj->EliminarReporteOperatorio($conx, $id);

            $obj->EliminarGastosInsumos($conx, $id);



            echo '<script>'.'window.location.replace("index.php?acc=vReportes_Operatorios&pid='.$pid.'");'.'</script>';

            break;

        case 6: //Ver Formulario para modificar Reporte Operatorio.

            $id = $_GET['id'];

            $id = (int)($id);



            $user = $_SESSION["vsUser"];

            $rol = $_SESSION["vsRol"];



            $resultado = $obj->ObtenerMedicoID($conx, $user);

            while ($datos = $resultado->fetch_array()) {

                $id_medico = $datos['id'];

            }



            $resultado1 = $obj->ObtenerReporteOperatorioID($conx, $id);

            $resinfodelcontrol = $obj->ObtenerCantReporteOperatorioID($conx, $id);



            require("./views/reportes_operatorios/vFormModReporteOperatorio.php");

            break;

        default:

            # code...

            break;

    }

?>