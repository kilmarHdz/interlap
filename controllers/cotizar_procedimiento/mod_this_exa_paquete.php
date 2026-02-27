<?php

    require_once(__DIR__."/../../models/conexion-latin1.php");



    if(array_key_exists('codigo', $_POST) && array_key_exists('tipo', $_POST)){

        $codigo = trim($_POST['codigo']);

        $tipo = trim($_POST['tipo']);

        $cantidad5 = trim($_POST['cantidad5']);

        $id = trim($_POST['id']);



        if($tipo == "examen"){

            $datos = mysqli_query($conx,"select nombre,id,precio from examenes where codigo='$codigo'");

            while($data = mysqli_fetch_array($datos)){

                $nombre = $data['nombre'];

                $itemid = $data['id'];

                $precio = $data['precio'];

            } // del while

        }



        $insenticketact = "insert into med_ins_preestablecidos (codigo,nombre,itemid,descripcion,cantidad,tipo,id_cirugia) values ('$codigo','$nombre','$itemid','','$cantidad5','$tipo','$id')";

        $insenticketact2 = mysqli_query($conx,$insenticketact);

    }else{
        echo "<script>top.location.replace('../../index.php?acc=vlogin');</script>";
    }

?>