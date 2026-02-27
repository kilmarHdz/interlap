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

    $cantidad2 = trim($_POST['cantidad2']);

    $id = trim($_POST['id']);



    if($tipo == "insumo"){

        $datos = mysqli_query($conx,"select nombre,id,precio,cantidad from productos where codigo='$codigo'");

        while($data = mysqli_fetch_array($datos)){

            $nombre = $data['nombre'];

            $itemid = $data['id'];

            $precio = $data['precio'];

            $existencia = $data['cantidad'];

        } // del while

    }



    $insenticketact = "insert into necesidades_cirugia (codigo,nombre,itemid,precio,cantidad,tipo,id_det_cirugia) values ('$codigo','$nombre','$itemid','$precio','$cantidad2','$tipo','$id')";

    $insenticketact2 = mysqli_query($conx,$insenticketact);

?>