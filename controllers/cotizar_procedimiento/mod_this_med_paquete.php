<?php
    require_once(__DIR__."/../../models/conexion-latin1.php");

    if(array_key_exists('codigo', $_POST) && array_key_exists('tipo', $_POST)){
        $codigo = trim($_POST['codigo']);
        $tipo = trim($_POST['tipo']);
        $cantidad1 = trim($_POST['cantidad1']);
        $id = trim($_POST['id']);

        if($tipo == "medicamento"){
            $datos = mysqli_query($conx,"select nombre,nombre_comercial,concentracion,id,precio,cantidad from medicamentos where codigo='$codigo'");

            while($data = mysqli_fetch_array($datos)){
                $nombre = $data['nombre'];
                $nombre_comercial = $data['nombre_comercial'];
                $concentracion = $data['concentracion'];
                $itemid = $data['id'];
                $precio = $data['precio'];
                $existencia = $data['cantidad'];
            } // del while

            $nombre_completo = $nombre_comercial." ".$nombre." ".$concentracion;
        }

        $insenticketact = "insert into med_ins_preestablecidos (codigo,nombre,itemid,descripcion,cantidad,tipo,id_cirugia) values ('$codigo','$nombre_completo','$itemid','','$cantidad1','$tipo','$id')";
        $insenticketact2 = mysqli_query($conx,$insenticketact);
    }else{
        echo "<script>top.location.replace('../../index.php?acc=vlogin');</script>";
    }
?>