<?php
    // session_start();
    if (!isset($_SESSION['vsUser']) || empty($_SESSION['vsUser'])) {
        // header("Location: index.php?acc=vlogin");
        echo "<script>top.location.replace('../../index.php?acc=vlogin');</script>";
        exit;
    }
?>
<?php

    require_once(__DIR__."/../../models/conexion-latin1.php");

    require_once(__DIR__."/../../models/cirugias/mCirugias.php");



    $obj = new Cirugias();



    $codigo = trim($_POST['codigo']);

    $tipo = trim($_POST['tipo']);

    $cantidadd = trim($_POST['cantidaddd']);



    if($tipo == "examen"){

        $resultado3 = $obj->ObtenerExamen($conx, $codigo);

        while($data3 = $resultado3->fetch_array()){

            $nombre = $data3['nombre'];

            $itemid = $data3['id'];

            $precio = $data3['precio'];

        } // del while

    }



    $insenticketact = "INSERT INTO necesidades_cirugia (codigo, nombre, itemid, precio, cantidad, tipo, id_det_cirugia) VALUES ('$codigo','$nombre','$itemid','$precio','$cantidadd','$tipo','0')";

    $insenticketact2 = mysqli_query($conx, $insenticketact);

?>