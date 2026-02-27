<?php

    require_once(__DIR__ . "/../../models/conexion-latin1.php");

    require_once(__DIR__ . "/../../models/cirugias_exp/mCirugiasExp.php");



    $obj = new CirugiasExp();



    $codigo = trim($_POST['codigo']);

    $tipo = trim($_POST['tipo']);

    $cantidad_exp2 = trim($_POST['cantidad_exp2']);

    if (array_key_exists('codigo', $_POST) || array_key_exists('tipo', $_POST) || array_key_exists('cantidad_exp2', $_POST)) {
        if ($tipo == "medicamento") {

            $resultado1 = $obj->ObtenerMedicamento($conx, $codigo);

            while ($data = $resultado1->fetch_array()) {

                $nombre = $data['nombre'];

                $itemid = $data['id'];

                $precio = $data['precio'];

                $existencia = $data['cantidad'];
            } // del while

        } else {

            if ($tipo == "insumo") {

                $resultado2 = $obj->ObtenerInsumo($conx, $codigo);

                while ($data = $resultado2->fetch_array()) {

                    $nombre = $data['nombre'];

                    $itemid = $data['id'];

                    $precio = $data['precio'];

                    $existencia = $data['cantidad'];
                } // del while

            } else {

                $resultado3 = $obj->ObtenerAlimento($conx, $codigo);

                while ($data = $resultado3->fetch_array()) {

                    $nombre = $data['nombre'];

                    $itemid = $data['id'];

                    $precio = $data['precio'];

                    $existencia = $data['cantidad'];
                } // del while

            }
        }



        $insenticketact = "INSERT INTO necesidades_cirugia (codigo, nombre, itemid, precio, cantidad, tipo, id_det_cirugia) VALUES ('$codigo','$nombre','$itemid','$precio','$cantidad_exp2','$tipo','0')";

        $insenticketact2 = mysqli_query($conx, $insenticketact);
    }else{
        echo "<script>top.location.replace('../../index.php?acc=vlogin');</script>";
    }
?>
