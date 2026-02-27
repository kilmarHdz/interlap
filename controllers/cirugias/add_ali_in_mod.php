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



    $codigo = trim($_POST['codigo']);

    $tipo = trim($_POST['tipo']);

    $cantidad6 = trim($_POST['cantidad6']);

    $id = trim($_POST['id']);



    if($tipo == "alimento"){

        $datos = mysqli_query($conx,"select nombre,id,precio from alimentos where codigo='$codigo'");

        while($data = mysqli_fetch_array($datos)){

            $nombre = $data['nombre'];

            $itemid = $data['id'];

            $precio = $data['precio'];

        } // del while

    }



    $insenticketact = "insert into necesidades_cirugia (codigo,nombre,itemid,precio,cantidad,tipo,id_det_cirugia) values ('$codigo','$nombre','$itemid','$precio','$cantidad6','$tipo','$id')";

    $insenticketact2 = mysqli_query($conx,$insenticketact);

?>